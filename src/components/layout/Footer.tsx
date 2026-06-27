import { getTranslations } from 'next-intl/server';
import { Link } from '@/i18n/navigation';
import { Container } from './Container';

/** Site footer (Doc 02 §5). Mostly static, localized. */
export async function Footer() {
  const t = await getTranslations();
  const year = new Date().getFullYear();

  const quickLinks = [
    { href: '/articles', label: t('navigation.articles') },
    { href: '/videos', label: t('navigation.videos') },
    { href: '/questions', label: t('navigation.questions') },
    { href: '/contact', label: t('navigation.contact') },
  ] as const;

  return (
    <footer className="mt-auto border-t border-line bg-surface-2">
      <Container className="py-12">
        <div className="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
          <div className="space-y-3">
            <span className="text-lg font-bold text-primary">
              {t('common.brand')}
            </span>
            <p className="max-w-sm text-sm leading-relaxed text-muted">
              {t('footer.description')}
            </p>
          </div>

          <div className="space-y-3">
            <h3 className="text-sm font-semibold text-ink">
              {t('footer.quickLinks')}
            </h3>
            <ul className="space-y-2">
              {quickLinks.map((link) => (
                <li key={link.href}>
                  <Link
                    href={link.href}
                    className="text-sm text-muted transition-colors hover:text-primary"
                  >
                    {link.label}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="space-y-3">
            <h3 className="text-sm font-semibold text-ink">
              {t('footer.followUs')}
            </h3>
            <a
              href="#"
              className="inline-flex items-center gap-2 rounded-md bg-success px-3 py-2 text-sm font-medium text-white transition-opacity hover:opacity-90"
            >
              {t('common.joinChannel')}
            </a>
          </div>
        </div>

        <hr className="gold-rule my-8" />

        <p className="text-center text-xs text-muted">
          © {year} {t('common.brand')}. {t('footer.rights')}
        </p>
      </Container>
    </footer>
  );
}
