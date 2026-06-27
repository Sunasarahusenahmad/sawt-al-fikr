import { getTranslations } from 'next-intl/server';
import { Link } from '@/i18n/navigation';
import { Container } from './Container';
import { LanguageSwitcher } from './LanguageSwitcher';
import { MobileNav } from './MobileNav';

/**
 * Primary navigation (Doc 02 §5). RTL-mirrored automatically via logical
 * properties — logo sits at the logical start, switcher at the logical end.
 */
export async function Navbar() {
  const t = await getTranslations();

  const links = [
    { href: '/', label: t('navigation.home') },
    { href: '/articles', label: t('navigation.articles') },
    { href: '/videos', label: t('navigation.videos') },
    { href: '/questions', label: t('navigation.questions') },
    { href: '/about', label: t('navigation.about') },
    { href: '/contact', label: t('navigation.contact') },
  ] as const;

  return (
    <header className="sticky top-0 z-40 border-b border-line bg-page/90 backdrop-blur">
      <Container className="flex h-16 items-center justify-between gap-4">
        <Link href="/" className="flex items-center gap-2">
          <span className="grid h-9 w-9 place-items-center rounded-md bg-primary text-page font-bold">
            ص
          </span>
          <span className="text-lg font-bold text-primary">
            {t('common.brand')}
          </span>
        </Link>

        <nav className="hidden items-center gap-1 lg:flex">
          {links.map((link) => (
            <Link
              key={link.href}
              href={link.href}
              className="rounded-md px-3 py-2 text-sm font-medium text-ink transition-colors hover:bg-surface-2 hover:text-primary"
            >
              {link.label}
            </Link>
          ))}
        </nav>

        <div className="flex items-center gap-2">
          <LanguageSwitcher />
          <MobileNav links={[...links]} menuLabel={t('navigation.menu')} />
        </div>
      </Container>
    </header>
  );
}
