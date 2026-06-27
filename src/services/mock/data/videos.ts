import type { VideoFixture } from '@/types/content';

/** Demo videos (Doc 03 §3.4) — YouTube-sourced, localized metadata.
 *  sourceUrl holds the YouTube video id; neutral public ids used for the demo. */
export const videoFixtures: VideoFixture[] = [
  {
    id: 'vid_1',
    slug: 'introduction-to-tawheed',
    categoryId: 'cat_aqeedah',
    thumbnail: {
      url: 'https://picsum.photos/seed/tawheed/1280/720',
      alt: { en: 'Lecture hall', ar: 'قاعة محاضرات' },
    },
    durationSeconds: 634,
    sourceType: 'youtube',
    sourceUrl: 'aqz-KE-bpKQ',
    publishedAt: '2026-06-12T09:00:00.000Z',
    featured: true,
    title: {
      en: 'Introduction to Tawheed',
      hi: 'तौहीद का परिचय',
      ur: 'توحید کا تعارف',
      ar: 'مقدمة في التوحيد',
    },
    description: {
      en: 'A foundational lecture on the Oneness of Allah.',
      hi: 'अल्लाह की एकता पर एक बुनियादी व्याख्यान।',
      ur: 'اللہ کی توحید پر ایک بنیادی لیکچر۔',
      ar: 'محاضرة تأسيسية حول توحيد الله.',
    },
  },
  {
    id: 'vid_2',
    slug: 'the-prophets-mercy',
    categoryId: 'cat_seerah',
    thumbnail: {
      url: 'https://picsum.photos/seed/rahmah/1280/720',
      alt: { en: 'Open sky', ar: 'سماء مفتوحة' },
    },
    durationSeconds: 902,
    sourceType: 'youtube',
    sourceUrl: 'ScMzIvxBSi4',
    publishedAt: '2026-06-09T09:00:00.000Z',
    featured: true,
    title: {
      en: 'The Prophet’s Mercy ﷺ',
      hi: 'पैगंबर ﷺ की दया',
      ur: 'نبی ﷺ کی رحمت',
      ar: 'رحمة النبي ﷺ',
    },
    description: {
      en: 'How mercy shaped every interaction of the Messenger ﷺ.',
      hi: 'दया ने पैगंबर ﷺ की हर बातचीत को कैसे आकार दिया।',
      ur: 'رحمت نے رسول ﷺ کے ہر معاملے کو کیسے ڈھالا۔',
      ar: 'كيف صاغت الرحمة كل تعامل للرسول ﷺ.',
    },
  },
  {
    id: 'vid_3',
    slug: 'purification-explained',
    categoryId: 'cat_fiqh',
    thumbnail: {
      url: 'https://picsum.photos/seed/tahara/1280/720',
      alt: { en: 'Flowing water', ar: 'ماء جارٍ' },
    },
    durationSeconds: 478,
    sourceType: 'youtube',
    sourceUrl: 'jNQXAC9IVRw',
    publishedAt: '2026-06-04T09:00:00.000Z',
    featured: false,
    title: {
      en: 'Purification Explained',
      hi: 'पवित्रता की व्याख्या',
      ur: 'طہارت کی وضاحت',
      ar: 'الطهارة موضّحة',
    },
    description: {
      en: 'A practical guide to wudu and ritual purity.',
      hi: 'वुज़ू और पवित्रता के लिए एक व्यावहारिक मार्गदर्शिका।',
      ur: 'وضو اور طہارت کے لیے ایک عملی رہنمائی۔',
      ar: 'دليل عملي للوضوء والطهارة.',
    },
  },
  {
    id: 'vid_4',
    slug: 'building-good-character',
    categoryId: 'cat_akhlaq',
    thumbnail: {
      url: 'https://picsum.photos/seed/akhlaq/1280/720',
      alt: { en: 'Sunrise path', ar: 'طريق عند الشروق' },
    },
    durationSeconds: 1130,
    sourceType: 'youtube',
    sourceUrl: 'aqz-KE-bpKQ',
    publishedAt: '2026-05-30T09:00:00.000Z',
    featured: false,
    title: {
      en: 'Building Good Character',
      hi: 'अच्छा चरित्र बनाना',
      ur: 'اچھا کردار بنانا',
      ar: 'بناء حسن الخلق',
    },
    description: {
      en: 'Practical steps to refine manners and conduct.',
      hi: 'आचरण को परिष्कृत करने के व्यावहारिक कदम।',
      ur: 'اخلاق و کردار کو نکھارنے کے عملی اقدامات۔',
      ar: 'خطوات عملية لتهذيب الأخلاق والسلوك.',
    },
  },
];
