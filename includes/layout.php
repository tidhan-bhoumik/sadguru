<?php
function fonts_list() {
    return ['Archivo', 'Inter', 'Roboto', 'Roboto Condensed', 'Barlow', 'Barlow Condensed', 'Open Sans', 'Source Sans 3', 'Poppins', 'Montserrat', 'Noto Serif', 'Merriweather', 'Oswald', 'Work Sans', 'IBM Plex Sans'];
}
function nav_subs() {
    $s = [];
    $cats = categories();
    if ($cats) { $s['/products'] = array_map(function ($c) { return [$c['name'], url('products/' . $c['slug'])]; }, $cats); $s['/products'][] = ['All products', url('products'), 1]; }
    $pg = rows("SELECT title, slug FROM pages WHERE slug NOT IN ('privacy-policy','terms-and-conditions') ORDER BY id");
    if ($pg) $s['/about'] = array_map(function ($p) { return [$p['title'], url($p['slug'])]; }, $pg);
    $loc = rows('SELECT city, slug FROM locations ORDER BY state, city LIMIT 12');
    if ($loc) { $s['/areas'] = array_map(function ($l) { return [$l['city'], url('areas/' . $l['slug'])]; }, $loc); $s['/areas'][] = ['All locations', url('areas'), 1]; }
    $vd = rows('SELECT title FROM verify_docs ORDER BY sort, id LIMIT 8');
    if ($vd) $s['/verify-before-you-pay'] = array_map(function ($d) { return [$d['title'], url('verify-before-you-pay')]; }, $vd);
    return $s;
}
function nav_caret() { return '<svg class="car" viewBox="0 0 12 8" aria-hidden="true"><path d="M1 1.5l5 5 5-5" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>'; }
function nav_mega_html() {
    $by = [];
    foreach (rows('SELECT name, slug, category_id, extra_cats FROM products ORDER BY sort, name') as $p) {
        $ids = array_filter(array_merge([$p['category_id']], explode(',', (string)$p['extra_cats'])));
        foreach (array_unique($ids) as $cid) $by[(int)$cid][] = $p;
    }
    $o = '<div class="mega"><div class="mega-in"><div class="mega-h">' . icon('form') . '<span>Products by category</span></div><div class="mega-g">';
    foreach (categories() as $c) {
        $o .= '<div class="mega-c"><a class="mega-t" href="' . e(url('products/' . $c['slug'])) . '">' . e($c['name']) . '</a><ul>';
        foreach ($by[(int)$c['id']] ?? [] as $p) $o .= '<li><a href="' . e(url('product/' . $p['slug'])) . '">' . e($p['name']) . '</a></li>';
        $o .= '</ul></div>';
    }
    return $o . '</div><div class="mega-f"><p>Not sure which steel you need? <b>Send us your requirement and we will quote in writing.</b></p><a class="mega-l" href="' . e(url('products')) . '">View all products ' . icon('arrow') . '</a></div></div></div>';
}
function nav_sub_html($sub) {
    $o = '<ul class="sub">';
    foreach ($sub as $x) $o .= '<li' . (!empty($x[2]) ? ' class="all"' : '') . '><a href="' . e($x[1]) . '">' . e($x[0]) . '</a></li>';
    return $o . '</ul>';
}
function nav_active($link) {
    $cur = trim($GLOBALS['route_path'] ?? '', '/');
    $l = trim($link, '/');
    if ($l === '') return $cur === '';
    return $cur === $l || strpos($cur, $l . '/') === 0;
}
function page_head($title, $desc = '', $path = null) {
    $site = setting('site_name');
    $full = ($title === $site || $title === '') ? $site . ' | ' . setting('tagline') : $title . ' | ' . $site;
    $hf = setting('font_heading', 'Poppins'); $bf = setting('font_body', 'Inter');
    if ($hf === 'Noto Serif') $hf = 'Poppins'; /* upgraded default heading font */
    if ($bf === 'Noto Serif') $bf = 'Inter';
    $fam = array_unique([$hf, $bf]);
    $gf = 'https://fonts.googleapis.com/css2?' . implode('&', array_map(function ($f) { return 'family=' . str_replace(' ', '+', $f) . ':wght@400;500;600;700;800'; }, $fam)) . '&display=swap';
    $fav = setting('favicon') ? img(setting('favicon')) : url('assets/img/favicon.svg');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $canon = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? '') . BASE . '/' . ltrim($path ?? ($GLOBALS['route_path'] ?? ''), '/');
    ?><!doctype html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($full) ?></title>
