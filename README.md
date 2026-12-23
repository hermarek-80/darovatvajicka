# darovatvajicka.cz

Microsite dárcovského programu kliniky IVF Zlín (herman2 studio) s jednoduchou administrací.

- `index.php` – web (PHP), texty bere z `data/content.json`
- `index.html` – statická kopie pro náhled na GitHub Pages (vygeneruje `php tools/render.php > index.html`)
- `admin/` – administrace (texty, otázky, lidé s fotkami, čísla, kontakty, přihlášky, zálohy)
- `lib/` – jádro (`core.php`), šablona webu (`view.php`), pole a limity administrace (`schema.json`)
- `data/` – obsah, zálohy, přihlášky a heslo (z webu nepřístupné)
- `odeslat.php` – příjem přihlášky (uloží do administrace a pošle e-mailem)
- `bannery/` – náhled reklamních bannerů (noindex)

## Písmo ABC Favorit

Soubory ABC Favorit v `assets/fonts/` jsou zatím trial verze pouze pro náhled klientovi. Pro ostrý web je potřeba webová licence od Dinamo (řezy Regular a Medium).

## Administrace (`/admin`)

**Požadavky:** PHP 8.0+ s rozšířeními GD (s WebP), JSON a session; Apache s `mod_rewrite` a povoleným `.htaccess`. Databáze není potřeba.

**Nasazení:**
1. Nahrát celý obsah repozitáře přes FTP (bez složky `.git`, `tools/` je volitelná).
2. PHP musí mít právo zápisu do `data/` a `assets/img/u/` (a ideálně do `index.html`).
3. Otevřít `https://www.darovatvajicka.cz/admin/` – při první návštěvě se vytvoří soubor `data/nastaveni-hesla-kod.txt`. Kód z něj (přes FTP) zadat do formuláře a nastavit heslo. Soubor se pak sám smaže.
4. Při aktualizaci kódu **nepřepisovat** `data/` (obsah, zálohy, přihlášky, heslo) ani `assets/img/u/` (nahrané fotky).

**Co klient upravuje:** texty všech bloků, seznamy (důvody, podmínky, kroky, otázky…) s přidáváním, mazáním a řazením, koordinátorky a lékaře včetně fotek, čísla, kontakty, e-maily pro příjem přihlášek, limity kalkulačky (věk, BMI), titulek a popis pro Google.

**Jak je chráněný layout:**
- jen čistý text (žádné HTML ani formátování z Wordu), limity znaků u každého pole podle toho, co se vejde na mobil (`lib/schema.json`), seznamy s pevným rozsahem,
- server znovu ověří všechny délky a počty (`validate_content`),
- nedělitelné mezery za předložkami, v číslech a za tituly se doplňují automaticky (`nbsp()`),
- pojistka v CSS: příliš dlouhé slovo se zalomí místo přetečení; otestováno s obsahem vyplněným na maximum na šířkách 320–1440 px,
- fotky se oříznou na 3 : 4 a zmenší na 560×747 WebP (velké fotky z mobilu se nejdřív zmenší v prohlížeči).

**Bezpečnost:** jedno heslo (bcrypt), vynucené HTTPS, CSRF ochrana, zámek po 6 chybných pokusech na 15 minut, odhlášení po 2 h nečinnosti, `data/`, `lib/` a `tools/` jsou z webu nepřístupné, ve složce s nahranými fotkami nejde spustit skript.

**Zálohy:** před každým uložením se uloží předchozí verze (posledních 60) a dá se jedním klikem obnovit. Na serveru je přesto vhodné mít pravidelnou zálohu celé složky `data/`.

**Přihlášky:** `odeslat.php` každou přihlášku uloží do `data/prihlasky/` a pošle e-mailem na adresy z administrace. V administraci je přehled se stavem (nová / kontaktovaná / vyřízená), interní poznámkou, smazáním a exportem do Excelu (CSV). Přihlášky starší než nastavená lhůta (výchozí 12 měsíců) se automaticky mažou. Když se e-mail nepodaří odeslat, přihláška se neztratí a v administraci je u ní upozornění.
⚠️ Přihlášky obsahují osobní údaje – text o ochraně osobních údajů musí uvádět, že se uchovávají i v administraci webu a jak dlouho (schválit s pověřencem).

**Úprava vzhledu (pro vývojáře):** šablona je `lib/view.php`, pole administrace `lib/schema.json`. Po změně šablony vygenerovat statickou kopii: `php tools/render.php > index.html`.

## Verze B (revize designu)

Alternativní vzhled stejného webu – stejný obsah, administrace, formulář i funkce, jen kultivovanější typografie a skladba (méně kartiček a pilulek, jeden papírový tón, tmavá plocha jen u kompenzace, kroky jako číslovaná tabulka, fotky přes celou šířku).

