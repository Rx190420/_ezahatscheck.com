/**
 * logo3d.js — EzaHats
 * Rotación controlada por tiempo real (delta time)
 * Cambia DEGREES_PER_SECOND para ajustar velocidad
 */
(function () {
    'use strict';

    const DEGREES_PER_SECOND = 15; 
    const RAD_PER_SEC = (DEGREES_PER_SECOND * Math.PI) / 180;

    const wrap   = document.getElementById('heroLogo3dWrap');
    const canvas = document.getElementById('heroLogo3d');
    const hint   = document.querySelector('.logo3d-hint');
    if (!wrap || !canvas) return;

    const SIZE = wrap.offsetWidth || 520;
    const DPR  = Math.min(window.devicePixelRatio || 1, 2);

    canvas.width  = SIZE * DPR;
    canvas.height = SIZE * DPR;

    const renderer = new THREE.WebGLRenderer({
        canvas,
        alpha: true,
        antialias: true,
        powerPreference: 'high-performance'
    });
    renderer.setPixelRatio(DPR);
    renderer.setSize(SIZE, SIZE, false);
    renderer.outputEncoding = THREE.sRGBEncoding;
    renderer.toneMapping    = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    const scene  = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, 0.01, 200);
    camera.position.set(0, 0, 5);

    scene.add(new THREE.AmbientLight(0xf5efe6, 0.9));

    const keyLight = new THREE.DirectionalLight(0xffffff, 2.2);
    keyLight.position.set(3, 4, 5);
    scene.add(keyLight);

    const fillLight = new THREE.DirectionalLight(0xc8b99a, 1.0);
    fillLight.position.set(-4, 0, 2);
    scene.add(fillLight);

    const rimLight = new THREE.DirectionalLight(0xffffff, 0.5);
    rimLight.position.set(0, -3, -4);
    scene.add(rimLight);

    const loaderScript = document.createElement('script');
    loaderScript.src = 'https://cdn.jsdelivr.net/npm/three@0.128.0/examples/js/loaders/GLTFLoader.js';

    loaderScript.onload = () => {
        const loader = new THREE.GLTFLoader();
        loader.load(
            'static/img/LogoEzahats.gltf',
            function (gltf) {
                const model = gltf.scene;

                const box    = new THREE.Box3().setFromObject(model);
                const center = box.getCenter(new THREE.Vector3());
                const sizeV  = box.getSize(new THREE.Vector3());
                model.position.sub(center);

                const maxDim = Math.max(sizeV.x, sizeV.y, sizeV.z);
                model.scale.setScalar(2.8 / maxDim);

                scene.add(model);
                startLoop(model);
            },
            undefined,
            err => console.error('[logo3d] Error al cargar GLTF:', err)
        );
    };

    document.head.appendChild(loaderScript);

    /* Interaccion */
    let isDragging    = false;
    let prevX         = 0;
    let manualVelY    = 0;
    let hasInteracted = false;

    canvas.addEventListener('mousedown', e => {
        isDragging = true; prevX = e.clientX; manualVelY = 0;
        canvas.style.cursor = 'grabbing';
    });
    window.addEventListener('mousemove', e => {
        if (!isDragging) return;
        const dx = e.clientX - prevX;
        manualVelY = dx * 0.012;
        prevX = e.clientX;
        if (!hasInteracted && Math.abs(dx) > 3) {
            hasInteracted = true;
            if (hint) hint.classList.add('hide');
        }
    });
    window.addEventListener('mouseup', () => { isDragging = false; canvas.style.cursor = 'grab'; });

    canvas.addEventListener('touchstart', e => {
        isDragging = true; prevX = e.touches[0].clientX; manualVelY = 0;
        e.preventDefault();
    }, { passive: false });
    window.addEventListener('touchmove', e => {
        if (!isDragging) return;
        const dx = e.touches[0].clientX - prevX;
        manualVelY = dx * 0.012;
        prevX = e.touches[0].clientX;
        if (!hasInteracted && Math.abs(dx) > 3) {
            hasInteracted = true;
            if (hint) hint.classList.add('hide');
        }
        e.preventDefault();
    }, { passive: false });
    window.addEventListener('touchend', () => { isDragging = false; });

    /* Loop con delta time */
    function startLoop(model) {
        let lastTime = performance.now();

        function animate() {
            requestAnimationFrame(animate);

            const now   = performance.now();
            const delta = Math.min((now - lastTime) / 1000, 0.1);
            lastTime = now;

            if (isDragging) {
                model.rotation.y += manualVelY;
            } else if (Math.abs(manualVelY) > 0.0005) {
                model.rotation.y += manualVelY;
                manualVelY *= 0.92;
            } else {
                model.rotation.y += RAD_PER_SEC * delta;
                manualVelY = 0;
            }

            renderer.render(scene, camera);
        }

        animate();
    }

    window.addEventListener('resize', () => {
        const newSize = wrap.offsetWidth || 520;
        canvas.width  = newSize * DPR;
        canvas.height = newSize * DPR;
        renderer.setSize(newSize, newSize, false);
        camera.updateProjectionMatrix();
    }, { passive: true });

})();