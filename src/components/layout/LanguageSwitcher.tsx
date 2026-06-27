'use client';

import { useLocale } from 'next-intl';
import { useParams } from 'next/navigation';
import { useTransition } from 'react';
import { usePathname, useRouter } from '@/i18n/navigation';
import { LOCALES, LOCALE_LABELS, type Locale } from '@/constants/locales';
import { cn } from '@/lib/utils';

/**
 * Switches locale while preserving the current path (Doc 02 §7.5).
 * Updates document direction via the new locale route (Doc 04 §3.1).
 */
export function LanguageSwitcher() {
  const locale = useLocale();
  const router = useRouter();
  const pathname = usePathname();
  const params = useParams();
  const [isPending, startTransition] = useTransition();

  function onChange(next: Locale) {
    if (next === locale) return;
    startTransition(() => {
      // @ts-expect-error -- params are passed through for dynamic segments
      router.replace({ pathname, params }, { locale: next });
    });
  }

  return (
    <div className="flex items-center gap-1" aria-label="Language">
      {LOCALES.map((l) => (
        <button
          key={l}
          type="button"
          onClick={() => onChange(l)}
          disabled={isPending}
          aria-current={l === locale ? 'true' : undefined}
          className={cn(
            'rounded-sm px-2 py-1 text-sm transition-colors disabled:opacity-50',
            l === locale
              ? 'bg-primary text-page font-semibold'
              : 'text-muted hover:bg-surface-2 hover:text-primary'
          )}
        >
          {LOCALE_LABELS[l]}
        </button>
      ))}
    </div>
  );
}
