/**
 * Zarat Kebab Jičín – kompilovaný klientský skript (zdroj: src/ts/*.ts).
 * Bez externích závislostí.
 */
(function () {
  'use strict';
const DAY_KEYS = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat']         ;
const DAY_SHORT                         = {
  mon: 'Po',
  tue: 'Út',
  wed: 'St',
  thu: 'Čt',
  fri: 'Pá',
  sat: 'So',
  sun: 'Ne',
};

                     
                                         
             
 

function getPragueNow()            {
  try {
    const parts = new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Europe/Prague',
      weekday: 'short',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false,
    }).formatToParts(new Date());

    const map                         = {};
    for (const part of parts) {
      map[part.type] = part.value;
    }

    const weekdayLookup                         = {
      Sun: 0,
      Mon: 1,
      Tue: 2,
      Wed: 3,
      Thu: 4,
      Fri: 5,
      Sat: 6,
    };

    const dayIndex = weekdayLookup[map.weekday ?? ''] ?? new Date().getDay();
    const hour = map.hour === '24' ? '00' : (map.hour ?? '12');
    const minute = map.minute ?? '00';
    return { dayIndex, hm: `${hour}:${minute}` };
  } catch {
    const d = new Date();
    const hh = String(d.getHours()).padStart(2, '0');
    const mm = String(d.getMinutes()).padStart(2, '0');
    return { dayIndex: d.getDay(), hm: `${hh}:${mm}` };
  }
}
function initOpenStatus(config              )       {
  if (!config || !config.hours) {
    return;
  }

  const badges = document.querySelectorAll             ('[data-open-status]');
  const hourRows = document.querySelectorAll             ('[data-day-row]');
  if (!badges.length && !hourRows.length) {
    return;
  }

  const { dayIndex, hm } = getPragueNow();
  const todayKey = DAY_KEYS[dayIndex];

  hourRows.forEach((row) => {
    row.classList.toggle('is-today', row.dataset.dayRow === todayKey);
  });

  const todaySchedule                          = config.hours[todayKey];
  let isOpen = false;
  let label = config.i18n.closedNow;
  let detail = '';

  if (todaySchedule && !todaySchedule.closed && todaySchedule.open && todaySchedule.close) {
    if (hm >= todaySchedule.open && hm < todaySchedule.close) {
      isOpen = true;
      label = config.i18n.openNow;
      detail = `${config.i18n.todayUntil} ${todaySchedule.close}`;
    } else if (hm < todaySchedule.open) {
      label = config.i18n.closedNow;
      detail = `${config.i18n.opensToday} ${todaySchedule.open}`;
    }
  }

  if (!isOpen && !detail) {
    for (let offset = 1; offset <= 7; offset += 1) {
      const nextKey = DAY_KEYS[(dayIndex + offset) % 7];
      const nextRow = config.hours[nextKey];
      if (nextRow && !nextRow.closed && nextRow.open) {
        const dayText = offset === 1 ? config.i18n.tomorrow : (DAY_SHORT[nextKey] ?? nextKey);
        detail = `${config.i18n.opensAt} ${dayText} v ${nextRow.open}`;
        break;
      }
    }
  }

  badges.forEach((badge) => {
    badge.classList.toggle('is-open', isOpen);
    badge.classList.toggle('is-closed', !isOpen);
    const labelEl = badge.querySelector             ('[data-status-label]');
    const detailEl = badge.querySelector             ('[data-status-detail]');
    if (labelEl) {
      labelEl.textContent = label;
    }
    if (detailEl) {
      detailEl.textContent = detail;
    }
  });
}

