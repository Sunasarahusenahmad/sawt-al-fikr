'use client';

import { useState } from 'react';
import { useTranslations } from 'next-intl';
import { cn } from '@/lib/utils';

/**
 * Social + WhatsApp sharing (Doc 01 §3.4 / Doc 06 §12.8 analytics hook later).
 * Client island. Uses the Web Share API when available, otherwise deep links.
 * WhatsApp is surfaced prominently per the platform's distribution-first goal.
 */
export function ShareButtons({
  title,
  url,
}: {
  title: string;
  /** Absolute URL; falls back to the current location at click time. */
  url?: string;
}) {
  const t = useTranslations('common');
  const [copied, setCopied] = useState(false);

  const resolveUrl = () =>
    url ?? (typeof window !== 'undefined' ? window.location.href : '');

  const open = (href: string) =>
    window.open(href, '_blank', 'noopener,noreferrer');

  const onWhatsapp = () =>
    open(`https://wa.me/?text=${encodeURIComponent(`${title} ${resolveUrl()}`)}`);
  const onFacebook = () =>
    open(
      `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(resolveUrl())}`
    );
  const onX = () =>
    open(
      `https://twitter.com/intent/tweet?text=${encodeURIComponent(
        title
      )}&url=${encodeURIComponent(resolveUrl())}`
    );
  const onTelegram = () =>
    open(
      `https://t.me/share/url?url=${encodeURIComponent(
        resolveUrl()
      )}&text=${encodeURIComponent(title)}`
    );

  const onCopy = async () => {
    try {
      await navigator.clipboard.writeText(resolveUrl());
      setCopied(true);
      setTimeout(() => setCopied(false), 2000);
    } catch {
      /* clipboard unavailable */
    }
  };

  const baseBtn =
    'inline-flex items-center gap-2 rounded-md px-3 py-2 text-sm font-medium transition-colors';

  return (
    <div className="flex flex-wrap items-center gap-2">
      <span className="me-1 text-sm font-semibold text-muted">
        {t('share')}:
      </span>

      <button
        type="button"
        onClick={onWhatsapp}
        aria-label={t('shareWhatsapp')}
        className={cn(baseBtn, 'bg-success text-white hover:opacity-90')}
      >
        WhatsApp
      </button>

      <button
        type="button"
        onClick={onFacebook}
        aria-label="Facebook"
        className={cn(baseBtn, 'border border-line text-ink hover:border-primary hover:text-primary')}
      >
        Facebook
      </button>

      <button
        type="button"
        onClick={onX}
        aria-label="X"
        className={cn(baseBtn, 'border border-line text-ink hover:border-primary hover:text-primary')}
      >
        X
      </button>

      <button
        type="button"
        onClick={onTelegram}
        aria-label="Telegram"
        className={cn(baseBtn, 'border border-line text-ink hover:border-primary hover:text-primary')}
      >
        Telegram
      </button>

      <button
        type="button"
        onClick={onCopy}
        className={cn(baseBtn, 'border border-line text-ink hover:border-primary hover:text-primary')}
      >
        {copied ? t('copied') : t('copyLink')}
      </button>
    </div>
  );
}
