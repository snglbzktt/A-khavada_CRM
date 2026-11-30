(() => {
  'use strict';
  const section = document.querySelector('.crm-ai');
  if (!section || !('IntersectionObserver' in window)) return;

  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    section.classList.add('is-visible');
    observer.disconnect();
  }, { threshold: .15 });
  observer.observe(section);
})();
