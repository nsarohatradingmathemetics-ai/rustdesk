$ErrorActionPreference = 'Stop'
$root = Split-Path -Parent $PSScriptRoot
Set-Location -LiteralPath $root

$missing = @(
    foreach ($command in 'python.exe', 'cargo.exe', 'flutter.bat') {
        if (!(Get-Command $command -ErrorAction SilentlyContinue)) { $command }
    }
    if (!$env:VCPKG_ROOT -or !(Test-Path -LiteralPath (Join-Path $env:VCPKG_ROOT 'vcpkg.exe'))) {
        'vcpkg (set VCPKG_ROOT)'
    }
    foreach ($file in 'src/bridge_generated.rs', 'src/bridge_generated.io.rs',
                    'flutter/lib/generated_bridge.dart', 'flutter/lib/generated_bridge.freezed.dart') {
        if (!(Test-Path -LiteralPath $file -PathType Leaf)) { $file }
    }
    if (!$env:TM_REMOTE_ID_SERVER) { 'TM_REMOTE_ID_SERVER' }
    if (!$env:TM_REMOTE_PUBLIC_KEY) { 'TM_REMOTE_PUBLIC_KEY' }
)
$nsis = (Get-Command makensis.exe -ErrorAction SilentlyContinue).Source
if (!$nsis) { $nsis = Join-Path ${env:ProgramFiles(x86)} 'NSIS\makensis.exe' }
if (!(Test-Path -LiteralPath $nsis -PathType Leaf)) { $missing += 'NSIS (makensis.exe)' }
if ($missing.Count) {
    Write-Host 'Local build prerequisites missing:'
    $missing | ForEach-Object { Write-Host "  - $_" }
    Write-Host 'See TM-REMOTE.md for setup details.'
    exit 1
}
if ($env:PROCESSOR_ARCHITECTURE -ne 'AMD64') { throw 'This launcher builds Windows x64.' }

$env:VCPKG_INSTALLED_ROOT = Join-Path $env:VCPKG_ROOT 'installed'
$env:VCPKG_DEFAULT_HOST_TRIPLET = 'x64-windows-static'
$output = Join-Path $root ('build\TM-Remote-' + [DateTime]::UtcNow.ToString('yyyyMMdd-HHmmss-fff'))
$buildFolder = Join-Path $root 'flutter\build\windows\x64\runner\Release'
$branding = @{
    'res/icon.ico' = '.github/workflows/tm-remote.ico'
    'res/tray-icon.ico' = '.github/workflows/tm-remote.ico'
    'flutter/windows/runner/resources/app_icon.ico' = '.github/workflows/tm-remote.ico'
    'flutter/assets/icon.png' = '.github/workflows/tm-logo-512.png'
    'flutter/assets/logo.png' = '.github/workflows/tm-logo-512.png'
    'flutter/assets/logo_light.png' = '.github/workflows/tm-logo-512.png'
    'flutter/assets/logo_dark.png' = '.github/workflows/tm-logo-512.png'
}
$original = @{}
try {
    foreach ($file in @($branding.Keys) + @('libs/hbb_common/src/config.rs', 'flutter/windows/runner/Runner.rc', 'res/manifest.xml')) {
        $original[$file] = [IO.File]::ReadAllBytes((Join-Path $root $file))
    }
    foreach ($file in $branding.Keys) {
        Copy-Item -LiteralPath $branding[$file] -Destination $file -Force
    }
    $configPath = Join-Path $root 'libs/hbb_common/src/config.rs'
    $config = [IO.File]::ReadAllText($configPath).Replace('RwLock::new("RustDesk".to_owned());', 'RwLock::new("TM-Remote".to_owned());')
    if (!$config.Contains('RwLock::new("TM-Remote".to_owned());')) { throw 'TM Remote app name could not be applied.' }
    [IO.File]::WriteAllText($configPath, $config)
    $runnerPath = Join-Path $root 'flutter/windows/runner/Runner.rc'
    $runner = [IO.File]::ReadAllText($runnerPath).Replace('"RustDesk Remote Desktop"', '"TM Remote Support"').Replace('"ProductName", "RustDesk"', '"ProductName", "TM Remote"')
    [IO.File]::WriteAllText($runnerPath, $runner)

    & python.exe .github/workflows/tm-patch.py
    if ($LASTEXITCODE) { throw 'TM Remote configuration validation failed.' }
    & (Join-Path $env:VCPKG_ROOT 'vcpkg.exe') install --triplet x64-windows-static "--x-install-root=$env:VCPKG_INSTALLED_ROOT"
    if ($LASTEXITCODE) { throw 'Windows native dependencies failed to build.' }
    & python.exe -m pip install --only-binary=:all: --require-hashes -r .github/requirements/portable-pack.txt
    if ($LASTEXITCODE) { throw 'Portable packer dependencies failed to install.' }
    Push-Location -LiteralPath (Join-Path $root 'flutter')
    try {
        & flutter.bat pub get --enforce-lockfile
        if ($LASTEXITCODE) { throw 'Flutter dependency resolution failed.' }
    } finally { Pop-Location }
    & python.exe build.py --portable --flutter --skip-portable-pack --hwcodec --vram
    if ($LASTEXITCODE) { throw 'TM Remote client compilation failed.' }

    $manifestPath = Join-Path $root 'res/manifest.xml'
    $manifest = Get-Content -LiteralPath $manifestPath | Where-Object { $_ -notmatch 'dpiAware' }
    [IO.File]::WriteAllLines($manifestPath, [string[]]$manifest)
    $runnerExe = Join-Path $buildFolder 'rustdesk.exe'
    $tmExe = Join-Path $buildFolder 'TM-Remote.exe'
    Move-Item -LiteralPath $runnerExe -Destination $tmExe -ErrorAction Stop
    try {
        Push-Location -LiteralPath (Join-Path $root 'libs/portable')
        try {
            & python.exe generate.py -f $buildFolder -o . -e $tmExe
            if ($LASTEXITCODE) { throw 'TM Remote portable packaging failed.' }
        } finally { Pop-Location }
    } finally { Move-Item -LiteralPath $tmExe -Destination $runnerExe -ErrorAction Stop }
    New-Item -ItemType Directory -Path $output | Out-Null
    $portable = Join-Path $output 'TM-Remote.exe'
    $setup = Join-Path $output 'TM-Remote-Setup.exe'
    Copy-Item -LiteralPath 'target/release/rustdesk-portable-packer.exe' -Destination $portable
    & $nsis "/DTM_REMOTE_EXE=$portable" "/DTM_REMOTE_SETUP=$setup" 'installer\tm-remote.nsi'
    if ($LASTEXITCODE -or !(Test-Path -LiteralPath $setup -PathType Leaf)) { throw 'Windows setup compilation failed.' }
    Write-Host "Setup ready: $setup"
} finally {
    foreach ($file in $original.Keys) {
        [IO.File]::WriteAllBytes((Join-Path $root $file), $original[$file])
    }
}
