import type { Metadata } from 'next';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { Container } from '@/components/layout/Container';
import { ContactForm } from '@/features/contact/ContactForm';
import { buildAlternates } from '@/lib/seo';

type Props = { params: Promise<{ locale: string }> };

export async function generateMetadata({ params }: Props): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'contact' });
  return {
    title: t('title'),
    description: t('subtitle'),
    alternates: buildAlternates('/contact'),
  };
}

/** Contact — static shell + client form (Doc 02 §4.7). */
export default async function ContactPage({ params }: Props) {
  const { locale } = await params;
  setRequestLocale(locale);
  const t = await getTranslations('contact');

  return (
    <Container className="max-w-xl py-16">
      <header className="mb-8 text-center">
        <h1 className="text-3xl font-bold text-primary sm:text-4xl">
          {t('title')}
        </h1>
        <p className="mx-auto mt-3 text-muted">{t('subtitle')}</p>
        <hr className="gold-rule mx-auto mt-6 max-w-xs" />
      </header>
      <ContactForm />
    </Container>
  );
}
