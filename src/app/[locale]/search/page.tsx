import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { SearchBar } from '@/components/shared/SearchBar';
import { ArticleCard } from '@/components/shared/ArticleCard';
import { VideoCard } from '@/components/shared/VideoCard';
import { QuestionCard } from '@/components/shared/QuestionCard';
import { searchAll } from '@/services/search';

type Props = {
  params: Promise<{ locale: string }>;
  searchParams: Promise<{ q?: string }>;
};

export async function generateMetadata({
  params,
  searchParams,
}: Props): Promise<Metadata> {
  const { locale } = await params;
  const { q } = await searchParams;
  const t = await getTranslations({ locale, namespace: 'search' });
  return {
    title: q ? t('resultsFor', { query: q }) : t('title'),
    // Avoid indexing empty/auto-generated query pages (Doc 02 §4.8).
    robots: q ? undefined : { index: false },
  };
}

/** Search — SSR, query-dependent (Doc 02 §4.8). */
export const dynamic = 'force-dynamic';

export default async function SearchPage({ params, searchParams }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const { q } = await searchParams;
  const t = await getTranslations();
  const results = q ? await searchAll(q, typedLocale) : null;

  return (
    <Container className="max-w-4xl py-16">
      <h1 className="text-3xl font-bold text-primary sm:text-4xl">
        {t('search.title')}
      </h1>
      <div className="mt-6">
        <SearchBar initialQuery={q ?? ''} />
      </div>

      {!q && (
        <p className="mt-12 text-center text-muted">{t('search.prompt')}</p>
      )}

      {results && (
        <div className="mt-10 space-y-12">
          <p className="text-sm text-muted">
            {t('search.resultsFor', { query: results.query })} · {results.total}
          </p>

          {results.total === 0 && (
            <p className="py-12 text-center text-muted">
              {t('search.noResults', { query: results.query })}
            </p>
          )}

          {results.articles.length > 0 && (
            <section>
              <h2 className="mb-5 text-xl font-bold text-primary">
                {t('navigation.articles')}
              </h2>
              <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {results.articles.map((a) => (
                  <ArticleCard
                    key={a.id}
                    article={a}
                    locale={typedLocale}
                    minReadLabel={t('common.minRead', {
                      count: a.readingMinutes,
                    })}
                  />
                ))}
              </div>
            </section>
          )}

          {results.videos.length > 0 && (
            <section>
              <h2 className="mb-5 text-xl font-bold text-primary">
                {t('navigation.videos')}
              </h2>
              <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                {results.videos.map((v) => (
                  <VideoCard key={v.id} video={v} />
                ))}
              </div>
            </section>
          )}

          {results.questions.length > 0 && (
            <section>
              <h2 className="mb-5 text-xl font-bold text-primary">
                {t('navigation.questions')}
              </h2>
              <div className="grid max-w-3xl gap-4">
                {results.questions.map((qn) => (
                  <QuestionCard
                    key={qn.id}
                    question={qn}
                    labels={{
                      answered: t('questions.answered'),
                      pending: t('questions.pending'),
                      viewAnswer: t('questions.viewAnswer'),
                    }}
                  />
                ))}
              </div>
            </section>
          )}
        </div>
      )}
    </Container>
  );
}
