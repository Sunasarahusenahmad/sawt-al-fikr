import Image from 'next/image';
import { Link } from '@/i18n/navigation';
import type { Locale } from '@/constants/locales';
import type { ArticleSummary } from '@/types/content';
import { formatDate } from '@/lib/format';

/**
 * Article card (Doc 07 §8.2). Server Component — paper surface, hairline
 * border, hover lift; title clamps to 2 lines, excerpt to 3.
 */
export function ArticleCard({
  article,
  locale,
  minReadLabel,
}: {
  article: ArticleSummary;
  locale: Locale;
  /** Pre-formatted "{n} min read" label (ICU resolved by the parent page). */
  minReadLabel: string;
}) {
  return (
    <article className="group overflow-hidden rounded-lg border border-line bg-surface shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
      <Link href={`/articles/${article.slug}`} className="block">
        <div className="relative aspect-[3/2] overflow-hidden">
          <Image
            src={article.featuredImage.url}
            alt={article.featuredImage.alt}
            fill
            sizes="(max-width: 768px) 100vw, (max-width: 1280px) 50vw, 33vw"
            className="object-cover transition-transform duration-500 group-hover:scale-105"
          />
        </div>
        <div className="space-y-3 p-6">
          <span className="inline-block rounded-sm bg-primary/8 px-2 py-1 text-xs font-semibold text-primary">
            {article.category.name}
          </span>
          <h3 className="clamp-2 text-xl font-semibold text-ink transition-colors group-hover:text-primary">
            {article.title}
          </h3>
          <p className="clamp-3 text-sm leading-relaxed text-muted">
            {article.excerpt}
          </p>
          <div className="flex items-center gap-2 pt-1 text-xs text-muted">
            <time dateTime={article.publishedAt}>
              {formatDate(article.publishedAt, locale)}
            </time>
            <span aria-hidden>·</span>
            <span>{minReadLabel}</span>
          </div>
        </div>
      </Link>
    </article>
  );
}
