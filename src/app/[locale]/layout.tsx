import type { Metadata } from 'next';
import { notFound } from 'next/navigation';
import { hasLocale, NextIntlClientProvider } from 'next-intl';
import { setRequestLocale, getTranslations } from 'next-intl/server';
import { routing } from '@/i18n/routing';
import { getDirection, type Locale } from '@/constants/locales';
import { fontVariables, getFontClass } from '@/lib/fonts';
import { cn } from '@/lib/utils';
import { Navbar } from '@/components/layout/Navbar';
import { Footer } from '@/components/layout/Footer';
import { SITE_URL, buildAlternates } from '@/lib/seo';
import '../globals.css';

type Props = {
  children: React.ReactNode;
  params: Promise<{ locale: string }>;
};

/** Pre-render every locale at build time (Doc 02 §2). */
export function generateStaticParams() {
  return routing.locales.map((locale) => ({ locale }));
}

export async function generateMetadata({
  params,
}: Omit<Props, 'children'>): Promise<Metadata> {
  const { locale } = await params;
  const t = await getTranslations({ locale, namespace: 'common' });

  return {
    metadataBase: new URL(SITE_URL),
    title: {
      default: `${t('brand')} — ${t('tagline')}`,
      template: `%s · ${t('brand')}`,
    },
    description: t('tagline'),
    alternates: buildAlternates('/'),
    openGraph: {
      siteName: t('brand'),
      locale,
      type: 'website',
    },
  };
}

export default async function LocaleLayout({ children, params }: Props) {
  const { locale } = await params;

  // Validate the incoming locale segment (Doc 04 §7).
  if (!hasLocale(routing.locales, locale)) {
    notFound();
  }

  // Enable static rendering for this request.
  setRequestLocale(locale);

  const typedLocale = locale as Locale;
  const dir = getDirection(typedLocale);

  return (
    <html
      lang={locale}
      dir={dir}
      className={cn(fontVariables, 'h-full antialiased')}
    >
      <body
        className={cn(
          'min-h-full flex flex-col bg-page text-ink',
          getFontClass(typedLocale)
        )}
      >
        <NextIntlClientProvider>
          <Navbar />
          <main className="flex-1">{children}</main>
          <Footer />
        </NextIntlClientProvider>
      </body>
    </html>
  );
}
