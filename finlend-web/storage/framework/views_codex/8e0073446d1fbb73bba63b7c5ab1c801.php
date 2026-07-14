<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FinLend - Hasil Analisis</title>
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
                radial-gradient(circle at 14% 10%, rgba(56, 189, 248, .18), transparent 30rem),
                radial-gradient(circle at 86% 22%, rgba(52, 211, 153, .14), transparent 26rem),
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
            width: min(1040px, calc(100% - 40px));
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

        .container {
            display: grid;
            gap: 18px;
            padding-top: 56px;
        }
        .hero-result {
            position: relative;
            overflow: hidden;
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 22px;
            align-items: center;
            border: 1px solid var(--line);
            border-radius: 22px;
            padding: 30px;
            background: var(--panel);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow: var(--shadow);
        }
        .hero-result::before,
        .card::before,
        .error-wrap::before {
            content: "";
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at var(--mx, 50%) var(--my, 0%), rgba(56, 189, 248, .16), transparent 30%);
            pointer-events: none;
        }
        .result-kicker {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: var(--accent-strong);
            font-size: .78rem;
            font-weight: 900;
        }
        .result-kicker::before {
            content: "";
            width: 34px;
            height: 1px;
            background: linear-gradient(90deg, var(--accent), transparent);
        }
        .hero-result h1 {
            margin-top: 14px;
            font-size: clamp(2.25rem, 5vw, 4.6rem);
            line-height: .98;
            letter-spacing: -.035em;
            text-wrap: balance;
        }
        .hero-result p {
            max-width: 62ch;
            margin-top: 15px;
            color: var(--muted);
            font-size: .98rem;
            line-height: 1.72;
        }
        .status-pill {
            min-width: 150px;
            min-height: 54px;
            display: inline-grid;
            place-items: center;
            border-radius: 999px;
            color: #03111d;
            background: linear-gradient(135deg, var(--accent-strong), var(--success));
            box-shadow: 0 20px 54px rgba(56, 189, 248, .2);
            font-size: .82rem;
            font-weight: 900;
        }
        .status-pill.rejected {
            color: #19040b;
            background: linear-gradient(135deg, #fecdd3, var(--danger));
            box-shadow: 0 20px 54px rgba(251, 113, 133, .18);
        }

        .grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(280px, .95fr);
            gap: 18px;
            align-items: start;
        }
        .card,
        .error-wrap {
            position: relative;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: var(--panel);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            box-shadow: var(--shadow);
        }
        .card-head {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 20px 22px 16px;
            border-bottom: 1px solid rgba(148, 163, 184, .14);
        }
        .card-head h3 { font-size: 1rem; letter-spacing: -.025em; }
        .chip {
            display: inline-flex;
            align-items: center;
            border: 1px solid rgba(125, 211, 252, .28);
            border-radius: 999px;
            padding: 6px 10px;
            color: var(--accent-strong);
            background: rgba(56, 189, 248, .08);
            font-size: .68rem;
            font-weight: 900;
        }
        .card-body { position: relative; padding: 22px; }
        .gauge-section { display: grid; gap: 18px; }
        .gauge-top {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 18px;
            align-items: center;
        }
        .gauge-ring {
            --risk: 50;
            width: 156px;
            aspect-ratio: 1;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background:
                radial-gradient(circle at center, #0a1020 57%, transparent 58%),
                conic-gradient(var(--risk-color, var(--accent-strong)) calc(var(--risk) * 1%), rgba(148, 163, 184, .16) 0);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.07), 0 20px 54px rgba(0,0,0,.26);
        }
        .gauge-num {
            color: var(--ink);
            font-size: 2rem;
            line-height: 1;
            font-weight: 900;
            letter-spacing: -.04em;
        }
        .gauge-num span { font-size: .82rem; letter-spacing: 0; }
        .risk-copy h2 { font-size: 1.35rem; letter-spacing: -.03em; }
        .risk-copy p { margin-top: 8px; color: var(--muted); font-size: .88rem; line-height: 1.65; }
        .risk-badge {
            display: inline-flex;
            width: fit-content;
            border-radius: 999px;
            padding: 7px 11px;
            font-size: .76rem;
            font-weight: 900;
            margin-top: 12px;
        }
        .risk-low { color: #062014; background: var(--success); }
        .risk-medium { color: #1f1300; background: #fbbf24; }
        .risk-high { color: #21040a; background: #fb7185; }

        .metric {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 13px 0;
            border-top: 1px solid rgba(148, 163, 184, .14);
        }
        .m-label { color: var(--muted); font-size: .84rem; font-weight: 700; }
        .m-val { color: var(--ink); font-size: .9rem; font-weight: 900; text-align: right; }
        .m-green { color: var(--success); }
        .m-red { color: var(--danger); }
        .m-blue { color: var(--accent-strong); }

        .hl-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .hl-box {
            border: 1px solid rgba(148, 163, 184, .14);
            border-radius: var(--radius-sm);
            padding: 16px;
            background: rgba(255,255,255,.035);
        }
        .hl-label { color: var(--muted); font-size: .74rem; font-weight: 900; }
        .hl-val { margin-top: 8px; color: var(--ink); font-size: 1.42rem; font-weight: 900; letter-spacing: -.035em; }
        .hl-sub { margin-top: 4px; color: var(--soft); font-size: .75rem; line-height: 1.4; }
        .info-box {
            display: flex;
            gap: 10px;
            margin-top: 14px;
            border: 1px solid rgba(125, 211, 252, .18);
            border-radius: var(--radius-sm);
            padding: 12px 13px;
            color: #cdeeff;
            background: rgba(56, 189, 248, .07);
            font-size: .82rem;
            line-height: 1.58;
        }
        .info-box.warn {
            border-color: rgba(245, 158, 11, .22);
            color: #ffe8b5;
            background: rgba(245, 158, 11, .08);
        }
        .ib-icon {
            width: 19px;
            height: 19px;
            display: inline-grid;
            place-items: center;
            flex: 0 0 auto;
            border-radius: 999px;
            background: currentColor;
            color: transparent;
            opacity: .75;
        }

        .actions { display: flex; gap: 12px; }
        .btn-outline,
        .btn-primary {
            min-height: 46px;
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: var(--radius-sm);
            padding: 0 16px;
            text-decoration: none;
            font: inherit;
            font-size: .88rem;
            font-weight: 900;
            cursor: pointer;
            transition: transform .18s var(--ease), border-color .18s var(--ease), background .18s var(--ease), box-shadow .18s var(--ease);
        }
        .btn-outline {
            border: 1px solid rgba(148, 163, 184, .24);
            color: #dbe7f5;
            background: rgba(255,255,255,.04);
        }
        .btn-outline:hover { border-color: rgba(226, 232, 240, .38); background: rgba(255,255,255,.08); }
        .btn-primary {
            border: 0;
            color: #03111d;
            background: linear-gradient(135deg, var(--accent-strong), var(--success));
            box-shadow: 0 18px 46px rgba(56, 189, 248, .18);
        }
        .btn-primary:hover { box-shadow: 0 22px 58px rgba(56, 189, 248, .26); }
        .btn-outline:active,
        .btn-primary:active { transform: translateY(1px) scale(.99); }
        .arrow { font-weight: 900; line-height: 1; }

        .error-wrap {
            padding: 34px;
            text-align: center;
        }
        .error-orb {
            width: 78px;
            height: 78px;
            margin: 0 auto 22px;
            border-radius: 50%;
            background:
                radial-gradient(circle at 35% 28%, #fff, transparent 12%),
                radial-gradient(circle at 42% 40%, #fecdd3, transparent 35%),
                radial-gradient(circle at 70% 70%, var(--danger), transparent 38%),
                #07111f;
            box-shadow: 0 0 50px rgba(251, 113, 133, .28);
        }
        .error-wrap h2 { font-size: 1.4rem; letter-spacing: -.03em; }
        .error-wrap p { max-width: 54ch; margin: 10px auto 0; color: var(--muted); font-size: .92rem; line-height: 1.7; }
        code {
            border: 1px solid rgba(148, 163, 184, .2);
            border-radius: 7px;
            padding: 2px 6px;
            color: var(--accent-strong);
            background: rgba(56, 189, 248, .08);
        }

        .premium-reveal { animation: revealUp .7s var(--ease) both; }
        @keyframes revealUp {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: none; }
        }

        @media (max-width: 780px) {
            .shell { width: min(100% - 24px, 620px); padding-top: 10px; }
            nav { top: 10px; min-height: 58px; padding: 9px 10px; }
            .brand-copy span, .nav-badge { display: none; }
            .container { padding-top: 34px; }
            .hero-result, .grid, .gauge-top { grid-template-columns: 1fr; }
            .hero-result { padding: 24px; }
            .status-pill { width: fit-content; }
            .hl-grid, .actions { grid-template-columns: 1fr; flex-direction: column; }
            .actions { display: grid; }
        }
        @media (max-width: 480px) {
            .hero-result h1 { font-size: 2.45rem; }
            .card-head, .card-body, .error-wrap { padding-left: 18px; padding-right: 18px; }
            .gauge-ring { width: 138px; }
            .metric { align-items: flex-start; flex-direction: column; gap: 5px; }
            .m-val { text-align: left; }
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
        <span class="nav-badge"><span class="status-dot"></span> Analysis complete</span>
    </nav>

    <div class="container">
    <?php if(!isset($hasil['tahap_2_fuzzy_logic'])): ?>
        <div class="error-wrap spotlight premium-reveal">
            <div class="error-orb"></div>
            <h2>AI engine belum terhubung</h2>
            <p>
                Pastikan layanan analisis berjalan di <code>http://127.0.0.1:8000</code>, lalu coba ajukan kembali.
                <?php if(isset($hasil['error'])): ?>
                    <br><br><small style="color:#8da0b8"><?php echo e($hasil['error']); ?></small>
                <?php endif; ?>
            </p>
            <div class="actions" style="margin-top:24px; max-width:320px; margin-left:auto; margin-right:auto;">
                <a href="/" class="btn-primary"><span class="arrow"><-</span> Coba Lagi</a>
            </div>
        </div>
    <?php else: ?>
    <?php
        $nn       = $hasil['tahap_1_neural_network'];
        $fuzzy    = $hasil['tahap_2_fuzzy_logic'];
        $approved = $fuzzy['status_pengajuan'] === 'DISETUJUI';
        $risiko   = (float) $nn['risiko_gagal_bayar'];
        $limit    = $fuzzy['rekomendasi_limit'];
        $bunga    = $fuzzy['rekomendasi_bunga'];
        $riskClass = $risiko < 40 ? 'risk-low' : ($risiko < 70 ? 'risk-medium' : 'risk-high');
        $riskLabel = $risiko < 40 ? 'Risiko Rendah' : ($risiko < 70 ? 'Risiko Sedang' : 'Risiko Tinggi');
        $riskColor = $risiko < 40 ? 'var(--success)' : ($risiko < 70 ? 'var(--warning)' : 'var(--danger)');
    ?>

        <section class="hero-result spotlight premium-reveal">
            <div>
                <div class="result-kicker">Keputusan sistem FinLend</div>
                <h1><?php echo e($approved ? 'Pengajuan layak direkomendasikan.' : 'Pengajuan perlu ditinjau ulang.'); ?></h1>
                <p>
                    <?php if($approved): ?>
                        Profil kredit memenuhi batas risiko dan fuzzy logic menghasilkan rekomendasi fasilitas.
                    <?php else: ?>
                        Risiko atau kombinasi profil belum cukup kuat untuk rekomendasi persetujuan otomatis.
                    <?php endif; ?>
                </p>
            </div>
            <div class="status-pill <?php echo e($approved ? '' : 'rejected'); ?>"><?php echo e($approved ? 'DISETUJUI' : 'DITOLAK'); ?></div>
        </section>

        <section class="grid">
            <div class="card spotlight premium-reveal">
                <div class="card-head">
                    <h3>Analisis risiko kredit</h3>
                    <span class="chip">Tahap 1</span>
                </div>
                <div class="card-body">
                    <div class="gauge-section">
                        <div class="gauge-top">
                            <div class="gauge-ring" style="--risk: <?php echo e(min(max($risiko, 0), 100)); ?>; --risk-color: <?php echo e($riskColor); ?>">
                                <div class="gauge-num"><?php echo e(number_format($risiko, 1)); ?><span>%</span></div>
                            </div>
                            <div class="risk-copy">
                                <h2><?php echo e($riskLabel); ?></h2>
                                <p>Probabilitas gagal bayar dihitung dari model risiko. Nilai ini lalu menjadi input untuk fuzzy decision.</p>
                                <span class="risk-badge <?php echo e($riskClass); ?>"><?php echo e($riskLabel); ?></span>
                            </div>
                        </div>
                        <div>
                            <div class="metric">
                                <span class="m-label">Probabilitas lunas tepat waktu</span>
                                <span class="m-val m-green"><?php echo e(number_format(100 - $risiko, 1)); ?>%</span>
                            </div>
                            <div class="metric">
                                <span class="m-label">Probabilitas gagal bayar</span>
                                <span class="m-val <?php echo e($risiko < 70 ? 'm-blue' : 'm-red'); ?>"><?php echo e(number_format($risiko, 1)); ?>%</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card spotlight premium-reveal">
                <div class="card-head">
                    <h3>Keputusan fuzzy logic</h3>
                    <span class="chip">Tahap 2</span>
                </div>
                <div class="card-body">
                    <?php if($approved): ?>
                    <div class="hl-grid">
                        <div class="hl-box">
                            <div class="hl-label">Limit kredit</div>
                            <div class="hl-val">US$ <?php echo e(number_format($limit, 0, '.', ',')); ?></div>
                            <div class="hl-sub">Maksimum rekomendasi awal</div>
                        </div>
                        <div class="hl-box">
                            <div class="hl-label">Estimasi bunga</div>
                            <div class="hl-val"><?php echo e(number_format($bunga, 1)); ?>%</div>
                            <div class="hl-sub">Per tahun</div>
                        </div>
                    </div>
                    <div class="info-box">
                        <span class="ib-icon">i</span>
                        <span>Nilai ini adalah rekomendasi awal sistem dan masih perlu verifikasi dokumen resmi.</span>
                    </div>
                    <?php else: ?>
                    <div class="metric">
                        <span class="m-label">Status pengajuan</span>
                        <span class="m-val m-red">Ditolak</span>
                    </div>
                    <div class="metric">
                        <span class="m-label">Rekomendasi plafon</span>
                        <span class="m-val m-blue">US$ <?php echo e(number_format($limit, 0, '.', ',')); ?></span>
                    </div>
                    <div class="metric">
                        <span class="m-label">Estimasi bunga</span>
                        <span class="m-val m-blue"><?php echo e(number_format($bunga, 2)); ?>%</span>
                    </div>
                    <div class="info-box warn">
                        <span class="ib-icon">!</span>
                        <span><strong>Langkah selanjutnya:</strong> naikkan skor kredit, turunkan nominal pinjaman, atau kurangi rasio hutang sebelum mengajukan kembali.</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <div class="actions premium-reveal">
            <a href="/" class="btn-outline"><span class="arrow"><-</span> Ajukan Baru</a>
            <button onclick="window.print()" class="btn-primary">Cetak Hasil <span class="arrow">-></span></button>
        </div>
    <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
<script>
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
<?php /**PATH D:\Documents\Ezra\Programming\CODEX\AIML PROYEK\finlend-web\resources\views/kredit/hasil.blade.php ENDPATH**/ ?>