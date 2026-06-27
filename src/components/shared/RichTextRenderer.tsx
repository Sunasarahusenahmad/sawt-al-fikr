import { cn } from '@/lib/utils';

/**
 * Renders server-authored rich text (Doc 02 §5).
 *
 * NOTE: In production, HTML must be sanitized with an allowlist BEFORE storage
 * or render (Doc 01 SEC-05). Mock fixtures are trusted/internal, so we render
 * directly here; the sanitization step lands when the real backend is wired
 * (Phase 5).
 */
export function RichTextRenderer({
  html,
  className,
}: {
  html: string;
  className?: string;
}) {
  return (
    <div
      className={cn(
        'max-w-none space-y-5 text-lg leading-[1.8] text-ink [&_p]:leading-[1.8]',
        className
      )}
      dangerouslySetInnerHTML={{ __html: html }}
    />
  );
}
