<?php
// darovatvajicka.cz – jádro: načtení obsahu, typografie, kontrola podle schématu, zálohy.
declare(strict_types=1);

const SITE_URL = 'https://www.darovatvajicka.cz/';
const GTM_ID   = 'GTM-MX56HLQ';

// Složka s daty (obsah, zálohy, přihlášky, heslo). Pokud hosting umožní složku mimo
// veřejný kořen webu, stačí sem napsat její cestu, např. dirname(__DIR__, 2) . '/data-darovatvajicka'.
define('DATA_DIR', dirname(__DIR__) . '/data');
define('ROOT_DIR', dirname(__DIR__));

function schema(): array {
    static $s = null;
    return $s ??= json_decode((string)file_get_contents(__DIR__ . '/schema.json'), true);
}

function content_file(): string { return DATA_DIR . '/content.json'; }

function load_content(): array {
    $c = json_decode((string)@file_get_contents(content_file()), true);
    return is_array($c) ? $c : [];
}

/* ---------- typografie ---------- */

// Nedělitelné mezery: za jednopísmennými předložkami a spojkami, v číslech a před jednotkami.
function nbsp(string $s): string {
    $nb = "\u{00A0}";
    // jednopísmenná slova (v, k, s, z, o, u, a, i) – i po sobě jdoucí ("a v")
    $s = preg_replace('/(?<![\p{L}\p{N}.])([vkszouai])\h+/iu', '$1' . $nb, $s);
    $s = preg_replace('/(\d)\h+(?=\d{3}(?!\d))/u', '$1' . $nb, $s);
    $s = preg_replace('/(\d)([–-])(?=\d)/u', "\$1\$2\u{2060}", $s);                 // 18–33 nerozdělit                 // 40 000
    $s = preg_replace('/(\d)\h+(Kč|let|%|min|minut|cm|kg|dní|dnů|týdnů|měsíců|vteřin)(?!\p{L})/u', '$1' . $nb . '$2', $s);
    $s = preg_replace('/(?<!\p{L})(č\.|tel\.|MUDr\.|Ing\.|prof\.|Prim\.)\h+/u', '$1' . $nb, $s);
    return $s;
}

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

// Text pro web: typografie + escapování; $br = převést řádky na <br>.
function t(?string $s, bool $br = false): string {
    $h = e(nbsp(trim((string)$s)));
    $h = str_replace("\u{00A0}", '&nbsp;', $h);
    return $br ? nl2br($h, false) : preg_replace('/\s*\n\s*/', ' ', $h);
}

function tel_href(string $phone): string { return 'tel:' . preg_replace('/[^\d+]/', '', $phone); }

function fmt_num(int $n): string { return number_format($n, 0, ',', "\u{00A0}"); }

/* ---------- kontrola obsahu podle schématu ---------- */

function clean_str($v, int $max, bool $multiline): string {
    $v = is_scalar($v) ? (string)$v : '';
    $v = str_replace(["\r\n", "\r", "\u{00A0}"], ["\n", "\n", ' '], $v);
    $v = preg_replace('/[^\P{C}\n]/u', '', $v);                 // řídicí znaky pryč
    $v = $multiline ? preg_replace("/\n{2,}/", "\n", $v) : str_replace("\n", ' ', $v);
    $v = preg_replace('/[ \t]+/', ' ', $v);
    $v = trim($v);
    return mb_substr($v, 0, $max);
}

function clean_field(array $f, $v, array &$err, string $label) {
    switch ($f['type']) {
        case 'int':
            $n = filter_var($v, FILTER_VALIDATE_INT);
            if ($n === false || $n < ($f['min'] ?? PHP_INT_MIN) || $n > ($f['max'] ?? PHP_INT_MAX)) {
                $err[] = "$label: zadejte číslo od {$f['min']} do {$f['max']}.";
                return (int)($f['min'] ?? 0);
            }
            return $n;
        case 'select':
            $opts = array_column($f['options'], 0);
            return in_array($v, $opts, true) ? $v : $opts[0];
        case 'photo':
            $v = is_string($v) ? $v : '';
            return preg_match('#^assets/img/(u/)?[a-z0-9-]+\.webp$#', $v) && is_file(ROOT_DIR . '/' . $v) ? $v : '';
        case 'email':
            $v = clean_str($v, $f['max'], false);
            if ($v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) $err[] = "$label: neplatný e-mail.";
            return $v;
        default:
            $s = clean_str($v, $f['max'], $f['type'] === 'area');
            if (is_string($v) && mb_strlen(trim($v)) > $f['max']) $err[] = "$label: text je delší než {$f['max']} znaků, byl zkrácen.";
            return $s;
    }
}

