<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="UTF-8">
  <title>404 – Seite nicht gefunden | SDL Gebäudeservice</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      background: radial-gradient(ellipse at 60% 30%, #eaf5ff 60%, #c3e6e4 100%);
      color: #123962;
      font-family: 'Segoe UI', Arial, sans-serif;
      margin: 0; padding: 0;
      min-height: 100vh;
      display: flex; align-items: center; justify-content: center;
    }
    @keyframes bg-fade {
      from { filter: blur(8px) brightness(0.7);}
      to { filter: none;}
    }
    .sdl-404-box {
      background: rgba(255,255,255,0.97);
      padding: 42px 32px 34px 32px;
      border-radius: 22px;
      box-shadow: 0 9px 40px #2667b06c, 0 0 0 6px #fff;
      max-width: 430px; width: 98vw;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .sdl-404-glow {
      content: '';
      display: block;
      position: absolute;
      top: -60px; left: -60px;
      width: 160px; height: 160px;
      background: radial-gradient(circle, #70d5fa55 40%, transparent 85%);
      filter: blur(15px);
      z-index: 0;
      pointer-events: none;
      animation: glowmove 4s linear infinite alternate;
    }
    @keyframes glowmove {
      0% { left: -60px; top: -60px;}
      100% { left: 65%; top: 45%;}
    }
    .sdl-404-iconset {
      margin-bottom: 7px;
      display: flex;
      justify-content: center;
      gap: 17px;
      font-size: 2.6em;
      filter: drop-shadow(0 3px 12px #8ee0d7a0);
      z-index: 1;
    }
    .sdl-404-anim {
      display: inline-block;
      animation: icon-jump 1.7s ease-in-out infinite;
    }
    .sdl-404-anim2 { animation-delay: 0.3s; }
    .sdl-404-anim3 { animation-delay: 0.7s; }
    @keyframes icon-jump {
      0%, 100% { transform: translateY(0);}
      25% { transform: translateY(-14px) scale(1.14);}
      60% { transform: translateY(3px) scale(1.05);}
    }
    .sdl-404-box h1 {
      font-size: 4.1em;
      margin: 0 0 10px 0;
      color: #e32636;
      letter-spacing: 3px;
      font-family: 'Montserrat', Arial, sans-serif;
      text-shadow: 0 4px 18px #1e5bc02d, 0 1px 0 #fff;
      z-index: 1;
      position: relative;
    }
    .sdl-404-box h2 {
      font-size: 1.5em;
      margin-bottom: 17px;
      color: #19497b;
      text-shadow: 0 1px 0 #fff8, 0 2px 10px #aad;
      font-weight: 700;
    }
    .sdl-404-msg {
      font-size: 1.17em;
      margin: 10px 0 30px 0;
      color: #42627b;
      text-shadow: 0 1px 0 #fff, 0 2px 12px #cde7ff42;
    }
    .sdl-404-btns {
      margin-top: 15px;
      z-index: 2;
      position: relative;
    }
    .sdl-404-btns a {
      display: inline-block;
      background: linear-gradient(90deg, #2264f2 0%, #31d099 100%);
      color: #fff;
      text-decoration: none;
      font-weight: 700;
      padding: 10px 32px;
      border-radius: 8px;
      margin: 0 10px 7px 10px;
      box-shadow: 0 3px 16px #2ea7d277;
      font-size: 1.1em;
      border: none;
      transition: background .18s, transform .12s;
      letter-spacing: 1px;
    }
    .sdl-404-btns a:hover {
      background: linear-gradient(90deg,#1784b6 0%, #32c466 100%);
      transform: scale(1.06) translateY(-1px);
    }
    .sdl-404-service {
      font-size: 1.06em;
      margin-top: 38px;
      background: linear-gradient(90deg,#e7f5fa 50%,#f9fcf5 100%);
      color: #36787a;
      border-radius: 9px;
      padding: 13px 19px 13px 17px;
      box-shadow: 0 1px 6px #e7eeff82;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 13px;
      font-weight: 500;
    }
    .sdl-404-service .emoji {
      font-size: 1.2em;
      margin-right: 4px;
      animation: icon-jump 2.1s cubic-bezier(.7, .05, .6, .7) infinite;
    }
    @media (max-width: 510px) {
      .sdl-404-box { padding: 13vw 2vw; }
      .sdl-404-box h1 { font-size: 2.3em;}
      .sdl-404-iconset { font-size: 1.3em;}
      .sdl-404-btns a { font-size:1em; padding: 8px 12vw; }
    }
  </style>
</head>
<body>
  <div class="sdl-404-box">
    <div class="sdl-404-glow"></div>
    <div class="sdl-404-iconset">
      <span class="sdl-404-anim"  title="Reinigung">🧹</span>
      <span class="sdl-404-anim sdl-404-anim2" title="Grünpflege">🌳</span>
      <span class="sdl-404-anim sdl-404-anim3" title="Hauswart">🏢</span>
      <span class="sdl-404-anim"  title="Handwerk">🔧</span>
    </div>
    <h1>404</h1>
    <h2>Seite nicht gefunden</h2>
    <div class="sdl-404-msg">
      Ups! Hier fegen wir gerade nochmal drüber.<br>
      Die gewünschte Seite gibt’s leider nicht.<br>
      Aber bei SDL Gebäudeservice bleibt alles andere<br>
      blitzblank, grün und bestens betreut!
    </div>
    <div class="sdl-404-btns">
      <a href="javascript:history.back()">Zurück</a>
      <a href="/">Zur Startseite</a>
    </div>
    <div class="sdl-404-service">
      <span class="emoji">✨</span>
      Für Gebäudereinigung, Grünpflege, Hauswartung und Handwerksarbeiten – <b>Ihr starker Servicepartner!</b>
    </div>
  </div>
</body>
</html>
