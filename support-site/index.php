<?php
require __DIR__ . '/config.php';
header("Content-Security-Policy: default-src 'self'; base-uri 'none'; frame-ancestors 'none'; form-action 'none'; object-src 'none'");
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
function e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
$products = ['TM-Charting', 'Market Geometry'];
$product = in_array($_GET['product'] ?? '', $products, true) ? $_GET['product'] : $products[0];
function contact($number, $product) {
    return 'https://wa.me/91' . $number . '?text=' . rawurlencode("Hello, I need help with $product. When can we arrange a support session?");
}
$steps = [
    ['Arrange a session', 'Choose your software and contact the team on WhatsApp. Confirm who will assist you.'],
    ['Open TM Remote', 'Run the Windows app at the agreed time. Give your support ID only to the person you contacted.'],
    ['Approve the request', 'Check the incoming request and permissions. Accept only if expected. Close TM Remote to finish.'],
];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($product) ?> support · TM Remote</title>
<link rel="icon" href="assets/tm-icon.svg">
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><div class="wrap bar"><img src="assets/tm-logo-light.svg" alt="Trading Mathematics">
<nav><a href="#guide">How it works</a><a href="#help">Help</a><a class="outline" href="#team">Contact team</a></nav></div></header>
<main class="wrap">
<section class="hero">
<div class="intro">
<div class="eyebrow"><img src="assets/tm-icon.svg" width="56" height="56" alt=""> TM REMOTE &nbsp; / &nbsp; WINDOWS</div>
<h1>Get help on<br>your screen.</h1>
<p>Work with a support specialist on chart setup, indicators or data connections. No account needed.</p>
<nav class="sites" aria-label="Product websites">
<?php foreach ($websites as $name => $url): ?>
<a href="<?= e($url) ?>" target="_blank" rel="noopener noreferrer"><?= e($name) ?> ↗</a>
<?php endforeach; ?>
</nav>
</div>
<div class="panel">
<h2>What do you need help with?</h2>
<div class="tabs">
<?php foreach ($products as $name): ?>
<a href="?product=<?= rawurlencode($name) ?>" <?= $product === $name ? 'aria-current="true"' : '' ?>><?= e($name) ?></a>
<?php endforeach; ?>
</div>
<p><?= $product === $products[0] ? 'Chart layouts, broker feeds and scanner settings' : 'Geometry tools, price scales and time projections' ?></p>
<a class="primary" href="<?= e(contact($whatsapp[0],$product)) ?>">Arrange support on WhatsApp <span>↗</span></a>
<?php if ($download): ?>
<a class="download" download href="<?= e($download) ?>">↓ &nbsp; Download TM Remote for Windows</a>
<?php else: ?>
<div class="pending">Windows download pending · Contact the team for availability.</div>
<?php endif; ?>
</div>
</section>
<section id="guide"><h2>How it works</h2>
<div class="steps"><?php foreach ($steps as $i => [$title,$text]): ?>
<article><b>0<?= $i+1 ?></b><h3><?= e($title) ?></h3><p><?= e($text) ?></p></article>
<?php endforeach; ?></div></section>
<aside><strong>Before sharing your screen</strong> Close banking, broker and order windows. Never share passwords, OTPs or API keys.</aside>
<div class="lower">
<section id="help"><h2>Session help</h2>
<details><summary>Does the website start remote access?</summary><p>No. The WhatsApp link opens a draft message. You decide whether to send it. Remote access requires the app and your approval.</p></details>
<details><summary>How do I end a session?</summary><p>Use Disconnect in the session controls or close the main TM Remote window. Minimizing keeps the app open.</p></details>
<details><summary>What if I receive an unexpected request?</summary><p>Reject it and close the app. Check with the support team before opening it again.</p></details>
</section>
<section id="team"><h2>Contact the team</h2>
<?php foreach ($whatsapp as $number): ?>
<a class="phone" href="<?= e(contact($number,$product)) ?>">WhatsApp &nbsp; +91 <?= e($number) ?> <span>↗</span></a>
<?php endforeach; ?>
</section></div>
</main>
<footer class="wrap bar"><span>© <?= date('Y') ?> TM Remote · Based on RustDesk</span><nav>
<?php foreach ($websites as $name => $url): ?><a href="<?= e($url) ?>"><?= e($name) ?></a><?php endforeach; ?>
<a href="<?= e($source) ?>">Source code</a></nav></footer>
</body></html>
