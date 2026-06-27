/**
 * Canonical locale source of truth (Doc 04 §0.3).
 * Every layer — routing, fonts, CSS direction, fallback, validation, search —
 * derives from this single list. Adding a 5th language is a change here plus
 * content/translation work.
 */

export const LOCALES = ['en', 'hi', 'ur', 'ar'] as const;

export type Locale = (typeof LOCALES)[number];

export const DEFAULT_LOCALE: Locale = 'en';

/** Fallback locale used when a translation is missing (Doc 04 §2.4). */
export const FALLBACK_LOCALE: Locale = 'en';

/** Text direction per locale (Doc 04 §3). */
export const LOCALE_DIRECTION: Record<Locale, 'ltr' | 'rtl'> = {
  en: 'ltr',
  hi: 'ltr',
  ur: 'rtl',
  ar: 'rtl',
};

/** Human-readable native names for the language switcher. */
export const LOCALE_LABELS: Record<Locale, string> = {
  en: 'English',
  hi: 'हिन्दी',
  ur: 'اردو',
  ar: 'العربية',
};

/** RTL locales (Urdu, Arabic). */
export const RTL_LOCALES: Locale[] = LOCALES.filter(
  (l) => LOCALE_DIRECTION[l] === 'rtl'
);

export function isLocale(value: string): value is Locale {
  return (LOCALES as readonly string[]).includes(value);
}

export function getDirection(locale: Locale): 'ltr' | 'rtl' {
  return LOCALE_DIRECTION[locale];
}
