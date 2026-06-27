import type { CategoryFixture } from '@/types/content';

/** Demo taxonomy (Doc 03 §3.2) — names authored in all four locales. */
export const categoryFixtures: CategoryFixture[] = [
  {
    id: 'cat_aqeedah',
    slug: 'aqeedah',
    name: { en: 'Aqeedah (Creed)', hi: 'अक़ीदा', ur: 'عقیدہ', ar: 'العقيدة' },
  },
  {
    id: 'cat_fiqh',
    slug: 'fiqh',
    name: { en: 'Fiqh (Jurisprudence)', hi: 'फ़िक़्ह', ur: 'فقہ', ar: 'الفقه' },
  },
  {
    id: 'cat_seerah',
    slug: 'seerah',
    name: { en: 'Seerah (Biography)', hi: 'सीरत', ur: 'سیرت', ar: 'السيرة' },
  },
  {
    id: 'cat_akhlaq',
    slug: 'akhlaq',
    name: { en: 'Akhlaq (Character)', hi: 'अख़्लाक़', ur: 'اخلاق', ar: 'الأخلاق' },
  },
];
