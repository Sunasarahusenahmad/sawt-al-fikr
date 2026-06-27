import type { Locale } from '@/constants/locales';
import type { ArticleSummary, VideoSummary, QuestionItem } from '@/types/content';
import { getArticles } from './articles';
import { getVideos } from './videos';
import { getQuestions } from './questions';

export interface SearchResults {
  query: string;
  articles: ArticleSummary[];
  videos: VideoSummary[];
  questions: QuestionItem[];
  total: number;
}

/**
 * Cross-content search (Doc 06 §0 / Doc 04 §6). The mock aggregates the
 * per-domain services; the real implementation will query the search engine
 * (Meilisearch/OpenSearch) with per-language analysis.
 */
export async function searchAll(
  query: string,
  locale: Locale
): Promise<SearchResults> {
  const q = query.trim();
  if (!q) {
    return { query: q, articles: [], videos: [], questions: [], total: 0 };
  }

  const [articles, videos, questions] = await Promise.all([
    getArticles({ locale, search: q, limit: 12 }),
    getVideos({ locale, search: q, limit: 12 }),
    getQuestions({ locale, search: q, limit: 12 }),
  ]);

  return {
    query: q,
    articles: articles.data,
    videos: videos.data,
    questions: questions.data,
    total:
      articles.data.length + videos.data.length + questions.data.length,
  };
}
