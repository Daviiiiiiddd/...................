export function initGalleryLightbox(): void {
  const gallerySection = document.getElementById('galerie');
  if (!gallerySection) {
    return;
  }

  const filterButtons = Array.from(gallerySection.querySelectorAll<HTMLButtonElement>('[data-gallery-filter]'));
  const items = Array.from(gallerySection.querySelectorAll<HTMLElement>('[data-gallery-item]'));

  filterButtons.forEach((btn) => {
    btn.addEventListener('click', () => {
      const group = btn.dataset.galleryFilter ?? 'all';
      filterButtons.forEach((b) => {
        const active = b.dataset.galleryFilter === group;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });

      items.forEach((item) => {
        const groups = (item.dataset.galleryGroups ?? '').split(',');
        item.hidden = group !== 'all' && !groups.includes(group);
      });
    });
  });

  const dialog = document.getElementById('zarat-lightbox') as HTMLDialogElement | null;
  if (!dialog) {
    return;
  }

  const mediaHost = dialog.querySelector<HTMLElement>('[data-lightbox-media]');
  const captionEl = dialog.querySelector<HTMLElement>('[data-lightbox-caption]');
  const closeBtn = dialog.querySelector<HTMLButtonElement>('[data-lightbox-close]');
  const prevBtn = dialog.querySelector<HTMLButtonElement>('[data-lightbox-prev]');
  const nextBtn = dialog.querySelector<HTMLButtonElement>('[data-lightbox-next]');

  const triggers = Array.from(gallerySection.querySelectorAll<HTMLButtonElement>('[data-lightbox-src]'));
  if (!triggers.length) {
    return;
  }

  let currentIndex = 0;
  let lastFocused: HTMLElement | null = null;

  function showSlide(index: number): void {
    const visibleTriggers = triggers.filter((btn) => {
      const card = btn.closest<HTMLElement>('[data-gallery-item]');
      return !card || !card.hidden;
    });
    if (!visibleTriggers.length) {
      return;
    }

    currentIndex = (index + visibleTriggers.length) % visibleTriggers.length;
    const activeTrigger = visibleTriggers[currentIndex];
    const src = activeTrigger.dataset.lightboxSrc ?? '';
    const alt = activeTrigger.dataset.lightboxAlt ?? '';
    const caption = activeTrigger.dataset.lightboxCaption ?? '';

    if (mediaHost && src) {
      mediaHost.innerHTML = '';
      const img = document.createElement('img');
      img.src = src;
      img.alt = alt;
      mediaHost.appendChild(img);
    }
    if (captionEl) {
      captionEl.textContent = caption;
    }
  }

  triggers.forEach((trigger) => {
    trigger.addEventListener('click', () => {
      const visibleTriggers = triggers.filter((btn) => {
        const card = btn.closest<HTMLElement>('[data-gallery-item]');
        return !card || !card.hidden;
      });
      const idx = visibleTriggers.indexOf(trigger);
      lastFocused = trigger;
      showSlide(idx >= 0 ? idx : 0);
      if (typeof dialog.showModal === 'function') {
        dialog.showModal();
      } else {
        dialog.setAttribute('open', 'open');
      }
      closeBtn?.focus();
    });
  });

  function closeModal(): void {
    if (typeof dialog?.close === 'function') {
      dialog.close();
    } else {
      dialog?.removeAttribute('open');
    }
    lastFocused?.focus();
  }

  closeBtn?.addEventListener('click', closeModal);
  prevBtn?.addEventListener('click', () => showSlide(currentIndex - 1));
  nextBtn?.addEventListener('click', () => showSlide(currentIndex + 1));

  dialog.addEventListener('click', (e: MouseEvent) => {
    if (e.target === dialog) {
      closeModal();
    }
  });

  dialog.addEventListener('keydown', (e: KeyboardEvent) => {
    if (e.key === 'ArrowLeft') {
      showSlide(currentIndex - 1);
    } else if (e.key === 'ArrowRight') {
      showSlide(currentIndex + 1);
    } else if (e.key === 'Escape') {
      closeModal();
    }
  });
}
