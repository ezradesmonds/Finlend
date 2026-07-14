<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinLend - Pengajuan Kredit</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        * { margin: 0; }

        :root {
            color-scheme: dark;
            --bg: #05070b;
            --panel: rgba(12, 17, 27, .82);
            --panel-strong: rgba(16, 23, 36, .94);
            --line: rgba(148, 163, 184, .18);
            --line-strong: rgba(226, 232, 240, .28);
            --ink: #f8fafc;
            --muted: #a5b4c8;
            --soft: #64748b;
            --accent: #38bdf8;
            --accent-strong: #7dd3fc;
            --success: #34d399;
            --warning: #f59e0b;
            --danger: #fb7185;
            --radius: 14px;
            --radius-sm: 10px;
            --shadow: 0 26px 80px rgba(0, 0, 0, .36);
            --ease: cubic-bezier(.19, 1, .22, 1);
        }

        html { scroll-behavior: smooth; }
        body {
            min-height: 100dvh;
            font-family: Manrope, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background:
                radial-gradient(circle at 12% 8%, rgba(56, 189, 248, .18), transparent 30rem),
                radial-gradient(circle at 85% 20%, rgba(52, 211, 153, .14), transparent 26rem),
                linear-gradient(135deg, #05070b 0%, #0b1020 48%, #06080d 100%);
            color: var(--ink);
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            z-index: -3;
            opacity: .22;
            background-image:
                linear-gradient(rgba(255,255,255,.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.04) 1px, transparent 1px);
            background-size: 58px 58px;
            mask-image: radial-gradient(circle at center, black, transparent 76%);
        }

        #finlend-scene {
            position: fixed;
            inset: 0;
            z-index: -2;
            width: 100%;
            height: 100%;
            opacity: .68;
            pointer-events: none;
        }

        .shell {
            width: min(1180px, calc(100% - 40px));
            margin: 0 auto;
            padding: 22px 0 72px;
        }

        nav {
            position: sticky;
            top: 14px;
            z-index: 20;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 64px;
            padding: 10px 12px 10px 18px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(8, 12, 20, .72);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow: 0 18px 60px rgba(0, 0, 0, .24);
        }

        .brand { display: flex; align-items: center; gap: 12px; text-decoration: none; color: var(--ink); }
        .mark {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(125, 211, 252, .5);
            border-radius: 12px;
            background:
                linear-gradient(145deg, rgba(125, 211, 252, .22), rgba(52, 211, 153, .08)),
                rgba(255,255,255,.04);
            color: var(--accent-strong);
            font-weight: 800;
            letter-spacing: -.03em;
        }
        .brand-copy strong { display: block; font-size: .98rem; letter-spacing: -.02em; }
        .brand-copy span { display: block; margin-top: 1px; color: var(--muted); font-size: .72rem; }
        .nav-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(56, 189, 248, .28);
            border-radius: 999px;
            padding: 9px 13px;
            color: var(--accent-strong);
            background: rgba(56, 189, 248, .08);
            font-size: .76rem;
            font-weight: 700;
        }
        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background: var(--success);
            box-shadow: 0 0 18px rgba(52, 211, 153, .8);
        }

        .hero {
            display: grid;
            grid-template-columns: minmax(0, 1.1fr) 360px;
            gap: 28px;
            align-items: end;
            padding: 70px 0 28px;
        }
        .hero h1 {
            max-width: 760px;
            font-size: clamp(2.8rem, 6vw, 5.8rem);
            line-height: .96;
            letter-spacing: -.035em;
            text-wrap: balance;
        }
        .hero p {
            max-width: 58ch;
            margin-top: 22px;
            color: var(--muted);
            font-size: 1.02rem;
            line-height: 1.75;
        }
        .hero-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 18px;
            color: var(--accent-strong);
            font-size: .78rem;
            font-weight: 800;
        }
        .kicker-line {
            width: 36px;
            height: 1px;
            background: linear-gradient(90deg, var(--accent), transparent);
        }
        .hero-panel {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 20px;
            background: rgba(12, 17, 27, .58);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .hero-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mx, 60%) var(--my, 20%), rgba(56, 189, 248, .28), transparent 34%);
            opacity: .9;
            pointer-events: none;
        }
        .metric-stack { position: relative; display: grid; gap: 14px; }
        .metric-mini {
            border: 1px solid rgba(226, 232, 240, .14);
            border-radius: var(--radius-sm);
            padding: 14px;
            background: rgba(255,255,255,.04);
        }
        .metric-mini span { display: block; color: var(--muted); font-size: .72rem; font-weight: 700; }
        .metric-mini strong { display: block; margin-top: 5px; font-size: 1.38rem; letter-spacing: -.03em; }

        .progress-bar-wrap {
            position: sticky;
            top: 92px;
            z-index: 15;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: rgba(8, 12, 20, .68);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 16px;
            margin-bottom: 18px;
        }
        .steps {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
            position: relative;
        }
        .step-track {
            position: absolute;
            left: 7%;
            right: 7%;
            top: 16px;
            height: 1px;
            background: rgba(148, 163, 184, .22);
            z-index: 0;
        }
        .step-track-fill {
            height: 100%;
            width: 0%;
            border-radius: 99px;
            background: linear-gradient(90deg, var(--accent), var(--success));
            transition: width .55s var(--ease);
        }
        .step-item {
            position: relative;
            z-index: 1;
            display: grid;
            justify-items: center;
            gap: 8px;
        }
        .step-dot {
            width: 32px;
            height: 32px;
            display: grid;
            place-items: center;
            border: 1px solid rgba(148, 163, 184, .24);
            border-radius: 999px;
            background: #0b1220;
            color: var(--soft);
            font-size: .72rem;
            font-weight: 800;
            transition: .28s var(--ease);
        }
        .step-dot.active {
            color: #03111d;
            border-color: var(--accent-strong);
            background: var(--accent-strong);
            box-shadow: 0 0 0 6px rgba(56, 189, 248, .12);
        }
        .step-dot.done {
            color: #04140f;
            border-color: var(--success);
            background: var(--success);
        }
        .step-dot.done::after { content: "OK"; font-size: .58rem; letter-spacing: -.01em; }
        .step-dot.done span { display: none; }
        .step-name {
            color: var(--soft);
            font-size: .72rem;
            font-weight: 800;
        }
        .step-name.active { color: var(--accent-strong); }
        .step-name.done { color: var(--success); }

        .experience {
            display: grid;
            grid-template-columns: 280px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
        }
        .aside {
            position: sticky;
            top: 190px;
            display: grid;
            gap: 14px;
        }
        .aside-card {
            border: 1px solid var(--line);
            border-radius: 18px;
            padding: 18px;
            background: rgba(12, 17, 27, .58);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
        }
        .aside-card h3 { font-size: .92rem; letter-spacing: -.02em; }
        .aside-card p { margin-top: 8px; color: var(--muted); font-size: .8rem; line-height: 1.6; }
        .signal-list { display: grid; gap: 10px; margin-top: 15px; }
        .signal {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 0;
            border-top: 1px solid rgba(148, 163, 184, .14);
            color: var(--muted);
            font-size: .78rem;
        }
        .signal strong { color: var(--ink); }

        form { min-width: 0; }
        .step-panel { display: none; }
        .step-panel.active { display: block; animation: panelIn .5s var(--ease) both; }
        @keyframes panelIn {
            from { opacity: 0; transform: translateY(12px) scale(.992); filter: blur(6px); }
            to { opacity: 1; transform: none; filter: blur(0); }
        }
        .card {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--panel);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow: var(--shadow);
        }
        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 0%), rgba(56, 189, 248, .16), transparent 30%);
            pointer-events: none;
        }
        .card-head {
            position: relative;
            padding: 24px 26px 18px;
            border-bottom: 1px solid rgba(148, 163, 184, .14);
        }
        .card-head h2 { font-size: 1.25rem; letter-spacing: -.03em; }
        .card-head p { max-width: 58ch; margin-top: 6px; color: var(--muted); font-size: .9rem; line-height: 1.55; }
        .card-body {
            position: relative;
            padding: 24px 26px;
        }
        .g2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 17px; }
        .span2 { grid-column: span 2; }
        .field { display: grid; gap: 8px; min-width: 0; }
        .field label {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #dbe7f5;
            font-size: .78rem;
            font-weight: 800;
        }
        .field input,
        .field select {
            width: 100%;
            min-height: 46px;
            border: 1px solid rgba(148, 163, 184, .24);
            border-radius: var(--radius-sm);
            padding: 0 13px;
            color: var(--ink);
            background: rgba(4, 8, 15, .58);
            outline: none;
            font: inherit;
            font-size: .9rem;
            transition: border-color .2s var(--ease), background .2s var(--ease), box-shadow .2s var(--ease), transform .2s var(--ease);
        }
        .field select {
            appearance: none;
            background-image:
                linear-gradient(45deg, transparent 50%, var(--muted) 50%),
                linear-gradient(135deg, var(--muted) 50%, transparent 50%);
            background-position:
                calc(100% - 18px) 20px,
                calc(100% - 13px) 20px;
            background-size: 5px 5px, 5px 5px;
            background-repeat: no-repeat;
            padding-right: 36px;
        }
        .field input::placeholder { color: #8da0b8; opacity: 1; }
        .field input:hover,
        .field select:hover { border-color: rgba(125, 211, 252, .45); background-color: rgba(7, 13, 24, .76); }
        .field input:focus,
        .field select:focus {
            border-color: var(--accent-strong);
            box-shadow: 0 0 0 4px rgba(56, 189, 248, .12);
        }
        .field .hint { color: var(--soft); font-size: .74rem; line-height: 1.45; }
        .input-wrap { position: relative; }
        .prefix {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-weight: 800;
            pointer-events: none;
        }
        .input-wrap input { padding-left: 34px; }
        .tip {
            position: relative;
            width: 16px;
            height: 16px;
            display: inline-grid;
            place-items: center;
            border: 1px solid rgba(148, 163, 184, .25);
            border-radius: 999px;
            color: var(--muted);
            font-size: .62rem;
            cursor: help;
        }
        .tip-text {
            display: none;
            position: absolute;
            left: 50%;
            bottom: calc(100% + 10px);
            width: 210px;
            transform: translateX(-50%);
            border: 1px solid var(--line);
            border-radius: var(--radius-sm);
            padding: 10px 12px;
            background: #0a1020;
            color: #dbe7f5;
            box-shadow: 0 16px 44px rgba(0,0,0,.36);
            font-size: .72rem;
            line-height: 1.45;
            z-index: 5;
        }
        .tip:hover .tip-text { display: block; }
        .radio-group { display: flex; flex-wrap: wrap; gap: 10px; }
        .rc input { position: absolute; opacity: 0; pointer-events: none; }
        .rc label {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(148, 163, 184, .22);
            border-radius: var(--radius-sm);
            padding: 10px 14px;
            color: #dbe7f5;
            background: rgba(4, 8, 15, .48);
            cursor: pointer;
            font-size: .86rem;
            font-weight: 800;
            transition: .22s var(--ease);
        }
        .rc input:checked + label {
            color: #03111d;
            border-color: var(--accent-strong);
            background: linear-gradient(135deg, var(--accent-strong), var(--success));
            box-shadow: 0 14px 36px rgba(56, 189, 248, .18);
        }
        .ic {
            display: inline-grid;
            place-items: center;
            width: 18px;
            height: 18px;
            border-radius: 6px;
            background: currentColor;
            color: transparent;
            opacity: .55;
        }
        .slider-field { display: grid; gap: 10px; }
        .slider-row { display: flex; align-items: center; gap: 14px; }
        input[type="range"] {
            flex: 1;
            height: 5px;
            accent-color: var(--accent-strong);
            cursor: pointer;
        }
        .slider-val {
            min-width: 56px;
            text-align: center;
            border: 1px solid rgba(125, 211, 252, .32);
            border-radius: 999px;
            padding: 5px 10px;
            color: var(--accent-strong);
            background: rgba(56, 189, 248, .08);
            font-size: .82rem;
            font-weight: 900;
        }
        .slider-marks { display: flex; justify-content: space-between; color: var(--soft); font-size: .72rem; }
        .nav-btns {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 18px 26px 24px;
            border-top: 1px solid rgba(148, 163, 184, .14);
        }
        button,
        .button-like {
            min-height: 44px;
            border-radius: var(--radius-sm);
            font: inherit;
            cursor: pointer;
            transition: transform .18s var(--ease), border-color .18s var(--ease), background .18s var(--ease), box-shadow .18s var(--ease);
        }
        button:active,
        .button-like:active { transform: translateY(1px) scale(.99); }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(148, 163, 184, .24);
            padding: 0 16px;
            color: #dbe7f5;
            background: rgba(255,255,255,.04);
            font-weight: 800;
        }
        .btn-back:hover { border-color: rgba(226, 232, 240, .38); background: rgba(255,255,255,.08); }
        .btn-next,
        .btn-submit {
            margin-left: auto;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            border: 0;
            padding: 0 19px;
            color: #03111d;
            background: linear-gradient(135deg, var(--accent-strong), var(--success));
            box-shadow: 0 18px 46px rgba(56, 189, 248, .18);
            font-weight: 900;
        }
        .btn-next:hover,
        .btn-submit:hover { box-shadow: 0 22px 58px rgba(56, 189, 248, .26); }
        .arrow { font-weight: 900; line-height: 1; }

        .sum-section { margin-bottom: 18px; }
        .sum-title {
            margin-bottom: 10px;
            color: var(--accent-strong);
            font-size: .76rem;
            font-weight: 900;
        }
        .sum-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
        .sum-item {
            border: 1px solid rgba(148, 163, 184, .15);
            border-radius: var(--radius-sm);
            padding: 12px 13px;
            background: rgba(255,255,255,.035);
        }
        .sum-item .sl { color: var(--soft); font-size: .72rem; font-weight: 800; }
        .sum-item .sv { margin-top: 4px; color: var(--ink); font-size: .9rem; font-weight: 900; }

        #loader {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(3, 7, 18, .72);
            backdrop-filter: blur(24px);
            -webkit-backdrop-filter: blur(24px);
        }
        #loader.show { display: flex; }
        .loader-card {
            width: min(420px, 100%);
            border: 1px solid rgba(125, 211, 252, .26);
            border-radius: 22px;
            padding: 28px;
            background: rgba(12, 17, 27, .86);
            box-shadow: var(--shadow);
        }
        .orb-loader {
            width: 78px;
            height: 78px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background:
                radial-gradient(circle at 35% 28%, #fff, transparent 12%),
                radial-gradient(circle at 38% 38%, var(--accent-strong), transparent 35%),
                radial-gradient(circle at 70% 70%, var(--success), transparent 38%),
                #07111f;
            box-shadow: 0 0 50px rgba(56, 189, 248, .32);
            animation: orbPulse 1.7s var(--ease) infinite alternate;
        }
        @keyframes orbPulse {
            from { transform: rotate(0deg) scale(.96); filter: saturate(1); }
            to { transform: rotate(22deg) scale(1.05); filter: saturate(1.35); }
        }
        .loader-title { text-align: center; font-size: 1.12rem; font-weight: 900; letter-spacing: -.02em; }
        .loader-sub { max-width: 34ch; margin: 8px auto 18px; text-align: center; color: var(--muted); font-size: .86rem; line-height: 1.6; }
        .loader-track {
            height: 5px;
            overflow: hidden;
            border-radius: 999px;
            background: rgba(148, 163, 184, .18);
        }
        .loader-fill {
            height: 100%;
            width: 0%;
            border-radius: inherit;
            background: linear-gradient(90deg, var(--accent-strong), var(--success));
            animation: loadFill 2.8s var(--ease) forwards;
        }
        @keyframes loadFill {
            0% { width: 0%; }
            45% { width: 58%; }
            74% { width: 82%; }
            100% { width: 100%; }
        }
        .loader-steps { display: grid; gap: 8px; margin-top: 16px; }
        .lstep { display: flex; align-items: center; gap: 9px; color: var(--soft); font-size: .78rem; font-weight: 800; }
        .lstep-dot { width: 7px; height: 7px; border-radius: 999px; background: rgba(148, 163, 184, .42); }
        .lstep.active { color: var(--ink); }
        .lstep.active .lstep-dot { background: var(--accent-strong); box-shadow: 0 0 16px rgba(56, 189, 248, .8); }
        .lstep.done { color: var(--success); }
        .lstep.done .lstep-dot { background: var(--success); }

        .premium-reveal { animation: revealUp .7s var(--ease) both; }
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }

        @media (max-width: 920px) {
            .shell { width: min(100% - 28px, 760px); }
            .hero { grid-template-columns: 1fr; padding-top: 48px; }
            .hero-panel { max-width: 520px; }
            .experience { grid-template-columns: 1fr; }
            .aside { position: static; grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .progress-bar-wrap { top: 90px; }
        }
        @media (max-width: 640px) {
            .shell { width: min(100% - 20px, 520px); padding-top: 10px; }
            nav { top: 10px; min-height: 58px; padding: 9px 10px; }
            .brand-copy span, .nav-badge { display: none; }
            .hero { padding: 38px 0 20px; }
            .hero h1 { font-size: 2.72rem; }
            .progress-bar-wrap { position: relative; top: auto; border-radius: 14px; padding: 12px; overflow: hidden; }
            .steps { min-width: 0; gap: 2px; }
            .step-dot { width: 30px; height: 30px; }
            .step-name { font-size: .62rem; }
            .step-track { left: 10%; right: 10%; }
            .aside { grid-template-columns: 1fr; }
            .g2, .sum-grid { grid-template-columns: 1fr; }
            .span2 { grid-column: span 1; }
            .card-head, .card-body, .nav-btns { padding-left: 18px; padding-right: 18px; }
            .nav-btns { flex-wrap: wrap; }
            .btn-next, .btn-submit, .btn-back { width: 100%; margin-left: 0; }
            .slider-marks { font-size: .66rem; }
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .001ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .001ms !important;
            }
            #finlend-scene { display: none; }
        }
    </style>
