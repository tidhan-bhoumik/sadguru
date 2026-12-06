<?php
require_once __DIR__ . '/sections.php';
function view_404() {
    http_response_code(404);
    page_head('Page not found', '', null);
    page_banner('Page not found', 'The page you are looking for does not exist.');
    echo '<section class="sec"><div class="wrap"><p><a class="btn btn-primary" href="' . e(url()) . '">Back to home</a> <a class="btn btn-line" href="' . e(url('products')) . '">View products</a></p></div></section>';
    page_foot();
}

function cat_card($c, $i) {
    $n = count(products_in($c['id']));
    return '<a class="card cat" href="' . e(url('products/' . $c['slug'])) . '">' .
        ($c['image'] ? '<img src="' . e(img($c['image'])) . '" alt="' . e($c['name']) . '" loading="lazy">' : '<div class="cat-n">' . sprintf('%02d', $i + 1) . '</div>') .
        '<h3>' . e($c['name']) . '</h3><p>' . e($c['short_desc']) . '</p><span class="more">' . $n . ' products ' . icon('arrow') . '</span></a>';
}
function prod_card($p) {
    return '<a class="card prod" href="' . e(url('product/' . $p['slug'])) . '">' .
        ($p['image'] ? '<img src="' . e(img($p['image'])) . '" alt="' . e($p['name']) . '" loading="lazy">' : ph($p['name'])) .
        '<h3>' . e($p['name']) . '</h3><p>' . e($p['short_desc']) . '</p><span class="more">View details ' . icon('arrow') . '</span></a>';
}

function view_home() {
    $site = setting('site_name');
    page_head($site, setting('hero_sub'), '');
    $hi = setting('hero_image'); $hv = setting('hero_video'); ?>
<section class="hero2">
  <?php if ($hv): ?><video class="hero-bg" autoplay muted loop playsinline preload="metadata"<?= $hi ? ' poster="' . e(img($hi)) . '"' : '' ?>><source src="<?= e(img($hv)) ?>"></video>
  <?php elseif ($hi): ?><img class="hero-bg" src="<?= e(img($hi)) ?>" alt="" fetchpriority="high"><?php endif; ?>
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="wrap"><div class="hero2-in">
    <?php if (setting('hero_eyebrow')): ?><p class="eyebrow"><?= e(setting('hero_eyebrow')) ?></p><?php endif; ?>
    <h1><?= e(setting('hero_title', $site)) ?></h1>
    <p class="hero-sub"><?= e(setting('hero_sub')) ?></p>
    <div class="btns">
      <a class="btn btn-accent btn-lg" href="<?= e(url('contact')) ?>">Get a quote <?= icon('arrow') ?></a>
      <a class="btn btn-wa btn-lg" href="<?= e(wa_link('Hello, I would like a quotation.')) ?>" target="_blank" rel="noopener"><?= social_icon('whatsapp') ?>WhatsApp us</a>
      <a class="btn btn-ghost btn-lg" href="<?= e(url('products')) ?>">View products</a>
    </div>
    <ul class="hero-chips">
      <li><?= icon('check') ?>Written quotations</li>
      <li><?= icon('check') ?>GST invoice</li>
      <li><?= icon('check') ?>Weighbridge slip</li>
    </ul>
  </div></div>
  <a class="scroll-cue" href="#after-hero" aria-label="Scroll down"><span></span></a>
</section>
<span id="after-hero"></span>
<div class="wrap"><div class="quick">
  <a href="<?= e(url('products')) ?>"><?= icon('home') ?><b>Products</b><span>Browse the full steel range</span></a>
  <a href="<?= e(url('rates')) ?>"><?= icon('form') ?><b>Live Rate</b><span>Today's basic rates</span></a>
  <a href="<?= e(url('verify-before-you-pay')) ?>"><?= icon('shield') ?><b>Verify Before You Pay</b><span>See our documents</span></a>
  <a href="<?= e(url('contact')) ?>"><?= icon('chat') ?><b>Contact</b><span>Send your requirement</span></a>
</div></div>
<?php
    foreach (rows('SELECT * FROM home_sections WHERE active = 1 ORDER BY sort, id') as $i => $s) echo render_section($s, $i);
    page_foot();
}

function post_card($p) {
    return '<a class="card post" href="' . e(url('blog/' . $p['slug'])) . '">' . ($p['image'] ? '<img src="' . e(img($p['image'])) . '" alt="" loading="lazy">' : '') .
        '<span class="muted sm">' . e(date('j F Y', strtotime($p['created']))) . '</span><h3>' . e($p['title']) . '</h3><p>' . e($p['excerpt']) . '</p><span class="more">Read more ' . icon('arrow') . '</span></a>';
}

