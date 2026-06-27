import { LOCALES, DEFAULT_LOCALE } from '@/constants/locales';

/** Public site origin — overridable per environment. */
export const SITE_URL =
  process.env.NEXT_PUBLIC_SITE_URL ?? 'https://www.sawt-al-fikr.com';

/**
 * Build hreflang alternates for a locale-agnostic path (Doc 02 §8 / Doc 04 §7.6).
 * `path` should start with '/' and exclude the locale segment.
 */
export function buildAlternates(path: string) {
  const clean = path === '/' ? '' : path;
  const languages: Record<string, string> = {};
  for (const locale of LOCALES) {
    languages[locale] = `${SITE_URL}/${locale}${clean}`;
  }
  languages['x-default'] = `${SITE_URL}/${DEFAULT_LOCALE}${clean}`;

  return {
    canonical: `${SITE_URL}/${DEFAULT_LOCALE}${clean}`,
    languages,
  };
}
