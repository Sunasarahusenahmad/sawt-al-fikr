import { FALLBACK_LOCALE, LOCALES, type Locale } from '@/constants/locales';
import type { LocalizedText, ResolvedField } from '@/types/common';

/**
 * Resolve a per-language field for the requested locale, applying the
 * dynamic-content fallback chain (Doc 04 §2.4 / Appendix B):
 *   requested → fallback (en) → first non-empty → empty.
 */
export function resolveField(
  field: LocalizedText,
  locale: Locale
): ResolvedField {
  const requested = field[locale];
  if (requested && requested.trim()) {
    return { value: requested, isFallback: false };
  }

  const fallback = field[FALLBACK_LOCALE];
  if (fallback && fallback.trim()) {
    return { value: fallback, isFallback: true };
  }

  for (const l of LOCALES) {
    const v = field[l];
    if (v && v.trim()) return { value: v, isFallback: true };
  }

  return { value: '', isFallback: true };
}

/** Convenience: just the resolved string. */
export function localize(field: LocalizedText, locale: Locale): string {
  return resolveField(field, locale).value;
}
