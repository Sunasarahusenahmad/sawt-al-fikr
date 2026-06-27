import type { Pagination } from '@/types/common';

/** Slice an array and build the standard pagination meta (Doc 06 §12.4). */
export function paginate<T>(items: T[], page: number, limit: number) {
  const total = items.length;
  const totalPages = Math.max(1, Math.ceil(total / limit));
  const current = Math.min(Math.max(1, page), totalPages);
  const start = (current - 1) * limit;
  const slice = items.slice(start, start + limit);

  const pagination: Pagination = {
    page: current,
    limit,
    total,
    totalPages,
    hasNext: current < totalPages,
    hasPrev: current > 1,
  };

  return { slice, pagination };
}
