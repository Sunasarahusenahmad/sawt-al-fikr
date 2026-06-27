import type { Locale } from '@/constants/locales';
import type { Paginated, ListParams } from '@/types/common';
import type { Video, VideoSummary, VideoFixture } from '@/types/content';
import { resolveField, localize } from '@/lib/i18n-content';
import { paginate } from '@/lib/pagination';
import { videoFixtures } from './mock/data/videos';
import { findCategorySync } from './categories';
import { mockLatency } from './http/mode';

/** Videos service (Doc 06 §5). */

function toSummary(fixture: VideoFixture, locale: Locale): VideoSummary {
  const title = resolveField(fixture.title, locale);
  return {
    id: fixture.id,
    slug: fixture.slug,
    title: title.value,
    thumbnail: {
      url: fixture.thumbnail.url,
      alt: localize(fixture.thumbnail.alt, locale),
    },
    durationSeconds: fixture.durationSeconds,
    sourceType: fixture.sourceType,
    category: findCategorySync(fixture.categoryId, locale),
    publishedAt: fixture.publishedAt,
    isFallback: title.isFallback,
  };
}

function toVideo(fixture: VideoFixture, locale: Locale): Video {
  const description = resolveField(fixture.description, locale);
  return {
    ...toSummary(fixture, locale),
    description: description.value,
    sourceUrl: fixture.sourceUrl,
  };
}

const byDateDesc = (a: VideoFixture, b: VideoFixture) =>
  b.publishedAt.localeCompare(a.publishedAt);

export async function getVideos(
  params: ListParams
): Promise<Paginated<VideoSummary>> {
  await mockLatency();
  const { locale, page = 1, limit = 9, category, search } = params;

  let items = [...videoFixtures].sort(byDateDesc);

  if (category) {
    const catId = `cat_${category}`;
    items = items.filter(
      (v) => v.categoryId === catId || v.categoryId === category
    );
  }
  if (search) {
    const q = search.toLowerCase();
    items = items.filter((v) =>
      Object.values(v.title).some((t) => t?.toLowerCase().includes(q))
    );
  }

  const { slice, pagination } = paginate(items, page, limit);
  return { data: slice.map((v) => toSummary(v, locale)), meta: { pagination } };
}

export async function getFeaturedVideos(
  locale: Locale,
  limit = 3
): Promise<VideoSummary[]> {
  await mockLatency();
  return videoFixtures
    .filter((v) => v.featured)
    .sort(byDateDesc)
    .slice(0, limit)
    .map((v) => toSummary(v, locale));
}

export async function getVideoBySlug(
  slug: string,
  locale: Locale
): Promise<Video | null> {
  await mockLatency();
  const found = videoFixtures.find((v) => v.slug === slug);
  return found ? toVideo(found, locale) : null;
}

export function getAllVideoSlugs(): string[] {
  return videoFixtures.map((v) => v.slug);
}
