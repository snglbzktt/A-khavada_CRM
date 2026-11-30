(() => {
  'use strict';

  const cards = document.querySelectorAll('.crm-benefit');
  if (!cards.length || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (!entry.isIntersecting) return;
      entry.target.classList.add('is-visible');
      observer.unobserve(entry.target);
    });
  }, { threshold: .18 });

  cards.forEach(card => observer.observe(card));
})();
