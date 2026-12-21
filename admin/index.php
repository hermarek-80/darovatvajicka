<?php
/**
 * Administrace darovatvajicka.cz
 * Jedno heslo, obsah v data/content.json, zálohy v data/zalohy, přihlášky v data/prihlasky.
 */
declare(strict_types=1);
require dirname(__DIR__) . '/lib/core.php';
date_default_timezone_set('Europe/Prague');

/* ---------- bezpečnostní hlavičky, HTTPS ---------- */
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
$local = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true) || PHP_SAPI === 'cli-server';
if (!$https && !$local) { header('Location: https://' . ($_SERVER['HTTP_HOST'] ?? 'www.darovatvajicka.cz') . $_SERVER['REQUEST_URI'], true, 301); exit; }

session_name('ivfadmin');
session_start(['cookie_httponly' => true, 'cookie_secure' => $https, 'cookie_samesite' => 'Strict', 'use_strict_mode' => true, 'cookie_path' => dirname($_SERVER['SCRIPT_NAME']) . '/']);

const STAVY = ['nova' => 'Nová', 'kontaktovana' => 'Kontaktovaná', 'vyrizena' => 'Vyřízená'];
const IDLE = 7200;                       // odhlášení po 2 h nečinnosti
$AUTH = DATA_DIR . '/heslo.json';
$SETUP = DATA_DIR . '/nastaveni-hesla-kod.txt';
$FAILS = DATA_DIR . '/prihlaseni-pokusy.json';

function json_out(array $d, int $code = 200): void { http_response_code($code); header('Content-Type: application/json; charset=utf-8'); echo json_encode($d, JSON_UNESCAPED_UNICODE); exit; }
function logged(): bool { return !empty($_SESSION['ok']) && time() - ($_SESSION['t'] ?? 0) < IDLE; }
function csrf(): string { return $_SESSION['csrf'] ??= bin2hex(random_bytes(16)); }
function check_csrf(): void {
    $t = $_SERVER['HTTP_X_CSRF'] ?? ($_POST['csrf'] ?? '');
    if (!is_string($t) || !hash_equals(csrf(), $t)) json_out(['ok' => false, 'error' => 'Platnost stránky vypršela, obnovte ji prosím.'], 403);
}
function client_ip(): string { return substr((string)($_SERVER['REMOTE_ADDR'] ?? '?'), 0, 45); }

// omezení pokusů o přihlášení: 6 chyb za 15 minut z jedné IP => zámek na 15 minut
function fails_load(string $f): array { $d = json_decode((string)@file_get_contents($f), true); return is_array($d) ? $d : []; }
function locked(string $f): bool {
    $d = fails_load($f)[client_ip()] ?? [];
    $d = array_filter($d, fn($t) => $t > time() - 900);
    return count($d) >= 6;
}
function add_fail(string $f): void {
    $all = fails_load($f); $ip = client_ip();
    $all[$ip] = array_values(array_filter($all[$ip] ?? [], fn($t) => $t > time() - 900));
    $all[$ip][] = time();
    foreach ($all as $k => $v) if (!$v || max($v) < time() - 900) unset($all[$k]);
    file_put_contents($f, json_encode($all), LOCK_EX);
}

$a = $_GET['a'] ?? $_POST['a'] ?? '';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

/* ---------- první nastavení hesla ---------- */
if (!is_file($AUTH)) {
    ensure_dir(DATA_DIR);
    if (!is_file($SETUP)) file_put_contents($SETUP, strtoupper(bin2hex(random_bytes(4))) . "\n");
    $msg = '';
    if ($isPost && $a === 'setup') {
        if (locked($FAILS)) $msg = 'Příliš mnoho pokusů, zkuste to za 15 minut.';
        elseif (!hash_equals(trim((string)file_get_contents($SETUP)), strtoupper(trim((string)($_POST['kod'] ?? ''))))) { add_fail($FAILS); $msg = 'Kód nesouhlasí.'; }
        elseif (mb_strlen((string)($_POST['heslo'] ?? '')) < 10) $msg = 'Heslo musí mít alespoň 10 znaků.';
        elseif (($_POST['heslo'] ?? '') !== ($_POST['heslo2'] ?? '')) $msg = 'Hesla se neshodují.';
        else {
            file_put_contents($AUTH, json_encode(['hash' => password_hash((string)$_POST['heslo'], PASSWORD_DEFAULT), 'zmeneno' => date('c')]), LOCK_EX);
            @unlink($SETUP);
            session_regenerate_id(true);
            $_SESSION = ['ok' => true, 't' => time()];
            header('Location: ./'); exit;
        }
    }
    page_auth('Nastavení hesla', '<p>Administrace zatím nemá heslo. Pro jeho nastavení zadejte kód ze souboru <code>data/nastaveni-hesla-kod.txt</code> na hostingu (přes FTP).</p>'
        . '<label>Kód ze souboru<input name="kod" required autocomplete="off"></label>'
        . '<label>Nové heslo (alespoň 10 znaků)<input type="password" name="heslo" required minlength="10" autocomplete="new-password"></label>'
        . '<label>Heslo znovu<input type="password" name="heslo2" required minlength="10" autocomplete="new-password"></label>'
        . '<input type="hidden" name="a" value="setup"><button>Nastavit heslo</button>', $msg);
}

