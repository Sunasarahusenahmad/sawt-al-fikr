import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import type { Locale } from '@/constants/locales';
import { Container } from '@/components/layout/Container';
import { QuestionCard } from '@/components/shared/QuestionCard';
import { Pagination } from '@/components/shared/Pagination';
import { Link } from '@/i18n/navigation';
import { buildAlternates } from '@/lib/seo';
import { getQuestions } from '@/services/questions';

type Props = {
  params: Promise<{ locale: string }>;
  searchParams: Promise<{ page?: string; category?: string }>;
};

export async function generateMetadata({
  params,
}: Pick<Props, 'params'>): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'questions' });
  return {
    title: t('title'),
    description: t('subtitle'),
    alternates: buildAlternates('/questions'),
  };
}

export const revalidate = 120;

export default async function QuestionsPage({ params, searchParams }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const typedLocale = locale as Locale;

  const { page, category } = await searchParams;
  const t = await getTranslations();

  const { data: questions, meta } = await getQuestions({
    locale: typedLocale,
    page: page ? Number(page) : 1,
    category,
  });

  const labels = {
    answered: t('questions.answered'),
    pending: t('questions.pending'),
    viewAnswer: t('questions.viewAnswer'),
  };

  return (
    <Container className="py-16">
      <header className="mb-10 text-center">
        <h1 className="text-3xl font-bold text-primary sm:text-4xl">
          {t('questions.title')}
        </h1>
        <p className="mx-auto mt-3 max-w-2xl text-muted">
          {t('questions.subtitle')}
        </p>
        <hr className="gold-rule mx-auto mt-6 max-w-xs" />
        <Link
          href="/contact"
          className="mt-6 inline-block rounded-md bg-primary px-5 py-2.5 text-sm font-semibold text-page transition-colors hover:bg-primary-light"
        >
          {t('questions.askCta')}
        </Link>
      </header>

      {questions.length === 0 ? (
        <p className="py-20 text-center text-muted">{t('questions.empty')}</p>
      ) : (
        <>
          <div className="mx-auto grid max-w-3xl gap-4">
            {questions.map((question) => (
              <QuestionCard
                key={question.id}
                question={question}
                labels={labels}
              />
            ))}
          </div>
          <Pagination
            pagination={meta.pagination}
            basePath="/questions"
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
