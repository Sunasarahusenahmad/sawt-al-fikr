import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { Container } from '@/components/layout/Container';
import { buildAlternates } from '@/lib/seo';

type Props = { params: Promise<{ locale: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'about' });
  return {
    title: t('title'),
    description: t('intro'),
    alternates: buildAlternates('/about'),
  };
}

/** About — static content, SSG (Doc 02 §4.2). */
export default async function AboutPage({ params }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const t = await getTranslations('about');

  return (
    <Container className="max-w-3xl py-16">
      <h1 className="text-3xl font-bold text-primary sm:text-4xl">
        {t('title')}
      </h1>
      <hr className="gold-rule my-6 max-w-xs" />
      <p className="text-lg leading-relaxed text-ink">{t('intro')}</p>

      <div className="mt-10 grid gap-8 sm:grid-cols-2">
        <section className="rounded-lg border border-line bg-surface p-6 shadow-sm">
          <h2 className="text-xl font-semibold text-primary">
            {t('missionTitle')}
          </h2>
          <p className="mt-3 leading-relaxed text-muted">{t('mission')}</p>
        </section>
        <section className="rounded-lg border border-line bg-surface p-6 shadow-sm">
          <h2 className="text-xl font-semibold text-primary">
            {t('visionTitle')}
          </h2>
          <p className="mt-3 leading-relaxed text-muted">{t('vision')}</p>
        </section>
      </div>
    </Container>
  );
}
