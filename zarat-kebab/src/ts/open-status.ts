import type { DaySchedule, ZaratConfig } from './types';

const DAY_KEYS = ['sun', 'mon', 'tue', 'wed', 'thu', 'fri', 'sat'] as const;
const DAY_SHORT: Record<string, string> = {
  mon: 'Po',
  tue: 'Út',
  wed: 'St',
  thu: 'Čt',
  fri: 'Pá',
  sat: 'So',
  sun: 'Ne',
};

interface PragueNow {
  dayIndex: number; // 0 = sun .. 6 = sat
  hm: string;
}

function getPragueNow(): PragueNow {
  try {
    const parts = new Intl.DateTimeFormat('en-GB', {
      timeZone: 'Europe/Prague',
      weekday: 'short',
      hour: '2-digit',
      minute: '2-digit',
      hour12: false,
    }).formatToParts(new Date());

    const map: Record<string, string> = {};
    for (const part of parts) {
      map[part.type] = part.value;
    }

    const weekdayLookup: Record<string, number> = {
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

export function initOpenStatus(config?: ZaratConfig): void {
  if (!config || !config.hours) {
    return;
  }

  const badges = document.querySelectorAll<HTMLElement>('[data-open-status]');
  const hourRows = document.querySelectorAll<HTMLElement>('[data-day-row]');
  if (!badges.length && !hourRows.length) {
    return;
  }

  const { dayIndex, hm } = getPragueNow();
  const todayKey = DAY_KEYS[dayIndex];

  hourRows.forEach((row) => {
    row.classList.toggle('is-today', row.dataset.dayRow === todayKey);
  });

  const todaySchedule: DaySchedule | undefined = config.hours[todayKey];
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
    const labelEl = badge.querySelector<HTMLElement>('[data-status-label]');
    const detailEl = badge.querySelector<HTMLElement>('[data-status-detail]');
    if (labelEl) {
      labelEl.textContent = label;
    }
    if (detailEl) {
      detailEl.textContent = detail;
    }
  });
}
