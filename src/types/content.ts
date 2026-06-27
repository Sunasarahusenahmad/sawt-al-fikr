import type { Locale } from '@/constants/locales';
import type { LocalizedText } from './common';

/* =============================================================
   Resolved DTOs — what services return to pages for ONE locale.
   These mirror the public API responses in Doc 06 (single-language,
   with an isFallback flag).
   ============================================================= */

export interface CategorySummary {
  id: string;
  name: string;
  slug: string;
}

export interface ImageRef {
  url: string;
  alt: string;
}

export interface ArticleSummary {
  id: string;
  title: string;
  slug: string;
  excerpt: string;
  category: CategorySummary;
  featuredImage: ImageRef;
  publishedAt: string;
  readingMinutes: number;
  isFallback: boolean;
}

export interface Article extends ArticleSummary {
  body: string;
}

export interface VideoSummary {
  id: string;
  title: string;
  slug: string;
  thumbnail: ImageRef;
  durationSeconds: number;
  sourceType: 'youtube' | 'vimeo' | 'self_hosted';
  category: CategorySummary;
  publishedAt: string;
  isFallback: boolean;
}

export interface Video extends VideoSummary {
  description: string;
  sourceUrl: string;
}

export interface QuestionItem {
  id: string;
  slug: string;
  question: string;
  answer: string | null;
  /** Language the question was submitted in (Doc 04 §5 — preserved). */
  language: Locale;
  category: CategorySummary;
  publishedAt: string;
}

/* =============================================================
   Fixture shapes — how demo data is stored (all locales).
   The services layer resolves these to the DTOs above per request.
   ============================================================= */

export interface CategoryFixture {
  id: string;
  slug: string;
  name: LocalizedText;
}

export interface ArticleFixture {
  id: string;
  slug: string;
  categoryId: string;
  featuredImage: { url: string; alt: LocalizedText };
  publishedAt: string;
  readingMinutes: number;
  featured: boolean;
  title: LocalizedText;
  excerpt: LocalizedText;
  body: LocalizedText;
}

export interface VideoFixture {
  id: string;
  slug: string;
  categoryId: string;
  thumbnail: { url: string; alt: LocalizedText };
  durationSeconds: number;
  sourceType: 'youtube' | 'vimeo' | 'self_hosted';
  sourceUrl: string;
  publishedAt: string;
  featured: boolean;
  title: LocalizedText;
  description: LocalizedText;
}

export interface QuestionFixture {
  id: string;
  slug: string;
  categoryId: string;
  language: Locale;
  publishedAt: string;
  featured: boolean;
  /** Question text is single-language (Doc 04 §5) but we provide localized
   *  demo strings so each UI locale shows readable content. */
  question: LocalizedText;
  answer: LocalizedText;
}
