<?php
declare(strict_types=1);
$errors = [
    400 => ['Bad request', 'The request could not be understood. Check the address and try again.'],
    401 => ['Sign-in required', 'You need permission to access this page.'],
    403 => ['Access denied', 'You do not have permission to view this page.'],
    404 => ['Page not found', 'The page may have moved, or the address may be incorrect.'],
    405 => ['Method not allowed', 'This request method is not available for this page.'],
    408 => ['Request timed out', 'The server took too long to receive your request. Please try again.'],
    410 => ['Page no longer available', 'This page has been removed and is no longer available.'],
    413 => ['Request too large', 'The submitted file or request is larger than this server allows.'],
    429 => ['Too many requests', 'Please wait a moment before trying again.'],
    500 => ['Something went wrong', 'The server ran into an unexpected problem. Please try again later.'],
    501 => ['Not supported', 'The server does not support the requested operation.'],
    502 => ['Temporary connection problem', 'The server received an invalid response from an upstream service.'],
    503 => ['Service temporarily unavailable', 'The site is temporarily unavailable. Please try again soon.'],
    504 => ['Gateway timed out', 'An upstream service took too long to respond. Please try again later.'],
];
$code = (int)($_GET['code'] ?? $_SERVER['REDIRECT_STATUS'] ?? 404);
if (!isset($errors[$code])) $code = 404;
http_response_code($code);
[$title, $message] = $errors[$code];
$script = str_replace('\\', '/', (string)($_SERVER['SCRIPT_NAME'] ?? '/errors/index.php'));
$basePath = rtrim(dirname(dirname($script)), '/.');
$home = ($basePath === '' ? '' : $basePath) . '/';
?><!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex,nofollow">
  <meta name="theme-color" content="#100b20">
  <title><?= htmlspecialchars((string)$code . ' · ' . $title, ENT_QUOTES, 'UTF-8') ?> | Nasirium</title>
  <style>
    *{box-sizing:border-box}
    :root{color-scheme:dark;font-synthesis:none}
    body{position:relative;isolation:isolate;display:grid;place-items:center;min-height:100svh;margin:0;overflow-x:hidden;overflow-y:auto;padding:18px;background:#090c1b;color:#f5f2ff;font:16px/1.6 "Segoe UI",Arial,sans-serif}
    body::before,body::after{position:fixed;z-index:-1;content:"";pointer-events:none}
    body::before{inset:-35%;background:radial-gradient(ellipse at 30% 30%,rgba(128,83,220,.25),transparent 38%),radial-gradient(ellipse at 75% 70%,rgba(42,151,174,.15),transparent 38%);animation:ambient-drift 18s ease-in-out infinite alternate}
    body::after{inset:0;opacity:.26;background-image:radial-gradient(1px 1px at 14% 24%,#fff 55%,transparent 100%),radial-gradient(1px 1px at 82% 16%,#fff 55%,transparent 100%),radial-gradient(1.5px 1.5px at 70% 82%,#fff 55%,transparent 100%),radial-gradient(1px 1px at 24% 77%,#fff 55%,transparent 100%),radial-gradient(1px 1px at 91% 58%,#fff 55%,transparent 100%);background-size:320px 260px;animation:star-drift 36s linear infinite}
    .error-card{position:relative;width:min(100%,540px);padding:clamp(22px,4vw,36px);overflow:hidden;border:1px solid rgba(224,213,255,.16);border-radius:26px;background:linear-gradient(145deg,rgba(31,32,62,.82),rgba(14,22,43,.84));box-shadow:0 28px 74px rgba(0,0,0,.46),inset 0 1px rgba(255,255,255,.09);text-align:center;backdrop-filter:blur(20px);animation:card-enter .75s cubic-bezier(.2,.8,.2,1) both}
    .error-card::before{position:absolute;inset:0 12% auto;height:1px;background:linear-gradient(90deg,transparent,rgba(218,196,255,.7),transparent);content:""}
    .brand{display:inline-flex;align-items:center;gap:10px;margin:0 0 6px;color:#f8e6b5;font-size:.7rem;font-weight:800;letter-spacing:.19em;text-decoration:none;text-transform:uppercase}
    .brand-mark{display:grid;width:30px;height:30px;place-items:center;border:1px solid rgba(244,200,121,.55);border-radius:10px;background:linear-gradient(145deg,#aa75f5,#6754c8);box-shadow:0 5px 20px rgba(151,102,228,.3);color:#fff;font-size:.9rem;letter-spacing:0}
    .brand:hover .brand-mark{transform:rotate(-8deg) scale(1.07)}
    .illustration{position:relative;width:min(100%,220px);height:120px;margin:6px auto 0;perspective:700px;animation:float 5s ease-in-out infinite}
    .planet-glow{position:absolute;top:25px;left:50%;width:94px;height:94px;border-radius:50%;background:radial-gradient(circle at 35% 30%,#ffe5aa 0,#d6a8ff 15%,#8d68e3 43%,#4c4595 70%,#272d65 100%);box-shadow:inset -16px -14px 28px rgba(13,17,49,.55),0 0 55px rgba(168,121,250,.39),0 0 105px rgba(112,126,242,.15);transform:translateX(-50%);animation:planet-glow 4s ease-in-out infinite alternate}
    .planet-glow::after{position:absolute;inset:14px;border:1px solid rgba(255,255,255,.25);border-radius:50%;content:""}
    .orbit{position:absolute;top:47px;left:50%;width:220px;height:76px;border:1px solid rgba(218,203,255,.43);border-radius:50%;transform:translateX(-50%) rotate(-16deg) rotateX(58deg)}
    .orbit.second{top:53px;width:194px;height:92px;border-color:rgba(106,221,231,.35);transform:translateX(-50%) rotate(34deg) rotateX(60deg)}
    .satellite{position:absolute;top:37px;left:calc(50% + 91px);width:11px;height:11px;border:2px solid #fff4d6;border-radius:50%;background:#ffc975;box-shadow:0 0 16px #ffc975;animation:satellite 8s linear infinite;transform-origin:-91px 38px}
    .spark{position:absolute;width:5px;height:5px;border-radius:50%;background:#fff2d3;box-shadow:0 0 13px 3px rgba(255,218,148,.55);animation:twinkle 2.2s ease-in-out infinite alternate}
    .spark.one{top:28px;left:17%;animation-delay:.25s}.spark.two{top:91px;right:13%;width:4px;height:4px;animation-delay:1s}.spark.three{top:118px;left:27%;width:3px;height:3px;animation-delay:.7s}
    .code{margin:0;background:linear-gradient(110deg,#fff5d9 4%,#d7b5ff 42%,#9ae5ea 78%,#fff5d9 100%);background-size:220% auto;-webkit-background-clip:text;background-clip:text;color:transparent;font-size:clamp(4rem,18vw,6.6rem);font-weight:850;letter-spacing:-.085em;line-height:.9;text-shadow:0 16px 55px rgba(149,115,230,.11);animation:code-shimmer 8s linear infinite}
    h1{margin:13px 0 6px;font-family:Georgia,"Times New Roman",serif;font-size:clamp(1.35rem,5vw,1.9rem);font-weight:600;letter-spacing:-.02em}
    .message{max-width:370px;margin:0 auto 20px;color:rgba(236,235,250,.71);font-size:.9rem}
    .actions{display:flex;justify-content:center;gap:12px;flex-wrap:wrap}
    .button{display:inline-flex;align-items:center;justify-content:center;gap:9px;min-height:48px;padding:0 20px;border:1px solid rgba(255,255,255,.16);border-radius:999px;background:linear-gradient(135deg,#8864df,#6157bc);box-shadow:0 9px 24px rgba(75,60,158,.3),inset 0 1px rgba(255,255,255,.2);color:#fff;text-decoration:none;font-size:.82rem;font-weight:750;transition:transform .22s,filter .22s,box-shadow .22s}
    .button:hover{transform:translateY(-3px);filter:brightness(1.1);box-shadow:0 14px 30px rgba(75,60,158,.4),inset 0 1px rgba(255,255,255,.24)}
    .button:focus-visible,.brand:focus-visible{outline:2px solid #f4dca8;outline-offset:4px}
    .button.secondary{background:rgba(255,255,255,.055);box-shadow:inset 0 1px rgba(255,255,255,.09)}
    .footnote{margin:16px 0 0;color:rgba(229,226,245,.38);font-size:.67rem;letter-spacing:.04em}
    @keyframes card-enter{from{opacity:0;transform:translateY(18px) scale(.985)}to{opacity:1;transform:translateY(0) scale(1)}}
    @keyframes float{0%,100%{transform:translateY(0) rotateX(0)}50%{transform:translateY(-7px) rotateX(2deg)}}
    @keyframes satellite{to{transform:rotate(360deg)}}
    @keyframes twinkle{from{opacity:.3;transform:scale(.65)}to{opacity:1;transform:scale(1.3)}}
    @keyframes planet-glow{from{filter:hue-rotate(-7deg);box-shadow:inset -16px -14px 28px rgba(13,17,49,.55),0 0 42px rgba(168,121,250,.3)}to{filter:hue-rotate(9deg);box-shadow:inset -16px -14px 28px rgba(13,17,49,.55),0 0 62px rgba(168,121,250,.48)}}
    @keyframes code-shimmer{to{background-position:220% center}}
    @keyframes ambient-drift{to{transform:translate3d(4%,-3%,0) scale(1.06)}}
    @keyframes star-drift{to{background-position:0 260px}}
    @media(max-width:480px){body{min-height:100dvh;padding:12px}.error-card{padding:20px 17px;border-radius:22px}.illustration{height:96px;width:190px;margin:2px auto 0}.planet-glow{top:16px;width:78px;height:78px}.orbit{top:31px;width:190px;height:64px}.orbit.second{top:36px;width:168px;height:76px}.satellite{top:24px;left:calc(50% + 78px);transform-origin:-78px 31px}.message{font-size:.84rem;margin-bottom:16px}.actions{display:grid;grid-template-columns:1fr;gap:9px}.button{width:100%;min-height:44px}.footnote{margin-top:13px}}
    @media(prefers-reduced-motion:reduce){*,*::before,*::after{scroll-behavior:auto!important;animation-duration:.01ms!important;animation-iteration-count:1!important;transition-duration:.01ms!important}}
  </style>
</head>
<body>
  <main class="error-card">
    <a class="brand" href="<?= htmlspecialchars($home, ENT_QUOTES, 'UTF-8') ?>"><span class="brand-mark" aria-hidden="true">N</span><span>Nasirium · Marriage Biodata</span></a>
    <div class="illustration" aria-hidden="true"><span class="planet-glow"></span><span class="orbit"></span><span class="orbit second"></span><span class="satellite"></span><i class="spark one"></i><i class="spark two"></i><i class="spark three"></i></div>
    <p class="code" aria-label="Error <?= (int)$code ?>"><?= (int)$code ?></p>
    <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
    <p class="message"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="actions"><a class="button" href="<?= htmlspecialchars($home, ENT_QUOTES, 'UTF-8') ?>"><span aria-hidden="true">⌂</span> Visit the home page</a><button class="button secondary" type="button" onclick="history.back()">Go back</button></div>
    <p class="footnote">A little detour. Your next step is just one click away.</p>
  </main>
</body>
</html>
