# darovatvajicka.cz – redesign

Návrh nové microsite dárcovského programu kliniky IVF Zlín (herman2 studio).

- `index.html` – microsite (jedna stránka, desktop + mobil)
- `bannery/` – bannery 300×250, 300×600, 970×250 a 1080×1080
- `assets/img` – fotky a logo (WebP, optimalizované)
- `assets/fonts` – ABC Favorit

## Písmo ABC Favorit

Soubory ABC Favorit v `assets/fonts/` jsou zatím trial verze pouze pro náhled klientovi. Pro ostrý web je potřeba webová licence od Dinamo.

## Poznámky

- Formulář zatím nikam neodesílá – je potřeba napojit na backend / e-mail.

## Odesílání přihlášky (PHP)

Formulář posílá data na `odeslat.php` (běžný PHP hosting, PHP 7.4+). Na GitHub Pages ani v náhledu PHP neběží – tam formulář jen ukáže potvrzení.

Nastavení je na začátku `odeslat.php`:
- `$PRIJEMCI` – e-maily koordinátorek, kam chodí přihlášky
- `$ODESILATEL` – adresa na doméně hostingu (kvůli doručitelnosti, SPF/DKIM)
- `$POTVRZENI` – zda poslat dárkyni potvrzovací e-mail

Ochrana: antispam „30“, dvě skrytá pole proti robotům, limit 1 odeslání / 30 s.
