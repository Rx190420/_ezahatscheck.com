/* EzaHats — escena animada: salpicaduras de tinta + parallax */
(function () {
    var NS = 'http://www.w3.org/2000/svg';
    var grupo = document.getElementById('salpicaduras');
    var reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* --- Salpicaduras alrededor del círculo (pseudoaleatorias, siempre iguales) --- */
    var semilla = 7;
    function azar() { semilla = (semilla * 16807) % 2147483647; return (semilla - 1) / 2147483646; }

    // Zonas donde se concentran (ángulo en grados, 0 = arriba, sentido horario)
    var zonas = [[-62, 26], [48, 22], [118, 30], [-128, 26], [180, 14]];
    zonas.forEach(function (z, zi) {
        var n = 5 + Math.floor(azar() * 4);
        for (var i = 0; i < n; i++) {
            var ang = (z[0] + (azar() - .5) * z[1] * 2) * Math.PI / 180;
            var rad = 462 + (azar() - .45) * 70;
            var c = document.createElementNS(NS, 'circle');
            c.setAttribute('cx', (500 + Math.sin(ang) * rad).toFixed(1));
            c.setAttribute('cy', (500 - Math.cos(ang) * rad).toFixed(1));
            c.setAttribute('r', (0.8 + Math.pow(azar(), 3) * 4.2).toFixed(2));
            c.style.setProperty('--o', (0.45 + azar() * 0.45).toFixed(2));
            c.style.animationDelay = (2.3 + zi * 0.12 + azar() * 0.6).toFixed(2) + 's';
            grupo.appendChild(c);
        }
    });

    if (reducido) return;

    /* --- Parallax: ratón en PC, inclinación del teléfono en Android --- */
    var raiz = document.documentElement;
    var pendiente = null;
    function mover(x, y) {
        if (pendiente) return;
        pendiente = requestAnimationFrame(function () {
            raiz.style.setProperty('--px', x.toFixed(3));
            raiz.style.setProperty('--py', y.toFixed(3));
            pendiente = null;
        });
    }

    if (window.matchMedia('(pointer: fine)').matches) {
        window.addEventListener('pointermove', function (e) {
            mover(e.clientX / innerWidth * 2 - 1, e.clientY / innerHeight * 2 - 1);
        }, { passive: true });
    } else if ('DeviceOrientationEvent' in window && typeof DeviceOrientationEvent.requestPermission !== 'function') {
        window.addEventListener('deviceorientation', function (e) {
            if (e.gamma == null) return;
            var x = Math.max(-1, Math.min(1, e.gamma / 25));
            var y = Math.max(-1, Math.min(1, (e.beta - 45) / 25));
            mover(x, y);
        }, { passive: true });
    }
})();
