export interface DaySchedule {
  open: string;
  close: string;
  closed: number | boolean;
}

export interface ZaratConfig {
  hours: Record<string, DaySchedule>;
  gps: { lat: number; lng: number };
  privacy?: {
    bannerMode: 'technical_only' | 'consent_banner' | string;
  };
  i18n: {
    openNow: string;
    closedNow: string;
    todayUntil: string;
    opensToday: string;
    opensAt: string;
    tomorrow: string;
    noItems: string;
    closeModal: string;
  };
}

declare global {
  interface Window {
    ZARAT_CONFIG?: ZaratConfig;
  }
}
