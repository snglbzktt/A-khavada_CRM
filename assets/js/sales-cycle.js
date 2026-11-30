(() => {
  'use strict';

  const cycle = document.querySelector('.crm-sales-cycle');
  if (!cycle) return;

  const toggle = card => {
    const flipped = card.getAttribute('aria-pressed') === 'true';
    card.setAttribute('aria-pressed', String(!flipped));
  };

  cycle.addEventListener('click', event => {
    const card = event.target.closest('.crm-sales-card');
    if (!card || (event.detail > 0 && event.pointerType === 'mouse' && matchMedia('(hover: hover)').matches)) return;
    toggle(card);
  });

  cycle.addEventListener('keydown', event => {
    if (!event.target.matches('.crm-sales-card')) return;
    if (event.key === 'Escape') {
      event.target.setAttribute('aria-pressed', 'false');
    } else if (event.key === 'Enter' || event.key === ' ') {
      event.preventDefault();
      if (!event.repeat) toggle(event.target);
    }
  });
})();