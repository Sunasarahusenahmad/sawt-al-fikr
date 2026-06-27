'use client';

import { useState } from 'react';
import { Link } from '@/i18n/navigation';
import { cn } from '@/lib/utils';

type NavLink = { href: string; label: string };

/**
 * Mobile navigation drawer (Doc 02 §5 / Doc 07 §12). Opens from the logical
 * end; auto-mirrors in RTL via logical inset/translate utilities.
 */
export function MobileNav({
  links,
  menuLabel,
}: {
  links: NavLink[];
  menuLabel: string;
}) {
  const [open, setOpen] = useState(false);

  return (
    <div className="lg:hidden">
      <button
        type="button"
        onClick={() => setOpen(true)}
        aria-label={menuLabel}
        aria-expanded={open}
        className="grid h-10 w-10 place-items-center rounded-md text-ink hover:bg-surface-2"
      >
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden>
          <path d="M3 6h18M3 12h18M3 18h18" strokeLinecap="round" />
        </svg>
      </button>

      {/* Scrim */}
      <div
        onClick={() => setOpen(false)}
        className={cn(
          'fixed inset-0 z-50 bg-charcoal/50 transition-opacity',
          open ? 'opacity-100' : 'pointer-events-none opacity-0'
        )}
        aria-hidden
      />

      {/* Panel — anchored to the logical end (inset-inline-end) */}
      <aside
        className={cn(
          'fixed inset-y-0 end-0 z-50 w-72 max-w-[80%] bg-page shadow-xl transition-transform duration-300',
          open ? 'translate-x-0' : 'translate-x-full rtl:-translate-x-full'
        )}
        role="dialog"
        aria-modal="true"
      >
        <div className="flex items-center justify-between border-b border-line p-4">
          <span className="font-semibold text-primary">{menuLabel}</span>
          <button
            type="button"
            onClick={() => setOpen(false)}
            aria-label="Close"
            className="grid h-9 w-9 place-items-center rounded-md text-ink hover:bg-surface-2"
          >
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" aria-hidden>
              <path d="M6 6l12 12M18 6L6 18" strokeLinecap="round" />
            </svg>
          </button>
        </div>
        <nav className="flex flex-col p-2">
          {links.map((link) => (
            <Link
              key={link.href}
              href={link.href}
              onClick={() => setOpen(false)}
              className="rounded-md px-4 py-3 font-medium text-ink transition-colors hover:bg-surface-2 hover:text-primary"
            >
              {link.label}
            </Link>
          ))}
        </nav>
      </aside>
    </div>
  );
}
