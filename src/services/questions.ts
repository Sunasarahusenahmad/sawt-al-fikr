import type { Locale } from '@/constants/locales';
import type { Paginated, ListParams } from '@/types/common';
import type { QuestionItem, QuestionFixture } from '@/types/content';
import { localize } from '@/lib/i18n-content';
import { paginate } from '@/lib/pagination';
import { questionFixtures } from './mock/data/questions';
import { findCategorySync } from './categories';
import { mockLatency } from './http/mode';

/** Questions service (Doc 06 §6). */

function toItem(fixture: QuestionFixture, locale: Locale): QuestionItem {
  return {
    id: fixture.id,
    slug: fixture.slug,
    question: localize(fixture.question, locale),
    answer: localize(fixture.answer, locale) || null,
    language: fixture.language,
    category: findCategorySync(fixture.categoryId, locale),
    publishedAt: fixture.publishedAt,
  };
}

const byDateDesc = (a: QuestionFixture, b: QuestionFixture) =>
  b.publishedAt.localeCompare(a.publishedAt);

export async function getQuestions(
  params: ListParams
): Promise<Paginated<QuestionItem>> {
  await mockLatency();
  const { locale, page = 1, limit = 10, category, search } = params;

  let items = [...questionFixtures].sort(byDateDesc);

  if (category) {
    const catId = `cat_${category}`;
    items = items.filter(
      (q) => q.categoryId === catId || q.categoryId === category
    );
  }
  if (search) {
    const ql = search.toLowerCase();
    items = items.filter((q) =>
      Object.values(q.question).some((v) => v?.toLowerCase().includes(ql))
    );
  }

  const { slice, pagination } = paginate(items, page, limit);
  return { data: slice.map((q) => toItem(q, locale)), meta: { pagination } };
}

export async function getFeaturedQuestions(
  locale: Locale,
  limit = 4
): Promise<QuestionItem[]> {
  await mockLatency();
  return questionFixtures
    .filter((q) => q.featured)
    .sort(byDateDesc)
    .slice(0, limit)
    .map((q) => toItem(q, locale));
}

export async function getQuestionBySlug(
  slug: string,
  locale: Locale
): Promise<QuestionItem | null> {
  await mockLatency();
  const found = questionFixtures.find((q) => q.slug === slug);
  return found ? toItem(found, locale) : null;
}

export function getAllQuestionSlugs(): string[] {
  return questionFixtures.map((q) => q.slug);
}
