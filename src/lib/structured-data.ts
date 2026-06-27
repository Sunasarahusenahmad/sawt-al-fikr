import { SITE_URL } from './seo';
import type { Locale } from '@/constants/locales';

/**
 * JSON-LD schema builders (Doc 02 §8). Emitted server-side on the relevant
 * pages for rich results: Article, VideoObject, QAPage, BreadcrumbList,
 * WebSite + Organization.
 */

export function organizationSchema(name: string) {
  return {
    '@context': 'https://schema.org',
    '@type': 'Organization',
    name,
    url: SITE_URL,
  };
}

export function websiteSchema(name: string, locale: Locale) {
  return {
    '@context': 'https://schema.org',
    '@type': 'WebSite',
    name,
    url: `${SITE_URL}/${locale}`,
    inLanguage: locale,
    potentialAction: {
      '@type': 'SearchAction',
      target: `${SITE_URL}/${locale}/search?q={search_term_string}`,
      'query-input': 'required name=search_term_string',
    },
  };
}

export function articleSchema(input: {
  title: string;
  description: string;
  image: string;
  datePublished: string;
  url: string;
  authorName?: string;
  brand: string;
}) {
  return {
    '@context': 'https://schema.org',
    '@type': 'Article',
    headline: input.title,
    description: input.description,
    image: input.image,
    datePublished: input.datePublished,
    dateModified: input.datePublished,
    author: { '@type': 'Organization', name: input.authorName ?? input.brand },
    publisher: { '@type': 'Organization', name: input.brand },
    mainEntityOfPage: input.url,
  };
}

export function videoSchema(input: {
  title: string;
  description: string;
  thumbnail: string;
  uploadDate: string;
  embedUrl: string;
  durationSeconds: number;
}) {
  return {
    '@context': 'https://schema.org',
    '@type': 'VideoObject',
    name: input.title,
    description: input.description,
    thumbnailUrl: input.thumbnail,
    uploadDate: input.uploadDate,
    embedUrl: input.embedUrl,
    duration: `PT${Math.floor(input.durationSeconds / 60)}M${input.durationSeconds % 60}S`,
  };
}

export function qaPageSchema(input: { question: string; answer: string }) {
  return {
    '@context': 'https://schema.org',
    '@type': 'QAPage',
    mainEntity: {
      '@type': 'Question',
      name: input.question,
      acceptedAnswer: { '@type': 'Answer', text: input.answer },
    },
  };
}

export function breadcrumbSchema(items: { name: string; url: string }[]) {
  return {
    '@context': 'https://schema.org',
    '@type': 'BreadcrumbList',
    itemListElement: items.map((item, i) => ({
      '@type': 'ListItem',
      position: i + 1,
      name: item.name,
      item: item.url,
    })),
  };
}