function view_products() {
    page_head('Products', 'Steel products: TMT bars, structural steel, pipes, plates, sheets, wire and more.');
    page_banner('Our products', 'Browse by category. Ask for a written quotation on any item.');
    echo crumbs(['Products' => '']);
    echo '<section class="sec"><div class="wrap">';
    foreach (categories() as $c) {
        $ps = products_in($c['id']);
        echo '<div class="sec-head"><h2><a href="' . e(url('products/' . $c['slug'])) . '">' . e($c['name']) . '</a></h2><a class="link" href="' . e(url('products/' . $c['slug'])) . '">View category ' . icon('arrow') . '</a></div><div class="grid g4 mb">';
        foreach ($ps as $p) echo prod_card($p);
        echo '</div>';
    }
    echo '</div></section>';
    page_foot();
}

function view_category($slug) {
    $c = row('SELECT * FROM categories WHERE slug = ?', [$slug]);
    if (!$c) return view_404();
    page_head($c['name'], $c['short_desc']);
    page_banner($c['name'], $c['short_desc']);
    echo crumbs(['Products' => url('products'), $c['name'] => '']);
    echo '<section class="sec"><div class="wrap"><div class="grid g4">';
    foreach (products_in($c['id']) as $p) echo prod_card($p);
    echo '</div><h2 class="mt">Other categories</h2><div class="chips">';
    foreach (categories() as $o) if ($o['id'] != $c['id']) echo '<a href="' . e(url('products/' . $o['slug'])) . '">' . e($o['name']) . '</a>';
    echo '</div></div></section>';
    page_foot();
}

function view_product($slug) {
    $p = row('SELECT p.*, c.name AS cat_name, c.slug AS cat_slug FROM products p JOIN categories c ON c.id = p.category_id WHERE p.slug = ?', [$slug]);
    if (!$p) return view_404();
    page_head($p['name'], $p['short_desc']);
    echo crumbs(['Products' => url('products'), $p['cat_name'] => url('products/' . $p['cat_slug']), $p['name'] => '']); ?>
<section class="sec"><div class="wrap pd">
  <div class="pd-img"><?= $p['image'] ? '<img src="' . e(img($p['image'])) . '" alt="' . e($p['name']) . '">' : ph($p['name']) ?></div>
  <div class="pd-info">
    <p class="eyebrow"><?= e($p['cat_name']) ?></p>
    <h1><?= e($p['name']) ?></h1>
    <p class="lead"><?= e($p['short_desc']) ?></p>
    <?php if (trim($p['specs'])): ?><table class="specs"><?php foreach (preg_split('/\r?\n/', trim($p['specs'])) as $ln):
        if (trim($ln) === '') continue; $parts = explode(':', $ln, 2); ?>
      <tr><th><?= e(trim($parts[0])) ?></th><td><?= e(trim($parts[1] ?? '')) ?></td></tr><?php endforeach; ?></table><?php endif; ?>
    <div class="btns">
      <a class="btn btn-accent" href="#quote">Request quotation</a>
      <a class="btn btn-line" href="<?= e(wa_link('Hello, I would like a quotation for ' . $p['name'] . '.')) ?>" target="_blank" rel="noopener">WhatsApp</a>
    </div>
  </div>
</div></section>
<section class="sec sec-alt"><div class="wrap two">
  <div class="prose"><h2>About <?= e($p['name']) ?></h2><?= $p['description'] ?></div>
  <div id="quote" class="formbox"><h3>Request a quotation</h3><?= contact_form($p['name']) ?></div>
</div></section>
<?php $rel = array_filter(products_in($p['category_id']), function ($x) use ($p) { return $x['id'] != $p['id']; });
    if ($rel): ?>
<section class="sec"><div class="wrap"><h2>Related products</h2><div class="grid g4"><?php foreach (array_slice($rel, 0, 4) as $r) echo prod_card($r); ?></div></div></section>
<?php endif;
    page_foot();
}

