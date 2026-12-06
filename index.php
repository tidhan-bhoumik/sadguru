<?php
define('BASE', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'));
require __DIR__ . '/includes/core.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/views.php';

$path = trim((string)parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if (BASE !== '') $path = trim(substr('/' . $path, strlen(BASE)), '/');
if ($path === 'index.php') $path = '';
$route_path = $path;
$seg = $path === '' ? [] : explode('/', $path);
$n = count($seg);

if ($n === 0) view_home();
elseif ($path === 'sitemap.xml') view_sitemap();
elseif ($path === 'robots.txt') view_robots();
elseif ($path === 'products') view_products();
elseif ($seg[0] === 'products' && $n === 2) view_category($seg[1]);
elseif ($seg[0] === 'product' && $n === 2) view_product($seg[1]);
elseif ($path === 'contact') view_contact();
elseif ($path === 'verify-before-you-pay') view_verify();
elseif ($path === 'areas') view_areas();
elseif ($seg[0] === 'areas' && $n === 2) view_area($seg[1]);
elseif ($path === 'blog') view_blog();
elseif ($seg[0] === 'blog' && $n === 2) view_post($seg[1]);
elseif ($path === 'rates') view_rates();
elseif ($path === 'weight-calculator') view_calculator();
elseif ($n === 1) view_cms($seg[0]);
else view_404();
