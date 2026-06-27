import { setRequestLocale, getTranslations } from 'next-intl/server';
import type { Locale } from '@/constants/locales';
import { Link } from '@/i18n/navigation';
import { Container } from '@/components/layout/Container';
import { ArticleCard } from '@/components/shared/ArticleCard';
import { VideoCard } from '@/components/shared/VideoCard';
import { QuestionCard } from '@/components/shared/QuestionCard';
import { JsonLd } from '@/components/seo/JsonLd';
import { organizationSchema, websiteSchema } from '@/lib/structured-data';
import { getFeaturedArticles } from '@/services/articles';
import { getFeaturedVideos } from '@/services/videos';
import { getFeaturedQuestions } from '@/services/questions';

type Props = { params: Promise<{ locale: string }> };

export const revalidate = 120;

/**
 * Home page — ISR (Doc 02 §4.1). Server Component; data fetched in parallel
 * from the mock services seam (Doc 02 §11).
 */
export default async function HomePage({ params }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;
  const t = await getTranslations();

  const [featured, videos, questions] = await Promise.all([
    getFeaturedArticles(typedLocale, 3),
    getFeaturedVideos(typedLocale, 3),
    getFeaturedQuestions(typedLocale, 4),
  ]);

  const qLabels = {
    answered: t('questions.answered'),
    pending: t('questions.pending'),
    viewAnswer: t('questions.viewAnswer'),
  };

  return (
    <>
      <JsonLd
        data={[
          organizationSchema(t('common.brand')),
          websiteSchema(t('common.brand'), typedLocale),
        ]}
      />
      {/* Hero — emerald depth band with subtle gold accents (Doc 07 §2.5) */}
      <section className="relative overflow-hidden bg-gradient-to-br from-primary to-charcoal text-page">
        <Container className="relative py-20 sm:py-28">
          <div className="mx-auto max-w-3xl text-center">
            <p className="mb-4 text-sm font-semibold uppercase tracking-[0.08em] text-accent-light">
              {t('common.tagline')}
            </p>
            <h1 className="text-4xl font-bold leading-tight sm:text-5xl">
              {t('home.heroTitle')}
            </h1>
            <p className="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-beige">
              {t('home.heroSubtitle')}
            </p>
            <div className="mt-10 flex flex-wrap items-center justify-center gap-4">
              <Link
                href="/articles"
                className="rounded-md bg-accent px-6 py-3 font-semibold text-charcoal shadow-gold transition-colors hover:bg-accent-light"
              >
                {t('home.exploreArticles')}
              </Link>
              <Link
                href="/questions"
                className="rounded-md border border-page/30 px-6 py-3 font-semibold text-page transition-colors hover:bg-page/10"
              >
                {t('home.askQuestion')}
              </Link>
            </div>
          </div>
        </Container>
      </section>

      {/* Featured articles */}
      <Container className="py-16">
        <SectionHeading title={t('home.featuredArticles')} href="/articles" viewAll={t('common.viewAll')} />
        <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          {featured.map((article) => (
            <ArticleCard
              key={article.id}
              article={article}
              locale={typedLocale}
              minReadLabel={t('common.minRead', { count: article.readingMinutes })}
            />
          ))}
        </div>
      </Container>

      {/* Latest videos — on the alt surface for rhythm */}
      <section className="bg-surface-2">
        <Container className="py-16">
          <SectionHeading title={t('home.latestVideos')} href="/videos" viewAll={t('common.viewAll')} />
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {videos.map((video) => (
              <VideoCard key={video.id} video={video} />
            ))}
          </div>
        </Container>
      </section>

      {/* Popular questions */}
      <Container className="py-16">
        <SectionHeading title={t('home.popularQuestions')} href="/questions" viewAll={t('common.viewAll')} />
        <div className="mx-auto grid max-w-3xl gap-4">
          {questions.map((question) => (
            <QuestionCard key={question.id} question={question} labels={qLabels} />
          ))}
        </div>
      </Container>
    </>
  );
}

function SectionHeading({
  title,
  href,
  viewAll,
}: {
  title: string;
  href: string;
  viewAll: string;
}) {
  return (
    <div className="mb-8 flex items-center justify-between">
      <h2 className="text-2xl font-bold text-primary">{title}</h2>
      <Link href={href} className="text-sm font-medium text-primary hover:underline">
        {viewAll}
      </Link>
    </div>
  );
}
