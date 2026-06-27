import { Container } from '@/components/layout/Container';

/** Skeleton while the articles list streams (Doc 02 §10 / Doc 07 §10.3). */
export default function Loading() {
  return (
    <Container className="py-16">
      <div className="mx-auto mb-10 h-10 w-48 animate-pulse rounded-md bg-surface-2" />
      <div className="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        {Array.from({ length: 6 }).map((_, i) => (
          <div
            key={i}
            className="overflow-hidden rounded-lg border border-line bg-surface shadow-sm"
          >
            <div className="aspect-[3/2] animate-pulse bg-surface-2" />
            <div className="space-y-3 p-6">
              <div className="h-4 w-20 animate-pulse rounded bg-surface-2" />
              <div className="h-6 w-3/4 animate-pulse rounded bg-surface-2" />
              <div className="h-4 w-full animate-pulse rounded bg-surface-2" />
            </div>
          </div>
        ))}
      </div>
    </Container>
  );
}
