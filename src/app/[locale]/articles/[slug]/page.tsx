import type { Metadata } from 'next';
import { notFound } from 'next/navigation';
import Image from 'next/image';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { routing } from '@/i18n/routing';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { RichTextRenderer } from '@/components/shared/RichTextRenderer';
import { ShareButtons } from '@/components/shared/ShareButtons';
import { JsonLd } from '@/components/seo/JsonLd';
import { Link } from '@/i18n/navigation';
import { formatDate } from '@/lib/format';
import { SITE_URL, buildAlternates } from '@/lib/seo';
import { articleSchema, breadcrumbSchema } from '@/lib/structured-data';
import { getArticleBySlug, getAllArticleSlugs } from '@/services/articles';

type Props = { params: Promise<{ locale: string; slug: string }> };

/** Pre-render popular slugs × locales (Doc 02 §4.4). */
export function generateStaticParams() {
  return routing.locales.flatMap((locale) =>
    getAllArticleSlugs().map((slug) => ({ locale, slug }))
  );
}

export const revalidate = 300;

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale, slug } = await params;
  const article = await getArticleBySlug(slug, locale as Locale);
  if (!article) return {};
  return {
    title: article.title,
    description: article.excerpt,
    alternates: buildAlternates(`/articles/${slug}`),
    openGraph: {
      title: article.title,
      description: article.excerpt,
      type: 'article',
      images: [article.featuredImage.url],
      publishedTime: article.publishedAt,
    },
  };
}

export default async function ArticleDetailPage({ params }: Props) {
  const { locale, slug } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const article = await getArticleBySlug(slug, typedLocale);
  if (!article) notFound();

  const t = await getTranslations();
  const url = `${SITE_URL}/${locale}/articles/${slug}`;

  return (
    <article className="py-12">
      <JsonLd
        data={[
          articleSchema({
            title: article.title,
            description: article.excerpt,
            image: article.featuredImage.url,
            datePublished: article.publishedAt,
            url,
            brand: t('common.brand'),
          }),
          breadcrumbSchema([
            { name: t('navigation.home'), url: `${SITE_URL}/${locale}` },
            { name: t('navigation.articles'), url: `${SITE_URL}/${locale}/articles` },
            { name: article.title, url },
          ]),
        ]}
      />
      <Container className="max-w-3xl">
        <Link
          href="/articles"
          className="text-sm font-medium text-primary hover:underline"
        >
          ← {t('common.backToArticles')}
        </Link>

        <header className="mt-6 space-y-4">
          <span className="inline-block rounded-sm bg-primary/8 px-2 py-1 text-xs font-semibold text-primary">
            {article.category.name}
          </span>
          <h1 className="text-3xl font-bold leading-tight text-ink sm:text-4xl">
            {article.title}
          </h1>
          <div className="flex items-center gap-2 text-sm text-muted">
            <time dateTime={article.publishedAt}>
              {formatDate(article.publishedAt, typedLocale)}
            </time>
            <span aria-hidden>·</span>
            <span>{t('common.minRead', { count: article.readingMinutes })}</span>
          </div>
        </header>

        {/* Fallback notice when content is served in another language (Doc 04 §2.4) */}
        {article.isFallback && (
          <p className="mt-6 rounded-md bg-warning-bg px-4 py-3 text-sm text-ink">
            {t('articles.translationNotice')}
          </p>
        )}

        <div className="relative mt-8 aspect-[3/2] overflow-hidden rounded-lg">
          <Image
            src={article.featuredImage.url}
            alt={article.featuredImage.alt}
            fill
            sizes="(max-width: 768px) 100vw, 768px"
            className="object-cover"
            priority
          />
        </div>

        <hr className="gold-rule my-8" />

        <RichTextRenderer html={article.body} />

        <hr className="gold-rule my-8" />

        <ShareButtons title={article.title} />
      </Container>
    </article>
  );
}
