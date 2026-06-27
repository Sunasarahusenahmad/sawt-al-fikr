import type { Metadata } from 'next';
import { notFound } from 'next/navigation';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { routing } from '@/i18n/routing';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { YouTubeFacade } from '@/components/shared/YouTubeFacade';
import { ShareButtons } from '@/components/shared/ShareButtons';
import { JsonLd } from '@/components/seo/JsonLd';
import { Link } from '@/i18n/navigation';
import { formatDate } from '@/lib/format';
import { SITE_URL, buildAlternates } from '@/lib/seo';
import { videoSchema, breadcrumbSchema } from '@/lib/structured-data';
import { getVideoBySlug, getAllVideoSlugs } from '@/services/videos';

type Props = { params: Promise<{ locale: string; slug: string }> };

export function generateStaticParams() {
  return routing.locales.flatMap((locale) =>
    getAllVideoSlugs().map((slug) => ({ locale, slug }))
  );
}

export const revalidate = 120;

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale, slug } = await params;
  const video = await getVideoBySlug(slug, locale as Locale);
  if (!video) return {};
  return {
    title: video.title,
    description: video.description,
    alternates: buildAlternates(`/videos/${slug}`),
    openGraph: {
      title: video.title,
      description: video.description,
      type: 'video.other',
      images: [video.thumbnail.url],
    },
  };
}

export default async function VideoDetailPage({ params }: Props) {
  const { locale, slug } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const video = await getVideoBySlug(slug, typedLocale);
  if (!video) notFound();

  const t = await getTranslations();
  const url = `${SITE_URL}/${locale}/videos/${slug}`;

  return (
    <Container className="max-w-3xl py-12">
      <JsonLd
        data={[
          videoSchema({
            title: video.title,
            description: video.description,
            thumbnail: video.thumbnail.url,
            uploadDate: video.publishedAt,
            embedUrl: `https://www.youtube-nocookie.com/embed/${video.sourceUrl}`,
            durationSeconds: video.durationSeconds,
          }),
          breadcrumbSchema([
            { name: t('navigation.home'), url: `${SITE_URL}/${locale}` },
            { name: t('navigation.videos'), url: `${SITE_URL}/${locale}/videos` },
            { name: video.title, url },
          ]),
        ]}
      />
      <Link
        href="/videos"
        className="text-sm font-medium text-primary hover:underline"
      >
        ← {t('navigation.videos')}
      </Link>

      <div className="mt-6">
        <YouTubeFacade
          videoId={video.sourceUrl}
          thumbnailUrl={video.thumbnail.url}
          title={video.title}
        />
      </div>

      <header className="mt-6 space-y-3">
        <span className="inline-block rounded-sm bg-primary/8 px-2 py-1 text-xs font-semibold text-primary">
          {video.category.name}
        </span>
        <h1 className="text-2xl font-bold leading-tight text-ink sm:text-3xl">
          {video.title}
        </h1>
        <time className="block text-sm text-muted" dateTime={video.publishedAt}>
          {formatDate(video.publishedAt, typedLocale)}
        </time>
      </header>

      <p className="mt-6 leading-relaxed text-ink">{video.description}</p>

      <hr className="gold-rule my-8" />
      <ShareButtons title={video.title} />
    </Container>
  );
}
