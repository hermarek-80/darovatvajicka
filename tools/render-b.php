<?php
// Vykreslí verzi B do statického HTML: php tools/render-b.php [--no-gtm] [--prefix=../] > v2/index.html
require dirname(__DIR__) . '/lib/core.php';
$f = DATA_DIR . '/content-b.json';
$c = is_file($f) ? json_decode((string)file_get_contents($f), true) : load_content();
$gtm = !in_array('--no-gtm', $argv, true);
$prefix = '';
foreach ($argv as $a) if (str_starts_with($a, '--prefix=')) $prefix = substr($a, 9);
ob_start();
require dirname(__DIR__) . '/lib/view-b.php';
$h = (string)ob_get_clean();
if ($prefix !== '') {
    $h = preg_replace('#(?<=["\s,(])(assets/|favicon|apple-touch-icon|icon-512|ochrana-osobnich-udaju|odeslat\.php|podekovani)#', $prefix . '$1', $h);
}
if ($prefix !== '') $h = str_replace('<meta name="robots" content="index,follow">', '<meta name="robots" content="noindex,nofollow">', $h);
echo $h;
