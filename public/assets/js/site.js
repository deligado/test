(() => {
  const body = document.body;
  const darkKey = 'detera.darkmode';
  const darkToggle = document.querySelector('[data-dark-toggle]');
  const slider = document.querySelector('[data-slider]');
  const references = document.querySelector('[data-references-carousel]');
  const backTop = document.querySelector('[data-back-to-top]');

  const applyDark = (enabled) => {
    body.classList.toggle('dark-mode', enabled);
    localStorage.setItem(darkKey, enabled ? '1' : '0');
  };

  if (localStorage.getItem(darkKey) === '1') {
    applyDark(true);
  }

  darkToggle?.addEventListener('click', () => applyDark(!body.classList.contains('dark-mode')));

  if (slider) {
    const slides = [...slider.querySelectorAll('.det-slide')];
    let index = slides.findIndex((s) => s.classList.contains('active'));
    index = index >= 0 ? index : 0;

    const render = () => {
      slides.forEach((slide, i) => slide.classList.toggle('active', i === index));
    };

    const go = (delta) => {
      if (!slides.length) return;
      index = (index + delta + slides.length) % slides.length;
      render();
    };

    slider.querySelector('[data-slide-prev]')?.addEventListener('click', () => go(-1));
    slider.querySelector('[data-slide-next]')?.addEventListener('click', () => go(1));

    let touchStartX = 0;
    slider.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].clientX; }, { passive: true });
    slider.addEventListener('touchend', (e) => {
      const dx = e.changedTouches[0].clientX - touchStartX;
      if (Math.abs(dx) > 40) go(dx < 0 ? 1 : -1);
    }, { passive: true });
  }

  if (references) {
    references.setAttribute('aria-live', 'polite');
  }

  const toggleBackTop = () => {
    if (!backTop) return;
    const nearBottom = window.scrollY + window.innerHeight > document.body.scrollHeight - 350;
    backTop.classList.toggle('visible', nearBottom);
  };

  window.addEventListener('scroll', toggleBackTop, { passive: true });
  toggleBackTop();

  backTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
})();
