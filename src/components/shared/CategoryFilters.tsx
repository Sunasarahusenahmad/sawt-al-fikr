import { Link } from '@/i18n/navigation';
import type { CategorySummary } from '@/types/content';
import { cn } from '@/lib/utils';

/**
 * Category filter chips (Doc 02 §5 / Doc 03 filters). Server Component —
 * links carry the ?category= param; active chip is highlighted.
 * RTL-safe via logical flex layout.
 */
export function CategoryFilters({
  categories,
  basePath,
  activeCategory,
  allLabel,
}: {
  categories: CategorySummary[];
  basePath: string;
  activeCategory?: string;
  allLabel: string;
}) {
  const chip = (active: boolean) =>
    cn(
      'rounded-pill border px-4 py-1.5 text-sm font-medium transition-colors',
      active
        ? 'border-primary bg-primary text-page'
        : 'border-line bg-surface text-ink hover:border-primary hover:text-primary'
    );

  return (
    <div className="mb-10 flex flex-wrap justify-center gap-2">
      <Link href={basePath} className={chip(!activeCategory)}>
        {allLabel}
      </Link>
      {categories.map((c) => (
        <Link
          key={c.id}
          href={{ pathname: basePath, query: { category: c.slug } }}
          className={chip(activeCategory === c.slug)}
        >
          {c.name}
        </Link>
      ))}
    </div>
  );
}
