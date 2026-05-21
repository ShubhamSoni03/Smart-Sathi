/**
 * CropSathi — app.js
 * Lightweight vanilla JS for:
 *   - Mouse-follow parallax / 3D tilt on cards
 *   - Smooth hover lift helpers
 *   - No heavy external libraries
 */

/* ──────────────────────────────────────────
   1. Wait for DOM
────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    initTiltCards();
    initNavGlow();
    initStatCardEntrance();
});

/* ──────────────────────────────────────────
   2. 3D Parallax Tilt on Cards
   Watches mouse position relative to each
   card and applies a subtle 3D tilt.
────────────────────────────────────────── */
function initTiltCards() {
    const cards = document.querySelectorAll('[data-tilt]');

    /**
     * @param {MouseEvent} e
     * @param {HTMLElement} card
     */
    function applyTilt(e, card) {
        const rect  = card.getBoundingClientRect();

        // Normalized mouse position within card: -1 to +1
        const x = ((e.clientX - rect.left) / rect.width)  * 2 - 1;
        const y = ((e.clientY - rect.top)  / rect.height) * 2 - 1;

        const maxTilt  = parseFloat(card.dataset.tiltMax  || '8');
        const scale    = parseFloat(card.dataset.tiltScale || '1.015');

        const rotateX  = -y * maxTilt;    // invert Y so it follows cursor naturally
        const rotateY  =  x * maxTilt;

        card.style.transition = 'none';
        card.style.transform  =
            `perspective(800px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(${scale})`;
    }

    function resetTilt(card) {
        card.style.transition = 'transform 0.45s cubic-bezier(.4,0,.2,1)';
        card.style.transform  = 'perspective(800px) rotateX(0deg) rotateY(0deg) scale(1)';
    }

    cards.forEach(card => {
        card.addEventListener('mousemove', e => applyTilt(e, card));
        card.addEventListener('mouseleave', () => resetTilt(card));
        // Also reset on touch end (mobile graceful degradation)
        card.addEventListener('touchend', () => resetTilt(card));
    });
}

/* ──────────────────────────────────────────
   3. Sidebar nav icon glow on hover
   Adds a subtle glow effect to non-active
   nav items when hovered.
────────────────────────────────────────── */
function initNavGlow() {
    const navItems = document.querySelectorAll('.nav-item:not(.nav-item--active)');

    navItems.forEach(item => {
        item.addEventListener('mouseenter', () => {
            item.style.boxShadow = '0 0 18px rgba(139,195,74,0.22)';
        });
        item.addEventListener('mouseleave', () => {
            item.style.boxShadow = '';
        });
    });
}

/* ──────────────────────────────────────────
   4. Stat Cards — staggered entrance animation
   Uses IntersectionObserver for a polished
   reveal as the page loads.
────────────────────────────────────────── */
function initStatCardEntrance() {
    const cards = document.querySelectorAll('.stat-card');

    // Set initial hidden state
    cards.forEach((card, i) => {
        card.style.opacity   = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `opacity 0.5s ease ${i * 0.12}s, transform 0.5s ease ${i * 0.12}s`;
    });

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const card = entry.target;
                // Small delay then reveal
                setTimeout(() => {
                    card.style.opacity   = '1';
                    card.style.transform = 'translateY(0)';
                }, 50);
                observer.unobserve(card);
            }
        });
    }, { threshold: 0.15 });

    cards.forEach(card => observer.observe(card));
}

/* ──────────────────────────────────────────
   5. Nutrient circle SVG — animate dashoffset
   on page load for a draw-in effect.
────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
    const circles = document.querySelectorAll('.nutrient-svg circle[stroke-dasharray]');

    circles.forEach(circle => {
        const fullDash   = parseFloat(circle.getAttribute('stroke-dasharray'));
        const targetGap  = parseFloat(circle.getAttribute('stroke-dashoffset'));

        // Start from fully hidden
        circle.style.transition    = 'none';
        circle.setAttribute('stroke-dashoffset', String(fullDash));

        // Animate to real value after a short delay
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                circle.style.transition = 'stroke-dashoffset 1.2s cubic-bezier(.4,0,.2,1) 0.3s';
                circle.setAttribute('stroke-dashoffset', String(targetGap));
            });
        });
    });
});