function initMenuFilter(emptyMessage        )       {
  const menuSection = document.getElementById('menu');
  if (!menuSection) {
    return;
  }

  const catTabs = Array.from(menuSection.querySelectorAll                   ('[data-menu-cat]'));
  const tagChips = Array.from(menuSection.querySelectorAll                   ('[data-menu-tag]'));
  const groups = Array.from(menuSection.querySelectorAll             ('[data-menu-group]'));
  const cards = Array.from(menuSection.querySelectorAll             ('[data-menu-item]'));
  const emptyState = menuSection.querySelector             ('[data-menu-empty]');

  let activeCat = 'all';
  let activeTag = 'all';

  function applyFilter()       {
    let visibleCount = 0;

    groups.forEach((group) => {
      const groupSlug = group.dataset.menuGroup ?? '';
      const groupMatchesCat = activeCat === 'all' || activeCat === groupSlug;

      if (!groupMatchesCat) {
        group.hidden = true;
        return;
      }

      const itemsInGroup = Array.from(group.querySelectorAll             ('[data-menu-item]'));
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

  function selectCategory(slug        )       {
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

    tab.addEventListener('keydown', (e               ) => {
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
  const jumpCards = document.querySelectorAll             ('[data-jump-cat]');
  jumpCards.forEach((card) => {
    card.addEventListener('click', (e       ) => {
      const targetCat = card.dataset.jumpCat;
      if (!targetCat) {
        return;
      }
      const matchingTab = catTabs.find((tab) => tab.dataset.menuCat === targetCat);
      if (matchingTab) {
        selectCategory(targetCat);
      }
      if ((e.currentTarget               ).tagName !== 'A') {
        menuSection.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  if (cards.length > 0) {
    applyFilter();
  }
}

function initGalleryLightbox()       {
  const gallerySection = document.getElementById('galerie');
  if (!gallerySection) {
    return;
  }

  const filterButtons = Array.from(gallerySection.querySelectorAll                   ('[data-gallery-filter]'));
  const items = Array.from(gallerySection.querySelectorAll             ('[data-gallery-item]'));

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

  const dialog = document.getElementById('zarat-lightbox')                            ;
  if (!dialog) {
    return;
  }

  const mediaHost = dialog.querySelector             ('[data-lightbox-media]');
  const captionEl = dialog.querySelector             ('[data-lightbox-caption]');
  const closeBtn = dialog.querySelector                   ('[data-lightbox-close]');
  const prevBtn = dialog.querySelector                   ('[data-lightbox-prev]');
  const nextBtn = dialog.querySelector                   ('[data-lightbox-next]');

  const triggers = Array.from(gallerySection.querySelectorAll                   ('[data-lightbox-src]'));
  if (!triggers.length) {
    return;
  }

  let currentIndex = 0;
  let lastFocused                     = null;

  function showSlide(index        )       {
    const visibleTriggers = triggers.filter((btn) => {
      const card = btn.closest             ('[data-gallery-item]');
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
        const card = btn.closest             ('[data-gallery-item]');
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

  function closeModal()       {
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

  dialog.addEventListener('click', (e            ) => {
    if (e.target === dialog) {
      closeModal();
    }
  });

  dialog.addEventListener('keydown', (e               ) => {
    if (e.key === 'ArrowLeft') {
      showSlide(currentIndex - 1);
    } else if (e.key === 'ArrowRight') {
      showSlide(currentIndex + 1);
    } else if (e.key === 'Escape') {
      closeModal();
    }
  });
}

const STORAGE_KEY = 'zarat_privacy_consent_v1';
function readPrivacyState()                    {
  try {
    if (typeof window.localStorage !== 'undefined') {
      const raw = window.localStorage.getItem(STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw)                              ;
        return {
          maps: Boolean(parsed.maps),
          analytics: Boolean(parsed.analytics),
          decided: true,
        };
      }
    }
  } catch {
    // Fallback při blokovaném localStorage
  }

  return { maps: false, analytics: false, decided: false };
}
function writePrivacyState(next                   )       {
  const payload                    = {
    maps: Boolean(next.maps),
    analytics: Boolean(next.analytics),
    decided: true,
  };

  try {
    if (typeof window.localStorage !== 'undefined') {
      window.localStorage.setItem(STORAGE_KEY, JSON.stringify(payload));
    }
  } catch {
    // Fallback
  }

  if (typeof document !== 'undefined' && typeof CustomEvent === 'function') {
    document.dispatchEvent(new CustomEvent('zarat:privacy-updated', { detail: payload }));
  }
}
function initPrivacyControls(config              )       {
  const banner = document.querySelector             ('[data-cookie-banner]');
  const dialog = document.getElementById('zarat-privacy-dialog')                            ;
  const openBtns = Array.from(document.querySelectorAll                   ('[data-cookie-settings-open]'));

  const mapsCheckbox = dialog?.querySelector                  ('[data-consent-maps]') ?? null;
  const analyticsCheckbox = dialog?.querySelector                  ('[data-consent-analytics]') ?? null;

  function syncInputs()       {
    const state = readPrivacyState();
    if (mapsCheckbox) {
      mapsCheckbox.checked = state.maps;
    }
    if (analyticsCheckbox) {
      analyticsCheckbox.checked = state.analytics;
    }
  }

  function hideBanner()       {
    if (banner) {
      banner.hidden = true;
    }
  }

  function openDialog()       {
    if (!dialog) {
      return;
    }
    syncInputs();
    if (typeof dialog.showModal === 'function') {
      dialog.showModal();
    } else {
      dialog.setAttribute('open', 'open');
    }
  }

  function closeDialog()       {
    if (!dialog) {
      return;
    }
    if (typeof dialog.close === 'function' && dialog.open) {
      dialog.close();
    } else {
      dialog.removeAttribute('open');
    }
  }

  const initial = readPrivacyState();
  if (banner && config?.privacy?.bannerMode === 'consent_banner' && !initial.decided) {
    banner.hidden = false;
  }

  banner?.querySelector                   ('[data-cookie-accept]')?.addEventListener('click', () => {
    writePrivacyState({ maps: true, analytics: true, decided: true });
    hideBanner();
  });

  banner?.querySelector                   ('[data-cookie-reject]')?.addEventListener('click', () => {
    writePrivacyState({ maps: false, analytics: false, decided: true });
    hideBanner();
  });

  openBtns.forEach((btn) => {
    btn.addEventListener('click', openDialog);
  });

  dialog?.querySelector                   ('[data-privacy-close]')?.addEventListener('click', closeDialog);

  dialog?.querySelector                   ('[data-privacy-reject]')?.addEventListener('click', () => {
    writePrivacyState({ maps: false, analytics: false, decided: true });
    hideBanner();
    closeDialog();
  });

  dialog?.querySelector                   ('[data-privacy-save]')?.addEventListener('click', () => {
    writePrivacyState({
      maps: Boolean(mapsCheckbox?.checked),
      analytics: Boolean(analyticsCheckbox?.checked),
      decided: true,
    });
    hideBanner();
    closeDialog();
  });

  dialog?.querySelector                   ('[data-privacy-accept-all]')?.addEventListener('click', () => {
    writePrivacyState({ maps: true, analytics: true, decided: true });
    hideBanner();
    closeDialog();
  });

  dialog?.addEventListener('click', (e            ) => {
    if (e.target === dialog) {
      closeDialog();
    }
  });
}

function initNavigation()       {
  const toggleBtn = document.querySelector                   ('[data-nav-toggle]');
  const navPanel = document.querySelector             ('[data-nav-panel]');
  if (!toggleBtn || !navPanel) {
    return;
  }

  function setExpanded(open         )       {
    toggleBtn?.setAttribute('aria-expanded', open ? 'true' : 'false');
    toggleBtn?.setAttribute('aria-label', open ? 'Zavřít hlavní menu' : 'Otevřít hlavní menu');
    navPanel?.classList.toggle('is-open', open);
    document.body.classList.toggle('zarat-nav-open', open);
  }

  toggleBtn.addEventListener('click', () => {
    const isOpen = toggleBtn.getAttribute('aria-expanded') === 'true';
    setExpanded(!isOpen);
  });

  navPanel.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      if (navPanel.classList.contains('is-open')) {
        setExpanded(false);
      }
    });
  });

  document.addEventListener('click', (e            ) => {
    if (!navPanel.classList.contains('is-open')) {
      return;
    }
    const target = e.target               ;
    if (target && !navPanel.contains(target) && !toggleBtn.contains(target)) {
      setExpanded(false);
    }
  });

  if (typeof window.addEventListener === 'function') {
    window.addEventListener('resize', () => {
      if (window.innerWidth > 900 && navPanel.classList.contains('is-open')) {
        setExpanded(false);
      }
    });
  }

  document.addEventListener('keydown', (e               ) => {
    if (e.key === 'Escape' && navPanel.classList.contains('is-open')) {
      setExpanded(false);
      toggleBtn.focus();
    }
  });
}
function initMapFacade()       {
  const mapWrap = document.querySelector             ('[data-map-facade]');
  const loadBtn = document.querySelector                   ('[data-map-load]');
  if (!mapWrap || !loadBtn) {
    return;
  }

  const schematic = typeof mapWrap.querySelector === 'function'
    ? mapWrap.querySelector             ('.zarat-map-schematic')
    : null;
  let activeFrame                           = null;

  function mountMap()       {
    const src = mapWrap?.dataset.mapSrc;
    if (!mapWrap || !src || activeFrame) {
      return;
    }

    const iframe = document.createElement('iframe');
    iframe.src = src;
    iframe.title = 'Interaktivní mapa Zarat Kebab Jičín (Židovská 69, vchod z Palackého)';
    iframe.loading = 'lazy';
    iframe.referrerPolicy = 'no-referrer-when-downgrade';
    iframe.setAttribute('sandbox', 'allow-scripts allow-same-origin allow-popups');
    iframe.className = 'zarat-osm-frame';

    if (schematic) {
      schematic.hidden = true;
    } else {
      mapWrap.innerHTML = '';
    }
    mapWrap.appendChild(iframe);
    activeFrame = iframe;
  }

  function unmountMap()       {
    if (activeFrame) {
      activeFrame.remove();
      activeFrame = null;
    }
    if (schematic) {
      schematic.hidden = false;
    }
  }

  loadBtn.addEventListener('click', () => {
    const current = readPrivacyState();
    writePrivacyState({ maps: true, analytics: current.analytics, decided: true });
    mountMap();
  });

  if (readPrivacyState().maps) {
    mountMap();
  }

  document.addEventListener('zarat:privacy-updated', (ev       ) => {
    const detail = (ev                                  ).detail;
    if (!detail) {
      return;
    }
    if (detail.maps) {
      mountMap();
    } else {
      unmountMap();
    }
  });
}

function bootstrap()       {
  const config = window.ZARAT_CONFIG;
  initOpenStatus(config);
  initMenuFilter(config?.i18n?.noItems ?? 'Pro zvolený filtr nejsou k dispozici žádné položky.');
  initGalleryLightbox();
  initNavigation();
  initMapFacade();
  initPrivacyControls(config);
}

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', bootstrap);
} else {
  bootstrap();
}
})();
