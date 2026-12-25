<?php
// Šablona webu – verze B (revize designu). Texty jsou v data/content.json, stejná administrace jako verze A.
/** @var array $c  obsah */
/** @var bool $gtm  vkládat Google Tag Manager */
if (!defined('ICONS_DEFINED')) { define('ICONS_DEFINED', 1);
define('ICONS', [
  'srdce' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 36s-13-7.5-13-17a7 7 0 0 1 13-3.6A7 7 0 0 1 35 19c0 9.5-13 17-13 17Z"/></svg>',
  'plus' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2"><circle cx="22" cy="22" r="13"/><path d="M22 15v14M15 22h14"/></svg>',
  'dna' => '<svg viewBox="0 0 44 44" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M15 8c0 7 14 7 14 14s-14 7-14 14M29 8c0 7-14 7-14 14s14 7 14 14"/></svg>',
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
<style>
/* ===== IVF Zlín – darování vajíček · verze B ===== */
@font-face{font-family:Fav;src:url(assets/fonts/fav-regular.woff2) format("woff2");font-weight:400;font-display:swap}
@font-face{font-family:Fav;src:url(assets/fonts/fav-medium.woff2) format("woff2");font-weight:500;font-display:swap}
:root{
  --paper:#F7F4EF; --paper2:#EFE8DF; --ink:#2B1F19; --text:#45352D; --muted:#6F5E54;
  --rule:#DDD3C7; --rose:#8A5B53; --dark:#33241E; --cta:#C2382F; --cta-h:#A82F27;
  --wrap:1280px; --pad:clamp(20px,5vw,56px); --sec:clamp(88px,10vw,152px); --gap:clamp(16px,2vw,24px);
  color-scheme:light;
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:76px;-webkit-text-size-adjust:100%}
body{margin:0;background:var(--paper);color:var(--text);font:400 17px/1.6 Fav,"Helvetica Neue",Arial,sans-serif;-webkit-font-smoothing:antialiased}
img{display:block;max-width:100%;height:auto}
a{color:inherit}
h1,h2,h3,p,ul,ol,dl,dd,figure,blockquote{margin:0}
h1,h2,h3{color:var(--ink);font-weight:400;letter-spacing:-.02em}
h2{font-size:clamp(34px,4.4vw,58px);line-height:1.04}
h3{font-size:19px;line-height:1.3;font-weight:500;letter-spacing:-.005em}
:focus-visible{outline:2px solid var(--cta);outline-offset:3px}
.wrap{max-width:var(--wrap);margin:0 auto;padding:0 var(--pad)}
.grid{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:var(--gap)}
.sec{padding:var(--sec) 0}
.lead{font-size:clamp(18px,1.5vw,21px);line-height:1.5;color:var(--text)}
.kicker{display:block;font-size:14px;font-weight:500;color:var(--rose);margin-bottom:20px;letter-spacing:.01em}
.muted{color:var(--muted)}
.rule{border-top:1px solid var(--rule)}
.btn{display:inline-flex;align-items:center;justify-content:center;min-height:52px;padding:0 26px;border-radius:4px;font:500 16px/1.2 Fav,Arial,sans-serif;text-decoration:none;cursor:pointer;border:1.5px solid transparent;transition:background .2s,color .2s,border-color .2s;text-align:center}
.btn.cta{background:var(--cta);color:#fff}
.btn.cta:hover{background:var(--cta-h)}
.btn.line{border-color:currentColor;color:var(--ink);background:transparent}
.btn.line:hover{background:var(--ink);color:var(--paper);border-color:var(--ink)}
.tlink{font-weight:500;color:var(--ink);text-decoration:underline;text-decoration-thickness:1px;text-underline-offset:4px}
.tlink:hover{color:var(--cta)}

/* navigace */
.nav{position:sticky;top:0;z-index:50;background:rgba(247,244,239,.94);backdrop-filter:saturate(1.2) blur(10px);-webkit-backdrop-filter:saturate(1.2) blur(10px);border-bottom:1px solid transparent;transition:border-color .2s}
.nav.solid{background:rgba(247,244,239,.96);border-bottom-color:var(--rule)}
.nav.open{background:#F7F4EF;border-bottom-color:var(--rule)}
.nav .wrap{display:flex;align-items:center;gap:32px;height:76px}
.nav .logo img{height:44px;width:auto}
.nav .logo .w{display:none}
.nav ul{display:flex;gap:28px;list-style:none;padding:0;margin:0 0 0 auto}
.nav ul a{text-decoration:none;font-size:15px;color:var(--text)}
.nav ul a:hover{color:var(--cta)}
.nav .mcta{display:none}
.nav>.wrap>.btn{min-height:44px;padding:0 20px;font-size:15px}
.burger{display:none;background:none;border:0;padding:10px;margin-right:-10px;color:var(--ink);cursor:pointer}
.burger span{display:block;width:24px;height:2px;background:currentColor;transition:transform .3s}
.burger span+span{margin-top:7px}
.scrim{display:none}

/* úvod – stejný jako ve verzi A */
.hero{position:relative;min-height:min(calc(100svh - 76px),860px);display:flex;align-items:flex-end;color:#fff;overflow:hidden;background:#3a2a23}
.hero img.bg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;object-position:62% 0%}
@media(min-width:1700px){.hero img.bg{object-position:62% 16%}}
@media(min-width:2200px){.hero img.bg{object-position:60% 22%}}
.hero::before{content:"";position:absolute;inset:0;z-index:1;background:linear-gradient(90deg,rgba(52,34,27,.86) 0%,rgba(52,34,27,.7) 30%,rgba(52,34,27,.35) 55%,rgba(52,34,27,0) 75%),linear-gradient(0deg,rgba(52,34,27,.5),rgba(52,34,27,0) 40%)}
.hero .wrap{position:relative;z-index:2;width:100%;padding-top:120px;padding-bottom:72px}
.pills{display:flex;flex-direction:column;align-items:flex-start;gap:12px;margin:0 0 28px;font-size:clamp(30px,5vw,64px);font-weight:500;text-transform:uppercase;letter-spacing:.01em;line-height:1;color:#fff}
.pills span{display:inline-block;border:3px solid #fff;border-radius:999px;padding:.16em .55em .2em;opacity:0;transform:translateY(14px);animation:pin .7s cubic-bezier(.2,.7,.2,1) forwards;white-space:nowrap;max-width:100%}
.pills span:nth-child(2){margin-left:1.4em;animation-delay:.15s}
.pills span:nth-child(3){margin-left:.6em;animation-delay:.3s}
@keyframes pin{to{opacity:1;transform:none}}
.hero .lead{max-width:520px;font-size:clamp(17px,1.6vw,20px);margin-bottom:32px;color:#fff;opacity:.95;text-shadow:0 1px 12px rgba(40,25,20,.45)}
.hero .acts{display:flex;flex-wrap:wrap;gap:14px}
.hero .btn{border-radius:999px;min-height:52px;padding:0 28px;font-size:17px;border-width:2px}
.hero .btn.cta{background:#EC4F4F}
.hero .btn.cta:hover{background:#D94444}
.hero .btn.line{color:#fff;border-color:#fff}
.hero .btn.line:hover{background:#fff;color:var(--ink)}
.chip{position:absolute;right:var(--pad);bottom:72px;z-index:2;background:rgba(255,255,255,.16);backdrop-filter:blur(14px);-webkit-backdrop-filter:blur(14px);border:1px solid rgba(255,255,255,.35);border-radius:28px;padding:20px 26px;max-width:300px}
.chip b{display:block;font-size:34px;font-weight:500;line-height:1.05;color:#fff}
.chip small{font-size:14px;opacity:.9}
@media(prefers-reduced-motion:reduce){.pills span{opacity:1!important;transform:none!important;animation:none!important}}

/* čísla */
.facts{border-top:1px solid var(--rule);border-bottom:1px solid var(--rule)}
.facts .wrap{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));column-gap:var(--gap)}
.facts .f{padding:36px 0 40px}
.facts b{display:block;font-weight:400;font-size:clamp(34px,3.6vw,52px);line-height:1;letter-spacing:-.03em;color:var(--ink);margin-bottom:12px;white-space:nowrap}
.facts span{display:block;font-size:15px;line-height:1.4;color:var(--muted);max-width:16em}

/* proč darovat */
.why .head{grid-column:1/6}
.why .head .lead{margin-top:28px}
.why figure{margin-top:48px}
.why figure img{aspect-ratio:4/5;object-fit:cover;width:100%}
.why .list{grid-column:7/13;align-self:start;margin-top:8px}
.why .list li{display:grid;gap:8px;padding:28px 0;border-top:1px solid var(--rule)}
.why .list li:last-child{border-bottom:1px solid var(--rule)}
.why .list p{color:var(--muted)}
ul.plain{list-style:none;padding:0}

/* podmínky */
.can{border-top:1px solid var(--rule)}
.can .head{grid-column:1/6}
.can .head .lead{margin-top:28px}
.can .conds{grid-column:7/13;counter-reset:c}
.can .conds li{position:relative;padding:16px 0 16px 34px;border-top:1px solid var(--rule)}
.can .conds li:last-child{border-bottom:1px solid var(--rule)}
.can .conds li::before{content:"";position:absolute;left:2px;top:27px;width:14px;height:1.5px;background:var(--rose)}
.tester{grid-column:1/13;margin-top:clamp(56px,7vw,96px);background:var(--paper2);padding:clamp(28px,4vw,48px);display:grid;grid-template-columns:minmax(0,4fr) minmax(0,5fr) minmax(0,4fr);gap:clamp(24px,3vw,48px);align-items:start}
.tester h3{font-size:22px;font-weight:400;letter-spacing:-.01em;margin-bottom:10px}
.tester .intro p{color:var(--muted);font-size:15px}
.tester .fields{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
.tester label{display:grid;gap:6px;font-size:14px;font-weight:500;color:var(--ink)}
.tester input{width:100%;min-width:0;height:52px;border:1px solid #CFC3B5;border-radius:3px;background:#fff;padding:0 14px;font:400 17px Fav,Arial,sans-serif;color:var(--ink)}
.tester input:focus{border-color:var(--ink);outline:none}
.tester .note{grid-column:2/3;font-size:13px;color:var(--muted);margin-top:-8px}
.result{min-height:52px;border-left:2px solid var(--rule);padding:2px 0 2px 20px}
.result b{display:block;font-weight:500;color:var(--ink);margin-bottom:4px}
.result p{font-size:15px;color:var(--muted)}
.result .bmi{font-size:15px;color:var(--text);margin-bottom:4px}
.result .bmi strong{font-weight:500;color:var(--ink)}
.result.ok{border-left-color:#5E8A5A}
.result.no{border-left-color:var(--cta)}
.result .go{margin-top:16px;min-height:46px}

/* průběh */
.steps{border-top:1px solid var(--rule)}
.steps .head{display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:var(--gap);align-items:end;margin-bottom:56px}
.steps .head h2{grid-column:1/7}
.steps .head p{grid-column:8/13;color:var(--muted)}
.steps ol{list-style:none;padding:0;counter-reset:s}
.steps li{counter-increment:s;display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:var(--gap);padding:28px 0;border-top:1px solid var(--rule);align-items:baseline}
.steps li:last-child{border-bottom:1px solid var(--rule)}
.steps li::before{content:counter(s,decimal-leading-zero);grid-column:1/2;font-size:15px;font-weight:500;color:var(--rose);font-variant-numeric:tabular-nums}
.steps li h3{grid-column:2/6}
.steps li p{grid-column:7/13;color:var(--muted)}
.steps .calm{display:flex;flex-wrap:wrap;gap:12px 40px;margin-top:32px;font-size:15px;color:var(--text)}
.steps .calm span{display:inline-flex;align-items:center;gap:10px}
.steps .calm span::before{content:"";width:6px;height:6px;border-radius:50%;background:var(--rose)}

/* kompenzace */
.money{background:var(--dark);color:#E9DED4}
.money .label{font-size:15px;font-weight:500;color:#C9A79E;margin-bottom:12px}
.money .big{font-size:clamp(68px,13vw,184px);line-height:.92;font-weight:400;letter-spacing:-.045em;color:#fff;margin-bottom:clamp(40px,5vw,64px)}
.money .grid{row-gap:48px}
.money .txt{grid-column:1/6}
.money .txt p+p{margin-top:16px}
.money .txt p{color:#E9DED4}
.money ul{grid-column:7/13;list-style:none;padding:0}
.money li{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:var(--gap);padding:20px 0;border-top:1px solid rgba(233,222,212,.22)}
.money li:last-child{border-bottom:1px solid rgba(233,222,212,.22)}
.money li b{font-weight:500;color:#fff}
.money li span{color:#CDBFB4;font-size:15px}

/* příběh */
.story{padding:0}
.story .grid{align-items:stretch}
.story figure{grid-column:1/8;position:relative;margin-left:calc(-1 * max(var(--pad), (100vw - var(--wrap)) / 2 + var(--pad)))}
.story figure img{width:100%;height:100%;min-height:560px;object-fit:cover}
.story figure small{position:absolute;left:max(var(--pad), calc((100vw - var(--wrap)) / 2 + var(--pad)));bottom:16px;font-size:12px;color:rgba(255,255,255,.85)}
.story .txt{grid-column:9/13;padding:var(--sec) 0;align-self:center}
.story .txt h2{font-size:clamp(28px,2.8vw,38px);margin-bottom:20px}
.story .txt .intro{color:var(--muted);margin-bottom:28px}
.story blockquote{font-size:clamp(20px,1.75vw,24px);line-height:1.45;color:var(--ink);letter-spacing:-.01em;text-indent:-.42em}
.story .who{display:block;margin-top:24px;font-size:15px;color:var(--muted)}

/* koordinátorky */
.coord{border-top:1px solid var(--rule)}
.coord .head{grid-column:1/5}
.coord .head p{margin-top:24px;color:var(--muted)}
.coord .people{grid-column:6/13;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:48px var(--gap)}
.person .ph{overflow:hidden;margin-bottom:20px;background:var(--paper2)}
.person .ph img{aspect-ratio:4/5;object-fit:cover;width:100%;transition:transform .6s ease}
.person:hover .ph img{transform:scale(1.03)}
.person h3{font-size:22px;font-weight:400;letter-spacing:-.01em}
.person .role{display:block;font-size:14px;color:var(--rose);margin:4px 0 14px}
.person p{font-size:15px;color:var(--muted);margin-bottom:16px}
.person .ct{display:grid;gap:4px;font-size:15px}
.person .ct a{text-decoration:none;color:var(--ink);overflow-wrap:anywhere}
.person .ct a:hover{color:var(--cta);text-decoration:underline}

/* klinika */
.about{border-top:1px solid var(--rule)}
.about .head{grid-column:1/6}
.about .body{grid-column:7/13}
.about .body p+p{margin-top:18px}
.about .facts2{grid-column:1/13;display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:var(--gap);margin-top:64px}
.about .bld{grid-column:1/8}
.about .bld img{width:100%;aspect-ratio:4/3;object-fit:cover}
.about .bld figcaption{font-size:13px;color:var(--muted);margin-top:10px}
.about .side{grid-column:9/13;display:grid;align-content:start;gap:0}
.about .side .n{padding:20px 0;border-top:1px solid var(--rule)}
.about .side .n b{display:block;font-weight:400;font-size:40px;line-height:1;letter-spacing:-.03em;color:var(--ink);margin-bottom:8px}
.about .side .n span{font-size:15px;color:var(--muted)}
.about .side ul{list-style:none;padding:0;margin-top:8px;border-top:1px solid var(--rule)}
.about .side ul li{padding:12px 0;border-bottom:1px solid var(--rule);font-size:15px;color:var(--text)}
.docs-h{grid-column:1/13;display:grid;grid-template-columns:repeat(12,minmax(0,1fr));column-gap:var(--gap);margin-top:clamp(80px,9vw,128px);margin-bottom:40px;align-items:end}
.docs-h h3{grid-column:1/7;font-size:clamp(26px,2.4vw,34px);font-weight:400;letter-spacing:-.02em;line-height:1.1}
.docs-h p{grid-column:8/13;color:var(--muted);font-size:15px}
.docs{grid-column:1/13;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:48px var(--gap)}
.doc .ph{overflow:hidden;background:var(--paper2);margin-bottom:16px}
.doc img{width:100%;aspect-ratio:4/5;object-fit:cover;object-position:50% 25%;transition:transform .6s ease}
.doc:hover img{transform:scale(1.03)}
.doc b{display:block;font-weight:500;color:var(--ink)}
.doc span{display:block;font-size:14px;color:var(--muted);margin-top:2px}
.about .also{grid-column:1/9;margin-top:48px;font-size:15px;color:var(--muted)}

/* otázky */
.faq{border-top:1px solid var(--rule)}
.faq .head{grid-column:1/5}
.faq .head p{margin-top:24px;color:var(--muted)}
.faq .list{grid-column:6/13}
.faq details{border-top:1px solid var(--rule)}
.faq details:last-child{border-bottom:1px solid var(--rule)}
.faq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;gap:24px;padding:24px 0;font-size:19px;color:var(--ink);font-weight:400;letter-spacing:-.01em}
.faq summary::-webkit-details-marker{display:none}
.faq summary i{position:relative;flex:none;width:16px;height:16px;margin-top:6px}
.faq summary i::before,.faq summary i::after{content:"";position:absolute;left:0;top:7px;width:16px;height:1.5px;background:var(--ink);transition:transform .25s}
.faq summary i::after{transform:rotate(90deg)}
.faq details[open] summary i::after{transform:rotate(0)}
.faq summary:hover{color:var(--cta)}
.faq details p{padding:0 48px 28px 0;color:var(--muted);max-width:44em}

/* přihláška */
.join{border-top:1px solid var(--rule)}
.join .head{grid-column:1/5}
.join .head p{margin-top:24px;color:var(--muted)}
.join .head .call{margin-top:32px;padding-top:24px;border-top:1px solid var(--rule);color:var(--text)}
.join .head .call a{display:block;font-size:26px;letter-spacing:-.02em;color:var(--ink);text-decoration:none;margin-top:4px}
.join .head .call a:hover{color:var(--cta)}
#form{grid-column:6/13;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:22px var(--gap)}
#form>label{grid-column:span 3;display:grid;gap:8px;font-size:14px;font-weight:500;color:var(--ink)}
#form>label.s6{grid-column:span 6}
#form>label.s2{grid-column:span 2}
#form input[type=text],#form input[type=email],#form input[type=tel],#form input[type=number]{width:100%;min-width:0;height:52px;border:1px solid #CFC3B5;border-radius:3px;background:#fff;padding:0 14px;font:400 17px Fav,Arial,sans-serif;color:var(--ink)}
#form input::placeholder{color:#A8988C}
#form input:focus{border-color:var(--ink);outline:none}
#form input.bad{border-color:var(--cta);background:#FFF7F5}
#form p.sec{grid-column:1/-1;margin-top:18px;padding:24px 0 0;border-top:1px solid var(--rule);font-size:13px;font-weight:500;color:var(--muted)}
#form fieldset{grid-column:1/-1;border:0;padding:0;margin:0;min-width:0}
#form legend{font-size:14px;font-weight:500;color:var(--ink);padding:0;margin-bottom:10px}
#form legend span{font-weight:400!important;color:var(--muted)!important}
.opts{display:flex;flex-wrap:wrap;gap:10px 28px}
.opts label{display:inline-flex;align-items:center;gap:10px;cursor:pointer;font-size:16px;color:var(--text);min-height:32px}
.opts input{appearance:none;-webkit-appearance:none;flex:none;width:20px;height:20px;margin:0;border:1.5px solid #B5A698;background:#fff;display:grid;place-content:center;cursor:pointer}
.opts input[type=radio]{border-radius:50%}
.opts input[type=checkbox]{border-radius:3px}
.opts input::before{content:"";width:10px;height:10px;transform:scale(0);transition:transform .12s;background:var(--ink)}
.opts input[type=radio]::before{border-radius:50%}
.opts input[type=checkbox]::before{width:11px;height:11px;clip-path:polygon(14% 44%,0 65%,50% 100%,100% 16%,80% 0,43% 62%)}
.opts input:checked{border-color:var(--ink)}
.opts input:checked::before{transform:scale(1)}
.opts input:focus-visible{outline:2px solid var(--cta);outline-offset:2px}
#form .other{display:none;margin-top:12px;max-width:420px}
#form .other.on{display:block}
.hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;opacity:0}
#form .agree{grid-column:1/-1;display:flex;gap:12px;align-items:flex-start;font-size:15px;font-weight:400;color:var(--text);cursor:pointer}
#form .agree input{appearance:none;-webkit-appearance:none;flex:none;width:20px;height:20px;margin:2px 0 0;border:1.5px solid #B5A698;border-radius:3px;background:#fff;display:grid;place-content:center}
#form .agree input::before{content:"";width:11px;height:11px;transform:scale(0);background:var(--ink);clip-path:polygon(14% 44%,0 65%,50% 100%,100% 16%,80% 0,43% 62%);transition:transform .12s}
#form .agree input:checked{border-color:var(--ink)}
#form .agree input:checked::before{transform:scale(1)}
#form .agree a{color:var(--ink)}
#form .err{display:none;grid-column:1/-1;color:var(--cta);font-size:15px}
#form .done{display:none;grid-column:1/-1;border-left:2px solid #5E8A5A;padding-left:16px;color:var(--ink)}
#form button{grid-column:1/-1;justify-self:start;min-width:220px}
#form button:disabled{opacity:.6;cursor:default}

/* patička */
.foot{border-top:1px solid var(--rule)}
.foot .top{align-items:end}
.foot .top .txt{grid-column:1/7;padding:var(--sec) 0 calc(var(--sec) * .8)}
.foot .top h2{margin-bottom:20px}
.foot .top p{color:var(--muted);max-width:32em;margin-bottom:32px}
.foot .top .acts{display:flex;flex-wrap:wrap;gap:16px}
.foot .top figure{grid-column:9/13;align-self:end}
.foot .top figure img{width:100%;max-width:360px;margin-left:auto}
.foot .top figcaption{text-align:right;font-size:14px;color:var(--muted);padding:12px 0 24px}
.foot .top figcaption b{display:block;font-weight:500;color:var(--ink)}
.foot .cols{border-top:1px solid var(--rule);padding:48px 0 40px}
.foot .cols .grid{row-gap:32px}
.foot .cols .c1{grid-column:1/5}
.foot .cols .c:nth-child(2){grid-column:6/8}
.foot .cols .c:nth-child(3){grid-column:8/11}
.foot .cols .c:nth-child(4){grid-column:11/13}
.foot .cols img{height:44px;width:auto;margin-bottom:16px}
.foot .cols h3{font-size:14px;font-weight:500;color:var(--ink);margin-bottom:10px}
.foot .cols p,.foot .cols a{font-size:15px;line-height:1.75;color:var(--muted);text-decoration:none}
.foot .cols a:hover{color:var(--cta)}
.foot .cols .grid>div{min-width:0}
.foot .cols a{overflow-wrap:anywhere}
.foot .bar{border-top:1px solid var(--rule)}
.foot .bar .wrap{display:flex;justify-content:space-between;gap:16px;padding-top:20px;padding-bottom:24px;font-size:13px;color:var(--muted)}
.foot .bar a{color:var(--muted)}

/* dialog GDPR */
.gd{border:0;padding:0;max-width:760px;width:calc(100% - 32px);background:var(--paper);color:var(--text);border-radius:4px}
.gd::backdrop{background:rgba(43,31,25,.55)}
.gd .in{padding:40px 44px;overflow:auto;max-height:86vh}
.gd h2{font-size:32px;margin-bottom:8px}
.gd h3{font-size:17px;margin:24px 0 6px}
.gd p,.gd li{font-size:15px;color:var(--text)}
.gd ul{padding-left:20px;margin:0 0 8px}
.gd .x{position:sticky;top:0;float:right;width:44px;height:44px;border-radius:50%;border:1px solid var(--rule);background:var(--paper);cursor:pointer;font-size:22px;color:var(--ink);line-height:1}

/* ===== tablet ===== */
@media(max-width:1080px){
  .nav ul{gap:20px}.nav ul a{font-size:14px}
  .tester{grid-template-columns:1fr 1fr}.tester .intro{grid-column:1/-1}.tester .note{grid-column:1/-1;margin-top:0}
  .story .txt{grid-column:8/13}
}
/* ===== mobil ===== */
@media(max-width:900px){
  body{font-size:16px}
  html{scroll-padding-top:68px}
  .nav .wrap{height:68px}
  .nav .logo img{height:38px}
  .burger{display:block;margin-left:auto;position:relative;z-index:3}
  .nav>.wrap>.btn{display:none}
  .nav ul{display:flex;flex-direction:column;gap:0;position:fixed;top:68px;right:0;bottom:0;width:min(86vw,400px);margin:0;padding:8px 28px 32px;background:#fff;overflow-y:auto;transform:translateX(100%);visibility:hidden;transition:transform .35s cubic-bezier(.2,.7,.2,1),visibility 0s .35s;z-index:2;box-shadow:-12px 0 40px rgba(40,25,20,.14)}
  .nav ul li{border-bottom:1px solid var(--rule)}
  .nav ul a{display:block;padding:17px 0;font-size:18px;color:var(--ink)}
  .nav ul li.mcta{display:block;border:0;padding-top:28px}
  .nav ul li.mcta .btn{display:flex;width:100%;color:#fff;padding:0}
  .nav ul li.mcta p{margin-top:16px;font-size:15px;color:var(--muted)}
  .nav ul li.mcta p a{display:inline;padding:0;font-size:15px;text-decoration:underline}
  .scrim{display:block;position:fixed;inset:68px 0 0;background:rgba(43,31,25,.45);opacity:0;visibility:hidden;transition:opacity .35s,visibility 0s .35s;z-index:1}
  .nav.open ul{transform:none;visibility:visible;transition:transform .35s cubic-bezier(.2,.7,.2,1)}
  .nav.open .scrim{opacity:1;visibility:visible;transition:opacity .35s}
  .nav.open .burger span:first-child{transform:translateY(4.5px) rotate(45deg)}
  .nav.open .burger span:last-child{transform:translateY(-4.5px) rotate(-45deg)}
  body.menu-open{overflow:hidden}

  .grid{display:block}
  .hero{display:block;min-height:0}
  .hero img.bg{height:min(112vw,480px);bottom:auto;object-position:60% 0%}
  .hero::before{background:linear-gradient(180deg,rgba(52,34,27,.15) 0,rgba(52,34,27,0) 30%,rgba(52,34,27,0) calc(min(112vw,480px)*.5),rgba(58,42,35,.85) calc(min(112vw,480px)*.82),#3a2a23 min(112vw,480px))}
  .hero .wrap{padding-top:calc(min(112vw,480px)*.6);padding-bottom:56px}
  .pills span:nth-child(2){margin-left:.6em}
  .pills span:nth-child(3){margin-left:.2em}
  .chip{position:static;margin-top:28px;max-width:none;display:inline-block}
  .facts .f{padding:24px 0 28px}
  .facts b{font-size:clamp(26px,8vw,34px);white-space:normal}
  .why .list,.can .conds{margin-top:40px}
  .why figure{margin-top:36px}
  .tester{display:block;margin-top:56px;padding:28px 20px}
  .tester .fields{margin:24px 0}
  .tester .note{margin-top:16px}
  .steps .head{display:block;margin-bottom:36px}.steps .head p{margin-top:20px}
  .steps li{grid-template-columns:44px 1fr;row-gap:6px;padding:22px 0}
  .steps li::before{grid-column:1;grid-row:1/3}
  .steps li h3,.steps li p{grid-column:2}
  .money .txt,.money ul{margin-top:0}.money ul{margin-top:40px}
  .money li{grid-template-columns:1fr;gap:4px}
  .story{display:flex;flex-direction:column}
  .story figure{margin:0 calc(-1 * var(--pad))}
  .story figure img{min-height:0;aspect-ratio:4/3;height:auto}
  .story figure small{left:var(--pad)}
  .story .txt{padding:48px 0 var(--sec)}
  .coord .people{grid-template-columns:1fr;gap:36px;margin-top:40px}
  .person{display:grid;grid-template-columns:minmax(0,38%) minmax(0,1fr);column-gap:18px;align-items:start}
  .person .ph{grid-row:1/6;margin:0}
  .person p{font-size:14px}
  .person h3{font-size:19px}
  .about .body{margin-top:28px}
  .about .facts2{display:block;margin-top:48px}
  .about .side{margin-top:32px}
  .docs-h{display:block;margin-top:72px;margin-bottom:28px}.docs-h p{margin-top:14px}
  .docs{grid-template-columns:1fr 1fr;gap:32px 16px}
  .faq .list{margin-top:36px}
  .faq summary{font-size:17px;padding:20px 0}
  .faq details p{padding-right:0}
  #form{margin-top:40px;grid-template-columns:repeat(2,minmax(0,1fr));gap:20px 12px}
  #form>label,#form>label.s6{grid-column:1/-1}
  #form>label.s2{grid-column:span 1}
  #form>label.s2:nth-of-type(4){grid-column:1/-1}
  #form button{width:100%}
  .foot .top{display:flex;flex-direction:column}
  .foot .top .txt{padding:var(--sec) 0 32px}
  .foot .top .acts{flex-direction:column}.foot .top .acts .btn{width:100%}
  .foot .top figure{align-self:stretch;display:flex;align-items:flex-end;gap:16px}
  .foot .top figure img{width:46%;max-width:220px;margin:0}
  .foot .top figcaption{text-align:left;padding-bottom:20px}
  .foot .cols .grid{display:grid;grid-template-columns:1fr 1fr;gap:28px 16px}
  .foot .cols .c1{grid-column:1/-1}
  .foot .cols .c:nth-child(n){grid-column:auto}
  .foot .bar .wrap{flex-direction:column}
}
@media(max-width:420px){
  .docs{grid-template-columns:1fr 1fr}
  .tester .fields{grid-template-columns:1fr 1fr 1fr;gap:8px}
}
/* pojistka pro texty z administrace */
.pills span,.btn,.person h3,.person .ct a,.doc b,.facts span,.why h3,.steps h3{overflow-wrap:anywhere}
.money .big,.facts b,.about .side .n b{overflow-wrap:anywhere}
html,body{overflow-x:hidden}
@supports (overflow:clip){html,body{overflow-x:clip}}
html:has(body.menu-open){overflow:hidden}
@media(prefers-reduced-motion:reduce){*,*::before,*::after{transition:none!important;scroll-behavior:auto!important}}
</style>

<header class="nav" id="nav">
  <div class="wrap">
    <a href="#top" class="logo" aria-label="IVF Zlín – úvod"><img src="assets/img/logo-rose.webp" alt="IVF Zlín" width="160" height="58"></a>
    <ul id="menu">
      <li><a href="#proc">Proč darovat</a></li>
      <li><a href="#podminky">Podmínky</a></li>
      <li><a href="#prubeh">Průběh</a></li>
      <li><a href="#kompenzace">Kompenzace</a></li>
      <li><a href="#tym">Klinika a lékaři</a></li>
      <li><a href="#otazky">Otázky</a></li>
      <li class="mcta"><a href="#prihlaska" class="btn cta"><?= t($c['hero']['cta1']) ?></a><p>Raději zavoláte? <a href="<?= e(tel_href($c['contact']['phone'])) ?>"><?= t($c['contact']['phone']) ?></a></p></li>
    </ul>
    <a href="#prihlaska" class="btn cta">Přihláška</a>
    <button class="burger" id="burger" aria-label="Otevřít menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
    <div class="scrim" id="scrim"></div>
  </div>
</header>

<main>
<section class="hero" id="top">
  <img class="bg" src="assets/img/hero2-1200.webp" srcset="assets/img/hero2-m.webp 900w, assets/img/hero2-1200.webp 1200w, assets/img/hero2-2000.webp 2000w" sizes="100vw" width="1200" height="800" fetchpriority="high" alt="Žena v hořčicovém svetru se v podzimním parku tiskne ke stromu">
  <div class="wrap">
    <h1 class="pills" aria-label="<?= e(trim($c['hero']['pill1'] . ' ' . $c['hero']['pill2'] . ' ' . $c['hero']['pill3'])) ?>"><?php foreach (['pill1', 'pill2', 'pill3'] as $k) if (trim($c['hero'][$k]) !== '') echo '<span>' . t($c['hero'][$k]) . '</span> '; ?></h1>
    <p class="lead"><?= t($c['hero']['lead']) ?></p>
    <div class="acts">
      <a href="#prihlaska" class="btn cta"><?= t($c['hero']['cta1']) ?></a>
      <a href="#podminky" class="btn line"><?= t($c['hero']['cta2']) ?></a>
    </div>
    <div class="chip"><b><?= t($c['hero']['chip_big']) ?></b><small><?= t($c['hero']['chip_small']) ?></small></div>
  </div>
</section>

<section class="facts" aria-label="Klinika v číslech">
  <div class="wrap">
<?php foreach ($c['facts'] as $f): ?>
    <div class="f"><b data-to="<?= (int)$f['num'] ?>" data-suf="<?= e($f['suf']) ?>"><?= fmt_num((int)$f['num']) . e($f['suf']) ?></b><span><?= t($f['label']) ?></span></div>
<?php endforeach ?>
  </div>
</section>

<section class="why sec" id="proc">
  <div class="wrap grid">
    <div class="head">
      <h2><?= t($c['why']['title']) ?></h2>
      <p class="lead"><?= t($c['why']['intro']) ?></p>
      <figure><img loading="lazy" decoding="async" src="assets/img/feet.webp" width="1000" height="775" alt="Dlaně rodičů tvoří srdce kolem nožiček miminka"></figure>
    </div>
    <ul class="list plain">
<?php foreach ($c['why']['items'] as $it): ?>
      <li><h3><?= t($it['title']) ?></h3><p><?= t($it['text']) ?></p></li>
<?php endforeach ?>
    </ul>
  </div>
</section>

<section class="can sec" id="podminky">
  <div class="wrap grid">
    <div class="head">
      <h2><?= t($c['can']['title']) ?></h2>
      <p class="lead"><?= t($c['can']['intro']) ?></p>
    </div>
    <ul class="conds plain">
<?php foreach ($c['can']['items'] as $it): ?>
      <li><?= t($it) ?></li>
<?php endforeach ?>
    </ul>
    <div class="tester">
      <div class="intro"><h3><?= t($c['can']['tester_title']) ?></h3><p><?= t($c['can']['tester_text']) ?></p></div>
      <div class="fields">
        <label>Věk<input id="age" type="number" inputmode="numeric" min="15" max="60" placeholder="25"></label>
        <label>Výška (cm)<input id="h" type="number" inputmode="numeric" min="130" max="210" placeholder="168"></label>
        <label>Váha (kg)<input id="w" type="number" inputmode="numeric" min="35" max="200" placeholder="60"></label>
      </div>
      <div class="result" id="res" aria-live="polite"><b>Vyplňte údaje</b><p>Výsledek se ukáže hned po zadání.</p></div>
      <p class="note"><?= t($c['can']['note']) ?></p>
    </div>
  </div>
</section>

<section class="steps sec" id="prubeh">
  <div class="wrap">
    <div class="head"><h2><?= t($c['steps']['title']) ?></h2><p><?= t($c['steps']['intro']) ?></p></div>
    <ol>
<?php foreach ($c['steps']['items'] as $it): ?>
      <li><h3><?= t($it['title']) ?></h3><p><?= t($it['text']) ?></p></li>
<?php endforeach ?>
    </ol>
<?php if ($c['steps']['calm']): ?>
    <p class="calm"><?php foreach ($c['steps']['calm'] as $s): ?><span><?= t($s) ?></span><?php endforeach ?></p>
<?php endif ?>
  </div>
</section>

<section class="money sec" id="kompenzace">
  <div class="wrap">
    <p class="label"><?= t($c['money']['label']) ?></p>
    <p class="big"><?= t($c['money']['big']) ?></p>
    <div class="grid">
      <div class="txt">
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
  </div>
</section>

<section class="story">
  <div class="wrap grid">
    <figure><img loading="lazy" decoding="async" src="assets/img/couple.webp" width="1200" height="800" alt="Těhotná žena v objetí partnera na letní louce"><small>Ilustrační foto</small></figure>
    <div class="txt">
      <h2><?= t($c['story']['title']) ?></h2>
      <p class="intro"><?= t($c['story']['lead']) ?></p>
      <blockquote>„<?= t(trim($c['story']['quote'], " „“\"")) ?>“</blockquote>
      <span class="who"><?= t($c['story']['who']) ?></span>
    </div>
  </div>
</section>

<section class="coord sec" id="kontakt">
  <div class="wrap grid">
    <div class="head"><h2><?= t($c['coord']['title']) ?></h2><p><?= t($c['coord']['intro']) ?></p></div>
    <div class="people">
<?php foreach ($c['coord']['people'] as $p): ?>
      <article class="person"><div class="ph"><img loading="lazy" decoding="async" src="<?= e($p['photo'] ?: 'assets/img/p-placeholder.webp') ?>" width="560" height="747" alt="<?= e($p['name']) ?>"></div><h3><?= t($p['name']) ?></h3><span class="role"><?= t($p['role']) ?></span><p><?= t($p['text']) ?></p><span class="ct"><?php if ($p['phone']): ?><a href="<?= e(tel_href($p['phone'])) ?>"><?= t($p['phone']) ?></a><?php endif ?><?php if ($p['email']): ?><a href="mailto:<?= e($p['email']) ?>"><?= e($p['email']) ?></a><?php endif ?></span></article>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="about sec" id="tym">
  <div class="wrap grid">
    <div class="head"><h2><?= t($c['about']['title']) ?></h2></div>
    <div class="body">
<?php foreach ($c['about']['paras'] as $i => $p): ?>
      <p<?= $i === 0 ? ' class="lead"' : '' ?>><?= t($p) ?></p>
<?php endforeach ?>
    </div>
    <div class="facts2">
      <figure class="bld"><img loading="lazy" decoding="async" src="assets/img/building.webp" width="900" height="675" alt="Budova kliniky IVF Zlín, U Lomu 638"><figcaption><?= t($c['about']['caption']) ?></figcaption></figure>
      <div class="side">
<?php foreach ($c['about']['nums'] as $n): ?>
        <div class="n"><b><?= t($n['num']) ?></b><span><?= t($n['label']) ?></span></div>
<?php endforeach ?>
<?php if ($c['about']['badges']): ?>
        <ul><?php foreach ($c['about']['badges'] as $b): ?><li><?= t($b) ?></li><?php endforeach ?></ul>
<?php endif ?>
      </div>
    </div>
    <div class="docs-h"><h3><?= t($c['about']['docs_title']) ?></h3><p><?= t($c['about']['docs_intro']) ?></p></div>
    <div class="docs">
<?php foreach ($c['about']['doctors'] as $d): ?>
      <div class="doc"><div class="ph"><img loading="lazy" decoding="async" src="<?= e($d['photo'] ?: 'assets/img/p-placeholder.webp') ?>" width="560" height="747" alt="<?= e($d['name']) ?>"></div><b><?= t($d['name']) ?></b><span><?= t($d['role']) ?></span></div>
<?php endforeach ?>
    </div>
<?php if ($c['about']['also'] !== ''): ?>
    <p class="also"><?= t($c['about']['also']) ?></p>
<?php endif ?>
  </div>
</section>

<section class="faq sec" id="otazky">
  <div class="wrap grid">
    <div class="head"><h2><?= t($c['faq']['title']) ?></h2><p><?= t($c['faq']['intro']) ?></p></div>
    <div class="list" id="faqlist">
<?php foreach ($c['faq']['items'] as $i => $q): ?>
      <details<?= $i ? '' : ' open' ?>><summary><?= t($q['q']) ?><i aria-hidden="true"></i></summary><p><?= t($q['a']) ?></p></details>
<?php endforeach ?>
    </div>
  </div>
</section>

<section class="join sec" id="prihlaska">
  <div class="wrap grid">
    <div class="head">
      <h2><?= t($c['join']['title']) ?></h2>
      <p><?= t($c['join']['text']) ?></p>
      <p class="call">Raději zavoláte?<a href="<?= e(tel_href($c['contact']['phone'])) ?>"><?= t($c['contact']['phone']) ?></a></p>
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
</main>

<footer class="foot">
  <div class="wrap grid top">
    <div class="txt">
      <h2><?= t($c['footer']['title']) ?></h2>
      <p><?= t($c['footer']['text']) ?></p>
      <div class="acts"><a href="#prihlaska" class="btn cta"><?= t($c['hero']['cta1']) ?></a><a href="#kontakt" class="btn line">Kontakt na koordinátorky</a></div>
    </div>
    <figure><img loading="lazy" decoding="async" src="assets/img/rumpik-cut.webp" width="720" height="985" alt="<?= e($c['footer']['doc_name']) ?>"><figcaption><b><?= t($c['footer']['doc_name']) ?></b><?= t($c['footer']['doc_role'], true) ?></figcaption></figure>
  </div>
  <div class="cols"><div class="wrap grid">
    <div class="c1"><img loading="lazy" decoding="async" src="assets/img/logo-rose.webp" alt="IVF Zlín" width="160" height="58"><p><?= t($c['footer']['tagline'], true) ?></p></div>
    <div class="c"><h3>Adresa</h3><p><?= t($c['contact']['address'], true) ?></p></div>
    <div class="c"><h3>Kontakt</h3><p><?php
      $links = [];
      foreach ($c['coord']['people'] as $p) if ($p['phone']) $links[] = '<a href="' . e(tel_href($p['phone'])) . '">' . t($p['phone']) . '</a>';
      foreach ($c['coord']['people'] as $p) if ($p['email']) $links[] = '<a href="mailto:' . e($p['email']) . '">' . e($p['email']) . '</a>';
      echo implode('<br>', $links); ?></p></div>
    <div class="c"><h3>Odkazy</h3><p><a href="#podminky">Podmínky</a><br><a href="#prubeh">Průběh darování</a><br><a href="#otazky">Časté otázky</a><br><a href="ochrana-osobnich-udaju">Ochrana osobních údajů</a><br><a href="https://www.ivfzlin.cz">ivfzlin.cz</a></p></div>
  </div></div>
  <div class="bar"><div class="wrap"><span>© <?= date('Y') ?> IVF Zlín</span><a href="#gdpr" data-gdpr>Zpracování osobních údajů</a></div></div>
</footer>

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
  if(!a&&!h&&!w){res.className='result';res.innerHTML='<b>Vyplňte údaje</b><p>Výsledek se ukáže hned po zadání.</p>';return}
  const bmi=h&&w?w/((h/100)**2):0, issues=[];
  if(a&&(a<CFG.amin||a>CFG.amax))issues.push(a<CFG.amin?`Dárkyní se můžete stát od ${CFG.amin} let.`:`Horní věková hranice pro dárkyně je ${CFG.amax} let.`);
  if(bmi&&bmi>CFG.bmi)issues.push(`BMI nad ${CFG.bmi} je mimo podmínky programu.`);
  const b=bmi?`<div class="bmi">Vaše BMI <strong>${bmi.toFixed(1).replace('.',',')}</strong></div>`:'';
  if(issues.length){res.className='result no';res.innerHTML=`<b>Tentokrát to bohužel nevychází</b>${b}<p>${issues.join(' ')}</p>`}
  else if(a&&bmi){res.className='result ok';res.innerHTML=`<b>Základní podmínky splňujete</b>${b}<p>Dalším krokem je přihláška – koordinátorka se vám pak ozve.</p><a href="#prihlaska" class="btn cta go">Vyplnit přihlášku</a>`}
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
