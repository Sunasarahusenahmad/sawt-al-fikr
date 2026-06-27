import type { Locale } from '@/constants/locales';

const INTL_LOCALE: Record<Locale, string> = {
  en: 'en-US',
  hi: 'hi-IN',
  ur: 'ur-PK',
  ar: 'ar',
};

/** Locale-aware date formatting (Doc 04 §3.4 — never hand-built strings). */
export function formatDate(iso: string, locale: Locale): string {
  return new Intl.DateTimeFormat(INTL_LOCALE[locale], {
    year: 'numeric',
    month: 'long',
    day: 'numeric',
  }).format(new Date(iso));
}

/** Format a duration in seconds as m:ss (or h:mm:ss). Stays LTR. */
export function formatDuration(totalSeconds: number): string {
  const h = Math.floor(totalSeconds / 3600);
  const m = Math.floor((totalSeconds % 3600) / 60);
  const s = totalSeconds % 60;
  const mm = h > 0 ? String(m).padStart(2, '0') : String(m);
  const ss = String(s).padStart(2, '0');
  return h > 0 ? `${h}:${mm}:${ss}` : `${mm}:${ss}`;
}
