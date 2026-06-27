import type { Locale } from '@/constants/locales';
import type { ArticleFixture } from '@/types/content';
import type { LocalizedText } from '@/types/common';

/**
 * Generic localized body paragraphs so every UI locale renders readable,
 * direction-correct content (Doc 04 §3) without bespoke essays per article.
 * Real content arrives from the CMS/backend later (Doc 02 §11.5).
 */
const BODY_PARAS: Record<Locale, string[]> = {
  en: [
    'Knowledge in Islam is not merely the accumulation of facts; it is a light that guides action and refines character. The scholars taught that seeking knowledge is an act of worship when paired with sincerity.',
    'This article explores the topic with reference to the primary sources, presenting a balanced view rooted in established scholarship while remaining accessible to the everyday reader.',
    'We conclude with practical reflections, inviting the reader to translate understanding into consistent, meaningful practice.',
  ],
  hi: [
    'इस्लाम में ज्ञान केवल तथ्यों का संग्रह नहीं है; यह एक प्रकाश है जो कर्म का मार्गदर्शन करता है और चरित्र को परिष्कृत करता है। विद्वानों ने सिखाया कि निष्ठा के साथ ज्ञान की खोज एक इबादत है।',
    'यह लेख प्राथमिक स्रोतों के संदर्भ में इस विषय का अन्वेषण करता है, और स्थापित विद्वत्ता पर आधारित एक संतुलित दृष्टिकोण प्रस्तुत करता है।',
    'हम व्यावहारिक चिंतन के साथ समापन करते हैं और पाठक को समझ को निरंतर अभ्यास में बदलने के लिए आमंत्रित करते हैं।',
  ],
  ur: [
    'اسلام میں علم محض حقائق کا مجموعہ نہیں؛ یہ ایک روشنی ہے جو عمل کی رہنمائی کرتی اور کردار کو نکھارتی ہے۔ علماء نے سکھایا کہ اخلاص کے ساتھ طلبِ علم عبادت ہے۔',
    'یہ مضمون بنیادی مآخذ کے حوالے سے موضوع کا جائزہ لیتا ہے اور مستند علمیت پر مبنی ایک متوازن نقطۂ نظر پیش کرتا ہے۔',
    'ہم عملی تأملات پر اختتام کرتے ہیں اور قاری کو دعوت دیتے ہیں کہ وہ فہم کو مستقل عمل میں ڈھالے۔',
  ],
  ar: [
    'العلم في الإسلام ليس مجرد تجميع للمعلومات؛ بل هو نور يهدي العمل ويهذّب الأخلاق. وقد علّم العلماء أن طلب العلم عبادة إذا اقترن بالإخلاص.',
    'يستعرض هذا المقال الموضوع بالرجوع إلى المصادر الأصلية، مقدّمًا رؤية متوازنة متجذّرة في العلم الراسخ مع بقائها في متناول القارئ.',
    'ونختم بتأملات عملية تدعو القارئ إلى ترجمة الفهم إلى ممارسة ثابتة وذات معنى.',
  ],
};

function body(title: LocalizedText): LocalizedText {
  const out: LocalizedText = {};
  (Object.keys(BODY_PARAS) as Locale[]).forEach((l) => {
    out[l] = BODY_PARAS[l].map((p) => `<p>${p}</p>`).join('\n');
  });
  // (title intentionally available for future per-article bodies)
  void title;
  return out;
}

const img = (seed: string) => `https://picsum.photos/seed/${seed}/1200/800`;

