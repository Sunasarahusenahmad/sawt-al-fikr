import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { ArticleCard } from '@/components/shared/ArticleCard';
import { Pagination } from '@/components/shared/Pagination';
import { CategoryFilters } from '@/components/shared/CategoryFilters';
import { buildAlternates } from '@/lib/seo';
import { getArticles } from '@/services/articles';
import { getCategories } from '@/services/categories';

type Props = {
  params: Promise<{ locale: string }>;
  searchParams: Promise<{ page?: string; category?: string }>;
};

export async function generateMetadata({
  params,
}: Pick<Props, 'params'>): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'articles' });
  return {
    title: t('title'),
    description: t('subtitle'),
    alternates: buildAlternates('/articles'),
  };
}

/** Articles listing — ISR (Doc 02 §4.3). */
export const revalidate = 120;

export default async function ArticlesPage({ params, searchParams }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const { page, category } = await searchParams;
  const t = await getTranslations();

  const [{ data: articles, meta }, categories] = await Promise.all([
    getArticles({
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
          {t('articles.title')}
        </h1>
        <p className="mx-auto mt-3 max-w-2xl text-muted">
          {t('articles.subtitle')}
        </p>
        <hr className="gold-rule mx-auto mt-6 max-w-xs" />
      </header>

      <CategoryFilters
        categories={categories}
        basePath="/articles"
        activeCategory={category}
        allLabel={t('common.all')}
      />

      {articles.length === 0 ? (
        <p className="py-20 text-center text-muted">{t('articles.empty')}</p>
      ) : (
        <>
          <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            {articles.map((article) => (
              <ArticleCard
                key={article.id}
                article={article}
                locale={typedLocale}
                minReadLabel={t('common.minRead', {
                  count: article.readingMinutes,
                })}
              />
            ))}
          </div>

          <Pagination
            pagination={meta.pagination}
            basePath="/articles"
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
