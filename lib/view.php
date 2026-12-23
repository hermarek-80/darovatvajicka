<?php
// Šablona webu – generováno z index.html (tools/make_view.py), texty jsou v data/content.json.
/** @var array $c  obsah */
/** @var bool $gtm  vkládat Google Tag Manager */
if (!defined('ICONS_DEFINED')) { define('ICONS_DEFINED', 1);
define('ICONS', [
  'srdce' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 36s-13-7.5-13-17a7 7 0 0 1 13-3.6A7 7 0 0 1 35 19c0 9.5-13 17-13 17Z"/></svg>',
  'plus' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><circle cx="22" cy="22" r="13"/><path d="M22 15v14M15 22h14"/></svg>',
  'dna' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 8c0 7 14 7 14 14s-14 7-14 14M29 8c0 7-14 7-14 14s14 7 14 14M16 11h12M18.5 19h7M15.5 22h13M18.5 25h7M16 33h12"/></svg>',
  'zamek' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="17" width="26" height="19" rx="5"/><path d="M15 17v-4a7 7 0 0 1 14 0v4"/></svg>',
  'penize' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><rect x="7" y="13" width="30" height="20" rx="5"/><circle cx="22" cy="23" r="4"/></svg>',
  'hvezda' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><path d="m22 8 4.2 8.6 9.5 1.4-6.9 6.7 1.6 9.4L22 29.6l-8.4 4.5 1.6-9.4-6.9-6.7 9.5-1.4Z"/></svg>',
  'ruce' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 24l7-7 6 2 5-4h6l8 8M6 24l9 9 4-1 9 2 10-10M24 15l-6 6a2.5 2.5 0 0 0 3.5 3.5L26 21"/></svg>',
]);

function jsonld(array $c): string {
    $clinic = ['@context'=>'https://schema.org','@type'=>'MedicalClinic','name'=>'IVF Zlín – Klinika reprodukční medicíny a gynekologie',
      'url'=>SITE_URL,'image'=>SITE_URL.'assets/img/og.jpg','logo'=>SITE_URL.'icon-512.png','telephone'=>$c['contact']['phone'],
      'email'=>$c['coord']['people'][0]['email'] ?? '',
      'address'=>['@type'=>'PostalAddress','streetAddress'=>'U Lomu 638','addressLocality'=>'Zlín','postalCode'=>'760 01','addressCountry'=>'CZ'],
      'medicalSpecialty'=>'Gynecologic','parentOrganization'=>['@type'=>'Organization','name'=>'IVF Czech Republic s. r. o.'],'sameAs'=>['https://www.ivfzlin.cz/']];
    $faq = ['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($q)=>['@type'=>'Question','name'=>$q['q'],
      'acceptedAnswer'=>['@type'=>'Answer','text'=>$q['a']]], $c['faq']['items'])];
    $f = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG;
    return '<script type="application/ld+json">'.json_encode($clinic,$f)."</script>\n".'<script type="application/ld+json">'.json_encode($faq,$f).'</script>';
}
}
?><!DOCTYPE html>
<html lang="cs">
<head>
<meta charset="utf-8">
<?php if ($gtm): ?>
<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','GTM-MX56HLQ');</script>
<!-- End Google Tag Manager -->
<?php endif ?>