/* ---------- přihlášení / odhlášení ---------- */
if ($a === 'logout' && $isPost) { check_csrf(); $_SESSION = []; session_destroy(); header('Location: ./'); exit; }

if (!logged()) {
    if ($isPost && in_array($a, ['save', 'upload', 'restore', 'password', 'app', 'preview'], true)) json_out(['ok' => false, 'error' => 'Byla jste odhlášena. Přihlaste se prosím znovu (změny si předtím zkopírujte).'], 401);
    $msg = '';
    if ($isPost && $a === 'login') {
        $auth = json_decode((string)file_get_contents($AUTH), true);
        if (locked($FAILS)) $msg = 'Příliš mnoho neúspěšných pokusů. Zkuste to prosím za 15 minut.';
        elseif (password_verify((string)($_POST['heslo'] ?? ''), $auth['hash'] ?? '')) {
            session_regenerate_id(true);
            $_SESSION = ['ok' => true, 't' => time()];
            header('Location: ./'); exit;
        } else { add_fail($FAILS); usleep(600000); $msg = 'Nesprávné heslo.'; }
    }
    page_auth('Přihlášení', '<label>Heslo<input type="password" name="heslo" required autofocus autocomplete="current-password"></label><input type="hidden" name="a" value="login"><button>Přihlásit</button>', $msg);
}
$_SESSION['t'] = time();

/* ---------- akce po přihlášení ---------- */
$c = load_content();

