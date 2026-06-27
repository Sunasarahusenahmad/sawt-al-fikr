import { defineRouting } from 'next-intl/routing';
import { LOCALES, DEFAULT_LOCALE } from '@/constants/locales';

/**
 * Locale-based routing config (Doc 02 §7.1 / Doc 04 §7.1).
 * Every public route is prefixed with the locale: /en/..., /ur/..., etc.
 */
export const routing = defineRouting({
  locales: LOCALES,
  defaultLocale: DEFAULT_LOCALE,
  // Always show the locale prefix (/en/articles) for unambiguous SEO + hreflang.
  localePrefix: 'always',
});
