import Lenis from 'lenis';
import 'lenis/dist/lenis.css';

// fade sections in as they enter the viewport
const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        entry.target.classList.add('is-visible');
        revealObserver.unobserve(entry.target);
    });
}, { rootMargin: '0px 0px -40px 0px', threshold: 0 }); // reveal as soon as any part enters, so tall cards never stay hidden

document.querySelectorAll('[data-reveal]').forEach((el) => revealObserver.observe(el));

// smooth scroll, off for reduced motion. nested scroll lets the screen previews scroll first
if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    new Lenis({ autoRaf: true, anchors: true, allowNestedScroll: true, lerp: 0.2 }); // 0.1 felt sluggish
}
