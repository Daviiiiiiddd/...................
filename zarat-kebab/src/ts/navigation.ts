import { readPrivacyState, writePrivacyState, type ZaratPrivacyState } from './privacy-cookies';

export function initNavigation(): void {
  const toggleBtn = document.querySelector<HTMLButtonElement>('[data-nav-toggle]');
  const navPanel = document.querySelector<HTMLElement>('[data-nav-panel]');
  if (!toggleBtn || !navPanel) {
    return;
  }

  function setExpanded(open: boolean): void {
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

  document.addEventListener('click', (e: MouseEvent) => {
    if (!navPanel.classList.contains('is-open')) {
      return;
    }
    const target = e.target as Node | null;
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

  document.addEventListener('keydown', (e: KeyboardEvent) => {
    if (e.key === 'Escape' && navPanel.classList.contains('is-open')) {
      setExpanded(false);
      toggleBtn.focus();
    }
  });
}

export function initMapFacade(): void {
  const mapWrap = document.querySelector<HTMLElement>('[data-map-facade]');
  const loadBtn = document.querySelector<HTMLButtonElement>('[data-map-load]');
  if (!mapWrap || !loadBtn) {
    return;
  }

  const schematic = typeof mapWrap.querySelector === 'function'
    ? mapWrap.querySelector<HTMLElement>('.zarat-map-schematic')
    : null;
  let activeFrame: HTMLIFrameElement | null = null;

  function mountMap(): void {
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

  function unmountMap(): void {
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

  document.addEventListener('zarat:privacy-updated', (ev: Event) => {
    const detail = (ev as CustomEvent<ZaratPrivacyState>).detail;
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
