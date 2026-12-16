<?php
/**
 * Odeslání přihlášky dárkyně – darovatvajicka.cz
 * Funguje na běžném PHP hostingu (PHP 7.4+). Odpovídá JSONem pro fetch() z index.html.
 */

// ===== NASTAVENÍ =====
$PRIJEMCI    = ['petra.kucerova@ivfzlin.cz', 'anna.rakova@ivfzlin.cz']; // kam chodí přihlášky
$ODESILATEL  = 'web@darovatvajicka.cz';   // musí být adresa na doméně hostingu (kvůli SPF/DKIM)
$POTVRZENI   = true;                      // poslat dárkyni potvrzovací e-mail?
// =====================

date_default_timezone_set('Europe/Prague');
header('Content-Type: application/json; charset=utf-8');

function fail($msg, $code = 400) {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
function val($k) { return trim((string)($_POST[$k] ?? '')); }
function clean($s) { return str_replace(["\r", "\n"], ' ', $s); } // ochrana hlaviček

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Nepovolená metoda.', 405);

// Ochrana proti robotům: skrytá pole musí zůstat prázdná, antispam musí být 30
if (val('nevyplnuj1') !== '' || val('nevyplnuj2') !== '') { echo json_encode(['ok' => true]); exit; }
if (val('antispam') !== '30') fail('Opište prosím správně číslo 30.');

// Jednoduchý limit: max. 1 odeslání za 30 s z jedné session
session_start();
if (!empty($_SESSION['last']) && time() - $_SESSION['last'] < 30) fail('Přihlášku jste právě odeslala, zkuste to prosím za chvíli.', 429);

$povinne = ['jmeno', 'narozeni', 'vek', 'email', 'telefon', 'mesto', 'ulice', 'psc', 'darovala', 'kojeni'];
foreach ($povinne as $k) if (val($k) === '') fail('Vyplňte prosím všechna povinná pole.');
if (!filter_var(val('email'), FILTER_VALIDATE_EMAIL)) fail('Zkontrolujte prosím e-mail.');
if (empty($_POST['souhlas'])) fail('Potvrďte prosím souhlas se zpracováním osobních údajů.');

$zdroj = array_map('trim', (array)($_POST['zdroj'] ?? []));
if (!$zdroj) fail('Vyberte prosím, jak jste se o nás dozvěděla.');
if (in_array('Ostatní', $zdroj) && val('zdroj_jine') !== '') $zdroj = array_map(fn($z) => $z === 'Ostatní' ? 'Ostatní: ' . val('zdroj_jine') : $z, $zdroj);

$darovala = ['nase' => 'Ano – na naší klinice', 'jina' => 'Ano – na jiné klinice', 'ne' => 'Ne'][val('darovala')] ?? val('darovala');
$narozeni = ($d = date_create(val('narozeni'))) ? $d->format('j. n. Y') : val('narozeni');

$radky = [
    'Jméno a příjmení'          => val('jmeno'),
    'Datum narození'            => $narozeni,
    'Věk'                       => val('vek'),
    'E-mail'                    => val('email'),
    'Telefon'                   => val('telefon'),
    'Adresa'                    => val('ulice') . ', ' . val('psc') . ' ' . val('mesto'),
    'Už darovala vajíčka'       => $darovala,
    'Kojí aktuálně'             => val('kojeni') === 'ano' ? 'Ano' : 'Ne',
    'Jak se o nás dozvěděla'    => implode(', ', $zdroj),
    'Souhlas se zpracováním OÚ' => 'Ano (' . date('j. n. Y H:i') . ')',
];
$text = "Nová přihláška dárkyně z webu darovatvajicka.cz\n\n";
foreach ($radky as $k => $v) $text .= $k . ': ' . $v . "\n";

$hlavicky = implode("\r\n", [
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
    'From: =?UTF-8?B?' . base64_encode('Web darovatvajicka.cz') . "?= <$ODESILATEL>",
    'Reply-To: ' . clean(val('email')),
]);
$predmet = '=?UTF-8?B?' . base64_encode('Přihláška dárkyně: ' . clean(val('jmeno'))) . '?=';

if (!mail(implode(',', $PRIJEMCI), $predmet, $text, $hlavicky, "-f$ODESILATEL")) {
    fail('Přihlášku se nepodařilo odeslat. Zavolejte nám prosím na +420 725 005 218.', 500);
}

if ($POTVRZENI) {
    $potvrzeni = "Dobrý den,\n\nděkujeme za Vaši přihlášku do dárcovského programu kliniky IVF Zlín. "
        . "Koordinátorka se Vám ozve do dvou pracovních dnů.\n\n"
        . "Pokud máte otázky, volejte na +420 725 005 218 nebo +420 720 802 024.\n\n"
        . "S pozdravem\nKlinika IVF Zlín\nU Lomu 638, 760 01 Zlín";
    $h2 = implode("\r\n", [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'Content-Transfer-Encoding: 8bit',
        'From: =?UTF-8?B?' . base64_encode('IVF Zlín') . "?= <$ODESILATEL>",
        'Reply-To: ' . $PRIJEMCI[0],
    ]);
    @mail(val('email'), '=?UTF-8?B?' . base64_encode('Děkujeme za přihlášku – IVF Zlín') . '?=', $potvrzeni, $h2, "-f$ODESILATEL");
}

$_SESSION['last'] = time();
echo json_encode(['ok' => true]);
