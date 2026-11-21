<?php
/**
 * EzaHatsVerificacionr7k2m9x4.php — EzaHats
 * Página "Próximamente" con logo 3D interactivo.
 *
 * Por ahora solo muestra la pantalla. Cuando quieras que redireccione,
 * pon la URL en $destino (ej. '/v/xxxxxx') y ajusta $espera (segundos).
 */
$verif_id = 'r7k2m9x4';
$destino  = '';   // TODO: URL de redirección (vacío = sin redirección)
$espera   = 0;    // segundos antes de redirigir

header('X-Robots-Tag: noindex, nofollow');
if ($destino !== '') {
    header('Refresh: ' . (int)$espera . '; url=' . $destino);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#000000">
    <title>EzaHats — Próximamente</title>

    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/static/css/proximamente.css">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"></script>
</head>
<body>

<canvas id="stars"></canvas>
<div class="grid"></div>
<div class="aura"></div>
<div class="grain"></div>

<main class="page">
    <p class="eyebrow"><span class="dot"></span>EzaHats</p>

    <h1 class="title">PRÓXIMAMENTE</h1>
    <p class="sub">Algo nuevo se está forjando</p>

    <div class="stage" id="stage">
        <div class="orbit orbit-1"></div>
        <div class="orbit orbit-2"></div>
        <div class="flash" id="flash"></div>
        <div class="floor" id="floor"></div>
        <div class="loader" id="loader"></div>
        <canvas id="logo3d"></canvas>
        <div class="hint" id="hint">
            <svg viewBox="0 0 24 24"><path d="M4 12h16M15 7l5 5-5 5M9 7l-5 5 5 5"/></svg>
            Arrastra para girar
        </div>
    </div>
</main>

<footer class="foot">
    <span class="brand">EzaHats</span>
    <span>ID · <?php echo htmlspecialchars(strtoupper($verif_id)); ?></span>
    <span>© <?php echo date('Y'); ?></span>
</footer>

<script src="/static/js/proximamente3d.js"></script>
</body>
</html>
