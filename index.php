<?php
declare(strict_types=1);

$year = date('Y');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101413">
    <meta name="description" content="Veltroq Digital is getting ready. Thoughtful digital experiences are on the way.">
    <title>Veltroq Digital — Coming Soon</title>
    <style>
        :root {
            color-scheme: dark;
            --ink: #f4f5f0;
            --muted: #a7b0aa;
            --accent: #c1f36b;
            --bg: #101413;
        }

        * { box-sizing: border-box; }

        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            overflow: hidden;
            color: var(--ink);
            background:
                radial-gradient(ellipse at 72% 42%, rgba(193, 243, 107, .10), transparent 34rem),
                var(--bg);
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        body::before {
            position: fixed;
            inset: 0;
            z-index: -1;
            background-image: linear-gradient(rgba(255,255,255,.025) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.025) 1px, transparent 1px);
            background-size: 64px 64px;
            mask-image: linear-gradient(to bottom, black, transparent 85%);
            content: "";
        }

        main {
            width: min(100% - 3rem, 1100px);
            padding: clamp(2rem, 8vw, 6.5rem) 0;
        }

        .topline, footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .brand {
            display: inline-flex;
            align-items: center;
            gap: .75rem;
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .mark {
            display: grid;
            width: 2rem;
            aspect-ratio: 1;
            place-items: center;
            border: 1px solid rgba(193, 243, 107, .55);
            border-radius: 50%;
            color: var(--accent);
            font-size: .85rem;
        }

        .status {
            display: inline-flex;
            align-items: center;
            gap: .55rem;
            color: var(--muted);
            font-size: .75rem;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .status::before {
            width: .45rem;
            aspect-ratio: 1;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 14px var(--accent);
            content: "";
        }

        .hero { max-width: 850px; margin: clamp(5rem, 13vh, 9rem) 0 clamp(4rem, 10vh, 7rem); }

        .eyebrow {
            margin: 0 0 1.4rem;
            color: var(--accent);
            font-size: .78rem;
            font-weight: 650;
            letter-spacing: .2em;
            text-transform: uppercase;
        }

        h1 {
            margin: 0;
            font-size: clamp(3.4rem, 9vw, 7.6rem);
            font-weight: 570;
            letter-spacing: -.075em;
            line-height: .98;
        }

        h1 span { color: var(--accent); }

        .intro {
            max-width: 34rem;
            margin: 1.8rem 0 0;
            color: var(--muted);
            font-size: clamp(1rem, 2vw, 1.18rem);
            line-height: 1.75;
        }

        footer {
            padding-top: 1.35rem;
            border-top: 1px solid rgba(255,255,255,.13);
            color: var(--muted);
            font-size: .78rem;
        }

        footer p { margin: 0; }
        footer .location { color: var(--ink); letter-spacing: .08em; text-transform: uppercase; }

        @media (max-width: 520px) {
            main { width: min(100% - 2rem, 1100px); }
            .status { font-size: .65rem; }
            footer { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <main>
        <div class="topline">
            <div class="brand"><span class="mark" aria-hidden="true">V</span> Veltroq Digital</div>
            <div class="status">A new digital chapter is loading</div>
        </div>

        <section class="hero" aria-labelledby="headline">
            <p class="eyebrow">Something good is taking shape</p>
            <h1 id="headline">We’re making<br>room for <span>what’s next.</span></h1>
            <p class="intro">Veltroq Digital is getting ready to launch. We’re crafting thoughtful digital experiences, and we can’t wait to share what’s coming.</p>
        </section>

        <footer>
            <p>More soon. Stay curious.</p>
            <p class="location">© <?= $year ?> Veltroq Digital</p>
        </footer>
    </main>
</body>
</html>
