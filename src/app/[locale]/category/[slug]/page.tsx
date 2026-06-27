import type { Metadata } from 'next';
import { notFound } from 'next/navigation';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { routing } from '@/i18n/routing';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { ArticleCard } from '@/components/shared/ArticleCard';
import { VideoCard } from '@/components/shared/VideoCard';
import { buildAlternates } from '@/lib/seo';
import {
  getCategoryBySlug,
  getAllCategorySlugs,
} from '@/services/categories';
import { getArticles } from '@/services/articles';
import { getVideos } from '@/services/videos';

type Props = { params: Promise<{ locale: string; slug: string }> };

export function generateStaticParams() {
  return routing.locales.flatMap((locale) =>
    getAllCategorySlugs().map((slug) => ({ locale, slug }))
  );
}

export const revalidate = 120;

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale, slug } = await params;
  const category = await getCategoryBySlug(slug, locale as Locale);
  if (!category) return {};
  return {
    title: category.name,
    alternates: buildAlternates(`/category/${slug}`),
  };
}

/** Category hub — ISR (Doc 02 §4.9). Aggregates articles + videos. */
export default async function CategoryPage({ params }: Props) {
  const { locale, slug } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const category = await getCategoryBySlug(slug, typedLocale);
  if (!category) notFound();

  const t = await getTranslations();
  const [articles, videos] = await Promise.all([
    getArticles({ locale: typedLocale, category: slug, limit: 6 }),
    getVideos({ locale: typedLocale, category: slug, limit: 6 }),
  ]);

  const empty = articles.data.length === 0 && videos.data.length === 0;

  return (
    <Container className="py-16">
      <header className="mb-10 text-center">
        <p className="text-sm font-semibold uppercase tracking-[0.08em] text-accent">
          {t('navigation.home')}
        </p>
        <h1 className="mt-2 text-3xl font-bold text-primary sm:text-4xl">
          {category.name}
        </h1>
        <hr className="gold-rule mx-auto mt-6 max-w-xs" />
      </header>

      {empty && (
        <p className="py-16 text-center text-muted">{t('category.empty')}</p>
      )}

      {articles.data.length > 0 && (
        <section className="mb-14">
          <h2 className="mb-6 text-xl font-bold text-primary">
            {t('navigation.articles')}
          </h2>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {articles.data.map((a) => (
              <ArticleCard
                key={a.id}
                article={a}
                locale={typedLocale}
                minReadLabel={t('common.minRead', { count: a.readingMinutes })}
              />
            ))}
          </div>
        </section>
      )}

      {videos.data.length > 0 && (
        <section>
          <h2 className="mb-6 text-xl font-bold text-primary">
            {t('navigation.videos')}
          </h2>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {videos.data.map((v) => (
              <VideoCard key={v.id} video={v} />
            ))}
          </div>
        </section>
      )}
    </Container>
  );
}