switch ($a) {
case 'save': {                                            // uložit obsah (JSON)
    check_csrf();
    $in = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($in) || !is_array($in['content'] ?? null)) json_out(['ok' => false, 'error' => 'Neplatná data.'], 400);
    if (($in['base'] ?? '') !== md5_file(content_file())) json_out(['ok' => false, 'error' => 'Obsah mezitím změnil někdo jiný (nebo jiné okno). Obnovte stránku – vaše neuložené změny by se jinak přepsaly.', 'conflict' => true], 409);
    $err = [];
    $new = validate_content($in['content'], $err);
    $blocking = array_values(array_filter($err, fn($e) => !str_contains($e, 'byl zkrácen')));
    if ($blocking) json_out(['ok' => false, 'error' => 'Zkontrolujte prosím:', 'list' => $blocking], 422);
    save_content($new);
    regenerate_static($new);
    json_out(['ok' => true, 'content' => $new, 'base' => md5_file(content_file()), 'warn' => $err, 'backups' => backups()]);
}
case 'preview': {                                         // náhled bez uložení
    check_csrf();
    $err = [];
    $c = validate_content(json_decode((string)($_POST['content'] ?? ''), true) ?: [], $err);
    $gtm = false;
    ob_start(); require ROOT_DIR . '/lib/view.php'; $h = (string)ob_get_clean();
    $h = preg_replace('#(?<=["\s,(])assets/#', '../assets/', $h);
    $h = str_replace('<body>', '<body><div style="position:fixed;z-index:999;left:50%;bottom:16px;transform:translateX(-50%);background:#EC4F4F;color:#fff;font:500 14px/1.2 Arial,sans-serif;padding:10px 18px;border-radius:99px;box-shadow:0 6px 20px rgba(0,0,0,.25)">Náhled – změny zatím nejsou uložené</div>', $h);
    header('Content-Type: text/html; charset=utf-8');
    echo $h; exit;
}
case 'upload': {                                          // fotka osoby -> 560×747 WebP
    check_csrf();
    $f = $_FILES['foto'] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK) json_out(['ok' => false, 'error' => 'Fotku se nepodařilo nahrát.'], 400);
    if ($f['size'] > 15 * 1024 * 1024) json_out(['ok' => false, 'error' => 'Fotka je větší než 15 MB.'], 400);
    $info = @getimagesize($f['tmp_name']);
    if (!$info || !in_array($info[2], [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) json_out(['ok' => false, 'error' => 'Nahrajte prosím fotku ve formátu JPG, PNG nebo WebP.'], 400);
    if ($info[0] * $info[1] > 40e6) json_out(['ok' => false, 'error' => 'Fotka má příliš velké rozlišení.'], 400);
    $src = match ($info[2]) { IMAGETYPE_JPEG => @imagecreatefromjpeg($f['tmp_name']), IMAGETYPE_PNG => @imagecreatefrompng($f['tmp_name']), default => @imagecreatefromwebp($f['tmp_name']) };
    if (!$src) json_out(['ok' => false, 'error' => 'Fotku se nepodařilo zpracovat.'], 400);
    if ($info[2] === IMAGETYPE_JPEG && function_exists('exif_read_data')) {          // otočení podle EXIF z mobilu
        $o = @exif_read_data($f['tmp_name'])['Orientation'] ?? 1;
        if ($o == 3) $src = imagerotate($src, 180, 0); elseif ($o == 6) $src = imagerotate($src, -90, 0); elseif ($o == 8) $src = imagerotate($src, 90, 0);
    }
    $W = 560; $H = 747; $sw = imagesx($src); $sh = imagesy($src);
    $scale = max($W / $sw, $H / $sh); $cw = (int)round($W / $scale); $ch = (int)round($H / $scale);
    $focusY = max(0.0, min(1.0, (float)($_POST['y'] ?? 0.3)));                          // posun výřezu (0 = nahoře)
    $cx = (int)(($sw - $cw) / 2); $cy = (int)(($sh - $ch) * $focusY);
    $dst = imagecreatetruecolor($W, $H);
    imagecopyresampled($dst, $src, 0, 0, $cx, $cy, $W, $H, $cw, $ch);
    ensure_dir(ROOT_DIR . '/assets/img/u');
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower(iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', (string)($_POST['jmeno'] ?? 'foto')) ?: 'foto')), '-') ?: 'foto';
    $name = 'assets/img/u/' . substr($slug, 0, 40) . '-' . bin2hex(random_bytes(3)) . '.webp';
    imagewebp($dst, ROOT_DIR . '/' . $name, 82);
    json_out(['ok' => true, 'photo' => $name]);
}
case 'restore': {                                         // obnovit zálohu
    check_csrf();
    $b = basename((string)($_POST['b'] ?? ''));
    $file = DATA_DIR . '/zalohy/' . $b;
    if (!preg_match('/^[\w-]+\.json$/', $b) || !is_file($file)) json_out(['ok' => false, 'error' => 'Záloha nenalezena.'], 404);
    $err = [];
    $new = validate_content(json_decode((string)file_get_contents($file), true) ?: [], $err);
    save_content($new, 'pred-obnovenim');
    regenerate_static($new);
    json_out(['ok' => true, 'content' => $new, 'base' => md5_file(content_file()), 'backups' => backups()]);
}
case 'password': {
    check_csrf();
    $auth = json_decode((string)file_get_contents($AUTH), true);
    if (!password_verify((string)($_POST['stare'] ?? ''), $auth['hash'] ?? '')) json_out(['ok' => false, 'error' => 'Současné heslo nesouhlasí.'], 400);
    if (mb_strlen((string)($_POST['nove'] ?? '')) < 10) json_out(['ok' => false, 'error' => 'Nové heslo musí mít alespoň 10 znaků.'], 400);
    file_put_contents($AUTH, json_encode(['hash' => password_hash((string)$_POST['nove'], PASSWORD_DEFAULT), 'zmeneno' => date('c')]), LOCK_EX);
    session_regenerate_id(true);
    json_out(['ok' => true]);
}
case 'app': {                                             // přihlášky: stav, poznámka, smazání
    check_csrf();
    $id = (string)($_POST['id'] ?? '');
    $file = apps_dir() . '/' . $id . '.json';
    if (!preg_match('/^\d{8}-\d{6}-[a-f0-9]{8}$/', $id) || !is_file($file)) json_out(['ok' => false, 'error' => 'Přihláška nenalezena.'], 404);
    if (($_POST['op'] ?? '') === 'delete') { unlink($file); json_out(['ok' => true, 'apps' => apps()]); }
    $r = json_decode((string)file_get_contents($file), true);
    if (isset($_POST['stav']) && in_array($_POST['stav'], ['nova', 'kontaktovana', 'vyrizena'], true)) $r['stav'] = $_POST['stav'];
    if (isset($_POST['poznamka'])) $r['poznamka'] = mb_substr(trim((string)$_POST['poznamka']), 0, 1000);
    file_put_contents($file, json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    json_out(['ok' => true, 'apps' => apps()]);
}
case 'csv': {                                             // export přihlášek (pro Excel)
    $rows = apps();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="prihlasky-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    $cols = $rows ? array_keys($rows[0]['udaje']) : [];
    fputcsv($out, array_merge(['Přijato', 'Stav', 'Poznámka'], $cols), ';');
    foreach ($rows as $r) fputcsv($out, array_merge([date('j. n. Y H:i', strtotime($r['prijato'])), STAVY[$r['stav']] ?? $r['stav'], $r['poznamka']], array_map(fn($k) => $r['udaje'][$k] ?? '', $cols)), ';');
    exit;
}
}

/* ---------- pomocné funkce ---------- */

function backups(): array {
    $b = glob(DATA_DIR . '/zalohy/*.json') ?: [];
    rsort($b);
    return array_map(fn($f) => ['f' => basename($f), 't' => date('j. n. Y H:i', filemtime($f))], array_slice($b, 0, 40));
}
function apps(): array {
    $out = [];
    foreach (glob(apps_dir() . '/*.json') ?: [] as $f) { $r = json_decode((string)file_get_contents($f), true); if ($r) $out[] = $r; }
    usort($out, fn($x, $y) => strcmp($y['id'], $x['id']));
    return $out;
}
// Statická kopie index.html (pro případ, že by server upřednostnil HTML před PHP) se po uložení přegeneruje.
function regenerate_static(array $c): void {
    if (!is_writable(ROOT_DIR . '/index.html')) return;
    $gtm = true;
    ob_start(); require ROOT_DIR . '/lib/view.php'; $h = (string)ob_get_clean();
    @file_put_contents(ROOT_DIR . '/index.html', $h, LOCK_EX);
}

function page_auth(string $title, string $form, string $msg): void {
    header('Content-Type: text/html; charset=utf-8'); ?>
<!DOCTYPE html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title><?= e($title) ?> – administrace darovatvajicka.cz</title><link rel="stylesheet" href="admin.css"></head>
<body class="auth"><form method="post" class="box"><img src="../assets/img/logo-rose.webp" alt="IVF Zlín" width="150"><h1><?= e($title) ?></h1>
<?php if ($msg): ?><p class="msg"><?= e($msg) ?></p><?php endif ?><?= $form ?></form></body></html>
<?php exit; }

purge_old_apps((int)($c['contact']['keep_months'] ?? 12));
$boot = [
    'schema' => schema(), 'content' => $c, 'base' => md5_file(content_file()), 'csrf' => csrf(),
    'backups' => backups(), 'apps' => apps(), 'stavy' => STAVY,
];
header('Content-Type: text/html; charset=utf-8');
?><!DOCTYPE html>
<html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Administrace – darovatvajicka.cz</title><link rel="stylesheet" href="admin.css?v=<?= filemtime(__DIR__ . '/admin.css') ?>"></head>
<body>
<header class="top"><img src="../assets/img/logo-rose.webp" alt="IVF Zlín" width="120"><nav id="tabs"><button data-tab="obsah" class="on">Obsah webu</button><button data-tab="prihlasky">Přihlášky <span id="newcount"></span></button><button data-tab="zalohy">Zálohy</button><button data-tab="heslo">Heslo</button></nav>
<div class="r"><a href="../" target="_blank" rel="noopener">Zobrazit web</a><form method="post"><input type="hidden" name="a" value="logout"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="link">Odhlásit</button></form></div></header>
<main id="app"></main>
<div id="bar" class="bar"><span id="status">Všechny změny jsou uložené.</span><button id="preview" class="ghost">Náhled</button><button id="save" disabled>Uložit a zveřejnit</button></div>
<script>window.BOOT=<?= json_encode($boot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="admin.js?v=<?= filemtime(__DIR__ . '/admin.js') ?>"></script>
</body></html>
