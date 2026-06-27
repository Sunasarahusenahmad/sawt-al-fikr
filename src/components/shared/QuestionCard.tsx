import { Link } from '@/i18n/navigation';
import type { QuestionItem } from '@/types/content';
import { cn } from '@/lib/utils';

/** Question (Sawal) card (Doc 07 §8.2) — gold glyph, answered badge. */
export function QuestionCard({
  question,
  labels,
}: {
  question: QuestionItem;
  labels: { answered: string; pending: string; viewAnswer: string };
}) {
  const answered = Boolean(question.answer);

  return (
    <Link
      href={`/questions/${question.slug}`}
      className="group flex gap-4 rounded-lg border border-line bg-surface p-6 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md"
    >
      <span
        aria-hidden
        className="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-accent-light text-lg font-bold text-charcoal"
      >
        ؟
      </span>
      <div className="min-w-0 space-y-2">
        <div className="flex flex-wrap items-center gap-2">
          <span className="text-xs font-semibold text-primary">
            {question.category.name}
          </span>
          <span
            className={cn(
              'rounded-pill px-2 py-0.5 text-xs font-semibold',
              answered
                ? 'bg-success-bg text-success'
                : 'bg-warning-bg text-warning'
            )}
          >
            {answered ? labels.answered : labels.pending}
          </span>
        </div>
        <h3 className="clamp-2 text-lg font-semibold text-ink transition-colors group-hover:text-primary">
          {question.question}
        </h3>
        {answered && (
          <span className="text-sm font-medium text-primary">
            {labels.viewAnswer} →
          </span>
        )}
      </div>
    </Link>
  );
}
