(() => {
  'use strict';
  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-navigation');
  const motionButton = document.querySelector('.motion-toggle');
  const hero = document.querySelector('.crm-hero');
  const video = hero?.querySelector('video');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const mobile = window.matchMedia('(max-width: 767px)');
  let menuOpen = false;
  let manualPause = false;
  const contentVideos = [...document.querySelectorAll('.cityscape-video, .pepsi-video video')];
  const visibleVideos = new Set();
  const syncContentVideos = () => {
    contentVideos.forEach(item => {
      if (visibleVideos.has(item) && !document.hidden && !reduced.matches && !manualPause) {
        if (item.paused) item.play().catch(() => {});
      } else {
        item.pause();
      }
    });
  };
  contentVideos.forEach(item => { item.muted = true; item.pause(); });
  if ('IntersectionObserver' in window) {
    const videoObserver = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting && entry.intersectionRatio >= .15) visibleVideos.add(entry.target);
        else visibleVideos.delete(entry.target);
      });
      syncContentVideos();
    }, { threshold: [0, .15] });
    contentVideos.forEach(item => videoObserver.observe(item));
  } else {
    contentVideos.forEach(item => visibleVideos.add(item));
    syncContentVideos();
  }
  document.addEventListener('visibilitychange', syncContentVideos);
  let motionContext;
  const menuBreakpoint = window.matchMedia('(max-width: 1000px)');
  const headerDemo = header.querySelector('.crm-header-demo');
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
  toggle.addEventListener('click', () => setMenu(!menuOpen, true));
  header.querySelectorAll('a').forEach(link => link.addEventListener('click', () => {
    if (!menuOpen) return;
    setMenu(false);
    const samePage = link.pathname === window.location.pathname;
    const target = samePage && link.hash ? document.getElementById(decodeURIComponent(link.hash.slice(1))) : null;
    if (target) { target.tabIndex = -1; target.focus({ preventScroll: true }); }
  }));
  document.addEventListener('pointerdown', event => {
    if (menuOpen && !header.contains(event.target)) setMenu(false, true);
  });
  document.addEventListener('keydown', event => {
    if (!menuOpen) return;
    if (event.key === 'Escape') setMenu(false, true);
    if (event.key === 'Tab') {
      const items = [...header.querySelectorAll('a, button')].filter(item => item.getClientRects().length);
      const first = items[0], last = items[items.length - 1];
      if (event.shiftKey && document.activeElement === first) { event.preventDefault(); last.focus(); }
      else if (!event.shiftKey && document.activeElement === last) { event.preventDefault(); first.focus(); }
    }
  });
  menuBreakpoint.addEventListener('change', () => {
    setMenu(false);
    if (document.activeElement === toggle) headerDemo.focus();
  });
  const homePath = path => path.replace(/index\.(?:php|html)$/, '');
  document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (event.defaultPrevented || !link || link.origin !== location.origin ||
        homePath(link.pathname) !== homePath(location.pathname) || event.button !== 0 ||
        event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
    const target = document.getElementById(link.hash.slice(1));
    if (!target?.hasAttribute('data-nav-section')) return;

    event.preventDefault();
    if (location.hash !== link.hash) history.pushState(null, '', link.hash);
    target.tabIndex = -1;
    target.focus({ preventScroll: true });
    target.scrollIntoView({ behavior: reduced.matches ? 'instant' : 'smooth', block: 'start' });
  });
  const targets = [...document.querySelectorAll('main > section[data-nav-section], main > section > [data-nav-section]')];
  let queued = false;
  const updateHeader = () => {
    header.classList.toggle('is-scrolled', window.scrollY > 30);
    const active = targets.filter(section => section.getBoundingClientRect().top <= 176).pop();
    nav.querySelectorAll('a').forEach(link => {
      if (document.body.classList.contains('about-page') || document.body.classList.contains('contact-page-body') || document.body.classList.contains('blog-page-body')) {
        const pageName = document.body.classList.contains('blog-page-body') ? 'blog' : document.body.classList.contains('about-page') ? 'hakkimizda' : 'iletisim';
        if (new RegExp(pageName + '\\.(html|php)$').test(link.pathname)) link.setAttribute('aria-current', 'page');
        else link.removeAttribute('aria-current');
        return;
      }
      if (active && link.hash === '#' + active.dataset.navSection) link.setAttribute('aria-current', 'location');
      else link.removeAttribute('aria-current');
    });
    queued = false;
  };
  window.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(updateHeader); } }, { passive: true });
  window.addEventListener('resize', updateHeader);
  updateHeader();
  let heroVisible = true;
  const syncHeroVideo = () => {
    if (!video) return;
    if (!heroVisible || document.hidden || reduced.matches || manualPause) video.pause();
    else video.play().catch(() => {});
  };
  if (video && 'IntersectionObserver' in window) {
    const heroObserver = new IntersectionObserver(([entry]) => {
      heroVisible = entry.isIntersecting;
      syncHeroVideo();
    });
    heroObserver.observe(video);
  }
  document.addEventListener('visibilitychange', syncHeroVideo);
  const setupMotion = () => {
    motionContext?.revert();
    const paused = reduced.matches || manualPause;
    syncContentVideos();
    if (motionButton) {
      motionButton.setAttribute('aria-pressed', String(paused));
      motionButton.textContent = paused ? 'Hareketi başlat' : 'Hareketi durdur';
      motionButton.hidden = reduced.matches;
    }
    syncHeroVideo();
    if (paused || !window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);
    motionContext = gsap.context(() => {
      if (hero) {
        gsap.from('.hero h1 .text-mask > span', { yPercent: 110, duration: 1.25, stagger: .13, ease: 'power3.out', clearProps: 'transform' });
        gsap.from('.hero-kicker, .crm-hero-actions', { opacity: 0, duration: 1, delay: .35, clearProps: 'opacity' });
      }
      const contactHero = document.querySelector('.contact-page-hero');
      if (contactHero) {
        contactHero.querySelectorAll('.contact-parallax-line').forEach((line, index) => {
          const distance = (mobile.matches ? 4 : 18) * (index === 1 ? -1 : 1);
          gsap.fromTo(line, { x: 0 }, {
            x: distance, ease: 'none',
            scrollTrigger: { trigger: contactHero, start: 'top top', end: 'bottom top', scrub: .8, invalidateOnRefresh: true }
          });
        });
        const title = contactHero.querySelector('.contact-page-heading h1');
        if (title) gsap.fromTo(title, { y: 0 }, {
          y: mobile.matches ? -12 : -55, ease: 'none',
          scrollTrigger: { trigger: contactHero, start: 'top top', end: 'bottom top', scrub: 1, invalidateOnRefresh: true }
        });
      }
    });
  };
  motionButton?.addEventListener('click', () => { manualPause = !manualPause; setupMotion(); });
  reduced.addEventListener('change', setupMotion);
  mobile.addEventListener('change', setupMotion);
  setupMotion();
  const aboutTabs = [...document.querySelectorAll('.about-tabs [role="tab"]')];
  const activateTab = selected => {
    aboutTabs.forEach(tab => {
      const active = tab === selected;
      tab.setAttribute('aria-selected', String(active));
      tab.tabIndex = active ? 0 : -1;
      document.getElementById(tab.getAttribute('aria-controls')).hidden = !active;
    });
    window.ScrollTrigger?.refresh();
  };
  aboutTabs.forEach((tab, index) => {
    tab.addEventListener('click', () => activateTab(tab));
    tab.addEventListener('keydown', event => {
      let next;
      if (event.key === 'ArrowRight') next = (index + 1) % aboutTabs.length;
      if (event.key === 'ArrowLeft') next = (index - 1 + aboutTabs.length) % aboutTabs.length;
      if (event.key === 'Home') next = 0;
      if (event.key === 'End') next = aboutTabs.length - 1;
      if (next === undefined) return;
      event.preventDefault();
      activateTab(aboutTabs[next]);
      aboutTabs[next].focus();
    });
  });
  const inquiryForm = document.querySelector('#contact-form');
  inquiryForm?.addEventListener('submit', event => {
    event.preventDefault();
    if (!inquiryForm.reportValidity()) return;
    const fields = new FormData(inquiryForm);
    const value = key => String(fields.get(key) || '').trim();
    const subject = 'Açıkhavada — ' + (value('company') || value('name'));
    const message = ['Ad Soyad: ' + value('name'), 'E-posta: ' + value('email'), 'Telefon: ' + value('phone'), 'Firma: ' + value('company'), '', value('message')].join('\r\n');
    window.location.href = 'mailto:iletisim@acikhavada.com?subject=' + encodeURIComponent(subject) + '&body=' + encodeURIComponent(message);
    document.querySelector('#contact-form-status').textContent = 'Mesaj taslağınız e-posta uygulamanızda açılacak. Gönderimi oradan tamamlayın. Açılmazsa iletisim@acikhavada.com adresine doğrudan yazabilirsiniz.';
  });
  const blogSearch = document.querySelector('#blog-search');
  if (blogSearch) {
    const filters = [...document.querySelectorAll('[data-blog-category]')];
    const stories = [...document.querySelectorAll('.blog-story')];
    let category = '';
    const normalize = text => text.toLocaleLowerCase('tr-TR').normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/ı/g, 'i');
    const filterStories = () => {
      const query = normalize(blogSearch.value.trim());
      let count = 0;
      stories.forEach(story => {
        story.hidden = !!((category && story.dataset.category !== category) || !normalize(story.dataset.search).includes(query));
        if (!story.hidden) count++;
      });
      document.querySelector('#blog-count').textContent = count + ' YAZI';
      document.querySelector('.blog-empty').hidden = count !== 0;
      filters.forEach(button => button.setAttribute('aria-pressed', String(button.dataset.blogCategory === category)));
      window.ScrollTrigger?.refresh();
    };
    filters.forEach(button => button.addEventListener('click', () => { category = button.dataset.blogCategory; filterStories(); }));
    blogSearch.addEventListener('input', filterStories);
    document.querySelector('#blog-reset').addEventListener('click', () => { category = ''; blogSearch.value = ''; filterStories(); blogSearch.focus(); });
  }
})();
