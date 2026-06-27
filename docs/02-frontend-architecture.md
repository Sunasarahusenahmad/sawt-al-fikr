# Frontend Architecture — Sawt al-Fikr (صوتِ فکر)

> **Document:** 02 — Frontend Architecture Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Component:** Public Website (Next.js)
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Frontend Architecture
> **Last Updated:** 2026-06-26
> **Related:** [01 — Project Overview](./01-project-overview.md)

---

## Table of Contents

1. [Recommended Stack](#1-recommended-stack)
2. [Rendering Strategy](#2-rendering-strategy)
3. [Folder Structure](#3-folder-structure)
4. [Page-wise Architecture](#4-page-wise-architecture)
5. [Reusable Components](#5-reusable-components)
6. [State Management Strategy](#6-state-management-strategy)
7. [Multilingual Strategy](#7-multilingual-strategy)
8. [SEO Strategy](#8-seo-strategy)
9. [Performance Optimization](#9-performance-optimization)
10. [Error Handling](#10-error-handling)
11. [Demo Data Strategy](#11-demo-data-strategy)
12. [Appendix A — Architectural Principles](#appendix-a--architectural-principles)

---

## 1. Recommended Stack

The public website is a **multilingual, SEO-critical, RTL-capable** content platform. Every library below is chosen to serve those three pillars while keeping the codebase maintainable and the runtime fast.

| Layer | Technology | Why It Was Chosen |
|-------|-----------|-------------------|
| **Framework** | **Next.js 14 (App Router)** | App Router gives us per-route control over rendering (SSR/SSG/ISR), React Server Components, streaming, nested layouts, and a first-class file-based `[locale]` routing model — exactly what a multilingual SEO site needs. Built-in Metadata API, `next/image`, and `next/font` remove entire categories of boilerplate. |
| **UI Library** | **React 19** | Server Components, `useTransition`, the new `use()` hook, improved Suspense, and Actions reduce client JS and improve perceived performance. Pairs natively with the App Router. |
| **Language** | **TypeScript** | Type safety across a large surface of content models, translation keys, API DTOs, and props. Prevents whole classes of runtime errors and makes refactoring safe at scale. |
| **Styling** | **Tailwind CSS** (with logical properties / RTL plugin) | Utility-first styling with **logical properties** (`ms-`, `me-`, `ps-`, `pe-`) that flip automatically for RTL. No naming overhead, consistent design tokens, tiny production CSS via purging. |
| **Global State** | **Zustand** (preferred) | Minimal boilerplate, no provider hell, selector-based subscriptions (re-render only what changed), trivial persistence middleware for language/theme. Redux Toolkit is the fallback only if we need complex middleware/time-travel debugging — overkill for this app's modest global state. |
| **i18n** | **next-intl** | Purpose-built for the App Router: locale-aware routing, server + client message access, ICU message formatting (plurals/gender/dates), and clean `hreflang`/metadata integration. (`react-i18next` is a viable alternative but requires more wiring for RSC + routing.) |
| **Forms & Validation** | **React Hook Form + Zod** | RHF gives uncontrolled, performant forms (contact, comments, questions, search). Zod provides a single schema reused for client validation **and** as the source of truth for TypeScript types — and the same schemas can mirror backend contracts. |
| **Data Fetching (transport)** | **Fetch API** (server) + **Axios** (client where interceptors help) | Native `fetch` integrates with Next.js caching/revalidation on the server. Axios is used on the client for interceptor-based auth headers, error normalization, and request cancellation. |
| **Server-State Cache** | **TanStack Query** | For client-driven, frequently-changing data (search results, paginated comments, infinite lists, optimistic comment/question submission). Handles caching, retries, background refetch, and dedup — things RSC caching alone doesn't cover for interactive client flows. |
| **Animation** | **Framer Motion** | Declarative, accessible animations (page transitions, list reveals, modals). Respects `prefers-reduced-motion`. Works with RTL layouts. |
| **Tooling** | **ESLint + Prettier** | Enforced code quality and consistent formatting across the team; integrated into CI and pre-commit hooks. |

### 1.1 Division of Responsibility (Important)

To avoid overlap between Next.js caching, TanStack Query, and Zustand:

- **Server Components + `fetch` cache** → primary content (articles, videos, categories) for SEO pages.
- **TanStack Query** → interactive/client data that changes often or is user-triggered (search-as-you-type, comment pagination, submitting a question).
- **Zustand** → small, app-wide UI/preference state (language, theme, filters, settings) — *not* server data.

---

## 2. Rendering Strategy

> **Guiding principle:** SEO-critical, cacheable content is rendered on the server (SSG/ISR). Interactivity is layered on via small Client Components ("islands"). We default to **Server Components** and opt into Client Components only where interactivity is required.

### 2.1 Rendering Modes Explained

| Mode | When We Use It | Trade-off |
|------|----------------|-----------|
| **SSG** (Static Generation) | Rarely-changing pages (About). Built once at deploy. | Fastest + cheapest; stale until rebuild. |
| **ISR** (Incremental Static Regeneration) | Content that changes periodically (Home, Articles, Single Article, Videos, Questions, Category). Static speed + background revalidation. | Slight staleness window (controlled by `revalidate`). |
| **SSR** (Server-Side Rendering) | Per-request, query-dependent pages (Search). Always fresh, fully indexable HTML. | Higher server cost, no full-page CDN cache. |
| **Server Components (RSC)** | Default for all data fetching/markup. Zero client JS for static parts. | Cannot use browser-only hooks/handlers. |
| **Client Components** | Interactive islands (language switcher, share buttons, comment form, filters, search box). | Ship JS; keep them small and leaf-level. |

### 2.2 Per-Page Strategy (SEO Prioritized)

| Page | Primary Strategy | Revalidation | Rationale |
|------|------------------|--------------|-----------|
| **Home** | **ISR** | ~60–300s | Mostly featured/latest content; needs freshness without per-request cost. Fully indexable. |
| **About** | **SSG** | On deploy / `revalidate` on demand | Static editorial content. Pure speed. |
| **Articles listing** | **ISR** + client pagination | ~120s | Indexable first page (SSG/ISR); subsequent pages/filters fetched client-side via TanStack Query. |
| **Single Article** | **ISR** with `generateStaticParams` for popular slugs | ~300s | Core SEO asset. Static-fast, revalidated on edit (on-demand revalidation by tag/slug). Comments hydrate client-side. |
| **Videos** | **ISR** | ~120s | Catalog-style, periodically updated; needs Video schema in server HTML. |
| **Questions (Sawal)** | **ISR** | ~120s | Q&A content is indexable (FAQ schema); answers update periodically. |
| **Contact** | **SSG** (shell) + Client form | n/a | Static page; the form is a Client Component posting to the API. |
| **Search** | **SSR** | per-request | Query-dependent results must be fresh and reflect `?q=`; SSR yields indexable result pages and shareable URLs. |
| **Category pages** | **ISR** with `generateStaticParams` | ~120s | One static page per category/locale; revalidated as content is tagged. |

> **On-demand revalidation:** When admins publish/edit content, the backend calls a Next.js revalidation webhook (`revalidateTag` / `revalidatePath`) so ISR pages update immediately rather than waiting for the timer — best of both worlds (static speed + editorial freshness).

---

## 3. Folder Structure

App Router architecture, `src/`-based, feature-oriented. Co-locate by **feature** for domain logic and keep **shared** primitives in `components/`.

```
src/
├── app/                      # App Router: routing, layouts, rendering boundaries
│   └── [locale]/             # Locale segment drives i18n + RTL/LTR
│       ├── layout.tsx        # Root locale layout (dir, fonts, providers, header/footer)
│       ├── page.tsx          # Home
│       ├── about/page.tsx
│       ├── articles/
│       │   ├── page.tsx              # Listing
│       │   └── [slug]/page.tsx       # Single article
│       ├── videos/page.tsx
│       ├── questions/page.tsx
│       ├── contact/page.tsx
│       ├── search/page.tsx
│       ├── category/[slug]/page.tsx
│       ├── loading.tsx       # Route-level loading UI
│       ├── error.tsx         # Route-level error boundary
│       └── not-found.tsx     # 404 within locale
├── components/               # SHARED, presentational, reusable UI (no business logic)
│   ├── ui/                   # Primitives: Button, Input, Modal, Skeleton
│   ├── layout/               # Navbar, Footer, Container, RTLWrapper
│   └── shared/               # ArticleCard, VideoCard, ShareButtons, Pagination, Breadcrumb
├── features/                 # Domain modules grouped by business capability
│   ├── articles/             # components, hooks, services, types for articles
│   ├── videos/
│   ├── questions/
│   ├── comments/
│   ├── search/
│   └── contact/
├── hooks/                    # Cross-cutting reusable hooks (useMediaQuery, useDebounce, useLocale)
├── lib/                      # Framework/3rd-party setup & low-level clients (axios, query client, seo helpers)
├── services/                 # API layer: typed functions calling backend (real or mock)
├── store/                    # Zustand global store + slices
├── types/                    # Global/shared TypeScript types & DTOs
├── utils/                    # Pure helper functions (formatters, slugify, classnames)
├── i18n/                     # Locale config, messages, routing, RTL config
├── constants/                # App-wide constants (locales, routes, share targets, enums)
└── styles/                   # Tailwind base, globals, RTL utilities
```

### 3.1 Folder Purpose

| Folder | Purpose | Rule of Thumb |
|--------|---------|---------------|
| **`app/`** | Routing, layouts, and rendering boundaries only. Pages stay thin — they compose features. | "Routing + orchestration, not logic." |
| **`components/`** | Shared, **presentational** UI reused across features. No data fetching, no domain rules. | If two+ features use it and it has no domain logic → here. |
| **`features/`** | Self-contained **domain modules** (articles, videos, etc.) bundling their components, hooks, services, and types. | If it's specific to one domain → here. |
| **`hooks/`** | Generic reusable React hooks not tied to a single feature. | Domain hooks live in `features/*/hooks`. |
| **`lib/`** | Configured instances of external libraries and low-level setup (Axios instance, QueryClient, SEO builders, analytics). | "Wiring," not business logic. |
| **`services/`** | Typed API access functions (`getArticles`, `submitQuestion`). Single seam swapped between mock and real backend. | All network calls funnel through here. |
| **`store/`** | Zustand store and its slices for global app state. | UI/preference state only — never server data. |
| **`types/`** | Shared TypeScript types/DTOs/enums used app-wide. | Feature-only types live in the feature. |
| **`utils/`** | Pure, side-effect-free helpers. | Must be unit-testable in isolation. |
| **`i18n/`** | Locale list, message catalogs, routing config, RTL/dir mapping, fallback rules. | Single source of i18n truth. |
| **`constants/`** | Frozen constants and enums (locales, route paths, share channels). | No logic, just values. |
| **`styles/`** | Global CSS, Tailwind layers, RTL utilities, typography for Arabic/Urdu/Devanagari. | Design tokens centralized. |

### 3.2 Route Structure (App Router)

```
app/
└── [locale]/                 # en | hi | ur | ar
    ├── page.tsx              # /              → Home
    ├── about/                # /about
    ├── articles/             # /articles      (listing)
    │   └── [slug]/           # /articles/:slug (single)
    ├── videos/               # /videos
    ├── questions/            # /questions
    ├── contact/              # /contact
    ├── search/               # /search?q=...
    └── category/
        └── [slug]/           # /category/:slug
```

Every URL is locale-prefixed (`/en/articles`, `/ur/articles`, …). The `[locale]` layout sets `<html lang dir>` and loads the correct message catalog and fonts.

---

## 4. Page-wise Architecture

> For each page: **Components · Data Source · Rendering Type · Caching Strategy · SEO Metadata.**

### 4.1 Home
- **Components:** `HeroSection`, `FeaturedArticles`, `LatestVideos`, `PopularQuestions`, `CategoryHighlights`, `WhatsAppChannelBanner`.
- **Data Source:** `services/home.getHomeData()` → featured/latest content (server-side fetch).
- **Rendering:** **ISR** (Server Components) with small client islands (carousel, share).
- **Caching:** `revalidate: 60–300s` + on-demand revalidation tag `home`.
- **SEO:** Localized title/description via Metadata API; `WebSite` + `Organization` JSON-LD; `hreflang` for all locales; OG/Twitter cards.

### 4.2 About
- **Components:** `AboutHero`, `MissionSection`, `RichTextRenderer`.
- **Data Source:** CMS/static content via `services/pages.getPage('about')`.
- **Rendering:** **SSG** (revalidated on demand when edited).
- **Caching:** Static; on-demand revalidate on content change.
- **SEO:** Static localized metadata; `AboutPage`/`Organization` schema; canonical + `hreflang`.

### 4.3 Articles (Listing)
- **Components:** `ArticleCard`, `CategoryFilters`, `Pagination`, `Breadcrumb`, `SortControl`.
- **Data Source:** `services/articles.getArticles({locale, page, category})`. First page server-rendered; further pages/filters via **TanStack Query** on the client.
- **Rendering:** **ISR** for the indexable first page; client fetching for paginated/filtered states.
- **Caching:** ISR `revalidate: 120s`; client cache via TanStack Query keyed by filters.
- **SEO:** `CollectionPage` schema; paginated canonical/`rel=prev/next` semantics; localized metadata; breadcrumb schema.

### 4.4 Article Details (Single)
- **Components:** `ArticleHeader`, `RichTextRenderer`, `AuthorMeta`, `ShareButtons` (+WhatsApp), `RelatedArticles`, `CommentSection` (client), `Breadcrumb`.
- **Data Source:** `services/articles.getArticleBySlug(slug, locale)`; comments via TanStack Query (`getComments`).
- **Rendering:** **ISR** + `generateStaticParams` for popular slugs; comments hydrate client-side.
- **Caching:** ISR `revalidate: 300s`; on-demand revalidate by tag `article:{id}` on edit/publish.
- **SEO:** **`Article`/`NewsArticle` JSON-LD**, OG `article` type, author/published/modified times, canonical, `hreflang`, dynamic OG image.

### 4.5 Videos
- **Components:** `VideoCard`, `VideoPlayer` (client, lazy), `CategoryFilters`, `Pagination`.
- **Data Source:** `services/videos.getVideos({locale, page, category})`.
- **Rendering:** **ISR**; player loads on interaction (lazy/facade for embeds).
- **Caching:** ISR `revalidate: 120s`; TanStack Query for filtered browsing.
- **SEO:** **`VideoObject` JSON-LD** (thumbnail, duration, uploadDate, embedUrl); localized metadata; breadcrumb schema.

### 4.6 Questions (Sawal)
- **Components:** `QuestionCard`, `AnswerBlock`, `AskQuestionForm` (client), `CategoryFilters`, `Pagination`.
- **Data Source:** `services/questions.getQuestions(...)`; submission via TanStack Query mutation.
- **Rendering:** **ISR** for the Q&A list/detail; form is a Client Component.
- **Caching:** ISR `revalidate: 120s`; optimistic UI on submit.
- **SEO:** **`FAQPage`/`QAPage` JSON-LD**; localized metadata; breadcrumb schema.

### 4.7 Contact
- **Components:** `ContactForm` (RHF + Zod, client), `ContactInfo`, `MapEmbed` (optional, lazy).
- **Data Source:** Submits to `services/contact.submitContact()`.
- **Rendering:** **SSG** shell + Client form.
- **Caching:** Static shell; no caching of submissions.
- **SEO:** `ContactPage`/`Organization` schema; localized metadata.

### 4.8 Search
- **Components:** `SearchBar` (client), `SearchFilters`, `SearchResultsList`, `EmptyState`, `Pagination`.
- **Data Source:** `services/search.search({q, type, locale})`; SSR reads `?q=` and renders results; type-ahead refinements via TanStack Query.
- **Rendering:** **SSR** (per-request, indexable results).
- **Caching:** Short-lived server cache by query; client cache for refinements.
- **SEO:** Localized metadata; `noindex` for empty/spammy queries; canonical with normalized query; `SearchAction` in site schema.

### 4.9 Category
- **Components:** `CategoryHeader`, `ArticleCard`/`VideoCard` grids, `Pagination`, `Breadcrumb`.
- **Data Source:** `services/categories.getCategoryContent(slug, locale)`.
- **Rendering:** **ISR** + `generateStaticParams` per category/locale.
- **Caching:** ISR `revalidate: 120s`; on-demand revalidate by tag `category:{slug}`.
- **SEO:** `CollectionPage` schema; localized metadata; breadcrumb schema; canonical + `hreflang`.

---

## 5. Reusable Components

### 5.1 Component Architecture Principles
- **Presentational vs. Container:** shared `components/` are presentational (props in, UI out). Data lives in `features/` containers or Server Components.
- **Server-first:** components are Server Components by default; add `"use client"` only at the smallest interactive leaf.
- **RTL-aware:** all components use **logical CSS properties**; no hard-coded `left/right`.
- **Composable & typed:** explicit `Props` interfaces; variants via discriminated unions; styling via a `cn()` helper.
- **Accessible:** semantic HTML, ARIA, keyboard support, focus management.

### 5.2 Core Reusable Components

| Component | Type | Responsibility | Notes |
|-----------|------|----------------|-------|
| **Navbar** | Client (interactive) | Primary nav, language switcher, search trigger, mobile menu | Sticky; RTL-mirrored; locale-aware links. |
| **Footer** | Server | Links, WhatsApp channel links, social, legal | Mostly static; localized. |
| **LanguageSwitcher** | Client | Switch locale; preserve current path; persist choice | Updates `dir`; writes Zustand + cookie. |
| **ArticleCard** | Server | Thumbnail, title, excerpt, category, date | Reused in listing/category/home/search. |
| **VideoCard** | Server | Thumbnail, title, duration, play affordance | Lazy player on click. |
| **CommentSection** | Client | List + submit comments, pagination, language tag | TanStack Query; optimistic add; moderation-aware. |
| **ShareButtons** | Client | Social + **WhatsApp share** | Uses Web Share API where available; deep links otherwise. |
| **CategoryFilters** | Client | Filter/sort content lists | Syncs to URL params + Zustand filters slice. |
| **RTLWrapper** | Server | Applies `dir` and direction-specific layout context | Driven by locale; wraps page content. |
| **RichTextRenderer** | Server | Render sanitized rich HTML/portable text | Allowlist sanitization; typographic styles per script. |
| **Pagination** | Client/Server | Page navigation, prev/next, page size | Accessible; RTL-aware ordering. |
| **Breadcrumb** | Server | Hierarchical nav + emits breadcrumb JSON-LD | Localized labels. |
| **Skeleton/Loaders** | Server | Loading placeholders for `loading.tsx`/Suspense | CLS-safe sizing. |

---

## 6. State Management Strategy

### 6.1 Global vs. Local — Decision Matrix

| State | Scope | Lives In | Why |
|-------|-------|----------|-----|
| **Language / locale** | Global | Zustand (persisted) + URL/cookie | Affects entire app + routing + `dir`. |
| **Theme** (light/dark) | Global | Zustand (persisted) | Cross-cutting UI preference. |
| **Auth / session** *(if/when added)* | Global | Zustand (in-memory) + httpOnly cookie | Tokens stay in secure cookies; store holds derived user state only. |
| **Global settings** (site config, feature flags, social links) | Global | Zustand (hydrated from server) | Read across many components. |
| **Filters** (category/sort/search params) | Global (shareable) | Zustand + URL params | URL is source of truth for shareability; store mirrors for UI. |
| **Cached user preferences** | Global | Zustand (persisted) | Font size, last-used language, etc. |
| **Form state** | Local | React Hook Form | Ephemeral, component-scoped. |
| **Modal/dropdown/UI toggles** | Local | `useState`/`useReducer` | No need for global reach. |
| **Server data** (articles, comments) | "Server state" | TanStack Query / RSC cache | Not app state — managed by data layer. |

> **Rule:** Global store holds **UI + preferences + config**, never server data. Server data is owned by RSC caching or TanStack Query.

### 6.2 Zustand Slice Architecture

A single store composed of independent **slices**, each owning one concern, combined into a root store. Persistence middleware persists only the preference slices (language, theme, preferences); `filters` and `auth` are excluded from persistence (filters belong to URL; auth belongs to secure cookies).

```
store/
├── index.ts            # Root store: combines slices + middleware (persist, devtools)
└── slices/
    ├── localeSlice      # locale, dir, setLocale()
    ├── themeSlice       # theme, toggleTheme()
    ├── authSlice        # user, isAuthenticated, setUser(), clear()   (non-persisted)
    ├── settingsSlice    # site settings/flags (hydrated from server)
    ├── filtersSlice     # category, sort, query (mirrors URL, non-persisted)
    └── preferencesSlice # fontSize, reducedMotion, lastLocale (persisted)
```

**Slice principles:**
- Each slice exports its state + actions; selectors are used at consumption to minimize re-renders.
- Cross-slice logic stays explicit (no hidden coupling).
- Hydration from server (settings/locale) happens once in the root layout to avoid SSR/client mismatch.

---

## 7. Multilingual Strategy

**Languages:** English (`en`, LTR), Hindi (`hi`, LTR), Urdu (`ur`, RTL), Arabic (`ar`, RTL).

### 7.1 Locale-Based Routing
- The `[locale]` dynamic segment prefixes every route (`/en/...`, `/ur/...`).
- **Middleware** detects locale from URL → cookie → `Accept-Language` → default (`en`), and redirects to a locale-prefixed URL.
- `i18n/routing` defines the locale list, default locale, and prefix strategy.

### 7.2 Static Translations
- UI strings stored as message catalogs (`i18n/messages/{en,hi,ur,ar}.json`).
- Loaded per-locale; **Server Components** read messages directly (no client bundle cost); Client Components consume via the i18n provider.
- ICU formatting for plurals, dates, and numbers (locale-aware).

### 7.3 Dynamic Translations
- Backend returns content in the requested locale (translation records keyed by entity + language).
- **Fallback chain:** requested locale → default (`en`) → flagged "translation missing" for editors.
- Services pass `locale` to every content fetch; rendered content matches the URL locale.

### 7.4 RTL Switching (Urdu & Arabic)
- Root locale layout sets `<html lang={locale} dir={dir}>` where `dir = (ur|ar) ? 'rtl' : 'ltr'`.
- Styling relies on **logical properties** so layout mirrors automatically.
- Script-appropriate **typography**: Nastaliq/Naskh-style fonts for Urdu/Arabic, Devanagari for Hindi, Latin for English — loaded conditionally via `next/font` to avoid shipping all fonts to all users.
- Directional assets (icons/arrows) flip via CSS, not duplicate files.

### 7.5 Language Persistence
- Chosen locale persisted in a **cookie** (read by middleware/SSR for correct first paint) and mirrored in the **Zustand preferences slice** for UI.
- LanguageSwitcher preserves the current path when switching (`/en/articles/x` → `/ur/articles/x`).

### 7.6 SEO `hreflang` Strategy
- Each page emits `alternates.languages` for all four locales + `x-default`.
- Canonical URL per locale; sitemaps segmented per language.
- Ensures search engines serve the right language variant and avoid duplicate-content penalties.

---

## 8. SEO Strategy

> SEO is a first-class requirement. The App Router **Metadata API** + JSON-LD + per-locale routing form the backbone.

| Area | Implementation |
|------|----------------|
| **Metadata API** | `generateMetadata()` per route returns localized `title`, `description`, `alternates`, `openGraph`, `twitter`. |
| **Dynamic meta tags** | Single-article/video/category pages derive metadata from fetched content (title, excerpt, image, dates). |
| **Open Graph** | `og:title/description/image/type/locale`; `article` type with published/modified time on articles. |
| **Twitter Cards** | `summary_large_image` with dynamic OG image. |
| **Canonical URLs** | Per-locale canonical via `alternates.canonical`; normalized query params on Search. |
| **JSON-LD Schema** | Injected server-side per page type (see below). |
| **`Article` schema** | On single articles — headline, author, datePublished/Modified, image, publisher. |
| **`VideoObject` schema** | On videos — name, description, thumbnailUrl, duration, uploadDate, embedUrl. |
| **`FAQPage`/`QAPage` schema** | On Questions — question/answer pairs. |
| **`BreadcrumbList` schema** | Emitted by the Breadcrumb component on all deep pages. |
| **`WebSite` + `SearchAction`** | Site-wide, enabling search-box rich results. |
| **Sitemap generation** | `app/sitemap.ts` generates per-locale URLs from content services; segmented sitemaps for scale. |
| **`robots.txt`** | `app/robots.ts` — allow public content, disallow internal/query-spam paths, link sitemap. |
| **`hreflang`** | All locales + `x-default` on every page (see §7.6). |

> **Image SEO:** dynamic OG images per article/video via the Next.js OG image route for rich social previews.

---

## 9. Performance Optimization

Target: **excellent Core Web Vitals** (LCP < 2.5s, INP < 200ms, CLS < 0.1).

| Technique | Implementation |
|-----------|----------------|
| **Image optimization** | `next/image` with AVIF/WebP, responsive `sizes`, lazy loading below the fold, explicit dimensions (CLS-safe), CDN-served. |
| **Font optimization** | `next/font` with `display: swap`, subsetting, **conditional loading per locale** (don't ship Arabic/Devanagari fonts to English users), preconnect. |
| **Route prefetching** | `next/link` prefetches in-viewport routes for instant navigation. |
| **Code splitting** | Automatic per-route splitting; `dynamic()` for heavy client components (video player, rich editor, maps). |
| **Suspense** | Granular `<Suspense>` boundaries to stream slow sections (comments, related content) without blocking the page. |
| **Streaming** | Server streams HTML progressively (shell first, data-heavy sections after) for fast TTFB/LCP. |
| **Cache revalidation** | ISR `revalidate` + tag-based on-demand revalidation; `fetch` cache tags align with content entities. |
| **Minimize client JS** | Server Components by default; small client islands; tree-shaking via ESM. |
| **Third-party scripts** | `next/script` with `lazyOnload`/`afterInteractive`; analytics deferred. |
| **Lazy embeds** | Facade pattern for video/social embeds (load on interaction). |

---

## 10. Error Handling

A layered strategy using App Router conventions plus data-layer resilience.

| Mechanism | Scope | Behavior |
|-----------|-------|----------|
| **`error.tsx`** | Per route segment | React Error Boundary for that segment; renders a localized fallback with a **reset** action; logs to monitoring (Sentry). |
| **Global `error.tsx`** | Root | Catches unhandled rendering errors app-wide. |
| **`loading.tsx`** | Per route segment | Instant skeleton/loader during navigation and streaming. |
| **`not-found.tsx`** | Per route / via `notFound()` | Localized 404 for missing articles/categories/etc. |
| **API failure fallback** | Data layer | Services return typed results; UI shows friendly localized error states + cached/stale content where possible. |
| **Retry strategy** | TanStack Query | Exponential backoff retries for transient failures; no retry on 4xx; background refetch on reconnect/focus. |
| **Form errors** | RHF + Zod | Field-level localized validation messages; server error mapping; preserved input on failure. |
| **Empty states** | UI | Dedicated localized empty/zero-result components (search, lists). |

> **Observability:** all boundaries report to centralized error tracking with locale, route, and request context for triage.

---

## 11. Demo Data Strategy

Because the backend is not ready initially, the frontend is built against a **swappable data layer** so that switching to the real API later is a configuration change, not a rewrite.

### 11.1 Approach: Single Service Seam
All data access goes through **`services/`**. Components and pages never call `fetch`/Axios directly. This single seam can point at mock data or the real backend.

```
services/
├── articles.ts        # getArticles(), getArticleBySlug()
├── videos.ts
├── questions.ts
├── comments.ts
├── contact.ts
├── search.ts
└── http/
    ├── client.ts      # Axios/fetch instance (base URL, interceptors)
    └── mode.ts        # Reads NEXT_PUBLIC_DATA_SOURCE = 'mock' | 'api'
```

### 11.2 Mock JSON Files
- Realistic localized fixtures under `mocks/data/` (e.g., `articles.en.json`, `articles.ur.json`, …) matching the **agreed DTO/types** in `types/`.
- Cover all four locales and RTL content so layout/typography are validated early.

### 11.3 Fake Services Layer
- Each service has a **mock implementation** that reads JSON fixtures, simulates pagination/filtering/search, and adds artificial latency to mimic network behavior (so loading/Suspense states are exercised).
- A `mode.ts` switch (env var `NEXT_PUBLIC_DATA_SOURCE`) selects mock vs. real implementation behind the same typed interface.

### 11.4 Mock API Responses (optional upgrade)
- For higher fidelity, **MSW (Mock Service Worker)** can intercept network requests and return mock responses — exercising the *real* Axios/fetch + TanStack Query paths, not just function stubs. Useful for testing retries, errors, and loading states.

### 11.5 Transition Path to Real Backend
1. **Contract-first:** DTOs/types in `types/` (mirroring Zod schemas) are the agreed contract between FE and BE — mocks conform to them now.
2. **Flip the switch:** set `NEXT_PUBLIC_DATA_SOURCE=api` and configure the base URL; the real service implementations call the backend.
3. **Validate responses:** Zod-parse API responses at the service boundary to catch contract drift early.
4. **Incremental cutover:** migrate one domain at a time (e.g., articles → videos → questions); mocks remain the fallback for unfinished endpoints.
5. **Retire mocks:** once all endpoints are live, mock implementations stay only for tests/Storybook and local development.

> **Benefit:** UI, i18n, RTL, SEO, and state management are fully developed and testable **before** the backend exists, with zero throwaway integration code.

---

## Appendix A — Architectural Principles

1. **Server-first, client-where-needed** — minimize client JS; interactivity as small islands.
2. **Single data seam** — all I/O through `services/`; swappable mock ↔ real.
3. **i18n & RTL are not afterthoughts** — logical properties, per-locale fonts, locale routing baked in from day one.
4. **SEO is a feature** — server-rendered HTML, structured data, and `hreflang` on every page.
5. **Separation of state** — UI/preferences (Zustand) vs. server data (RSC/TanStack Query) vs. URL (shareable filters).
6. **Type safety end-to-end** — Zod schemas and TypeScript DTOs as the FE/BE contract.
7. **Resilience by default** — error/loading/not-found boundaries and retry strategy on every route.

---

*End of Document 02 — Frontend Architecture.*
