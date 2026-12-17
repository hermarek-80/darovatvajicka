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
