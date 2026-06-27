import createMiddleware from 'next-intl/middleware';
import { routing } from '@/i18n/routing';

/**
 * Locale detection + routing middleware (Doc 04 §7.1).
 * Resolves locale from URL → cookie → Accept-Language → default,
 * and redirects to a locale-prefixed URL.
 */
export default createMiddleware(routing);

export const config = {
  // Match all pathnames except API routes, Next internals, and static files.
  matcher: ['/((?!api|_next|_vercel|.*\\..*).*)'],
};
