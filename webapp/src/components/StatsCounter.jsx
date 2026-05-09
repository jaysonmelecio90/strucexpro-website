'use client';
import { useEffect } from 'react';

export default function StatsCounter() {
  useEffect(() => {
    const counters = document.querySelectorAll('.stat-num');
    if (!counters.length) return;

    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((e) => {
          if (!e.isIntersecting) return;
          const el = e.target;
          const target = +el.dataset.count;
          const suffix = el.dataset.suffix || '';
          const duration = 1200;
          const t0 = performance.now();
          const step = (now) => {
            const t = Math.min(1, (now - t0) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            el.textContent =
              Math.round(eased * target).toLocaleString() + (t === 1 ? suffix : '');
            if (t < 1) requestAnimationFrame(step);
          };
          requestAnimationFrame(step);
          io.unobserve(el);
        });
      },
      { threshold: 0.4 },
    );
    counters.forEach((c) => io.observe(c));
    return () => io.disconnect();
  }, []);

  return null;
}
