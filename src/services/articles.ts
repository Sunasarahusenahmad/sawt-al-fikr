import type { Locale } from '@/constants/locales';
import type { Paginated, ListParams } from '@/types/common';
import type { Article, ArticleSummary, ArticleFixture } from '@/types/content';
import { resolveField, localize } from '@/lib/i18n-content';
import { paginate } from '@/lib/pagination';
import { articleFixtures } from './mock/data/articles';
import { findCategorySync } from './categories';
import { mockLatency } from './http/mode';

/**
 * Articles service (Doc 06 §4). Public reads resolve to one locale and
 * include an isFallback flag (Doc 04 §2.3).
 */

function toSummary(fixture: ArticleFixture, locale: Locale): ArticleSummary {
  const title = resolveField(fixture.title, locale);
  const excerpt = resolveField(fixture.excerpt, locale);
  return {
    id: fixture.id,
    slug: fixture.slug,
    title: title.value,
    excerpt: excerpt.value,
    category: findCategorySync(fixture.categoryId, locale),
    featuredImage: {
      url: fixture.featuredImage.url,
      alt: localize(fixture.featuredImage.alt, locale),
    },
    publishedAt: fixture.publishedAt,
    readingMinutes: fixture.readingMinutes,
    isFallback: title.isFallback,
  };
}

function toArticle(fixture: ArticleFixture, locale: Locale): Article {
  const body = resolveField(fixture.body, locale);
  return { ...toSummary(fixture, locale), body: body.value };
}

function sortByDateDesc(a: ArticleFixture, b: ArticleFixture) {
  return b.publishedAt.localeCompare(a.publishedAt);
}

export async function getArticles(
  params: ListParams
): Promise<Paginated<ArticleSummary>> {
  await mockLatency();
  const { locale, page = 1, limit = 9, category, search } = params;

  let items = [...articleFixtures].sort(sortByDateDesc);

  if (category) {
    const catId = `cat_${category}`;
    items = items.filter(
      (a) => a.categoryId === catId || a.categoryId === category
    );
  }

  if (search) {
    const q = search.toLowerCase();
    items = items.filter((a) =>
      Object.values(a.title)
        .concat(Object.values(a.excerpt))
        .some((v) => v?.toLowerCase().includes(q))
    );
  }

  const { slice, pagination } = paginate(items, page, limit);
  return {
    data: slice.map((a) => toSummary(a, locale)),
    meta: { pagination },
  };
}

export async function getFeaturedArticles(
  locale: Locale,
  limit = 3
): Promise<ArticleSummary[]> {
  await mockLatency();
  return articleFixtures
    .filter((a) => a.featured)
    .sort(sortByDateDesc)
    .slice(0, limit)
    .map((a) => toSummary(a, locale));
}

export async function getArticleBySlug(
  slug: string,
  locale: Locale
): Promise<Article | null> {
  await mockLatency();
  const found = articleFixtures.find((a) => a.slug === slug);
  return found ? toArticle(found, locale) : null;
}

/** All slugs for generateStaticParams (Doc 02 §4.4). */
export function getAllArticleSlugs(): string[] {
  return articleFixtures.map((a) => a.slug);
}
