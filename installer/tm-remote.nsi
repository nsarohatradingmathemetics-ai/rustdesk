Unicode true
!include "MUI2.nsh"

!ifndef TM_REMOTE_EXE
  !error "Set TM_REMOTE_EXE to the configured TM Remote executable."
!endif
!ifndef TM_REMOTE_SETUP
  !define TM_REMOTE_SETUP "TM-Remote-Setup.exe"
!endif

Name "TM Remote"
OutFile "${TM_REMOTE_SETUP}"
InstallDir "$LOCALAPPDATA\Programs\TM Remote"
RequestExecutionLevel user
SetCompressor /SOLID lzma

!define MUI_ICON "..\.github\workflows\tm-remote.ico"
!define MUI_UNICON "..\.github\workflows\tm-remote.ico"
!define MUI_FINISHPAGE_RUN "$INSTDIR\TM-Remote.exe"
!define MUI_FINISHPAGE_RUN_TEXT "Open TM Remote"
!define MUI_FINISHPAGE_LINK "Trading Mathematics Remote Support"
!define MUI_FINISHPAGE_LINK_LOCATION "https://tradingmathematics.com/remote/"

!insertmacro MUI_PAGE_WELCOME
!insertmacro MUI_PAGE_INSTFILES
!insertmacro MUI_PAGE_FINISH
!insertmacro MUI_UNPAGE_CONFIRM
!insertmacro MUI_UNPAGE_INSTFILES
!insertmacro MUI_LANGUAGE "English"

Section "Install"
  SetShellVarContext current
  SetOutPath "$INSTDIR"
  File /oname=TM-Remote.exe "${TM_REMOTE_EXE}"
  CreateShortcut "$SMPROGRAMS\TM Remote.lnk" "$INSTDIR\TM-Remote.exe"
  CreateShortcut "$DESKTOP\TM Remote.lnk" "$INSTDIR\TM-Remote.exe" "" "$INSTDIR\TM-Remote.exe" 0
  WriteUninstaller "$INSTDIR\Uninstall.exe"
  WriteRegStr HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote" "DisplayName" "TM Remote"
  WriteRegStr HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote" "UninstallString" '"$INSTDIR\Uninstall.exe"'
  WriteRegStr HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote" "DisplayIcon" "$INSTDIR\TM-Remote.exe"
  WriteRegDWORD HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote" "NoModify" 1
  WriteRegDWORD HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote" "NoRepair" 1
SectionEnd

Section "Uninstall"
  SetShellVarContext current
  ClearErrors
  Delete "$INSTDIR\TM-Remote.exe"
  IfErrors 0 +3
    MessageBox MB_OK|MB_ICONEXCLAMATION "Close TM Remote before uninstalling."
    Abort
  Delete "$SMPROGRAMS\TM Remote.lnk"
  Delete "$DESKTOP\TM Remote.lnk"
  Delete "$INSTDIR\Uninstall.exe"
  DeleteRegKey HKCU "Software\Microsoft\Windows\CurrentVersion\Uninstall\TMRemote"
  RMDir "$INSTDIR"
SectionEnd
