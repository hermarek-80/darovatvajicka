<?php
// Vykreslí stránku do statického HTML: php tools/render.php [--no-gtm] > index.html
// (pro náhled na GitHub Pages, kde PHP neběží)
require dirname(__DIR__) . '/lib/core.php';
$c = load_content();
$gtm = !in_array('--no-gtm', $argv, true);
require dirname(__DIR__) . '/lib/view.php';
