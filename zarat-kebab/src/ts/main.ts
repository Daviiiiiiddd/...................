import { initOpenStatus } from './open-status';
import { initMenuFilter } from './menu-filter';
import { initGalleryLightbox } from './gallery-lightbox';
import { initNavigation, initMapFacade } from './navigation';
import { initPrivacyControls } from './privacy-cookies';

function bootstrap(): void {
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
