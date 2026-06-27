import Image from 'next/image';
import { Link } from '@/i18n/navigation';
import type { VideoSummary } from '@/types/content';
import { formatDuration } from '@/lib/format';

/** Video card (Doc 07 §8.2) — thumbnail, play affordance, duration pill. */
export function VideoCard({ video }: { video: VideoSummary }) {
  return (
    <article className="group overflow-hidden rounded-lg border border-line bg-surface shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
      <Link href={`/videos/${video.slug}`} className="block">
        <div className="relative aspect-video overflow-hidden">
          <Image
            src={video.thumbnail.url}
            alt={video.thumbnail.alt}
            fill
            sizes="(max-width: 768px) 100vw, (max-width: 1280px) 50vw, 33vw"
            className="object-cover transition-transform duration-500 group-hover:scale-105"
          />
          <span className="absolute inset-0 grid place-items-center">
            <span className="grid h-12 w-12 place-items-center rounded-full bg-accent/95 text-charcoal shadow-gold">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
                <path d="M8 5v14l11-7z" />
              </svg>
            </span>
          </span>
          <span className="absolute bottom-2 end-2 rounded bg-charcoal/80 px-1.5 py-0.5 text-xs font-medium text-white">
            {formatDuration(video.durationSeconds)}
          </span>
        </div>
        <div className="space-y-2 p-5">
          <span className="inline-block rounded-sm bg-primary/8 px-2 py-1 text-xs font-semibold text-primary">
            {video.category.name}
          </span>
          <h3 className="clamp-2 text-lg font-semibold text-ink transition-colors group-hover:text-primary">
            {video.title}
          </h3>
        </div>
      </Link>
    </article>
  );
}
