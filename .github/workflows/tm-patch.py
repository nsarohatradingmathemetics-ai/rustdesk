"""Check the TM Windows source and logo before the portable build."""
from pathlib import Path
import base64
import binascii
import os
import re

def validate_endpoint(value):
    host, separator, port = value.partition(':')
    if (not re.fullmatch(r'[A-Za-z0-9](?:[A-Za-z0-9.-]*[A-Za-z0-9])?', host)
            or len(host) > 253 or '..' in host
            or host.lower() == 'rustdesk.com' or host.lower().endswith('.rustdesk.com')
            or separator and (not re.fullmatch(r'[0-9]{1,5}', port) or not 1 <= int(port) <= 65535)):
        raise SystemExit('Enter a self-hosted RustDesk server hostname or IPv4 address with an optional port.')

server = os.environ.get('TM_REMOTE_ID_SERVER', '')
relay = os.environ.get('TM_REMOTE_RELAY_SERVER', '')
public_key = os.environ.get('TM_REMOTE_PUBLIC_KEY', '')
if os.environ.get('TM_REMOTE_PUBLIC_TEST') == 'true':
    if server or relay or public_key:
        raise SystemExit('Clear private server settings for a public test build.')
else:
    validate_endpoint(server)
    if relay:
        validate_endpoint(relay)
    try:
        key = base64.b64decode(public_key, validate=True)
    except (ValueError, binascii.Error):
        key = b''
    if len(key) != 32:
        raise SystemExit('Enter the server public key from id_ed25519.pub.')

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
