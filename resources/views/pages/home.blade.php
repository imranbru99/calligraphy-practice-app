<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Calligraphy Practice App</title>
<style>
    :root { --mark:#115e59; --paper:#f0fdfa; --ink:#134e4a; --muted:#5eead4; }
    * { box-sizing: border-box; }
    body { margin:0; background:var(--paper); color:var(--ink); font-family:Segoe UI, Helvetica, sans-serif; }
    a { color:var(--mark); }
    header, footer { padding:28px 7vw; }
    main { padding:12px 7vw 72px; }
    h1 { font-size: clamp(40px, 6vw, 76px); line-height:0.95; margin:0 0 12px; }
    .lede { font-size:20px; max-width:68ch; line-height:1.5; }
    .card { padding:22px; margin:14px 0; }
    .when { color:var(--mark); font-weight:700; letter-spacing:.04em; text-transform:uppercase; font-size:13px; }
    footer { border-top:1px solid color-mix(in srgb, var(--ink) 15%, transparent); color:var(--muted); }
    .card { display:grid; grid-template-columns:180px 1fr; gap:18px; background:white; border-radius:18px; } .place { font-size:28px; color:var(--mark); }</style>
</head>
<body>
<header>
<p class="when">East Asia · archive</p>
<strong>Calligraphy Practice App</strong>
<nav>
<a href="/">Desk</a> · <a href="/services">The records</a> · <a href="/about">Limits</a> · <a href="/knowledge">Sources</a> · <a href="/admin">Admin</a>
</nav>
</header>
<main>

<div>
<h1>Calligraphy Practice App</h1><p class="lede">Calligraphy Practice App is an East Asia desk. It keeps The four tools (Brush, ink, paper, stone, The brush tradition) beside Copy what you can read and Seal script is not regular script. These are not interchangeable with the next app in the list. Dates that follow the moon can move by a day, and a family rite stays with the family.</p><article class="card"><div class="place">The brush tradition</div><div><p class="when">Brush, ink, paper, stone</p><h2>The four tools</h2><p>Grind the ink. Copy a model. One character, correctly read, is the lesson.</p><p>Stop when the arm tires. A cramped hand teaches a bad line.</p><p class="when">Brush practice</p></div></article><article class="card"><div class="place">Chinese or Japanese</div><div><p class="when">A model sheet</p><h2>Copy what you can read</h2><p>A tattoo character you cannot read is how this app fails.</p><p>The lesson stores the character, the reading, and the meaning.</p><p class="when">Practice rule</p></div></article><article class="card"><div class="place">The tradition</div><div><p class="when">A style</p><h2>Seal script is not regular script</h2><p>Seal, clerical, regular, running, and cursive are different styles.</p><p>Name the style on the sheet.</p><p class="when">Calligraphy practice</p></div></article>
</div>
</main>
<footer>
<p>Dates that follow the moon, a local panchang, or a community announcement can move. Sacred or restricted knowledge is not written out here. Nothing on this desk is medical, legal, or religious advice.</p>
<p>Demo admin: admin@example.com / password.</p>
</footer>
</body>
</html>