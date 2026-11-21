/**
 * proximamente3d.js — EzaHats
 * Logo 3D para las páginas EzaHatsVerificacion*.php
 *
 *  - Gira solo (AUTO_DEG_PER_SEC)
 *  - Arrastrar (mouse o dedo) lo gira en X/Y con inercia
 *  - Al soltar, la inclinación regresa suave y retoma el giro automático
 *  - Doble clic / doble toque: giro rápido con destello
 *  - Fondo de estrellas con paralaje
 *
 * Requiere three.js r128 cargado antes (window.THREE).
 */
(function () {
    'use strict';

    var AUTO_DEG_PER_SEC = 22;
    var AUTO_SPEED  = (AUTO_DEG_PER_SEC * Math.PI) / 180;
    var MODEL_URL   = '/static/img/LogoEzahats.gltf';
    var LOADER_URL  = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';

    /* ------------------------------------------------------------------
       Título: separa "PRÓXIMAMENTE" en letras animadas
       ------------------------------------------------------------------ */
    var title = document.querySelector('.title');
    if (title) {
        var text = title.textContent.trim();
        title.setAttribute('data-text', text);
        title.setAttribute('aria-label', text);
        title.textContent = '';
        text.split('').forEach(function (c, i) {
            var s = document.createElement('span');
            s.className = 'ch';
            s.setAttribute('aria-hidden', 'true');
            s.textContent = c === ' ' ? ' ' : c;
            s.style.animationDelay = (0.25 + i * 0.06) + 's';
            title.appendChild(s);
        });
    }

    /* ------------------------------------------------------------------
       Fondo de estrellas (canvas 2D) con paralaje al mover el puntero
       ------------------------------------------------------------------ */
    var pointer = { x: 0, y: 0, sx: 0, sy: 0 };   // -1..1, suavizado en sx/sy
    window.addEventListener('pointermove', function (e) {
        pointer.x = (e.clientX / window.innerWidth)  * 2 - 1;
        pointer.y = (e.clientY / window.innerHeight) * 2 - 1;
    });

    var stars = document.getElementById('stars');
    var sctx  = stars ? stars.getContext('2d') : null;
    var starList = [];

    function resizeStars() {
        if (!stars) return;
        var dpr = Math.min(window.devicePixelRatio || 1, 2);
        stars.width  = window.innerWidth  * dpr;
        stars.height = window.innerHeight * dpr;
        sctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        var count = Math.round((window.innerWidth * window.innerHeight) / 9000);
        starList = [];
        for (var i = 0; i < count; i++) {
            starList.push({
                x: Math.random() * window.innerWidth,
                y: Math.random() * window.innerHeight,
                z: Math.random() * 0.9 + 0.1,          // profundidad
                r: Math.random() * 1.1 + 0.2,
                t: Math.random() * Math.PI * 2          // fase de parpadeo
            });
        }
    }

    function drawStars(time) {
        if (!sctx) return;
        var w = window.innerWidth, h = window.innerHeight;
        sctx.clearRect(0, 0, w, h);
        for (var i = 0; i < starList.length; i++) {
            var s = starList[i];
            s.y -= s.z * 0.12;                         // deriva lenta hacia arriba
            if (s.y < -4) { s.y = h + 4; s.x = Math.random() * w; }
            var px = s.x - pointer.sx * 18 * s.z;
            var py = s.y - pointer.sy * 18 * s.z;
            var a  = (0.25 + 0.55 * s.z) * (0.6 + 0.4 * Math.sin(time * 0.0015 + s.t));
            sctx.beginPath();
            sctx.arc(px, py, s.r * s.z + 0.2, 0, Math.PI * 2);
            sctx.fillStyle = 'rgba(242,240,236,' + a.toFixed(3) + ')';
            sctx.fill();
        }
    }

    resizeStars();
    window.addEventListener('resize', resizeStars);

    /* ------------------------------------------------------------------
       Escena 3D
       ------------------------------------------------------------------ */
    var stage  = document.getElementById('stage');
    var canvas = document.getElementById('logo3d');
    var hint   = document.getElementById('hint');
    var loader = document.getElementById('loader');
    var floor  = document.getElementById('floor');
    var flash  = document.getElementById('flash');

    var hasGL = !!(window.THREE && stage && canvas);
    var renderer, scene, camera, pivot, model, keyLight, glow;

    if (hasGL) {
        try {
            renderer = new THREE.WebGLRenderer({ canvas: canvas, alpha: true, antialias: true, powerPreference: 'high-performance' });
        } catch (err) {
            hasGL = false;
        }
    }

    if (hasGL) {
        renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
        renderer.outputEncoding = THREE.sRGBEncoding;
        renderer.toneMapping = THREE.ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.15;

        scene  = new THREE.Scene();
        camera = new THREE.PerspectiveCamera(36, 1, 0.01, 200);
        camera.position.set(0, 0, 5.2);

        // Entorno de "estudio" generado en código para reflejos tipo cromo
        var pmrem = new THREE.PMREMGenerator(renderer);
        var envScene = new THREE.Scene();
        envScene.background = new THREE.Color(0x050505);
        var panelMat = new THREE.MeshBasicMaterial({ color: 0xffffff, side: THREE.DoubleSide });
        var warmMat  = new THREE.MeshBasicMaterial({ color: 0xc8b99a, side: THREE.DoubleSide });
        [[0, 6, 0, -Math.PI / 2, 0, 10, 4, panelMat],
         [6, 1, 2, 0, -Math.PI / 2, 3, 8, panelMat],
         [-6, 0, 1, 0, Math.PI / 2, 2, 6, warmMat],
         [0, -1, -7, 0, 0, 8, 1.2, panelMat]].forEach(function (p) {
            var m = new THREE.Mesh(new THREE.PlaneGeometry(p[5], p[6]), p[7]);
            m.position.set(p[0], p[1], p[2]);
            m.rotation.set(p[3], p[4], 0);
            envScene.add(m);
        });
        scene.environment = pmrem.fromScene(envScene, 0.04).texture;
        pmrem.dispose();

        scene.add(new THREE.AmbientLight(0xf5efe6, 0.55));
        keyLight = new THREE.DirectionalLight(0xffffff, 2.0);
        keyLight.position.set(3, 4, 5);
        scene.add(keyLight);
        var fill = new THREE.DirectionalLight(0xc8b99a, 0.9);
        fill.position.set(-4, 0, 2);
        scene.add(fill);
        var rim = new THREE.DirectionalLight(0xffffff, 0.8);
        rim.position.set(0, -3, -4);
        scene.add(rim);
        // Luz que sigue al puntero: el brillo "persigue" tu dedo
        glow = new THREE.PointLight(0xffffff, 1.2, 12);
        glow.position.set(0, 0, 3);
        scene.add(glow);

        pivot = new THREE.Group();      // inclinación (X) + flotación
        scene.add(pivot);

        var resize = function () {
            var w = stage.clientWidth, h = stage.clientHeight;
            renderer.setSize(w, h, false);
            camera.aspect = w / h;
            camera.updateProjectionMatrix();
        };
        resize();
        window.addEventListener('resize', resize);

        var s = document.createElement('script');
        s.src = LOADER_URL;
        s.onload = function () {
            new THREE.GLTFLoader().load(MODEL_URL, function (gltf) {
                model = gltf.scene;
                var box = new THREE.Box3().setFromObject(model);
                model.position.sub(box.getCenter(new THREE.Vector3()));
                var size = box.getSize(new THREE.Vector3());
                var holder = new THREE.Group();
                holder.add(model);
                holder.scale.setScalar(2.7 / Math.max(size.x, size.y, size.z));
                model.traverse(function (o) {
                    if (o.isMesh && o.material && 'envMapIntensity' in o.material) {
                        o.material.envMapIntensity = 1.1;
                        o.material.needsUpdate = true;
                    }
                });
                pivot.add(holder);
                model = holder;
                intro = 0;
                if (loader) loader.classList.add('done');
                setTimeout(function () { if (hint && !interacted) hint.classList.add('show'); }, 1400);
            }, undefined, function () {
                if (loader) loader.classList.add('done');
            });
        };
        document.head.appendChild(s);
    } else if (loader) {
        loader.classList.add('done');
    }

    /* ------------------------------------------------------------------
       Interacción: arrastrar con inercia
       ------------------------------------------------------------------ */
    var dragging = false, interacted = false;
    var lastX = 0, lastY = 0, lastT = 0;
    var velY = AUTO_SPEED;   // rad/s alrededor del eje vertical
    var tiltX = 0, velX = 0; // inclinación hacia adelante/atrás
    var rotY = 0;
    var intro = -1;          // -1 = esperando modelo, 0..1 = animación de entrada
    var lastTap = 0;
    var boost = 0;

    function onDown(e) {
        if (!model) return;
        dragging = true;
        lastX = e.clientX; lastY = e.clientY; lastT = performance.now();
        stage.classList.add('dragging');
        if (stage.setPointerCapture) stage.setPointerCapture(e.pointerId);

        var now = performance.now();
        if (now - lastTap < 320) spinBurst();
        lastTap = now;

        if (!interacted) {
            interacted = true;
            if (hint) hint.classList.remove('show');
        }
    }

    function onMove(e) {
        if (!dragging) return;
        var now = performance.now();
        var dt = Math.max((now - lastT) / 1000, 0.008);
        var dx = e.clientX - lastX;
        var dy = e.clientY - lastY;
        rotY  += dx * 0.011;
        tiltX += dy * 0.008;
        tiltX  = Math.max(-0.9, Math.min(0.9, tiltX));
        velY = (dx * 0.011) / dt;
        velX = (dy * 0.008) / dt;
        lastX = e.clientX; lastY = e.clientY; lastT = now;
    }

    function onUp() {
        if (!dragging) return;
        dragging = false;
        stage.classList.remove('dragging');
        // Si soltó sin mover, conserva la dirección pero no frena del todo
        if (performance.now() - lastT > 80) { velY *= 0.2; velX = 0; }
        velY = Math.max(-25, Math.min(25, velY));
    }

    function spinBurst() {
        boost = 1;
        velY = (velY >= 0 ? 1 : -1) * 18;
        if (flash) {
            flash.classList.remove('go');
            void flash.offsetWidth;
            flash.classList.add('go');
        }
        if (navigator.vibrate) navigator.vibrate(12);
    }

    if (stage) {
        stage.addEventListener('pointerdown', onDown);
        stage.addEventListener('pointermove', onMove);
        stage.addEventListener('pointerup', onUp);
        stage.addEventListener('pointercancel', onUp);
        stage.addEventListener('lostpointercapture', onUp);
        stage.addEventListener('dblclick', function (e) { e.preventDefault(); });
    }

    /* ------------------------------------------------------------------
       Bucle de animación
       ------------------------------------------------------------------ */
    var prev = performance.now();

    function easeOutBack(t) {
        var c1 = 1.70158, c3 = c1 + 1;
        return 1 + c3 * Math.pow(t - 1, 3) + c1 * Math.pow(t - 1, 2);
    }

    function frame(now) {
        requestAnimationFrame(frame);
        var dt = Math.min((now - prev) / 1000, 0.05);
        prev = now;

        pointer.sx += (pointer.x - pointer.sx) * 0.05;
        pointer.sy += (pointer.y - pointer.sy) * 0.05;
        drawStars(now);

        if (!hasGL) return;

        if (model) {
            if (!dragging) {
                // Inercia que regresa suave al giro automático
                var target = velY >= 0 ? AUTO_SPEED : -AUTO_SPEED;
                velY += (target - velY) * (1 - Math.exp(-dt * 1.6));
                rotY += velY * dt;

                // La inclinación vuelve a 0 como un resorte
                velX += (-tiltX * 40 - velX * 7) * dt;
                tiltX += velX * dt;
            }

            boost = Math.max(0, boost - dt * 1.4);

            // Entrada: crece desde 0 con rebote
            var sIntro = 1;
            if (intro >= 0 && intro < 1) {
                intro = Math.min(1, intro + dt / 1.3);
                sIntro = easeOutBack(intro);
            }

            var bob = Math.sin(now * 0.0012) * 0.08;
            model.rotation.y = rotY + (1 - sIntro) * -Math.PI;
            pivot.rotation.x = tiltX + pointer.sy * 0.08;
            pivot.rotation.z = -pointer.sx * 0.05;
            pivot.position.y = bob;
            pivot.scale.setScalar(Math.max(sIntro, 0.0001) * (1 + boost * 0.08));

            if (floor) {
                var k = 1 - bob * 2.2;
                floor.style.transform = 'translateX(-50%) scale(' + k.toFixed(3) + ')';
                floor.style.opacity = (0.55 + bob * 3 + boost * 0.4).toFixed(3);
            }
        }

        glow.position.x = pointer.sx * 3;
        glow.position.y = -pointer.sy * 3;
        glow.intensity  = 1.2 + boost * 3;

        renderer.render(scene, camera);
    }

    requestAnimationFrame(frame);
})();
