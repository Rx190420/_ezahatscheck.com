<?php
session_start();

// Si no pasó por la verificación NFC, regresar al inicio
if (empty($_SESSION['verificado']) || $_SESSION['verificado'] !== true) {
    header('Location: /index.html');
    exit;
}

// Redirigir si acceden directamente al .php
if (
    isset($_SERVER['REQUEST_URI']) &&
    preg_match('/\.php$/i', $_SERVER['REQUEST_URI'])
) {
    header('Location: /v/a9f3k2m8q', true, 301);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>EzaHatsVerify</title>
    <style>
        :root {
            --vw: 1vw;
            --vh: 1vh;
            --logo-w:          clamp(100px, 34vw, 160px);
            --logo-h:          clamp(56px,  19vw, 90px);
            --nube2-w:         clamp(260px, 85vw, 430px);
            --nube2-h:         clamp(146px, 48vw, 242px);
            --nube1-w:         clamp(180px, 54vw, 270px);
            --nube1-h:         clamp(101px, 30vw, 152px);
            --nube3-w:         clamp(290px, 92vw, 460px);
            --nube3-h:         clamp(163px, 52vw, 259px);
            --autenticidad-w:  clamp(280px, 115vw, 460px);
            --autenticidad-bottom: clamp(26px, -14vh, -55px);
            --sello-size:      clamp(200px, 60vw, 320px);
            --sello-bottom:    clamp(100px, 21vh, 165px);
            --firma-w:         clamp(130px, 42vw, 220px);
            --firma-h:         clamp(60px,  25vw, 130px);
            --firma-bottom:    clamp(30px, 0vh, 5px);
            --lado1-w:         clamp(220px, 78vw, 400px);
            --lado2-w:         clamp(210px, 74vw, 385px);
            --lado1-left:      clamp(-90px, -14vw, -40px);
            --lado1-top:       clamp(140px, 27vh, 230px);
            --lado2-right:     clamp(-100px, -16vw, -50px);
            --lado2-top:       clamp(20px,  6vh,  50px);
            --modal-sello-size: clamp(140px, 52vw, 220px);
            --modal-sello-offset: clamp(-35px, -6vw, -20px);
            --modal-title-size: clamp(1.25rem, 5vw, 1.6rem);
            --modal-subtitle-size: clamp(0.82rem, 3.2vw, 1rem);
            --modal-text-size: clamp(0.82rem, 3.2vw, 1rem);
            --modal-section-title-size: clamp(1rem, 4vw, 1.2rem);
            --modal-padding-h: clamp(10px, 4vw, 25px);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden !important;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            font-family: 'Arial', sans-serif;
            overscroll-behavior: none;
            background-color: #000000;
        }

        @supports (-webkit-touch-callout: none) {
            body {
                height: -webkit-fill-available;
                padding-top: env(safe-area-inset-top);
                padding-bottom: env(safe-area-inset-bottom);
                padding-left: env(safe-area-inset-left);
                padding-right: env(safe-area-inset-right);
            }
        }

        .animacion-inicial {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            background-color: #000000;
            z-index: 1000;
            animation: desaparecer 0.5s ease-in-out 4s forwards;
        }

        .circulo {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: #000000;
            border-radius: 50%;
            animation: expandirCirculo 4s ease-in-out forwards;
        }

        .imagen-contenedor {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            animation: expandirImagen 4s ease-in-out forwards;
        }

        .imagen {
            max-width: 200%;
            max-height: 200%;
            object-fit: contain;
            filter: invert(1);
        }

        .contenido-despues {
            width: 100%;
            height: 100%;
            position: absolute;
            top: 0;
            left: 0;
            display: none;
            background-color: #000000;
        }

        .pantalla-ordenador {
            width: 100%;
            height: 100%;
            display: none;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-color: #000000;
            text-align: center;
        }

        .mensaje-ordenador {
            max-width: 800px;
            padding: 40px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .titulo-ordenador {
            font-size: 2.5rem;
            color: #000000;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .texto-ordenador {
            font-size: 1.3rem;
            color: #333333;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .icono-movil {
            font-size: 4rem;
            margin: 30px 0;
            color: #000000;
        }

        .pantalla-movil {
            width: 100%;
            height: 100%;
            display: none;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
            background-color: #000000;
        }

        .fondo-capa-1,
        .fondo-capa-2 {
            position: absolute;
            inset: 0;
            background-color: #000000;
            opacity: 1;
            z-index: 1;
        }
        .fondo-capa-2 { z-index: 2; }

        .imagenes-contenedor {
            position: absolute;
            inset: 0;
            z-index: 3;
            pointer-events: none;
        }

        .imagen-posicionada {
            position: absolute;
            object-fit: contain;
            opacity: 0;
        }

        .rayo {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: 4;
            opacity: 0;
            pointer-events: none;
        }

        .logo-principal {
            left: 45%;
            transform: translateX(-35%);
            top: clamp(-2px, 0vh, 0px);
            width: var(--logo-w);
            height: var(--logo-h);
            z-index: 5;
        }

        .nube-2 {
            left: clamp(-160px, -25vw, -100px);
            top: clamp(50px, 11vh, 80px);
            width: var(--nube2-w);
            height: var(--nube2-h);
            transform: translateX(-100%);
            z-index: 3;
        }

        .nube-1-1 {
            right: clamp(-50px, -5vw, 0px);
            top: clamp(60px, 13vh, 90px);
            width: var(--nube1-w);
            height: var(--nube1-h);
            transform: translateX(100%);
            z-index: 3;
        }

        .nube-3 {
            left: 50%;
            transform: translateX(10%) translateX(100%);
            top: clamp(180px, 31vh, 250px);
            width: var(--nube3-w);
            height: var(--nube3-h);
            z-index: 3;
        }

        .nube-1-2 {
            right: clamp(-20px, -2vw, 10px);
            top: clamp(360px, 57vh, 450px);
            width: var(--nube1-w);
            height: var(--nube1-h);
            transform: translateX(100%);
            z-index: 3;
        }

        .nube-1-3 {
            left: clamp(-80px, -12vw, -40px);
            top: clamp(300px, 49vh, 380px);
            width: var(--nube1-w);
            height: var(--nube1-h);
            transform: translateX(-100%);
            z-index: 3;
        }

        .autenticidad {
            bottom: var(--autenticidad-bottom);
            left: 50%;
            transform: translateX(-50%);
            width: var(--autenticidad-w);
            height: auto;
            z-index: 5;
        }

        .sello {
            bottom: var(--sello-bottom);
            left: 50%;
            transform: translateX(-50%);
            width: var(--sello-size);
            height: var(--sello-size);
            pointer-events: auto !important;
            cursor: pointer;
            z-index: 100;
        }

        .firma1 {
            bottom: var(--firma-bottom);
            left: 27%;
            transform: translateX(-50%);
            width: var(--firma-w);
            height: var(--firma-h);
            z-index: 5;
        }

        .firma2 {
            bottom: var(--firma-bottom);
            left: 70%;
            transform: translateX(-50%);
            width: var(--firma-w);
            height: var(--firma-h);
            z-index: 5;
        }

        .ladoa-rotacion-14 {
            left: var(--lado1-left);
            top: var(--lado1-top);
            width: var(--lado1-w);
            height: auto;
            transform: rotate(-14.55deg);
            z-index: 6;
            filter: drop-shadow(0 0 5px rgba(255,255,255,0.7));
        }

        .ladoa-rotacion-17 {
            right: var(--lado2-right);
            top: var(--lado2-top);
            width: var(--lado2-w);
            height: auto;
            transform: rotate(-18.24deg);
            z-index: 6;
            filter: drop-shadow(0 0 5px rgba(255,255,255,0.7));
        }

        @media screen and (max-width: 374px) {
            :root {
                --logo-w:           clamp(90px, 36vw, 110px);
                --sello-size:       clamp(180px, 65vw, 220px);
                --sello-bottom:     clamp(90px, 19vh, 130px);
                --autenticidad-w:   clamp(250px, 118vw, 310px);
                --lado1-w:          clamp(200px, 80vw, 260px);
                --lado2-w:          clamp(190px, 76vw, 250px);
            }
        }

        @media screen and (min-width: 375px) and (max-width: 414px) {
            :root {
                --logo-w:           clamp(110px, 33vw, 145px);
                --sello-size:       clamp(220px, 70vw, 280px);
                --sello-bottom:     clamp(110px, 22vh, 141px);
                --autenticidad-w:   clamp(290px, 116vw, 440px);
                --lado1-w:          clamp(240px, 78vw, 340px);
                --lado2-w:          clamp(230px, 74vw, 320px);
            }
        }

        @media screen and (min-width: 415px) {
            :root {
                --logo-w:           clamp(130px, 31vw, 160px);
                --sello-size:       clamp(260px, 62vw, 320px);
                --sello-bottom:     clamp(115px, 21vh, 160px);
                --autenticidad-w:   clamp(320px, 112vw, 460px);
                --lado1-w:          clamp(270px, 78vw, 395px);
                --lado2-w:          clamp(250px, 74vw, 380px);
            }
        }

        @media screen and (max-aspect-ratio: 9/17) {
            :root {
                --sello-bottom:    clamp(110px, 18vh, 160px);
                --autenticidad-bottom: clamp(-85px, -11vh, -55px);
            }
        }

        @media screen and (min-width: 500px) and (max-width: 768px) {
            :root {
                --logo-w:           clamp(130px, 25vw, 160px);
                --sello-size:       clamp(220px, 44vw, 280px);
                --lado1-w:          clamp(200px, 45vw, 280px);
                --lado2-w:          clamp(190px, 43vw, 270px);
                --autenticidad-w:   clamp(300px, 80vw, 420px);
            }
        }

        @media screen and (orientation: landscape) and (max-height: 500px) {
            body::before {
                content: "Por favor, gira tu dispositivo a modo vertical para disfrutar de la experiencia completa.";
                position: fixed;
                inset: 0;
                background-color: #000000;
                color: #ffffff;
                display: flex;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 20px;
                font-size: clamp(0.9rem, 3vw, 1.3rem);
                z-index: 99999;
            }

            .animacion-inicial,
            .contenido-despues,
            .pantalla-movil,
            .pantalla-ordenador,
            .modal-overlay {
                display: none !important;
            }
        }

        @keyframes slideFromLeft {
            from { transform: translateX(-100%); opacity: 0; }
            to   { transform: translateX(0);     opacity: 1; }
        }

        @keyframes slideFromRight {
            from { transform: translateX(100%); opacity: 0; }
            to   { transform: translateX(0);    opacity: 1; }
        }

        @keyframes slideFromRight_nube3 {
            from { transform: translateX(calc(10% + 100%)); opacity: 0; }
            to   { transform: translateX(10%);               opacity: 1; }
        }

        @keyframes movimientoNubes {
            0%, 100% { translate: 0 0; }
            25%       { translate: 10px 0; }
            75%       { translate: -10px 0; }
        }

        @keyframes flashRayo {
            0%  { opacity: 0; }
            10% { opacity: 1; }
            20% { opacity: 0.8; }
            30% { opacity: 1; }
            100%{ opacity: 1; }
        }

        @keyframes flashRayoFinal {
            0%  { opacity: 1; }
            20% { opacity: 0.6; }
            40% { opacity: 1; }
            60% { opacity: 0.7; }
            80% { opacity: 1; }
            100%{ opacity: 0; }
        }

        @keyframes aparecerDifuminado {
            from { opacity: 0; filter: blur(6px); }
            to   { opacity: 1; filter: blur(0);   }
        }

        @keyframes aparecerSello {
            from { opacity: 0; filter: blur(10px) brightness(0.8); }
            to   { opacity: 1; filter: blur(0)    brightness(1);   }
        }

        @keyframes aparecerConNiebla {
            from { opacity: 0; filter: blur(15px) contrast(0.5); }
            50%  { opacity: 0.4; filter: blur(6px) contrast(0.9); }
            to   { opacity: 1; filter: blur(0)    contrast(1);   }
        }

        @keyframes desvanecerLento {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        @keyframes movimientoVertical {
            from { translate: 0 0; }
            to   { translate: 0 20px; }
        }

        @keyframes contrasteDestellante {
            0%, 100% { filter: drop-shadow(0 0 5px rgba(255,255,255,0.7)) brightness(1); }
            50%       { filter: drop-shadow(0 0 25px rgba(255,255,255,1)) brightness(1.4); }
        }

        @keyframes expandirCirculo {
            from { width: 10px; height: 10px; opacity: 1; }
            to   { width: 200vmax; height: 200vmax; opacity: 1; }
        }

        @keyframes expandirImagen {
            0%   { width: 10px;  height: 6px; opacity: 0; }
            20%  { opacity: 1; }
            60%  { width: clamp(150px, 43vw, 275px); height: clamp(85px, 24vw, 155px); opacity: 1; }
            100% { width: clamp(150px, 43vw, 275px); height: clamp(85px, 24vw, 155px); opacity: 1; }
        }

        @keyframes desaparecer {
            from { opacity: 1; }
            to   { opacity: 0; visibility: hidden; }
        }

        .pantalla-movil.visible .rayo {
            animation:
                flashRayo      0.8s ease-in-out 0.5s forwards,
                flashRayoFinal 1s  ease-in-out 1.3s forwards;
        }

        .pantalla-movil.visible .logo-principal {
            animation: aparecerDifuminado 2s ease-out 1.8s forwards;
        }

        .pantalla-movil.visible .nube-1-3 {
            animation:
                slideFromLeft  1.5s ease-out 0s forwards,
                movimientoNubes 25s ease-in-out 2s infinite;
        }

        .pantalla-movil.visible .nube-2 {
            animation:
                slideFromLeft  1.5s ease-out 0s forwards,
                movimientoNubes 25s ease-in-out 2s infinite;
        }

        .pantalla-movil.visible .nube-1-1 {
            animation:
                slideFromRight 1.5s ease-out 0s forwards,
                movimientoNubes 16s ease-in-out 2s infinite;
        }

        .pantalla-movil.visible .nube-1-2 {
            animation:
                slideFromRight 1.5s ease-out 0s forwards,
                movimientoNubes 17s ease-in-out 2s infinite;
        }

        .pantalla-movil.visible .nube-3 {
            animation:
                slideFromRight_nube3 1.5s ease-out 0s forwards,
                movimientoNubes 19s ease-in-out 2s infinite;
        }

        .pantalla-movil.visible .autenticidad {
            animation: aparecerDifuminado 2.5s ease-out 2.1s forwards;
        }

        .pantalla-movil.visible .sello {
            animation: aparecerSello 3s ease-out 2.3s forwards;
        }

        .pantalla-movil.visible .firma1,
        .pantalla-movil.visible .firma2 {
            animation: desvanecerLento 2.2s ease-out 2.5s forwards;
        }

        .pantalla-movil.visible .ladoa-rotacion-14 {
            animation:
                aparecerConNiebla    2.8s ease-in-out 2s    forwards,
                movimientoVertical   5s  ease-in-out 4.8s   infinite alternate,
                contrasteDestellante 3s  ease-in-out 4.8s   infinite;
        }

        .pantalla-movil.visible .ladoa-rotacion-17 {
            animation:
                aparecerConNiebla    2.8s ease-in-out 2s    forwards,
                movimientoVertical   6s  ease-in-out 4.8s   infinite alternate,
                contrasteDestellante 3.5s ease-in-out 4.8s  infinite;
        }

        .modal-overlay {
            position: fixed;
            inset: 0;
            background-color: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: flex-end;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-overlay.active { opacity: 1; }

        .modal-container {
            width: 100%;
            max-width: 500px;
            background-color: #000000;
            border-radius: 30px 30px 0 0;
            padding: clamp(35px, 10vw, 50px) var(--modal-padding-h) var(--modal-padding-h);
            transform: translateY(100%);
            transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
            position: relative;
            max-height: 85vh;
            overflow-y: auto;
            box-shadow: 0 -5px 30px rgba(0,0,0,0.7);
        }

        .modal-overlay.active .modal-container { transform: translateY(0); }

        .modal-sello-flotante {
            position: absolute;
            top: var(--modal-sello-offset);
            left: 50%;
            transform: translateX(-50%);
            width: var(--modal-sello-size);
            height: var(--modal-sello-size);
            z-index: 10000;
            cursor: pointer;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.5));
        }

        .modal-header {
            margin-bottom: 26px;
            text-align: center;
            padding-top: calc(var(--modal-sello-size) * 0.55);
        }

        .modal-title {
            font-size: var(--modal-title-size);
            font-weight: bold;
            color: #ffffff;
            text-align: center;
            margin-bottom: 5px;
            user-select: none;
            letter-spacing: 1px;
        }

        .modal-subtitle {
            font-size: var(--modal-subtitle-size);
            color: #aaaaaa;
            text-align: center;
            margin-bottom: 25px;
            user-select: none;
        }

        .modal-content { margin-top: 10px; }

        .modal-text {
            font-size: var(--modal-text-size);
            color: #ffffff;
            margin-bottom: 20px;
            line-height: 1.5;
            text-align: center;
            user-select: none;
        }

        .modal-section {
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 1px solid #333333;
        }

        .modal-section:last-child { border-bottom: none; }

        .modal-section-title {
            font-size: var(--modal-section-title-size);
            font-weight: bold;
            color: #aaaaaa;
            margin-bottom: 15px;
            text-align: center;
            user-select: none;
            letter-spacing: 0.5px;
        }

        .modal-details {
            color: #ffffff;
            text-align: center;
            line-height: 1.6;
            user-select: none;
        }

        .modal-details strong { color: #aaaaaa; font-weight: bold; }

        .modal-list {
            list-style: none;
            padding: 0;
            margin: 0;
            text-align: center;
        }

        .modal-list li {
            color: #ffffff;
            margin-bottom: 10px;
            line-height: 1.5;
            user-select: none;
        }

        .modal-list li::before {
            content: "•";
            color: #aaaaaa;
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .modal-copyright {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #333333;
            text-align: center;
        }

        .copyright-text {
            font-size: clamp(0.65rem, 2.5vw, 0.75rem);
            color: #888888;
            line-height: 1.4;
            user-select: none;
        }

        .copyright-text strong { color: #aaaaaa; font-weight: bold; }
        .copyright-symbol { font-size: 0.8rem; color: #aaaaaa; margin-right: 3px; }

        .modal-close-area {
            position: absolute;
            inset: 0;
            cursor: pointer;
        }

        .marca-agua {
            position: fixed;
            bottom: 20px;
            right: 20px;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
            font-style: italic;
            z-index: 1001;
            text-shadow: 0 1px 3px rgba(0,0,0,0.5);
        }

        .marca-agua-ordenador { color: rgba(255,255,255,0.5); text-shadow: none; }

        @media (hover: none) and (pointer: coarse) {
            body { overflow: hidden; position: fixed; width: 100%; height: 100%; }
        }
    </style>
</head>
<body>
    <!-- ANIMACIÓN INICIAL -->
    <div class="animacion-inicial" id="animacionInicial">
        <div class="circulo" id="circulo"></div>
        <div class="imagen-contenedor" id="imagenContenedor">
            <img src="/static/img/EzahatsLogo.svg" alt="Logo" class="imagen">
        </div>
    </div>

    <!-- CONTENIDO DESPUÉS DE ANIMACIÓN -->
    <div class="contenido-despues" id="contenidoDespues">

        <!-- Pantalla para ordenador -->
        <div class="pantalla-ordenador" id="pantallaOrdenador">
            <div class="mensaje-ordenador">
                <div class="icono-movil">❗</div>
                <h1 class="titulo-ordenador">Experiencia optimizada para móviles</h1>
                <p class="texto-ordenador">
                    Has visto nuestra animación inicial, pero para continuar con la verificación completa,
                    te recomendamos abrir esta página desde un dispositivo móvil.<br><br>
                    Nuestro contenido está diseñado específicamente para smartphones.
                </p>
                <div class="icono-movil"></div>
                <p class="texto-ordenador">
                 
                </p>
            </div>
            <div class="marca-agua marca-agua-ordenador">© Derechos reservados ezahats</div>
        </div>

        <!-- Pantalla para móvil -->
        <div class="pantalla-movil" id="pantallaMovil">
            <div class="fondo-capa-1"></div>
            <div class="fondo-capa-2" id="fondoCapa2"></div>

            <div class="imagenes-contenedor">
                <img src="/static/img/Rayoo.svg"               alt="Rayo"          class="imagen-posicionada rayo"               id="rayo">
                <img src="/static/img/EzahatsLogo.svg"          alt="Logo"          class="imagen-posicionada logo-principal">
                <img src="/static/img/Nube2.svg"                alt="Nube 2"        class="imagen-posicionada nube-2">
                <img src="/static/img/Nube1.svg"                alt="Nube 1"        class="imagen-posicionada nube-1-1">
                <img src="/static/img/Nube3.svg"                alt="Nube 3"        class="imagen-posicionada nube-3">
                <img src="/static/img/Nube1.svg"                alt="Nube 1"        class="imagen-posicionada nube-1-2">
                <img src="/static/img/Nube1.svg"                alt="Nube 1"        class="imagen-posicionada nube-1-3">
                <img src="/static/img/LetrasAutenticidad.svg"  alt="Autenticidad"  class="imagen-posicionada autenticidad">
                <img src="/static/img/SelloCromoEzaHats.svg"   alt="Sello"         class="imagen-posicionada sello"             id="selloImagen">
                <img src="/static/img/Firma1.svg"               alt="Firma1"        class="imagen-posicionada firma1">
                <img src="/static/img/Firma2.svg"               alt="Firma2"        class="imagen-posicionada firma2">
                <img src="/static/img/Lado1.svg"                alt="LadoA 14.45°"  class="imagen-posicionada ladoa-rotacion-14">
                <img src="/static/img/Lado2.svg"                alt="LadoA 17.76°"  class="imagen-posicionada ladoa-rotacion-17">
            </div>
        </div>
    </div>

    <!-- MODAL -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="modal-close-area" id="modalCloseArea"></div>
        <div class="modal-container">
            <img src="/static/img/SelloCromoEzaHats.svg" alt="Sello" class="modal-sello-flotante" id="modalSello">

            <div class="modal-header">
                <h2 class="modal-title">VERIFICACIÓN DE AUTENTICIDAD</h2>
                <div class="modal-subtitle">Certificado Digital EzaHats</div>
            </div>

            <div class="modal-content">
                <div class="modal-section">
                    <p class="modal-text">
                        Este documento certifica la autenticidad de tu Gorra EzaHats. Cada pieza es única y ha sido verificada mediante nuestro sistema de seguridad.
                    </p>
                </div>

                <div class="modal-section">
                    <h3 class="modal-section-title">DETALLES DE VERIFICACIÓN</h3>
                    <div class="modal-details">
                        <p><strong>Número de Serie:</strong> EZH-2026-x8k3p9q2</p>
                        <p><strong>Fecha de Producción:</strong></p>
                        <p><strong>Material:</strong> Lana 100% Premium</p>
                        <p><strong>Color:</strong> Negro Carbón</p>
                        <p><strong>Talla:</strong> Unitalla</p>
                    </div>
                </div>

                <div class="modal-section">
                    <h3 class="modal-section-title">GARANTÍAS INCLUIDAS</h3>
                    <ul class="modal-list">
                        <li>Autenticidad garantizada de por vida</li>
                        <li>Certificado de origen</li>
                    </ul>
                </div>

                <div class="modal-section">
                    <h3 class="modal-section-title">INSTRUCCIONES DE CUIDADO</h3>
                    <p class="modal-text">
                        Para mantener tu Gorra en perfectas condiciones, evita la exposición prolongada al sol y la humedad. Limpia solo con paño seco y guarda en su estuche original.
                    </p>
                </div>

                <div class="modal-copyright">
                    <p class="copyright-text">
                        <span class="copyright-symbol">©</span> <strong>EZAhats.</strong> Todos los derechos reservados.<br>
                        Los diseños de la gorra "Tu decides", los logotipos angelical e infernal, y la frase "Tu Decides" son propiedad intelectual y marcas registradas de EZAhats. La reproducción no autorizada está prohibida. Este sistema de verificación es el único método oficial para confirmar la autenticidad de los productos de la marca.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const animacionInicial = document.getElementById('animacionInicial');
            const contenidoDespues = document.getElementById('contenidoDespues');
            const pantallaOrdenador = document.getElementById('pantallaOrdenador');
            const pantallaMovil = document.getElementById('pantallaMovil');
            const selloImagen = document.getElementById('selloImagen');
            const modalOverlay = document.getElementById('modalOverlay');
            const modalSello = document.getElementById('modalSello');
            const modalCloseArea = document.getElementById('modalCloseArea');

            function esDispositivoMovil() {
                return /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
                    || window.innerWidth <= 768;
            }

            function abrirModal() {
                modalOverlay.style.display = 'flex';
                requestAnimationFrame(() => {
                    requestAnimationFrame(() => modalOverlay.classList.add('active'));
                });
                document.body.style.overflow = 'hidden';
            }

            function cerrarModal() {
                modalOverlay.classList.remove('active');
                setTimeout(() => { modalOverlay.style.display = 'none'; }, 300);
                document.body.style.overflow = 'hidden';
            }

            if (selloImagen) {
                selloImagen.addEventListener('click', abrirModal);
                selloImagen.style.cursor = 'pointer';
            }
            if (modalSello)     modalSello.addEventListener('click', cerrarModal);
            if (modalCloseArea) modalCloseArea.addEventListener('click', cerrarModal);
            document.addEventListener('keydown', e => { if (e.key === 'Escape') cerrarModal(); });

            window.open    = () => null;
            window.alert   = msg => console.log('Alert bloqueado:', msg);
            window.confirm = ()  => true;
            window.prompt  = (m, d) => d || '';

            document.addEventListener('touchmove', e => {
                if (!modalOverlay.classList.contains('active')) e.preventDefault();
            }, { passive: false });

            document.addEventListener('wheel', e => {
                if (!modalOverlay.classList.contains('active')) e.preventDefault();
            }, { passive: false });

            ['gesturestart','gesturechange','gestureend','contextmenu'].forEach(evt =>
                document.addEventListener(evt, e => e.preventDefault())
            );

            document.addEventListener('selectstart', e => {
                if (!e.target.isContentEditable &&
                    e.target.tagName !== 'INPUT' &&
                    e.target.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                }
            });

            const observer = new MutationObserver(mutations => {
                mutations.forEach(m => m.addedNodes.forEach(node => {
                    if (node.nodeType !== 1) return;
                    const id = (node.id || '').toLowerCase();
                    const cn = (node.className || '').toLowerCase();
                    if (id === 'modaloverlay' || cn.includes('modal-overlay')) return;
                    if (
                        node.tagName === 'DIALOG' ||
                        id.includes('popup') || id.includes('modal') || id.includes('dialog') ||
                        cn.includes('popup') || cn.includes('modal') || cn.includes('dialog') ||
                        node.getAttribute('role') === 'dialog' ||
                        node.getAttribute('aria-modal') === 'true'
                    ) {
                        node.style.display = 'none';
                        node.remove();
                    }
                }));
            });
            observer.observe(document.body, { childList: true, subtree: true });

            setTimeout(() => {
                animacionInicial.style.display = 'none';
                contenidoDespues.style.display = 'block';

                if (esDispositivoMovil()) {
                    pantallaMovil.style.display = 'flex';
                    pantallaOrdenador.style.display = 'none';
                    requestAnimationFrame(() => pantallaMovil.classList.add('visible'));
                } else {
                    pantallaOrdenador.style.display = 'flex';
                    pantallaMovil.style.display = 'none';
                }
            }, 4000);

            window.addEventListener('resize', () => {
                if (contenidoDespues.style.display !== 'block') return;
                if (esDispositivoMovil()) {
                    pantallaMovil.style.display = 'flex';
                    pantallaOrdenador.style.display = 'none';
                } else {
                    pantallaOrdenador.style.display = 'flex';
                    pantallaMovil.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>

<?php
// Fin del archivo PHP
?>