import type { Locale } from '@/constants/locales';
import type { CategorySummary, CategoryFixture } from '@/types/content';
import { localize } from '@/lib/i18n-content';
import { categoryFixtures } from './mock/data/categories';
import { mockLatency } from './http/mode';

/**
 * Categories service (Doc 06 §3). Single seam — swap to the real API by
 * flipping NEXT_PUBLIC_DATA_SOURCE; the resolved shape stays identical.
 */

export function resolveCategory(
  fixture: CategoryFixture,
  locale: Locale
): CategorySummary {
  return {
    id: fixture.id,
    slug: fixture.slug,
    name: localize(fixture.name, locale),
  };
}

export async function getCategories(locale: Locale): Promise<CategorySummary[]> {
  await mockLatency();
  return categoryFixtures.map((c) => resolveCategory(c, locale));
}

export async function getCategoryBySlug(
  slug: string,
  locale: Locale
): Promise<CategorySummary | null> {
  await mockLatency();
  const found = categoryFixtures.find((c) => c.slug === slug);
  return found ? resolveCategory(found, locale) : null;
}

/** Internal lookup used by other services to embed category summaries. */
export function findCategorySync(
  id: string,
  locale: Locale
): CategorySummary {
  const found = categoryFixtures.find((c) => c.id === id);
  return found
    ? resolveCategory(found, locale)
    : { id, slug: 'uncategorized', name: '—' };
}

/** All category slugs for generateStaticParams (Doc 02 §4.9). */
export function getAllCategorySlugs(): string[] {
  return categoryFixtures.map((c) => c.slug);
}
