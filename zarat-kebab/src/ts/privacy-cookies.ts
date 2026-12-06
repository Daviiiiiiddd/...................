import type { ZaratConfig } from './types';

export interface ZaratPrivacyState {
  maps: boolean;
  analytics: boolean;
  decided: boolean;
}

const STORAGE_KEY = 'zarat_privacy_consent_v1';

export function readPrivacyState(): ZaratPrivacyState {
  try {
    if (typeof window.localStorage !== 'undefined') {
      const raw = window.localStorage.getItem(STORAGE_KEY);
      if (raw) {
        const parsed = JSON.parse(raw) as Partial<ZaratPrivacyState>;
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

export function writePrivacyState(next: ZaratPrivacyState): void {
  const payload: ZaratPrivacyState = {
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

export function initPrivacyControls(config?: ZaratConfig): void {
  const banner = document.querySelector<HTMLElement>('[data-cookie-banner]');
  const dialog = document.getElementById('zarat-privacy-dialog') as HTMLDialogElement | null;
  const openBtns = Array.from(document.querySelectorAll<HTMLButtonElement>('[data-cookie-settings-open]'));

  const mapsCheckbox = dialog?.querySelector<HTMLInputElement>('[data-consent-maps]') ?? null;
  const analyticsCheckbox = dialog?.querySelector<HTMLInputElement>('[data-consent-analytics]') ?? null;

  function syncInputs(): void {
    const state = readPrivacyState();
    if (mapsCheckbox) {
      mapsCheckbox.checked = state.maps;
    }
    if (analyticsCheckbox) {
      analyticsCheckbox.checked = state.analytics;
    }
  }

  function hideBanner(): void {
    if (banner) {
      banner.hidden = true;
    }
  }

  function openDialog(): void {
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

  function closeDialog(): void {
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

  banner?.querySelector<HTMLButtonElement>('[data-cookie-accept]')?.addEventListener('click', () => {
    writePrivacyState({ maps: true, analytics: true, decided: true });
    hideBanner();
  });

  banner?.querySelector<HTMLButtonElement>('[data-cookie-reject]')?.addEventListener('click', () => {
    writePrivacyState({ maps: false, analytics: false, decided: true });
    hideBanner();
  });

  openBtns.forEach((btn) => {
    btn.addEventListener('click', openDialog);
  });

  dialog?.querySelector<HTMLButtonElement>('[data-privacy-close]')?.addEventListener('click', closeDialog);

  dialog?.querySelector<HTMLButtonElement>('[data-privacy-reject]')?.addEventListener('click', () => {
    writePrivacyState({ maps: false, analytics: false, decided: true });
    hideBanner();
    closeDialog();
  });

  dialog?.querySelector<HTMLButtonElement>('[data-privacy-save]')?.addEventListener('click', () => {
    writePrivacyState({
      maps: Boolean(mapsCheckbox?.checked),
      analytics: Boolean(analyticsCheckbox?.checked),
      decided: true,
    });
    hideBanner();
    closeDialog();
  });

  dialog?.querySelector<HTMLButtonElement>('[data-privacy-accept-all]')?.addEventListener('click', () => {
    writePrivacyState({ maps: true, analytics: true, decided: true });
    hideBanner();
    closeDialog();
  });

  dialog?.addEventListener('click', (e: MouseEvent) => {
    if (e.target === dialog) {
      closeDialog();
    }
  });
}
