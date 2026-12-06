export function initMenuFilter(emptyMessage: string): void {
  const menuSection = document.getElementById('menu');
  if (!menuSection) {
    return;
  }

  const catTabs = Array.from(menuSection.querySelectorAll<HTMLButtonElement>('[data-menu-cat]'));
  const tagChips = Array.from(menuSection.querySelectorAll<HTMLButtonElement>('[data-menu-tag]'));
  const groups = Array.from(menuSection.querySelectorAll<HTMLElement>('[data-menu-group]'));
  const cards = Array.from(menuSection.querySelectorAll<HTMLElement>('[data-menu-item]'));
  const emptyState = menuSection.querySelector<HTMLElement>('[data-menu-empty]');

  let activeCat = 'all';
  let activeTag = 'all';

  function applyFilter(): void {
    let visibleCount = 0;

    groups.forEach((group) => {
      const groupSlug = group.dataset.menuGroup ?? '';
      const groupMatchesCat = activeCat === 'all' || activeCat === groupSlug;

      if (!groupMatchesCat) {
        group.hidden = true;
        return;
      }

      const itemsInGroup = Array.from(group.querySelectorAll<HTMLElement>('[data-menu-item]'));
      let groupVisible = 0;

      itemsInGroup.forEach((item) => {
        const matchesTag =
          activeTag === 'all' ||
          (activeTag === 'veg' && item.dataset.veg === '1') ||
          (activeTag === 'spicy' && item.dataset.spicy === '1') ||
          (activeTag === 'featured' && item.dataset.featured === '1');

        item.hidden = !matchesTag;
        if (matchesTag) {
          groupVisible += 1;
          visibleCount += 1;
        }
      });

      group.hidden = groupVisible === 0;
    });

    if (emptyState) {
      emptyState.hidden = visibleCount > 0;
      if (visibleCount === 0 && emptyMessage) {
        emptyState.textContent = emptyMessage;
      }
    }
  }

  function selectCategory(slug: string): void {
    activeCat = slug;
    catTabs.forEach((tab) => {
      const isSelected = tab.dataset.menuCat === slug;
      tab.classList.toggle('is-active', isSelected);
      tab.setAttribute('aria-selected', isSelected ? 'true' : 'false');
      if (isSelected && typeof window.innerWidth === 'number' && window.innerWidth <= 760 && typeof tab.scrollIntoView === 'function') {
        tab.scrollIntoView({ behavior: 'smooth', block: 'nearest', inline: 'center' });
      }
    });
    applyFilter();
  }

  catTabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
      selectCategory(tab.dataset.menuCat ?? 'all');
    });

    tab.addEventListener('keydown', (e: KeyboardEvent) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        e.preventDefault();
        const dir = e.key === 'ArrowRight' ? 1 : -1;
        const nextIndex = (index + dir + catTabs.length) % catTabs.length;
        catTabs[nextIndex].focus();
        selectCategory(catTabs[nextIndex].dataset.menuCat ?? 'all');
      }
    });
  });

  tagChips.forEach((chip) => {
    chip.addEventListener('click', () => {
      activeTag = chip.dataset.menuTag ?? 'all';
      tagChips.forEach((btn) => {
        const isSelected = btn.dataset.menuTag === activeTag;
        btn.classList.toggle('is-active', isSelected);
        btn.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
      });
      applyFilter();
    });
  });

  // Propojení tří plakátových karet kategorií pod úvodem na záložky menu.
  const jumpCards = document.querySelectorAll<HTMLElement>('[data-jump-cat]');
  jumpCards.forEach((card) => {
    card.addEventListener('click', (e: Event) => {
      const targetCat = card.dataset.jumpCat;
      if (!targetCat) {
        return;
      }
      const matchingTab = catTabs.find((tab) => tab.dataset.menuCat === targetCat);
      if (matchingTab) {
        selectCategory(targetCat);
      }
      if ((e.currentTarget as HTMLElement).tagName !== 'A') {
        menuSection.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  if (cards.length > 0) {
    applyFilter();
  }
}
