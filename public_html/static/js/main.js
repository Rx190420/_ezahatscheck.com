/* ── TYPEWRITER hero-tagline — INIT INMEDIATO (antes del primer paint) ── */
(function () {
    const el = document.querySelector('.hero-tagline');
    if (!el) return;
    // Neutralizar animación CSS de inmediato para evitar el flash opacity:0
    el.style.cssText += 'animation:none!important;opacity:1!important;';
})();

/* ── Código original sin modificaciones ── */
const nav = document.getElementById('nav');
window.addEventListener('scroll', () => { nav.classList.toggle('solid', window.scrollY > 50); }, { passive: true });
const hero = document.querySelector('.hero');
window.addEventListener('scroll', () => {
    const s = window.scrollY;
    if (s < window.innerHeight) { hero.style.transform = `translateY(${s * 0.25}px)`; hero.style.opacity = String(1 - s * 0.0018); }
}, { passive: true });
const burger = document.getElementById('burger');
const navMobile = document.getElementById('navMobile');
burger.addEventListener('click', () => {
    burger.classList.toggle('open');
    navMobile.classList.toggle('open');
    document.body.style.overflow = navMobile.classList.contains('open') ? 'hidden' : '';
});
function closeMenu() {
    burger.classList.remove('open');
    navMobile.classList.remove('open');
    document.body.style.overflow = '';
}
const io = new IntersectionObserver(entries => {
    entries.forEach(e => {
        if (!e.isIntersecting) return;
        e.target.classList.add('in');
        e.target.querySelectorAll('.stock-fill').forEach(f => f.classList.add('go'));
        io.unobserve(e.target);
    });
}, { threshold: 0.10, rootMargin: '0px 0px -40px 0px' });
document.querySelectorAll('.reveal-prod, .reveal-s, .reveal-t').forEach(el => io.observe(el));
const stockIo = new IntersectionObserver(entries => {
    entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('go'); stockIo.unobserve(e.target); } });
}, { threshold: 0.4 });
document.querySelectorAll('.stock-fill').forEach(f => stockIo.observe(f));
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const t = document.querySelector(a.getAttribute('href'));
        if (t) { e.preventDefault(); t.scrollIntoView({ behavior: 'smooth' }); }
    });
});
window.addEventListener('load', () => {
    const bar = document.getElementById('loadBar');
    bar.style.transform = 'scaleX(1)';
    bar.style.transition = 'transform .5s ease';
    setTimeout(() => { bar.style.opacity = '0'; bar.style.transition += ', opacity .4s .1s'; }, 600);
});
document.addEventListener('gesturestart', e => e.preventDefault());

/* ── TYPEWRITER hero-tagline ── */
(function () {
    const el = document.querySelector('.hero-tagline');
    if (!el) return;

    const fullText = el.textContent.trim();

    // Vaciar el elemento y forzar visibilidad en todos los contextos
    el.textContent = '';
    el.style.animation  = 'none';
    el.style.opacity    = '1';
    el.style.visibility = 'visible';

    // Keyframe cursor parpadeante — inyectar una sola vez
    if (!document.getElementById('tw-style')) {
        const s = document.createElement('style');
        s.id = 'tw-style';
        s.textContent = '@keyframes twCursor{0%,100%{opacity:1}50%{opacity:0}}';
        document.head.appendChild(s);
    }

    // Cursor visual
    const cursor = document.createElement('span');
    cursor.setAttribute('aria-hidden', 'true');
    cursor.style.cssText = [
        'display:inline-block',
        'width:3px',
        'height:.8em',
        'background:currentColor',
        'margin-left:5px',
        'vertical-align:middle',
        'border-radius:1px',
        'animation:twCursor .75s step-end infinite',
    ].join(';');
    el.appendChild(cursor);

    const DELAY_START = 600;   // ms antes de empezar
    const SPEED       = 60;    // ms por carácter

    let i = 0;

    const tick = () => {
        if (i < fullText.length) {
            el.insertBefore(document.createTextNode(fullText[i]), cursor);
            i++;
            setTimeout(tick, SPEED);
        } else {
            // Desvanecer cursor suavemente al terminar
            setTimeout(() => {
                cursor.style.transition = 'opacity .5s';
                cursor.style.animation  = 'none';
                cursor.style.opacity    = '0';
                setTimeout(() => cursor.remove(), 600);
            }, 1400);
        }
    };

    setTimeout(tick, DELAY_START);
})();

/* ── FIX logo-watermark posición móvil ── */
(function () {
    const wm = document.querySelector('.logo-watermark');
    if (!wm) return;

    function fixWatermark() {
        void wm.offsetHeight;
        wm.style.top        = '';
        wm.style.transform  = '';
        wm.style.willChange = 'transform';
        requestAnimationFrame(() => { wm.style.willChange = ''; });
    }

    window.addEventListener('load',              fixWatermark);
    window.addEventListener('resize',            fixWatermark, { passive: true });
    window.addEventListener('orientationchange', () => setTimeout(fixWatermark, 300));

    if (document.readyState === 'complete') fixWatermark();
})();