function contact_form($product = '') {
    $o = '<form method="post" action="' . e(url('contact')) . '" class="form">' . csrf_field() .
        '<input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">' .
        '<label>Name *<input name="name" required maxlength="120"></label>' .
        '<label>Phone *<input name="phone" required maxlength="40" inputmode="tel"></label>' .
        '<label>Email<input name="email" type="email" maxlength="160"></label>' .
        '<label>Product<input name="product" value="' . e($product) . '" maxlength="200"></label>' .
        '<label>Message *<textarea name="message" rows="4" required maxlength="2000" placeholder="Size, grade, quantity and delivery location"></textarea></label>' .
        '<button class="btn btn-primary" type="submit">Send enquiry</button></form>';
    return $o;
}

function view_contact() {
    $msg = ''; $ok = isset($_GET['sent']);
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $last = $_SESSION['last_post'] ?? 0;
        if (!csrf_ok()) $msg = 'Your session expired. Please try again.';
        elseif (!empty($_POST['website'])) { header('Location: ' . url('contact?sent=1')); exit; }
        elseif (time() - $last < 8) $msg = 'Please wait a few seconds before sending again.';
        else {
            $n = trim($_POST['name'] ?? ''); $ph = trim($_POST['phone'] ?? ''); $em = trim($_POST['email'] ?? '');
            $pr = trim($_POST['product'] ?? ''); $ms = trim($_POST['message'] ?? '');
            if ($n === '' || $ph === '' || $ms === '') $msg = 'Please fill name, phone and message.';
            elseif ($em !== '' && !filter_var($em, FILTER_VALIDATE_EMAIL)) $msg = 'Please enter a valid email address.';
            else {
                q('INSERT INTO enquiries (name, phone, email, product, message) VALUES (?,?,?,?,?)', [mb_substr($n, 0, 120), mb_substr($ph, 0, 40), mb_substr($em, 0, 160), mb_substr($pr, 0, 200), mb_substr($ms, 0, 2000)]);
                $_SESSION['last_post'] = time();
                $to = setting('mail_to', setting('email'));
                if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
                    $body = "Name: $n\nPhone: $ph\nEmail: $em\nProduct: $pr\n\n$ms";
                    @mail($to, 'New enquiry from ' . setting('site_name'), $body, 'Content-Type: text/plain; charset=UTF-8');
                }
                header('Location: ' . url('contact?sent=1')); exit;
            }
        }
    }
    page_head('Contact Us', 'Send an enquiry or call us for a steel quotation.');
    page_banner('Contact us', 'Send the details of what you need and we will reply with a quotation.');
    echo crumbs(['Contact' => '']); ?>
<section class="sec"><div class="wrap two">
  <div class="formbox">
    <?php if ($ok): ?><div class="notice ok">Thank you. Your enquiry has been received and we will contact you soon.</div><?php endif; ?>
    <?php if ($msg): ?><div class="notice bad"><?= e($msg) ?></div><?php endif; ?>
    <h3>Enquiry form</h3><?= contact_form(trim($_GET['product'] ?? '')) ?>
  </div>
  <div class="prose">
    <h2>Reach us directly</h2>
    <ul class="contact big">
      <?php if (setting('phone')): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></li><?php endif; ?>
      <?php if (setting('email')): ?><li><?= icon('mail') ?><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></li><?php endif; ?>
      <?php if (setting('address')): ?><li><?= icon('pin') ?><span><?= nl2br(e(setting('address'))) ?></span></li><?php endif; ?>
      <li><?= icon('chat') ?><a href="<?= e(wa_link('Hello, I would like a quotation.')) ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></li>
    </ul>
  </div>
</div></section>
<?php page_foot();
}

function view_verify() {
    page_head('Verify Before You Pay', 'Documents a genuine steel supplier should show you before you make a payment.');
    page_banner('Verify before you pay', 'Check these documents with any steel supplier before sending money.');
    echo crumbs(['Verify Before You Pay' => '']);
    echo '<section class="sec"><div class="wrap"><p class="lead">Steel trading has fake firms, wrong bank accounts and short weight. Do not rely on trust alone. These are the documents any genuine supplier should be able to show you.</p><div class="grid g3">';
    foreach (rows('SELECT * FROM verify_docs ORDER BY sort, id') as $d) {
        echo '<div class="card doc">' . ($d['image'] ? '<a href="' . e(img($d['image'])) . '" target="_blank" rel="noopener"><img src="' . e(img($d['image'])) . '" alt="' . e($d['title']) . '" loading="lazy"></a>' : '') .
            '<h3>' . e($d['title']) . '</h3><p>' . e($d['body']) . '</p></div>';
    }
    echo '</div><p class="mt"><a class="btn btn-primary" href="' . e(url('contact')) . '">Ask for documents</a></p></div></section>';
    page_foot();
}

