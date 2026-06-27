# Multilingual System Architecture — Sawt al-Fikr (صوتِ فکر)

> **Document:** 04 — Multilingual (i18n) System Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Scope:** Static i18n · Dynamic content translation · RTL · Admin authoring · UGC preservation · Multilingual search · Validation
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Internationalization Architecture
> **Last Updated:** 2026-06-26
> **Related:** [01 — Overview](./01-project-overview.md) · [02 — Frontend](./02-frontend-architecture.md) · [03 — Admin Panel](./03-admin-panel.md)

---

## Table of Contents

0. [Foundations & Locale Model](#0-foundations--locale-model)
1. [Static Translation Strategy (JSON)](#1-static-translation-strategy-json)
2. [Dynamic Content Translation Strategy](#2-dynamic-content-translation-strategy)
3. [RTL Handling](#3-rtl-handling)
4. [Admin Panel Language Input Strategy](#4-admin-panel-language-input-strategy)
5. [Comments & Questions Language Preservation](#5-comments--questions-language-preservation)
6. [Multilingual Search Indexing](#6-multilingual-search-indexing)
7. [Translation Validation Strategy](#7-translation-validation-strategy)
8. [Appendix A — Locale Reference Table](#appendix-a--locale-reference-table)
9. [Appendix B — Fallback Resolution Algorithm](#appendix-b--fallback-resolution-algorithm)

---

## 0. Foundations & Locale Model

### 0.1 Supported Locales

| Locale | Code | Script | Direction | Default Font Family (class) | Fallback |
|--------|------|--------|-----------|------------------------------|----------|
| English | `en` | Latin | **LTR** | sans (Inter/system) | — (base) |
| Hindi | `hi` | Devanagari | **LTR** | Devanagari (e.g., Noto Sans Devanagari) | `en` |
| Urdu | `ur` | Perso-Arabic (Nastaʿlīq) | **RTL** | Nastaliq (e.g., Noto Nastaliq Urdu) | `en` |
| Arabic | `ar` | Arabic (Naskh) | **RTL** | Naskh (e.g., Noto Naskh Arabic) | `en` |

### 0.2 Two Translation Planes

The system separates **two completely different translation problems**, each with its own mechanism:

| Plane | What it covers | Source of truth | Mechanism |
|-------|----------------|-----------------|-----------|
| **Static (UI) i18n** | Labels, buttons, menus, validation messages, system strings | Developers/translators in repo | **JSON message catalogs** (§1) |
| **Dynamic (Content) i18n** | Articles, videos, questions, categories, answers | Admin/editors in the database | **Per-field locale objects / translation rows** (§2) |

> **Core principle:** never mix the two. UI strings are versioned with the code; content translations live in data and change without deploys.

### 0.3 Canonical Locale Constants

A single source of truth (`constants/locales`) defines the locale list, default locale (`en`), fallback locale (`en`), and the direction map `{ en: 'ltr', hi: 'ltr', ur: 'rtl', ar: 'rtl' }`. Every layer (routing, fonts, CSS, fallback, validation, search) derives from this list — adding a 5th language is a single-source change plus content/translation work.

---

## 1. Static Translation Strategy (JSON)

### 1.1 Purpose
All **non-content UI text** — navigation, buttons, form labels, placeholders, error/validation messages, empty states, tooltips, SEO templates — is translated via **per-locale JSON message catalogs**, consumed by `next-intl` (per Doc 02).

### 1.2 File Organization
One catalog per locale, **namespaced by feature** to keep files reviewable and enable lazy loading:

```
src/i18n/
├── config.ts                # locales, default, fallback, dir map
├── request.ts               # server-side message loader (per request locale)
└── messages/
    ├── en/
    │   ├── common.json       # buttons, generic labels
    │   ├── navigation.json   # navbar/footer links
    │   ├── home.json
    │   ├── articles.json
    │   ├── videos.json
    │   ├── questions.json
    │   ├── contact.json
    │   ├── search.json
    │   ├── forms.json        # field labels, validation messages
    │   └── seo.json          # title/description templates
    ├── hi/  (same structure)
    ├── ur/  (same structure)
    └── ar/  (same structure)
```

### 1.3 Key Structure (Nested, Namespaced)
Keys are **semantic, not literal English** (so re-wording English doesn't churn keys), nested by context:

```
// articles.json (conceptual shape — illustration only)
{
  "list": {
    "title": "...",
    "readMore": "...",
    "empty": "..."
  },
  "card": {
    "publishedOn": "...",
    "by": "..."
  }
}
```

### 1.4 ICU Message Formatting
Catalogs use **ICU MessageFormat** for:
- **Pluralization** — critical because plural rules differ per language (Arabic has up to **6 plural categories**: zero/one/two/few/many/other; English has 2; Hindi/Urdu differ).
- **Gender/select**, **number**, **date/time**, and **list** formatting — all locale-aware.
- **Interpolation** — named placeholders (`{count}`, `{name}`) never string-concatenated (concatenation breaks RTL and grammar).

### 1.5 Loading & Rendering
- **Server Components** read messages directly for the active locale (zero client JS for static text).
- **Client Components** receive only the namespaces they need via the i18n provider — avoids shipping all catalogs to the browser.
- Catalogs are **code-split per namespace** so a page loads only its strings.

### 1.6 Static Fallback Rule
If a key is missing in the active locale → resolve from **`en`** → if still missing, render the **key path** in development and report it (never show a blank). Missing keys are surfaced by validation tooling (§7), not discovered by users.

### 1.7 Governance
- New strings **must** be added to all four catalogs in the same change (CI enforced — §7).
- A `messages/_meta.json` may track key descriptions/context for translators ("screenshot context", max length).
- English is the **source catalog**; others are derived and reviewed.

---

## 2. Dynamic Content Translation Strategy

### 2.1 The Per-Field Locale Object Model
Every translatable content field is stored as a **locale-keyed object** rather than a flat string. This is the canonical shape used across the API and admin:

```
{
  "title": {
    "en": "The Importance of Knowledge",
    "hi": "ज्ञान का महत्व",
    "ur": "علم کی اہمیت",
    "ar": "أهمية العلم"
  }
}
```

A full article entity therefore looks like (conceptual):

```
{
  "id": "art_123",
  "slug": {
    "en": "importance-of-knowledge",
    "hi": "gyaan-ka-mahatva",
    "ur": "ilm-ki-ahmiyat",
    "ar": "ahamiyyat-al-ilm"
  },
  "title":   { "en": "...", "hi": "...", "ur": "...", "ar": "..." },
  "excerpt": { "en": "...", "hi": "...", "ur": "...", "ar": "..." },
  "body":    { "en": "...", "hi": "...", "ur": "...", "ar": "..." },
  "category_id": "cat_5",
  "status": "published",
  "translationStatus": {
    "en": "complete", "hi": "complete", "ur": "complete", "ar": "missing"
  }
}
```

### 2.2 Storage Options (Trade-off)

| Approach | Shape | Pros | Cons | Recommendation |
|----------|-------|------|------|----------------|
| **Embedded JSON/JSONB column** | `title JSONB = {en,hi,ur,ar}` | Simple reads, atomic with entity, matches API shape 1:1 | Harder to index per-language for search; whole-object updates | **Default** (esp. PostgreSQL JSONB), pairs with external search index |
| **Translation rows table** | `article_translations(article_id, locale, title, body…)` | Per-language indexing, partial publishing, clean per-locale queries | More joins, more complex writes | Use if heavy relational per-language querying is needed |

> **Chosen default:** JSONB per-field objects (matches the API/admin object model exactly and keeps writes atomic), with the **search index (§6) handling per-language analysis**. The translation-rows model remains a documented alternative.

### 2.3 API Behavior
- **Read (public site):** the API receives the active `locale` and returns the **resolved single-language value** per field (applying fallback), keeping the frontend payload lean:
  - Request `/articles/importance-of-knowledge?locale=ur` → returns `title: "علم کی اہمیت"` (already resolved), plus a `meta.localeResolved` / `meta.isFallback` flag.
- **Read (admin):** returns the **full locale object** (`{en,hi,ur,ar}`) so editors can see/edit every language.
- **Write (admin):** accepts the full locale object; partial language updates allowed.

### 2.4 Fallback Chain (Dynamic)
`requested locale → default locale (en) → first available non-empty → flagged "translation missing"`.
- The public response marks fallback-served fields so the UI can optionally show a subtle "Available in English" notice.
- Editors see a **missing-translation indicator** per locale (consistent with Doc 03 list views).

### 2.5 Per-Locale Slugs & URLs
- Slugs are **per-language** (see §2.1) so URLs are localized and SEO-friendly (`/ur/articles/ilm-ki-ahmiyat`).
- Slug uniqueness enforced **per locale**.
- Changing a published slug auto-creates a **301 redirect** (Doc 03 → SEO/Redirects) to preserve link equity.

### 2.6 What Is and Isn't Translated
- **Translated:** title, slug, excerpt, body, category name/slug/description, video title/description, question text & answer, SEO meta, media alt/caption.
- **Not translated (shared):** numeric IDs, dates (formatted per-locale at render), category relationships, media binaries (alt text is translated, the image is shared), author identity.

---

## 3. RTL Handling

RTL is treated as a **first-class layout mode**, not a patch. Urdu and Arabic render right-to-left; English and Hindi left-to-right.

### 3.1 Document `dir` Switching
- The **root locale layout** sets `<html lang={locale} dir={dir}>` where `dir` is derived from the canonical direction map (§0.3): `ur|ar → rtl`, else `ltr`.
- Because this happens **server-side per locale**, the very first paint is correct — **no flash of wrong direction** and no client-side flip.
- Switching language navigates to the new locale route, which re-renders with the correct `dir` (the LanguageSwitcher preserves the current path — Doc 02 §7.5).
- Nested **mixed-direction** content (e.g., an English quote inside Urdu text) uses inline `dir="auto"`/`bdi` semantics so embedded snippets read correctly.

### 3.2 CSS Strategy — Logical Properties First
The cardinal rule: **never hard-code `left`/`right`.** Use **CSS logical properties** so layout mirrors automatically based on `dir`:

| Physical (avoid) | Logical (use) |
|------------------|----------------|
| `margin-left` | `margin-inline-start` (`ms-*`) |
| `padding-right` | `padding-inline-end` (`pe-*`) |
| `left: 0` | `inset-inline-start: 0` (`start-0`) |
| `text-align: left` | `text-align: start` |
| `border-left` | `border-inline-start` |

- **Tailwind** is configured with logical-property utilities / RTL plugin so `ms-`, `me-`, `ps-`, `pe-`, `start-`, `end-` flip with direction — one class set serves both directions.
- Only **genuinely physical** things (a drop shadow direction, a specific icon) get explicit `[dir="rtl"]` overrides, and those are rare.

### 3.3 Layout Mirroring
When `dir="rtl"`:
- **Reading order flips:** navigation, breadcrumbs, cards, and grids start from the right.
- **Directional icons mirror:** back/forward/chevron/arrow icons flip horizontally via a CSS transform scoped to RTL (not duplicate assets).
- **Non-directional icons do NOT mirror:** logos, brand marks, media play buttons, checkmarks, phone/clock icons stay as-is (mirroring them looks broken).
- **Components are direction-agnostic by construction** (logical properties) — carousels, paginations, sliders, drawers, and toasts open/animate from the correct side.
- **Forms:** labels, inputs, and validation icons align to the start; numeric/LTR fields (URLs, emails, phone) may stay LTR within an RTL form using inline `dir`.
- **Tables (admin):** column order and alignment flip; numeric columns may remain LTR for readability.

### 3.4 RTL Typography
RTL scripts have different rendering needs than Latin:
- **Script-appropriate fonts**, loaded **conditionally per locale** (don't ship Arabic/Urdu/Devanagari fonts to English users — Doc 02 §9):
  - Urdu → a **Nastaʿlīq** typeface (vertically complex, needs more line-height).
  - Arabic → a **Naskh** typeface.
  - Hindi → a **Devanagari** typeface.
- **Increased line-height & spacing** for Nastaliq/Arabic (these scripts have tall/looping glyphs; cramped leading harms legibility).
- **Letter-spacing:** never apply Latin-style letter-spacing to Arabic/Urdu — it breaks cursive joining.
- **Font sizing parity:** Arabic/Urdu often need a slightly larger base size than Latin to match perceived size.
- **Alignment:** body text aligns to the **start** (right in RTL); avoid forced justification on Nastaliq.
- **Digits:** decide and standardize per locale whether to use Western (0-9) or Eastern Arabic-Indic numerals; format numbers/dates with locale-aware formatters (ICU) rather than manual strings.
- **Punctuation & mirroring:** brackets/quotes use their RTL forms; the browser's bidi algorithm handles this when `dir` and `lang` are correct.

### 3.5 RTL Testing Checklist (per component)
- Renders correctly in both `ltr` and `rtl`.
- No hard-coded left/right.
- Directional icons mirror; brand/media icons don't.
- Mixed-direction content (LTR snippet in RTL body) reads correctly.
- Typography (line-height, size) legible for Nastaliq/Arabic.

---

## 4. Admin Panel Language Input Strategy

Editors author **all four languages** for each content entity from one screen, with RTL-correct editing for Urdu/Arabic. This realizes the per-field locale object model (§2) in the UI.

### 4.1 Multilingual Field Pattern
Every translatable field is a **language-tabbed (or language-stacked) input group** bound to the locale object:

```
┌─ Title ───────────────────────────────────────────────┐
│  [ EN ]  [ HI ]  [ UR ]  [ AR ]      ● EN complete     │
│  ┌──────────────────────────────────────────────────┐ │
│  │  The Importance of Knowledge                     │ │  (active tab = EN, dir=ltr)
│  └──────────────────────────────────────────────────┘ │
└────────────────────────────────────────────────────────┘
```

- Each tab edits one locale's value; the field's combined value is the `{en,hi,ur,ar}` object.
- The **input's `dir` follows the tab's locale** — selecting UR/AR switches the field (and rich editor) to RTL automatically; EN/HI stay LTR.
- A **per-field completion indicator** shows which languages are filled / missing.

### 4.2 Article Title in 4 Languages
- Tabbed single-line inputs (EN/HI/UR/AR).
- **Slug auto-generated per language** from each title (editable), transliterated where appropriate; uniqueness checked per locale (§2.5).
- Required-language policy configurable (e.g., EN + at least one more required to publish — see §7.4).

### 4.3 Article Content in 4 Languages
- A **rich-text editor per language** (TipTap/CKEditor — Doc 02), each switching direction to match its locale.
- Editors can work language-by-language; **draft per language** is allowed (partial completion), with status tracked in `translationStatus`.
- Optional **side-by-side view** (source language | target language) to aid translators.
- Optional **"copy from English"** seed action to start a translation from the source (clearly marked as untranslated until edited).

### 4.4 Categories in 4 Languages
- Category name, slug, and description each as 4-language tabbed inputs.
- Because categories appear in navigation/filters everywhere, **all four are strongly encouraged** (validation can require them — §7).

### 4.5 Answers in 4 Languages (if needed)
- For **Questions (Sawal)**, the answer editor defaults to the **submitter's detected language** (§5) so the moderator replies in the same language — the most common case.
- The answer field still supports the 4-language object: an admin **may** additionally provide other-language translations of an answer when the question/answer is broadly useful, but it is **not required** — single-language (submitter's) answers are valid.
- The editor's `dir` follows the answer's language.

### 4.6 Authoring UX Safeguards
- **Unsaved-changes guard** across language tabs (don't lose an untranslated tab).
- **Missing-translation warnings** before publish (non-blocking or blocking per policy).
- **Preview per language** renders the public layout (including RTL) so editors verify before publishing.
- **Language scope** (Doc 03) can restrict an editor to specific language tabs.

---

## 5. Comments & Questions Language Preservation

User-generated content (UGC) is **preserved in the exact language the user wrote it** — it is **not** modeled as a 4-language object (unlike editorial content), because a user writes in one language and must be answered in that same language.

### 5.1 Language Capture
For every comment / question / contact submission, store an explicit **`language` field**:
- **Primary:** the **active site locale** at submission time (the user is browsing in their language) — most reliable signal.
- **Secondary/validation:** lightweight **script/text language detection** to confirm or flag mismatch (e.g., user on `en` UI but typed Arabic).
- The detected/confirmed `language` is **immutable metadata** attached to the record.

### 5.2 Preservation Rules
- The submission text is stored **as-is**, in its original language and script — **no translation, no normalization** that would alter meaning.
- Direction for display is derived from the record's `language` (RTL for ur/ar) using the same `dir` logic as §3 — so an Arabic comment renders RTL even on an otherwise mixed page.
- The record carries `language`, `direction`, original text, timestamp, and source locale.

### 5.3 Admin Reply in the Same Language
- The moderation/answer UI **reads the record's `language`** and **defaults the reply editor to that language and direction** (Doc 03 §3.5/§3.6). This operationalizes the platform requirement: *"Admin can reply in the same language."*
- The reply is stored with its own `language` (matching the submission by default) and rendered with correct direction on the public side.
- If a moderator chooses to reply in a different language, that is allowed but the reply's `language`/direction is recorded accordingly.

### 5.4 Mixed-Language Threads
- A thread (comment → admin reply → follow-ups) may technically contain entries in different languages; **each entry stores and renders its own language/direction independently** (per-node `dir`), so the bidi rendering is always correct.

### 5.5 Why UGC ≠ Editorial Model
| | Editorial (articles/categories) | UGC (comments/questions) |
|---|---|---|
| Shape | 4-language object `{en,hi,ur,ar}` | Single `text` + `language` metadata |
| Who provides languages | Editors/translators | The original user (one language) |
| Translation | Expected across all locales | Not translated; preserved verbatim |
| Display direction | Per active site locale | Per record's own language |

---

## 6. Multilingual Search Indexing

Search must return relevant results **within and across** four languages and two scripts, with correct language-specific analysis.

### 6.1 Engine Choice
A dedicated search engine (**Meilisearch / OpenSearch** — Doc 01/02) is used because relational `LIKE` queries cannot do per-language tokenization, stemming, or RTL-aware analysis well. DB search is acceptable only at MVP scale.

### 6.2 Indexing Model — Per-Language Fields/Indexes
Each searchable entity is indexed with **language-specific analyzed fields**:

```
article document (search index):
{
  "id": "art_123",
  "category": "cat_5",
  "status": "published",
  "title_en": "...",   "body_en": "...",
  "title_hi": "...",   "body_hi": "...",
  "title_ur": "...",   "body_ur": "...",
  "title_ar": "...",   "body_ar": "...",
  "slug_en": "...", "slug_hi": "...", "slug_ur": "...", "slug_ar": "..."
}
```

Two viable structures (documented; default = per-language fields):

| Structure | Description | When |
|-----------|-------------|------|
| **Per-language fields in one index** (default) | `title_en/hi/ur/ar` with per-field analyzers | Simpler relevance across languages; one document per entity |
| **Per-language indexes** | Separate index per locale (`articles_ur`) | Maximum per-language tuning/isolation; query the active locale's index |

### 6.3 Language-Aware Analysis
- **Per-field analyzers/tokenizers:** Devanagari for Hindi, Arabic analyzer for Arabic, Urdu handling (Perso-Arabic), standard for English — each with appropriate **stemming, stop-words, and normalization**.
- **Arabic/Urdu normalization:** normalize diacritics (tashkeel/harakat), alef/hamza variants, and Arabic vs. Urdu character forms so users find results regardless of optional diacritics.
- **Tatweel (kashida)** and zero-width joiners stripped/normalized for matching.
- **Devanagari normalization** (nukta/combining forms) for consistent Hindi matching.

### 6.4 Query Strategy
- **Default:** search the **active locale's** fields first (a user browsing in Urdu primarily wants Urdu results).
- **Cross-language option:** optionally search all language fields and group/label results by language (useful since a concept may only be authored in one language yet).
- **Filters** (Doc 02 §4.8) — category, content type, language — applied as facet filters on the index.
- **Fallback:** if zero results in the active locale, optionally widen to other languages and clearly label them.

### 6.5 RTL & Display
- Result snippets render with the **direction of the matched language** (RTL for ur/ar), using §3 rules.
- Highlighting respects bidi boundaries.

### 6.6 Index Sync
- Index updates on content **publish/edit/unpublish/delete** (event-driven from the backend, aligned with the on-demand revalidation webhook in Doc 02).
- Only **published** content is indexed for public search; admin search may include drafts.
- Per-language `translationStatus` controls whether a language's fields are indexed (don't index empty/fallback values as if original).

### 6.7 SEO Search Action
The site exposes a `SearchAction` (Doc 02 §8) per locale so search-box rich results point at the correct localized search URL.

---

## 7. Translation Validation Strategy

A multi-layered validation system guarantees completeness, correctness, and consistency across both translation planes — catching gaps **before** users see them.

### 7.1 Static (UI) Catalog Validation — CI Enforced
| Check | Rule |
|-------|------|
| **Key parity** | Every key present in **all four** locale catalogs; missing keys fail CI. |
| **No extra keys** | Locales must not contain keys absent from the source (`en`) — flags stale entries. |
| **ICU validity** | Every message parses as valid ICU; placeholders consistent across locales (same `{vars}` in en/hi/ur/ar). |
| **No empty values** | No empty strings except where explicitly allowed. |
| **Plural categories** | Pluralized messages define the categories the locale requires (e.g., Arabic zero/one/two/few/many/other). |
| **HTML/placeholder safety** | Disallowed/unbalanced tags flagged; interpolation variables not hard-coded into text. |
| **Lint script** | A CI step compares catalogs structurally and fails the build on drift. |

### 7.2 Dynamic (Content) Validation — Authoring & API
| Check | Rule |
|-------|------|
| **Required-language policy** | Configurable per entity type (e.g., EN required; UR/AR required for categories). Publish blocked if a required language is empty. |
| **Per-locale slug uniqueness** | Enforced at API; duplicate slug within a locale rejected. |
| **Slug format** | Locale-appropriate slug rules (allowed characters, transliteration for non-Latin). |
| **Completion status** | `translationStatus` computed per locale (`complete` / `partial` / `missing`) and shown in admin lists (Doc 03). |
| **Empty vs. fallback** | API distinguishes a genuine translation from a fallback-served value (`meta.isFallback`) — fallback values are never counted as "translated". |
| **Schema validation (Zod)** | Locale-object fields validated server-side (all keys are valid locales; values are strings; length limits per field). |

### 7.3 Quality / Consistency Checks (Advisory)
- **Length/overflow warnings** — flag translations far longer/shorter than source (UI breakage risk, esp. German-style expansion or terse Arabic).
- **Untranslated-copy detection** — flag a target language whose value is identical to the English source (likely a forgotten translation after "copy from English").
- **Placeholder/variable consistency** in content templates (SEO patterns) across languages.
- **Script sanity** — heuristic check that the UR/AR value actually contains Perso-Arabic/Arabic script (and HI contains Devanagari), flagging obvious wrong-language paste.
- **Terminology glossary** — optional shared glossary for key Islamic terms to keep translations consistent across content.

### 7.4 Publish Gates & Workflow
- **Pre-publish checklist** in the admin: required languages present, no empty required fields, slugs valid/unique, SEO meta present per required locale.
- Gate is **policy-driven**: can be **blocking** (cannot publish until satisfied) or **warning** (publish with a tracked "translation debt" item).
- Missing/partial translations surface on the **Dashboard** (Doc 03 §3.1) and feed a "translation backlog" view for translators.

### 7.5 Runtime Safety Nets
- **Static:** missing key → English fallback → key path (dev) + telemetry event (never blank to the user).
- **Dynamic:** missing translation → fallback chain (§2.4) + optional "available in English" UI notice + editor flag.
- **Monitoring:** both planes emit telemetry for missing-translation events so gaps are observable in production, not silent.

### 7.6 Governance & Ownership
- **English is the canonical source** for both planes; other languages are derived and reviewed.
- Translation changes flow through the same review/audit mechanisms as other content (Doc 03 §7–§8).
- Adding a new locale = add to the canonical locale list (§0.3) + provide catalogs + backfill content translations; validation tooling automatically begins enforcing parity for the new locale.

---

## Appendix A — Locale Reference Table

| Property | en | hi | ur | ar |
|----------|----|----|----|----|
| Direction | LTR | LTR | RTL | RTL |
| Script | Latin | Devanagari | Nastaʿlīq | Naskh |
| Fallback | — | en | en | en |
| Plural categories | one/other | (per CLDR) | (per CLDR) | zero/one/two/few/many/other |
| Font class | sans | devanagari | nastaliq | naskh |
| Numerals (default) | Western | Western/Devanagari | Western (configurable) | Western/Arabic-Indic (configurable) |
| Letter-spacing allowed | yes | cautious | **no** | **no** |

---

## Appendix B — Fallback Resolution Algorithm

**Dynamic content field resolution (conceptual):**

```
resolve(field, requestedLocale):
    1. if field[requestedLocale] is non-empty → return it (isFallback = false)
    2. else if field['en'] is non-empty       → return en  (isFallback = true, from = 'en')
    3. else                                    → return first non-empty locale (isFallback = true)
    4. if none                                 → return null + flag "translation missing"
```

**Static message resolution (conceptual):**

```
t(key, locale):
    1. messages[locale][key]   if present → return
    2. messages['en'][key]     if present → return (log fallback)
    3. development → return key path + warn ; production → return key path + telemetry
```

---

*End of Document 04 — Multilingual System Architecture.*
