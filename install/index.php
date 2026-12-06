<?php
$root = dirname(__DIR__);
require_once $root . '/includes/schema.php';
session_start();
$err = ''; $done = false;
$locked = file_exists($root . '/install.lock') || file_exists($root . '/config.php');
$v = ['site_name' => '', 'db_host' => 'localhost', 'db_name' => '', 'db_user' => '', 'admin_user' => 'admin'];

if (!$locked && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    $dbpass = $_POST['db_pass'] ?? '';
    $apass = $_POST['admin_pass'] ?? '';
    if ($v['site_name'] === '' || $v['db_name'] === '' || $v['db_user'] === '' || $v['admin_user'] === '') {
        $err = 'Please fill all required fields.';
    } elseif (strlen($apass) < 8) {
        $err = 'Admin password must be at least 8 characters.';
    } else {
        try {
            $pdo = new PDO('mysql:host=' . $v['db_host'] . ';dbname=' . $v['db_name'] . ';charset=utf8mb4', $v['db_user'], $dbpass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            $exists = $pdo->query("SHOW TABLES LIKE 'settings'")->fetch();
            if ($exists) throw new Exception('This database already contains site tables. Use an empty database.');
            foreach (schema_sql() as $sql) $pdo->exec($sql);
            seed_data($pdo, $v['site_name'], $v['admin_user'], $apass);
            $cfg = "<?php\ndefine('DB_HOST', " . var_export($v['db_host'], true) . ");\ndefine('DB_NAME', " . var_export($v['db_name'], true) . ");\ndefine('DB_USER', " . var_export($v['db_user'], true) . ");\ndefine('DB_PASS', " . var_export($dbpass, true) . ");\n";
            if (file_put_contents($root . '/config.php', $cfg) === false) throw new Exception('Could not write config.php. Make the site folder writable and try again.');
            @file_put_contents($root . '/install.lock', date('c'));
            if (!is_dir($root . '/uploads')) @mkdir($root . '/uploads', 0755, true);
            $done = true;
        } catch (Throwable $e) {
            $err = $e->getMessage();
        }
    }
}
$base = rtrim(dirname(dirname($_SERVER['SCRIPT_NAME'])), '/\\');
function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install</title>
<style>
body{font-family:system-ui,Arial,sans-serif;background:#eef1f4;margin:0;color:#1b2430}
.box{max-width:520px;margin:40px auto;background:#fff;border:1px solid #d5dbe2;border-radius:6px;padding:28px}
h1{font-size:22px;margin:0 0 6px}p.s{color:#5b6673;margin:0 0 20px;font-size:14px}
label{display:block;font-size:13px;font-weight:600;margin:14px 0 4px}
input{width:100%;box-sizing:border-box;padding:10px;border:1px solid #b9c2cc;border-radius:4px;font-size:15px}
button{margin-top:22px;background:#163a5f;color:#fff;border:0;padding:12px 18px;border-radius:4px;font-size:15px;cursor:pointer}
.err{background:#fdecea;border:1px solid #f3b5ae;color:#8a1c12;padding:10px;border-radius:4px;margin-bottom:12px;font-size:14px}
.ok{background:#e8f4ec;border:1px solid #a9d3b5;padding:14px;border-radius:4px}
h2{font-size:14px;margin:24px 0 0;text-transform:uppercase;letter-spacing:.05em;color:#5b6673}
a{color:#163a5f}
</style></head><body><div class="box">
<h1>Website installer</h1><p class="s">Enter the database details from your hosting panel, and choose the admin login.</p>
<?php if ($done): ?>
<div class="ok"><strong>Installation complete.</strong><br>
<a href="<?= h($base) ?>/admin/">Open the admin panel</a> to add your phone number, logo, products and photos.<br><br>
For safety, delete the <code>install</code> folder from the server now.</div>
<?php elseif ($locked): ?>
<div class="err">This site is already installed. Delete <code>install.lock</code> and <code>config.php</code> only if you want to reinstall on an empty database.</div>
<?php else: ?>
<?php if ($err): ?><div class="err"><?= h($err) ?></div><?php endif; ?>
<form method="post" autocomplete="off">
<label>Business name *</label><input name="site_name" value="<?= h($v['site_name'] ?: 'Shree Sadguru Steel Agency') ?>" required>
<h2>Database</h2>
<label>Host *</label><input name="db_host" value="<?= h($v['db_host']) ?>" required>
<label>Database name *</label><input name="db_name" value="<?= h($v['db_name']) ?>" required>
<label>Database user *</label><input name="db_user" value="<?= h($v['db_user']) ?>" required>
<label>Database password</label><input name="db_pass" type="password">
<h2>Admin login</h2>
<label>Username *</label><input name="admin_user" value="<?= h($v['admin_user']) ?>" required>
<label>Password * (8 characters or more)</label><input name="admin_pass" type="password" required>
<button type="submit">Install website</button>
</form>
<?php endif; ?>
</div></body></html>
