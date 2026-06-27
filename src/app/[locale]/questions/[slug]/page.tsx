import type { Metadata } from 'next';
import { notFound } from 'next/navigation';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { routing } from '@/i18n/routing';
import { getDirection, type Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { ShareButtons } from '@/components/shared/ShareButtons';
import { JsonLd } from '@/components/seo/JsonLd';
import { Link } from '@/i18n/navigation';
import { formatDate } from '@/lib/format';
import { SITE_URL, buildAlternates } from '@/lib/seo';
import { qaPageSchema, breadcrumbSchema } from '@/lib/structured-data';
import { getQuestionBySlug, getAllQuestionSlugs } from '@/services/questions';

type Props = { params: Promise<{ locale: string; slug: string }> };

export function generateStaticParams() {
  return routing.locales.flatMap((locale) =>
    getAllQuestionSlugs().map((slug) => ({ locale, slug }))
  );
}

export const revalidate = 120;

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale, slug } = await params;
  const q = await getQuestionBySlug(slug, locale as Locale);
  if (!q) return {};
  return {
    title: q.question,
    description: q.answer ?? q.question,
    alternates: buildAlternates(`/questions/${slug}`),
  };
}

export default async function QuestionDetailPage({ params }: Props) {
  const { locale, slug } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const question = await getQuestionBySlug(slug, typedLocale);
  if (!question) notFound();

  const t = await getTranslations();
  const url = `${SITE_URL}/${locale}/questions/${slug}`;

  return (
    <Container className="max-w-3xl py-12">
      {question.answer && (
        <JsonLd
          data={[
            qaPageSchema({ question: question.question, answer: question.answer }),
            breadcrumbSchema([
              { name: t('navigation.home'), url: `${SITE_URL}/${locale}` },
              { name: t('navigation.questions'), url: `${SITE_URL}/${locale}/questions` },
              { name: question.question, url },
            ]),
          ]}
        />
      )}
      <Link
        href="/questions"
        className="text-sm font-medium text-primary hover:underline"
      >
        ← {t('navigation.questions')}
      </Link>

      <article className="mt-6">
        <div className="flex flex-wrap items-center gap-2">
          <span className="rounded-sm bg-primary/8 px-2 py-1 text-xs font-semibold text-primary">
            {question.category.name}
          </span>
          <time className="text-xs text-muted" dateTime={question.publishedAt}>
            {formatDate(question.publishedAt, typedLocale)}
          </time>
        </div>

        {/* Question — rendered in the active locale */}
        <h1 className="mt-4 text-2xl font-bold leading-snug text-ink sm:text-3xl">
          {question.question}
        </h1>

        <hr className="gold-rule my-8" />

        {/* Answer — preserved in the submitter's language direction (Doc 04 §5.2).
            Here demo answers exist per UI locale, so direction follows the page. */}
        {question.answer ? (
          <div
            dir={getDirection(typedLocale)}
            className="rounded-lg border border-line bg-surface-2 p-6 text-lg leading-[1.9] text-ink"
          >
            {question.answer}
          </div>
        ) : (
          <p className="text-muted">{t('questions.pending')}</p>
        )}

        <hr className="gold-rule my-8" />
        <ShareButtons title={question.question} />
      </article>
    </Container>
  );
}
