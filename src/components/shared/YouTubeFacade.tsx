'use client';

import { useState } from 'react';
import Image from 'next/image';

/**
 * Lazy YouTube embed (Doc 02 §9 — facade pattern). Shows the thumbnail until
 * clicked, then loads the iframe — avoids shipping the YouTube player on load.
 */
export function YouTubeFacade({
  videoId,
  thumbnailUrl,
  title,
}: {
  videoId: string;
  thumbnailUrl: string;
  title: string;
}) {
  const [active, setActive] = useState(false);

  if (active) {
    return (
      <div className="relative aspect-video overflow-hidden rounded-lg">
        <iframe
          className="absolute inset-0 h-full w-full"
          src={`https://www.youtube-nocookie.com/embed/${videoId}?autoplay=1&rel=0`}
          title={title}
          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
          allowFullScreen
        />
      </div>
    );
  }

  return (
    <button
      type="button"
      onClick={() => setActive(true)}
      aria-label={title}
      className="group relative block aspect-video w-full overflow-hidden rounded-lg"
    >
      <Image
        src={thumbnailUrl}
        alt={title}
        fill
        sizes="(max-width: 768px) 100vw, 768px"
        className="object-cover transition-transform duration-500 group-hover:scale-105"
        priority
      />
      <span className="absolute inset-0 grid place-items-center bg-charcoal/30 transition-colors group-hover:bg-charcoal/40">
        <span className="grid h-16 w-16 place-items-center rounded-full bg-accent text-charcoal shadow-gold">
          {/* play triangle — non-directional, does NOT mirror in RTL (Doc 07 §14.1) */}
          <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden>
            <path d="M8 5v14l11-7z" />
          </svg>
        </span>
      </span>
    </button>
  );
}
