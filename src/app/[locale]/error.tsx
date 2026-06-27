'use client';

import { useEffect } from 'react';
import { useTranslations } from 'next-intl';
import { Container } from '@/components/layout/Container';

/**
 * Route-segment error boundary (Doc 02 §10). Client Component rendered inside
 * the locale layout's NextIntlClientProvider, so translations are available.
 */
export default function Error({
  error,
  reset,
}: {
  error: Error & { digest?: string };
  reset: () => void;
}) {
  const t = useTranslations('common');

  useEffect(() => {
    // In production this reports to the monitoring service (Doc 02 §10).
    console.error(error);
  }, [error]);

  return (
    <Container className="py-28 text-center">
      <h1 className="text-2xl font-semibold text-ink">{t('errorTitle')}</h1>
      <p className="mx-auto mt-3 max-w-md text-muted">{t('errorMessage')}</p>
      <button
        type="button"
        onClick={reset}
        className="mt-8 rounded-md bg-primary px-6 py-3 font-semibold text-page transition-colors hover:bg-primary-light"
      >
        {t('retry')}
      </button>
    </Container>
  );
}
