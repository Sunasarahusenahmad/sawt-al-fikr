import type { Locale } from '@/constants/locales';

/** A field authored per language (Doc 04 §2.1). May be partially filled. */
export type LocalizedText = Partial<Record<Locale, string>>;

/** Result of resolving a LocalizedText for one locale (Doc 04 Appendix B). */
export interface ResolvedField {
  value: string;
  /** True when served via the fallback chain rather than the requested locale. */
  isFallback: boolean;
}

export interface Pagination {
  page: number;
  limit: number;
  total: number;
  totalPages: number;
  hasNext: boolean;
  hasPrev: boolean;
}

/** Standard paginated API envelope (Doc 06 §12.4). */
export interface Paginated<T> {
  data: T[];
  meta: { pagination: Pagination };
}

export interface ListParams {
  locale: Locale;
  page?: number;
  limit?: number;
  category?: string;
  search?: string;
}
