<?php
define('BASE', rtrim(str_replace('\\', '/', dirname(dirname($_SERVER['SCRIPT_NAME']))), '/'));
require dirname(__DIR__) . '/includes/core.php';
require dirname(__DIR__) . '/includes/layout.php';

function au($p = '') { return BASE . '/admin/' . ($p !== '' ? '?p=' . $p : ''); }
function go($p = '', $m = '') { if ($m) $_SESSION['flash'] = $m; header('Location: ' . au($p)); exit; }

$KINDS = ['legal' => 'Registered business strip (GSTIN, Udyam)', 'rates' => 'Daily rates', 'about' => 'About us (with Why choose us points)', 'split' => 'Image and text (add items as a tick list)',
  'categories' => 'Product categories', 'steps' => 'Steps (how it works)', 'cards' => 'Cards with images', 'gallery' => 'Photo gallery', 'banner' => 'Full width image banner with button',
  'verify' => 'Verify before you pay', 'brands' => 'Brands', 'testimonials' => 'Testimonials', 'faq' => 'Questions and answers', 'areas' => 'Areas we serve', 'blog' => 'Latest blog posts', 'cta' => 'Quotation bar'];
$ENT = [
 'categories' => ['t' => 'Categories', 'slug' => 'name', 'order' => 'sort, name', 'cols' => ['name' => 'Name', 'slug' => 'Slug'], 'f' => [
   ['name', 'Name', 'text'], ['slug', 'URL slug (leave empty to create automatically)', 'text'], ['short_desc', 'Short description', 'text'], ['image', 'Image', 'image'], ['sort', 'Sort order', 'number']]],
 'products' => ['t' => 'Products', 'slug' => 'name', 'order' => 'category_id, sort, name', 'cols' => ['name' => 'Name', 'category_id' => 'Main category'], 'f' => [
   ['name', 'Product name', 'text'], ['slug', 'URL slug (leave empty to create automatically)', 'text'], ['category_id', 'Main category', 'cat'], ['extra_cats', 'Also show in these categories', 'multicat'],
   ['short_desc', 'Short description', 'text'], ['specs', 'Specifications (one per line, written as Label: value)', 'textarea'], ['description', 'Description (HTML allowed)', 'html'], ['image', 'Product image', 'image'], ['sort', 'Sort order', 'number']]],
 'pages' => ['t' => 'Pages', 'slug' => 'title', 'order' => 'title', 'cols' => ['title' => 'Title', 'slug' => 'Slug'], 'f' => [
   ['title', 'Title', 'text'], ['slug', 'URL slug', 'text'], ['meta_desc', 'Search description', 'text'], ['content', 'Content (HTML allowed; {site_name}, {phone}, {email}, {address} are filled in automatically)', 'html']]],
 'menu_items' => ['t' => 'Menu links', 'order' => 'location, sort', 'cols' => ['location' => 'Where', 'label' => 'Label', 'link' => 'Link'], 'f' => [
   ['label', 'Label', 'text'], ['location', 'Show in', 'select', ['header' => 'Header menu', 'more' => 'Header: More dropdown', 'footer' => 'Footer links']], ['link', 'Link (example: /about or https://example.com)', 'text'], ['sort', 'Sort order', 'number']]],
 'rates' => ['t' => 'Daily rates', 'order' => 'sort, id', 'cols' => ['label' => 'Item', 'rate' => 'Rate', 'note' => 'Change'], 'f' => [
   ['label', 'Item (example: TMT Raipur)', 'text'], ['rate', 'Rate', 'text'], ['note', 'Change note (example: down 300)', 'text'], ['sort', 'Sort order', 'number']]],
 'home_sections' => ['t' => 'Home sections', 'order' => 'sort, id', 'cols' => ['kind' => 'Type', 'title' => 'Heading', 'sort' => 'Order', 'active' => 'Shown'], 'f' => [
   ['kind', 'Section type', 'select', $KINDS], ['eyebrow', 'Small label above the heading', 'text'], ['title', 'Heading', 'text'], ['body', 'Text', 'textarea'],
   ['image', 'Image (used by About, Image and text, and Banner)', 'image'], ['btn_text', 'Button or link text', 'text'], ['btn_link', 'Button or link address (example: /contact)', 'text'],
   ['style', 'Background', 'select', ['light' => 'White', 'alt' => 'Light grey', 'dark' => 'Dark colour']], ['side', 'Image side (About, Image and text)', 'select', ['right' => 'Image on the right', 'left' => 'Image on the left']],
   ['sort', 'Order on the page (smallest first)', 'number'], ['active', 'Show on website', 'select', ['1' => 'Yes', '0' => 'No']]]],
 'section_items' => ['t' => 'Section items', 'order' => 'section_id, sort, id', 'cols' => ['title' => 'Title', 'section_id' => 'Section', 'sort' => 'Order'], 'f' => [
   ['section_id', 'Add to which section', 'sec'], ['title', 'Title (or photo caption)', 'text'], ['body', 'Text', 'textarea'], ['image', 'Image', 'image'], ['link', 'Link (optional)', 'text'], ['sort', 'Order (smallest first)', 'number']]],
 'brands' => ['t' => 'Brands', 'order' => 'sort, id', 'cols' => ['name' => 'Name'], 'f' => [['name', 'Brand name', 'text'], ['image', 'Logo', 'image'], ['sort', 'Sort order', 'number']]],
 'testimonials' => ['t' => 'Testimonials', 'order' => 'sort, id', 'cols' => ['name' => 'Name', 'role' => 'Role'], 'f' => [
   ['name', 'Customer name', 'text'], ['role', 'Role or company', 'text'], ['body', 'What the customer said', 'textarea'], ['sort', 'Sort order', 'number']]],
 'posts' => ['t' => 'Blog posts', 'slug' => 'title', 'order' => 'created DESC', 'cols' => ['title' => 'Title', 'created' => 'Date'], 'f' => [
   ['title', 'Title', 'text'], ['slug', 'URL slug (leave empty to create automatically)', 'text'], ['excerpt', 'Short summary', 'text'], ['content', 'Content (HTML allowed)', 'html'], ['image', 'Cover image', 'image']]],
 'verify_docs' => ['t' => 'Verify documents', 'order' => 'sort, id', 'cols' => ['title' => 'Title'], 'f' => [
   ['title', 'Title', 'text'], ['body', 'Short explanation', 'text'], ['image', 'Document image (cheque, invoice, certificate)', 'image'], ['sort', 'Sort order', 'number']]],
 'locations' => ['t' => 'Areas served', 'slug' => 'city', 'order' => 'state, city', 'cols' => ['state' => 'State', 'city' => 'City'], 'f' => [
   ['city', 'City', 'text'], ['state', 'State', 'text'], ['slug', 'URL slug (leave empty to create automatically)', 'text']]],
];
$PROTECTED_PAGES = ['privacy-policy', 'terms-and-conditions'];

