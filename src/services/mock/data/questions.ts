import type { QuestionFixture } from '@/types/content';

/**
 * Demo questions (Doc 03 §3.5). Each question is submitted in ONE language
 * (`language`, preserved per Doc 04 §5); localized strings are provided here
 * only so every UI locale renders readable demo content.
 */
export const questionFixtures: QuestionFixture[] = [
  {
    id: 'q_1',
    slug: 'is-intention-required-for-wudu',
    categoryId: 'cat_fiqh',
    language: 'en',
    publishedAt: '2026-06-11T09:00:00.000Z',
    featured: true,
    question: {
      en: 'Is intention (niyyah) required for wudu to be valid?',
      hi: 'क्या वुज़ू के मान्य होने के लिए नीयत आवश्यक है?',
      ur: 'کیا وضو کے درست ہونے کے لیے نیت ضروری ہے؟',
      ar: 'هل النية شرط لصحة الوضوء؟',
    },
    answer: {
      en: 'The majority of scholars hold that intention is required, as actions are judged by intentions. One should intend purification before beginning wudu.',
      hi: 'अधिकांश विद्वानों के अनुसार नीयत आवश्यक है, क्योंकि कर्मों का निर्णय नीयत से होता है। वुज़ू से पहले पवित्रता की नीयत करनी चाहिए।',
      ur: 'جمہور علماء کے نزدیک نیت ضروری ہے، کیونکہ اعمال کا دارومدار نیتوں پر ہے۔ وضو سے پہلے طہارت کی نیت کرنی چاہیے۔',
      ar: 'يرى جمهور العلماء أن النية شرط، فإنما الأعمال بالنيات. وينبغي أن ينوي الطهارة قبل البدء بالوضوء.',
    },
  },
  {
    id: 'q_2',
    slug: 'how-to-increase-khushoo-in-prayer',
    categoryId: 'cat_akhlaq',
    language: 'ur',
    publishedAt: '2026-06-07T09:00:00.000Z',
    featured: true,
    question: {
      en: 'How can I increase khushūʿ (focus) in my prayer?',
      hi: 'मैं अपनी नमाज़ में ख़ुशू (एकाग्रता) कैसे बढ़ाऊँ?',
      ur: 'میں اپنی نماز میں خشوع کیسے بڑھاؤں؟',
      ar: 'كيف أزيد الخشوع في صلاتي؟',
    },
    answer: {
      en: 'Pray as though it is your last prayer, understand the meanings of what you recite, remove distractions, and pause unhurriedly in each posture.',
      hi: 'ऐसे नमाज़ पढ़ें मानो यह आपकी अंतिम नमाज़ हो, जो पढ़ते हैं उसका अर्थ समझें, ध्यान भटकाने वाली चीज़ें हटाएँ और हर अवस्था में धैर्य से रुकें।',
      ur: 'نماز یوں پڑھیں گویا یہ آخری نماز ہے، جو پڑھ رہے ہیں اس کے معانی سمجھیں، توجہ ہٹانے والی چیزیں دور کریں اور ہر رکن میں اطمینان سے ٹھہریں۔',
      ar: 'صلِّ صلاة مودّع، وافهم معاني ما تقرأ، وأبعد المشتتات، واطمئن في كل ركن دون عجلة.',
    },
  },
  {
    id: 'q_3',
    slug: 'meaning-of-tawakkul',
    categoryId: 'cat_aqeedah',
    language: 'ar',
    publishedAt: '2026-06-03T09:00:00.000Z',
    featured: false,
    question: {
      en: 'What is the true meaning of tawakkul (reliance on Allah)?',
      hi: 'तवक्कुल (अल्लाह पर भरोसा) का वास्तविक अर्थ क्या है?',
      ur: 'توکل (اللہ پر بھروسہ) کا حقیقی مفہوم کیا ہے؟',
      ar: 'ما المعنى الحقيقي للتوكل على الله؟',
    },
    answer: {
      en: 'Tawakkul is to rely on Allah with the heart while taking the permissible means. It is neither neglecting effort nor depending on the means themselves.',
      hi: 'तवक्कुल यह है कि दिल से अल्लाह पर भरोसा रखते हुए वैध साधन अपनाए जाएँ। यह न तो प्रयास छोड़ना है और न ही साधनों पर निर्भर होना।',
      ur: 'توکل یہ ہے کہ دل سے اللہ پر بھروسہ رکھتے ہوئے جائز اسباب اختیار کیے جائیں۔ یہ نہ کوشش ترک کرنا ہے اور نہ اسباب پر انحصار۔',
      ar: 'التوكل هو اعتماد القلب على الله مع الأخذ بالأسباب المشروعة، فلا هو ترك للعمل ولا اعتماد على الأسباب ذاتها.',
    },
  },
  {
    id: 'q_4',
    slug: 'best-times-for-dua',
    categoryId: 'cat_fiqh',
    language: 'hi',
    publishedAt: '2026-05-27T09:00:00.000Z',
    featured: false,
    question: {
      en: 'When are duʿāʾ most likely to be accepted?',
      hi: 'दुआ कब सबसे अधिक स्वीकार होने की संभावना होती है?',
      ur: 'دعا کب سب سے زیادہ قبول ہونے کی امید ہوتی ہے؟',
      ar: 'متى يُرجى قبول الدعاء أكثر؟',
    },
    answer: {
      en: 'Among the noted times are the last third of the night, between adhan and iqamah, while fasting, on Friday, and in sujud.',
      hi: 'उल्लेखनीय समयों में रात का अंतिम तिहाई भाग, अज़ान और इक़ामत के बीच, रोज़े की हालत में, जुमे के दिन और सजदे में शामिल हैं।',
      ur: 'مذکورہ اوقات میں رات کا آخری تہائی حصہ، اذان و اقامت کے درمیان، روزے کی حالت، جمعہ کا دن اور سجدہ شامل ہیں۔',
      ar: 'من الأوقات المذكورة الثلث الأخير من الليل، وبين الأذان والإقامة، وحال الصيام، ويوم الجمعة، وفي السجود.',
    },
  },
];
