(() => {
  'use strict';

  const accordion = document.querySelector('.crm-faq-accordion');
  if (!accordion) return;

  let open = accordion.querySelector('button[aria-expanded="true"]');
  const setExpanded = (button, expanded) => {
    button.setAttribute('aria-expanded', String(expanded));
    document.getElementById(button.getAttribute('aria-controls')).inert = !expanded;
  };

  const toggle = button => {
    if (open) setExpanded(open, false);
    open = button === open ? null : button;
    if (open) setExpanded(open, true);
  };

  accordion.addEventListener('click', event => {
    const button = event.target.closest('button[aria-controls]');
    if (button) toggle(button);
  });

  accordion.addEventListener('keydown', event => {
    if (!event.target.matches('button[aria-controls]') || (event.key !== 'Enter' && event.key !== ' ')) return;
    event.preventDefault();
    if (!event.repeat) toggle(event.target);
  });
})();