"""Check the TM Windows source and logo before the portable build."""
from pathlib import Path

required = {
    'src/core_main.rs': ['apply_tm_support_settings();', '("approve-mode", "click")',
                         '"disable-account"', '"disable-installation"', '"--install-service"'],
    'src/flutter_ffi.rs': ['crate::core_main::apply_tm_support_settings();'],
    'flutter/lib/main.dart': ['openedLink && !isWindows'],
    'flutter/lib/desktop/widgets/tabbar_widget.dart': ['await windowManager.destroy();',
                                                       'await rustDeskWinManager.closeAllSubWindows()'],
    'flutter/lib/desktop/pages/desktop_home_page.dart': ['TM-Charting', 'Market Geometry',
                                                         'End support and exit', 'ConnectionPage()'],
}
for filename, markers in required.items():
    data = Path(filename).read_text(encoding='utf-8')
    for marker in markers:
        if marker not in data:
            raise SystemExit(f'Missing TM support behavior in {filename}: {marker}')

icon = Path('.github/workflows/tm-remote.ico').read_bytes()
logo = Path('.github/workflows/tm-logo-512.png').read_bytes()
if not logo.startswith(b'\x89PNG') or logo not in icon:
    raise SystemExit('TM Remote icon and logo do not match')
if Path('flutter/assets/icon.png').read_bytes() != logo:
    raise SystemExit('Flutter app icon was not copied')
print('TM Remote Windows support checks passed')
