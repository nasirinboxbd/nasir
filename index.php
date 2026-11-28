<?php
require_once __DIR__ . '/includes/bootstrap.php';
$liveSite = load_site_config();
record_visitor();
$baseUrl = rtrim(site_base_url(), '/') . '/';
$escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$publicAsset = static function (string $value) use ($baseUrl): string {
    return preg_match('#^https?://#i', $value) ? $value : $baseUrl . ltrim($value, '/');
};
$pageTitle = (string)($liveSite['meta']['title'] ?? 'Marriage Biodata');
$pageDescription = (string)($liveSite['meta']['description'] ?? 'Marriage biodata.');
$pageUrl = (string)($liveSite['meta']['url'] ?? '') ?: 'https://biodata.nasirium.com/';
$pageImage = $publicAsset((string)($liveSite['meta']['image'] ?? 'assets/preview.png'));
$faviconUrl = $publicAsset((string)($liveSite['brand']['favicon'] ?? 'assets/favicon.png'));
$contactSettings = $liveSite['contact'] ?? [];
$phoneValue = (string)($liveSite['content']['contact.phone'] ?? '01709606135');
$facebookUrl = (string)($contactSettings['facebook_url'] ?? '');
$facebookParts = parse_url($facebookUrl);
$facebookHost = strtolower((string)(is_array($facebookParts) ? ($facebookParts['host'] ?? '') : ''));
if (!filter_var($facebookUrl, FILTER_VALIDATE_URL) || !is_array($facebookParts) || ($facebookParts['scheme'] ?? '') !== 'https' || !($facebookHost === 'facebook.com' || $facebookHost === 'fb.com' || str_ends_with($facebookHost, '.facebook.com') || str_ends_with($facebookHost, '.fb.com'))) $facebookUrl = '';
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $escape($pageTitle) ?></title>
<link rel="canonical" href="<?= $escape($pageUrl) ?>">
<meta property="og:title" content="<?= $escape($pageTitle) ?>">
<meta name="description" content="<?= $escape($pageDescription) ?>">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="theme-color" content="#100b20">
<meta property="og:site_name" content="Nasirium">
<meta property="og:locale" content="en_BD">
<meta property="og:description" content="<?= $escape($pageDescription) ?>">
<meta property="og:image" content="<?= $escape($pageImage) ?>">
<meta property="og:image:alt" content="<?= $escape($pageTitle) ?>">
<meta property="og:url" content="<?= $escape($pageUrl) ?>">
<meta property="og:type" content="website">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $escape($pageTitle) ?>">
<meta name="twitter:description" content="<?= $escape($pageDescription) ?>">
<meta name="twitter:image" content="<?= $escape($pageImage) ?>">
<meta name="twitter:image:alt" content="<?= $escape($pageTitle) ?>">
<link id="site-favicon" rel="icon" href="<?= $escape($faviconUrl) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+Da+2:wght@400;500;600;700&family=Cinzel:wght@400;600;700&family=Great+Vibes&family=Hind+Siliguri:wght@300;400;500;600;700&family=Noto+Sans+Bengali:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,700;0,900;1,400;1,700&family=Raleway:wght@300;400;500;600&family=Scheherazade+New:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.msar.me/fonts/kalpurush/font.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
*[hidden]{display:none!important}
html{scroll-behavior:smooth}
:root{
  --font-en:'Raleway';--font-bn:'SolaimanLipi';
  --rose:#e8547a;--gold:#f0b840;--teal:#38d9c0;
  --lavender:#b07fff;--coral:#ff7e5f;--mint:#56e3a0;--sky:#4fc3f7;
  --bg:#0a0612;--bg2:#0f0a1e;
  --glass:rgba(255,255,255,0.05);--glass2:rgba(255,255,255,0.09);
  --border:rgba(255,255,255,0.12);--text:#f0ead8;--soft:rgba(240,234,216,0.6);
}

/* ══ CURSOR ══ */
html{cursor:none}
#cursor-wrap{
  position:fixed;pointer-events:none;z-index:10000;
  transform:translate(-50%,-60%);
  line-height:1;
}
#cursor-heart{
  font-size:16px;display:block;
  animation:hb 0.9s ease-in-out infinite;
  filter:drop-shadow(0 0 5px rgba(232,84,122,0.95));
}
@keyframes hb{
  0%{transform:scale(1)}14%{transform:scale(1.4)}28%{transform:scale(1)}
  42%{transform:scale(1.2)}56%{transform:scale(1)}100%{transform:scale(1)}
}
#cursor-ring{
  position:fixed;width:38px;height:38px;border-radius:50%;
  border:1.5px solid rgba(240,184,64,0.45);
  pointer-events:none;z-index:9999;
  transform:translate(-50%,-50%);
  transition:width .25s,height .25s,border-color .25s;
}

/* ══ BG CANVAS ══ */
#bg-canvas{position:fixed;top:0;left:0;width:100%;height:100%;z-index:0;pointer-events:none}

