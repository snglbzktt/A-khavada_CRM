(() => {
  'use strict';

  const stage = document.querySelector('.crm-overview-stage');
  if (!stage || !('IntersectionObserver' in window)) return;

  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const network = stage.querySelector('.crm-overview-network');
  const points = [...network.querySelectorAll('animateMotion')];
  let visible = false;
  let started = false;
  let frame = 0;

  const canMove = () => visible && !reduced.matches && !document.hidden;
  const updateParallax = () => {
    frame = 0;
    if (!canMove()) return;
    const { top, height } = stage.getBoundingClientRect();
    const viewportHeight = document.documentElement.clientHeight;
    const progress = (viewportHeight - 2 * top - height) / (viewportHeight + height);
    stage.style.setProperty('--overview-parallax', Math.max(-1, Math.min(1, progress)).toFixed(4));
  };
  const scheduleParallax = () => {
    if (canMove() && !frame) frame = requestAnimationFrame(updateParallax);
  };

  const sync = () => {
    const play = canMove();
    if (play) network.unpauseAnimations?.();
    else network.pauseAnimations?.();
    if (play && !started) {
      started = true;
      stage.classList.add('is-revealed');
      points.forEach((point, index) => point.beginElementAt?.(1.1 + index * .16));
    }
    stage.classList.toggle('is-moving', play);
    if (play) scheduleParallax();
    else stage.style.removeProperty('--overview-parallax');
  };

  const observer = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    sync();
  }, { threshold: .18 });
  observer.observe(stage);
  window.addEventListener('scroll', scheduleParallax, { passive: true });
  window.addEventListener('resize', scheduleParallax);
  reduced.addEventListener('change', sync);
  document.addEventListener('visibilitychange', sync);
  sync();
})();
