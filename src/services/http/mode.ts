/**
 * Data-source switch (Doc 02 §11.3). Selects mock fixtures vs. the real
 * backend behind the same typed service interface. Flip to 'api' once the
 * backend (Phase 4/5) is ready — no component changes required.
 */
export type DataSource = 'mock' | 'api';

export const DATA_SOURCE: DataSource =
  (process.env.NEXT_PUBLIC_DATA_SOURCE as DataSource) ?? 'mock';

/** Simulate network latency so loading/Suspense states are exercised. */
export function mockLatency(ms = 120): Promise<void> {
  if (process.env.NODE_ENV === 'test') return Promise.resolve();
  return new Promise((resolve) => setTimeout(resolve, ms));
}