export const articleFixtures: ArticleFixture[] = [
  {
    id: 'art_1',
    slug: 'the-importance-of-knowledge',
    categoryId: 'cat_aqeedah',
    featuredImage: { url: img('ilm'), alt: { en: 'Open manuscript', ar: 'مخطوطة' } },
    publishedAt: '2026-06-10T09:00:00.000Z',
    readingMinutes: 6,
    featured: true,
    title: {
      en: 'The Importance of Knowledge',
      hi: 'ज्ञान का महत्व',
      ur: 'علم کی اہمیت',
      ar: 'أهمية العلم',
    },
    excerpt: {
      en: 'Why seeking knowledge sits at the heart of a believer’s life.',
      hi: 'ज्ञान की खोज एक आस्तिक के जीवन के केंद्र में क्यों है।',
      ur: 'طلبِ علم ایک مومن کی زندگی کے مرکز میں کیوں ہے۔',
      ar: 'لماذا يقع طلب العلم في صميم حياة المؤمن.',
    },
    body: body({}),
  },
  {
    id: 'art_2',
    slug: 'sincerity-in-worship',
    categoryId: 'cat_akhlaq',
    featuredImage: { url: img('ikhlas'), alt: { en: 'Prayer beads', ar: 'مسبحة' } },
    publishedAt: '2026-06-08T09:00:00.000Z',
    readingMinutes: 5,
    featured: true,
    title: {
      en: 'Sincerity in Worship',
      hi: 'इबादत में निष्ठा',
      ur: 'عبادت میں اخلاص',
      ar: 'الإخلاص في العبادة',
    },
    excerpt: {
      en: 'Ikhlas is the soul of every deed accepted by Allah.',
      hi: 'इख़्लास हर उस कर्म की आत्मा है जिसे अल्लाह स्वीकार करता है।',
      ur: 'اخلاص ہر اُس عمل کی روح ہے جسے اللہ قبول فرماتا ہے۔',
      ar: 'الإخلاص روح كل عمل يتقبّله الله.',
    },
    body: body({}),
  },
  {
    id: 'art_3',
    slug: 'understanding-the-pillars',
    categoryId: 'cat_fiqh',
    featuredImage: { url: img('arkan'), alt: { en: 'Mosque arches', ar: 'أقواس المسجد' } },
    publishedAt: '2026-06-05T09:00:00.000Z',
    readingMinutes: 8,
    featured: true,
    title: {
      en: 'Understanding the Five Pillars',
      hi: 'इस्लाम के पाँच स्तंभों को समझना',
      ur: 'اسلام کے پانچ ارکان کو سمجھنا',
      ar: 'فهم أركان الإسلام الخمسة',
    },
    excerpt: {
      en: 'A clear introduction to the foundations of Islamic practice.',
      hi: 'इस्लामी अभ्यास की नींव का एक स्पष्ट परिचय।',
      ur: 'اسلامی عمل کی بنیادوں کا ایک واضح تعارف۔',
      ar: 'مقدمة واضحة لأسس العبادة في الإسلام.',
    },
    body: body({}),
  },
  {
    id: 'art_4',
    slug: 'lessons-from-the-seerah',
    categoryId: 'cat_seerah',
    featuredImage: { url: img('seerah'), alt: { en: 'Desert at dawn', ar: 'الصحراء عند الفجر' } },
    publishedAt: '2026-06-02T09:00:00.000Z',
    readingMinutes: 7,
    featured: false,
    title: {
      en: 'Lessons from the Seerah',
      hi: 'सीरत से सबक़',
      ur: 'سیرت سے سبق',
      ar: 'دروس من السيرة',
    },
    excerpt: {
      en: 'Timeless guidance drawn from the life of the Prophet ﷺ.',
      hi: 'पैगंबर ﷺ के जीवन से लिया गया कालातीत मार्गदर्शन।',
      ur: 'نبی ﷺ کی زندگی سے اخذ کردہ لازوال رہنمائی۔',
      ar: 'هداية خالدة مستمدّة من حياة النبي ﷺ.',
    },
    body: body({}),
  },
  {
    id: 'art_5',
    slug: 'patience-and-gratitude',
    categoryId: 'cat_akhlaq',
    featuredImage: { url: img('sabr'), alt: { en: 'Calm water', ar: 'ماء هادئ' } },
    publishedAt: '2026-05-28T09:00:00.000Z',
    readingMinutes: 4,
    featured: false,
    title: {
      en: 'Patience and Gratitude',
      hi: 'सब्र और शुक्र',
      ur: 'صبر اور شکر',
      ar: 'الصبر والشكر',
    },
    excerpt: {
      en: 'Two wings by which the heart rises in every condition.',
      hi: 'दो पंख जिनसे हृदय हर परिस्थिति में ऊपर उठता है।',
      ur: 'دو پر جن سے دل ہر حال میں بلند ہوتا ہے۔',
      ar: 'جناحان يرتقي بهما القلب في كل حال.',
    },
    body: body({}),
  },
  {
    id: 'art_6',
    slug: 'the-etiquette-of-dua',
    categoryId: 'cat_fiqh',
    featuredImage: { url: img('dua'), alt: { en: 'Raised hands', ar: 'أيادٍ مرفوعة' } },
    publishedAt: '2026-05-24T09:00:00.000Z',
    readingMinutes: 5,
    featured: false,
    title: {
      en: 'The Etiquette of Duʿāʾ',
      hi: 'दुआ के आदाब',
      ur: 'دعا کے آداب',
      ar: 'آداب الدعاء',
    },
    excerpt: {
      en: 'How to call upon Allah with presence of heart and hope.',
      hi: 'हृदय की उपस्थिति और आशा के साथ अल्लाह को कैसे पुकारें।',
      ur: 'حضورِ قلب اور امید کے ساتھ اللہ کو کیسے پکاریں۔',
      ar: 'كيف ندعو الله بحضور القلب والرجاء.',
    },
    body: body({}),
  },
];