function view_areas() {
    page_head('Areas We Serve', 'Cities and regions where we supply steel.');
    page_banner('Areas we serve', 'Steel supply to these locations. Ask us if your location is not listed.');
    echo crumbs(['Areas We Serve' => '']);
    echo '<section class="sec"><div class="wrap">';
    $st = [];
    foreach (rows('SELECT * FROM locations ORDER BY state, city') as $l) $st[$l['state']][] = $l;
    foreach ($st as $s => $cities) {
        echo '<h2>' . e($s) . '</h2><div class="chips mb">';
        foreach ($cities as $c) echo '<a href="' . e(url('areas/' . $c['slug'])) . '">' . e($c['city']) . '</a>';
        echo '</div>';
    }
    if (!$st) echo '<p>No locations added yet.</p>';
    echo '</div></section>';
    page_foot();
}

function view_area($slug) {
    $l = row('SELECT * FROM locations WHERE slug = ?', [$slug]);
    if (!$l) return view_404();
    page_head('Steel Supplier in ' . $l['city'], 'TMT bars, structural steel, pipes, plates and wire supplied to ' . $l['city'] . ', ' . $l['state'] . '.');
    page_banner('Steel supply in ' . $l['city'], $l['state']);
    echo crumbs(['Areas We Serve' => url('areas'), $l['city'] => '']);
    echo '<section class="sec"><div class="wrap two"><div class="prose"><p>' . e(setting('site_name')) . ' supplies steel products to buyers in ' . e($l['city']) . ', ' . e($l['state']) . '. Send us the product, size, grade, quantity and delivery address in ' . e($l['city']) . ' and we will reply with a written quotation.</p><h2>Products available</h2><ul>';
    foreach (categories() as $c) echo '<li><a href="' . e(url('products/' . $c['slug'])) . '">' . e($c['name']) . '</a></li>';
    echo '</ul></div><div class="formbox"><h3>Request a quotation</h3>' . contact_form() . '</div></div></section>';
    page_foot();
}

function view_blog() {
    page_head('Blog', 'Steel buying guides, weight charts and market notes.');
    page_banner('Blog', 'Buying guides, weight charts and market notes.');
    echo crumbs(['Blog' => '']);
    echo '<section class="sec"><div class="wrap"><div class="grid g3">';
    $ps = rows('SELECT * FROM posts ORDER BY created DESC');
    foreach ($ps as $p) echo post_card($p);
    echo '</div>' . (!$ps ? '<p>No posts published yet.</p>' : '') . '</div></section>';
    page_foot();
}

function view_post($slug) {
    $p = row('SELECT * FROM posts WHERE slug = ?', [$slug]);
    if (!$p) return view_404();
    page_head($p['title'], $p['excerpt']);
    page_banner($p['title'], date('j F Y', strtotime($p['created'])));
    echo crumbs(['Blog' => url('blog'), $p['title'] => '']);
    echo '<section class="sec"><div class="wrap narrow prose">' . ($p['image'] ? '<img class="post-img" src="' . e(img($p['image'])) . '" alt="">' : '') . tokens($p['content']) . '</div></section>';
    page_foot();
}

function view_rates() {
    page_head('Steel Rates', 'Current basic steel rates.');
    page_banner('Steel rates', setting('rates_updated') ? 'Last updated ' . setting('rates_updated') : 'Indicative basic rates');
    echo crumbs(['Rates' => '']);
    $rates = rows('SELECT * FROM rates ORDER BY sort, id');
    echo '<section class="sec"><div class="wrap narrow">';
    if ($rates) {
        echo '<table class="specs wide"><tr><th>Item</th><th>Rate</th><th>Change</th></tr>';
        foreach ($rates as $r) echo '<tr><td>' . e($r['label']) . '</td><td><b>&#8377; ' . e($r['rate']) . '</b></td><td>' . e($r['note']) . '</td></tr>';
        echo '</table>';
    } else echo '<p>Rates are not published right now. Please call or send an enquiry for today\'s price.</p>';
    echo '<p class="muted">' . e(setting('rates_note')) . '</p><p><a class="btn btn-primary" href="' . e(url('contact')) . '">Get exact quotation</a></p></div></section>';
    page_foot();
}