<?php if ($desc): ?><meta name="description" content="<?= e($desc) ?>"><?php endif; ?>
<link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:title" content="<?= e($full) ?>"><meta property="og:site_name" content="<?= e($site) ?>"><meta property="og:type" content="website">
<link rel="icon" href="<?= e($fav) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="<?= e($gf) ?>">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>?v=<?= (int)@filemtime(ROOT . '/assets/css/style.css') ?>">
<style>:root{--c1:<?= e(setting('color_primary', '#2d3a66')) ?>;--c2:<?= e(setting('color_accent', '#ee7330')) ?>;--fh:'<?= e($hf) ?>',<?= in_array($hf, ['Noto Serif', 'Merriweather']) ? 'Georgia,serif' : 'system-ui,sans-serif' ?>;--fb:'<?= e($bf) ?>',<?= in_array($bf, ['Noto Serif', 'Merriweather']) ? 'Georgia,serif' : 'system-ui,sans-serif' ?>}</style>
</head><body>
<?php
    $phone = setting('phone'); $mail = setting('email');
    if ($phone || $mail): ?>
<div class="topbar"><div class="wrap">
  <span><?php if ($phone): ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $phone)) ?>"><?= icon('phone') ?><?= e($phone) ?></a><?php endif; ?>
  <?php if ($mail): ?><a href="mailto:<?= e($mail) ?>"><?= icon('mail') ?><?= e($mail) ?></a><?php endif; ?></span>
  <span class="tb-r"><?php if (setting('gstin')): ?><span class="hide-m">GSTIN <?= e(setting('gstin')) ?></span><?php endif; ?><span class="soc-i hide-m"><?= social_links() ?></span></span>
</div></div>
<?php endif; ?>
<header class="site-header"><div class="wrap hdr">
  <a class="brand" href="<?= e(url()) ?>">
    <?php if (setting('logo')): ?><img src="<?= e(img(setting('logo'))) ?>" alt="<?= e($site) ?>"><?php else: ?><span class="brand-t"><?= e($site) ?></span><?php endif; ?>
  </a>
  <button class="nav-toggle" aria-label="Menu" aria-expanded="false"><?= icon('menu') ?></button>
  <nav class="nav" id="nav"><ul>
  <?php $subs = nav_subs();
  foreach (rows("SELECT * FROM menu_items WHERE location='header' ORDER BY sort, id") as $m):
      $sub = $subs['/' . trim($m['link'], '/')] ?? []; ?>
    <?php $isMega = $sub && trim($m['link'], '/') === 'products'; ?>
    <li class="<?= $sub ? 'has-sub ' : '' ?><?= $isMega ? 'mega-li ' : '' ?><?= nav_active($m['link']) ? 'on' : '' ?>">
      <a href="<?= e(preg_match('~^https?://~', $m['link']) ? $m['link'] : url($m['link'])) ?>"><?= e($m['label']) ?><?= $sub ? nav_caret() : '' ?></a>
      <?= $isMega ? nav_mega_html() : ($sub ? nav_sub_html($sub) : '') ?>
    </li>
  <?php endforeach;
  $more = rows("SELECT * FROM menu_items WHERE location='more' ORDER BY sort, id");
  if ($more): ?>
    <li class="has-sub"><a href="#more" class="more-l">More<?= nav_caret() ?></a>
      <ul class="sub"><?php foreach ($more as $m): ?><li><a href="<?= e(preg_match('~^https?://~', $m['link']) ? $m['link'] : url($m['link'])) ?>"><?= e($m['label']) ?></a></li><?php endforeach; ?></ul>
    </li>
  <?php endif; ?>
  </ul>
  <a class="btn btn-accent nav-cta" href="<?= e(url('admin/')) ?>"><?= icon('lock') ?>Admin Login</a>
  </nav>
