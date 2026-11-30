(() => {
  'use strict';

  const slider = document.querySelector('.crm-system-slider');
  if (!slider) return;

  const track = slider.querySelector('.crm-system-track');
  const slides = [...track.children];
  const arrows = [...slider.querySelectorAll('[data-step]')];
  const status = slider.querySelector('.crm-system-status');
  let current = 0;

  arrows.forEach(arrow => arrow.addEventListener('click', () => {
    const next = current + Number(arrow.dataset.step);
    if (next < 0 || next >= slides.length) return;

    slides[current].inert = true;
    slides[current].setAttribute('aria-hidden', 'true');
    current = next;
    slides[current].inert = false;
    slides[current].removeAttribute('aria-hidden');
    track.style.setProperty('--system-slide', current);
    arrows[0].setAttribute('aria-disabled', String(current === 0));
    arrows[1].setAttribute('aria-disabled', String(current === slides.length - 1));
    status.textContent = slides[current].querySelector('h3').textContent + ' · ' + (current + 1) + '/' + slides.length;
  }));
})();