$SET = [
 'Business details' => [['site_name', 'Business name', 'text'], ['tagline', 'Short tagline (used in the browser title)', 'text'], ['phone', 'Phone number', 'text'], ['whatsapp', 'WhatsApp number (with country code, digits only)', 'text'],
   ['email', 'Email address', 'text'], ['mail_to', 'Send enquiry alerts to (email)', 'text'], ['address', 'Address', 'textarea'], ['gstin', 'GSTIN', 'text'], ['udyam', 'Udyam number', 'text']],
 'Branding' => [['logo', 'Logo image', 'image'], ['favicon', 'Favicon (PNG or ICO, square)', 'image'], ['color_primary', 'Main colour', 'color'], ['color_accent', 'Accent colour', 'color'], ['font_heading', 'Heading font', 'font'], ['font_body', 'Body font', 'font']],
 'Home page' => [['hero_title', 'Main heading', 'text'], ['hero_sub', 'Text under the heading', 'textarea'], ['hero_eyebrow', 'Small label above the main heading (optional)', 'text'], ['hero_image', 'Background photo (optional)', 'image'], ['hero_video', 'Background video (optional, MP4 or WebM, keep under 20 MB)', 'video'], ['about_image', 'About section image', 'image'], ['about_home', 'About text on the home page', 'textarea'],
   ['why1_t', 'Point 1 title', 'text'], ['why1_d', 'Point 1 text', 'text'], ['why2_t', 'Point 2 title', 'text'], ['why2_d', 'Point 2 text', 'text'], ['why3_t', 'Point 3 title', 'text'], ['why3_d', 'Point 3 text', 'text']],
 'Rates' => [['rates_note', 'Note shown under the rates', 'textarea']],
 'Footer and social links' => [['footer_about', 'Footer text', 'textarea'], ['facebook', 'Facebook URL', 'text'], ['instagram', 'Instagram URL', 'text'], ['youtube', 'YouTube URL', 'text'], ['linkedin', 'LinkedIn URL', 'text'], ['twitter', 'X (Twitter) URL', 'text']],
];

