import { getRequestConfig } from 'next-intl/server';
import { hasLocale } from 'next-intl';
import { routing } from './routing';
import { DEFAULT_LOCALE } from '@/constants/locales';

/**
 * Per-request i18n config. Loads the static UI message catalog for the
 * active locale (Doc 04 §1). Falls back to the default locale if the
 * requested one is invalid.
 */
export default getRequestConfig(async ({ requestLocale }) => {
  const requested = await requestLocale;
  const locale = hasLocale(routing.locales, requested)
    ? requested
    : DEFAULT_LOCALE;

  return {
    locale,
    messages: (await import(`./messages/${locale}.json`)).default,
  };
});
