(() => {
  'use strict';
  const header = document.querySelector('.site-header');
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-navigation');
  const motionButton = document.querySelector('.motion-toggle');
  const video = document.querySelector('.hero video');
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)');
  const brandMarquee = document.querySelector('.brand-marquee');
  const brandToggle = document.querySelector('.brand-marquee-toggle');
  brandToggle?.addEventListener('click', () => {
    const paused = brandMarquee.classList.toggle('is-paused');
    brandToggle.setAttribute('aria-pressed', String(paused));
    brandToggle.setAttribute('aria-label', paused ? 'Logo akışını başlat' : 'Logo akışını durdur');
    brandToggle.innerHTML = paused ? 'Başlat <span aria-hidden="true">▶</span>' : 'Durdur <span aria-hidden="true">Ⅱ</span>';
  });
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
    const samePage = link.pathname === window.location.pathname;
    const target = samePage && link.hash ? document.getElementById(decodeURIComponent(link.hash.slice(1))) : null;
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
  const targets = [...document.querySelectorAll('main > section[data-nav-section]')];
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
  const setupMotion = () => {
    motionContext?.revert();
    const paused = reduced.matches || manualPause;
    syncContentVideos();
    document.body.classList.toggle('motion-paused', paused);
    if (motionButton) {
      motionButton.setAttribute('aria-pressed', String(paused));
      motionButton.textContent = paused ? 'Hareketi başlat ↗' : 'Hareketi durdur Ⅱ';
      motionButton.hidden = reduced.matches;
    }
    if (video?.querySelector('source')) {
      if (paused) video.pause();
      else video.play().catch(() => {});
    }
    if (paused || !window.gsap || !window.ScrollTrigger) return;
    gsap.registerPlugin(ScrollTrigger);
    motionContext = gsap.context(() => {
      if (video) {
        gsap.from('.hero h1 .text-mask > span', { yPercent: 110, duration: 1.25, stagger: .13, ease: 'power3.out', clearProps: 'transform' });
        gsap.from('.hero-kicker, .scroll-link', { opacity: 0, duration: 1, delay: .35, clearProps: 'opacity' });
      }
      gsap.utils.toArray('.reveal').forEach(element => {
        gsap.from(element, { y: 32, opacity: 0, duration: .95, ease: 'power3.out', clearProps: 'all', scrollTrigger: { trigger: element, start: 'top 94%', once: true } });
      });
      gsap.utils.toArray('.media-reveal').forEach(element => {
        gsap.from(element, { opacity: .3, y: 35, duration: 1.1, ease: 'power3.out', clearProps: 'all', scrollTrigger: { trigger: element, start: 'top 94%', once: true } });
      });
      gsap.utils.toArray('.contact-page-hero, .contact.section-pad').forEach(section => {
        const standalone = section.classList.contains('contact-page-hero');
        section.querySelectorAll('.contact-parallax-line').forEach((line, index) => {
          const distance = (mobile.matches ? 4 : 18) * (index === 1 ? -1 : 1);
          gsap.fromTo(line, { x: standalone ? 0 : -distance }, {
            x: distance, ease: 'none',
            scrollTrigger: { trigger: section, start: standalone ? 'top top' : 'top bottom', end: 'bottom top', scrub: .8, invalidateOnRefresh: true }
          });
        });
        const title = section.querySelector('.contact-page-heading h1');
        if (title) gsap.fromTo(title, { y: 0 }, {
          y: mobile.matches ? -12 : -55, ease: 'none',
          scrollTrigger: { trigger: section, start: 'top top', end: 'bottom top', scrub: 1, invalidateOnRefresh: true }
        });
      });
      if (!mobile.matches) {
        gsap.utils.toArray('.statement h2 span').forEach((line, i) => {
          gsap.fromTo(line, { x: i % 2 ? 24 : -16 }, { x: i % 2 ? -24 : 16, ease: 'none', scrollTrigger: { trigger: '.statement', start: 'top bottom', end: 'bottom top', scrub: 1 } });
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
