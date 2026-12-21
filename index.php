<?php
// Úvodní stránka – texty se načítají z data/content.json (upravují se v /admin).
require __DIR__ . '/lib/core.php';
$c = load_content();
$gtm = true;
header('Content-Type: text/html; charset=utf-8');
require __DIR__ . '/lib/view.php';
