<?php

session_start();

if (!isset($_SESSION['inicio_verificacion'])) {
    $_SESSION['inicio_verificacion'] = time();
    $_SESSION['verificado'] = false;
}

$tiempo_animacion = 3; // ← Reducido a 3 segundos

$tiempo_transcurrido = time() - $_SESSION['inicio_verificacion'];

if ($tiempo_transcurrido >= $tiempo_animacion) {
    $_SESSION['verificado'] = true;
    header("Refresh: 2; url=prueba.php");
    $verificado = true;
} else {
    $verificado = false;
    $segundos_restantes = $tiempo_animacion - $tiempo_transcurrido;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación NFC</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg:     #0a0a0a;
            --card:   #161616;
            --hero:   #0e0e0e;
            --border: rgba(255,255,255,0.08);
            --white:  #f2f2f2;
            --muted:  rgba(255,255,255,0.35);
            --dim:    rgba(255,255,255,0.08);
            --dur:    <?php echo $tiempo_animacion; ?>s;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* ── Dot grid background ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.045) 1px, transparent 1px);
            background-size: 28px 28px;
            pointer-events: none;
        }

        /* ── Ambient glow that breathes ── */
        .ambient {
            position: fixed;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 600px; height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255,255,255,0.055) 0%, transparent 65%);
            pointer-events: none;
            animation: ambientPulse 3s ease-in-out infinite;
        }

        @keyframes ambientPulse {
            0%, 100% { transform: translate(-50%,-50%) scale(1);    opacity: 0.7; }
            50%       { transform: translate(-50%,-50%) scale(1.15); opacity: 1;   }
        }

        /* ── Floating particles ── */
        .particles {
            position: fixed;
            inset: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .particle {
            position: absolute;
            width: 2px; height: 2px;
            background: rgba(255,255,255,0.4);
            border-radius: 50%;
            animation: particleDrift linear infinite;
        }

        .particle:nth-child(1)  { left: 10%; animation-duration: 8s;  animation-delay: 0s;   top: 80%; }
        .particle:nth-child(2)  { left: 25%; animation-duration: 11s; animation-delay: 1.5s; top: 90%; }
        .particle:nth-child(3)  { left: 42%; animation-duration: 9s;  animation-delay: 3s;   top: 85%; }
        .particle:nth-child(4)  { left: 60%; animation-duration: 13s; animation-delay: 0.8s; top: 95%; }
        .particle:nth-child(5)  { left: 75%; animation-duration: 10s; animation-delay: 2s;   top: 88%; }
        .particle:nth-child(6)  { left: 88%; animation-duration: 7s;  animation-delay: 4s;   top: 92%; }
        .particle:nth-child(7)  { left: 35%; animation-duration: 12s; animation-delay: 0.3s; top: 78%; }
        .particle:nth-child(8)  { left: 55%; animation-duration: 9s;  animation-delay: 5s;   top: 96%; }

        @keyframes particleDrift {
            0%   { transform: translateY(0)    scale(1);   opacity: 0; }
            10%  { opacity: 0.6; }
            90%  { opacity: 0.3; }
            100% { transform: translateY(-100vh) scale(0.4); opacity: 0; }
        }

        /* ── CARD ── */
        .card {
            position: relative;
            width: 380px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 22px;
            overflow: hidden;
            animation: cardRise 0.7s cubic-bezier(0.16, 1, 0.3, 1) both;
            opacity: 0;
            /* Subtle glow on card edges */
            box-shadow: 0 0 0 1px rgba(255,255,255,0.04),
                        0 24px 60px rgba(0,0,0,0.7),
                        0 0 80px rgba(255,255,255,0.03);
        }

        @keyframes cardRise {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0)    scale(1); }
        }

        /* Card breathing border glow while scanning */
        <?php if (!$verificado): ?>
        .card {
            animation: cardRise 0.7s cubic-bezier(0.16, 1, 0.3, 1) both,
                       cardGlow 2.5s ease-in-out infinite 0.7s;
        }
        @keyframes cardGlow {
            0%, 100% { box-shadow: 0 0 0 1px rgba(255,255,255,0.04), 0 24px 60px rgba(0,0,0,0.7), 0 0 40px rgba(255,255,255,0.03); }
            50%       { box-shadow: 0 0 0 1px rgba(255,255,255,0.10), 0 24px 60px rgba(0,0,0,0.7), 0 0 80px rgba(255,255,255,0.07); }
        }
        <?php endif; ?>

        /* ── HERO ── */
        .hero {
            width: 100%;
            background: var(--hero);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 44px 32px 36px;
            position: relative;
            overflow: hidden;
        }

        /* Scan-line sweep across hero */
        <?php if (!$verificado): ?>
        .hero::before {
            content: '';
            position: absolute;
            top: -10%; left: 0;
            width: 100%; height: 3px;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.18) 50%, transparent 100%);
            animation: scanSweep 2s linear infinite;
        }
        @keyframes scanSweep {
            0%   { top: -5%; }
            100% { top: 105%; }
        }
        <?php endif; ?>

        /* Concentric pulse rings */
        .rings {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .ring {
            position: absolute;
            top: 50%; left: 50%;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.10);
            transform: translate(-50%, -50%);
        }

        <?php if (!$verificado): ?>
        .ring-1 { width: 150px; height: 150px; animation: ringPulse 2.2s ease-out infinite 0s; }
        .ring-2 { width: 200px; height: 200px; animation: ringPulse 2.2s ease-out infinite 0.5s; }
        .ring-3 { width: 260px; height: 260px; animation: ringPulse 2.2s ease-out infinite 1.0s; }
        .ring-4 { width: 320px; height: 320px; animation: ringPulse 2.2s ease-out infinite 1.5s; }

        @keyframes ringPulse {
            0%   { transform: translate(-50%,-50%) scale(0.75); opacity: 0.8; }
            100% { transform: translate(-50%,-50%) scale(1.1);  opacity: 0;   }
        }
        <?php else: ?>
        .ring-1 { width: 150px; height: 150px; animation: ringSuccess 0.6s ease-out both 0s; }
        .ring-2 { width: 200px; height: 200px; animation: ringSuccess 0.6s ease-out both 0.1s; }
        .ring-3 { width: 260px; height: 260px; animation: ringSuccess 0.6s ease-out both 0.2s; }
        .ring-4 { width: 320px; height: 320px; animation: ringSuccess 0.6s ease-out both 0.3s; }

        @keyframes ringSuccess {
            0%   { transform: translate(-50%,-50%) scale(0.6); opacity: 0; }
            60%  { opacity: 0.3; }
            100% { transform: translate(-50%,-50%) scale(1);   opacity: 0.06; }
        }
        <?php endif; ?>

        /* ── NFC Image ── */
        .nfc-image-wrap {
            position: relative;
            z-index: 3;
            width: 130px; height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .nfc-image {
            width: 112px; height: 112px;
            object-fit: contain;
            filter: brightness(0) invert(1);
            display: block;
            <?php if (!$verificado): ?>
            animation: imgFloat 2.8s ease-in-out infinite,
                       imgGlow  2.8s ease-in-out infinite;
            <?php else: ?>
            opacity: 0.15;
            transition: opacity 0.4s ease;
            <?php endif; ?>
        }

        @keyframes imgFloat {
            0%, 100% { transform: translateY(0px)   rotate(0deg); }
            25%       { transform: translateY(-5px)  rotate(-1deg); }
            75%       { transform: translateY(-8px)  rotate(1deg); }
        }

        @keyframes imgGlow {
            0%, 100% { filter: brightness(0) invert(1) drop-shadow(0 0 0px rgba(255,255,255,0)); }
            50%       { filter: brightness(0) invert(1) drop-shadow(0 0 12px rgba(255,255,255,0.5)); }
        }

        /* ── Check overlay ── */
        .check-overlay {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 4;
        }

        .check-circle {
            width: 62px; height: 62px;
            border-radius: 50%;
            border: 2px solid var(--white);
            background: rgba(255,255,255,0.06);
            display: flex;
            align-items: center;
            justify-content: center;
            animation: popIn 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) both,
                       checkGlow 2s ease-in-out infinite 0.5s;
        }

        @keyframes popIn {
            from { transform: scale(0.2) rotate(-20deg); opacity: 0; }
            to   { transform: scale(1)   rotate(0deg);   opacity: 1; }
        }

        @keyframes checkGlow {
            0%, 100% { box-shadow: 0 0 0px  rgba(255,255,255,0.0); }
            50%       { box-shadow: 0 0 20px rgba(255,255,255,0.25); }
        }

        .check-path {
            stroke-dasharray: 40;
            stroke-dashoffset: 40;
            animation: drawCheck 0.5s ease forwards 0.4s;
        }

        @keyframes drawCheck {
            to { stroke-dashoffset: 0; }
        }

        /* ── BODY ── */
        .body {
            padding: 28px 32px 34px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .state-label {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.26em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 9px;
            animation: fadeSlideUp 0.5s ease both 0.3s;
            opacity: 0;
        }

        .main-title {
            font-size: 26px;
            font-weight: 700;
            color: var(--white);
            text-align: center;
            line-height: 1.2;
            margin-bottom: 6px;
            animation: fadeSlideUp 0.5s ease both 0.4s;
            opacity: 0;
        }

        .hint {
            font-size: 13px;
            font-weight: 400;
            color: var(--muted);
            text-align: center;
            margin-bottom: 28px;
            animation: fadeSlideUp 0.5s ease both 0.5s;
            opacity: 0;
        }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── PROGRESS BAR ── */
        .progress-wrap {
            width: 100%;
            animation: fadeSlideUp 0.5s ease both 0.6s;
            opacity: 0;
        }

        .progress-track {
            width: 100%;
            height: 5px;
            background: var(--dim);
            border-radius: 99px;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            width: 0%;
            background: linear-gradient(90deg, rgba(255,255,255,0.6), var(--white));
            border-radius: 99px;
            animation: fill var(--dur) linear forwards;
            position: relative;
        }

        /* Bright tip on progress */
        .progress-fill::after {
            content: '';
            position: absolute;
            right: 0; top: 50%;
            transform: translateY(-50%);
            width: 10px; height: 10px;
            border-radius: 50%;
            background: var(--white);
            box-shadow: 0 0 8px 3px rgba(255,255,255,0.6);
        }

        @keyframes fill {
            from { width: 0%; }
            to   { width: 100%; }
        }

        .progress-track::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent 0%, rgba(255,255,255,0.6) 50%, transparent 100%);
            animation: shimmer var(--dur) linear forwards;
            transform: translateX(-100%);
        }

        @keyframes shimmer {
            from { transform: translateX(-100%); }
            to   { transform: translateX(300%); }
        }

        /* ── DIVIDER ── */
        .divider {
            width: 100%;
            height: 1px;
            background: var(--border);
            margin: 22px 0;
            animation: expandWidth 0.6s ease both 0.3s;
            transform-origin: center;
        }

        @keyframes expandWidth {
            from { transform: scaleX(0); opacity: 0; }
            to   { transform: scaleX(1); opacity: 1; }
        }

        /* ── CHIPS ── */
        .chips {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: center;
            margin-bottom: 22px;
        }

        .chip {
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.08em;
            color: var(--muted);
            background: rgba(255,255,255,0.04);
            border: 1px solid var(--border);
            border-radius: 99px;
            padding: 5px 14px;
            opacity: 0;
            animation: fadeSlideUp 0.4s ease both;
        }

        .chip:nth-child(1) { animation-delay: 0.4s; }
        .chip:nth-child(2) { animation-delay: 0.55s; }
        .chip:nth-child(3) { animation-delay: 0.70s; }

        /* ── REDIRECT NOTICE ── */
        .redirect-notice {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 14px 20px;
            border: 1px solid rgba(255,255,255,0.10);
            border-radius: 10px;
            background: rgba(255,255,255,0.03);
            opacity: 0;
            animation: fadeSlideUp 0.5s ease both 0.85s;
        }

        .pulse-dot {
            width: 7px; height: 7px;
            background: var(--white);
            border-radius: 50%;
            flex-shrink: 0;
            animation: blink 0.9s ease-in-out infinite;
        }

        @keyframes blink {
            0%, 100% { opacity: 1;    transform: scale(1); }
            50%       { opacity: 0.1; transform: scale(0.7); }
        }

        .redirect-text {
            font-size: 13px;
            font-weight: 500;
            color: rgba(255,255,255,0.4);
            letter-spacing: 0.04em;
        }

        /* ── FOOTER ── */
        .footer {
            display: flex;
            justify-content: space-between;
            padding: 12px 32px;
            border-top: 1px solid var(--border);
            background: rgba(0,0,0,0.3);
        }

        .foot-text {
            font-size: 10px;
            font-weight: 400;
            letter-spacing: 0.16em;
            color: rgba(255,255,255,0.16);
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<!-- Ambient glow -->
<div class="ambient"></div>

<!-- Floating particles -->
<div class="particles">
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
    <div class="particle"></div>
</div>

<div class="card">

    <!-- HERO -->
    <div class="hero">
        <!-- Concentric rings -->
        <div class="rings">
            <div class="ring ring-1"></div>
            <div class="ring ring-2"></div>
            <div class="ring ring-3"></div>
            <div class="ring ring-4"></div>
        </div>

        <!-- Image -->
        <div class="nfc-image-wrap">
            <img class="nfc-image" src="/static/img/NFCimagen.svg" alt="NFC">

            <?php if ($verificado): ?>
            <div class="check-overlay">
                <div class="check-circle">
                    <svg width="28" height="28" viewBox="0 0 28 28" fill="none">
                        <path class="check-path"
                              d="M6 14 L11.5 20 L22 9"
                              stroke="white" stroke-width="2.3"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- BODY -->
    <div class="body">

        <?php if (!$verificado): ?>

            <span class="state-label">En proceso</span>
            <h1 class="main-title">Verificando tarjeta</h1>
            <p class="hint">Mantenga la tarjeta cerca del lector</p>

            <div class="progress-wrap">
                <div class="progress-track">
                    <div class="progress-fill"></div>
                </div>
            </div>

            <script>
                setTimeout(() => location.reload(), <?php echo $segundos_restantes * 1000; ?>);
            </script>

        <?php else: ?>

            <span class="state-label">Verificado</span>
            <h1 class="main-title">Acceso permitido</h1>
            <p class="hint">Identidad confirmada correctamente</p>

            <div class="divider"></div>

            <div class="chips">
                <span class="chip">Ezahats</span>
                <span class="chip">"Tu decides"</span>
                <span class="chip"><?php echo date('H:i:s'); ?></span>
            </div>

            <div class="redirect-notice">
                <div class="pulse-dot"></div>
                <span class="redirect-text">Ingresando al sistema…</span>
            </div>

        <?php endif; ?>

    </div>

    <!-- FOOTER -->
    <div class="footer">
        <span class="foot-text">NFC · v2.4</span>
        <span class="foot-text"><?php echo date('Y-m-d'); ?></span>
    </div>

</div>

</body>
</html>