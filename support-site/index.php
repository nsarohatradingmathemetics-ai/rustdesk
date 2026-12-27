<?php
require __DIR__ . '/config.php';

header("Content-Security-Policy: default-src 'self'; style-src 'self' 'sha256-s0nSdO6FN8de/dxm4DRzrNQdTqEKpia7ySAYH0lK7EE='; img-src 'self' data:; base-uri 'none'; frame-ancestors 'none'; form-action 'none'; object-src 'none'");
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');

function e($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$products = [
    'TM-Charting' => 'Chart layouts, scanners and broker connections',
    'Market Geometry' => 'Geometry tools, chart scales and time projections',
];
$selection = $_GET['product'] ?? '';
$product = is_string($selection) && isset($products[$selection]) ? $selection : array_key_first($products);

function contact($number, $product, $tool = null) {
    $message = $tool
        ? "Hello, I need a $tool session for $product. Could you send me an invitation?"
        : "Hello, I need help with $product. When can we arrange a support session?";
    return 'https://wa.me/91' . $number . '?text=' . rawurlencode($message);
}

$quickAssistStore = 'https://apps.microsoft.com/detail/9p7bp5vnwkx5';
$ultraViewerDownload = 'https://www.ultraviewer.net/en/download.html';
$macHelp = 'https://support.apple.com/guide/messages/icht11883/mac';
$steps = [
    ['Arrange a session', 'Pick your software and message the support team to agree on a time.'],
    ['Open your support app', 'On Windows, open Quick Assist and enter the six-digit code from the support team. If the team asks you to use TM Remote, open it and share the support ID shown in the app.'],
    ['Approve the session', 'Review the request before sharing your screen or granting control. When you are done, leave the session or close the support app.'],
];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="description" content="Arrange Windows remote support for TM-Charting and Market Geometry with Trading Mathematics.">
  <title><?= e($product) ?> Support | TM Remote</title>
  <link rel="icon" href="assets/tm-remote.ico">
  <style>
:root {
  color-scheme: light;
  --ink: #12263b;
  --muted: #526579;
  --line: #dce5ed;
  --navy: #09233c;
  --blue: #125789;
  --paper: #f4f8fb;
}

* { box-sizing: border-box; }
body { margin: 0; background: var(--paper); color: var(--ink); font: 16px/1.56 "Segoe UI", Arial, sans-serif; }
h1, h2, h3, p { margin: 0; }
a { color: var(--blue); text-underline-offset: .24em; }
a:focus-visible, summary:focus-visible { outline: 3px solid #0b83bd; outline-offset: 4px; }
.skip { position: fixed; top: -100px; left: 12px; padding: 10px; background: white; z-index: 2; }
.skip:focus { top: 12px; }
.wrap { width: min(1680px, calc(100% - 2 * clamp(24px, 5vw, 104px))); margin-inline: auto; }
.bar, nav { display: flex; align-items: center; flex-wrap: wrap; gap: 14px 24px; }
.bar { justify-content: space-between; min-height: 76px; }
.masthead { background: #fff; border-bottom: 1px solid var(--line); }
.wordmark img { display: block; width: 248px; max-width: 65vw; height: auto; }
.bar nav a { font-size: .9rem; font-weight: 650; text-decoration: none; }
.bar nav a:hover { text-decoration: underline; }
.nav-action { border: 1px solid #b8cedf; padding: 9px 14px; border-radius: 8px; }

.hero {
  color: white;
  background-color: var(--navy);
  background-image: linear-gradient(#91c9f113 1px, transparent 1px),
                    linear-gradient(90deg, #91c9f113 1px, transparent 1px),
                    radial-gradient(ellipse at 65% 110%, #18587c, transparent 68%);
  background-size: 44px 44px, 44px 44px, 100% 100%;
}
.hero-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); align-items: center; gap: clamp(32px, 6vw, 86px); min-height: min(650px, 78vh); padding-block: clamp(52px, 6vw, 100px); }
.brand { display: flex; align-items: center; gap: 14px; font-size: 1.1rem; font-weight: 700; }
.brand img { border-radius: 14px; }
h1 { font-size: clamp(2.65rem, 5.3vw, 6.1rem); letter-spacing: -.06em; line-height: 1.04; margin-block: 22px 20px; }
.intro p { color: #d8e9f6; font-size: clamp(1rem, 1.34vw, 1.28rem); max-width: 38rem; }
.product-links { margin-top: 24px; }
.product-links a { color: #b7e8ff; font-weight: 650; }
.product-links a:hover { color: #fff; }

.card, .lower section { background: #fff; color: var(--ink); border: 1px solid var(--line); border-radius: 16px; }
.card { box-shadow: 0 24px 64px #06172855; padding: clamp(20px, 3vw, 34px); }
h2 { font-size: clamp(1.4rem, 2.6vw, 2rem); letter-spacing: -.035em; line-height: 1.2; }
.card h2, .lower h2 { font-size: 1.45rem; }
.card p, .lower p, .steps p { color: var(--muted); }
.card > p, .lower h2 + p { margin-top: 8px; }
.products { display: grid; gap: 8px; margin: 20px 0; }
.products a { display: flex; flex-direction: column; padding: 10px 14px; border: 1px solid var(--line); border-radius: 8px; text-decoration: none; color: var(--ink); }
.products a span { color: var(--muted); font-size: .86rem; }
.products a:hover { border-color: var(--blue); }
.products a[aria-current] { background: #ecf7ff; border-color: #4185b0; box-shadow: inset 3px 0 #2979a9; }
.button { display: flex; gap: 10px; justify-content: space-between; align-items: center; min-height: 48px; padding: 12px 16px; color: var(--ink); font-weight: 700; border-radius: 8px; text-decoration: none; }
.button:hover { text-decoration: underline; }
.primary { background: #ffca68; border: 1px solid #dba645; }
.secondary { margin-top: 9px; background: #edf6fc; border: 1px solid #c6ddeb; }
.card .download-note { margin-top: 10px; font-size: .86rem; }
.pending { padding: 9px 12px; background: var(--paper); border-radius: 7px; }

.guide { padding-block: 50px 32px; }
.steps { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: clamp(14px, 1.6vw, 26px); margin: 22px 0; padding: 0; list-style: none; counter-reset: step; }
.steps li { background: #fff; border: 1px solid var(--line); padding: 22px; border-radius: 12px; counter-increment: step; }
.steps li::before { content: counter(step); display: grid; place-items: center; width: 31px; height: 31px; background: #e8f5fe; color: var(--blue); border-radius: 7px; font-weight: 750; }
.steps h3 { font-size: 1.1rem; margin: 10px 0 4px; }
.safety { display: flex; flex-wrap: wrap; gap: 4px 16px; background: #fff6e5; border: 1px solid #efddbc; border-radius: 9px; color: #5b421e; padding: 13px 16px; }
.lower { display: grid; grid-template-columns: 1.5fr 1fr; gap: 20px; padding-bottom: 54px; }
.lower section { padding: 22px; }
details, .phone { border-top: 1px solid var(--line); padding: 11px 0; margin-top: 4px; }
details:first-of-type, .phone:first-of-type { margin-top: 14px; }
details p { padding: 7px 0 0; }
summary { cursor: pointer; font-weight: 650; }
.phone { display: flex; justify-content: space-between; font-weight: 650; text-decoration: none; }
.phone:hover { text-decoration: underline; }
footer { background: #fff; border-top: 1px solid var(--line); color: var(--muted); font-size: .86rem; }

@media (max-width: 850px) {
  .hero-grid, .lower { grid-template-columns: 1fr; }
  .steps { grid-template-columns: 1fr; }
  .masthead .bar, footer .bar { padding-block: 12px; }
  .hero-grid { gap: 28px; min-height: 0; }
}
@media (max-width: 480px) {
  .wrap { width: calc(100% - 28px); }
  h1 { font-size: 2.55rem; }
  h1 br { display: none; }
  .button { font-size: .9rem; }
  .wordmark img { width: 220px; }
  .bar nav { gap: 8px 12px; }
  .nav-action { padding: 6px 9px; }
}

:target { scroll-margin-top: 20px; }
.product-links a:focus-visible { outline-color: #f4c966; }
</style>
</head>
<body>
  <a class="skip" href="#main">Skip to content</a>
  <header class="masthead">
    <div class="wrap bar">
      <a class="wordmark" href="<?= e($websites['Trading Mathematics']) ?>"><img src="assets/tm-logo-light.svg" width="486" height="84" alt="Trading Mathematics"></a>
      <nav aria-label="Main navigation">
        <a href="#guide">How it works</a>
        <a href="#help">Session help</a>
        <a class="nav-action" href="#team">Contact support <span aria-hidden="true">↗</span></a>
      </nav>
    </div>
  </header>
  <main id="main">
    <section class="hero" aria-labelledby="hero-title">
      <div class="wrap hero-grid">
        <div class="intro">
          <div class="brand"><img src="assets/tm-icon.svg" width="64" height="64" alt=""><span>TM Remote</span></div>
          <h1 id="hero-title">Remote support for<br>your trading software.</h1>
          <p>Get help with TM-Charting and Market Geometry on your Windows PC. Open the app when you need support and approve the session yourself.</p>
          <nav class="product-links" aria-label="Product websites">
            <?php foreach ($websites as $name => $url): ?>
              <a href="<?= e($url) ?>"><?= e($name) ?> <span aria-hidden="true">↗</span></a>
            <?php endforeach; ?>
          </nav>
        </div>
        <section id="connect" class="card" aria-labelledby="connect-title">
          <h2 id="connect-title">Start a support session</h2>
          <p>Choose the software you need help with.</p>
          <nav class="products" aria-label="Select your software">
            <?php foreach ($products as $name => $description): ?>
              <a href="?product=<?= rawurlencode($name) ?>#connect"<?= $product === $name ? ' aria-current="true"' : '' ?>>
                <strong><?= e($name) ?></strong><span><?= e($description) ?></span>
              </a>
            <?php endforeach; ?>
          </nav>
          <a class="button primary" href="<?= e(contact($whatsapp[0], $product)) ?>">Arrange support on WhatsApp <span aria-hidden="true">↗</span></a>
          <a class="button secondary" href="ms-quick-assist:">Open Quick Assist · Windows <span aria-hidden="true">↗</span></a>
          <p class="download-note">If your browser asks, choose <strong>Open Quick Assist</strong>. Enter the six-digit code from support and select <strong>Allow</strong> when prompted.</p>
          <p class="download-note">Try <strong>Ctrl + Windows + Q</strong> if the button does not open the app. If needed, <a href="<?= e($quickAssistStore) ?>">install Quick Assist</a>.</p>
          <a class="button secondary" href="<?= e($ultraViewerDownload) ?>">Download UltraViewer · Windows <span aria-hidden="true">↗</span></a>
          <p class="download-note">Use this option if support asks you to exchange files or inspect a folder. Share the ID and session password privately with the specialist.</p>
          <a class="button secondary" href="#remote-downloads">TM Remote downloads <span aria-hidden="true">↓</span></a>
          <p class="download-note"><a href="#mac-support">Using a Mac?</a></p>
        </section>
      </div>
    </section>

    <div id="remote-downloads" class="wrap guide" aria-label="TM Remote downloads">
      <section class="card" aria-labelledby="remote-desktop-title">
        <h2 id="remote-desktop-title">TM Remote Desktop</h2>
        <p>Windows app for screen control and file transfer. Open it and share the support ID with the specialist.</p>
        <?php if ($desktopPortable): ?>
          <a class="button secondary" download href="<?= e($desktopPortable) ?>">Download TM Remote Desktop <span aria-hidden="true">↓</span></a>
        <?php endif; ?>
        <?php if ($desktopSetup): ?>
          <a class="button secondary" download href="<?= e($desktopSetup) ?>">Download TM Remote Desktop Setup <span aria-hidden="true">↓</span></a>
          <p class="download-note">The operator may need to sign in to connect.</p>
        <?php else: ?>
          <p class="download-note">Windows setup download is currently unavailable.</p>
        <?php endif; ?>
      </section>
    </div>

    <section id="guide" class="wrap guide" aria-labelledby="guide-title">
      <h2 id="guide-title">How remote support works</h2>
      <ol class="steps">
        <?php foreach ($steps as [$title, $description]): ?>
          <li><h3><?= e($title) ?></h3><p><?= e($description) ?></p></li>
        <?php endforeach; ?>
      </ol>
      <aside class="safety"><strong>Before you share your screen</strong><span>Close banking, broker and order windows. Keep passwords, OTPs and API keys private.</span></aside>
    </section>

    <div class="wrap lower">
      <section id="help" aria-labelledby="help-title">
        <h2 id="help-title">Session help</h2>
        <details><summary>Do I need an account for Quick Assist?</summary><p>Only the support specialist signs in. Customers enter a six-digit code and approve the request. The app offers text chat. Use UltraViewer when the session needs file transfer.</p></details>
        <details id="mac-support" open><summary>Support on a Mac</summary><p>If both people use a Mac, use Screen Sharing through Messages with your Apple Accounts. Ask the support team whether a Mac is available. <a href="<?= e($macHelp) ?>">Apple’s screen sharing instructions</a></p></details>
        <details><summary>How do I fit the whole screen in TM Remote?</summary><p>Select Scale adaptive and Image quality → Best. Clear Follow remote cursor and Follow remote window focus if the view moves as you work.</p></details>
        <details><summary>How do I end the session?</summary><p>Select Leave in Quick Assist. In TM Remote, select Disconnect or close the main window.</p></details>
      </section>
      <section id="team" aria-labelledby="team-title">
        <h2 id="team-title">Contact the team</h2>
        <p>These links open a WhatsApp draft for <?= e($product) ?>.</p>
        <?php foreach ($whatsapp as $number): ?>
          <a class="phone" href="<?= e(contact($number, $product)) ?>">+91 <?= e(substr($number, 0, 5) . ' ' . substr($number, 5)) ?><span aria-hidden="true">↗</span></a>
        <?php endforeach; ?>
      </section>
    </div>
  </main>
  <footer>
    <div class="wrap bar">
      <p>© <?= date('Y') ?> TM Remote · Based on RustDesk</p>
      <nav aria-label="Footer navigation">
        <?php foreach ($websites as $name => $url): ?><a href="<?= e($url) ?>"><?= e($name) ?></a><?php endforeach; ?>
        <a href="<?= e($source) ?>">Source code</a>
      </nav>
    </div>
  </footer>
</body>
</html>