- šablona: `lib/view-b.php`, upravené texty: `data/content-b.json`
- náhled na GitHub Pages: `/v2/` (noindex), vygeneruje `php tools/render-b.php --prefix=../ > v2/index.html`
- **přechod na verzi B v ostrém provozu:** přejmenovat `lib/view-b.php` na `lib/view.php` (původní si nechat jako zálohu) a texty z `data/content-b.json` převzít do `data/content.json` (nebo je jen přepsat v administraci).

## Odesílání přihlášky (PHP)

Formulář posílá data na `odeslat.php`. Na GitHub Pages ani v náhledu PHP neběží – tam formulář jen ukáže potvrzení.

- příjemci a telefon se nastavují v administraci (Kontakty a nastavení),
- `ODESILATEL` na začátku `odeslat.php` – adresa na doméně webu (kvůli doručitelnosti, SPF/DKIM),
- `POTVRZENI` – zda poslat dárkyni potvrzovací e-mail.

Ochrana: antispam „30“, dvě skrytá pole proti robotům, limit 1 odeslání / 30 s.

## SEO a přesměrování

- `index.html` – title, meta description, canonical, Open Graph + Twitter (obrázek `assets/img/og.jpg` 1200×630), favicony, strukturovaná data (MedicalClinic + FAQPage), Google Tag Manager `GTM-MX56HLQ` (převzatý ze starého webu).
- `robots.txt` – převzatá pravidla ze starého webu (blokace utm/fbclid/gclid parametrů a SEO robotů) + odkaz na sitemap.
- `sitemap.xml` – úvod + ochrana osobních údajů.
- `ochrana-osobnich-udaju.html` – plné znění (nechat schválit pověřenkyní).
- `podekovani.html` – děkovací stránka po odeslání přihlášky (pro měření konverzí v Ads/Sklik).

### Přesměrování starých adres (301)

- **Apache (běžný český hosting):** `.htaccess` – staré podstránky → sekce na úvodu (`/podminky` → `/#podminky` …), ochrana údajů → nová stránka, ostatní → úvod. Zároveň vynucuje HTTPS a www.
- **Nginx:** přidat do konfigurace serveru:

```nginx
location = /proc-darovat       { return 301 /#proc; }
location = /podminky           { return 301 /#podminky; }
location = /jak-darovat        { return 301 /#prubeh; }
location = /nejcastejsi-otazky { return 301 /#otazky; }
location = /darcovstvi-na-ivf  { return 301 /#tym; }
location = /chci-darovat       { return 301 /#prihlaska; }
location = /dotaznik-pro-darkyne-vajicek { return 301 /#prihlaska; }
if ($request_uri ~* "^/index\.(html?|php)") { return 301 /; }
error_page 404 /404.html;
location ~ ^/(zpracovani-osobnich-udaju|24851)/?$ { return 301 /ochrana-osobnich-udaju; }
location / { try_files $uri $uri.html $uri/ =404; }
location ~ ^/(ostatni|mapa-webu|ochrana-autorskeho-dila|prohlaseni-o-pristupnosti|pridani-prispevku-do-diskuze|cookies)/?$ { return 301 /; }
```

- **GitHub Pages / statický hosting bez serverových pravidel:** složky se starými názvy (`podminky/`, `chci-darovat/` …) obsahují stránku, která okamžitě přesměruje. Není to „pravý“ 301, ale Google ho díky canonical odkazu pochopí. Na Apache/Nginx mají přednost pravidla výše.

## Search Console, Seznam Webmaster a měření

- **Google Tag Manager `GTM-MX56HLQ`** (stejný kontejner jako na starém webu) je na všech stránkách: úvod, ochrana osobních údajů, děkovací stránka i 404. Skript je v `<head>`, `noscript` hned za `<body>`.
- **Konverze:** po odeslání přihlášky se otevře `/podekovani`. Trigger v GTM (Google Ads, Sklik, Meta): *Page View – Page Path equals /podekovani*. Na starém webu to byla stejná adresa, takže stávající trigger dál funguje.
- **Search Console:** starý web nemá ověřovací meta tag, ověření je tedy přes DNS, GTM nebo Google Analytics a s novým webem zůstane platné (doména i GTM kontejner se nemění). Kdyby bylo ověřené HTML souborem `googleXXXX.html` v kořeni starého webu, je potřeba ho před přepnutím zkopírovat i sem. V `index.html` je připravené zakomentované místo pro meta tag `google-site-verification` a `seznam-wmt`.
- **Po spuštění:** v Search Console odeslat `sitemap.xml`, přes „Kontrola URL“ požádat o indexaci úvodu a ve zprávě Stránky sledovat přesměrování (301 jsou v pořádku) a chyby 404.
- Neexistující adresy vracejí skutečný kód **404** se stránkou `404.html` (odkaz na úvod a přihlášku), nikoli úvodní stránku. Google je tak správně vyřadí a nevzniká „soft 404“.
- Stránka `/bannery/` je jen interní náhled: `noindex` a zakázaná v `robots.txt`.
