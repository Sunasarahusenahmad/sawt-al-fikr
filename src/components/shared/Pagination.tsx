import { Link } from '@/i18n/navigation';
import type { Pagination as PaginationMeta } from '@/types/common';
import { cn } from '@/lib/utils';

/**
 * Page navigation (Doc 07 §10.3 / Doc 02 §5). RTL-aware via logical layout;
 * builds hrefs that preserve existing query params.
 */
export function Pagination({
  pagination,
  basePath,
  query = {},
  labels,
}: {
  pagination: PaginationMeta;
  basePath: string;
  query?: Record<string, string | undefined>;
  labels: { prev: string; next: string; page: string };
}) {
  const { page, totalPages, hasPrev, hasNext } = pagination;
  if (totalPages <= 1) return null;

  const href = (p: number) => ({
    pathname: basePath,
    query: { ...clean(query), page: String(p) },
  });

  return (
    <nav
      className="mt-12 flex items-center justify-center gap-3"
      aria-label={labels.page}
    >
      <PageLink href={href(page - 1)} disabled={!hasPrev}>
        {labels.prev}
      </PageLink>
      <span className="text-sm text-muted">
        {page} / {totalPages}
      </span>
      <PageLink href={href(page + 1)} disabled={!hasNext}>
        {labels.next}
      </PageLink>
    </nav>
  );
}

function clean(query: Record<string, string | undefined>) {
  return Object.fromEntries(
    Object.entries(query).filter(([, v]) => v != null && v !== '')
  ) as Record<string, string>;
}

function PageLink({
  href,
  disabled,
  children,
}: {
  href: { pathname: string; query: Record<string, string> };
  disabled: boolean;
  children: React.ReactNode;
}) {
  const classes = cn(
    'rounded-md border border-line px-4 py-2 text-sm font-medium transition-colors',
    disabled
      ? 'pointer-events-none opacity-40'
      : 'text-ink hover:border-primary hover:text-primary'
  );

  if (disabled) {
    return (
      <span className={classes} aria-disabled>
        {children}
      </span>
    );
  }

  return (
    <Link href={href} className={classes}>
      {children}
    </Link>
  );
}
