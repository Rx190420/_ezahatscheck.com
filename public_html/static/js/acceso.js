/* EzaHats — acceso con contraseña.
   Cada página define antes de este script:
     VERIF_ID    -> id de la página
     ACCESO_HASH -> SHA-256 de  VERIF_ID + ':' + contraseña  (en hexadecimal)
   La sesión queda abierta hasta cerrar la pestaña (sessionStorage). */
(function () {
    var CLAVE_SESION = 'ezahats-acceso-' + VERIF_ID;

    var form    = document.getElementById('form-acceso');
    var input   = document.getElementById('clave');
    var campo   = input.parentNode;
    var mensaje = document.getElementById('mensaje');
    var boton   = form.querySelector('.entrar');
    var ver     = document.getElementById('ver');
    var fallos  = 0;

    function sha256(texto) {
        var datos = new TextEncoder().encode(texto);
        return crypto.subtle.digest('SHA-256', datos).then(function (buf) {
            return Array.prototype.map.call(new Uint8Array(buf), function (b) {
                return ('0' + b.toString(16)).slice(-2);
            }).join('');
        });
    }

    function desbloquear(animar) {
        var raiz = document.documentElement;
        if (!animar) { raiz.classList.add('desbloqueado', 'dentro'); return; }
        raiz.classList.add('abriendo');                                         // candado se abre y el campo se desvanece
        setTimeout(function () { raiz.classList.add('desbloqueado'); }, 550);  // se revela la página blanca
        setTimeout(function () { raiz.classList.add('dentro'); }, 2000);       // la página oscura deja de mostrarse
    }

    function mostrarError(txt) {
        mensaje.textContent = txt;
        campo.classList.remove('con-error');
        void campo.offsetWidth;            // reinicia la animación
        campo.classList.add('con-error');
    }

    ver.addEventListener('click', function () {
        var mostrar = input.type === 'password';
        input.type = mostrar ? 'text' : 'password';
        ver.setAttribute('aria-pressed', String(mostrar));
        ver.setAttribute('aria-label', mostrar ? 'Ocultar contraseña' : 'Mostrar contraseña');
        input.focus();
    });

    input.addEventListener('input', function () {
        mensaje.textContent = '';
        campo.classList.remove('con-error');
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        var valor = input.value;
        if (!valor) { mostrarError('Escribe la contraseña.'); return; }
        if (!window.crypto || !crypto.subtle) { mostrarError('Abre esta página con https para continuar.'); return; }

        boton.disabled = true;
        sha256(VERIF_ID + ':' + valor).then(function (hash) {
            if (hash === ACCESO_HASH) {
                try { sessionStorage.setItem(CLAVE_SESION, hash); } catch (err) {}
                input.value = '';
                input.blur();
                desbloquear(true);
                boton.disabled = false;
            } else {
                fallos++;
                // Pequeña espera creciente tras cada intento fallido
                var espera = Math.min(fallos * 400, 4000);
                mostrarError('Contraseña incorrecta.');
                input.select();
                setTimeout(function () { boton.disabled = false; }, espera);
            }
        });
    });

    // ¿Ya entró en esta pestaña?
    try {
        if (sessionStorage.getItem(CLAVE_SESION) === ACCESO_HASH) { desbloquear(false); return; }
    } catch (err) {}
    if (window.matchMedia("(pointer: fine)").matches) setTimeout(function () { input.focus({ preventScroll: true }); }, 1800);
})();