// ---------- auth ----------
$p = $_GET['p'] ?? '';
if ($p === 'logout') { session_destroy(); header('Location: ' . au()); exit; }
if (empty($_SESSION['admin'])) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
        if (!csrf_ok()) $err = 'Session expired. Try again.';
        elseif ($_SESSION['tries'] > 8) $err = 'Too many attempts. Close the browser and try later.';
        else {
            $u = row('SELECT * FROM admins WHERE username = ?', [trim($_POST['u'] ?? '')]);
            if ($u && password_verify($_POST['pw'] ?? '', $u['pass'])) {
                session_regenerate_id(true);
                $_SESSION['admin'] = $u['id']; $_SESSION['tries'] = 0; header('Location: ' . au()); exit;
            }
            $err = 'Wrong username or password.'; usleep(600000);
        }
    }
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin login</title>
<style>body{font-family:system-ui,Arial,sans-serif;background:#eef1f4;margin:0;display:grid;place-items:center;min-height:100vh}
form{background:#fff;border:1px solid #d5dbe2;border-radius:6px;padding:28px;width:min(360px,92%)}h1{font-size:20px;margin:0 0 16px}
label{display:block;font-size:13px;font-weight:600;margin-top:12px}input{width:100%;box-sizing:border-box;padding:10px;margin-top:4px;border:1px solid #b9c2cc;border-radius:4px;font-size:15px}
button{margin-top:18px;width:100%;background:#163a5f;color:#fff;border:0;padding:11px;border-radius:4px;font-size:15px;cursor:pointer}.e{background:#fdecea;border:1px solid #f3b5ae;padding:9px;border-radius:4px;font-size:14px}</style></head>
<body><form method="post"><h1>Admin login</h1><?php if ($err): ?><div class="e"><?= e($err) ?></div><?php endif; ?><?= csrf_field() ?>
<label>Username<input name="u" autofocus required></label><label>Password<input name="pw" type="password" required></label><button>Log in</button></form></body></html><?php
    exit;
}

// ---------- actions ----------
function save_entity($key, $id) {
    global $ENT, $PROTECTED_PAGES;
    $E = $ENT[$key]; $cur = $id ? row("SELECT * FROM `$key` WHERE id = ?", [$id]) : [];
    $vals = [];
    foreach ($E['f'] as $f) {
        $n = $f[0]; $t = $f[2];
        if ($t === 'image') { $vals[$n] = !empty($_POST['rm_' . $n]) ? '' : upload($n, $cur[$n] ?? ''); }
        elseif ($t === 'multicat') { $vals[$n] = implode(',', array_map('intval', $_POST[$n] ?? [])); }
        elseif ($t === 'number' || $t === 'cat' || $t === 'sec') { $vals[$n] = (int)($_POST[$n] ?? 0); }
        elseif ($t === 'select') { $vals[$n] = array_key_exists($_POST[$n] ?? '', $f[3]) ? $_POST[$n] : array_key_first($f[3]); }
        else { $vals[$n] = trim($_POST[$n] ?? ''); }
    }
    $first = $E['f'][0][0];
    if ($vals[$first] === '') return 'Please fill in "' . $E['f'][0][1] . '".';
    if ($key === 'products' && !$vals['category_id']) return 'Please choose a main category.';
    if ($key === 'section_items' && !$vals['section_id']) return 'Please choose a section.';
    if (isset($E['slug'])) {
        $s = $vals['slug'] !== '' ? $vals['slug'] : $vals[$E['slug']];
        if ($key === 'pages' && $cur && in_array($cur['slug'], $PROTECTED_PAGES, true)) $s = $cur['slug'];
        $vals['slug'] = unique_slug($key, slugify($s), $id);
    }
    if ($id) {
        $set = implode(', ', array_map(function ($c) { return "`$c` = ?"; }, array_keys($vals)));
        q("UPDATE `$key` SET $set WHERE id = ?", array_merge(array_values($vals), [$id]));
    } else {
        $cols = implode(', ', array_map(function ($c) { return "`$c`"; }, array_keys($vals)));
        q("INSERT INTO `$key` ($cols) VALUES (" . implode(',', array_fill(0, count($vals), '?')) . ')', array_values($vals));
    }
    if ($key === 'rates') set_setting('rates_updated', date('j M Y, g:i A'));
    return '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) go($p, 'Session expired, please try again.');
    $key = $_GET['e'] ?? ''; $id = (int)($_GET['id'] ?? 0);
    if ($p === 'save' && isset($ENT[$key])) {
        $m = save_entity($key, $id);
        if ($m) { $_SESSION['flash'] = $m; header('Location: ' . au('edit&e=' . $key . ($id ? '&id=' . $id : ''))); exit; }
        go('list&e=' . $key, 'Saved.');
    }
    if ($p === 'delete' && isset($ENT[$key]) && $id) {
        $r = row("SELECT * FROM `$key` WHERE id = ?", [$id]);
        if ($key === 'pages' && $r && in_array($r['slug'], $PROTECTED_PAGES, true)) go('list&e=pages', 'The privacy policy and terms pages cannot be deleted. Edit them instead.');
        if ($key === 'categories' && row('SELECT id FROM products WHERE category_id = ?', [$id])) go('list&e=categories', 'This category still has products. Move or delete them first.');
        q("DELETE FROM `$key` WHERE id = ?", [$id]);
        if ($key === 'rates') set_setting('rates_updated', date('j M Y, g:i A'));
        go('list&e=' . $key, 'Deleted.');
    }
    if ($p === 'settings') {
        foreach ($SET as $grp => $fields) foreach ($fields as $f) {
            [$n, $l, $t] = $f;
            if ($t === 'image') { set_setting($n, !empty($_POST['rm_' . $n]) ? '' : upload($n, setting($n))); continue; }
            if ($t === 'video') { set_setting($n, !empty($_POST['rm_' . $n]) ? '' : upload_video($n, setting($n))); continue; }
            $v = trim($_POST[$n] ?? '');
            if ($t === 'color' && !preg_match('/^#[0-9a-fA-F]{6}$/', $v)) $v = setting($n);
            if ($t === 'font' && !in_array($v, fonts_list(), true)) $v = setting($n);
            set_setting($n, $v);
        }
        go('settings', 'Settings saved.');
    }
    if ($p === 'enq_delete') { q('DELETE FROM enquiries WHERE id = ?', [$id]); go('enquiries', 'Deleted.'); }
    if ($p === 'password') {
        $u = row('SELECT * FROM admins WHERE id = ?', [$_SESSION['admin']]);
        if (!password_verify($_POST['old'] ?? '', $u['pass'])) go('password', 'Current password is wrong.');
        if (strlen($_POST['new'] ?? '') < 8) go('password', 'New password must be at least 8 characters.');
        q('UPDATE admins SET pass = ? WHERE id = ?', [password_hash($_POST['new'], PASSWORD_DEFAULT), $u['id']]);
        go('password', 'Password changed.');
    }
}

// ---------- views ----------
function field_html($f, $val) {
    [$n, $l, $t] = $f;
    $o = '<label>' . e($l);
    if ($t === 'textarea') $o .= '<textarea name="' . $n . '" rows="4">' . e($val) . '</textarea>';
    elseif ($t === 'html') $o .= '<textarea name="' . $n . '" rows="12" class="code">' . e($val) . '</textarea>';
    elseif ($t === 'number') $o .= '<input type="number" name="' . $n . '" value="' . e($val === '' ? 0 : $val) . '">';
    elseif ($t === 'color') $o .= '<input type="color" name="' . $n . '" value="' . e($val ?: '#000000') . '" class="color">';
    elseif ($t === 'font') { $o .= '<select name="' . $n . '">'; foreach (fonts_list() as $fn) $o .= '<option' . ($fn === $val ? ' selected' : '') . '>' . e($fn) . '</option>'; $o .= '</select>'; }
    elseif ($t === 'select') { $o .= '<select name="' . $n . '">'; foreach ($f[3] as $k => $lab) $o .= '<option value="' . e($k) . '"' . ($k == $val ? ' selected' : '') . '>' . e($lab) . '</option>'; $o .= '</select>'; }
    elseif ($t === 'cat') { $o .= '<select name="' . $n . '"><option value="0">Choose...</option>'; foreach (categories() as $c) $o .= '<option value="' . $c['id'] . '"' . ($c['id'] == $val ? ' selected' : '') . '>' . e($c['name']) . '</option>'; $o .= '</select>'; }
    elseif ($t === 'multicat') { $sel = array_filter(explode(',', (string)$val)); $o .= '<span class="checks">'; foreach (categories() as $c) $o .= '<span><input type="checkbox" name="' . $n . '[]" value="' . $c['id'] . '"' . (in_array((string)$c['id'], $sel, true) ? ' checked' : '') . '> ' . e($c['name']) . '</span>'; $o .= '</span>'; }
    elseif ($t === 'sec') {
        global $KINDS; $o .= '<select name="' . $n . '"><option value="0">Choose...</option>';
        foreach (rows("SELECT id, title, kind FROM home_sections WHERE kind IN ('split','steps','cards','gallery','faq') ORDER BY sort, id") as $sx) $o .= '<option value="' . $sx['id'] . '"' . ($sx['id'] == $val ? ' selected' : '') . '>' . e(($sx['title'] !== '' ? $sx['title'] : 'Untitled') . ' (' . ($KINDS[$sx['kind']] ?? $sx['kind']) . ')') . '</option>';
        $o .= '</select>';
    }
    elseif ($t === 'video') {
        $o .= ($val ? '<span class="thumb"><video src="' . e(img($val)) . '" style="height:60px" muted></video><span><input type="checkbox" name="rm_' . $n . '" value="1"> Remove current video</span></span>' : '') . '<input type="file" name="' . $n . '" accept="video/mp4,video/webm">';
    }
    elseif ($t === 'image') {
        $o .= ($val ? '<span class="thumb"><img src="' . e(img($val)) . '" alt=""><span><input type="checkbox" name="rm_' . $n . '" value="1"> Remove current image</span></span>' : '') . '<input type="file" name="' . $n . '" accept="image/*,.ico">';
    } else $o .= '<input name="' . $n . '" value="' . e($val) . '">';
    return $o . '</label>';
}

function a_head($title) {
    global $p; $nav = ['' => 'Dashboard', 'settings' => 'Site settings', 'enquiries' => 'Enquiries'];
    $ents = ['home_sections', 'section_items', 'categories', 'products', 'pages', 'menu_items', 'rates', 'brands', 'testimonials', 'posts', 'verify_docs', 'locations'];
    global $ENT; $e = $_GET['e'] ?? '';
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> | Admin</title>
<style>
body{margin:0;font-family:system-ui,Arial,sans-serif;background:#f1f4f7;color:#1c2530;font-size:13px;line-height:1.45}
.side{position:fixed;left:0;top:0;bottom:0;width:176px;background:#0f1c2b;padding:14px 0;overflow:auto}
.side b{display:block;color:#fff;padding:0 14px 10px;font-size:14px}.side a{display:block;color:#b9c4d0;padding:6px 14px;text-decoration:none;font-size:13px}
.side a:hover,.side a.on{background:#1d2f44;color:#fff}.side hr{border:0;border-top:1px solid #243548;margin:8px 0}
.main{margin-left:176px;padding:16px 20px;max-width:820px}
h1{font-size:18px;margin:0 0 12px}h2{font-size:15px;margin:18px 0 8px}
.box{background:#fff;border:1px solid #d5dbe2;border-radius:5px;padding:14px;margin-bottom:12px}
table{border-collapse:collapse;width:100%;background:#fff}th,td{border-bottom:1px solid #e4e8ed;padding:6px 8px;text-align:left;vertical-align:top}th{background:#f6f8fa;font-size:12px}
.btn{display:inline-block;background:#163a5f;color:#fff;border:0;border-radius:4px;padding:6px 12px;font-size:12.5px;cursor:pointer;text-decoration:none}
.btn.sec{background:#fff;color:#163a5f;border:1px solid #163a5f}.btn.del{background:#fff;color:#a32217;border:1px solid #d9a39e}.btn.sm{padding:3px 8px;font-size:12px}
label{display:block;font-weight:600;font-size:12px;margin-bottom:10px}
input:not([type=checkbox]):not([type=color]):not([type=file]),textarea,select{display:block;width:100%;box-sizing:border-box;margin-top:3px;padding:6px 8px;border:1px solid #b9c2cc;border-radius:4px;font:inherit;font-size:13px;font-weight:400}
input[type=file]{margin-top:4px;font-size:12px}input.color{width:64px;height:30px;padding:2px}textarea.code{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:12px}
.flash{background:#e8f4ec;border:1px solid #a9d3b5;padding:7px 12px;border-radius:4px;margin-bottom:12px}
.thumb{display:flex;gap:10px;align-items:center;margin:4px 0;font-weight:400}.thumb img{height:38px;border:1px solid #ccd3da}
.checks{display:grid;grid-template-columns:1fr 1fr 1fr;gap:3px 10px;margin-top:4px;font-weight:400}.inl{display:inline}
.ok{color:#1e7a3c}.no{color:#a32217}.muted{color:#5f6b78;font-size:12px}.top{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
@media(max-width:800px){.side{position:static;width:auto}.main{margin:0;padding:12px}.checks{grid-template-columns:1fr}}
</style></head><body>
<div class="side"><b>Admin panel</b>
<?php foreach ($nav as $k => $l): ?><a href="<?= au($k) ?>" class="<?= $p === $k ? 'on' : '' ?>"><?= e($l) ?></a><?php endforeach; ?><hr>
<?php foreach ($ents as $k): ?><a href="<?= au('list&e=' . $k) ?>" class="<?= $e === $k ? 'on' : '' ?>"><?= e($ENT[$k]['t']) ?></a><?php endforeach; ?><hr>
<a href="<?= au('password') ?>">Change password</a><a href="<?= e(url()) ?>" target="_blank">View website</a><a href="<?= au('logout') ?>">Log out</a></div>
<div class="main"><?php if (!empty($_SESSION['flash'])): ?><div class="flash"><?= e($_SESSION['flash']) ?></div><?php unset($_SESSION['flash']); endif; ?>
<?php }
function a_foot() { echo '</div></body></html>'; }

if ($p === '') {
    a_head('Dashboard'); echo '<h1>Dashboard</h1>';
    $cnt = function ($t) { return (int)row("SELECT COUNT(*) c FROM `$t`")['c']; };
    echo '<div class="box">Home page layout: <a href="' . au('list&e=home_sections') . '">Home sections</a> (order, text, images, show or hide) and <a href="' . au('list&e=section_items') . '">Section items</a> (cards, steps, gallery photos, questions).</div>';
    echo '<div class="box"><b>' . $cnt('products') . '</b> products in <b>' . $cnt('categories') . '</b> categories. <b>' . $cnt('enquiries') . '</b> enquiries received. <a href="' . au('enquiries') . '">View enquiries</a></div>';
    $chk = [
        ['Business phone number added', setting('phone') !== ''], ['Business email added', setting('email') !== ''], ['Address added', setting('address') !== ''],
        ['Logo uploaded', setting('logo') !== ''], ['Favicon uploaded', setting('favicon') !== ''],
        ['Privacy policy page present', (bool)row("SELECT id FROM pages WHERE slug='privacy-policy'")], ['Terms and conditions page present', (bool)row("SELECT id FROM pages WHERE slug='terms-and-conditions'")],
        ['Product photos added', (int)row("SELECT COUNT(*) c FROM products WHERE image <> ''")['c'] > 0],
    ];
    echo '<div class="box"><h2 style="margin-top:0">Before you launch</h2><table>';
    foreach ($chk as $c) echo '<tr><td>' . e($c[0]) . '</td><td class="' . ($c[1] ? 'ok' : 'no') . '">' . ($c[1] ? 'Done' : 'Pending') . '</td></tr>';
    echo '</table><p class="muted">Also confirm: custom domain connected, SSL active, the <code>install</code> folder deleted, and all placeholder text on the About page reviewed.</p></div>';
    a_foot(); exit;
}

if ($p === 'list' && isset($ENT[$_GET['e'] ?? ''])) {
    $key = $_GET['e']; $E = $ENT[$key];
    a_head($E['t']); echo '<div class="top"><h1 style="margin:0">' . e($E['t']) . '</h1><a class="btn" href="' . au('edit&e=' . $key) . '">Add new</a></div>';
    $cats = []; foreach (categories() as $c) $cats[$c['id']] = $c['name'];
    $secs = []; foreach (rows('SELECT id, title, kind FROM home_sections') as $sx) $secs[$sx['id']] = ($sx['title'] !== '' ? $sx['title'] : ($KINDS[$sx['kind']] ?? $sx['kind']));
    echo '<table><tr>'; foreach ($E['cols'] as $l) echo '<th>' . e($l) . '</th>'; echo '<th style="width:150px"></th></tr>';
    foreach (rows("SELECT * FROM `$key` ORDER BY " . $E['order']) as $r) {
        echo '<tr>';
        foreach ($E['cols'] as $c => $l) {
            $v = $r[$c];
            if ($c === 'category_id') $v = $cats[$v] ?? '';
            elseif ($c === 'section_id') $v = $secs[$v] ?? '';
            elseif ($c === 'kind') $v = $KINDS[$v] ?? $v;
            elseif ($c === 'active') $v = $v ? 'Yes' : 'No';
            echo '<td>' . e($v) . '</td>';
        }
        echo '<td><a class="btn sec sm" href="' . au('edit&e=' . $key . '&id=' . $r['id']) . '">Edit</a> <form class="inl" method="post" action="' . au('delete&e=' . $key . '&id=' . $r['id']) . '" onsubmit="return confirm(\'Delete this item?\')">' . csrf_field() . '<button class="btn del sm">Delete</button></form></td></tr>';
    }
    echo '</table>'; a_foot(); exit;
}

if ($p === 'edit' && isset($ENT[$_GET['e'] ?? ''])) {
    $key = $_GET['e']; $E = $ENT[$key]; $id = (int)($_GET['id'] ?? 0);
    $r = $id ? row("SELECT * FROM `$key` WHERE id = ?", [$id]) : [];
    if ($id && !$r) go('list&e=' . $key, 'Item not found.');
    a_head(($id ? 'Edit ' : 'Add ') . $E['t']); echo '<h1>' . ($id ? 'Edit' : 'Add') . ': ' . e($E['t']) . '</h1><div class="box"><form method="post" enctype="multipart/form-data" action="' . au('save&e=' . $key . ($id ? '&id=' . $id : '')) . '">' . csrf_field();
    foreach ($E['f'] as $f) echo field_html($f, $r[$f[0]] ?? ($f[2] === 'select' ? array_key_first($f[3]) : ''));
    echo '<button class="btn">Save</button> <a class="btn sec" href="' . au('list&e=' . $key) . '">Cancel</a></form></div>'; a_foot(); exit;
}

if ($p === 'settings') {
    a_head('Site settings'); echo '<h1>Site settings</h1><form method="post" enctype="multipart/form-data" action="' . au('settings') . '">' . csrf_field();
    foreach ($SET as $grp => $fields) { echo '<div class="box"><h2 style="margin-top:0">' . e($grp) . '</h2>'; foreach ($fields as $f) echo field_html($f, setting($f[0])); echo '</div>'; }
    echo '<button class="btn">Save settings</button></form>'; a_foot(); exit;
}

if ($p === 'enquiries') {
    a_head('Enquiries'); echo '<h1>Enquiries</h1>';
    $all = rows('SELECT * FROM enquiries ORDER BY created DESC LIMIT 300');
    if (!$all) echo '<div class="box">No enquiries yet.</div>';
    foreach ($all as $r) {
        echo '<div class="box"><b>' . e($r['name']) . '</b> <span class="muted">' . e($r['created']) . '</span><br>Phone: <a href="tel:' . e($r['phone']) . '">' . e($r['phone']) . '</a>' . ($r['email'] ? ' | Email: ' . e($r['email']) : '') . ($r['product'] ? '<br>Product: ' . e($r['product']) : '') . '<p>' . nl2br(e($r['message'])) . '</p>' .
            '<form method="post" action="' . au('enq_delete&id=' . $r['id']) . '" onsubmit="return confirm(\'Delete this enquiry?\')">' . csrf_field() . '<button class="btn del sm">Delete</button></form></div>';
    }
    a_foot(); exit;
}

if ($p === 'password') {
    a_head('Change password'); echo '<h1>Change password</h1><div class="box"><form method="post" action="' . au('password') . '">' . csrf_field() .
        '<label>Current password<input type="password" name="old" required></label><label>New password (8 characters or more)<input type="password" name="new" required minlength="8"></label><button class="btn">Change password</button></form></div>';
    a_foot(); exit;
}
go();