</div></header>
<main>
<?php }

function page_foot() {
    $site = setting('site_name'); ?>
</main>
<footer class="site-footer">
  <div class="wrap fcols">
    <div>
      <div class="f-brand"><?= e($site) ?></div>
      <p><?= e(setting('footer_about')) ?></p>
      <div class="soc-i soc-f"><?= social_links() ?></div>
    </div>
    <div><h4>Company</h4><ul>
      <?php foreach (rows("SELECT * FROM menu_items WHERE location='footer' ORDER BY sort, id") as $m): ?>
      <li><a href="<?= e(preg_match('~^https?://~', $m['link']) ? $m['link'] : url($m['link'])) ?>"><?= e($m['label']) ?></a></li><?php endforeach; ?>
    </ul></div>
    <div><h4>Products</h4><ul>
      <?php foreach (array_slice(categories(), 0, 7) as $c): ?><li><a href="<?= e(url('products/' . $c['slug'])) ?>"><?= e($c['name']) ?></a></li><?php endforeach; ?>
      <li><a href="<?= e(url('products')) ?>">All products</a></li>
    </ul></div>
    <div><h4>Contact</h4><ul class="contact">
      <?php if (setting('phone')): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li><?php endif; ?>
      <?php if (setting('email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li><?php endif; ?>
      <?php if (setting('address')): ?><li><?= icon('pin') ?><span><?= nl2br(e(setting('address'))) ?></span></li><?php endif; ?>
      <?php if (setting('gstin')): ?><li><span>GSTIN: <?= e(setting('gstin')) ?></span></li><?php endif; ?>
      <?php if (setting('udyam')): ?><li><span>Udyam: <?= e(setting('udyam')) ?></span></li><?php endif; ?>
    </ul></div>
  </div>
  <div class="fbar"><div class="wrap">
    <span>&copy; <?= date('Y') ?> <?= e($site) ?>. All rights reserved.</span>
    <span><a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a><a href="<?= e(url('terms-and-conditions')) ?>">Terms and Conditions</a></span>
  </div></div>
</footer>
<div class="fab">
  <a class="fab-wa" href="<?= e(wa_link('Hello, I would like a quotation.')) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><?= social_icon('whatsapp') ?><span>Chat with us</span></a>
  <button class="fab-up" type="button" aria-label="Back to top"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 15l6-6 6 6"/></svg></button>
</div>
<nav class="mbar" aria-label="Quick links">
  <a href="<?= e(url()) ?>"><?= icon('home') ?>Home</a>
  <?php if (setting('phone')): ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', setting('phone'))) ?>"><?= icon('phone') ?>Call</a><?php endif; ?>
  <a href="<?= e(wa_link('Hello, I would like a quotation.')) ?>" target="_blank" rel="noopener"><?= icon('chat') ?>WhatsApp</a>
  <a href="<?= e(url('contact')) ?>"><?= icon('form') ?>Enquiry</a>
</nav>
<script src="<?= e(url('assets/js/main.js')) ?>?v=<?= (int)@filemtime(ROOT . '/assets/js/main.js') ?>"></script>
</body></html>
<?php }

function ph($label) {
    return '<div class="ph"><span>' . e($label) . '</span></div>';
}
function crumbs($items) {
    $o = '<nav class="crumbs"><div class="wrap"><a href="' . e(url()) . '">Home</a>';
    foreach ($items as $l => $u) $o .= $u ? '<a href="' . e($u) . '">' . e($l) . '</a>' : '<span>' . e($l) . '</span>';
    return $o . '</div></nav>';
}
function page_banner($title, $sub = '') {
    echo '<section class="banner"><div class="wrap"><h1>' . e($title) . '</h1>' . ($sub ? '<p>' . e($sub) . '</p>' : '') . '</div></section>';
}
