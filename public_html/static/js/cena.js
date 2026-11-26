/* EzaHats — La Última Cena animada (página blanca).
   Coreografía al entrar:
     1. La mesa brota de una mancha de tinta.
     2. Un haz cae desde la línea del círculo y aparece Jesús con su aureola dorada.
     3. Los apóstoles aparecen de dos en dos, de dentro hacia fuera: cae una gota de
        tinta en cada asiento, salpica y el apóstol “se revela” desde la mancha.
     4. Final: ola que recorre a los trece, la aureola late y el círculo lanza ondas.
   Una cámara acompaña todo: empieza cerca de Jesús, se aleja a medida que llegan
   y al final vuelve a acercarse a Jesús. */
(function () {
    var escena = document.getElementById('escena');
    if (!escena) return;
    var raiz = document.documentElement;
    var reducido = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var IMG = 'static/img/cena/';

    /* ---------- Tiempos (segundos desde que se entra) ---------- */
    var T_MESA = 1.3, T_HAZ = 2.4, T_JESUS = 2.9, T_PAR1 = 4.6, PASO = 0.85;
    var T_FINAL = T_PAR1 + PASO * 5 + 1.7;

    /* ---------- Asientos: orden de “La Última Cena” de Leonardo ----------
       De izquierda a derecha (mirando el cuadro):
         Bartolomé · Santiago el Menor · Andrés | Judas · Pedro · Juan | JESÚS |
         Tomás · Santiago el Mayor · Felipe | Mateo · Judas Tadeo · Simón
       Cada par (de dentro hacia fuera): [izquierda, derecha]
       Cada asiento: [archivo, espejo, atrás, nombre] */
    var PARES = [
        [['apostol-11', 0, 0, 'Juan'],              ['apostol-05', 1, 1, 'Tomás']],
        [['apostol-10', 0, 1, 'Pedro'],             ['apostol-07', 1, 0, 'Santiago el Mayor']],
        [['apostol-09', 0, 0, 'Judas Iscariote'],   ['apostol-01', 0, 1, 'Felipe']],
        [['apostol-02', 0, 0, 'Andrés'],            ['apostol-06', 0, 0, 'Mateo']],
        [['apostol-04', 0, 1, 'Santiago el Menor'], ['apostol-03', 0, 1, 'Judas Tadeo']],
        [['apostol-08', 0, 0, 'Bartolomé'],         ['apostol-12', 0, 0, 'Simón']]
    ];
    var SEP = [9.6, 16, 22.4, 30.6, 37, 43.4];     // distancia al centro (en % del ancho de la mesa)

    /* Medidas en "em" (1em = 1% del ancho de la mesa).
       BASE: los apóstoles se hunden detrás del mantel para verse sentados a la mesa. */
    var CABEZA = 21, BASE = 23.1, BASE_J = 23.5, ALTO = 13, ALTO_J = 18;

    /* ---------- Construcción ---------- */
    var cena = el('div', 'cena');
    var camara = el('div', 'camara', cena);

    var haz = el('div', 'haz', camara);
    haz.style.setProperty('--t', T_HAZ + 's');

    var asientos = [];   // para recolocarlos según la pantalla

    var jesus = asiento('jesus', 0, 30, T_JESUS, true);
    asientos.push({ el: jesus, jesus: true });
    var luz = el('div', 'gloria', jesus);
    el('div', 'rayos', luz);
    var aureola = svg('<circle class="au a1" cx="50" cy="50" r="46" pathLength="1"/><circle class="au a2" cx="50" cy="50" r="40" pathLength="1"/>');
    aureola.setAttribute('class', 'aureola');
    luz.appendChild(aureola);

    PARES.forEach(function (par, i) {
        var t = T_PAR1 + i * PASO;
        par.forEach(function (s, lado) {
            var atras = s[2];                         // algunos van un poco más atrás, como en el cuadro
            var z = 28 - i * 2 - (atras ? 1 : 0);
            var a = asiento(s[0], s[1], z, t + lado * 0.12, false, i + 1);
            a.dataset.nombre = s[3];
            asientos.push({ el: a, i: i, lado: lado, atras: atras });
        });
    });

    var mesa = el('div', 'mesa', camara);
    mesa.style.setProperty('--t', T_MESA + 's');
    el('div', 'sombra-mesa', mesa);
    var img = el('img', '', mesa);
    img.src = IMG + 'mesa.webp'; img.alt = ''; img.decoding = 'async'; img.draggable = false;

    escena.appendChild(cena);

    function el(tag, clase, padre) {
        var e = document.createElement(tag);
        if (clase) e.className = clase;
        if (padre) padre.appendChild(e);
        return e;
    }
    function svg(html) {
        var s = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        s.setAttribute('viewBox', '0 0 100 100');
        s.innerHTML = html;
        return s;
    }

    function asiento(nombre, espejo, z, t, esJesus, distancia) {
        var a = el('div', 'asiento' + (esJesus ? ' es-jesus' : ''), camara);
        a.style.zIndex = z;
        a.style.setProperty('--t', t + 's');
        a.style.setProperty('--ola', (T_FINAL + (distancia || 0) * 0.09).toFixed(2) + 's');

        if (!esJesus) {
            el('span', 'gota', a);
            el('span', 'onda-tinta', a);
            var salp = el('div', 'salpicon', a);
            for (var k = 0; k < 9; k++) {
                var p = el('i', '', salp);
                var ang = -175 + Math.random() * 170;   // hacia arriba y a los lados (abajo está la mesa)
                p.style.setProperty('--a', ang.toFixed(0) + 'deg');
                p.style.setProperty('--r', (4 + Math.random() * 6).toFixed(1) + 'em');
                p.style.setProperty('--s', (0.18 + Math.random() * 0.45).toFixed(2) + 'em');
                p.style.setProperty('--fin', (0.15 + Math.random() * 0.35).toFixed(2));
            }
        }

        var cuerpo = el('div', 'cuerpo', a);
        cuerpo.style.setProperty('--resp', (5 + Math.random() * 3).toFixed(1) + 's');
        cuerpo.style.setProperty('--resp-d', (Math.random() * -6).toFixed(1) + 's');
        var f = el('img', 'fig' + (espejo ? ' espejo' : ''), cuerpo);
        f.src = IMG + nombre + '.webp';
        f.alt = '';
        f.decoding = 'async';
        f.draggable = false;
        return a;
    }

    /* ---------- Distribución según la pantalla ----------
       Misma disposición en PC y teléfono (separados, como en el cuadro).
       Al terminar la animación la cámara se acerca a Jesús: él queda grande al centro,
       la mesa abajo y el arco arriba. Nada se puede arrastrar ni acercar. */
    var u, pasos = [], paso = 0, cerca = { z: 1, ty: 0 }, enCerca = false;
    var ESC = 0.9;   // tamaño de las figuras (más chicas = menos amontonadas)

    function medir() {
        var vw = innerWidth, vh = innerHeight;
        var vertical = vw / vh < 0.9;
        var ancho = vertical ? Math.min(vw * 1.15, vh * 0.9) : Math.min(1500, vw * 1.0, vh * 1.62);
        u = ancho / 100;
        var mesaY = vh * 0.6;
        var top = mesaY - CABEZA * u;
        cena.style.fontSize = u + 'px';
        cena.style.top = top + 'px';

        asientos.forEach(function (a) {
            var s = a.el.style;
            if (a.jesus) {
                s.left = '50em'; s.bottom = BASE_J + 'em'; s.setProperty('--h', (ALTO_J * ESC) + 'em');
                return;
            }
            var d = SEP[a.i];
            s.left = (a.lado ? 50 + d : 50 - d) + 'em';
            s.bottom = (a.atras ? BASE + 1 : BASE) + 'em';
            s.setProperty('--h', (ALTO * ESC * (a.atras ? 0.95 : 1)) + 'em');
        });
        var altoJ = ALTO_J * ESC;
        var origenY = 46.6 - BASE_J - altoJ * 0.5;              // centro de Jesús (em desde arriba)
        haz.style.bottom = (BASE_J + altoJ) + 'em';             // el haz termina sobre su cabeza
        camara.style.transformOrigin = '50em ' + origenY + 'em';

        // Zoom para cada momento: cerca de Jesús y alejándose con cada par
        var zj = Math.min(2.4, (Math.min(vw, vh * 1.2) * 0.42) / (altoJ * 1.08 * u));
        pasos = [zj * 1.3, zj];
        SEP.forEach(function (s) {
            pasos.push(Math.min(zj, (vw * 0.47) / ((s + 7 * ESC) * u)));
        });
        var extremo = (SEP[5] + 6.5 * ESC) * 2 * u;             // de un apóstol de la punta al otro
        pasos.push(Math.min(1, (vw * 0.98) / extremo));          // los 13 a la vista

        // Vista final cercana (como el ejemplo): Jesús ocupa ~la mitad del ancho en el
        // teléfono y ~45% del alto en PC; la mesa queda abajo, el arco arriba.
        var anchoJ = altoJ * 1.0855 * u, altoJpx = altoJ * u;
        var z = vertical ? (vw * 0.56) / anchoJ : (vh * 0.46) / altoJpx;
        z = Math.min(z, (vw * 0.62) / anchoJ, (vh * 0.5) / altoJpx);
        var oy = top + origenY * u;                              // centro de Jesús en pantalla
        var mesaZ = oy + (mesaY - oy) * z;                       // dónde quedaría la mesa con ese zoom
        cerca = { z: z, ty: vh * (vertical ? 0.6 : 0.64) - mesaZ };
    }

    function camaraA(z, dur, curva, ty) {
        camara.style.transition = dur ? 'transform ' + dur + 's ' + (curva || 'cubic-bezier(.45,0,.2,1)') : 'none';
        camara.style.transform = 'translateY(' + (ty || 0).toFixed(1) + 'px) scale(' + z.toFixed(4) + ')';
    }
    function irCerca(dur) {
        enCerca = true;
        camaraA(cerca.z, dur, 'cubic-bezier(.65,0,.25,1)', cerca.ty);
    }

    medir();
    camaraA(pasos[0], 0);

    window.addEventListener('resize', function () {
        medir();
        if (enCerca) irCerca(0);
        else camaraA(pasos[Math.min(paso, pasos.length - 1)], 0);
    });

    /* ---------- Arranque al entrar ---------- */
    var iniciado = false;
    function iniciar() {
        if (iniciado) return;
        iniciado = true;
        if (reducido) { irCerca(0); return; }

        var agenda = [[0.05, 1, 3.2]];                              // acercamiento lento a Jesús
        SEP.forEach(function (s, i) { agenda.push([T_PAR1 + i * PASO - 0.35, i + 2, 1.1]); });
        agenda.push([T_FINAL - 0.2, pasos.length - 1, 1.8]);          // se aleja: los 13 a la vista
        agenda.forEach(function (a) {
            setTimeout(function () { paso = a[1]; camaraA(pasos[paso], a[2]); }, a[0] * 1000);
        });
        setTimeout(function () { irCerca(3.2); }, (T_FINAL + 2.6) * 1000);   // zoom final hacia Jesús
    }

    if (raiz.classList.contains('desbloqueado')) iniciar();
    else new MutationObserver(function (m, obs) {
        if (raiz.classList.contains('desbloqueado')) { obs.disconnect(); iniciar(); }
    }).observe(raiz, { attributes: true, attributeFilter: ['class'] });

    /* ---------- Sin zoom ---------- */
    // Pellizco y doble toque (Safari en iPhone ignora user-scalable=no)
    ['gesturestart', 'gesturechange', 'gestureend'].forEach(function (ev) {
        document.addEventListener(ev, function (e) { e.preventDefault(); }, { passive: false });
    });
    document.addEventListener('touchmove', function (e) {
        if (e.touches.length > 1) e.preventDefault();
    }, { passive: false });
    var ultimoToque = 0;
    document.addEventListener('touchend', function (e) {
        var ahora = Date.now();
        var t = e.target.tagName;
        if (ahora - ultimoToque < 320 && t !== 'INPUT' && t !== 'BUTTON') e.preventDefault();
        ultimoToque = ahora;
    }, { passive: false });
    // Ctrl + rueda y Ctrl + / - / 0 en PC
    window.addEventListener('wheel', function (e) { if (e.ctrlKey) e.preventDefault(); }, { passive: false });
    window.addEventListener('keydown', function (e) {
        if ((e.ctrlKey || e.metaKey) && ['+', '-', '=', '0', 'Add', 'Subtract'].indexOf(e.key) !== -1) e.preventDefault();
    });
})();
