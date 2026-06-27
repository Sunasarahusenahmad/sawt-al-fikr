import type { MetadataRoute } from 'next';
import { LOCALES } from '@/constants/locales';
import { SITE_URL } from '@/lib/seo';
import { getAllArticleSlugs } from '@/services/articles';
import { getAllVideoSlugs } from '@/services/videos';
import { getAllQuestionSlugs } from '@/services/questions';
import { getAllCategorySlugs } from '@/services/categories';

/**
 * Per-locale sitemap (Doc 02 §8 / Doc 04 §7.6). Emits every static page and
 * content URL across all four locales, with hreflang alternates.
 */
export default function sitemap(): MetadataRoute.Sitemap {
  const staticPaths = ['', '/about', '/articles', '/videos', '/questions', '/contact'];
  const dynamicPaths = [
    ...getAllArticleSlugs().map((s) => `/articles/${s}`),
    ...getAllVideoSlugs().map((s) => `/videos/${s}`),
    ...getAllQuestionSlugs().map((s) => `/questions/${s}`),
    ...getAllCategorySlugs().map((s) => `/category/${s}`),
  ];

  const allPaths = [...staticPaths, ...dynamicPaths];
  const now = new Date();

  return allPaths.flatMap((path) =>
    LOCALES.map((locale) => ({
      url: `${SITE_URL}/${locale}${path}`,
      lastModified: now,
      alternates: {
        languages: Object.fromEntries(
          LOCALES.map((l) => [l, `${SITE_URL}/${l}${path}`])
        ),
      },
    }))
  );
}
