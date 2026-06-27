import { getTranslations } from 'next-intl/server';
import { Link } from '@/i18n/navigation';
import { Container } from '@/components/layout/Container';

/** Localized 404 within a locale segment (Doc 02 §10). */
export default async function NotFound() {
  const t = await getTranslations();
  return (
    <Container className="py-28 text-center">
      <p className="text-6xl font-bold text-accent">404</p>
      <h1 className="mt-4 text-2xl font-semibold text-ink">
        {t('common.brand')}
      </h1>
      <Link
        href="/"
        className="mt-8 inline-block rounded-md bg-primary px-6 py-3 font-semibold text-page transition-colors hover:bg-primary-light"
      >
        {t('navigation.home')}
      </Link>
    </Container>
  );
}
