<?php
define('ROOT', dirname(__DIR__));
if (!defined('BASE')) define('BASE', '');
if (!file_exists(ROOT . '/config.php')) {
    header('Location: ' . BASE . '/install/');
    exit;
}
require_once ROOT . '/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

function db() {
    static $p;
    if (!$p) {
        $p = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }
    return $p;
}
function q($sql, $a = []) { $s = db()->prepare($sql); $s->execute($a); return $s; }
function rows($sql, $a = []) { return q($sql, $a)->fetchAll(); }
function row($sql, $a = []) { $r = q($sql, $a)->fetch(); return $r ?: null; }

function setting($k, $d = '') {
    static $c = null;
    if ($c === null) { $c = []; foreach (rows('SELECT k, v FROM settings') as $r) $c[$r['k']] = $r['v']; }
    return (isset($c[$k]) && $c[$k] !== '') ? $c[$k] : $d;
}
function set_setting($k, $v) {
    q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v = VALUES(v)', [$k, $v]);
}
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function url($p = '') { return BASE . '/' . ltrim($p, '/'); }
function img($p) { return $p ? url($p) : ''; }
function slugify($s) {
    $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', $s), '-'));
    return $s !== '' ? $s : 'item';
}
function unique_slug($table, $slug, $id = 0) {
    $base = $slug; $i = 2;
    while (row("SELECT id FROM `$table` WHERE slug = ? AND id <> ?", [$slug, (int)$id])) { $slug = $base . '-' . $i++; }
    return $slug;
}
function csrf() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field() { return '<input type="hidden" name="_t" value="' . e(csrf()) . '">'; }
function csrf_ok() { return isset($_POST['_t']) && hash_equals(csrf(), (string)$_POST['_t']); }

function upload($field, $old = '') {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return $old;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'ico'], true)) return $old;
    if ($ext !== 'ico' && !@getimagesize($_FILES[$field]['tmp_name'])) return $old;
    if ($_FILES[$field]['size'] > 6 * 1024 * 1024) return $old;
    $dir = ROOT . '/uploads';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) return $old;
    return 'uploads/' . $name;
}

