(() => {
  'use strict';

  const section = document.querySelector('.crm-demo');
  if (!section) return;

  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  document.addEventListener('click', event => {
    const link = event.target.closest('a');
    if (event.defaultPrevented || !link || link.hash !== '#' + section.id ||
        event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

    event.preventDefault();
    if (location.hash !== link.hash) history.pushState(null, '', link.hash);
    section.scrollIntoView({ behavior: reduced.matches ? 'instant' : 'smooth', block: 'start' });
  });

  const form = section.querySelector('form');
  const status = form.querySelector('.crm-demo-status');
  const required = [...form.querySelectorAll('[required]')];

  const validate = field => {
    let message = '';
    if (!field.value.trim()) message = field.dataset.requiredMessage;
    else if (field.validity.typeMismatch) message = 'Geçerli bir e-posta adresi girin.';
    document.getElementById(field.getAttribute('aria-describedby')).textContent = message;
    if (message) field.setAttribute('aria-invalid', 'true');
    else field.removeAttribute('aria-invalid');
    return !message;
  };

  form.addEventListener('submit', event => {
    event.preventDefault();
    const invalid = required.filter(field => !validate(field));
    if (invalid.length) {
      status.textContent = 'Lütfen işaretlenen alanları kontrol edin.';
      invalid[0].focus();
      return;
    }
    status.textContent = 'Alanlar doğrulandı. Gönderim bağlantısı henüz hazır olmadığı için talebiniz iletilmedi.';
  });

  form.addEventListener('input', event => {
    status.textContent = '';
    if (event.target.getAttribute('aria-invalid') === 'true') validate(event.target);
  });
  form.querySelector('[type="submit"]').disabled = false;

  if (!('IntersectionObserver' in window)) return;
  const observer = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    section.classList.add('is-visible');
    observer.disconnect();
  }, { threshold: .12 });
  observer.observe(section);
})();
