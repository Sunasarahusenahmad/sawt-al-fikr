import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { VideoCard } from '@/components/shared/VideoCard';
import { Pagination } from '@/components/shared/Pagination';
import { CategoryFilters } from '@/components/shared/CategoryFilters';
import { buildAlternates } from '@/lib/seo';
import { getVideos } from '@/services/videos';
import { getCategories } from '@/services/categories';

type Props = {
  params: Promise<{ locale: string }>;
  searchParams: Promise<{ page?: string; category?: string }>;
};

export async function generateMetadata({
  params,
}: Pick<Props, 'params'>): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'videos' });
  return {
    title: t('title'),
    description: t('subtitle'),
    alternates: buildAlternates('/videos'),
  };
}

export const revalidate = 120;

export default async function VideosPage({ params, searchParams }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const { page, category } = await searchParams;
  const t = await getTranslations();

  const [{ data: videos, meta }, categories] = await Promise.all([
    getVideos({
      locale: typedLocale,
      page: page ? Number(page) : 1,
      category,
    }),
    getCategories(typedLocale),
  ]);

  return (
    <Container className="py-16">
      <header className="mb-10 text-center">
        <h1 className="text-3xl font-bold text-primary sm:text-4xl">
          {t('videos.title')}
        </h1>
        <p className="mx-auto mt-3 max-w-2xl text-muted">
          {t('videos.subtitle')}
        </p>
        <hr className="gold-rule mx-auto mt-6 max-w-xs" />
      </header>

      <CategoryFilters
        categories={categories}
        basePath="/videos"
        activeCategory={category}
        allLabel={t('common.all')}
      />

      {videos.length === 0 ? (
        <p className="py-20 text-center text-muted">{t('videos.empty')}</p>
      ) : (
        <>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {videos.map((video) => (
              <VideoCard key={video.id} video={video} />
            ))}
          </div>
          <Pagination
            pagination={meta.pagination}
            basePath="/videos"
            query={{ category }}
            labels={{
              prev: t('common.previous'),
              next: t('common.next'),
              page: t('common.page'),
            }}
          />
        </>
      )}
    </Container>
  );
}