function upload_video($field, $old = '') {
    if (empty($_FILES[$field]['name']) || $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return $old;
    $ext = strtolower(pathinfo($_FILES[$field]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['mp4', 'webm'], true)) return $old;
    if ($_FILES[$field]['size'] > 40 * 1024 * 1024) return $old;
    $dir = ROOT . '/uploads';
    if (!is_dir($dir)) @mkdir($dir, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $ext;
    if (!move_uploaded_file($_FILES[$field]['tmp_name'], $dir . '/' . $name)) return $old;
    return 'uploads/' . $name;
}
function tokens($html) {
    $html = preg_replace('~href="/(?!/)~', 'href="' . BASE . '/', $html);
    return str_replace(['{site_name}', '{email}', '{phone}', '{address}'],
        [e(setting('site_name')), e(setting('email')), e(setting('phone')), e(setting('address'))], $html);
}
function digits($s) { return preg_replace('/\D+/', '', (string)$s); }
function wa_link($text = '') {
    $n = digits(setting('whatsapp', setting('phone')));
    if ($n === '') return url('contact');
    if (strlen($n) === 10) $n = '91' . $n;
    return 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '');
}
function categories() { static $c; if ($c === null) $c = rows('SELECT * FROM categories ORDER BY sort, name'); return $c; }
function products_in($cat) {
    return rows('SELECT * FROM products WHERE category_id = ? OR FIND_IN_SET(?, extra_cats) ORDER BY sort, name', [$cat, (string)$cat]);
}
function social_icon($n) {
    $i = [
        'whatsapp' => '<path d="M20.5 3.5A11.8 11.8 0 0 0 1.9 17.8L0 24l6.4-1.7A11.8 11.8 0 0 0 12 23.8h0A11.8 11.8 0 0 0 20.5 3.5zM12 21.8a9.8 9.8 0 0 1-5-1.4l-.4-.2-3.8 1 1-3.7-.2-.4A9.8 9.8 0 1 1 12 21.8zm5.4-7.3c-.3-.1-1.8-.9-2-1s-.5-.1-.7.1-.8 1-.9 1.1-.3.2-.6.1a8 8 0 0 1-4-3.5c-.3-.5.3-.5.9-1.6a.6.6 0 0 0 0-.5l-.9-2.1c-.2-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.7 3.7 0 0 0-1.1 2.7 6.4 6.4 0 0 0 1.4 3.4 14.7 14.7 0 0 0 5.6 4.9c2.1.9 2.9 1 3.9.8a3.3 3.3 0 0 0 2.2-1.6 2.7 2.7 0 0 0 .2-1.6c-.1-.1-.3-.2-.6-.3z"/>',
        'instagram' => '<path d="M12 2.2c3.2 0 3.6 0 4.8.1 3.3.1 4.8 1.7 4.9 4.9.1 1.3.1 1.6.1 4.8s0 3.6-.1 4.8c-.1 3.2-1.7 4.8-4.9 4.9-1.3.1-1.6.1-4.8.1s-3.6 0-4.8-.1c-3.3-.1-4.8-1.7-4.9-4.9C2.2 15.6 2.2 15.2 2.2 12s0-3.6.1-4.8C2.4 3.9 4 2.4 7.2 2.3 8.4 2.2 8.8 2.2 12 2.2zM12 0C8.7 0 8.3 0 7.1.1 2.7.3.3 2.7.1 7.1 0 8.3 0 8.7 0 12s0 3.7.1 4.9c.2 4.4 2.6 6.8 7 7C8.3 24 8.7 24 12 24s3.7 0 4.9-.1c4.4-.2 6.8-2.6 7-7 .1-1.2.1-1.6.1-4.9s0-3.7-.1-4.9c-.2-4.4-2.6-6.8-7-7C15.7 0 15.3 0 12 0zm0 5.8a6.2 6.2 0 1 0 0 12.4 6.2 6.2 0 0 0 0-12.4zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.4-11.8a1.4 1.4 0 1 0 0 2.9 1.4 1.4 0 0 0 0-2.9z"/>',
        'facebook' => '<path d="M24 12a12 12 0 1 0-13.9 11.9v-8.4H7.1V12h3V9.4c0-3 1.8-4.7 4.5-4.7 1.3 0 2.7.2 2.7.2v3h-1.5c-1.5 0-2 .9-2 1.9V12h3.4l-.5 3.5h-2.9v8.4A12 12 0 0 0 24 12z"/>',
        'youtube' => '<path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2C0 8.1 0 12 0 12s0 3.9.5 5.8a3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1c.5-1.9.5-5.8.5-5.8s0-3.9-.5-5.8zM9.6 15.6V8.4l6.2 3.6-6.2 3.6z"/>',
        'linkedin' => '<path d="M20.4 20.5h-3.6v-5.6c0-1.3 0-3-1.8-3s-2.1 1.4-2.1 2.9v5.7H9.4V9h3.4v1.6c.5-.9 1.6-1.8 3.4-1.8 3.6 0 4.3 2.4 4.3 5.5zM5.3 7.4a2.1 2.1 0 1 1 0-4.2 2.1 2.1 0 0 1 0 4.2zM7.1 20.5H3.6V9h3.5zM22.2 0H1.8C.8 0 0 .8 0 1.7v20.6c0 .9.8 1.7 1.8 1.7h20.4c1 0 1.8-.8 1.8-1.7V1.7C24 .8 23.2 0 22.2 0z"/>',
        'twitter' => '<path d="M18.2 2.3h3.3l-7.2 8.3 8.5 11.2h-6.6l-5.2-6.8-6 6.8H1.7l7.7-8.8L1.3 2.3h6.8l4.7 6.2zm-1.2 17.5h1.8L7.1 4.2H5.1z"/>',
    ];
    return '<svg class="si" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . ($i[$n] ?? '') . '</svg>';
}
function social_links() {
    $defs = ['instagram' => ['Instagram', 'https://www.instagram.com/'], 'facebook' => ['Facebook', 'https://www.facebook.com/'], 'youtube' => ['YouTube', ''], 'linkedin' => ['LinkedIn', ''], 'twitter' => ['X', '']];
    $o = '<a class="s-wa" href="' . e(wa_link('Hello, I would like a quotation.')) . '" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp">' . social_icon('whatsapp') . '</a>';
    foreach ($defs as $k => $d) {
        $u = setting($k, $d[1]);
        if ($u === '') continue;
        $o .= '<a class="s-' . $k . '" href="' . e($u) . '" target="_blank" rel="noopener" aria-label="' . e($d[0]) . '" title="' . e($d[0]) . '">' . social_icon($k) . '</a>';
    }
    return $o;
}
function icon($n) {
    $i = [
        'phone' => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'mail' => '<rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/>',
        'pin' => '<path d="M12 21s-7-6.2-7-11a7 7 0 0 1 14 0c0 4.8-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/>',
        'chat' => '<path d="M4 5h16v11H9l-5 4z"/>',
        'home' => '<path d="M4 11l8-7 8 7v9h-5v-6H9v6H4z"/>',
        'form' => '<path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/>',
        'check' => '<path d="M5 12l4 4 10-10"/>',
        'arrow' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/>',
        'lock' => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>',
        'truck' => '<path d="M3 6h11v10H3zM14 9h4l3 3v4h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/>',
        'tag' => '<path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.2"/>',
        'star' => '<path d="M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9z"/>',
    ];
    return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($i[$n] ?? '') . '</svg>';
}

if ((int)setting('schema_v', 0) < 2) { require_once ROOT . '/includes/schema.php'; migrate_v2(); }
