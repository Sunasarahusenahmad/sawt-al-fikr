import {
  Noto_Sans,
  Noto_Sans_Devanagari,
  Noto_Naskh_Arabic,
  Noto_Nastaliq_Urdu,
} from 'next/font/google';
import type { Locale } from '@/constants/locales';

/**
 * One font per script (Doc 07 §4.1). Each exposes a CSS variable. All four
 * variables are attached to <html>; the active locale selects which one the
 * body uses (Doc 04 §3.4) — the browser only downloads the script(s) it needs.
 */

export const notoSans = Noto_Sans({
  subsets: ['latin'],
  variable: '--font-latin',
  display: 'swap',
});

export const notoSansDevanagari = Noto_Sans_Devanagari({
  subsets: ['devanagari'],
  variable: '--font-devanagari',
  display: 'swap',
});

export const notoNaskhArabic = Noto_Naskh_Arabic({
  subsets: ['arabic'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-naskh',
  display: 'swap',
});

export const notoNastaliqUrdu = Noto_Nastaliq_Urdu({
  subsets: ['arabic'],
  weight: ['400', '500', '600', '700'],
  variable: '--font-nastaliq',
  display: 'swap',
});

/** All font CSS variables, applied once on <html>. */
export const fontVariables = [
  notoSans.variable,
  notoSansDevanagari.variable,
  notoNaskhArabic.variable,
  notoNastaliqUrdu.variable,
].join(' ');

/**
 * Tailwind font utility for the active locale's body text.
 * Urdu → Nastaʿlīq, Arabic → Naskh, Hindi → Devanagari, English → Latin.
 */
export function getFontClass(locale: Locale): string {
  switch (locale) {
    case 'ur':
      return 'font-nastaliq';
    case 'ar':
      return 'font-naskh';
    case 'hi':
      return 'font-devanagari';
    default:
      return 'font-latin';
  }
}
