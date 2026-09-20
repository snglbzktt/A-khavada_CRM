(() => {
  'use strict';
  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-navigation');
  const motionButton = document.querySelector('.motion-toggle');
  const video = document.querySelector('.hero video');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const mobile = window.matchMedia('(max-width: 767px)');
  let menuOpen = false;
  let manualPause = false;
  let motionContext;
  let previousScroll = window.scrollY;
  let directionDistance = 0;
  const setPanel = open => {
    header.classList.toggle('panel-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
  };
  const setMenu = (open, restoreFocus = false) => {
    menuOpen = open;
    document.body.classList.toggle('menu-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Menüyü kapat' : 'Menüyü aç');
    document.querySelector('main').inert = open;
    document.querySelector('footer').inert = open;
    if (open) nav.querySelector('a').focus();
    else if (restoreFocus) toggle.focus();
  };
  toggle.addEventListener('click', () => {
    if (mobile.matches) setMenu(!menuOpen, true);
    else setPanel(!header.classList.contains('panel-open'));
  });
  nav.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    if (!mobile.matches) setPanel(false);
    if (!menuOpen) return;
    setMenu(false);
    const target = document.querySelector(link.hash);
    if (target) { target.tabIndex = -1; target.focus({ preventScroll: true }); }
  }));
  header.querySelectorAll('.brand, .panel-home').forEach(link => link.addEventListener('click', () => { setMenu(false); setPanel(false); }));
  document.addEventListener('pointerdown', event => {
    if (!mobile.matches && !header.contains(event.target)) setPanel(false);
  });
  document.addEventListener('keydown', event => {
    if (!mobile.matches && event.key === 'Escape' && header.classList.contains('panel-open')) {
      setPanel(false);
      toggle.focus();
    }
    if (!menuOpen) return;
    if (event.key === 'Escape') setMenu(false, true);
    if (event.key === 'Tab') {
      const items = [...header.querySelectorAll('a, button')].filter(item => item.getClientRects().length);
      const first = items[0], last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
  });
  mobile.addEventListener('change', () => {
    setMenu(false);
    setPanel(false);
    header.classList.remove('is-compact', 'header-hidden');
    header.inert = false;
    previousScroll = window.scrollY;
    directionDistance = 0;
    updateHeader();
  });
  const sections = [...document.querySelectorAll('[data-header-tone]')];
  const targets = [...document.querySelectorAll('main > section[id]')];
  let queued = false;
  const updateHeader = () => {
    const scroll = Math.max(0, window.scrollY);
    const delta = scroll - previousScroll;
    directionDistance = Math.sign(delta) === Math.sign(directionDistance) ? directionDistance + delta : delta;
    if (!mobile.matches) {
      if (scroll < 96) {
        header.classList.remove('is-compact', 'header-hidden');
        setPanel(false);
      } else {
        header.classList.add('is-compact');
        if (directionDistance < -14) {
          header.classList.remove('header-hidden');
          setPanel(true);
          directionDistance = 0;
        } else if (directionDistance > 14 && !header.contains(document.activeElement)) {
          header.classList.add('header-hidden');
          setPanel(false);
          directionDistance = 0;
        }
      }
      header.inert = header.classList.contains('header-hidden');
    }
    previousScroll = scroll;
    const edge = mobile.matches ? 40 : 48;
    const current = sections.find(section => { const r = section.getBoundingClientRect(); return r.top <= edge && r.bottom > edge; });
    header.dataset.tone = current?.dataset.headerTone || 'light';
    header.classList.toggle('is-scrolled', window.scrollY > 30);
    const active = targets.filter(section => section.getBoundingClientRect().top <= 176).pop();
    nav.querySelectorAll('a').forEach(link => {
      if (active && link.hash === '#' + active.id) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
    queued = false;
  };
  window.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(updateHeader); } }, { passive: true });
  window.addEventListener('resize', updateHeader);
  updateHeader();
  const setupMotion = () => {
    motionContext?.revert();
    const paused = reduced.matches || manualPause;
    document.body.classList.toggle('motion-paused', paused);
    motionButton.setAttribute('aria-pressed', String(paused));
    motionButton.textContent = paused ? 'Hareketi başlat ↗' : 'Hareketi durdur Ⅱ';
    motionButton.hidden = reduced.matches;
    if (video.querySelector('source')) {
      if (paused) video.pause();
      else video.play().catch(() => {});
    }
    if (paused || !window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);
    motionContext = gsap.context(() => {
      gsap.from('.hero h1 .text-mask > span', { yPercent: 110, duration: 1.25, stagger: .13, ease: 'power3.out', clearProps: 'transform' });
      gsap.from('.hero-kicker, .scroll-link', { opacity: 0, duration: 1, delay: .35, clearProps: 'opacity' });
      gsap.utils.toArray('.reveal').forEach(element => {
        gsap.from(element, { y: 32, opacity: 0, duration: .95, ease: 'power3.out', clearProps: 'all', scrollTrigger: { trigger: element, start: 'top 94%', once: true } });
      });
      gsap.utils.toArray('.media-reveal').forEach(element => {
        gsap.from(element, { opacity: .3, y: 35, duration: 1.1, ease: 'power3.out', clearProps: 'all', scrollTrigger: { trigger: element, start: 'top 94%', once: true } });
      });
      if (!mobile.matches) {
        gsap.utils.toArray('.statement h2 span').forEach((line, i) => {
          gsap.fromTo(line, { x: i % 2 ? 24 : -16 }, { x: i % 2 ? -24 : 16, ease: 'none', scrollTrigger: { trigger: '.statement', start: 'top bottom', end: 'bottom top', scrub: 1 } });
        });
      }
    });
  };
  motionButton.addEventListener('click', () => { manualPause = !manualPause; setupMotion(); });
  reduced.addEventListener('change', setupMotion);
  setupMotion();
})();