function view_calculator() {
    page_head('Steel Weight Calculator', 'Calculate the weight of round bars, square bars, flats, plates and pipes.');
    page_banner('Steel weight calculator', 'Theoretical weight using a steel density of 7.85 g/cm3.');
    echo crumbs(['Weight Calculator' => '']); ?>
<section class="sec"><div class="wrap narrow">
  <form class="form calc" id="calc" onsubmit="return false">
    <label>Shape
      <select id="shape">
        <option value="round">Round bar</option><option value="square">Square bar</option>
        <option value="flat">Flat bar or plate</option><option value="pipe">Round pipe</option>
      </select></label>
    <label class="f-d">Diameter (mm)<input id="d" type="number" min="0" step="any"></label>
    <label class="f-a" hidden>Side (mm)<input id="a" type="number" min="0" step="any"></label>
    <label class="f-w" hidden>Width (mm)<input id="w" type="number" min="0" step="any"></label>
    <label class="f-od" hidden>Outer diameter (mm)<input id="od" type="number" min="0" step="any"></label>
    <label class="f-t" hidden>Thickness (mm)<input id="t" type="number" min="0" step="any"></label>
    <label>Length of one piece (metres)<input id="len" type="number" min="0" step="any" value="1"></label>
    <label>Number of pieces<input id="qty" type="number" min="1" step="1" value="1"></label>
  </form>
  <table class="specs wide"><tr><th>Weight per metre</th><td id="r1">-</td></tr><tr><th>Weight per piece</th><td id="r2">-</td></tr><tr><th>Total weight</th><td id="r3">-</td></tr></table>
  <p class="muted sm">Results are theoretical. Actual weight varies with mill tolerance. Confirm the exact quantity in your written quotation.</p>
  <p><a class="btn btn-primary" href="<?= e(url('contact')) ?>">Request quotation</a></p>
</div></section>
<script>
(function(){
var $=function(i){return document.getElementById(i)};
var show={round:['f-d'],square:['f-a'],flat:['f-w','f-t'],pipe:['f-od','f-t']};
function vis(){var s=$('shape').value;['f-d','f-a','f-w','f-od','f-t'].forEach(function(c){document.querySelector('.'+c).hidden=show[s].indexOf(c)<0});calc()}
function n(i){var v=parseFloat($(i).value);return isNaN(v)?0:v}
function calc(){
 var s=$('shape').value,pm=0;
 if(s==='round')pm=n('d')*n('d')*0.006165;
 if(s==='square')pm=n('a')*n('a')*0.00785;
 if(s==='flat')pm=n('w')*n('t')*0.00785;
 if(s==='pipe')pm=Math.max(n('od')-n('t'),0)*n('t')*0.02466;
 var pc=pm*n('len'),tot=pc*Math.max(n('qty'),0);
 $('r1').textContent=pm?pm.toFixed(3)+' kg/m':'-';
 $('r2').textContent=pc?pc.toFixed(2)+' kg':'-';
 $('r3').textContent=tot?tot.toFixed(2)+' kg ('+(tot/1000).toFixed(3)+' tonne)':'-';
}
document.getElementById('calc').addEventListener('input',calc);$('shape').addEventListener('change',vis);vis();
})();
</script>
<?php page_foot();
}

function view_cms($slug) {
    $p = row('SELECT * FROM pages WHERE slug = ?', [$slug]);
    if (!$p) return view_404();
    page_head($p['title'], $p['meta_desc']);
    page_banner($p['title']);
    echo crumbs([$p['title'] => '']);
    echo '<section class="sec"><div class="wrap narrow prose">' . tokens($p['content']) . '</div></section>';
    page_foot();
}

function view_sitemap() {
    header('Content-Type: application/xml; charset=utf-8');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? '') . BASE . '/';
    $u = ['', 'products', 'contact', 'verify-before-you-pay', 'areas', 'blog', 'rates', 'weight-calculator'];
    foreach (rows('SELECT slug FROM pages') as $r) $u[] = $r['slug'];
    foreach (categories() as $r) $u[] = 'products/' . $r['slug'];
    foreach (rows('SELECT slug FROM products') as $r) $u[] = 'product/' . $r['slug'];
    foreach (rows('SELECT slug FROM locations') as $r) $u[] = 'areas/' . $r['slug'];
    foreach (rows('SELECT slug FROM posts') as $r) $u[] = 'blog/' . $r['slug'];
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($u as $x) echo '<url><loc>' . e($host . $x) . '</loc></url>';
    echo '</urlset>';
}
function view_robots() {
    header('Content-Type: text/plain; charset=utf-8');
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    echo "User-agent: *\nDisallow: " . BASE . "/admin/\nSitemap: $scheme://" . ($_SERVER['HTTP_HOST'] ?? '') . BASE . "/sitemap.xml\n";
}