body{background:var(--bg);font-family:'Raleway',sans-serif;color:var(--text);min-height:100vh;overflow-x:hidden}
body{-webkit-touch-callout:none;-webkit-user-select:none;user-select:none}
.admin-shortcut{position:fixed;right:max(18px,env(safe-area-inset-right));bottom:max(18px,env(safe-area-inset-bottom));z-index:10010;display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:48px;padding:0 17px;border:1px solid rgba(255,255,255,.28);border-radius:999px;background:linear-gradient(135deg,#8458db,#5d45bc);color:#fff;text-decoration:none;font:700 .8rem 'Raleway',sans-serif;letter-spacing:.03em;box-shadow:0 10px 26px rgba(25,12,53,.42),inset 0 1px rgba(255,255,255,.25);backdrop-filter:blur(14px);transition:transform .2s,box-shadow .2s,filter .2s}.admin-shortcut span:first-child{font-size:1rem}.admin-shortcut:hover,.admin-shortcut:focus-visible{transform:translateY(-3px);filter:brightness(1.08);box-shadow:0 15px 32px rgba(25,12,53,.52),0 0 22px rgba(192,132,252,.32);outline:2px solid rgba(255,255,255,.7);outline-offset:3px}



/* ══ PAGE ══ */
.page{position:relative;z-index:1;max-width:900px;margin:0 auto;padding:48px 16px 90px}

/* ══ GRADIENT TEXT ══ */
@keyframes gradShift{0%{background-position:0% 50%}50%{background-position:100% 50%}100%{background-position:0% 50%}}
.grad-text{background:linear-gradient(270deg,#f0b840,#e8547a,#b07fff,#38d9c0,#56e3a0,#f0b840);background-size:400% 400%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:gradShift 6s ease infinite}
.grad-text-2{background:linear-gradient(270deg,#38d9c0,#4fc3f7,#b07fff,#e8547a,#38d9c0);background-size:400% 400%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:gradShift 8s ease infinite reverse}
.grad-text-gold{background:linear-gradient(270deg,#ffe082,#f0b840,#ffca28,#ffd54f,#f0b840);background-size:300% 300%;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:gradShift 5s ease infinite}
@keyframes shimmer{0%{background-position:-200% center}100%{background-position:200% center}}
.shimmer{background:linear-gradient(90deg,var(--text) 30%,var(--gold) 50%,var(--text) 70%);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;animation:shimmer 3s linear infinite}

/* ══ HEADER ══ */
.header{text-align:center;padding:16px 0 50px;animation:fadeUp 1s ease both}
.bismillah{font-family:'Scheherazade New',serif;font-size:clamp(1.8rem,5vw,2.6rem);color:var(--gold);margin-bottom:18px;animation:glowPulse 3s ease-in-out infinite}
@keyframes glowPulse{0%,100%{filter:drop-shadow(0 0 10px rgba(240,184,64,0.4))}50%{filter:drop-shadow(0 0 26px rgba(240,184,64,0.9))}}
.header-label{font-family:'Cinzel',serif;font-size:clamp(0.58rem,1.5vw,0.7rem);letter-spacing:0.4em;text-transform:uppercase;color:rgba(240,184,64,0.8);margin-bottom:16px}

/* ══ AVATAR SOLAR SYSTEM ══ */
.avatar-system{
  width:220px;height:220px;
  margin:0 auto 28px;
  position:relative;
  display:flex;align-items:center;justify-content:center;
}

/* Photo — static, NO rotation, heartbeat scale only */
.avatar-photo{
  width:130px;height:130px;border-radius:50%;
  position:relative;z-index:5;
  /* animation:heartbeatAvatar 1.1s ease-in-out infinite; */
  flex-shrink:0;
}
@keyframes heartbeatAvatar{
  0%  {transform:scale(1);    filter:drop-shadow(0 0 0px rgba(232,84,122,0))}
  14% {transform:scale(1.10); filter:drop-shadow(0 0 22px rgba(232,84,122,0.6))}
  28% {transform:scale(1);    filter:drop-shadow(0 0 0px rgba(232,84,122,0))}
  42% {transform:scale(1.06); filter:drop-shadow(0 0 14px rgba(240,184,64,0.5))}
  56% {transform:scale(1);    filter:drop-shadow(0 0 0px rgba(240,184,64,0))}
}
.avatar-photo img{
  width:100%;height:100%;border-radius:50%;
  object-fit:cover;object-position:center top;
  border:3.5px solid transparent;
  background:linear-gradient(var(--bg2),var(--bg2)) padding-box,
             linear-gradient(135deg,#f0b840,#e8547a,#b07fff,#38d9c0) border-box;
}

/* Orbital shells — these rotate */
.orbit-shell{
  position:absolute;border-radius:50%;
  border:1px dashed;
  top:50%;left:50%;
  transform:translate(-50%,-50%);
  pointer-events:none;
}
/* Shell 1 — gold dashed — rotates CW */
.shell1{
  width:166px;height:166px;
  border-color:rgba(240,184,64,0.35);
  animation:orbitCW 7s linear infinite;
}
/* Shell 2 — lavender — rotates CCW */
.shell2{
  width:196px;height:196px;
  border-color:rgba(176,127,255,0.22);
  animation:orbitCCW 11s linear infinite;
}
/* Shell 3 — teal — rotates CW slower */
.shell3{
  width:220px;height:220px;
  border-color:rgba(56,217,192,0.15);
  animation:orbitCW 16s linear infinite;
}
@keyframes orbitCW  {from{transform:translate(-50%,-50%) rotate(0deg)}  to{transform:translate(-50%,-50%) rotate(360deg)}}
@keyframes orbitCCW {from{transform:translate(-50%,-50%) rotate(0deg)}  to{transform:translate(-50%,-50%) rotate(-360deg)}}

/* Planets on shell1 */
.planet{
  position:absolute;border-radius:50%;
  top:50%;left:50%;
}
/* planet positions using rotateZ around shell center */
.p1{width:12px;height:12px;background:radial-gradient(circle at 35% 35%,#ffe082,#f0b840);box-shadow:0 0 10px #f0b840;margin:-6px 0 0 -6px;transform-origin:0 0;transform:rotate(0deg) translateX(83px)}
.p2{width:9px; height:9px; background:radial-gradient(circle at 35% 35%,#ff9cce,#e8547a);box-shadow:0 0 8px #e8547a;margin:-4.5px 0 0 -4.5px;transform-origin:0 0;transform:rotate(180deg) translateX(83px)}

/* Satellites on shell2 */
.sat{
  position:absolute;border-radius:50%;
  top:50%;left:50%;
}
.s1{width:7px;height:7px;background:radial-gradient(circle at 35% 35%,#c9a6ff,#b07fff);box-shadow:0 0 8px #b07fff;margin:-3.5px 0 0 -3.5px;transform-origin:0 0;transform:rotate(60deg) translateX(98px)}
.s2{width:7px;height:7px;background:radial-gradient(circle at 35% 35%,#80ffe8,#38d9c0);box-shadow:0 0 8px #38d9c0;margin:-3.5px 0 0 -3.5px;transform-origin:0 0;transform:rotate(240deg) translateX(98px)}

/* Star on shell3 */
.st1{
  position:absolute;top:50%;left:50%;
  width:6px;height:6px;border-radius:50%;
  background:#fff;box-shadow:0 0 8px #fff;
  margin:-3px 0 0 -3px;
  transform-origin:0 0;
  transform:rotate(120deg) translateX(110px);
}

/* ══ HEADER TEXT ══ */
.header h1{font-family:'Great Vibes',cursive;font-size:clamp(2.8rem,7vw,5.5rem);line-height:1.1;margin-bottom:8px;filter:drop-shadow(0 0 18px rgba(240,184,64,0.3))}
.header-title-plain{font-family:'Playfair Display',serif;font-size:clamp(1.1rem,3vw,2rem);font-weight:400;letter-spacing:0.07em;color:rgba(240,234,216,0.9);margin-bottom:10px}
.header-sub{font-size:clamp(0.72rem,2vw,0.82rem);letter-spacing:0.1em;color:var(--soft);margin-bottom:22px;font-weight:300}
.badge-row{display:flex;flex-wrap:wrap;justify-content:center;gap:7px;margin-bottom:12px}
.badge{display:inline-flex;align-items:center;gap:5px;border-radius:100px;padding:5px 13px;font-size:clamp(0.65rem,1.8vw,0.75rem);font-weight:500;border:1px solid var(--border);backdrop-filter:blur(10px);background:var(--glass);color:var(--text);transition:transform .2s,box-shadow .2s}
.badge:hover{transform:translateY(-3px);box-shadow:0 4px 18px rgba(240,184,64,0.2)}
.divider{display:flex;align-items:center;gap:12px;margin:10px 0 0;justify-content:center}
.divider-line{height:1px;width:60px;background:linear-gradient(90deg,transparent,var(--gold),transparent)}
.divider-gem{font-size:0.8rem;color:var(--gold);filter:drop-shadow(0 0 5px var(--gold))}

/* ══ SECTIONS ══ */
.section{
  background:var(--glass);border:1px solid var(--border);border-radius:20px;
  padding:clamp(20px,4vw,36px) clamp(16px,4vw,36px);
  margin-bottom:22px;position:relative;overflow:hidden;
  backdrop-filter:blur(16px);
  transition:box-shadow .3s,transform .3s,border-color .4s;
  opacity:0;transform:translateY(32px);
}
.section.visible{opacity:1;transform:translateY(0);transition:opacity .7s ease,transform .7s ease,box-shadow .3s,border-color .4s}
.section:hover{box-shadow:0 8px 50px rgba(240,184,64,0.11);transform:translateY(-3px)}
.section:hover .spc{opacity:.65}
.section::before{content:'';position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:radial-gradient(circle,var(--ac,rgba(240,184,64,0.12)),transparent 70%);pointer-events:none}
.section[data-accent="rose"]::before{--ac:rgba(232,84,122,0.15)}
.section[data-accent="teal"]::before{--ac:rgba(56,217,192,0.13)}
.section[data-accent="lavender"]::before{--ac:rgba(176,127,255,0.15)}
.section[data-accent="mint"]::before{--ac:rgba(86,227,160,0.13)}
.section[data-accent="sky"]::before{--ac:rgba(79,195,247,0.15)}
.spc{position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;border-radius:20px;opacity:.45;transition:opacity .5s}
.sc{position:relative;z-index:1}
.sec-head{display:flex;align-items:center;gap:12px;margin-bottom:26px;flex-wrap:wrap}
.sec-icon{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.15rem;flex-shrink:0}
.sec-icon.gold{background:linear-gradient(135deg,#f0b840,#ff9800)}
.sec-icon.rose{background:linear-gradient(135deg,#e8547a,#ff7043)}
.sec-icon.teal{background:linear-gradient(135deg,#38d9c0,#26c6da)}
.sec-icon.lavender{background:linear-gradient(135deg,#b07fff,#7c4dff)}
.sec-icon.mint{background:linear-gradient(135deg,#56e3a0,#26a69a)}
.sec-icon.sky{background:linear-gradient(135deg,#4fc3f7,#0288d1)}
.sec-title{font-family:'Playfair Display',serif;font-size:clamp(1.15rem,3vw,1.5rem);font-weight:700}
.sec-title::after{content:' ✦';font-size:.7em;opacity:.6;animation:sparkle 2.5s ease-in-out infinite}
@keyframes sparkle{0%,100%{opacity:.3;transform:scale(1)}50%{opacity:1;transform:scale(1.3)}}

/* ══ DETAILS GRID ══ */
.details-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(clamp(140px,30vw,195px),1fr));gap:12px}
.det{background:var(--glass2);border:1px solid var(--border);border-radius:14px;padding:14px 16px;transition:transform .2s,border-color .2s,box-shadow .2s;cursor:default}
.det:hover{transform:translateY(-3px) scale(1.02);border-color:rgba(240,184,64,.35);box-shadow:0 6px 22px rgba(240,184,64,.12)}
.det-label{font-size:clamp(0.56rem,1.4vw,0.65rem);letter-spacing:.2em;text-transform:uppercase;color:rgba(240,184,64,.7);font-weight:600;margin-bottom:4px}
.det-val{font-size:clamp(0.82rem,2vw,0.92rem);font-weight:500}

/* ══ OCCUPATION ══ */
.occ-card{background:linear-gradient(135deg,rgba(240,184,64,.08),rgba(232,84,122,.06));border:1px solid rgba(240,184,64,.25);border-radius:16px;padding:clamp(16px,4vw,28px);text-align:center}
.occ-grade{display:inline-block;background:linear-gradient(135deg,var(--gold),var(--coral));border-radius:100px;padding:4px 16px;font-size:clamp(0.6rem,1.5vw,0.68rem);letter-spacing:.18em;text-transform:uppercase;font-weight:700;color:white;margin-bottom:12px;box-shadow:0 4px 14px rgba(240,184,64,.3)}
.occ-title{font-family:'Playfair Display',serif;font-size:clamp(1.2rem,3.5vw,1.8rem);font-weight:700;margin-bottom:8px}
.occ-org{font-size:clamp(0.75rem,2vw,0.84rem);color:var(--soft);margin-bottom:16px}
.occ-duties{display:flex;flex-direction:column;gap:8px}
.occ-duty{display:flex;align-items:center;gap:9px;font-size:clamp(0.75rem,2vw,0.83rem);color:var(--soft);text-align:left}
.duty-dot{width:7px;height:7px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--rose));flex-shrink:0;box-shadow:0 0 7px rgba(240,184,64,.5)}

/* ══ EDUCATION ══ */
.edu-timeline{display:flex;flex-direction:column}
.edu-item{display:flex;gap:16px;position:relative}
.edu-item+.edu-item{margin-top:4px}
.edu-left{display:flex;flex-direction:column;align-items:center;padding-top:4px}
.edu-node{width:14px;height:14px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--rose));flex-shrink:0;box-shadow:0 0 12px rgba(240,184,64,.6)}
.edu-line{width:2px;flex:1;min-height:28px;background:linear-gradient(to bottom,rgba(240,184,64,.4),transparent);margin:4px 0}
.edu-item:last-child .edu-line{display:none}
.edu-content{flex:1;padding-bottom:20px}
.edu-inst{font-family:'Playfair Display',serif;font-size:clamp(0.9rem,2.5vw,1.1rem);font-weight:600;margin-bottom:3px}
.edu-deg{font-size:clamp(0.75rem,2vw,0.83rem);color:var(--soft)}

/* ══ INTRO ══ */
.intro-body{font-family:'Playfair Display',serif;font-size:clamp(0.9rem,2.5vw,1.05rem);line-height:1.95;color:rgba(240,234,216,.85);margin-bottom:20px}

/* ══ SW ══ */
.sw-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:520px){.sw-grid{grid-template-columns:1fr}}
.sw-card{border-radius:16px;padding:18px}
.sw-card.str{background:linear-gradient(135deg,rgba(86,227,160,.08),rgba(56,217,192,.05));border:1px solid rgba(86,227,160,.2)}
.sw-card.wk{background:linear-gradient(135deg,rgba(240,184,64,.08),rgba(255,126,95,.05));border:1px solid rgba(240,184,64,.2)}
.sw-ctitle{font-family:'Playfair Display',serif;font-size:clamp(0.9rem,2.5vw,1.05rem);font-weight:700;margin-bottom:12px;display:flex;align-items:center;gap:8px}
.sw-list{list-style:none;display:flex;flex-direction:column;gap:8px}
.sw-list li{font-size:clamp(0.75rem,2vw,0.82rem);color:var(--soft);display:flex;align-items:flex-start;gap:8px;line-height:1.5}
.sw-dot{width:5px;height:5px;border-radius:50%;flex-shrink:0;margin-top:5px}
.str .sw-dot{background:var(--mint);box-shadow:0 0 5px var(--mint)}
.wk  .sw-dot{background:var(--gold);box-shadow:0 0 5px var(--gold)}

/* ══ FAMILY ══ */
.family-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(clamp(140px,38vw,185px),1fr));gap:12px}
.fam-card{border-radius:14px;padding:16px;border:1px solid var(--border);background:var(--glass2);transition:transform .2s,border-color .3s}
.fam-card:hover{transform:translateY(-4px);border-color:rgba(176,127,255,.4)}
.fam-role{font-size:.62rem;letter-spacing:.2em;text-transform:uppercase;color:var(--lavender);font-weight:700;margin-bottom:4px}
.fam-name{font-family:'Playfair Display',serif;font-size:clamp(0.88rem,2.2vw,1rem);font-weight:600;margin-bottom:4px}
.fam-note{font-size:.76rem;color:var(--soft)}

/* ══ HOBBIES ══ */
.hobby-row{display:flex;flex-wrap:wrap;gap:10px}
.hobby{display:flex;align-items:center;gap:8px;border-radius:100px;padding:10px 18px;font-size:clamp(0.78rem,2vw,0.88rem);font-weight:600;border:1px solid;transition:transform .2s,box-shadow .2s}
.hobby:hover{transform:translateY(-4px)}
.hobby1{border-color:rgba(240,184,64,.4);background:rgba(240,184,64,.08);color:var(--gold)}
.hobby1:hover{box-shadow:0 8px 22px rgba(240,184,64,.2)}
.hobby2{border-color:rgba(176,127,255,.4);background:rgba(176,127,255,.08);color:var(--lavender)}
.hobby2:hover{box-shadow:0 8px 22px rgba(176,127,255,.2)}
.hobby3{border-color:rgba(56,217,192,.4);background:rgba(56,217,192,.08);color:var(--teal)}
.hobby3:hover{box-shadow:0 8px 22px rgba(56,217,192,.2)}

/* ══ PARTNER ══ */
.pref-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(clamp(130px,28vw,160px),1fr));gap:12px}
.pref-card{border-radius:16px;padding:18px 14px;text-align:center;background:var(--glass2);border:1px solid var(--border);transition:transform .2s,border-color .3s,box-shadow .3s}
.pref-card:hover{transform:translateY(-5px);border-color:rgba(56,217,192,.35);box-shadow:0 10px 28px rgba(56,217,192,.1)}
.pref-ico{font-size:1.5rem;margin-bottom:7px}
.pref-lbl{font-size:.6rem;letter-spacing:.2em;text-transform:uppercase;color:var(--teal);font-weight:700;margin-bottom:5px}
.pref-val{font-family:'Playfair Display',serif;font-size:clamp(0.82rem,2vw,0.92rem);font-weight:600;color:var(--text)}

/* ══ CONTACT ══ */
.contact{
  position:relative;overflow:hidden;border-radius:24px;margin-top:32px;
  padding:clamp(28px,5vw,52px) clamp(18px,5vw,40px);
  text-align:center;
  background:linear-gradient(135deg,#1a0a2e,#0f0a1e,#0a1428);
  border:1px solid rgba(240,184,64,.2);
  box-shadow:0 0 70px rgba(176,127,255,.08),inset 0 1px 0 rgba(255,255,255,.07);
  animation:fadeUp .8s ease both;
}
.contact::before{content:'';position:absolute;top:-80px;left:-80px;width:280px;height:280px;border-radius:50%;background:radial-gradient(circle,rgba(176,127,255,.1),transparent 70%);pointer-events:none}
.contact::after{content:'';position:absolute;bottom:-80px;right:-80px;width:260px;height:260px;border-radius:50%;background:radial-gradient(circle,rgba(56,217,192,.08),transparent 70%);pointer-events:none}
.contact-name{font-family:'Great Vibes',cursive;font-size:clamp(2rem,6vw,3.8rem);margin-bottom:8px;filter:drop-shadow(0 0 18px rgba(240,184,64,.4))}
.contact-role{font-size:clamp(0.65rem,1.8vw,0.78rem);letter-spacing:.12em;color:var(--soft);margin-bottom:24px;text-transform:uppercase}
.c-badges{display:flex;flex-wrap:wrap;justify-content:center;gap:7px;margin-bottom:26px}
.c-badge{border:1px solid rgba(255,255,255,.15);border-radius:100px;padding:4px 14px;font-size:.73rem;color:rgba(255,255,255,.65);background:rgba(255,255,255,.05)}
.c-links{display:flex;flex-wrap:wrap;justify-content:center;gap:12px}
.c-link{display:flex;align-items:center;gap:8px;border-radius:100px;padding:11px 24px;text-decoration:none;font-size:clamp(0.8rem,2vw,0.88rem);font-weight:600;border:1px solid;transition:transform .2s,box-shadow .2s;cursor:none}
.c-link.phone{border-color:rgba(240,184,64,.5);background:rgba(240,184,64,.1);color:var(--gold)}
.c-link.phone:hover{transform:translateY(-4px);box-shadow:0 8px 26px rgba(240,184,64,.3)}
.c-link.email{border-color:rgba(176,127,255,.5);background:rgba(176,127,255,.1);color:var(--lavender)}
.c-link.email:hover{transform:translateY(-4px);box-shadow:0 8px 26px rgba(176,127,255,.3)}
.c-link.facebook{border-color:rgba(112,163,255,.52);background:rgba(59,130,246,.13);color:#9dc0ff}.c-link.facebook:hover{transform:translateY(-4px);box-shadow:0 8px 26px rgba(59,130,246,.28)}.facebook-mark{display:grid;place-items:center;width:20px;height:20px;border-radius:50%;background:#1877f2;color:white;font-family:Arial,sans-serif;font-size:1rem;font-weight:800}

/* ══ CLICK BURST ══ */
.click-burst{position:fixed;pointer-events:none;z-index:9997;transform:translate(-50%,-50%)}
.click-particle{position:absolute;border-radius:50%;transform-origin:center;animation:clickExplode var(--dur,.7s) ease-out forwards}
@keyframes clickExplode{0%{transform:translate(0,0) scale(1);opacity:1}100%{transform:translate(var(--tx),var(--ty)) scale(0);opacity:0}}
.click-heart-float{position:fixed;pointer-events:none;z-index:9997;font-size:1.3rem;transform:translate(-50%,-50%);animation:heartFloat 1s ease-out forwards}
@keyframes heartFloat{0%{opacity:1;transform:translate(-50%,-50%) scale(.5)}40%{opacity:1;transform:translate(-50%,-120%) scale(1.2)}100%{opacity:0;transform:translate(-50%,-200%) scale(.8)}}

/* ══ FLYING MARRIAGE EMOJIS ══ */
.fly-emoji{
  position:fixed;pointer-events:none;z-index:3;
  font-size:1.4rem;opacity:0;
  animation:flyAcross var(--fdur,12s) var(--fdelay,0s) linear infinite;
  will-change:transform,opacity;
}
@keyframes flyAcross{
  0%  {opacity:0;transform:translate(var(--fx0),var(--fy0)) scale(.7) rotate(var(--fr0,0deg))}
  5%  {opacity:.9}
  90% {opacity:.7}
  100%{opacity:0;transform:translate(var(--fx1),var(--fy1)) scale(1.1) rotate(var(--fr1,360deg))}
}

/* ══ PETALS ══ */
.petal{position:fixed;pointer-events:none;z-index:2;font-size:1rem;opacity:0;animation:petalFall linear infinite}
@keyframes petalFall{0%{opacity:0;transform:translateY(-20px) rotate(0deg)}10%{opacity:.65}90%{opacity:.45}100%{opacity:0;transform:translateY(105vh) rotate(720deg)}}

/* ══ FOOTER ══ */
.footer{text-align:center;margin-top:44px;font-family:'Cinzel',serif;font-size:.66rem;letter-spacing:.28em;color:rgba(240,234,216,.28)}

@keyframes fadeUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}

/* ══ RESPONSIVE ══ */
/* FAMILY PHOTO GALLERY */
.gallery-section{position:relative;margin:34px 0 28px;padding:30px 24px 26px;border:1px solid rgba(240,184,64,.28);border-radius:28px;background:linear-gradient(145deg,rgba(255,255,255,.07),rgba(255,255,255,.025));box-shadow:0 18px 60px rgba(0,0,0,.3),inset 0 1px rgba(255,255,255,.08);overflow:hidden;isolation:isolate}
.gallery-section::before{content:'';position:absolute;inset:-40% 20%;z-index:-1;background:radial-gradient(ellipse,rgba(176,127,255,.14),transparent 65%);pointer-events:none}
.gallery-heading{text-align:center;margin-bottom:22px}.gallery-kicker{font-family:'Cinzel',serif;font-size:.66rem;letter-spacing:.32em;text-transform:uppercase;color:var(--gold);margin-bottom:8px}.gallery-title{font-family:'Playfair Display',serif;font-size:clamp(1.5rem,4vw,2.15rem);font-weight:500}.gallery-subtitle{margin-top:8px;font-size:.78rem;letter-spacing:.06em;color:var(--soft)}
.gallery-stage{position:relative;max-width:700px;margin:auto;padding:12px;border-radius:24px;background:linear-gradient(135deg,rgba(240,184,64,.7),rgba(232,84,122,.65),rgba(176,127,255,.7),rgba(56,217,192,.6));box-shadow:0 18px 46px rgba(0,0,0,.42),0 0 36px rgba(176,127,255,.12)}.gallery-frame{position:relative;aspect-ratio:16/10;overflow:hidden;border:1px solid rgba(255,255,255,.25);border-radius:17px;background:#120c1d;touch-action:pan-y}
.gallery-slide{position:absolute;inset:0;opacity:0;transform:scale(1.045);transition:opacity .7s ease,transform 1.1s cubic-bezier(.2,.75,.2,1);pointer-events:none}.gallery-slide.is-active{opacity:1;transform:scale(1);pointer-events:auto}.gallery-slide img{display:block;width:100%;height:100%;object-fit:cover}.gallery-caption{position:absolute;inset:auto 0 0;padding:44px 22px 18px;background:linear-gradient(transparent,rgba(8,5,15,.82));font-family:'Playfair Display',serif;font-size:clamp(1rem,3vw,1.35rem);color:#fff;text-shadow:0 2px 12px #000}
@media(hover:hover) and (pointer:fine){.gallery-stage{perspective:1200px;transform-style:preserve-3d;transition:transform .45s cubic-bezier(.2,.75,.2,1),box-shadow .45s}.gallery-stage:hover{transform:translateY(-7px) rotateX(2.2deg) rotateY(-2deg);box-shadow:0 28px 62px rgba(0,0,0,.48),0 12px 38px rgba(176,127,255,.2)}.gallery-frame{transform-style:preserve-3d}.gallery-slide.is-active img{transition:transform .7s cubic-bezier(.2,.75,.2,1),filter .7s}.gallery-stage:hover .gallery-slide.is-active img{transform:translateZ(24px) scale(1.045);filter:saturate(1.09) contrast(1.025)}.gallery-stage::after{content:'';position:absolute;inset:1px;border-radius:inherit;pointer-events:none;opacity:0;background:linear-gradient(115deg,rgba(255,255,255,.22),transparent 34%,transparent 67%,rgba(255,255,255,.08));transform:translateZ(34px);transition:opacity .35s}.gallery-stage:hover::after{opacity:1}}
.gallery-control{position:absolute;z-index:2;top:50%;display:grid;place-items:center;width:44px;height:44px;border:1px solid rgba(255,255,255,.4);border-radius:50%;background:rgba(10,6,18,.66);color:white;font-size:1.25rem;cursor:pointer;backdrop-filter:blur(10px);transition:transform .2s,background .2s,box-shadow .2s}.gallery-control:hover{transform:translateY(-50%) scale(1.08);background:rgba(232,84,122,.78);box-shadow:0 0 20px rgba(232,84,122,.35)}.gallery-prev{left:24px;transform:translateY(-50%)}.gallery-next{right:24px;transform:translateY(-50%)}
.gallery-dots{display:flex;justify-content:center;gap:9px;margin-top:19px}.gallery-dot{width:9px;height:9px;padding:0;border:0;border-radius:50%;background:rgba(255,255,255,.35);cursor:pointer;transition:width .3s,background .3s,box-shadow .3s}.gallery-dot[aria-current="true"]{width:27px;border-radius:9px;background:linear-gradient(90deg,var(--gold),var(--rose));box-shadow:0 0 12px rgba(232,84,122,.4)}.gallery-count{text-align:center;margin-top:10px;font-size:.66rem;letter-spacing:.2em;color:rgba(240,234,216,.48)}
/* PARTNER EXPECTATIONS */
.expectations-section{position:relative;margin:32px 0;padding:clamp(24px,5vw,42px);border:1px solid rgba(240,184,64,.25);border-radius:26px;overflow:hidden;background:linear-gradient(145deg,rgba(255,255,255,.065),rgba(255,255,255,.025));box-shadow:0 16px 52px rgba(0,0,0,.28)}
.expectations-section::before{content:'';position:absolute;inset:-35% 20% auto;height:240px;background:radial-gradient(ellipse,rgba(176,127,255,.15),transparent 68%);pointer-events:none}
.expectations-heading{position:relative;text-align:center;margin-bottom:18px;font-family:'Scheherazade New',serif;font-size:clamp(1.9rem,5vw,2.7rem);line-height:1.25}
.expectations-heading span{background:linear-gradient(90deg,#ffe082,#ff8ca6,#c39bff,#59e5d2,#ffe082);background-size:240% auto;-webkit-background-clip:text;background-clip:text;color:transparent;animation:vibeGradient 7s linear infinite}
.expectations-intro,.expectations-closing{font-family:'Scheherazade New',serif;font-size:clamp(1.12rem,2.7vw,1.34rem);line-height:1.9;color:rgba(240,234,216,.88);text-align:center;max-width:760px;margin:0 auto 22px}
.expectations-list{display:grid;gap:12px;list-style:none;counter-reset:expectation;max-width:780px;margin:0 auto}
.expectations-list li{counter-increment:expectation;position:relative;padding:15px 18px 15px 58px;border:1px solid rgba(255,255,255,.09);border-radius:17px;background:linear-gradient(110deg,rgba(232,84,122,.075),rgba(176,127,255,.06),rgba(56,217,192,.055));font-family:'Scheherazade New',serif;font-size:clamp(1.06rem,2.6vw,1.23rem);line-height:1.85;color:rgba(240,234,216,.9);transition:transform .25s,border-color .25s,background .25s}
.expectations-list li::before{content:counter(expectation,decimal-leading-zero);position:absolute;left:17px;top:17px;font:600 .72rem 'Cinzel',serif;color:var(--gold);letter-spacing:.08em}
.expectations-list li:hover{transform:translateY(-2px);border-color:rgba(240,184,64,.3);background:linear-gradient(110deg,rgba(232,84,122,.12),rgba(176,127,255,.09),rgba(56,217,192,.08))}
.expectations-list strong{color:#ffd982;font-weight:700}
.expectations-closing{margin:23px auto 0;padding:20px 18px 0;border-top:1px solid rgba(240,184,64,.2);color:#f5d99c}
@font-face{font-family:'SolaimanLipi';src:url('assets/SolaimanLipi.woff2') format('woff2');font-style:normal;font-weight:400;font-display:swap}
:lang(bn){font-family:var(--font-bn,'SolaimanLipi'),sans-serif!important}
:lang(ar){font-family:'Scheherazade New',serif!important}
@keyframes vibeGradient{to{background-position:240% center}}
@media(prefers-reduced-motion:reduce){.expectations-heading span{animation:none}.expectations-list li{transition:none}}@media(max-width:600px){.gallery-section{padding:24px 12px 20px;border-radius:22px}.gallery-stage{padding:8px;border-radius:19px}.gallery-frame{aspect-ratio:4/3;border-radius:13px}.gallery-control{width:38px;height:38px}.gallery-prev{left:15px}.gallery-next{right:15px}.gallery-caption{padding:38px 15px 14px}}
@media(prefers-reduced-motion:reduce){.gallery-slide{transition:opacity .2s}}
@media(prefers-reduced-motion:reduce){.gallery-stage,.gallery-slide img{transition:none}.gallery-stage:hover,.gallery-stage:hover .gallery-slide.is-active img{transform:none;filter:none}.gallery-stage::after{display:none}}
@media(max-width:600px){
  .admin-shortcut{right:max(12px,env(safe-area-inset-right));bottom:max(12px,env(safe-area-inset-bottom));min-height:46px;padding:0 15px}
  .header{padding-bottom:34px}.page{width:100%;max-width:100%;overflow:hidden}.section{padding-left:18px;padding-right:18px}.section-title{font-size:clamp(1.35rem,6vw,1.8rem)}.gallery-control{min-height:44px;min-width:44px}
  .page{padding:36px 12px 80px}
  .avatar-system{width:180px;height:180px}
  .avatar-photo{width:110px;height:110px}
  .shell1{width:138px;height:138px}
  .shell2{width:162px;height:162px}
  .shell3{width:182px;height:182px}
  .p1,.p2{transform-origin:0 0}
  .details-grid{grid-template-columns:1fr 1fr}
  .family-grid{grid-template-columns:1fr 1fr}
  .c-links{flex-direction:column;align-items:center}
  .c-link{width:100%;max-width:260px;justify-content:center}
}
@media(hover:none),(max-width:600px){#cursor-wrap,#cursor-ring{display:none!important}html{cursor:auto}.gallery-stage:hover{transform:none}.gallery-stage:hover .gallery-slide.is-active img{transform:none;filter:none}}
@media(max-width:380px){
  .details-grid{grid-template-columns:1fr}
  .family-grid{grid-template-columns:1fr}
  .pref-grid{grid-template-columns:1fr 1fr}
}
/* ADMIN-CONTROLLED THEMES AND CAROUSEL PRESETS */
body[data-theme="pearl"] #bg-canvas,body[data-theme="emerald"] #bg-canvas,body[data-theme="rose"] #bg-canvas,body[data-theme="ocean"] #bg-canvas,body[data-theme="sakura"] #bg-canvas,body[data-theme="arctic"] #bg-canvas,body[data-theme="terracotta"] #bg-canvas,body[data-theme="royal"] #bg-canvas,body[data-theme="noir"] #bg-canvas{opacity:.2}
body :lang(en){font-family:var(--font-en,'Raleway'),sans-serif!important}
.gallery-stage[data-style="polaroid"]{padding:18px;background:linear-gradient(140deg,#f5e8c8,#fff9eb);border-radius:9px}.gallery-stage[data-style="polaroid"] .gallery-frame{border:8px solid #fffaf0;border-radius:3px;box-shadow:0 3px 12px #17101c40}.gallery-stage[data-style="polaroid"] .gallery-slide img{filter:saturate(.9)}
.gallery-stage[data-style="cinematic"]{padding:5px;border-radius:13px}.gallery-stage[data-style="cinematic"] .gallery-frame{aspect-ratio:16/8;border-radius:9px}.gallery-frame[data-overlay="soft"] .gallery-caption{background:linear-gradient(transparent,rgba(26,18,32,.54))}.gallery-frame[data-overlay="dark"] .gallery-caption{background:linear-gradient(transparent,rgba(0,0,0,.94))}.gallery-frame[data-overlay="none"] .gallery-caption{background:rgba(8,5,15,.58)}
@media(max-width:600px){.gallery-stage[data-style="polaroid"]{padding:10px}.gallery-stage[data-style="cinematic"] .gallery-frame{aspect-ratio:4/3}}
</style>
</head>
<body>

<?php if (!empty($_SESSION['admin_id'])): ?>
<a class="admin-shortcut" href="<?= $escape(route_url('admin.dashboard')) ?>" aria-label="Open admin panel"><span aria-hidden="true">⚙</span><span class="admin-shortcut-label">Admin panel</span></a>
<?php endif; ?>

<div id="cursor-wrap"><span id="cursor-heart">❤️</span></div>
<div id="cursor-ring"></div>
<canvas id="bg-canvas"></canvas>


<div class="page">

  <!-- ══ HEADER ══ -->
  <div class="header" data-site-section="header">
    <div class="bismillah">بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
    <p class="header-label">✦ Marriage Biodata · 2026 ✦</p>

    <!-- SOLAR SYSTEM AVATAR -->
    <div class="avatar-system">
      <!-- Photo — static, only heartbeat -->
      <div class="avatar-photo">
        <img data-site-logo src="<?= $escape($publicAsset((string)$liveSite['brand']['logo'])) ?>" alt="<?= $escape((string)$liveSite['content']['hero.name']) ?>">
      </div>
      <!-- Shell 1 with planets (shell rotates, planets are fixed to shell) -->
      <div class="orbit-shell shell1">
        <div class="planet p1"></div>
        <div class="planet p2"></div>
      </div>
      <!-- Shell 2 with satellites -->
      <div class="orbit-shell shell2">
        <div class="sat s1"></div>
        <div class="sat s2"></div>
      </div>
      <!-- Shell 3 with star -->
      <div class="orbit-shell shell3">
        <div class="st1"></div>
      </div>
    </div>

    <h1><span class="grad-text">Md. Nasir Uddin</span></h1>
    <p class="header-title-plain"><span class="shimmer">Assistant Authorized Officer</span></p>
    <p class="header-sub">RAJUK, Bangladesh &nbsp;·&nbsp; Civil Engineer &nbsp;·&nbsp; BUET Graduate</p>
    <div class="badge-row">
      <span class="badge">☪ Sunni Muslim</span>
      <span class="badge">🇧🇩 Bangladesh</span>
      <span class="badge">📍 Dhaka</span>
      <span class="badge">🎓 BUET</span>
      <span class="badge">🏛 Govt. Officer</span>
    </div>
    <div class="divider">
      <div class="divider-line"></div>
      <span class="divider-gem">✦</span>
      <div class="divider-line"></div>
    </div>
  </div>

  <!-- PERSONAL -->
  <div class="section" data-site-section="personal" data-accent="gold" data-pcol="255,184,64">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon gold">👤</div><h2 class="sec-title"><span class="grad-text-gold">Personal Details</span></h2></div>
      <div class="details-grid">
        <div class="det"><div class="det-label">Full Name</div><div class="det-val">Md. Nasir Uddin</div></div>
        <div class="det"><div class="det-label">Date of Birth</div><div class="det-val">17 October 1997</div></div>
        <div class="det"><div class="det-label">Age</div><div class="det-val"><span class="grad-text-gold">28 years</span></div></div>
        <div class="det"><div class="det-label">Religion</div><div class="det-val">☪ Islam — Sunni</div></div>
        <div class="det"><div class="det-label">Blood Group</div><div class="det-val">🩸 B+</div></div>
        <div class="det"><div class="det-label">Height · Weight</div><div class="det-val">5′6″ · 65 kg</div></div>
        <div class="det"><div class="det-label">Marital Status</div><div class="det-val" style="color:var(--mint)">Unmarried</div></div>
        <div class="det"><div class="det-label">Languages</div><div class="det-val">Bengali, English</div></div>
        <div class="det"><div class="det-label">Present Address</div><div class="det-val">Mirpur-13, Dhaka</div></div>
        <div class="det"><div class="det-label">Permanent Address</div><div class="det-val">Namila, Kapasia, Gazipur</div></div>
      </div>
    </div>
  </div>

  <!-- OCCUPATION -->
  <div class="section" data-site-section="occupation" data-accent="rose" data-pcol="232,84,122">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon rose">💼</div><h2 class="sec-title"><span class="grad-text">Occupation</span></h2></div>
      <div class="occ-card">
        <div class="occ-grade">9th Grade · Government Service · Since 2024</div>
        <div class="occ-title"><span class="grad-text">Assistant Authorized Officer</span></div>
        <div class="occ-org">🏢 Capital Development Authority (RAJUK), Bangladesh</div>
        <div class="occ-duties">
          <div class="occ-duty"><div class="duty-dot"></div>Scrutinizing building plans</div>
          <div class="occ-duty"><div class="duty-dot"></div>Granting construction permits &amp; occupancy certificates</div>
          <div class="occ-duty"><div class="duty-dot"></div>Resolving public complaints</div>
        </div>
      </div>
    </div>
  </div>

  <!-- EDUCATION -->
  <div class="section" data-site-section="education" data-accent="teal" data-pcol="56,217,192">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon teal">🎓</div><h2 class="sec-title"><span class="grad-text-2">Education</span></h2></div>
      <div class="edu-timeline">
        <div class="edu-item"><div class="edu-left"><div class="edu-node"></div><div class="edu-line"></div></div><div class="edu-content"><div class="edu-inst"><span class="grad-text-gold">Bangladesh University of Engineering &amp; Technology (BUET)</span></div><div class="edu-deg">BSc in Civil Engineering — Graduated 2022</div></div></div>
        <div class="edu-item"><div class="edu-left"><div class="edu-node"></div><div class="edu-line"></div></div><div class="edu-content"><div class="edu-inst">Notre Dame College, Dhaka</div><div class="edu-deg">Higher Secondary Education (HSC)</div></div></div>
        <div class="edu-item"><div class="edu-left"><div class="edu-node"></div><div class="edu-line"></div></div><div class="edu-content"><div class="edu-inst">Kapalaswar High School, Kapasia, Gazipur</div><div class="edu-deg">Secondary Education (SSC)</div></div></div>
      </div>
    </div>
  </div>

  <!-- INTRODUCTION -->
  <div class="section" data-site-section="intro" data-accent="lavender" data-pcol="176,127,255">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon lavender">🗣️</div><h2 class="sec-title"><span class="grad-text-2">Self Introduction</span></h2></div>
      <p class="intro-body">I am <strong style="color:var(--gold)">Md. Nasir Uddin</strong>, 28 years old, from Gazipur district, currently residing in Dhaka. I completed my graduation in Civil Engineering from <strong style="color:var(--gold)">BUET</strong> in 2022. Since 2024, I have been serving as an <strong style="color:var(--rose)">Assistant Authorized Officer at RAJUK</strong> — scrutinizing building plans, assisting in granting construction permits and occupancy certificates, and resolving public complaints. I belong to a small and supportive family whose values have shaped my character. My hobby is computer programming, which enhances my analytical thinking and problem-solving ability. I aspire to serve the nation with <strong style="color:var(--teal)">honesty, dedication, and integrity</strong>.</p>
    </div>
  </div>


  <!-- FAMILY -->
  <div class="section" data-site-section="family" data-accent="sky" data-pcol="79,195,247">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon sky">👨‍👩‍👧‍👦</div><h2 class="sec-title"><span class="grad-text-2">Family Details</span></h2></div>
      <div class="family-grid">
        <div class="fam-card" style="border-color:rgba(240,184,64,.3);background:rgba(240,184,64,.06)"><div class="fam-role">Father</div><div class="fam-name">Md. Momtaz Uddin 🕊️</div><div class="fam-note">Late (Rahimahullah)</div></div>
        <div class="fam-card" style="border-color:rgba(56,217,192,.3);background:rgba(56,217,192,.05)"><div class="fam-role">Mother</div><div class="fam-name">Anowara Begum</div><div class="fam-note">Housemaker</div></div>
        <div class="fam-card"><div class="fam-role">Elder Brother</div><div class="fam-name">Md. Aminul Islam</div><div class="fam-note">Imam &amp; Farmer</div></div>
        <div class="fam-card"><div class="fam-role">Brother</div><div class="fam-name">Md. Amdadul Haque</div><div class="fam-note">Farmer &amp; Grocery</div></div>
        <div class="fam-card"><div class="fam-role">Brother ✈️</div><div class="fam-name">Md. Asadullah</div><div class="fam-note">Living abroad — Malaysia</div></div>
        <div class="fam-card"><div class="fam-role">Brother</div><div class="fam-name">Md. Tanzil</div><div class="fam-note">Manages Grocery Shop</div></div>
        <div class="fam-card"><div class="fam-role">Sister</div><div class="fam-name">Momotaz Parvin</div><div class="fam-note">Housemaker</div></div>
      </div>
    </div>
  </div>

  <!-- HOBBIES -->
  <div class="section" data-site-section="hobbies" data-accent="gold" data-pcol="255,184,64">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon gold">⭐</div><h2 class="sec-title"><span class="grad-text-gold">Hobbies &amp; Interests</span></h2></div>
      <div class="hobby-row">
        <div class="hobby hobby1">💻 Computer Programming</div>
        <div class="hobby hobby2">📚 Reading Books</div>
        <div class="hobby hobby3">🧑‍🏫 Mentoring</div>
      </div>
    </div>
  </div>

  <!-- PARTNER -->
  <div class="section" data-site-section="partner" data-accent="teal" data-pcol="56,217,192">
    <canvas class="spc"></canvas>
    <div class="sc">
      <div class="sec-head"><div class="sec-icon teal">💍</div><h2 class="sec-title"><span class="grad-text-2">Preferred Partner</span></h2></div>
      <p class="intro-body" style="margin-bottom:20px">Seeking a <span class="grad-text-2">pious, practicing Muslimah</span> as a life partner. I would like to extend this beautiful realationship to <span class="grad-text-2">Jannah.</span></p>
      <div class="pref-grid">
        <div class="pref-card"><div class="pref-ico">🎂</div><div class="pref-lbl">Age Range</div><div class="pref-val">21 – 26 years</div></div>
        <div class="pref-card"><div class="pref-ico">🎓</div><div class="pref-lbl">Education</div><div class="pref-val">At least BSc</div></div>
        <div class="pref-card"><div class="pref-ico">📍</div><div class="pref-lbl">Location</div><div class="pref-val">Any District</div></div>
        
        <div class="pref-card"><div class="pref-ico">☪️</div><div class="pref-lbl">Religion</div><div class="pref-val">Islam (Practicing)</div></div>
        <div class="pref-card"><div class="pref-ico">💔</div><div class="pref-lbl">Marital Status</div><div class="pref-val">Never Married</div></div>
        <div class="pref-card"><div class="pref-ico">🌿</div><div class="pref-lbl">Character</div><div class="pref-val">Has Clean Past</div></div>
      </div>
    </div>
  </div>

  <!-- FAMILY PHOTO GALLERY -->
  <section class="gallery-section" data-site-section="gallery" aria-label="Family photo gallery">
    <div class="gallery-heading">
      <div class="gallery-kicker">Moments to treasure</div>
      <h2 class="gallery-title"><span class="grad-text">A glimpse of my life</span></h2>
      <p class="gallery-subtitle">Family, memories &amp; little joys</p>
    </div>
    <div class="gallery-stage">
      <div class="gallery-frame" id="gallery-frame" aria-live="polite"></div>
      <button class="gallery-control gallery-prev" type="button" aria-label="Previous photo">‹</button>
      <button class="gallery-control gallery-next" type="button" aria-label="Next photo">›</button>
    </div>
    <div class="gallery-dots" id="gallery-dots" role="group" aria-label="Choose a photo"></div>
    <div class="gallery-count" aria-hidden="true"><span id="gallery-current">01</span> / <span id="gallery-total">05</span></div>
  </section>
  <section class="expectations-section" data-site-section="expectations" lang="bn" aria-labelledby="expectations-title">
    <h2 class="expectations-heading" id="expectations-title"><span>জীবনসঙ্গীনীর ক্ষেত্রে প্রত্যাশা</span></h2>
    <p class="expectations-intro">নিজের সীমাবদ্ধতা ও বাস্তবতা মাথায় রেখে বিনীতভাবে জীবনসঙ্গীনীর ক্ষেত্রে আমার কিছু প্রত্যাশা তুলে ধরছি—</p>
    <ol class="expectations-list">
      <li><strong>দ্বীনদারিতা ও পরিমিতিবোধ:</strong> যিনি আল্লাহভীতি (তাকওয়া) ও হালাল-হারামের বোধকে জীবনের পাথেয় মনে করবেন এবং দুনিয়াবি চাহিদায় পরিমিতিবোধ ও বাস্তববাদিতা বজায় রাখবেন।</li>
      <li><strong>সবর ও শোকরগুজারি:</strong> রিজিকের মালিক একমাত্র মহান আল্লাহ তা‘আলা—এই বিশ্বাসে অবিচল থেকে স্বল্পতা বা প্রাচুর্য যেকোনো অবস্থায় সবর ও আল্লাহর প্রতি কৃতজ্ঞতা প্রকাশ করবেন।</li>
      <li><strong>পারস্পরিক বোঝাপড়া ও ধৈর্য:</strong> স্বামীর দায়িত্ব ও কর্মব্যস্ততা সহানুভূতির সাথে বুঝবেন এবং মতপার্থক্য হলে তর্কে না জড়িয়ে পারস্পরিক সম্মান বজায় রেখে শান্তভাবে সমাধানের মানসিকতা রাখবেন।</li>
      <li><strong>সংসারী ও সুপরামর্শদাত্রী:</strong> সংসারের প্রতি আন্তরিক হবেন, সুখ-দুঃখের বিশ্বস্ত সাথী হয়ে পাশে থাকবেন এবং জীবনের গুরুত্বপূর্ণ সিদ্ধান্তে কল্যাণকামী পরামর্শ দেবেন।</li>
      <li><strong>পারিবারিক শ্রদ্ধাবোধ ও আমানতদারি:</strong> নিজের বাবা-মা ও ভাই-বোনের পাশাপাশি শ্বশুর-শাশুড়ির প্রতিও শ্রদ্ধাশীল ও দায়িত্ববান হবেন এবং স্বামীর সম্মান, গোপনীয়তা ও সম্পদের বিশ্বস্ত আমানতদার থাকবেন।</li>
    </ol>
    <p class="expectations-closing">পরিশেষে, মহান আল্লাহর সন্তুষ্টিকে সামনে রেখে পরস্পরের পরিপূরক হয়ে একটি শান্তিময় ও বরকতময় সংসার গড়ে তোলাই আমার একান্ত কামনা।</p>
  </section>
  <!-- CONTACT -->
  <div class="contact" data-site-section="contact">
    <div class="contact-name"><span class="grad-text">Md. Nasir Uddin</span></div>
    <div class="contact-role">Assistant Authorized Officer · RAJUK · Civil Engineer – BUET</div>
    <div class="c-badges">
      <span class="c-badge">☪ Sunni Muslim</span>
      <span class="c-badge">🇧🇩 Bangladesh</span>
      <span class="c-badge">📍 Mirpur, Dhaka</span>
      <span class="c-badge">🩸 B+</span>
    </div>
    <div class="c-links">
      <a href="tel:<?= $escape(preg_replace('/[^+\d]/', '', $phoneValue)) ?>" class="c-link phone" <?= ($contactSettings['show_phone'] ?? true) ? '' : 'hidden' ?>>📞 <?= $escape($phoneValue) ?></a>
      <a href="/cdn-cgi/l/email-protection#7917180a100b571a1c484e391e14181015571a1614" class="c-link email" <?= ($contactSettings['show_email'] ?? true) ? '' : 'hidden' ?>>✉️ <span class="__cf_email__" data-cfemail="0866697b617a266b6d393f486f65696164266b6765">[email&#160;protected]</span></a>
      <a id="facebookProfileLink" href="<?= $escape($facebookUrl ?: '#') ?>" class="c-link facebook" target="_blank" rel="noopener noreferrer" <?= !empty($contactSettings['show_facebook']) && $facebookUrl !== '' ? '' : 'hidden' ?>><span class="facebook-mark" aria-hidden="true">f</span> Facebook profile</a>
    </div>
  </div>

  <div class="footer" data-site-section="footer">✦ &nbsp; Biodata — Md. Nasir Uddin — 2026 &nbsp; ✦</div>
</div>

<script data-cfasync="false" src="/cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script>
document.addEventListener('contextmenu',event=>event.preventDefault());
document.addEventListener('copy',event=>event.preventDefault());
document.addEventListener('cut',event=>event.preventDefault());
// ═══ CURSOR ═══
const cw=document.getElementById('cursor-wrap'),cr=document.getElementById('cursor-ring');
let mx=0,my=0,rx=0,ry=0;
document.addEventListener('mousemove',e=>{mx=e.clientX;my=e.clientY;cw.style.left=mx+'px';cw.style.top=my+'px'});
(function ar(){rx+=(mx-rx)*.13;ry+=(my-ry)*.13;cr.style.left=rx+'px';cr.style.top=ry+'px';requestAnimationFrame(ar)})();
document.querySelectorAll('a,button,.det,.fam-card,.hobby,.pref-card,.badge,.occ-card').forEach(el=>{
  el.addEventListener('mouseenter',()=>{cr.style.width='58px';cr.style.height='58px';cr.style.borderColor='rgba(232,84,122,.7)'});
  el.addEventListener('mouseleave',()=>{cr.style.width='38px';cr.style.height='38px';cr.style.borderColor='rgba(240,184,64,.45)'});
});

// ═══ BG PARTICLES ═══
const prefersLessMotion=matchMedia('(prefers-reduced-motion: reduce)').matches;
const compactScreen=matchMedia('(max-width: 600px)').matches;
const bgC=document.getElementById('bg-canvas'),bgX=bgC.getContext('2d');
let W,H;
function rsz(){W=bgC.width=window.innerWidth;H=bgC.height=window.innerHeight}
rsz();window.addEventListener('resize',rsz);
let mX=0,mY=0;
document.addEventListener('mousemove',e=>{mX=e.clientX;mY=e.clientY});
const PC=['#f0b840','#e8547a','#b07fff','#38d9c0','#56e3a0','#4fc3f7','#ff7e5f'];
class P{constructor(i=false){this.r2(i)}r2(i=false){this.x=Math.random()*W;this.y=i?Math.random()*H:H+10;this.vy=-(Math.random()*.55+.15);this.vx=(Math.random()-.5)*.3;this.r=Math.random()*2.2+.4;this.col=PC[Math.floor(Math.random()*PC.length)];this.life=Math.random()*.5+.3;this.ml=this.life;this.tw=Math.random()*Math.PI*2;this.ts=Math.random()*.04+.01}update(){this.x+=this.vx;this.y+=this.vy;this.tw+=this.ts;const dx=this.x-mX,dy=this.y-mY,d=Math.hypot(dx,dy);if(d<120){const f=(120-d)/120;this.x+=dx/d*f*2.5;this.y+=dy/d*f*2.5}this.life-=.003;if(this.life<=0||this.y<-10)this.r2()}draw(){const a=Math.max(0,this.life/this.ml)*(.6+.4*Math.sin(this.tw));bgX.save();bgX.globalAlpha=a;bgX.beginPath();bgX.arc(this.x,this.y,this.r*(1+.3*Math.sin(this.tw)),0,Math.PI*2);bgX.fillStyle=this.col;bgX.shadowColor=this.col;bgX.shadowBlur=this.r*5;bgX.fill();bgX.restore()}}
class St{constructor(){this.x=Math.random()*W;this.y=Math.random()*H;this.r=Math.random()*1.1+.2;this.ph=Math.random()*Math.PI*2;this.sp=Math.random()*.02+.005}draw(){this.ph+=this.sp;bgX.save();bgX.globalAlpha=(0.3+0.7*Math.abs(Math.sin(this.ph)))*.4;bgX.beginPath();bgX.arc(this.x,this.y,this.r,0,Math.PI*2);bgX.fillStyle='#fff';bgX.fill();bgX.restore()}}
class Tr{constructor(x,y){this.x=x;this.y=y;this.r=Math.random()*2+.5;this.col=PC[Math.floor(Math.random()*PC.length)];this.vx=(Math.random()-.5)*3;this.vy=(Math.random()-.5)*3;this.life=1}update(){this.x+=this.vx;this.y+=this.vy;this.vx*=.94;this.vy*=.94;this.life-=.03}draw(){if(this.life<=0)return;bgX.save();bgX.globalAlpha=this.life*.65;bgX.beginPath();bgX.arc(this.x,this.y,this.r,0,Math.PI*2);bgX.fillStyle=this.col;bgX.shadowColor=this.col;bgX.shadowBlur=6;bgX.fill();bgX.restore()}}
const ripples=[];
function addRipple(x,y){ripples.push({x,y,r:0,a:1,col:PC[Math.floor(Math.random()*PC.length)]})}
const bps=Array.from({length:prefersLessMotion?0:(compactScreen?42:170)},()=>new P(true)),stars=Array.from({length:prefersLessMotion?0:(compactScreen?34:110)},()=>new St());
let trls=[],lastT=0;
document.addEventListener('mousemove',e=>{const n=Date.now();if(n-lastT>30){lastT=n;for(let i=0;i<4;i++)trls.push(new Tr(e.clientX,e.clientY));if(trls.length>200)trls.splice(0,20)}});
function drawBg(){bgX.clearRect(0,0,W,H);const g=bgX.createRadialGradient(W*.3,H*.2,0,W*.3,H*.2,W*.9);g.addColorStop(0,'rgba(22,8,44,.97)');g.addColorStop(.5,'rgba(10,6,18,.99)');g.addColorStop(1,'rgba(10,6,18,1)');bgX.fillStyle=g;bgX.fillRect(0,0,W,H);const mg=bgX.createRadialGradient(mX,mY,0,mX,mY,220);mg.addColorStop(0,'rgba(176,127,255,.05)');mg.addColorStop(1,'transparent');bgX.fillStyle=mg;bgX.fillRect(0,0,W,H);stars.forEach(s=>s.draw());bps.forEach(p=>{p.update();p.draw()});for(let i=0;i<bps.length;i++){for(let j=i+1;j<bps.length;j++){const dx=bps[i].x-bps[j].x,dy=bps[i].y-bps[j].y,d=Math.hypot(dx,dy);if(d<80){bgX.save();bgX.globalAlpha=(1-d/80)*.07;bgX.strokeStyle='rgba(240,184,64,1)';bgX.lineWidth=.5;bgX.beginPath();bgX.moveTo(bps[i].x,bps[i].y);bgX.lineTo(bps[j].x,bps[j].y);bgX.stroke();bgX.restore()}}}trls=trls.filter(p=>{p.update();p.draw();return p.life>0});for(let i=ripples.length-1;i>=0;i--){const rp=ripples[i];rp.r+=4;rp.a-=.035;if(rp.a<=0){ripples.splice(i,1);continue}bgX.save();bgX.globalAlpha=rp.a*.5;bgX.beginPath();bgX.arc(rp.x,rp.y,rp.r,0,Math.PI*2);bgX.strokeStyle=rp.col;bgX.lineWidth=2;bgX.shadowColor=rp.col;bgX.shadowBlur=12;bgX.stroke();bgX.restore()}requestAnimationFrame(drawBg)}
if(prefersLessMotion){bgC.hidden=true}else drawBg();

// ═══ PER-SECTION PARTICLES ═══
class SP{constructor(cw,ch,col){this.cw=cw;this.ch=ch;this.col=col;this.reset()}reset(){this.x=Math.random()*this.cw;this.y=Math.random()*this.ch;this.vx=(Math.random()-.5)*.6;this.vy=-(Math.random()*.5+.1);this.r=Math.random()*2.5+.5;this.al=Math.random()*.5+.15;this.life=Math.random();this.dec=Math.random()*.004+.001;this.tw=Math.random()*Math.PI*2;this.ts=Math.random()*.03+.01}update(){this.x+=this.vx;this.y+=this.vy;this.tw+=this.ts;this.life-=this.dec;if(this.life<=0||this.y<-5||this.x<-5||this.x>this.cw+5)this.reset()}draw(c){const a=this.al*this.life*(.7+.3*Math.sin(this.tw));c.save();c.globalAlpha=Math.max(0,a);c.beginPath();c.arc(this.x,this.y,this.r,0,Math.PI*2);c.fillStyle=this.col;c.shadowColor=this.col;c.shadowBlur=this.r*4;c.fill();c.restore()}}
function initSecCanvas(canvas,colorStr){
  const ctx=canvas.getContext('2d');
  let cw=canvas.offsetWidth,ch=canvas.offsetHeight;
  canvas.width=cw;canvas.height=ch;
  const [r,g,b]=colorStr.split(',').map(Number);
  const vars=[`rgba(${r},${g},${b},1)`,`rgba(${Math.min(255,r+40)},${Math.min(255,g+40)},${Math.min(255,b+40)},1)`,`rgba(${Math.max(0,r-30)},${Math.max(0,g-30)},${Math.max(0,b-30)},1)`,'#ffffff','#f0b840'];
  const pts=Array.from({length:36},()=>new SP(cw,ch,vars[Math.floor(Math.random()*vars.length)]));
  function d(){ctx.clearRect(0,0,cw,ch);pts.forEach(p=>{p.update();p.draw(ctx)});requestAnimationFrame(d)}
  d();
  new ResizeObserver(()=>{cw=canvas.width=canvas.offsetWidth;ch=canvas.height=canvas.offsetHeight;pts.forEach(p=>{p.cw=cw;p.ch=ch})}).observe(canvas.parentElement);
}
if(!compactScreen&&!prefersLessMotion)document.querySelectorAll('.spc').forEach(c=>{const col=c.closest('.section').dataset.pcol||'240,184,64';initSecCanvas(c,col)});

// ═══ CLICK EFFECTS ═══
const CHE=['❤️','💖','💕','💗','💓','🌸','✨','💫','🌹','💒'];
document.addEventListener('click',e=>{
  if(matchMedia('(hover: none), (prefers-reduced-motion: reduce)').matches)return;
  const burst=document.createElement('div');burst.className='click-burst';burst.style.left=e.clientX+'px';burst.style.top=e.clientY+'px';document.body.appendChild(burst);
  for(let i=0;i<20;i++){const p=document.createElement('div');p.className='click-particle';const ang=(i/20)*Math.PI*2,dist=45+Math.random()*75;const dur=.5+Math.random()*.5,col=PC[Math.floor(Math.random()*PC.length)],sz=5+Math.random()*8;p.style.cssText=`width:${sz}px;height:${sz}px;background:${col};box-shadow:0 0 ${sz*2}px ${col};left:0;top:0;--tx:${Math.cos(ang)*dist}px;--ty:${Math.sin(ang)*dist}px;--dur:${dur}s;`;burst.appendChild(p)}
  setTimeout(()=>burst.remove(),1300);
  const h=document.createElement('div');h.className='click-heart-float';h.textContent=CHE[Math.floor(Math.random()*CHE.length)];h.style.left=e.clientX+'px';h.style.top=e.clientY+'px';document.body.appendChild(h);setTimeout(()=>h.remove(),1000);
  addRipple(e.clientX,e.clientY);
});

// ═══ FLYING MARRIAGE EMOJIS ═══
const MEMOJIS=['💍','💒','👰','🤵','💑','💏','💕','💖','🌹','🎊','🎉','✨','🌸','💐','🕌','🤲','💫','🎀','🫀','🌷'];
function spawnFlyEmoji(){
  const el=document.createElement('div');
  el.className='fly-emoji';
  el.textContent=MEMOJIS[Math.floor(Math.random()*MEMOJIS.length)];
  // Pick a random flight path
  const mode=Math.floor(Math.random()*4); // 0=left→right, 1=right→left, 2=top→bottom, 3=bottom→top diagonal
  const vw=window.innerWidth, vh=window.innerHeight;
  let fx0,fy0,fx1,fy1,fr0,fr1;
  if(mode===0){fx0='-10vw';fy0=(Math.random()*90)+'vh';fx1='110vw';fy1=((Math.random()-.5)*30+parseFloat(fy0))+'vh';fr0='-20deg';fr1='20deg'}
  else if(mode===1){fx0='110vw';fy0=(Math.random()*90)+'vh';fx1='-10vw';fy1=((Math.random()-.5)*30+parseFloat(fy0))+'vh';fr0='20deg';fr1='-20deg'}
  else if(mode===2){fx0=(Math.random()*90)+'vw';fy0='-10vh';fx1=((Math.random()-.5)*20+parseFloat(fx0))+'vw';fy1='110vh';fr0='0deg';fr1='360deg'}
  else{fx0=(Math.random()*90)+'vw';fy0='110vh';fx1=((Math.random()-.5)*20+parseFloat(fx0))+'vw';fy1='-10vh';fr0='0deg';fr1='-360deg'}
  const dur=10+Math.random()*14,delay=Math.random()*8;
  el.style.cssText=`--fx0:${fx0};--fy0:${fy0};--fx1:${fx1};--fy1:${fy1};--fr0:${fr0};--fr1:${fr1};--fdur:${dur}s;--fdelay:${delay}s;font-size:${1.1+Math.random()*.8}rem`;
  document.body.appendChild(el);
  setTimeout(()=>el.remove(),(dur+delay)*1000+500);
}
// Spawn initial batch
if(!prefersLessMotion){for(let i=0;i<(compactScreen?4:28);i++)spawnFlyEmoji();setInterval(spawnFlyEmoji,compactScreen?7500:1800)}

// ═══ PETALS ═══
const PET=['🌸','🌹','✿','🌺','❀','💮'];
function spawnPetal(){const p=document.createElement('div');p.className='petal';p.textContent=PET[Math.floor(Math.random()*PET.length)];p.style.left=Math.random()*100+'vw';const dur=9+Math.random()*12,delay=Math.random()*5;p.style.animationDuration=dur+'s';p.style.animationDelay=delay+'s';p.style.fontSize=(.7+Math.random()*.8)+'rem';document.body.appendChild(p);setTimeout(()=>p.remove(),(dur+delay)*1000+500)}
if(!prefersLessMotion){for(let i=0;i<(compactScreen?3:16);i++)spawnPetal();setInterval(spawnPetal,compactScreen?9000:3000)}

// ═══ SCROLL REVEAL ═══
const obs=new IntersectionObserver(es=>{es.forEach(e=>{if(e.isIntersecting)e.target.classList.add('visible')})},{threshold:.1});
document.querySelectorAll('.section').forEach(s=>obs.observe(s));

</script>
<script src="assets/site-dynamic.js" defer></script>
</body>
</html>