<link rel="preload" as="image" href="assets/img/hero2-1200.webp" imagesrcset="assets/img/hero2-m.webp 900w, assets/img/hero2-1200.webp 1200w, assets/img/hero2-2000.webp 2000w" imagesizes="100vw">
<link rel="preload" as="font" type="font/woff2" href="assets/fonts/fav-medium.woff2" crossorigin>
<link rel="preload" as="font" type="font/woff2" href="assets/fonts/fav-regular.woff2" crossorigin>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($c['seo']['title']) ?></title>
<meta name="description" content="<?= e($c['seo']['description']) ?>">
<meta name="robots" content="index,follow">
<link rel="canonical" href="https://www.darovatvajicka.cz/">
<!-- Ověření vlastnictví: pokud Search Console / Seznam Webmaster nejsou ověřené přes DNS nebo GTM, odkomentovat a doplnit kód:
<meta name="google-site-verification" content="KOD-ZE-SEARCH-CONSOLE">
<meta name="seznam-wmt" content="KOD-ZE-SEZNAM-WEBMASTER"> -->
<meta property="og:type" content="website">
<meta property="og:locale" content="cs_CZ">
<meta property="og:site_name" content="Darování vajíček – IVF Zlín">
<meta property="og:title" content="Darujte vajíčko a splňte sen – IVF Zlín">
<meta property="og:description" content="<?= e($c['seo']['description']) ?>">
<meta property="og:url" content="https://www.darovatvajicka.cz/">
<meta property="og:image" content="https://www.darovatvajicka.cz/assets/img/og.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Darujte vajíčko a splňte sen – kompenzace výdajů až 40 000 Kč">
<meta name="twitter:card" content="summary_large_image">
<link rel="icon" href="favicon.ico" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="favicon-32.png">
<link rel="apple-touch-icon" href="apple-touch-icon.png">
<meta name="theme-color" content="#3a2a23">
<?= jsonld($c) ?>
<style>
@font-face{font-family:Fav;src:url(assets/fonts/fav-regular.woff2) format("woff2");font-display:swap;font-weight:400}
@font-face{font-family:Fav;src:url(assets/fonts/fav-medium.woff2) format("woff2");font-display:swap;font-weight:500}
@font-face{font-family:Fav;src:url(assets/fonts/fav-bold.woff2) format("woff2");font-display:swap;font-weight:700}
:root{color-scheme:light;--cream:#F5F1EC;--sand:#EAE1D6;--blush:#F2E2DC;--rose:#B27C74;--rose-d:#8E5E57;--brown:#4A342B;--ink:#3A2A23;--coral:#EC4F4F;--blue:#49599D;--pill:999px}
*{box-sizing:border-box;min-width:0}
html{scroll-behavior:smooth;scroll-padding-top:80px}
body{margin:0;background:var(--cream);color:var(--ink);font:400 17px/1.6 Fav,"Helvetica Neue",Arial,sans-serif;overflow-x:clip;-webkit-font-smoothing:antialiased}
h1,h2,h3{font-weight:500;line-height:1.08;letter-spacing:-.01em;margin:0}
h2{font-size:clamp(32px,4.4vw,52px)}
p{margin:0 0 1em}
a{color:inherit}
.wrap{max-width:1240px;margin:0 auto;padding:0 24px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;min-height:52px;padding:0 28px;border-radius:var(--pill);font:500 17px Fav,sans-serif;text-decoration:none;border:2px solid transparent;cursor:pointer;transition:background .2s,color .2s}
.btn.cta{background:var(--coral);color:#fff}.btn.cta:hover{background:#d63f3f}
.btn.line{border-color:currentColor;background:transparent}
:focus-visible{outline:3px solid var(--blue);outline-offset:3px}
@media (prefers-reduced-motion:reduce){*,*::before,*::after{animation:none!important;transition:none!important}html{scroll-behavior:auto}}
</style>
</head>
<body>
<!-- Google Tag Manager (noscript) -->
<?php if ($gtm): ?><noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-MX56HLQ" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript><?php endif ?>

<style>
.nav{position:fixed;inset:0 0 auto;z-index:20;background:rgba(58,38,30,.32);-webkit-backdrop-filter:blur(14px);backdrop-filter:blur(14px);box-shadow:0 1px 0 rgba(255,255,255,.12);transition:background .3s,box-shadow .3s}
.nav .wrap{display:flex;align-items:center;gap:28px;height:76px}
.nav .logo{height:50px;display:block}@media(max-width:600px){.nav .logo{height:42px}}
.nav .logo .w{display:block;height:100%}.nav .logo .r{display:none;height:100%}
.nav ul{display:flex;gap:26px;list-style:none;margin:0 0 0 auto;padding:0}
.nav ul a{text-decoration:none;color:#fff;font-size:15px;font-weight:500}
.nav .btn{min-height:44px;padding:0 20px;font-size:15px}
.nav.solid{background:rgba(58,38,30,.55)}
.burger{display:none;margin-left:auto;background:none;border:0;width:44px;height:44px;color:#fff;cursor:pointer}
.nav .mcta{display:none}
.burger span{display:block;width:24px;height:2px;margin:0 auto;background:currentColor;border-radius:2px;transition:transform .3s ease}
.burger span+span{margin-top:8px}
.scrim{display:none}
@media(max-width:980px){.burger{display:block;position:relative;z-index:3}.nav .btn{display:none}
.nav ul{display:flex;flex-direction:column;gap:0;position:fixed;top:76px;right:0;bottom:0;width:min(86vw,400px);margin:0;padding:8px 28px 32px;background:#fff;overflow-y:auto;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),visibility 0s .35s;box-shadow:-12px 0 40px rgba(40,25,20,.18);z-index:2}
.nav ul li{border-bottom:1px solid #EAE1D6}
.nav ul a{display:block;padding:18px 0;color:var(--brown);font-size:18px}
.nav ul a:active{color:var(--rose-d)}
.nav ul li.mcta{display:block;border:0;padding-top:28px}
.nav ul li.mcta .btn{display:flex;justify-content:center;width:100%;min-height:54px;padding:0 24px;font-size:17px;color:#fff}
.nav ul li.mcta p{margin:16px 0 0;font-size:15px;color:#7c6458}.nav ul li.mcta p a{display:inline;padding:0;font-size:15px;color:var(--brown);text-decoration:underline}
.scrim{display:block;position:fixed;inset:76px 0 0;background:rgba(40,25,20,.5);opacity:0;visibility:hidden;transition:opacity .35s,visibility 0s .35s;z-index:1}
.nav.open{background:rgba(52,34,27,.97);backdrop-filter:none}
.nav.open ul{transform:none;visibility:visible;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
.nav.open .scrim{opacity:1;visibility:visible;transition:opacity .35s}
.nav.open .burger span:first-child{transform:translateY(5px) rotate(45deg)}
.nav.open .burger span:last-child{transform:translateY(-5px) rotate(-45deg)}
body.menu-open{overflow:hidden}}
@media(prefers-reduced-motion:reduce){.nav ul,.scrim,.burger span{transition:none!important}}
</style>
<header class="nav" id="nav">
  <div class="wrap">
    <a href="#top" class="logo" aria-label="IVF Zlín – úvod"><img class="w" src="assets/img/logo-white.webp" alt="IVF Zlín"><img class="r" src="assets/img/logo-rose.webp" alt="IVF Zlín"></a>
    <ul id="menu">
      <li><a href="#proc">Proč darovat</a></li>
      <li><a href="#podminky">Podmínky</a></li>
      <li><a href="#prubeh">Jak to probíhá</a></li>
      <li><a href="#tym">Náš tým</a></li>
      <li><a href="#otazky">Otázky</a></li>
      <li><a href="#prihlaska">Přihláška</a></li>
      <li class="mcta"><a href="#prihlaska" class="btn cta">Chci darovat</a><p>Raději zavoláte? <a href="<?= e(tel_href($c['contact']['phone'])) ?>"><?= t($c['contact']['phone']) ?></a></p></li>
    </ul>
    <a href="#prihlaska" class="btn cta">Chci darovat</a>
    <button class="burger" id="burger" aria-label="Otevřít menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
    <div class="scrim" id="scrim"></div>
  </div>
</header>

<style>
.hero{position:relative;min-height:min(100svh,920px);display:flex;align-items:flex-end;color:#fff;overflow:hidden;background:#3a2a23}
.hero img.bg{position:absolute;left:0;right:0;bottom:0;top:64px;width:100%;height:calc(100% - 64px);object-fit:cover;object-position:62% 0%;transition:opacity 1.6s ease}
@media(min-width:1700px){.hero img.bg{object-position:62% 16%}}
@media(min-width:2200px){.hero img.bg{object-position:60% 22%}}
.hero::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(90deg,rgba(52,34,27,.86) 0%,rgba(52,34,27,.7) 30%,rgba(52,34,27,.35) 55%,rgba(52,34,27,0) 75%),linear-gradient(0deg,rgba(52,34,27,.5),rgba(52,34,27,0) 40%)}
.hero .lead{text-shadow:0 1px 12px rgba(40,25,20,.45)}
.hero .wrap{position:relative;z-index:2;width:100%;padding-top:140px;padding-bottom:72px}
.pills{display:flex;flex-direction:column;align-items:flex-start;gap:12px;margin:0 0 28px;font-size:clamp(30px,5vw,64px);font-weight:500;text-transform:uppercase;letter-spacing:.01em;line-height:1}
.pills span{display:inline-block;border:3px solid #fff;border-radius:var(--pill);padding:.16em .55em .2em;opacity:0;transform:translateY(14px);animation:pin .7s cubic-bezier(.2,.7,.2,1) forwards}
.pills span:nth-child(2){margin-left:1.4em;animation-delay:.15s}
.pills span:nth-child(3){margin-left:.6em;animation-delay:.3s}
@keyframes pin{to{opacity:1;transform:none}}
.hero .lead{max-width:520px;font-size:clamp(17px,1.6vw,20px);margin-bottom:32px;opacity:.95}
.hero .acts{display:flex;flex-wrap:wrap;gap:14px}
.hero .btn.line{color:#fff}.hero .btn.line:hover{background:#fff;color:var(--brown)}
.chip{position:absolute;right:24px;bottom:72px;min-width:280px;background:rgba(255,255,255,.16);backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.35);border-radius:28px;padding:20px 26px;max-width:260px}
.chip b{display:block;white-space:nowrap;font-size:34px;font-weight:500;line-height:1.05}
.chip small{font-size:14px;opacity:.9}
@media(max-width:820px){.chip{position:static;margin-top:28px;max-width:none;display:inline-block}.pills span:nth-child(2){margin-left:.6em}.pills span:nth-child(3){margin-left:.2em}}
@media(max-width:820px){.hero{display:block;min-height:0}.hero img.bg{height:min(112vw,480px);bottom:auto;object-position:60% 0%}.hero::before{background:linear-gradient(180deg,rgba(52,34,27,.15) 0,rgba(52,34,27,0) 30%,rgba(52,34,27,0) calc(64px + min(112vw,480px)*.5),rgba(58,42,35,.85) calc(64px + min(112vw,480px)*.82),#3a2a23 calc(64px + min(112vw,480px)))}.hero .wrap{padding-top:calc(64px + min(112vw,480px)*.6);padding-bottom:56px}}
</style>
<section class="hero" id="top">
  <img class="bg" src="assets/img/hero2-1200.webp" srcset="assets/img/hero2-m.webp 900w, assets/img/hero2-1200.webp 1200w, assets/img/hero2-2000.webp 2000w" sizes="100vw" fetchpriority="high" alt="Žena v hořčicovém svetru se v podzimním parku tiskne ke stromu">
  <div class="wrap">
    <h1 class="pills" aria-label="<?= e(trim($c['hero']['pill1'] . ' ' . $c['hero']['pill2'] . ' ' . $c['hero']['pill3'])) ?>"><span><?= t($c['hero']['pill1']) ?></span> <span><?= t($c['hero']['pill2']) ?></span> <span><?= t($c['hero']['pill3']) ?></span></h1>
    <p class="lead"><?= t($c['hero']['lead']) ?></p>
    <div class="acts">
      <a href="#prihlaska" class="btn cta"><?= t($c['hero']['cta1']) ?></a>
      <a href="#podminky" class="btn line"><?= t($c['hero']['cta2']) ?></a>
    </div>
    <div class="chip"><b><?= t($c['hero']['chip_big']) ?></b><small><?= t($c['hero']['chip_small']) ?></small></div>
  </div>
</section>

<style>
.facts{background:var(--rose);color:#fff}
.facts .wrap{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px;padding-top:34px;padding-bottom:34px}
.facts div{display:flex;align-items:baseline;gap:14px}
.facts b{font-variant-numeric:tabular-nums;font-size:clamp(30px,3.4vw,44px);font-weight:500;line-height:1;white-space:nowrap}
.facts span{font-size:15px;line-height:1.35;opacity:.95}
@media(max-width:980px){.facts div{flex-direction:column;gap:4px}}
@media(max-width:600px){.facts .wrap{grid-template-columns:1fr;gap:14px}.facts div{flex-direction:row;gap:14px}}
</style>
<section class="facts" aria-label="Klinika v číslech">
  <div class="wrap">
<?php foreach ($c['facts'] as $f): ?>
    <div><b data-to="<?= (int)$f['num'] ?>" data-suf="<?= e($f['suf']) ?>"><?= fmt_num((int)$f['num']) . e($f['suf']) ?></b><span><?= t($f['label']) ?></span></div>
<?php endforeach ?>
  </div>
</section>

<style>
.why{padding:120px 0}
.why .wrap{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);gap:72px;align-items:center}
.why figure{margin:0;position:relative}
.why figure img{width:100%;aspect-ratio:4/5;object-fit:cover;border-radius:220px 220px 32px 32px;display:block}
.why figure figcaption{position:absolute;left:-18px;bottom:40px;background:var(--cream);border:2px solid var(--rose);color:var(--rose-d);border-radius:var(--pill);padding:12px 24px;font-weight:500;font-size:16px}
.why h2{margin-bottom:20px;color:var(--brown)}
.why .intro{font-size:19px;color:#6a5146;max-width:560px;margin-bottom:36px}
.reasons{list-style:none;margin:0;padding:0;border-top:1px solid rgba(74,52,43,.15)}
.reasons li{display:grid;grid-template-columns:48px minmax(0,1fr);gap:18px;padding:22px 0;border-bottom:1px solid rgba(74,52,43,.15)}
.reasons svg{width:44px;height:44px;color:var(--rose)}
.reasons h3{font-size:20px;margin-bottom:4px;color:var(--brown)}
.reasons p{margin:0;font-size:16px;color:#6a5146}
@media(max-width:900px){.why{padding:80px 0}.why .wrap{grid-template-columns:1fr;gap:48px}.why figure{max-width:440px}.why figure figcaption{left:12px}}
</style>
<section class="why" id="proc">
  <div class="wrap">
    <figure><img loading="lazy" decoding="async" src="assets/img/feet.webp" alt="Dlaně rodičů tvoří srdce kolem nožiček miminka"><figcaption><?= t($c['why']['caption']) ?></figcaption></figure>
    <div>
      <h2><?= t($c['why']['title']) ?></h2>
      <p class="intro"><?= t($c['why']['intro']) ?></p>
      <ul class="reasons">
<?php foreach ($c['why']['items'] as $it): ?>
        <li><?= ICONS[$it['icon']] ?? ICONS['srdce'] ?><div><h3><?= t($it['title']) ?></h3><p><?= t($it['text']) ?></p></div></li>
<?php endforeach ?>
      </ul>
    </div>
  </div>
</section>

<style>
.can{background:var(--sand);padding:120px 0}
.can .wrap{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:64px;align-items:start}
.can h2{color:var(--brown);margin-bottom:20px}
.can .intro{color:#6a5146;font-size:19px;margin-bottom:32px;max-width:520px}
.checks{list-style:none;margin:0;padding:0;display:grid;gap:12px}
.checks li{display:flex;gap:14px;align-items:flex-start;font-size:17px}
.checks li::before{content:"";flex:none;width:26px;height:26px;margin-top:1px;border-radius:50%;background:var(--rose) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 26 26'%3E%3Cpath d='M7.5 13.5l3.6 3.6 7.4-8' fill='none' stroke='%23fff' stroke-width='2.4' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") center/26px no-repeat}
.tester{background:var(--cream);border-radius:36px;padding:40px;box-shadow:0 30px 60px -30px rgba(74,52,43,.35)}
.tester h3{font-size:28px;color:var(--brown);margin-bottom:6px}
.tester>p{color:#6a5146;font-size:16px;margin-bottom:26px}
.fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px;margin-bottom:22px}
.fields label{display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500;color:var(--brown)}
.fields input{height:54px;border-radius:18px;border:2px solid #dccfc2;background:#fff;padding:0 16px;font:500 18px Fav,sans-serif;color:var(--ink)}
.fields input:focus{border-color:var(--rose);outline:none}
.result{border-radius:24px;padding:22px 24px;background:var(--blush);color:var(--brown);min-height:110px;transition:background .3s}
.result>b{display:block;font-size:20px;font-weight:500;margin-bottom:4px}
.result p{margin:0;font-size:15px}
.result.ok{background:#e4ecdf}.result.no{background:#f6dcd6}
.bmi{display:flex;align-items:baseline;gap:8px;margin:0 0 8px;font-size:14px;color:#8a7266}
.bmi strong{font-size:24px;font-weight:500;color:var(--rose)}
.result .go{display:flex;width:max-content;margin-top:16px;min-height:46px;font-size:15px}
.tester .note{font-size:13px;color:#8a7266;margin:16px 0 0}
@media(max-width:900px){.can{padding:80px 0}.can .wrap{grid-template-columns:1fr;gap:40px}.tester{padding:28px 22px}}
@media(max-width:480px){.fields{grid-template-columns:1fr}}
</style>
<section class="can" id="podminky">
  <div class="wrap">
    <div>
      <h2><?= t($c['can']['title']) ?></h2>
      <p class="intro"><?= t($c['can']['intro']) ?></p>
      <ul class="checks">
<?php foreach ($c['can']['items'] as $it): ?>
        <li><?= t($it) ?></li>
<?php endforeach ?>
      </ul>
    </div>
    <div class="tester">
      <h3><?= t($c['can']['tester_title']) ?></h3>
      <p><?= t($c['can']['tester_text']) ?></p>
      <div class="fields">
        <label>Věk<input id="age" type="number" inputmode="numeric" min="15" max="60" placeholder="25"></label>
        <label>Výška (cm)<input id="h" type="number" inputmode="numeric" min="130" max="210" placeholder="168"></label>
        <label>Váha (kg)<input id="w" type="number" inputmode="numeric" min="35" max="200" placeholder="60"></label>
      </div>
      <div class="result" id="res" aria-live="polite"><b>Vyplňte údaje výše</b><p>Výsledek se ukáže hned po zadání.</p></div>
      <p class="note"><?= t($c['can']['note']) ?></p>
    </div>
  </div>
</section>

<style>
.steps{padding:120px 0}
.steps .head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:56px}
.steps h2{color:var(--brown)}
.steps .head p{max-width:440px;color:#6a5146;margin:0}
.track{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px;counter-reset:s;position:relative}
.track::before{content:"";position:absolute;left:28px;right:28px;top:27px;height:2px;background:repeating-linear-gradient(90deg,var(--rose) 0 8px,transparent 8px 16px)}
.track li{position:relative;counter-increment:s}
.track li::before{content:counter(s);display:flex;align-items:center;justify-content:center;width:56px;height:56px;border-radius:50%;background:var(--cream);border:2px solid var(--rose);color:var(--rose-d);font-size:22px;font-weight:500;margin-bottom:22px;position:relative}
.track li:last-child::before{background:var(--coral);border-color:var(--coral);color:#fff}
.track h3{font-size:19px;color:var(--brown);margin-bottom:8px}
.track p{font-size:15px;color:#6a5146;margin:0}
.calm{margin-top:56px;display:flex;flex-wrap:wrap;gap:12px}
.calm span{border:2px solid var(--rose);color:var(--rose-d);border-radius:var(--pill);padding:10px 20px;font-weight:500;font-size:15px}
@media(max-width:980px){.steps{padding:80px 0}.track{grid-template-columns:minmax(0,1fr);gap:0}.track::before{left:27px;right:auto;top:28px;bottom:110px;width:2px;height:auto;background:repeating-linear-gradient(180deg,var(--rose) 0 8px,transparent 8px 16px)}.track li{display:grid;grid-template-columns:56px minmax(0,1fr);column-gap:20px;padding-bottom:28px}.track li::before{grid-row:span 2;margin:0}}
</style>
<section class="steps" id="prubeh">
  <div class="wrap">
    <div class="head"><h2><?= t($c['steps']['title']) ?></h2><p><?= t($c['steps']['intro']) ?></p></div>
    <ol class="track">
<?php foreach ($c['steps']['items'] as $it): ?>
      <li><h3><?= t($it['title']) ?></h3><p><?= t($it['text']) ?></p></li>
<?php endforeach ?>
    </ol>
<?php if ($c['steps']['calm']): ?>
    <div class="calm"><?php foreach ($c['steps']['calm'] as $s): ?><span><?= t($s) ?></span><?php endforeach ?></div>
<?php endif ?>
  </div>
</section>

<style>
.money{background:var(--brown);color:#fff;padding:110px 0;position:relative;overflow:hidden}
.money .wrap{display:grid;grid-template-columns:minmax(0,7fr) minmax(0,5fr);gap:64px;align-items:center}
.money .big{white-space:nowrap;font-size:clamp(44px,6.2vw,92px);font-weight:500;line-height:.9;letter-spacing:-.03em;margin:0 0 20px}
.money .big small{display:block;white-space:normal;font-size:clamp(20px,2vw,26px);letter-spacing:0;font-weight:400;opacity:.8;margin-bottom:14px}
.money p{font-size:18px;opacity:.9;max-width:520px}
.money ul{list-style:none;margin:0;padding:0;display:grid;gap:14px}
.money li{border:2px solid rgba(255,255,255,.35);border-radius:28px;padding:20px 24px}
.money li b{display:block;font-weight:500;font-size:19px;margin-bottom:2px}
.money li span{opacity:.8;font-size:15px}
.money::after{content:"";position:absolute;right:-180px;top:-180px;width:520px;height:520px;border:2px solid rgba(178,124,116,.5);border-radius:50%}
@media(max-width:820px){.money::after{display:none}}
@media(max-width:900px){.money{padding:80px 0}.money .wrap{grid-template-columns:1fr;gap:40px}}
</style>
<section class="money" id="kompenzace">
  <div class="wrap">
    <div>
      <p class="big"><small><?= t($c['money']['label']) ?></small><?= t($c['money']['big']) ?></p>
      <p><?= t($c['money']['text1']) ?></p>
<?php if ($c['money']['text2'] !== ''): ?>
      <p><?= t($c['money']['text2']) ?></p>
<?php endif ?>
    </div>
    <ul>
<?php foreach ($c['money']['items'] as $it): ?>
      <li><b><?= t($it['title']) ?></b><span><?= t($it['text']) ?></span></li>
<?php endforeach ?>
    </ul>
  </div>
</section>

<style>
.story{padding:110px 0 24px;background:var(--blush)}
.story .wrap{display:grid;grid-template-columns:minmax(0,6fr) minmax(0,5fr);gap:72px;align-items:center}
.story figure{margin:0;position:relative}
.story img{width:100%;aspect-ratio:5/4;object-fit:cover;object-position:35% 50%;border-radius:32px;display:block}
.story figure small{position:absolute;right:16px;bottom:12px;color:#fff;font-size:12px;opacity:.8}
.story h2{color:var(--brown);margin-bottom:24px}
.story .lead-s{color:#6a5146;font-size:18px;margin-bottom:20px}
.story blockquote{margin:0 0 24px;padding-left:22px;border-left:3px solid var(--rose);font:400 clamp(19px,1.6vw,22px)/1.5 Fav,Arial,sans-serif;color:var(--rose-d)}
.story p{color:#6a5146}
.story p.their{border-left:3px solid var(--rose);padding-left:18px;color:var(--brown)}
.story p.their+p.their{margin-top:-1em;padding-top:1em}
.story .who{display:inline-block;border:2px solid var(--rose);color:var(--rose-d);border-radius:var(--pill);padding:8px 18px;font-weight:500;font-size:15px;margin-top:6px}
@media(max-width:900px){.story{padding:80px 0}.story .wrap{grid-template-columns:1fr;gap:40px}}
</style>
<section class="story">
  <div class="wrap">
    <figure><img loading="lazy" decoding="async" src="assets/img/couple.webp" alt="Těhotná žena v objetí partnera na letní louce"><small>Ilustrační foto</small></figure>
    <div>
      <h2><?= t($c['story']['title']) ?></h2>
      <p class="lead-s"><?= t($c['story']['lead']) ?></p>
      <blockquote>„<?= t(trim($c['story']['quote'], " „“\"")) ?>“</blockquote>
      <span class="who"><?= t($c['story']['who']) ?></span>
    </div>
  </div>
</section>

<style>
.coord-s{padding:72px 0 110px;background:var(--blush)}
.coord-s .head{max-width:640px;margin-bottom:48px}
.coord-s h2{color:var(--brown);margin-bottom:16px}
.coord-s .head p{color:#6a5146;font-size:18px;margin:0}
.cgrid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:28px}
.cc{isolation:isolate;display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);background:var(--cream);border-radius:36px;overflow:hidden}
.cc .cph{overflow:hidden;position:relative;min-height:100%;aspect-ratio:3/4}
.cc img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;display:block}
.cc div{padding:32px 30px;display:flex;flex-direction:column}
.cc h3{font-size:26px;color:var(--brown);margin-bottom:4px}
.cc .role{font-size:14px;color:var(--rose-d);font-weight:500;margin-bottom:16px}
.cc p{font-size:16px;color:#6a5146}
.cc .ct{margin-top:auto;display:flex;flex-direction:column;gap:8px}
.cc .ct a{display:inline-flex;align-items:center;gap:10px;text-decoration:none;font-weight:500;color:var(--brown);font-size:17px}
.cc .ct a::before{content:"";width:34px;height:34px;flex:none;border-radius:50%;border:2px solid var(--rose);background:center/16px no-repeat}
.cc .ct a.tel::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238E5E57' stroke-width='2'%3E%3Cpath d='M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2'/%3E%3C/svg%3E")}
.cc .ct a.mail::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%238E5E57' stroke-width='2'%3E%3Crect x='3' y='5' width='18' height='14' rx='2'/%3E%3Cpath d='m3 7 9 6 9-6'/%3E%3C/svg%3E")}
@media(max-width:1000px){.cgrid{grid-template-columns:1fr}}
@media(max-width:560px){.coord-s{padding:80px 0}.cc{grid-template-columns:1fr}.cc .cph{aspect-ratio:4/3}.cc img{object-position:50% 20%}}
</style>
<section class="coord-s" id="kontakt">
  <div class="wrap">
    <div class="head"><h2><?= t($c['coord']['title']) ?></h2><p><?= t($c['coord']['intro']) ?></p></div>
    <div class="cgrid">
<?php foreach ($c['coord']['people'] as $p): ?>
      <article class="cc"><div class="cph"><img loading="lazy" decoding="async" src="<?= e($p['photo'] ?: 'assets/img/p-placeholder.webp') ?>" alt="<?= e($p['name']) ?>"></div><div><h3><?= t($p['name']) ?></h3><span class="role"><?= t($p['role']) ?></span><p><?= t($p['text']) ?></p><span class="ct"><?php if ($p['phone']): ?><a class="tel" href="<?= e(tel_href($p['phone'])) ?>"><?= t($p['phone']) ?></a><?php endif ?><?php if ($p['email']): ?><a class="mail" href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a><?php endif ?></span></div></article>
<?php endforeach ?>
    </div>
  </div>
</section>

<style>
.about{padding:120px 0 40px}
.about .top{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,6fr);gap:64px;align-items:center;margin-bottom:88px}
.about h2{color:var(--brown);margin-bottom:20px}
.about .top p{color:#6a5146;font-size:17px}
.about .badges{display:flex;flex-wrap:wrap;gap:10px;margin-top:24px}
.about .badges span{border:2px solid var(--rose);color:var(--rose-d);border-radius:var(--pill);padding:9px 18px;font-weight:500;font-size:14px}
.about .bld{margin:0}
.about .bld img{width:100%;display:block;aspect-ratio:4/3;object-fit:cover;object-position:48% 55%}
.about .bld figcaption{font-size:14px;color:#8a7266;margin-top:10px}
.about .nums{display:grid;grid-template-columns:1fr 1fr;gap:28px;margin:28px 0 0;max-width:520px}.about .nums span{display:block;margin-top:6px;line-height:1.35}
.about .nums b{display:block;font-size:40px;font-weight:500;color:var(--brown);line-height:1}
.about .nums span{font-size:14px;color:#6a5146}
.about h3.sub{font-size:28px;color:var(--brown);margin-bottom:28px}
.docs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:32px 24px}
@media(min-width:981px){.docs .doc img{aspect-ratio:4/5;object-position:50% 25%}}
.doc .ph{border-radius:28px;overflow:hidden;margin-bottom:14px}
.doc img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
.about .ph{isolation:isolate}.about .ph img,.cc img{transition:transform .6s cubic-bezier(.2,.7,.2,1)}
.doc:hover img,.bld:hover img,.cc:hover img{transform:scale(1.05)}
.bld .ph{border-radius:32px;overflow:hidden}
.doc b{display:block;font-weight:500;color:var(--brown);font-size:18px;line-height:1.25}
.doc span{font-size:14px;color:#8a7266}
.about .subp{max-width:760px;margin:-12px 0 32px;color:#6a5146}
.about .also{margin-top:32px;color:#6a5146;font-size:15px;max-width:760px}
@media(max-width:980px){.about{padding:80px 0 32px}.about .top{grid-template-columns:1fr;gap:32px;margin-bottom:56px}.docs{grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}}
</style>
<section class="about" id="tym">
  <div class="wrap">
    <div class="top">
      <div>
        <h2><?= t($c['about']['title']) ?></h2>
<?php foreach ($c['about']['paras'] as $p): ?>
        <p><?= t($p) ?></p>
<?php endforeach ?>
<?php if ($c['about']['nums']): ?>
        <div class="nums"><?php foreach ($c['about']['nums'] as $n): ?><div><b><?= t($n['num']) ?></b><span><?= t($n['label']) ?></span></div><?php endforeach ?></div>
<?php endif ?>
<?php if ($c['about']['badges']): ?>
        <div class="badges"><?php foreach ($c['about']['badges'] as $b): ?><span><?= t($b) ?></span><?php endforeach ?></div>
<?php endif ?>
      </div>
      <figure class="bld"><div class="ph"><img loading="lazy" decoding="async" src="assets/img/building.webp" alt="Budova kliniky IVF Zlín, U Lomu 638"></div><figcaption><?= t($c['about']['caption']) ?></figcaption></figure>
    </div>
    <h3 class="sub"><?= t($c['about']['docs_title']) ?></h3>
    <p class="subp"><?= t($c['about']['docs_intro']) ?></p>
    <div class="docs">
<?php foreach ($c['about']['doctors'] as $d): ?>
      <div class="doc"><div class="ph"><img loading="lazy" decoding="async" src="<?= e($d['photo'] ?: 'assets/img/p-placeholder.webp') ?>" alt="<?= e($d['name']) ?>"></div><b><?= t($d['name']) ?></b><span><?= t($d['role']) ?></span></div>
<?php endforeach ?>
    </div>
<?php if ($c['about']['also'] !== ''): ?>
    <p class="also"><?= t($c['about']['also']) ?></p>
<?php endif ?>
  </div>
</section>

<style>
.faq{padding:72px 0 120px}
.faq .wrap{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,7fr);gap:64px}
.faq h2{color:var(--brown);margin-bottom:16px}
.faq .side p{color:#6a5146}
.faq details{border-bottom:1px solid rgba(74,52,43,.18)}
.faq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;gap:20px;align-items:center;padding:24px 0;font-size:20px;font-weight:500;color:var(--brown)}
.faq summary::-webkit-details-marker{display:none}
.faq summary i{flex:none;width:40px;height:40px;border-radius:50%;border:2px solid var(--rose);position:relative;transition:transform .25s,background .25s}
.faq summary i::before,.faq summary i::after{content:"";position:absolute;left:50%;top:50%;width:14px;height:2px;background:var(--rose-d);transform:translate(-50%,-50%)}
.faq summary i::after{transform:translate(-50%,-50%) rotate(90deg)}
.faq details[open] summary i{transform:rotate(45deg);background:var(--blush)}
.faq details p{color:#6a5146;margin:0 0 24px;max-width:640px}
@media(max-width:900px){.faq{padding:48px 0 80px}.faq .wrap{grid-template-columns:1fr;gap:24px}.faq summary{font-size:18px}}
</style>
<section class="faq" id="otazky">
  <div class="wrap">
    <div class="side"><h2><?= t($c['faq']['title']) ?></h2><p><?= t($c['faq']['intro']) ?></p></div>
    <div id="faqlist">
<?php foreach ($c['faq']['items'] as $i => $q): ?>
      <details<?= $i ? '' : ' open' ?>><summary><?= t($q['q']) ?><i></i></summary><p><?= t($q['a']) ?></p></details>
<?php endforeach ?>
    </div>
  </div>
</section>

<style>
.join{background:var(--rose);color:#fff;padding:110px 0}
.join .wrap{display:grid;grid-template-columns:minmax(0,4fr) minmax(0,7fr);gap:64px;align-items:start}
.join h2{margin-bottom:20px}
.join .side p{font-size:18px;opacity:.95;max-width:440px}
.join .side .call{margin-top:28px;font-size:15px;opacity:.9}
.join .side .call a{color:#fff;font-weight:500}
.join form{background:var(--cream);color:var(--ink);border-radius:36px;padding:40px;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}
.join label{display:flex;flex-direction:column;gap:6px;font-size:14px;font-weight:500;color:var(--brown);grid-column:span 3}
.join label.s2{grid-column:span 2}.join label.s4{grid-column:span 4}.join label.s6{grid-column:1/-1}
.join input[type=text],.join input[type=email],.join input[type=tel],.join input[type=date],.join input[type=number]{height:54px;border-radius:18px;border:2px solid #dccfc2;background:#fff;padding:0 16px;font:400 16px Fav,sans-serif;color:var(--ink);width:100%;min-width:0;max-width:100%}.join input::placeholder{color:#b3a196}
.join input:focus{border-color:var(--rose);outline:none}
.join fieldset{grid-column:1/-1;border:0;margin:0;padding:0}
.join legend{font-size:14px;font-weight:500;color:var(--brown);margin-bottom:10px;padding:0}
.join .opts{display:flex;flex-wrap:wrap;gap:8px}
.join .opts label{grid-column:auto;flex-direction:row;font-weight:400;font-size:15px;gap:0;cursor:pointer}
.join .opts input{position:absolute;opacity:0;pointer-events:none}
.join .opts span{display:inline-flex;align-items:center;min-height:44px;padding:0 18px;border:2px solid #dccfc2;border-radius:var(--pill);background:#fff;transition:all .15s}
.join .opts input:checked+span{background:var(--rose);border-color:var(--rose);color:#fff}
.join .opts input:focus-visible+span{outline:3px solid var(--blue);outline-offset:2px}
.join .other{margin-top:10px;display:none}.join .other.on{display:block}
.join .sec{grid-column:1/-1;font-size:13px;color:#8a7266;margin:6px 0 -4px;border-top:1px solid #e3d8cc;padding-top:18px}
.join .agree{grid-column:1/-1;flex-direction:row;align-items:flex-start;gap:12px;font-weight:400;font-size:14px;color:#6a5146}
.join .agree input{width:22px;height:22px;flex:none;margin:1px 0 0;accent-color:var(--rose)}
.join .agree a{color:var(--rose-d);font-weight:500}
.join .hp{position:absolute;left:-9999px}
.join .btn{grid-column:1/-1;justify-self:start}
.join .done{grid-column:1/-1;background:#e4ecdf;border-radius:20px;padding:18px 20px;color:var(--brown);display:none;margin:0}
.join .err{grid-column:1/-1;color:#b3261e;font-size:14px;display:none;margin:0}
.join .bad{border-color:#d9534f!important}
@media(max-width:980px){.join{padding:80px 0}.join .wrap{grid-template-columns:1fr;gap:32px}.join form{padding:26px 20px}}
@media(max-width:560px){.join form{grid-template-columns:1fr}.join label,.join label.s2,.join label.s4{grid-column:1/-1}}
</style>
<section class="join" id="prihlaska">
  <div class="wrap">
    <div class="side">
      <h2><?= t($c['join']['title']) ?></h2>
      <p><?= t($c['join']['text']) ?></p>
      <p class="call">Raději zavoláte? <a href="<?= e(tel_href($c['contact']['phone'])) ?>"><?= t($c['contact']['phone']) ?></a></p>
    </div>
    <form id="form" novalidate>
      <label class="s6">Jméno a příjmení *<input type="text" name="jmeno" required autocomplete="name"></label>
      <label class="s2">Datum narození *<input type="text" name="narozeni" id="dob" inputmode="numeric" autocomplete="bday" placeholder="např. 15. 4. 1998" pattern="\s*\d{1,2}\s*[./-]\s*\d{1,2}\s*[./-]\s*\d{4}\s*" title="Zadejte datum ve tvaru den. měsíc. rok, např. 15. 4. 1998" required></label>
      <label class="s2">Věk *<input type="number" name="vek" id="vek" min="15" max="60" required inputmode="numeric"></label>
      <label class="s2">Město *<input type="text" name="mesto" required autocomplete="address-level2"></label>
      <label>E-mail *<input type="email" name="email" required autocomplete="email"></label>
      <label>Telefon *<input type="tel" name="telefon" required autocomplete="tel"></label>
      <p class="sec">Pár otázek</p>
      <fieldset><legend>Už jste darovala vajíčka? *</legend><div class="opts">
        <label><input type="radio" name="darovala" value="nase" required><span>Ano – na naší klinice</span></label>
        <label><input type="radio" name="darovala" value="jina"><span>Ano – na jiné klinice</span></label>
        <label><input type="radio" name="darovala" value="ne"><span>Ne</span></label></div></fieldset>
      <fieldset><legend>Kojíte aktuálně? *</legend><div class="opts">
        <label><input type="radio" name="kojeni" value="ano" required><span>Ano</span></label>
        <label><input type="radio" name="kojeni" value="ne"><span>Ne</span></label></div></fieldset>
            <fieldset><legend>Jak jste se o&nbsp;nás dozvěděla? * <span style="font-weight:400;color:#8a7266">(můžete vybrat více)</span></legend><div class="opts" id="zdroj">
<?php foreach (array_merge($c['join']['sources'], ['Ostatní']) as $s): ?>
        <label><input type="checkbox" name="zdroj[]" value="<?= e($s) ?>"><span><?= t($s) ?><?= $s === 'Ostatní' ? ':' : '' ?></span></label>
<?php endforeach ?>
      </div>
        <input type="text" name="zdroj_jine" class="other" id="other" placeholder="Napište, odkud o nás víte" aria-label="Ostatní – upřesnění"></fieldset>
      <p class="sec">Ochrana proti spamu</p>
      <label class="s2">Zadejte číslo „30“ *<input type="text" name="antispam" id="spam" required inputmode="numeric"></label>
      <input class="hp" type="text" name="nevyplnuj1" tabindex="-1" autocomplete="off" aria-hidden="true">
      <input class="hp" type="text" name="nevyplnuj2" tabindex="-1" autocomplete="off" aria-hidden="true">
      <label class="agree"><input type="checkbox" name="souhlas" required><span>Beru na vědomí <a href="#gdpr" data-gdpr>zpracování osobních údajů</a> za účelem zařazení do dárcovského programu a kontaktování koordinátorkou.</span></label>
      <p class="err" id="err">Vyplňte prosím všechna povinná pole označená hvězdičkou, správně opište číslo 30 a potvrďte souhlas.</p>
      <p class="done" id="done"><?= t($c['join']['done']) ?></p>
      <button class="btn cta" type="submit">Odeslat přihlášku</button>
    </form>
  </div>
</section>

<style>
.foot{background:var(--cream);color:var(--ink)}
.foot .photo{height:340px;background:center 60%/cover no-repeat;position:relative}
.foot .photo::after{content:"";position:absolute;inset:0;background:linear-gradient(0deg,var(--ink),rgba(58,42,35,.1) 70%)}
.foot .wrap{display:grid;grid-template-columns:minmax(0,4fr) repeat(3,minmax(0,2fr));gap:40px;padding-top:72px;padding-bottom:56px;position:relative}
.foot img.lg{height:52px;margin-bottom:18px}
.foot h3{font-size:15px;font-weight:500;color:var(--brown);margin-bottom:12px}
.foot p,.foot a{font-size:15px;line-height:1.7;margin:0;text-decoration:none;color:#6a5146}
.foot a:hover{color:var(--rose-d)}
.foot .dr{background:linear-gradient(180deg,var(--sand) 0%,var(--blush) 100%);overflow:hidden;position:relative}
.foot .dr .wrap{position:relative;display:grid;grid-template-columns:minmax(0,7fr) minmax(0,4fr);gap:40px;align-items:end;padding-top:64px;padding-bottom:0}
.foot .dr .txt{padding-bottom:72px;align-self:center;padding-top:8px}
.foot .dr h2{color:var(--brown);font-size:clamp(30px,3.6vw,46px);margin-bottom:18px}
.foot .dr p{font-size:17px;color:#6a5146;max-width:520px;margin-bottom:28px}
.foot .dr .sig b{display:block;color:var(--brown);font-weight:500;font-size:18px}
.foot .dr .sig span{font-size:14px;color:#8a7266}
.foot .dr .acts{display:flex;flex-wrap:wrap;gap:12px;margin-bottom:32px}
.foot .dr .btn.line{color:var(--brown)}.foot .dr .btn.line:hover{background:var(--brown);color:#fff}
.foot .dr figure{margin:0;position:relative;justify-self:center;width:100%;max-width:290px}
.foot .dr img{width:100%;display:block;filter:drop-shadow(0 20px 24px rgba(74,52,43,.16))}
.foot .dr figcaption{position:absolute;left:-28px;bottom:28px;background:var(--cream);border-radius:18px;padding:10px 16px;box-shadow:0 14px 30px -16px rgba(74,52,43,.4)}
.foot .dr figcaption b{display:block;font-weight:500;font-size:15px;color:var(--brown);line-height:1.3}
.foot .dr figcaption span{display:block;margin-top:3px;font-size:13px;line-height:1.35;color:#8a7266}
@media(max-width:820px){.foot .dr .wrap{grid-template-columns:1fr;gap:0;padding-top:64px}.foot .dr .txt{padding-bottom:24px}.foot .dr figure{max-width:240px}.foot .dr figcaption{left:-12px}}
.foot .bar{border-top:1px solid rgba(74,52,43,.12)}
.foot .bar .wrap{display:flex;flex-wrap:wrap;justify-content:space-between;gap:12px;padding-top:20px;padding-bottom:20px;font-size:13px;color:#8a7266}
@media(max-width:900px){.foot .wrap{grid-template-columns:repeat(2,minmax(0,1fr))}.foot .wrap>div:first-child{grid-column:1/-1}.foot .photo{height:220px}}
</style>
<footer class="foot">
  <div class="dr"><div class="wrap">
    <div class="txt">
      <h2><?= t($c['footer']['title']) ?></h2>
      <p><?= t($c['footer']['text']) ?></p>
      <div class="acts"><a href="#prihlaska" class="btn cta"><?= t($c['hero']['cta1']) ?></a><a href="#kontakt" class="btn line">Kontakt na koordinátorky</a></div>
    </div>
    <figure><img loading="lazy" decoding="async" src="assets/img/rumpik-cut.webp" alt="<?= e($c['footer']['doc_name']) ?>"><figcaption><b><?= t($c['footer']['doc_name']) ?></b><span><?= t($c['footer']['doc_role'], true) ?></span></figcaption></figure>
  </div></div>
  <div class="wrap">
    <div><img loading="lazy" decoding="async" class="lg" src="assets/img/logo-rose.webp" alt="IVF Zlín"><p><?= t($c['footer']['tagline'], true) ?></p></div>
    <div><h3>Adresa</h3><p><?= t($c['contact']['address'], true) ?></p></div>
    <div><h3>Kontakt</h3><p><?php
      $links = [];
      foreach ($c['coord']['people'] as $p) if ($p['phone']) $links[] = '<a href="' . e(tel_href($p['phone'])) . '">' . t($p['phone']) . '</a>';
      foreach ($c['coord']['people'] as $p) if ($p['email']) $links[] = '<a href="mailto:' . e($p['email']) . '">' . e($p['email']) . '</a>';
      echo implode('<br>', $links); ?></p></div>
    <div><h3>Odkazy</h3><p><a href="#podminky">Podmínky</a><br><a href="#prubeh">Jak to probíhá</a><br><a href="#otazky">Časté otázky</a><br><a href="ochrana-osobnich-udaju">Ochrana osobních údajů</a><br><a href="https://www.ivfzlin.cz">ivfzlin.cz</a></p></div>
  </div>
  <div class="bar"><div class="wrap"><span>© <?= date('Y') ?> IVF Zlín</span><a href="#gdpr" data-gdpr>Zpracování osobních údajů</a></div></div>
</footer>

<style>
dialog.gd{border:0;border-radius:32px;padding:0;max-width:760px;width:calc(100% - 32px);max-height:86vh;background:var(--cream);color:var(--ink);box-shadow:0 40px 80px -20px rgba(0,0,0,.45)}
dialog.gd::backdrop{background:rgba(58,42,35,.6);backdrop-filter:blur(4px)}
.gd .in{padding:40px 44px;overflow:auto;max-height:86vh}
.gd h2{font-size:32px;color:var(--brown);margin-bottom:8px}
.gd h3{font-size:18px;color:var(--brown);margin:24px 0 6px}
.gd p,.gd li{font-size:15px;color:#5d473c}
.gd ul{padding-left:20px;margin:0 0 8px}
.gd .x{position:sticky;top:0;float:right;width:44px;height:44px;border-radius:50%;border:2px solid var(--rose);background:var(--cream);cursor:pointer;font-size:22px;color:var(--rose-d);line-height:1}
@media(max-width:560px){.gd .in{padding:28px 22px}}
</style>
<dialog class="gd" id="gdpr" aria-labelledby="gdpr-t"><div class="in">
<button class="x" id="gdx" aria-label="Zavřít">×</button>
<h2 id="gdpr-t">Ochrana osobních údajů</h2>
<p>Jak nakládáme s údaji, které nám svěříte přes tento web.</p>
<h3>Správce údajů</h3>
<p>IVF Czech Republic s. r. o., IČO 255 94 575, Grohova 117/21, 602 00 Brno, zapsaná u Krajského soudu v Brně, oddíl C, vložka 36412.</p>
<h3>Jaké údaje zpracováváme</h3>
<ul><li>Údaje z formuláře: jméno, datum narození, kontakt (telefon, e-mail), město bydliště a odpovědi na otázky v přihlášce.</li><li>Údaje o návštěvě webu (cookies): např. IP adresu, typ prohlížeče a délku návštěvy. Web používá Google Analytics.</li></ul>
<h3>Proč je zpracováváme</h3>
<p>Abychom vás mohli kontaktovat, vysvětlit vám průběh darování a domluvit první návštěvu. Údaje o návštěvě webu slouží ke zlepšování stránek. Marketingové cookies používáme jen s vaším souhlasem.</p>
<h3>Jak dlouho</h3>
<p>Údaje uchováváme jen po dobu nezbytnou pro daný účel nebo pro uplatnění právních nároků. Zdravotnickou dokumentaci archivujeme podle zákona.</p>
<h3>Vaše práva</h3>
<p>Máte právo na přístup ke svým údajům, jejich opravu, výmaz, omezení zpracování a přenositelnost. Můžete vznést námitku a kdykoli odvolat souhlas (to nemá vliv na zpracování před odvoláním). Stížnost můžete podat Úřadu pro ochranu osobních údajů, Pplk. Sochora 27, 170 00 Praha 7, www.uoou.cz.</p>
<h3>Kontakt</h3>
<p><a href="ochrana-osobnich-udaju">Plné znění ochrany osobních údajů</a></p>
<p>Pověřenec pro ochranu osobních údajů: Lenka Brazdilová, lenka.brazdilova@ivfzlin.cz<br>Poštou: Klinika reprodukční medicíny a gynekologie Zlín, U Lomu 638, 760 01 Zlín</p>
</div></dialog>

<style>
/* pojistka pro texty z administrace: dlouhé slovo se zalomí místo přetečení */
.pills span,.calm span,.badges span,.btn,.cc h3,.cc .ct a,.foot a,.doc b,.facts span,.reasons h3,.track h3,.nums b{overflow-wrap:anywhere}
.about .nums>div{min-width:0}
.btn{white-space:normal;text-align:center;line-height:1.2;padding-top:8px;padding-bottom:8px}
.money .big,.chip b{white-space:normal}
.cc .ct a{min-width:0;max-width:100%}
.pills span{max-width:100%}
html,body{overflow-x:hidden}
@supports (overflow:clip){html,body{overflow-x:clip}}
html:has(body.menu-open){overflow:hidden}
.facts b{flex:none}
.money .big{overflow-wrap:anywhere}
@media(prefers-reduced-motion:reduce){.pills span{opacity:1!important;transform:none!important}}
</style>
<script>
{
const CFG=<?= json_encode(['amin'=>(int)$c['can']['age_min'],'amax'=>(int)$c['can']['age_max'],'bmi'=>(int)$c['can']['bmi_max'],'tel'=>$c['contact']['phone']], JSON_UNESCAPED_UNICODE) ?>;


const fmt=n=>String(n).replace(/\B(?=(\d{3})+(?!\d))/g,'\u00a0');
const facts=document.querySelectorAll('.facts [data-to]');
const runCount=()=>facts.forEach(el=>{const to=+el.dataset.to,suf=el.dataset.suf||'',t0=performance.now(),d=1600;
  const step=now=>{const p=Math.min((now-t0)/d,1),e=1-Math.pow(1-p,3);el.textContent=fmt(Math.round(to*e))+suf;if(p<1)requestAnimationFrame(step)};
  el.textContent='0'+suf;requestAnimationFrame(step)});
if(facts.length&&!matchMedia('(prefers-reduced-motion: reduce)').matches){
  if('IntersectionObserver' in window){const io=new IntersectionObserver(es=>{if(es.some(e=>e.isIntersecting)){io.disconnect();runCount()}},{threshold:.3});io.observe(document.querySelector('.facts'))}else runCount();
}

const nav=document.getElementById('nav');
const onScroll=()=>nav.classList.toggle('solid',scrollY>40);
addEventListener('scroll',onScroll,{passive:true});onScroll();
const bg=document.getElementById('burger');
const setMenu=o=>{nav.classList.toggle('open',o);document.body.classList.toggle('menu-open',o);bg.setAttribute('aria-expanded',o);bg.setAttribute('aria-label',o?'Zavřít menu':'Otevřít menu')};
bg.addEventListener('click',()=>setMenu(!nav.classList.contains('open')));
document.getElementById('scrim').addEventListener('click',()=>setMenu(false));
addEventListener('keydown',e=>{if(e.key==='Escape')setMenu(false)});
document.querySelectorAll('#menu a').forEach(a=>a.addEventListener('click',()=>setMenu(false)));

const $=id=>document.getElementById(id),res=$('res');
const check=()=>{
  const a=+$('age').value,h=+$('h').value,w=+$('w').value;
  if(!a&&!h&&!w){res.className='result';res.innerHTML='<b>Vyplňte údaje výše</b><p>Výsledek se ukáže hned po zadání.</p>';return}
  const bmi=h&&w?w/((h/100)**2):0, issues=[];
  if(a&&(a<CFG.amin||a>CFG.amax))issues.push(a<CFG.amin?`Dárkyní se můžete stát od ${CFG.amin} let.`:`Horní věková hranice pro dárkyně je ${CFG.amax} let.`);
  if(bmi&&bmi>CFG.bmi)issues.push(`BMI nad ${CFG.bmi} je mimo podmínky programu.`);
  const b=bmi?`<div class="bmi">Vaše BMI <strong>${bmi.toFixed(1).replace('.',',')}</strong></div>`:'';
  if(issues.length){res.className='result no';res.innerHTML=`<b>Tentokrát to bohužel nevychází</b>${b}<p>${issues.join(' ')}</p>`}
  else if(a&&bmi){res.className='result ok';res.innerHTML=`<b>Základní podmínky splňujete</b>${b}<p>Skvělé! Další krok je <a href="#prihlaska" style="color:inherit;font-weight:500">krátký formulář</a> – koordinátorka se vám ozve.</p><a href="#prihlaska" class="btn cta go">Vyplnit přihlášku</a>`}
  else{res.className='result';res.innerHTML=`<b>Zatím to vypadá dobře</b>${b}<p>Doplňte zbývající údaje.</p>`}
};
['age','h','w'].forEach(i=>$(i).addEventListener('input',check));

$('zdroj').addEventListener('change',()=>$('other').classList.toggle('on',!!$('zdroj').querySelector('input[value="Ostatní"]:checked')));
$('dob').addEventListener('input',()=>{const m=$('dob').value.match(/^\s*(\d{1,2})\s*[./-]\s*(\d{1,2})\s*[./-]\s*(\d{4})\s*$/);if(!m)return;const d=new Date(+m[3],m[2]-1,+m[1]);if(isNaN(d)||d.getMonth()!==m[2]-1)return;const n=new Date();let a=n.getFullYear()-d.getFullYear();if(n<new Date(n.getFullYear(),d.getMonth(),d.getDate()))a--;if(a>0&&a<100)$('vek').value=a});
const dlg=$('gdpr');
document.addEventListener('click',e=>{const a=e.target.closest('[data-gdpr]');if(a){e.preventDefault();try{dlg.showModal()}catch(_){dlg.setAttribute('open','')}}});
$('gdx').addEventListener('click',()=>dlg.close());
dlg.addEventListener('click',e=>{if(e.target===dlg)dlg.close()});
$('form').addEventListener('submit',e=>{
  e.preventDefault();const f=e.target;let ok=true;
  f.querySelectorAll('input[required]:not([type=radio]):not([type=checkbox])').forEach(i=>{const b=!i.value.trim()||(i.type==='email'&&!/\S+@\S+\.\S+/.test(i.value));i.classList.toggle('bad',b);if(b)ok=false});
  ['darovala','kojeni','zdroj[]'].forEach(n=>{if(!f.querySelector(`input[name="${n}"]:checked`))ok=false});
  if($('spam').value.trim()!=='30'){ok=false;$('spam').classList.add('bad')}
  if(!f.souhlas.checked)ok=false;
  const err=$('err'),btn=f.querySelector('button');
  err.textContent='Vyplňte prosím všechna povinná pole označená hvězdičkou, správně opište číslo 30 a potvrďte souhlas.';
  err.style.display=ok?'none':'block';
  if(!ok)return;
  const finish=()=>{$('done').style.display='block';btn.textContent='Odesláno';btn.disabled=true};
  const live=/^https?:$/.test(location.protocol)&&!/github\.io$|claude|usercontent/.test(location.hostname);
  if(!live){finish();return}
  btn.disabled=true;btn.textContent='Odesílám…';
  fetch('odeslat.php',{method:'POST',body:new FormData(f)}).then(r=>r.json()).then(j=>{
    if(j.ok){location.href='podekovani';return}else{err.textContent=j.error||'Odeslání se nepodařilo.';err.style.display='block';btn.disabled=false;btn.textContent='Odeslat přihlášku'}
  }).catch(()=>{err.textContent='Odeslání se nepodařilo. Zavolejte nám prosím na '+CFG.tel+'.';err.style.display='block';btn.disabled=false;btn.textContent='Odeslat přihlášku'});
});
}
</script>
</body>
</html>
