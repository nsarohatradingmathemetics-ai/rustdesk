# TM Remote front page. Stops the build if RustDesk's code no longer matches.
import shutil

def swap(path, old, new):
    s = open(path, encoding='utf-8').read()
    if s.count(old) != 1:
        raise SystemExit('TM patch: expected text not found once in ' + path + ': ' + old[:60])
    open(path, 'w', encoding='utf-8', newline='\n').write(s.replace(old, new))

shutil.copy('.github/workflows/tm-banner.png', 'flutter/assets/tm_banner.png')

# "Powered by RustDesk" becomes a TM line that still credits RustDesk and links to the source.
swap('src/lang/en.rs', '("powered_by_me", "Powered by RustDesk"),',
     '("powered_by_me", "TM Remote | based on RustDesk"),')
swap('flutter/lib/common.dart',
     "launchUrl(Uri.parse('https://rustdesk.com'));\n      },\n      child: Opacity(",
     "launchUrl(Uri.parse(\n            'https://github.com/nsarohatradingmathemetics-ai/rustdesk'));\n      },\n      child: Opacity(")

page = 'flutter/lib/desktop/pages/desktop_home_page.dart'
swap(page, """      child: ConnectionPage(),
    );
  }
""", """      child: Column(
        children: [
          buildTmHeader(),
          Expanded(child: ConnectionPage()),
        ],
      ),
    );
  }

  Widget buildTmHeader() {
    Widget link(String text, String url) => ElevatedButton(
          style: ElevatedButton.styleFrom(
            backgroundColor: const Color(0xFFE2B23E),
            foregroundColor: const Color(0xFF12353B),
          ),
          onPressed: () => launchUrl(Uri.parse(url)),
          child: Text(text),
        );
    return Container(
      width: double.infinity,
      margin: const EdgeInsets.all(12),
      padding: const EdgeInsets.all(12),
      decoration: BoxDecoration(
        color: const Color(0xFF074E5C),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Column(
        children: [
          Image.asset('assets/tm_banner.png', height: 64, fit: BoxFit.contain),
          const SizedBox(height: 10),
          Wrap(
            alignment: WrapAlignment.center,
            spacing: 8,
            runSpacing: 8,
            children: [
              link('Market Geometry', 'https://marketgeometry.in'),
              link('Trading Mathematics', 'https://tradingmathematics.com'),
              link('WhatsApp Support', 'https://wa.me/918920932125'),
            ],
          ),
          const SizedBox(height: 8),
          const Text(
            'Share your ID and password only with the support person you contacted.',
            textAlign: TextAlign.center,
            style: TextStyle(color: Colors.white, fontSize: 12),
          ),
        ],
      ),
    );
  }
""")
print('TM front page applied')
