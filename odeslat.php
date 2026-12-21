<?php
/**
 * Odeslání přihlášky dárkyně – darovatvajicka.cz
 * Uloží přihlášku do administrace (data/prihlasky) a pošle ji e-mailem koordinátorkám.
 * Příjemci a telefon se nastavují v administraci (Kontakty a nastavení).
 */
declare(strict_types=1);
require __DIR__ . '/lib/core.php';

const ODESILATEL = 'web@darovatvajicka.cz';   // adresa na doméně webu (kvůli SPF/DKIM)
const POTVRZENI  = true;                      // poslat dárkyni potvrzovací e-mail?

date_default_timezone_set('Europe/Prague');
header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');

$c = load_content();
$tel = $c['contact']['phone'] ?? '+420 725 005 218';
$prijemci = array_values(array_filter(array_map('trim', explode(',', $c['contact']['emails'] ?? '')), fn($m) => filter_var($m, FILTER_VALIDATE_EMAIL)));
if (!$prijemci) $prijemci = ['petra.kucerova@ivfzlin.cz'];

function fail(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
function val(string $k, int $max = 120): string { return mb_substr(trim(str_replace(["\r", "\n"], ' ', (string)($_POST[$k] ?? ''))), 0, $max); }

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Nepovolená metoda.', 405);

// Ochrana proti robotům: skrytá pole musí zůstat prázdná, antispam musí být 30
if (val('nevyplnuj1') !== '' || val('nevyplnuj2') !== '') { echo json_encode(['ok' => true]); exit; }
if (val('antispam') !== '30') fail('Opište prosím správně číslo 30.');

// Jednoduchý limit: max. 1 odeslání za 30 s z jedné session
session_name('prihlaska');
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
if (!empty($_SESSION['last']) && time() - $_SESSION['last'] < 30) fail('Přihlášku jste právě odeslala, zkuste to prosím za chvíli.', 429);

foreach (['jmeno', 'narozeni', 'vek', 'email', 'telefon', 'mesto', 'darovala', 'kojeni'] as $k) if (val($k) === '') fail('Vyplňte prosím všechna povinná pole.');
if (!filter_var(val('email'), FILTER_VALIDATE_EMAIL)) fail('Zkontrolujte prosím e-mail.');
if (empty($_POST['souhlas'])) fail('Potvrďte prosím souhlas se zpracováním osobních údajů.');

$zdroj = array_slice(array_map(fn($z) => mb_substr(trim((string)$z), 0, 60), (array)($_POST['zdroj'] ?? [])), 0, 20);
if (!$zdroj) fail('Vyberte prosím, jak jste se o nás dozvěděla.');
if (in_array('Ostatní', $zdroj, true) && val('zdroj_jine') !== '') $zdroj = array_map(fn($z) => $z === 'Ostatní' ? 'Ostatní: ' . val('zdroj_jine') : $z, $zdroj);

$darovala = ['nase' => 'Ano – na naší klinice', 'jina' => 'Ano – na jiné klinice', 'ne' => 'Ne'][val('darovala')] ?? val('darovala');
$narozeni = val('narozeni', 20);
if (preg_match('/^\s*(\d{1,2})\s*[.\/-]\s*(\d{1,2})\s*[.\/-]\s*(\d{4})\s*$/', $narozeni, $m) && checkdate((int)$m[2], (int)$m[1], (int)$m[3])) {
    $narozeni = (int)$m[1] . '. ' . (int)$m[2] . '. ' . $m[3];
}

$radky = [
    'Jméno a příjmení'          => val('jmeno'),
    'Datum narození'            => $narozeni,
    'Věk'                       => val('vek', 3),
    'E-mail'                    => val('email'),
    'Telefon'                   => val('telefon', 30),
    'Město'                     => val('mesto'),
    'Už darovala vajíčka'       => $darovala,
    'Kojí aktuálně'             => val('kojeni') === 'ano' ? 'Ano' : 'Ne',
    'Jak se o nás dozvěděla'    => implode(', ', $zdroj),
    'Souhlas se zpracováním OÚ' => 'Ano (' . date('j. n. Y H:i') . ')',
];

// 1) uložit do administrace
ensure_dir(apps_dir());
$id = date('Ymd-His') . '-' . bin2hex(random_bytes(4));
$zaznam = ['id' => $id, 'prijato' => date('c'), 'stav' => 'nova', 'poznamka' => '', 'udaje' => $radky, 'email_odeslan' => false];
$soubor = apps_dir() . "/$id.json";
$ulozeno = file_put_contents($soubor, json_encode($zaznam, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX) !== false;
purge_old_apps((int)($c['contact']['keep_months'] ?? 12));

// 2) poslat e-mailem
$text = "Nová přihláška dárkyně z webu darovatvajicka.cz\n\n";
foreach ($radky as $k => $v) $text .= $k . ': ' . $v . "\n";
$text .= "\nPřihláška je uložená i v administraci webu: " . SITE_URL . "admin/\n";
$hlavicky = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: =?UTF-8?B?' . base64_encode('Web darovatvajicka.cz') . '?= <' . ODESILATEL . '>',
    'Reply-To: ' . val('email'),
]);
$predmet = '=?UTF-8?B?' . base64_encode('Přihláška dárkyně: ' . val('jmeno')) . '?=';
$odeslano = @mail(implode(',', $prijemci), $predmet, $text, $hlavicky, '-f' . ODESILATEL);

if ($ulozeno && $odeslano) {
    $zaznam['email_odeslan'] = true;
    file_put_contents($soubor, json_encode($zaznam, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
}
if (!$ulozeno && !$odeslano) fail("Přihlášku se nepodařilo odeslat. Zavolejte nám prosím na $tel.", 500);

if (POTVRZENI) {
    $telefony = implode(' nebo ', array_filter(array_column($c['coord']['people'] ?? [], 'phone'))) ?: $tel;
    $potvrzeni = "Dobrý den,\n\nděkujeme za Vaši přihlášku do dárcovského programu kliniky IVF Zlín. "
        . "Koordinátorka se Vám ozve do dvou pracovních dnů.\n\n"
        . "Pokud máte otázky, volejte na $telefony.\n\n"
        . "S pozdravem\nKlinika IVF Zlín\nU Lomu 638, 760 01 Zlín";
    $h2 = implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: =?UTF-8?B?' . base64_encode('IVF Zlín') . '?= <' . ODESILATEL . '>',
        'Reply-To: ' . $prijemci[0],
    ]);
    @mail(val('email'), '=?UTF-8?B?' . base64_encode('Děkujeme za přihlášku – IVF Zlín') . '?=', $potvrzeni, $h2, '-f' . ODESILATEL);
}

$_SESSION['last'] = time();
echo json_encode(['ok' => true]);
