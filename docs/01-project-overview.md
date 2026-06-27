# Project Overview — Sawt al-Fikr (صوتِ فکر)

> **Document:** 01 — Project Overview & Architecture Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Solution Architecture
> **Last Updated:** 2026-06-26

---

## Table of Contents

1. [Product Overview](#1-product-overview)
2. [Business Goals](#2-business-goals)
3. [Core Features](#3-core-features)
4. [User Roles](#4-user-roles)
5. [Functional Requirements](#5-functional-requirements)
6. [Non-Functional Requirements](#6-non-functional-requirements)
7. [Security Requirements](#7-security-requirements)
8. [Scalability Considerations](#8-scalability-considerations)
9. [Project Assumptions](#9-project-assumptions)
10. [Recommended Tech Stack](#10-recommended-tech-stack)
11. [Appendix A — Sitemap & Module Map](#appendix-a--sitemap--module-map)
12. [Appendix B — Glossary](#appendix-b--glossary)

---

## 1. Product Overview

**Sawt al-Fikr** ("The Voice of Thought") is a production-ready, **multilingual Islamic content platform** that delivers authentic Islamic knowledge through articles, videos, and a community-driven question-and-answer system. The platform is built to serve a global Muslim audience across four languages — **English, Hindi, Urdu, and Arabic** — with full **Right-to-Left (RTL)** support for Urdu and Arabic.

The system is composed of three independently deployable applications:

| Component | Purpose | Primary Audience |
|-----------|---------|------------------|
| **Public Website (Frontend)** | Read, watch, search, ask, and share Islamic content | General public / readers |
| **Admin Panel** | Content authoring, moderation, translation, configuration | Editors, moderators, administrators |
| **Backend API** | Business logic, data persistence, auth, i18n, media, search | Consumed by the above two clients |

### 1.1 Vision Statement

To become a trusted, accessible, and scalable digital reference for Islamic knowledge — breaking language barriers so that authentic content reaches every reader in their own language, presented correctly in their own script and reading direction.

### 1.2 Problem Statement

Most Islamic content portals are:

- **Monolingual or poorly translated**, excluding non-Arabic/non-English speakers.
- **Weak on RTL typography**, producing broken layouts for Urdu and Arabic readers.
- **Disconnected from how content is shared today** (WhatsApp groups, channels, social media).
- **Difficult to moderate**, especially when questions and comments arrive in mixed languages.

Sawt al-Fikr addresses these gaps with a translation-first content model, RTL-native UI, integrated WhatsApp sharing/channels, and a moderation workflow where admins reply in the reader's own language.

### 1.3 High-Level Architecture

```
                 ┌──────────────────────────────────────────────┐
                 │                  END USERS                    │
                 └───────────────┬──────────────┬───────────────┘
                                 │              │
                    Public Website            Admin Panel
                   (React SPA/SSR)           (React SPA)
                          │                       │
                          │   HTTPS / REST + JWT  │
                          └───────────┬───────────┘
                                      │
                          ┌───────────▼───────────┐
                          │     Backend API        │
                          │   (Node.js / Express)  │
                          │  Auth · i18n · Search  │
                          │  Media · Moderation    │
                          └───┬───────┬───────┬────┘
                              │       │       │
                  ┌───────────▼─┐ ┌───▼────┐ ┌▼─────────────┐
                  │  Database   │ │ Cache  │ │ Object Store │
                  │ (Postgres/  │ │(Redis) │ │ (S3 / CDN)   │
                  │  MongoDB)   │ │        │ │              │
                  └─────────────┘ └────────┘ └──────────────┘
```

---

## 2. Business Goals

| # | Goal | Success Metric (Example KPI) |
|---|------|------------------------------|
| BG-1 | Reach a global, multilingual Muslim audience | Monthly active users across 4 languages; % traffic per language |
| BG-2 | Establish trust and authenticity of content | Editorial approval rate; low correction/retraction rate |
| BG-3 | Maximize content shareability | WhatsApp/social shares per article; referral traffic |
| BG-4 | Grow community engagement | Questions submitted & answered; comment volume; answer turnaround time |
| BG-5 | Enable efficient content operations | Time-to-publish; translations completed per content item |
| BG-6 | Maintain high content discoverability (SEO) | Organic search impressions/clicks; indexed multilingual pages |
| BG-7 | Operate a scalable, low-maintenance platform | Uptime ≥ 99.9%; infra cost per 1k sessions |
| BG-8 | Protect users and content integrity | Spam/abuse blocked; zero critical security incidents |

### 2.1 Strategic Outcomes

- **Inclusivity by design** — every reader served in their native language and script.
- **Distribution-first** — content engineered to travel through WhatsApp and social channels.
- **Operational leverage** — a single admin team manages multilingual content from one panel.

---

## 3. Core Features

### 3.1 Content & Publishing
- Rich-text **Articles (Mazmun)** with media embeds, headings, quotes, and references.
- **Video management** — host/embed (YouTube/Vimeo/self-hosted), with thumbnails and metadata.
- **Categories** and taxonomies for organizing all content types.
- **Media Library** for centralized images, documents, and video thumbnails.

### 3.2 Community & Engagement
- **Questions (Sawal)** — readers submit questions; admins/scholars provide answers.
- **Comments** on articles and videos with moderation queue.
- **Contact** submissions with admin inbox and reply tracking.

### 3.3 Multilingual & RTL (Flagship Capability)
- Four languages: **English, Hindi, Urdu, Arabic**.
- **RTL rendering** for Urdu and Arabic (layout, typography, mirroring).
- **Static content** (UI labels, menus) and **dynamic content** (articles, videos, Q&A) both translatable.
- **Comments and questions are multilingual**; admins **reply in the same language** as the submission.
- Per-language SEO metadata, slugs, and `hreflang` handling.

### 3.4 Sharing & Distribution
- **Social sharing** (Facebook, X/Twitter, Telegram, etc.).
- **WhatsApp share** buttons on content.
- **WhatsApp channel links** (subscribe/follow) surfaced across the site.

### 3.5 Discovery
- **Search** across articles, videos, and questions.
- **Filters** by category, language, content type, and date.
- **Category pages** as curated content hubs.

### 3.6 Administration & Operations
- **Dashboard** with content and engagement analytics.
- **Global settings**, **SEO**, **Analytics**, and **User management** modules.
- Role-based access control and moderation workflows.

---

## 4. User Roles

| Role | Description | Key Permissions |
|------|-------------|-----------------|
| **Visitor (Guest)** | Unauthenticated public reader | Read content; search/filter; share; submit questions, comments, and contact forms (subject to moderation) |
| **Registered User** *(optional/phase 2)* | Authenticated reader | All Visitor rights + saved preferences, simplified resubmission, optional profile |
| **Author / Editor** | Creates and edits content | Create/edit articles & videos; manage drafts; submit for review; manage own media |
| **Translator** | Provides per-language translations | Add/edit translations for content, comments answers, and static strings; cannot publish source content |
| **Moderator** | Reviews community input | Approve/reject/hide comments & questions; reply in submitter's language; flag/ban spam |
| **Administrator** | Manages the platform | All content modules; categories; SEO; global settings; analytics; media library |
| **Super Admin** | Highest privilege | User management & roles; system configuration; integrations; audit logs; data exports |

> **RBAC Note:** Permissions are additive and managed centrally. The principle of least privilege applies — no role receives capabilities beyond its function.

---

## 5. Functional Requirements

### 5.1 Public Website
| ID | Requirement |
|----|-------------|
| FR-PW-01 | Render **Home** with featured/latest articles, videos, and questions per active language. |
| FR-PW-02 | Provide an **About** page (translatable static content). |
| FR-PW-03 | List **Articles (Mazmun)** with pagination, filtering, and language switching. |
| FR-PW-04 | Display a **Single Article** with rich text, media, related content, comments, and share actions. |
| FR-PW-05 | List and play **Videos** with metadata and share actions. |
| FR-PW-06 | Provide **Questions (Sawal)** listing and detail with admin answers. |
| FR-PW-07 | Provide a **Contact** form that creates a submission record. |
| FR-PW-08 | Provide **Search** across articles, videos, and questions with filters. |
| FR-PW-09 | Render **Category pages** aggregating content by taxonomy. |
| FR-PW-10 | Allow users to **switch language** at any time; persist preference; reflect correct text direction (LTR/RTL). |
| FR-PW-11 | Provide **social sharing**, **WhatsApp share**, and **WhatsApp channel** links on relevant pages. |
| FR-PW-12 | Allow submission of **comments** and **questions** in any supported language. |

### 5.2 Admin Panel
| ID | Requirement |
|----|-------------|
| FR-AD-01 | **Dashboard** summarizing content counts, pending moderation, traffic, and engagement. |
| FR-AD-02 | **Categories** — full CRUD with per-language names/slugs. |
| FR-AD-03 | **Articles** — rich-text CRUD, drafts, scheduling, per-language translations, SEO fields. |
| FR-AD-04 | **Videos** — CRUD with provider/embed, thumbnails, categories, translations. |
| FR-AD-05 | **Questions** — review, answer (in submitter's language), publish/unpublish. |
| FR-AD-06 | **Comments** — moderation queue: approve/reject/hide/reply. |
| FR-AD-07 | **Contact submissions** — inbox, status tracking, reply/export. |
| FR-AD-08 | **Media Library** — upload, browse, search, reuse, delete assets. |
| FR-AD-09 | **Global settings** — site identity, languages, social/WhatsApp links, defaults. |
| FR-AD-10 | **SEO** — meta titles/descriptions, slugs, Open Graph, sitemap, `hreflang`, robots. |
| FR-AD-11 | **Analytics** — content performance, engagement, language breakdowns. |
| FR-AD-12 | **User management** — create/manage users, assign roles, deactivate. |
| FR-AD-13 | Admin UI must itself support the four languages and RTL where applicable. |

### 5.3 Cross-Cutting (i18n Engine)
| ID | Requirement |
|----|-------------|
| FR-I18N-01 | Maintain translation records for all dynamic content keyed by entity + language. |
| FR-I18N-02 | Provide graceful **fallback language** when a translation is missing. |
| FR-I18N-03 | Detect submission language (or capture it explicitly) for comments/questions. |
| FR-I18N-04 | Manage **static string catalogs** per language for UI labels. |
| FR-I18N-05 | Apply correct **text direction** and locale-aware formatting (dates, numbers). |

---

## 6. Non-Functional Requirements

| Category | Requirement |
|----------|-------------|
| **Performance** | Public pages target First Contentful Paint < 1.5s and Largest Contentful Paint < 2.5s on broadband; API p95 response < 300ms for read endpoints. |
| **Availability** | Target uptime ≥ 99.9%; graceful degradation if search/media subsystems are down. |
| **Scalability** | Horizontally scalable stateless API; CDN-served static assets and media. |
| **Reliability** | Idempotent write operations where applicable; automated backups with tested restore. |
| **Usability & Accessibility** | WCAG 2.1 AA target; full keyboard navigation; correct RTL/LTR; readable Arabic/Urdu/Devanagari typography. |
| **SEO** | Server-rendered or pre-rendered public pages; clean URLs; `hreflang`; structured data; XML sitemaps per language. |
| **Maintainability** | Modular, documented codebase; clear separation of frontend/admin/backend; linting & formatting standards. |
| **Observability** | Centralized logging, metrics, and error tracking; health-check endpoints. |
| **Internationalization** | All user-facing strings externalized; no hard-coded copy; RTL-safe components. |
| **Portability** | Containerized deployment; environment-driven configuration (12-factor). |
| **Compliance & Privacy** | Privacy policy; cookie/consent handling; data deletion on request. |
| **Browser/Device Support** | Latest two versions of major browsers; responsive mobile-first design. |

---

## 7. Security Requirements

| ID | Requirement |
|----|-------------|
| SEC-01 | **Authentication** via secure tokens (JWT with short-lived access + refresh) for admin/API; passwords hashed with a strong adaptive algorithm (bcrypt/argon2). |
| SEC-02 | **Authorization** enforced server-side via RBAC on every protected endpoint (never trust the client). |
| SEC-03 | **Transport security** — HTTPS/TLS everywhere; HSTS enabled. |
| SEC-04 | **Input validation & sanitization** on all inputs; reject/escape malicious payloads. |
| SEC-05 | **XSS protection** — sanitize rich-text/HTML (allowlist) before storage/rendering; CSP headers. |
| SEC-06 | **SQL/NoSQL injection protection** via parameterized queries / ORM-ODM safeguards. |
| SEC-07 | **CSRF protection** for cookie-based flows; same-site cookie attributes. |
| SEC-08 | **Rate limiting & throttling** on public write endpoints (comments, questions, contact, login). |
| SEC-09 | **Spam & abuse prevention** — CAPTCHA/honeypot on public forms; moderation queue before publish. |
| SEC-10 | **Secrets management** — no secrets in source; use environment/secret stores. |
| SEC-11 | **File upload security** — type/size validation, malware scanning, non-executable storage, randomized names. |
| SEC-12 | **Audit logging** of privileged admin actions (publish, delete, role change). |
| SEC-13 | **Account protection** — lockout/backoff after repeated failed logins; optional 2FA for admins. |
| SEC-14 | **Security headers** — CSP, X-Content-Type-Options, X-Frame-Options, Referrer-Policy. |
| SEC-15 | **Dependency hygiene** — automated vulnerability scanning; timely patching. |
| SEC-16 | **Data protection** — encryption at rest for sensitive data; least-privilege DB accounts; PII minimization. |

---

## 8. Scalability Considerations

### 8.1 Application Layer
- **Stateless backend** services behind a load balancer enable horizontal scaling.
- **Separation of concerns** — public site, admin, and API scale independently based on their distinct load profiles (read-heavy public vs. write/moderation admin).

### 8.2 Data Layer
- **Read replicas** for the database to absorb read-heavy public traffic.
- **Caching tier (Redis)** for hot content, translations, and configuration.
- **Pagination & indexing** strategies for large content/translation tables.

### 8.3 Content Delivery
- **CDN** for static assets, images, and video thumbnails.
- **Object storage** (S3-compatible) for media, decoupled from app servers.
- **Image optimization / responsive variants** generated on upload.

### 8.4 Search
- Dedicated **search engine** (e.g., Elasticsearch/OpenSearch/Meilisearch) for multilingual full-text search as content volume grows; database search acceptable at MVP scale.

### 8.5 Internationalization at Scale
- Translation data modeled for efficient lookup and fallback.
- Per-language pre-rendering/caching to keep multilingual pages fast and SEO-friendly.

### 8.6 Operational Scaling
- **Containerized** services (Docker) with orchestration (Kubernetes/managed PaaS) for elasticity.
- **Asynchronous jobs/queues** for heavy tasks (media processing, notifications, sitemap generation).
- **Auto-scaling policies** driven by CPU/memory/request metrics.

---

## 9. Project Assumptions

| # | Assumption |
|---|------------|
| A-1 | The four supported languages at launch are fixed: English, Hindi, Urdu, Arabic; the architecture must allow adding more later. |
| A-2 | Translations are **human-curated** by editors/translators (machine translation, if any, is a future assist, not source of truth). |
| A-3 | Videos are primarily **embedded** from third-party providers (e.g., YouTube); self-hosting is optional. |
| A-4 | A default **fallback language** (English) is used when a translation is unavailable. |
| A-5 | Public users may submit questions/comments **without mandatory registration** at MVP (subject to moderation). |
| A-6 | WhatsApp integration is via **share links and channel links**, not the WhatsApp Business API, at MVP. |
| A-7 | The platform is **content-publishing focused**; no e-commerce/payments in initial scope. |
| A-8 | Hosting is **cloud-based** with managed services available (DB, object storage, CDN). |
| A-9 | Admin panel and backend are operated by a trusted internal team. |
| A-10 | Analytics may combine in-app metrics with a third-party provider (e.g., GA4/Plausible). |

---

## 10. Recommended Tech Stack

> Selected for production-readiness, strong i18n/RTL support, SEO, and team familiarity with the JavaScript ecosystem.

### 10.1 Frontend — Public Website
| Concern | Recommendation | Rationale |
|---------|----------------|-----------|
| Framework | **Next.js (React)** | SSR/SSG/ISR for SEO + performance; first-class i18n routing. |
| Language | **TypeScript** | Type safety across a large multilingual codebase. |
| Styling | **Tailwind CSS** (with RTL plugin) or CSS-in-JS | Rapid, consistent, RTL-aware styling. |
| i18n | **next-intl** / **react-i18next** | Mature translation + RTL handling. |
| State/Data | **TanStack Query** | Caching and data-fetching for API content. |
| Rich content | Sanitized HTML renderer | Safely render server-authored rich text. |

### 10.2 Admin Panel
| Concern | Recommendation | Rationale |
|---------|----------------|-----------|
| Framework | **React (Vite SPA)** | Fast internal tool; no SEO needed. |
| UI Kit | **Ant Design** / **MUI** | Rich data tables, forms, RTL support. |
| Rich Text Editor | **TipTap** / **CKEditor 5** | Multilingual, RTL-capable WYSIWYG with sanitization. |
| Forms/Validation | **React Hook Form + Zod** | Robust admin forms. |
| i18n | **react-i18next** | Localized admin UI. |

### 10.3 Backend — API
| Concern | Recommendation | Rationale |
|---------|----------------|-----------|
| Runtime | **Node.js (LTS)** | Unified JS stack; strong ecosystem. |
| Framework | **Express.js** (or **NestJS** for structure) | Mature REST APIs; NestJS adds modular DI for scale. |
| Language | **TypeScript** | Consistency and safety. |
| Auth | **JWT + refresh tokens**, **bcrypt/argon2** | Standard, scalable stateless auth. |
| Validation | **Zod / Joi** | Centralized input validation. |
| API Style | **REST** (OpenAPI documented); GraphQL optional later | Simplicity and caching. |

### 10.4 Data, Search & Media
| Concern | Recommendation | Rationale |
|---------|----------------|-----------|
| Primary DB | **PostgreSQL** | Relational integrity, strong multilingual/JSONB support, full-text search. |
| ORM | **Prisma** (or TypeORM) | Type-safe data access and migrations. |
| Cache | **Redis** | Sessions, hot content, rate limiting. |
| Search | **Meilisearch / OpenSearch** | Fast multilingual full-text search. |
| Object Storage | **S3-compatible (AWS S3 / Cloudflare R2)** | Scalable media storage. |
| CDN | **Cloudflare / CloudFront** | Global asset delivery. |

> **Alternative:** A **MongoDB** document model is viable if content schemas are highly variable; PostgreSQL is recommended as the default for relational integrity and reporting.

### 10.5 Infrastructure & DevOps
| Concern | Recommendation |
|---------|----------------|
| Containerization | **Docker** |
| Orchestration | **Kubernetes** or managed PaaS (Render/Railway/Fly.io/ECS) |
| CI/CD | **GitHub Actions** |
| Observability | **Sentry** (errors), **Prometheus + Grafana** / managed APM (metrics), centralized logging |
| Secrets | Cloud secret manager / Vault |
| Email/Notifications | Transactional email provider (e.g., Resend/SES) for replies & alerts |

---

## Appendix A — Sitemap & Module Map

### A.1 Public Website Pages
- Home
- About
- Articles (Mazmun) → Single Article
- Videos
- Questions (Sawal)
- Contact
- Search
- Category pages

### A.2 Admin Panel Modules
- Dashboard
- Categories
- Articles
- Videos
- Questions
- Comments
- Contact submissions
- Media library
- Global settings
- SEO
- Analytics
- User management

---

## Appendix B — Glossary

| Term | Meaning |
|------|---------|
| **Mazmun (مضمون)** | Article / written content. |
| **Sawal (سوال)** | Question submitted by a user. |
| **RTL** | Right-to-Left text direction (Urdu, Arabic). |
| **LTR** | Left-to-Right text direction (English, Hindi). |
| **i18n** | Internationalization. |
| **hreflang** | HTML attribute signaling language/region variants to search engines. |
| **RBAC** | Role-Based Access Control. |
| **CDN** | Content Delivery Network. |
| **ISR/SSR/SSG** | Incremental Static Regeneration / Server-Side Rendering / Static Site Generation. |

---

*End of Document 01 — Project Overview.*
