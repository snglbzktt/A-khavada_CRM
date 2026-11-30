(() => {
  'use strict';

  const scene = document.querySelector('.crm-hero-scene');
  if (!scene) return;

  const reduced = matchMedia('(prefers-reduced-motion: reduce)');
  const lifecycle = new AbortController();
  const screens = new Map();

  class DigitalAdScreen {
    constructor(button) {
      this.button = button;
      this.display = button.querySelector('.crm-hero-ad-display');
      this.images = JSON.parse(button.dataset.images);
      this.interval = Number(button.dataset.interval);
      this.initialDelay = Number(button.dataset.initialDelay);
      this.current = this.images[0];
      this.visible = false;
      this.hovered = false;
      this.started = false;
      this.preloaded = new Map();
      this.listeners = new AbortController();
      const options = { signal: this.listeners.signal };

      button.addEventListener('pointerenter', event => {
        if (event.pointerType !== 'mouse') return;
        this.hovered = true;
        this.stopTimer();
        this.advance();
      }, options);
      button.addEventListener('pointerleave', () => {
        this.hovered = false;
        this.sync();
      }, options);
      button.addEventListener('click', event => {
        if (event.detail > 0 && event.pointerType === 'mouse' && this.hovered) return;
        this.stopTimer();
        this.advance();
        this.sync();
      }, options);
    }

    preload(url) {
      if (!this.preloaded.has(url)) {
        const image = new Image();
        image.alt = '';
        image.src = url;
        this.preloaded.set(url, image.decode().then(() => image, () => null));
      }
      return this.preloaded.get(url);
    }

    stopTimer() {
      clearTimeout(this.timer);
      this.timer = null;
    }

    sync() {
      this.stopTimer();
      if (!this.visible || document.hidden || !this.button.isConnected) {
        this.hovered = false;
        this.transition?.finish();
        return;
      }
      if (reduced.matches) {
        this.transition?.finish();
        return;
      }
      this.images.forEach(url => this.preload(url));
      if (this.hovered) return;

      this.timer = setTimeout(() => {
        this.started = true;
        this.advance();
        this.sync();
      }, this.interval + (this.started ? 0 : this.initialDelay));
    }

    async advance() {
      if (this.pending || !this.visible || document.hidden) return;
      this.pending = true;
      try {
        const from = this.images.indexOf(this.current);
        const candidates = this.images.slice(from + 1).concat(this.images.slice(0, from));
        const inUse = url => [...screens.values()].some(other =>
          other !== this && other.visible && (other.current === url || other.incoming === url)
        );

        for (const url of candidates) {
          if (inUse(url)) continue;
          const image = await this.preload(url);
          if (!this.visible || document.hidden || !this.button.isConnected) return;
          if (!image || inUse(url)) continue;

          // The outgoing creative stays opaque until the incoming creative covers it.
          this.incoming = url;
          this.display.append(image);
          if (!reduced.matches) {
            this.transition = image.animate([{ opacity: 0 }, { opacity: 1 }], {
              duration: 350,
              easing: 'ease-in-out',
            });
            await this.transition.finished;
            this.transition = null;
          }
          this.display.replaceChildren(image);
          this.current = url;
          this.started = true;
          return;
        }
      } finally {
        this.incoming = null;
        this.pending = false;
      }
    }

    destroy() {
      this.visible = false;
      this.sync();
      this.listeners.abort();
    }
  }

  const intersection = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      const screen = screens.get(entry.target);
      if (!screen) return;
      screen.visible = entry.isIntersecting;
      screen.sync();
    });
  }, { threshold: 0.1 });

  scene.querySelectorAll('.crm-hero-ad').forEach(button => {
    screens.set(button, new DigitalAdScreen(button));
    intersection.observe(button);
  });

  const refresh = () => screens.forEach(screen => screen.sync());
  const options = { signal: lifecycle.signal };
  document.addEventListener('visibilitychange', refresh, options);
  reduced.addEventListener('change', refresh, options);

  const removal = new MutationObserver(records => {
    if (!records.some(record => record.removedNodes.length)) return;
    screens.forEach((screen, button) => {
      if (scene.contains(button) && button.isConnected) return;
      intersection.unobserve(button);
      screen.destroy();
      screens.delete(button);
    });
    if (screens.size === 0) {
      intersection.disconnect();
      removal.disconnect();
      lifecycle.abort();
    }
  });
  removal.observe(document.body, { childList: true, subtree: true });
})();
