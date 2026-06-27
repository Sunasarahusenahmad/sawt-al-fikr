import type { MetadataRoute } from 'next';
import { SITE_URL } from '@/lib/seo';

/** robots.txt (Doc 02 §8). Allow public content; keep search query pages out. */
export default function robots(): MetadataRoute.Robots {
  return {
    rules: {
      userAgent: '*',
      allow: '/',
      disallow: ['/*/search'],
    },
    sitemap: `${SITE_URL}/sitemap.xml`,
  };
}