</head>
<body>
<canvas id="finlend-scene" aria-hidden="true"></canvas>

<div class="shell">
    <nav class="premium-reveal">
        <a class="brand" href="/">
            <div class="mark">FL</div>
            <div class="brand-copy">
                <strong>FinLend</strong>
                <span>AI credit intelligence</span>
            </div>
        </a>
        <span class="nav-badge"><span class="status-dot"></span> Live analysis ready</span>
    </nav>

    <section class="hero">
        <div class="premium-reveal">
            <div class="hero-kicker"><span class="kicker-line"></span> Model kredit dan fuzzy decision</div>
            <h1>Ajukan kredit dengan analisis risiko yang terasa premium.</h1>
            <p>Isi profil pemohon, kondisi finansial, detail pinjaman, dan jaminan. FinLend menggabungkan model risiko dengan aturan fuzzy untuk menghasilkan rekomendasi kredit.</p>
        </div>
        <aside class="hero-panel spotlight premium-reveal">
            <div class="metric-stack">
                <div class="metric-mini"><span>Pipeline</span><strong>ML + Fuzzy</strong></div>
                <div class="metric-mini"><span>Input aktif</span><strong>25 sinyal</strong></div>
                <div class="metric-mini"><span>Keputusan</span><strong>Limit & bunga</strong></div>
            </div>
        </aside>
    </section>

    <div class="progress-bar-wrap premium-reveal">
        <div class="steps">
            <div class="step-track"><div class="step-track-fill" id="trackFill" style="width:0%"></div></div>
            <div class="step-item"><div class="step-dot active" id="sd1"><span>1</span></div><div class="step-name active" id="sn1">Profil</div></div>
            <div class="step-item"><div class="step-dot" id="sd2"><span>2</span></div><div class="step-name" id="sn2">Keuangan</div></div>
            <div class="step-item"><div class="step-dot" id="sd3"><span>3</span></div><div class="step-name" id="sn3">Pinjaman</div></div>
            <div class="step-item"><div class="step-dot" id="sd4"><span>4</span></div><div class="step-name" id="sn4">Jaminan</div></div>
            <div class="step-item"><div class="step-dot" id="sd5"><span>5</span></div><div class="step-name" id="sn5">Review</div></div>
        </div>
    </div>

    <div id="loader">
        <div class="loader-card">
            <div class="orb-loader"></div>
            <div class="loader-title">Menganalisis data pemohon</div>
            <div class="loader-sub">AI engine sedang membaca profil risiko dan menyusun rekomendasi kredit.</div>
            <div class="loader-track"><div class="loader-fill"></div></div>
            <div class="loader-steps">
                <div class="lstep active" id="ls1"><div class="lstep-dot"></div> Validasi form</div>
                <div class="lstep" id="ls2"><div class="lstep-dot"></div> Prediksi risiko gagal bayar</div>
                <div class="lstep" id="ls3"><div class="lstep-dot"></div> Kalkulasi fuzzy logic</div>
                <div class="lstep" id="ls4"><div class="lstep-dot"></div> Menyiapkan hasil</div>
            </div>
        </div>
    </div>

    <main class="experience">
        <aside class="aside premium-reveal">
            <div class="aside-card">
                <h3>Analisis berlapis</h3>
                <p>Form ini menjaga struktur dataset asli, lalu menyalurkannya ke AI engine lewat endpoint Laravel.</p>
                <div class="signal-list">
                    <div class="signal"><span>Risk model</span><strong>Active</strong></div>
                    <div class="signal"><span>Fuzzy layer</span><strong>9 rules</strong></div>
                    <div class="signal"><span>Output</span><strong>2 metrics</strong></div>
                </div>
            </div>
            <div class="aside-card">
                <h3>Demo flow</h3>
                <p>Jalankan FastAPI di port 8000 dan Laravel untuk melihat hasil end-to-end.</p>
            </div>
        </aside>

        <form method="POST" action="<?php echo e(route('kredit.hitung')); ?>" id="mainForm">
            <?php echo csrf_field(); ?>

            <div class="step-panel active" id="step1">
                <div class="card spotlight">
                    <div class="card-head">
                        <h2>Data diri pemohon</h2>
                        <p>Profil dasar, skor kredit, dan riwayat awal untuk membaca konteks risiko.</p>
                    </div>
                    <div class="card-body g2">
                        <div class="field span2">
                            <label>Jenis Kelamin</label>
                            <div class="radio-group">
                                <div class="rc"><input type="radio" name="Gender" id="gF" value="Female" checked><label for="gF"><span class="ic"></span>Perempuan</label></div>
                                <div class="rc"><input type="radio" name="Gender" id="gM" value="Male"><label for="gM"><span class="ic"></span>Laki-laki</label></div>
                                <div class="rc"><input type="radio" name="Gender" id="gJ" value="Joint"><label for="gJ"><span class="ic"></span>Bersama</label></div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Usia <span class="tip">?<span class="tip-text">Usia pemohon dalam tahun.</span></span></label>
                            <input type="number" name="age" min="17" max="80" placeholder="Contoh: 32" required>
                        </div>
                        <div class="field">
                            <label>Wilayah Domisili</label>
                            <select name="Region">
                                <option value="south">Jawa & Bali</option>
                                <option value="North">Sumatera</option>
                                <option value="central">Kalimantan & Sulawesi</option>
                                <option value="North-East">Papua & Maluku</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label>Skor Kredit <span class="tip">?<span class="tip-text">Skor 500 sampai 900. Semakin tinggi semakin baik.</span></span></label>
                            <div class="slider-field">
                                <div class="slider-row">
                                    <input type="range" id="creditSlider" min="500" max="900" value="650" oninput="document.getElementById('creditVal').textContent=this.value;document.getElementById('Credit_Score').value=this.value">
                                    <div class="slider-val" id="creditVal">650</div>
                                </div>
                                <div class="slider-marks"><span>500 buruk</span><span>700 baik</span><span>900 sangat baik</span></div>
                            </div>
                            <input type="hidden" name="Credit_Score" id="Credit_Score" value="650">
                        </div>
                        <div class="field">
                            <label>Kelayakan Kredit</label>
                            <select name="Credit_Worthiness">
                                <option value="l1">Layak - riwayat baik</option>
                                <option value="l2">Kurang layak - ada masalah</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Biro Kredit Utama</label>
                            <select name="credit_type">
                                <option value="EXP">Experian (EXP)</option>
                                <option value="EQUI">Equifax (EQUI)</option>
                                <option value="CRIF">CRIF</option>
                                <option value="CIB">CIB</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label>Biro Kredit Co-Pemohon</label>
                            <select name="co-applicant_credit_type">
                                <option value="CIB">Tidak ada / CIB</option>
                                <option value="EXP">EXP (Experian)</option>
                            </select>
                        </div>
                    </div>
                    <div class="nav-btns">
                        <span></span>
                        <button type="button" class="btn-next" onclick="goTo(2)">Lanjut <span class="arrow">-></span></button>
                    </div>
                </div>
            </div>

            <div class="step-panel" id="step2">
                <div class="card spotlight">
                    <div class="card-head">
                        <h2>Informasi keuangan</h2>
                        <p>Pendapatan, tujuan penggunaan dana, dan status pengajuan awal.</p>
                    </div>
                    <div class="card-body g2">
                        <div class="field span2">
                            <label>Penghasilan Bersih / Bulan</label>
                            <div class="input-wrap">
                                <span class="prefix">Rp</span>
                                <input type="number" name="income" min="0" max="324000000" placeholder="Contoh: 12000000" required>
                            </div>
                            <span class="hint">Masukkan Rupiah. Sistem mengonversi ke USD untuk perhitungan model.</span>
                        </div>
                        <div class="field span2">
                            <label>Tujuan Penggunaan Dana</label>
                            <div class="radio-group">
                                <div class="rc"><input type="radio" name="business_or_commercial" id="bcP" value="nob/c" checked><label for="bcP"><span class="ic"></span>Pribadi</label></div>
                                <div class="rc"><input type="radio" name="business_or_commercial" id="bcB" value="b/c"><label for="bcB"><span class="ic"></span>Bisnis</label></div>
                            </div>
                        </div>
                        <div class="field">
                            <label>Kredit Aktif Lainnya</label>
                            <select name="open_credit">
                                <option value="nopc">Tidak ada</option>
                                <option value="opc">Ada kredit aktif lain</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Status Pre-Approval</label>
                            <select name="approv_in_adv">
                                <option value="nopre">Belum ada</option>
                                <option value="pre">Sudah pre-approved</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label>Cara Pengajuan</label>
                            <select name="submission_of_application">
                                <option value="not_inst">Walk-in / langsung</option>
                                <option value="to_inst">Online / digital</option>
                            </select>
                        </div>
                    </div>
                    <div class="nav-btns">
                        <button type="button" class="btn-back" onclick="goTo(1)"><span class="arrow"><-</span> Kembali</button>
                        <button type="button" class="btn-next" onclick="goTo(3)">Lanjut <span class="arrow">-></span></button>
                    </div>
                </div>
            </div>

            <div class="step-panel" id="step3">
                <div class="card spotlight">
                    <div class="card-head">
                        <h2>Detail pinjaman</h2>
                        <p>Nominal, tenor, tujuan, dan skema pembayaran yang akan dianalisis.</p>
                    </div>
                    <div class="card-body g2">
                        <div class="field span2">
                            <label>Jumlah Pinjaman</label>
                            <div class="input-wrap">
                                <span class="prefix">Rp</span>
                                <input type="number" name="loan_amount" min="1000000" placeholder="Contoh: 250000000" required>
                            </div>
                        </div>
                        <div class="field">
                            <label>Jenis Pinjaman</label>
                            <select name="loan_type">
                                <option value="type1">KPR / kredit properti</option>
                                <option value="type2">KTA / multiguna</option>
                                <option value="type3">Kredit usaha</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Tujuan Pinjaman</label>
                            <select name="loan_purpose">
                                <option value="p1">Pembelian properti</option>
                                <option value="p2">Renovasi rumah</option>
                                <option value="p3">Refinancing</option>
                                <option value="p4">Lainnya</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Tenor</label>
                            <select name="term">
                                <option value="60">5 tahun (60 bln)</option>
                                <option value="84">7 tahun (84 bln)</option>
                                <option value="120" selected>10 tahun (120 bln)</option>
                                <option value="180">15 tahun (180 bln)</option>
                                <option value="240">20 tahun (240 bln)</option>
                                <option value="360">30 tahun (360 bln)</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Kategori Pinjaman</label>
                            <select name="loan_limit">
                                <option value="cf">Conforming standar</option>
                                <option value="ncf">Non-conforming</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Amortisasi Negatif</label>
                            <select name="Neg_ammortization">
                                <option value="not_neg">Tidak ada</option>
                                <option value="neg_amm">Ada</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Skema Pembayaran Bunga</label>
                            <select name="interest_only">
                                <option value="not_int">Pokok + bunga</option>
                                <option value="int_only">Bunga saja di awal</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label>Pelunasan Sekaligus</label>
                            <select name="lump_sum_payment">
                                <option value="not_lpsm">Tidak ada</option>
                                <option value="lpsm">Ada rencana</option>
                            </select>
                        </div>
                    </div>
                    <div class="nav-btns">
                        <button type="button" class="btn-back" onclick="goTo(2)"><span class="arrow"><-</span> Kembali</button>
                        <button type="button" class="btn-next" onclick="goTo(4)">Lanjut <span class="arrow">-></span></button>
                    </div>
                </div>
            </div>

            <div class="step-panel" id="step4">
                <div class="card spotlight">
                    <div class="card-head">
                        <h2>Data properti dan jaminan</h2>
                        <p>Karakter aset yang menjadi agunan dalam simulasi kredit.</p>
                    </div>
                    <div class="card-body g2">
                        <div class="field">
                            <label>Tipe Properti</label>
                            <select name="construction_type">
                                <option value="sb">Siap huni / jadi</option>
                                <option value="mh">Dalam konstruksi</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Status Hunian</label>
                            <select name="occupancy_type">
                                <option value="pr">Dihuni sendiri</option>
                                <option value="sr">Disewakan</option>
                                <option value="ir">Properti investasi</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Jumlah Unit</label>
                            <select name="total_units">
                                <option value="1U">1 unit - rumah tunggal</option>
                                <option value="2U">2 unit - duplex</option>
                                <option value="3U">3 sampai 4 unit</option>
                                <option value="4U">Lebih dari 4 unit</option>
                            </select>
                        </div>
                        <div class="field">
                            <label>Jenis Agunan</label>
                            <select name="Secured_by">
                                <option value="home">Rumah / properti</option>
                                <option value="land">Tanah</option>
                            </select>
                        </div>
                        <div class="field span2">
                            <label>Tipe Jaminan Hukum</label>
                            <select name="Security_Type">
                                <option value="direct">Langsung - SHM / SHGB</option>
                                <option value="Indriect">Tidak langsung</option>
                            </select>
                        </div>
                    </div>
                    <div class="nav-btns">
                        <button type="button" class="btn-back" onclick="goTo(3)"><span class="arrow"><-</span> Kembali</button>
                        <button type="button" class="btn-next" onclick="buildSummary();goTo(5)">Review <span class="arrow">-></span></button>
                    </div>
                </div>
            </div>

            <div class="step-panel" id="step5">
                <div class="card spotlight">
                    <div class="card-head">
                        <h2>Ringkasan pengajuan</h2>
                        <p>Periksa ulang sebelum sistem membaca risiko dan menghitung rekomendasi.</p>
                    </div>
                    <div class="card-body" id="summaryBody"></div>
                    <div class="nav-btns">
                        <button type="button" class="btn-back" onclick="goTo(4)"><span class="arrow"><-</span> Ubah Data</button>
                        <button type="submit" class="btn-submit" onclick="showLoader()">Analisis Sekarang <span class="arrow">-></span></button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
    let cur = 1;
    const total = 5;

    function goTo(n) {
        document.getElementById('step' + cur).classList.remove('active');
        setDot(cur, n > cur ? 'done' : '');
        cur = n;
        document.getElementById('step' + cur).classList.add('active');
        setDot(cur, 'active');
        document.getElementById('trackFill').style.width = (((cur - 1) / (total - 1)) * 100) + '%';
        window.scrollTo({ top: document.querySelector('.progress-bar-wrap').offsetTop - 100, behavior: 'smooth' });
    }

    function setDot(n, state) {
        const dot = document.getElementById('sd' + n);
        const name = document.getElementById('sn' + n);
        dot.className = 'step-dot ' + state;
        name.className = 'step-name ' + state;
        dot.innerHTML = state === 'done' ? '' : '<span>' + n + '</span>';
    }

    function fmtVal(name, val) {
        const labels = {
            Gender: { Female:'Perempuan', Male:'Laki-laki', Joint:'Bersama' },
            Region: { south:'Jawa & Bali', North:'Sumatera', central:'Kalimantan & Sulawesi', 'North-East':'Papua & Maluku' },
            Credit_Worthiness: { l1:'Layak', l2:'Kurang Layak' },
            credit_type: { EXP:'Experian', EQUI:'Equifax', CRIF:'CRIF', CIB:'CIB' },
            'co-applicant_credit_type': { CIB:'Tidak ada / CIB', EXP:'EXP' },
            business_or_commercial: { 'nob/c':'Pribadi', 'b/c':'Bisnis' },
            open_credit: { nopc:'Tidak ada', opc:'Ada kredit aktif' },
            approv_in_adv: { nopre:'Belum', pre:'Sudah' },
            submission_of_application: { not_inst:'Walk-in', to_inst:'Online' },
            loan_limit: { cf:'Conforming', ncf:'Non-Conforming' },
            loan_type: { type1:'KPR / Properti', type2:'KTA / Multiguna', type3:'Kredit Usaha' },
            loan_purpose: { p1:'Pembelian Properti', p2:'Renovasi', p3:'Refinancing', p4:'Lainnya' },
            term: { 60:'5 tahun', 84:'7 tahun', 120:'10 tahun', 180:'15 tahun', 240:'20 tahun', 360:'30 tahun' },
            Neg_ammortization: { not_neg:'Tidak ada', neg_amm:'Ada' },
            interest_only: { not_int:'Pokok + Bunga', int_only:'Bunga saja' },
            lump_sum_payment: { not_lpsm:'Tidak ada', lpsm:'Ada rencana' },
            construction_type: { sb:'Siap huni', mh:'Konstruksi' },
            occupancy_type: { pr:'Dihuni sendiri', sr:'Disewakan', ir:'Investasi' },
            total_units: { '1U':'1 unit', '2U':'2 unit', '3U':'3 sampai 4 unit', '4U':'> 4 unit' },
            Secured_by: { home:'Rumah / Properti', land:'Tanah' },
            Security_Type: { direct:'Langsung (SHM/SHGB)', Indriect:'Tidak langsung' },
        };
        if (labels[name] && labels[name][val] !== undefined) return labels[name][val];
        if (['income','loan_amount'].includes(name)) return 'Rp ' + Number(val || 0).toLocaleString('id-ID');
        return val || '-';
    }

    function buildSummary() {
        const fd = new FormData(document.getElementById('mainForm'));
        const sections = [
            { title: 'Data Diri', fields: [
                {n:'Gender',label:'Jenis Kelamin'}, {n:'age',label:'Usia'}, {n:'Region',label:'Wilayah'},
                {n:'Credit_Score',label:'Skor Kredit'}, {n:'Credit_Worthiness',label:'Kelayakan'},
                {n:'credit_type',label:'Biro Kredit'}, {n:'co-applicant_credit_type',label:'Co-Pemohon'}
            ]},
            { title: 'Keuangan', fields: [
                {n:'income',label:'Penghasilan/Bulan'}, {n:'business_or_commercial',label:'Tujuan Dana'},
                {n:'open_credit',label:'Kredit Aktif'}, {n:'approv_in_adv',label:'Pre-Approval'},
                {n:'submission_of_application',label:'Cara Pengajuan'}
            ]},
            { title: 'Pinjaman', fields: [
                {n:'loan_amount',label:'Jumlah Pinjaman'}, {n:'loan_type',label:'Jenis'},
                {n:'loan_purpose',label:'Tujuan'}, {n:'term',label:'Tenor'},
                {n:'loan_limit',label:'Kategori'}, {n:'interest_only',label:'Skema Bayar'}
            ]},
            { title: 'Jaminan', fields: [
                {n:'construction_type',label:'Tipe Properti'}, {n:'occupancy_type',label:'Status Hunian'},
                {n:'total_units',label:'Jumlah Unit'}, {n:'Secured_by',label:'Agunan'},
                {n:'Security_Type',label:'Tipe Jaminan'}
            ]}
        ];
        let html = '';
        sections.forEach(section => {
            html += '<div class="sum-section"><div class="sum-title">' + section.title + '</div><div class="sum-grid">';
            section.fields.forEach(field => {
                html += '<div class="sum-item"><div class="sl">' + field.label + '</div><div class="sv">' + fmtVal(field.n, fd.get(field.n)) + '</div></div>';
            });
            html += '</div></div>';
        });
        document.getElementById('summaryBody').innerHTML = html;
    }

    function showLoader() {
        document.getElementById('loader').classList.add('show');
        const steps = [
            { id: 'ls1', delay: 0 },
            { id: 'ls2', delay: 650 },
            { id: 'ls3', delay: 1450 },
            { id: 'ls4', delay: 2250 }
        ];
        steps.forEach(({ id, delay }, i) => {
            setTimeout(() => {
                if (i > 0) document.getElementById(steps[i - 1].id).className = 'lstep done';
                document.getElementById(id).className = 'lstep active';
            }, delay);
        });
    }

    document.querySelectorAll('.spotlight').forEach((el) => {
        el.addEventListener('pointermove', (event) => {
            const rect = el.getBoundingClientRect();
            el.style.setProperty('--mx', ((event.clientX - rect.left) / rect.width * 100).toFixed(2) + '%');
            el.style.setProperty('--my', ((event.clientY - rect.top) / rect.height * 100).toFixed(2) + '%');
        });
    });

    (function initScene() {
        const canvas = document.getElementById('finlend-scene');
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (window.THREE && !prefersReduced) {
            const scene = new THREE.Scene();
            const camera = new THREE.PerspectiveCamera(58, window.innerWidth / window.innerHeight, .1, 1000);
            camera.position.z = 52;
            const renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: true });
            renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
            const count = 110;
            const positions = new Float32Array(count * 3);
            for (let i = 0; i < count; i++) {
                positions[i * 3] = (Math.random() - .5) * 92;
                positions[i * 3 + 1] = (Math.random() - .5) * 52;
                positions[i * 3 + 2] = (Math.random() - .5) * 42;
            }
            const geometry = new THREE.BufferGeometry();
            geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
            const points = new THREE.Points(
                geometry,
                new THREE.PointsMaterial({ color: 0x7dd3fc, size: .24, transparent: true, opacity: .72 })
            );
            scene.add(points);
            const glow = new THREE.Mesh(
                new THREE.IcosahedronGeometry(13, 2),
                new THREE.MeshBasicMaterial({ color: 0x38bdf8, wireframe: true, transparent: true, opacity: .055 })
            );
            glow.position.set(20, 2, -18);
            scene.add(glow);
            function resizeThree() {
                const w = window.innerWidth;
                const h = window.innerHeight;
                renderer.setSize(w, h, false);
                camera.aspect = w / h;
                camera.updateProjectionMatrix();
            }
            function animateThree(time) {
                points.rotation.y = time * .000045;
                points.rotation.x = Math.sin(time * .00018) * .08;
                glow.rotation.x = time * .00012;
                glow.rotation.y = time * .00016;
                renderer.render(scene, camera);
                requestAnimationFrame(animateThree);
            }
            window.addEventListener('resize', resizeThree, { passive: true });
            resizeThree();
            requestAnimationFrame(animateThree);
            return;
        }
        const ctx = canvas.getContext('2d');
        if (!ctx || prefersReduced) return;

        let w = 0;
        let h = 0;
        let points = [];
        function resize() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            w = window.innerWidth;
            h = window.innerHeight;
            canvas.width = Math.floor(w * dpr);
            canvas.height = Math.floor(h * dpr);
            canvas.style.width = w + 'px';
            canvas.style.height = h + 'px';
            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
            points = Array.from({ length: Math.min(90, Math.floor(w / 18)) }, (_, i) => ({
                x: Math.random() * w,
                y: Math.random() * h,
                z: Math.random() * 1 + .25,
                vx: (Math.random() - .5) * .28,
                vy: (Math.random() - .5) * .28,
                r: i % 7 === 0 ? 2.2 : 1.15
            }));
        }
        function draw(t) {
            ctx.clearRect(0, 0, w, h);
            const cx = w * .72 + Math.cos(t * .00024) * 80;
            const cy = h * .34 + Math.sin(t * .0002) * 54;
            const grad = ctx.createRadialGradient(cx, cy, 0, cx, cy, Math.max(w, h) * .48);
            grad.addColorStop(0, 'rgba(56,189,248,.16)');
            grad.addColorStop(.45, 'rgba(52,211,153,.06)');
            grad.addColorStop(1, 'rgba(0,0,0,0)');
            ctx.fillStyle = grad;
            ctx.fillRect(0, 0, w, h);

            points.forEach((p) => {
                p.x += p.vx * p.z;
                p.y += p.vy * p.z;
                if (p.x < -40) p.x = w + 40;
                if (p.x > w + 40) p.x = -40;
                if (p.y < -40) p.y = h + 40;
                if (p.y > h + 40) p.y = -40;
            });

            for (let i = 0; i < points.length; i++) {
                for (let j = i + 1; j < points.length; j++) {
                    const a = points[i];
                    const b = points[j];
                    const dx = a.x - b.x;
                    const dy = a.y - b.y;
                    const dist = Math.sqrt(dx * dx + dy * dy);
                    if (dist < 130) {
                        ctx.strokeStyle = 'rgba(125,211,252,' + ((130 - dist) / 130 * .18).toFixed(3) + ')';
                        ctx.lineWidth = .8;
                        ctx.beginPath();
                        ctx.moveTo(a.x, a.y);
                        ctx.lineTo(b.x, b.y);
                        ctx.stroke();
                    }
                }
            }
            points.forEach((p) => {
                ctx.fillStyle = p.r > 2 ? 'rgba(52,211,153,.72)' : 'rgba(125,211,252,.6)';
                ctx.beginPath();
                ctx.arc(p.x, p.y, p.r * p.z, 0, Math.PI * 2);
                ctx.fill();
            });
            requestAnimationFrame(draw);
        }
        window.addEventListener('resize', resize, { passive: true });
        resize();
        requestAnimationFrame(draw);
    })();
</script>
</body>
</html>
<?php /**PATH D:\Documents\Ezra\Programming\CODEX\AIML PROYEK\finlend-web\resources\views/kredit/form.blade.php ENDPATH**/ ?>