function polozek(int $n, bool $acc = false): string {
    return $n . ' ' . ($n === 1 ? ($acc ? 'položku' : 'položka') : ($n >= 2 && $n <= 4 ? 'položky' : 'položek'));
}

function clean_list(array $f, $v, array &$err, string $label): array {
    $v = is_array($v) ? array_values($v) : [];
    if (count($v) > $f['max']) { $err[] = "$label: nejvýše " . polozek($f['max']) . '.'; $v = array_slice($v, 0, $f['max']); }
    if (count($v) < $f['min'])  $err[] = "$label: musí obsahovat alespoň " . polozek($f['min'], true) . '.';
    $out = [];
    foreach ($v as $i => $item) {
        $il = $label . ' ' . ($i + 1);
        if (isset($f['item']['type'])) {                          // seznam textů
            $s = clean_field($f['item'], $item, $err, $il);
            if ($s !== '') $out[] = $s;
        } else {                                                  // seznam objektů
            $o = [];
            foreach ($f['item'] as $sf) $o[$sf['k']] = clean_field($sf, is_array($item) ? ($item[$sf['k']] ?? '') : '', $err, "$il – {$sf['label']}");
            $out[] = $o;
        }
    }
    return $out;
}

// Vrátí očištěný obsah; $err = seznam varování / chyb. Blokující chyby začínají "!".
function validate_content(array $in, array &$err): array {
    $out = [];
    foreach (schema() as $sec) {
        $v = $in[$sec['id']] ?? null;
        if (($sec['type'] ?? '') === 'list') { $out[$sec['id']] = clean_list($sec, $v, $err, $sec['title']); continue; }
        $o = [];
        foreach ($sec['fields'] as $f) {
            $label = "{$sec['title']} – {$f['label']}";
            $o[$f['k']] = $f['type'] === 'list' ? clean_list($f, $v[$f['k']] ?? [], $err, $label) : clean_field($f, $v[$f['k']] ?? '', $err, $label);
        }
        $out[$sec['id']] = $o;
    }
    if ($out['can']['age_min'] >= $out['can']['age_max']) $err[] = 'Podmínky: minimální věk musí být menší než maximální.';
    return $out;
}

/* ---------- uložení se zálohou ---------- */

function ensure_dir(string $d): void { if (!is_dir($d)) mkdir($d, 0750, true); }

function save_content(array $c, string $note = ''): void {
    ensure_dir(DATA_DIR . '/zalohy');
    if (is_file(content_file())) {
        copy(content_file(), DATA_DIR . '/zalohy/' . date('Y-m-d_H-i-s') . ($note ? '_' . preg_replace('/[^a-z0-9-]/', '', $note) : '') . '.json');
    }
    $tmp = content_file() . '.tmp';
    file_put_contents($tmp, json_encode($c, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    rename($tmp, content_file());
    // ponech posledních 60 záloh
    $b = glob(DATA_DIR . '/zalohy/*.json') ?: [];
    rsort($b);
    foreach (array_slice($b, 60) as $old) @unlink($old);
}

/* ---------- přihlášky ---------- */

function apps_dir(): string { return DATA_DIR . '/prihlasky'; }

function purge_old_apps(int $months): int {
    $n = 0; $limit = strtotime("-$months months");
    foreach (glob(apps_dir() . '/*.json') ?: [] as $f) {
        // datum přijetí je v názvu souboru (YYYYMMDD-HHMMSS-…), aby ho neposunula pozdější úprava stavu
        $ts = preg_match('/^(\d{8})-(\d{6})/', basename($f), $m) ? strtotime($m[1] . 'T' . $m[2]) : filemtime($f);
        if ($ts < $limit) { @unlink($f); $n++; }
    }
    return $n;
}
