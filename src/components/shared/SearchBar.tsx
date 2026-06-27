'use client';

import { useState } from 'react';
import { useTranslations } from 'next-intl';
import { useRouter } from '@/i18n/navigation';

/** Search input (Doc 02 §4.8) — client island; navigates to /search?q=. */
export function SearchBar({ initialQuery = '' }: { initialQuery?: string }) {
  const t = useTranslations('search');
  const router = useRouter();
  const [value, setValue] = useState(initialQuery);

  function onSubmit(e: React.FormEvent) {
    e.preventDefault();
    const q = value.trim();
    if (q) router.push(`/search?q=${encodeURIComponent(q)}`);
  }

  return (
    <form onSubmit={onSubmit} role="search" className="flex gap-2">
      <input
        type="search"
        value={value}
        onChange={(e) => setValue(e.target.value)}
        placeholder={t('placeholder')}
        aria-label={t('title')}
        className="w-full rounded-md border border-line bg-surface px-4 py-3 text-ink placeholder:text-muted focus-visible:border-primary-light"
      />
      <button
        type="submit"
        className="rounded-md bg-primary px-5 py-3 font-semibold text-page transition-colors hover:bg-primary-light"
      >
        {t('title')}
      </button>
    </form>
  );
}
