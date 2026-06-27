# Database Schema — Sawt al-Fikr (صوتِ فکر)

> **Document:** 05 — Database Schema Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Engine:** MySQL 8+ · **ORM:** Prisma · **Schema management:** Migration-based
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Data Architecture
> **Last Updated:** 2026-06-26
> **Related:** [01 — Overview](./01-project-overview.md) · [03 — Admin Panel](./03-admin-panel.md) · [04 — Multilingual System](./04-multilingual-system.md)

---

## Table of Contents

0. [Design Conventions & Reconciliation Note](#0-design-conventions--reconciliation-note)
1. [Multilingual Relational Design](#1-multilingual-relational-design)
2. [Cross-Cutting Standards](#2-cross-cutting-standards-slug-seo-timestamps-soft-delete-audit)
3. [Table Specifications](#3-table-specifications)
   - [3.1 users](#31-users) · [3.2 roles](#32-roles) · [3.3 settings](#33-settings)
   - [3.4 categories](#34-categories) · [3.5 category_translations](#35-category_translations)
   - [3.6 articles](#36-articles) · [3.7 article_translations](#37-article_translations)
   - [3.8 videos](#38-videos) · [3.9 video_translations](#39-video_translations)
   - [3.10 questions](#310-questions) · [3.11 question_replies](#311-question_replies)
   - [3.12 comments](#312-comments) · [3.13 comment_replies](#313-comment_replies)
   - [3.14 contacts](#314-contacts) · [3.15 media](#315-media)
   - [3.16 analytics](#316-analytics) · [3.17 activity_logs](#317-activity_logs)
4. [ER Diagram & Relationships](#4-er-diagram--relationships)
5. [Cascading Rules Summary](#5-cascading-rules-summary)
6. [Indexing & Scalability Strategy](#6-indexing--scalability-strategy)
7. [Migration Strategy](#7-migration-strategy)
8. [Appendix A — Locale Enum](#appendix-a--locale-enum)

---

## 0. Design Conventions & Reconciliation Note

### 0.1 Reconciliation with Document 04
Document 04 proposed **JSONB per-field** as a default for content translation. **This document supersedes that decision for the relational data layer.** Per the database mandate, **all multilingual content is normalized into dedicated `*_translations` tables — no JSON columns for translatable content.** Rationale:

- **Per-language indexing** (slugs, titles) requires real columns, not JSON paths.
- **Partial publishing/completion** per language is cleaner with rows.
- **Referential integrity** and per-locale uniqueness are enforceable with constraints.
- **MySQL 8** relational features (CTEs, window functions, generated columns) optimize normalized queries.

> JSON is used **only** for genuinely schema-less, non-translatable, non-queried payloads (e.g., an `activity_logs.metadata` diff, `analytics` raw dimensions) — never for translatable content.

### 0.2 Engine & Type Conventions

| Concern | Standard |
|---------|----------|
| **Engine** | InnoDB (transactions, FK enforcement, row-level locking). |
| **Charset / Collation** | `utf8mb4` / `utf8mb4_unicode_ci` (full Unicode incl. Arabic, Urdu, Devanagari, emoji). Collation `utf8mb4_unicode_ci` for case-insensitive matching; `utf8mb4_bin` only where exact-byte uniqueness is needed. |
| **Primary keys** | `BIGINT UNSIGNED AUTO_INCREMENT` surrogate PK on every table (clustered, sequential, index-friendly). A `public_id CHAR(26)` (ULID) is added to externally-exposed entities for opaque, non-enumerable public references. |
| **Foreign keys** | Always `BIGINT UNSIGNED`, matching the referenced PK exactly (type + unsigned). |
| **Booleans** | `TINYINT(1)` with `DEFAULT 0/1`. |
| **Enums** | MySQL `ENUM(...)` for small, stable sets (status, locale, role type); documented allowed values. |
| **Money/precision** | Not applicable (no commerce). |
| **Text sizes** | `VARCHAR(n)` for bounded fields; `TEXT`/`MEDIUMTEXT`/`LONGTEXT` for article bodies. |
| **Timestamps** | `DATETIME(3)` (millisecond precision), stored in **UTC**. |

### 0.3 Locale Model
A fixed enum `locale ENUM('en','hi','ur','ar')` is used in every translation table (see [Appendix A](#appendix-a--locale-enum)). Adding a language = an enum migration + backfill, with no structural table changes.

---

## 1. Multilingual Relational Design

### 1.1 The Base + Translation Pattern
Every translatable entity is split into two tables:

| Table | Holds | Cardinality |
|-------|-------|-------------|
| **Base table** (`articles`) | Language-neutral data: IDs, relationships, status, flags, dates, audit, soft-delete, author. | 1 row per entity |
| **Translation table** (`article_translations`) | Language-specific data: title, slug, body, excerpt, SEO meta. | 1 row **per (entity, locale)** → up to 4 rows |

```
┌──────────────┐         1 ───── N        ┌────────────────────────┐
│   articles   │ ───────────────────────► │  article_translations  │
│  (neutral)   │   article_id (FK)        │  (one row per locale)  │
└──────────────┘                          └────────────────────────┘
                                            UNIQUE(article_id, locale)
```

### 1.2 Why Normalized (Not JSON)
- **Per-locale `UNIQUE` constraints** on slugs (`UNIQUE(locale, slug)`) — impossible to enforce cleanly in JSON.
- **Native indexing** on `title`/`slug` per language for search and lookups.
- **Translation completeness** is a simple `COUNT` of translation rows per entity.
- **Partial translations** are just "missing rows," not null-pocked JSON.
- **Integrity:** `ON DELETE CASCADE` from base → translations keeps data consistent automatically.

### 1.3 Shared Translation-Table Shape
Every `*_translations` table follows the same skeleton:

| Column | Type | Notes |
|--------|------|-------|
| `id` | BIGINT UNSIGNED PK | surrogate |
| `<parent>_id` | BIGINT UNSIGNED FK | → base table, `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | language of this row |
| ...translatable fields... | | title, slug, body, SEO, etc. |
| `created_at` / `updated_at` | DATETIME(3) | timestamps |
| **UNIQUE** | `(<parent>_id, locale)` | one translation per language per entity |
| **UNIQUE** | `(locale, slug)` | per-locale slug uniqueness (where slug exists) |

---

## 2. Cross-Cutting Standards (Slug, SEO, Timestamps, Soft Delete, Audit)

These standards apply consistently across all relevant tables.

### 2.1 Slug Strategy
- Slugs live in **translation tables** (per-language), e.g., `/ur/articles/ilm-ki-ahmiyat`.
- **Uniqueness:** `UNIQUE(locale, slug)` — the same slug may exist in different languages but not twice within one language.
- **Format:** lowercase, hyphenated; non-Latin scripts transliterated to ASCII at authoring time (Urdu/Arabic/Hindi → readable Latin slug) for URL safety and SEO.
- **Stability:** on slug change for published content, the application creates a redirect record (SEO/redirects, Doc 03) — the DB enforces uniqueness; redirect history is managed at the app layer.
- **Indexing:** every slug column is covered by its `UNIQUE(locale, slug)` index for O(log n) lookups.

### 2.2 SEO Metadata
SEO fields are **per-language**, so they live in the translation tables:

| Column | Type | Purpose |
|--------|------|---------|
| `meta_title` | VARCHAR(255) NULL | overrides default title; falls back to `title` |
| `meta_description` | VARCHAR(320) NULL | meta/OG description |
| `og_image_id` | BIGINT UNSIGNED NULL FK→media | social share image |
| `canonical_url` | VARCHAR(512) NULL | explicit canonical override |
| `seo_keywords` | VARCHAR(512) NULL | optional keyword hints |
| `schema_type` | VARCHAR(64) NULL | JSON-LD type hint (Article/VideoObject/FAQ) |

> Sitemap/`hreflang`/JSON-LD are generated at the application layer from these columns (Doc 02 §8).

### 2.3 Timestamps (every table)
| Column | Type | Default |
|--------|------|---------|
| `created_at` | DATETIME(3) NOT NULL | `CURRENT_TIMESTAMP(3)` |
| `updated_at` | DATETIME(3) NOT NULL | `CURRENT_TIMESTAMP(3) ON UPDATE CURRENT_TIMESTAMP(3)` |

### 2.4 Soft Delete (content & UGC tables)
| Column | Type | Default | Semantics |
|--------|------|---------|-----------|
| `deleted_at` | DATETIME(3) NULL | NULL | NULL = active; non-null = soft-deleted (timestamp of deletion) |
| `deleted_by` | BIGINT UNSIGNED NULL FK→users | NULL | who soft-deleted |

- All read queries filter `WHERE deleted_at IS NULL` (enforced via Prisma middleware / app-layer scope).
- **Hard delete** is Super-Admin-only (Doc 03) and bypasses the soft-delete flag.
- Soft delete is applied to: articles, videos, questions, question_replies, comments, comment_replies, contacts, categories, media. **Not** applied to append-only/system tables (activity_logs, analytics) or roles.

### 2.5 Audit Metadata (created/updated by)
Content and config tables carry authorship audit columns:

| Column | Type | Purpose |
|--------|------|---------|
| `created_by` | BIGINT UNSIGNED NULL FK→users `ON DELETE SET NULL` | creator |
| `updated_by` | BIGINT UNSIGNED NULL FK→users `ON DELETE SET NULL` | last editor |

> System-wide change history and immutable audit trail live in **`activity_logs`** (Doc 03 §7–§8); these columns capture the *current* owner/editor on the row itself.

---

## 3. Table Specifications

> Notation: **PK** primary key · **FK** foreign key · **U** unique · **IDX** index · **NN** not null.

---

### 3.1 users

**Purpose:** Admin-panel accounts (Super Admin, Admin, Editor, Moderator). Not public end-users (UGC submitters are anonymous and captured on the content rows themselves).

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID, external reference |
| `role_id` | BIGINT UNSIGNED | FK→roles(id), NN | — | `ON DELETE RESTRICT` |
| `name` | VARCHAR(150) | NN | — | |
| `email` | VARCHAR(255) | U, NN | — | login identity |
| `password_hash` | VARCHAR(255) | NN | — | argon2/bcrypt (Doc 01 SEC) |
| `status` | ENUM('active','suspended','invited') | NN | `'invited'` | |
| `language_scope` | JSON | NULL | NULL | optional list of locales the user manages (e.g., `["ur"]`); non-translatable config payload |
| `two_factor_enabled` | TINYINT(1) | NN | `0` | |
| `two_factor_secret` | VARCHAR(255) | NULL | NULL | encrypted at app layer |
| `last_login_at` | DATETIME(3) | NULL | NULL | |
| `last_login_ip` | VARBINARY(16) | NULL | NULL | IPv4/IPv6 packed |
| `created_by` | BIGINT UNSIGNED | FK→users(id) NULL | NULL | inviter; `ON DELETE SET NULL` |
| `created_at` | DATETIME(3) | NN | `CURRENT_TIMESTAMP(3)` | |
| `updated_at` | DATETIME(3) | NN | auto-update | |
| `deleted_at` | DATETIME(3) | NULL | NULL | soft delete |

**Indexes:** `U(email)`, `U(public_id)`, `IDX(role_id)`, `IDX(status)`, `IDX(deleted_at)`.
**Constraints/Cascade:** `role_id` → `RESTRICT` (cannot delete a role still assigned). Self-FK `created_by` → `SET NULL`.

---

### 3.2 roles

**Purpose:** RBAC role definitions and their permission sets (Doc 03 §4). Seeded with the four roles; permissions stored as a structured JSON capability map (config, not translatable content).

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `name` | VARCHAR(50) | U, NN | — | `super_admin`,`admin`,`editor`,`moderator` |
| `display_name` | VARCHAR(100) | NN | — | UI label |
| `description` | VARCHAR(255) | NULL | NULL | |
| `permissions` | JSON | NN | — | capability map `{module: [actions]}` (matrix from Doc 03) |
| `is_system` | TINYINT(1) | NN | `1` | system roles cannot be deleted |
| `created_at` | DATETIME(3) | NN | `CURRENT_TIMESTAMP(3)` | |
| `updated_at` | DATETIME(3) | NN | auto-update | |

**Indexes:** `U(name)`.
**Constraints:** `is_system=1` rows protected from deletion at app layer. No soft delete (small, system-managed).
**Note:** `permissions` JSON is configuration (a capability matrix), not translatable content — permitted under §0.1.

---

### 3.3 settings

**Purpose:** Global key-value site configuration (Doc 03 §3.9). Some setting *values* are localizable (e.g., site tagline, WhatsApp share templates) — handled via a per-locale value column pattern.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `group` | VARCHAR(50) | NN | `'general'` | general/localization/social/integrations/email/seo |
| `key` | VARCHAR(100) | NN | — | setting identifier |
| `locale` | ENUM('en','hi','ur','ar') | NULL | NULL | NULL = language-neutral; set = localized value |
| `value` | TEXT | NULL | NULL | scalar/serialized value |
| `value_type` | ENUM('string','number','boolean','json','url') | NN | `'string'` | parse hint |
| `is_public` | TINYINT(1) | NN | `0` | whether exposed to the public site |
| `updated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `created_at` | DATETIME(3) | NN | `CURRENT_TIMESTAMP(3)` | |
| `updated_at` | DATETIME(3) | NN | auto-update | |

**Indexes:** `U(group, key, locale)` (a key has at most one neutral row OR one row per locale), `IDX(is_public)`.
**Constraints:** uniqueness composite includes `locale` so localized settings can have 4 rows; neutral settings use `locale = NULL` (note: MySQL treats NULLs as distinct in unique indexes — app layer guarantees a single neutral row per key).

---

### 3.4 categories

**Purpose:** Language-neutral taxonomy node (Doc 03 §3.2). Names/slugs/descriptions live in `category_translations`.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `parent_id` | BIGINT UNSIGNED | FK→categories(id) NULL | NULL | self-ref for nesting; `ON DELETE RESTRICT` |
| `icon_media_id` | BIGINT UNSIGNED | FK→media NULL | NULL | `ON DELETE SET NULL` |
| `display_order` | INT UNSIGNED | NN | `0` | manual ordering |
| `status` | ENUM('active','inactive') | NN | `'active'` | |
| `created_by` / `updated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3) / BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(parent_id)`, `IDX(status)`, `IDX(display_order)`, `IDX(deleted_at)`.
**Cascade:** `parent_id` → `RESTRICT` (block deleting a category that has children; reassign first).

---

### 3.5 category_translations

**Purpose:** Per-language category name, slug, description, SEO.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `category_id` | BIGINT UNSIGNED | FK→categories(id), NN | — | `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | NN | — | |
| `name` | VARCHAR(200) | NN | — | |
| `slug` | VARCHAR(220) | NN | — | per-locale |
| `description` | VARCHAR(500) | NULL | NULL | |
| `meta_title` | VARCHAR(255) | NULL | NULL | SEO |
| `meta_description` | VARCHAR(320) | NULL | NULL | SEO |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |

**Indexes:** `U(category_id, locale)`, `U(locale, slug)`, `IDX(name)`.
**Cascade:** `category_id` → `CASCADE`.

---

### 3.6 articles

**Purpose:** Language-neutral article (Mazmun) record (Doc 03 §3.3). Content/title/SEO in `article_translations`.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `category_id` | BIGINT UNSIGNED | FK→categories NULL | NULL | `ON DELETE SET NULL` |
| `featured_image_id` | BIGINT UNSIGNED | FK→media NULL | NULL | `ON DELETE SET NULL` |
| `author_id` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `status` | ENUM('draft','in_review','published','archived') | NN | `'draft'` | workflow |
| `is_featured` | TINYINT(1) | NN | `0` | |
| `allow_comments` | TINYINT(1) | NN | `1` | |
| `view_count` | BIGINT UNSIGNED | NN | `0` | denormalized counter |
| `published_at` | DATETIME(3) | NULL | NULL | publish/schedule time |
| `created_by`/`updated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(category_id)`, `IDX(status, published_at)`, `IDX(author_id)`, `IDX(is_featured)`, `IDX(deleted_at)`.
**Cascade:** `category_id`/`featured_image_id`/`author_id` → `SET NULL` (deleting a category/image/author must not delete articles).

---

### 3.7 article_translations

**Purpose:** Per-language article title, slug, excerpt, body, SEO.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `article_id` | BIGINT UNSIGNED | FK→articles(id), NN | — | `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | NN | — | |
| `title` | VARCHAR(300) | NN | — | |
| `slug` | VARCHAR(320) | NN | — | per-locale |
| `excerpt` | VARCHAR(500) | NULL | NULL | summary |
| `body` | LONGTEXT | NULL | NULL | rich text/HTML (sanitized at app) |
| `reading_minutes` | SMALLINT UNSIGNED | NULL | NULL | computed estimate |
| `translation_status` | ENUM('complete','partial','missing') | NN | `'partial'` | per Doc 04 §7.2 |
| `meta_title` | VARCHAR(255) | NULL | NULL | SEO |
| `meta_description` | VARCHAR(320) | NULL | NULL | SEO |
| `og_image_id` | BIGINT UNSIGNED | FK→media NULL | NULL | `ON DELETE SET NULL` |
| `canonical_url` | VARCHAR(512) | NULL | NULL | SEO |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |

**Indexes:** `U(article_id, locale)`, `U(locale, slug)`, `IDX(title)`, `FULLTEXT(title, excerpt, body)` (optional MVP search; primary search via external engine, Doc 04 §6).
**Cascade:** `article_id` → `CASCADE`; `og_image_id` → `SET NULL`.

---

### 3.8 videos

**Purpose:** Language-neutral video record (Doc 03 §3.4) — source/embed info, thumbnail, flags.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `category_id` | BIGINT UNSIGNED | FK→categories NULL | NULL | `ON DELETE SET NULL` |
| `thumbnail_media_id` | BIGINT UNSIGNED | FK→media NULL | NULL | `ON DELETE SET NULL` |
| `source_type` | ENUM('youtube','vimeo','self_hosted') | NN | `'youtube'` | |
| `source_url` | VARCHAR(768) | NN | — | embed URL/ID |
| `duration_seconds` | INT UNSIGNED | NULL | NULL | |
| `status` | ENUM('draft','published','archived') | NN | `'draft'` | |
| `is_featured` | TINYINT(1) | NN | `0` | |
| `allow_comments` | TINYINT(1) | NN | `1` | |
| `view_count` | BIGINT UNSIGNED | NN | `0` | |
| `published_at` | DATETIME(3) | NULL | NULL | |
| `created_by`/`updated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(category_id)`, `IDX(status, published_at)`, `IDX(source_type)`, `IDX(is_featured)`, `IDX(deleted_at)`.
**Cascade:** category/thumbnail → `SET NULL`.

---

### 3.9 video_translations

**Purpose:** Per-language video title, slug, description, SEO.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `video_id` | BIGINT UNSIGNED | FK→videos(id), NN | — | `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | NN | — | |
| `title` | VARCHAR(300) | NN | — | |
| `slug` | VARCHAR(320) | NN | — | per-locale |
| `description` | MEDIUMTEXT | NULL | NULL | rich text |
| `translation_status` | ENUM('complete','partial','missing') | NN | `'partial'` | |
| `meta_title` | VARCHAR(255) | NULL | NULL | SEO |
| `meta_description` | VARCHAR(320) | NULL | NULL | SEO |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |

**Indexes:** `U(video_id, locale)`, `U(locale, slug)`, `IDX(title)`.
**Cascade:** `video_id` → `CASCADE`.

---

### 3.10 questions

**Purpose:** User-submitted questions (Sawal). **The question text is UGC preserved in ONE language** (Doc 04 §5) — so unlike articles, the question body is stored on the base row with a `language` column, **not** in a translations table. Editorial answers are normalized into `question_replies`.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `category_id` | BIGINT UNSIGNED | FK→categories NULL | NULL | `ON DELETE SET NULL` |
| `language` | ENUM('en','hi','ur','ar') | NN | — | submitter's language (preserved) |
| `question_text` | TEXT | NN | — | original text, verbatim |
| `submitter_name` | VARCHAR(150) | NULL | NULL | optional (anonymous allowed) |
| `submitter_email` | VARCHAR(255) | NULL | NULL | optional |
| `slug` | VARCHAR(320) | NULL | NULL | derived from question (single-language) |
| `status` | ENUM('new','assigned','answered','published','rejected') | NN | `'new'` | workflow |
| `is_public` | TINYINT(1) | NN | `0` | |
| `assigned_to` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `internal_notes` | TEXT | NULL | NULL | not public |
| `source_ip` | VARBINARY(16) | NULL | NULL | anti-abuse |
| `published_at` | DATETIME(3) | NULL | NULL | |
| `created_by`/`updated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` (admin edits) |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(status)`, `IDX(language)`, `IDX(category_id)`, `IDX(assigned_to)`, `IDX(deleted_at)`, `IDX(published_at)`.
**Cascade:** category/assigned_to → `SET NULL`.

---

### 3.11 question_replies

**Purpose:** Authoritative answer(s) to a question. Default reply is **in the submitter's language** (Doc 04 §4.5); additional language translations of an answer are **optional** rows (hence a per-reply `locale`).

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `question_id` | BIGINT UNSIGNED | FK→questions(id), NN | — | `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | NN | — | language of THIS answer |
| `answer_text` | MEDIUMTEXT | NN | — | rich text |
| `answered_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `is_primary` | TINYINT(1) | NN | `1` | the canonical answer (submitter's language) |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at` | DATETIME(3) | NULL | NULL | soft delete |

**Indexes:** `U(question_id, locale)` (one answer per language), `IDX(answered_by)`, `IDX(deleted_at)`.
**Cascade:** `question_id` → `CASCADE`; `answered_by` → `SET NULL`.

---

### 3.12 comments

**Purpose:** Public comments on articles/videos. **UGC preserved in one language** (Doc 04 §5) — `language` column, text on the row. Polymorphic target (article or video) via type+id.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `commentable_type` | ENUM('article','video') | NN | — | polymorphic target type |
| `commentable_id` | BIGINT UNSIGNED | NN | — | target id (app-enforced FK) |
| `language` | ENUM('en','hi','ur','ar') | NN | — | preserved language |
| `body` | TEXT | NN | — | original text |
| `author_name` | VARCHAR(150) | NULL | NULL | anonymous allowed |
| `author_email` | VARCHAR(255) | NULL | NULL | |
| `status` | ENUM('pending','approved','rejected','spam','hidden') | NN | `'pending'` | moderation |
| `is_reported` | TINYINT(1) | NN | `0` | |
| `report_count` | INT UNSIGNED | NN | `0` | |
| `moderated_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `moderated_at` | DATETIME(3) | NULL | NULL | |
| `source_ip` | VARBINARY(16) | NULL | NULL | anti-abuse |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(commentable_type, commentable_id)`, `IDX(status)`, `IDX(language)`, `IDX(is_reported)`, `IDX(deleted_at)`.
**Cascade:** Polymorphic target has **no DB-level FK** (MySQL can't FK to two tables); referential integrity enforced at the app layer, with cleanup on content soft-delete. `moderated_by` → `SET NULL`.

---

### 3.13 comment_replies

**Purpose:** Admin replies to comments, **in the commenter's language** (Doc 04 §5.3). Modeled as a separate table (not self-referencing `comments`) because replies are authored/moderated differently and always tied to a parent comment.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `comment_id` | BIGINT UNSIGNED | FK→comments(id), NN | — | `ON DELETE CASCADE` |
| `language` | ENUM('en','hi','ur','ar') | NN | — | reply language (defaults to parent's) |
| `body` | TEXT | NN | — | |
| `replied_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `status` | ENUM('published','hidden') | NN | `'published'` | |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at` | DATETIME(3) | NULL | NULL | soft delete |

**Indexes:** `IDX(comment_id)`, `IDX(replied_by)`, `IDX(deleted_at)`.
**Cascade:** `comment_id` → `CASCADE` (deleting a comment removes its replies); `replied_by` → `SET NULL`.

---

### 3.14 contacts

**Purpose:** Contact-form submissions (Doc 03 §3.7). UGC, single-language with `language` metadata.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `name` | VARCHAR(150) | NN | — | |
| `email` | VARCHAR(255) | NN | — | |
| `subject` | VARCHAR(255) | NULL | NULL | |
| `message` | TEXT | NN | — | |
| `language` | ENUM('en','hi','ur','ar') | NN | — | submission language |
| `status` | ENUM('new','open','in_progress','resolved','spam') | NN | `'new'` | |
| `assigned_to` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` |
| `reply_message` | TEXT | NULL | NULL | admin reply (same language) |
| `replied_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` |
| `replied_at` | DATETIME(3) | NULL | NULL | |
| `internal_notes` | TEXT | NULL | NULL | |
| `source_ip` | VARBINARY(16) | NULL | NULL | |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(status)`, `IDX(language)`, `IDX(assigned_to)`, `IDX(email)`, `IDX(deleted_at)`.
**Cascade:** assigned_to/replied_by → `SET NULL`.

---

### 3.15 media

**Purpose:** Centralized asset registry (Doc 03 §3.8). The **binary lives in object storage/CDN** (Doc 01); this table stores metadata + references. Alt text/captions are **per-language** → normalized into `media_translations`.

**`media` (base):**

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID |
| `disk` | VARCHAR(50) | NN | `'s3'` | storage driver |
| `path` | VARCHAR(768) | NN | — | object key |
| `url` | VARCHAR(1024) | NULL | NULL | CDN URL (derivable) |
| `file_name` | VARCHAR(255) | NN | — | original name |
| `mime_type` | VARCHAR(100) | NN | — | |
| `type` | ENUM('image','document','video_thumb','other') | NN | `'image'` | |
| `size_bytes` | BIGINT UNSIGNED | NN | `0` | |
| `width` / `height` | INT UNSIGNED | NULL | NULL | images |
| `folder` | VARCHAR(255) | NULL | NULL | organization |
| `checksum` | CHAR(64) | NULL | NULL | dedupe (SHA-256) |
| `uploaded_by` | BIGINT UNSIGNED | FK→users NULL | NULL | `SET NULL` |
| `created_at`/`updated_at` | DATETIME(3) | NN | defaults | |
| `deleted_at`/`deleted_by` | DATETIME(3)/BIGINT | NULL | NULL | soft delete |

**Indexes:** `U(public_id)`, `IDX(type)`, `IDX(folder)`, `IDX(uploaded_by)`, `IDX(checksum)`, `IDX(deleted_at)`.

**`media_translations` (alt/caption per language):**

| Column | Type | Key/Constraint | Notes |
|--------|------|----------------|-------|
| `id` | BIGINT UNSIGNED | PK | |
| `media_id` | BIGINT UNSIGNED | FK→media(id), NN | `ON DELETE CASCADE` |
| `locale` | ENUM('en','hi','ur','ar') | NN | |
| `alt_text` | VARCHAR(300) | NULL | accessibility/SEO |
| `caption` | VARCHAR(500) | NULL | |
| **U** | `(media_id, locale)` | | one row per language |

> **Reference integrity:** `featured_image_id`, `og_image_id`, `thumbnail_media_id`, `icon_media_id` all FK→media with `ON DELETE SET NULL` so deleting an asset never deletes the content using it (the app warns on in-use deletes per Doc 03).

---

### 3.16 analytics

**Purpose:** Aggregated engagement/traffic metrics (Doc 03 §3.11). **Append-only, no soft delete.** Designed for time-series rollups, not raw event firehose (raw events, if needed, go to an external analytics provider per Doc 01 assumptions).

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `entity_type` | ENUM('article','video','question','category','site') | NN | — | what is measured |
| `entity_id` | BIGINT UNSIGNED | NULL | NULL | NULL for site-wide |
| `locale` | ENUM('en','hi','ur','ar') | NULL | NULL | language dimension |
| `metric` | ENUM('view','share','whatsapp_share','comment','search','zero_result') | NN | — | |
| `value` | BIGINT UNSIGNED | NN | `0` | aggregated count |
| `dimensions` | JSON | NULL | NULL | extra non-queried context (referrer, device) |
| `period_date` | DATE | NN | — | day-grain bucket |
| `created_at` | DATETIME(3) | NN | `CURRENT_TIMESTAMP(3)` | |

**Indexes:** `U(entity_type, entity_id, locale, metric, period_date)` (idempotent daily upsert), `IDX(metric, period_date)`, `IDX(period_date)`.
**Constraints:** no FK (entity may be soft-deleted yet metrics retained); no soft delete. Partition-friendly by `period_date` (§6).

---

### 3.17 activity_logs

**Purpose:** Unified **append-only** record powering both the operational **activity log** and the security **audit trail** (Doc 03 §7–§8). A severity/category flag distinguishes ordinary actions from audit-grade ones; rows are never updated or deleted via the app.

| Column | Type | Key/Constraint | Default | Notes |
|--------|------|----------------|---------|-------|
| `id` | BIGINT UNSIGNED | PK, AUTO_INCREMENT | — | |
| `public_id` | CHAR(26) | U | — | ULID / correlation |
| `actor_id` | BIGINT UNSIGNED | FK→users NULL | NULL | `ON DELETE SET NULL` (keep log if user removed) |
| `actor_role` | VARCHAR(50) | NULL | NULL | role at action time (denormalized) |
| `action` | VARCHAR(100) | NN | — | e.g., `article.publish`, `role.change` |
| `category` | ENUM('content','moderation','auth','settings','user','security','system') | NN | `'content'` | |
| `is_audit` | TINYINT(1) | NN | `0` | 1 = security-grade audit trail entry |
| `entity_type` | VARCHAR(50) | NULL | NULL | target type |
| `entity_id` | BIGINT UNSIGNED | NULL | NULL | target id |
| `locale` | ENUM('en','hi','ur','ar') | NULL | NULL | affected language, if any |
| `description` | VARCHAR(512) | NULL | NULL | human-readable summary |
| `metadata` | JSON | NULL | NULL | before/after diff, reason, correlation (non-translatable payload) |
| `ip_address` | VARBINARY(16) | NULL | NULL | |
| `user_agent` | VARCHAR(512) | NULL | NULL | |
| `created_at` | DATETIME(3) | NN | `CURRENT_TIMESTAMP(3)` | immutable timestamp |

**Indexes:** `U(public_id)`, `IDX(actor_id)`, `IDX(entity_type, entity_id)`, `IDX(category)`, `IDX(is_audit)`, `IDX(created_at)`.
**Constraints:** **append-only** — no `updated_at`, no `deleted_at`; UPDATE/DELETE blocked at the app layer (and ideally via a restricted DB grant). `actor_id` → `SET NULL` so deleting a user never erases their history. Partition-friendly by `created_at` (§6). Audit-grade rows (`is_audit=1`) are the immutable trail of Doc 03 §8.

---

## 4. ER Diagram & Relationships

### 4.1 Textual ER Diagram

```
                          ┌───────────┐
                          │   roles   │
                          └─────┬─────┘
                                │ 1
                                │            (role_id, RESTRICT)
                                │ N
                          ┌─────▼─────┐
              created_by  │   users   │  uploaded_by / author_id /
            ┌────────────►│           │◄──── moderated_by / assigned_by ...
            │             └─────┬─────┘        (all SET NULL)
            │                   │
            │   ┌───────────────┼───────────────────────────────┐
            │   │ author/created_by (SET NULL)                   │
            │   ▼                                                ▼
      ┌───────────┐  1     N  ┌──────────────────────┐    ┌───────────┐
      │ categories│──────────►│ category_translations│    │   media   │
      │           │ CASCADE   └──────────────────────┘    │           │
      │  (parent  │                                        └─────┬─────┘
      │  self-FK  │◄─ parent_id (RESTRICT)                       │ 1
      │  RESTRICT)│                                              │ N
      └─────┬─────┘                                       ┌──────▼───────────┐
            │ 1 (category_id, SET NULL)                   │ media_translations│
   ┌────────┼────────────┬───────────────┐               └──────────────────┘
   │ N      │ N          │ N              │
┌──▼─────┐ ┌▼────────┐ ┌─▼──────────┐  (featured_image_id / og_image_id /
│articles│ │ videos  │ │ questions  │   thumbnail_media_id / icon_media_id
└──┬─────┘ └──┬──────┘ └──┬─────────┘   → media, all SET NULL)
   │1         │1          │1
   │N CASCADE │N CASCADE  │N CASCADE
┌──▼─────────┐┌▼───────────┐┌▼──────────────┐
│article_    ││video_      ││question_      │
│translations││translations││replies        │
└────────────┘└────────────┘└───────────────┘

   articles/videos ──(polymorphic: commentable_type+id, app-enforced)──┐
                                                                       ▼
                                                                ┌───────────┐
                                                                │ comments  │
                                                                └─────┬─────┘
                                                                      │1
                                                                      │N CASCADE
                                                                ┌─────▼────────┐
                                                                │comment_replies│
                                                                └──────────────┘

  ┌──────────┐   ┌──────────┐   ┌──────────────┐   ┌──────────┐
  │ contacts │   │ settings │   │ activity_logs│   │analytics │
  └──────────┘   └──────────┘   └──────────────┘   └──────────┘
   (UGC,          (KV config,    (append-only,      (append-only,
    SET NULL)      per-locale)    actor SET NULL)    no FK)
```

### 4.2 Relationship Catalog

| Relationship | Type | FK | On Delete |
|--------------|------|----|-----------| 
| roles → users | 1:N | users.role_id | RESTRICT |
| users → users | 1:N (self) | users.created_by | SET NULL |
| categories → categories | 1:N (self, nesting) | categories.parent_id | RESTRICT |
| categories → category_translations | 1:N | category_translations.category_id | CASCADE |
| categories → articles / videos / questions | 1:N | *.category_id | SET NULL |
| articles → article_translations | 1:N | article_translations.article_id | CASCADE |
| videos → video_translations | 1:N | video_translations.video_id | CASCADE |
| questions → question_replies | 1:N | question_replies.question_id | CASCADE |
| comments → comment_replies | 1:N | comment_replies.comment_id | CASCADE |
| articles/videos → comments | 1:N (polymorphic) | commentable_type + commentable_id | app-enforced (no DB FK) |
| media → {articles, videos, categories, *_translations} | 1:N | *_image_id / *_media_id | SET NULL |
| media → media_translations | 1:N | media_translations.media_id | CASCADE |
| users → content (author/creator/moderator/assignee) | 1:N | many *_by / assigned_to | SET NULL |
| users → activity_logs | 1:N | activity_logs.actor_id | SET NULL |

---

## 5. Cascading Rules Summary

| Pattern | Rule | Why |
|---------|------|-----|
| **Base → its translations** | `ON DELETE CASCADE` | A translation has no meaning without its parent; deleting the entity removes its language rows atomically. |
| **Parent → child content (category → article)** | `ON DELETE SET NULL` | Deleting a category must not destroy articles; they become uncategorized. |
| **Category nesting (parent_id)** | `ON DELETE RESTRICT` | Prevent orphaning a subtree; force explicit reassignment first. |
| **Role → user** | `ON DELETE RESTRICT` | Cannot remove a role still in use. |
| **Media → content references** | `ON DELETE SET NULL` | Deleting an asset must not delete the content; reference simply clears (app warns on in-use). |
| **User → authored/moderated rows** | `ON DELETE SET NULL` | Preserve content/history when a user is removed. |
| **User → activity_logs** | `ON DELETE SET NULL` | Never lose the audit/activity record. |
| **Comment → comment_replies / Question → replies** | `ON DELETE CASCADE` | Replies are dependent children of their thread root. |
| **Polymorphic comments** | App-enforced | MySQL cannot FK to two possible parents; integrity handled in service + cleanup jobs. |
| **Soft delete vs. cascade** | Soft delete is the *normal* path; hard delete (Super Admin) triggers the cascade rules above. | Day-to-day deletes are recoverable; cascades apply only on true hard delete. |

> **Note on soft delete + cascade:** Standard operations set `deleted_at` (no cascade fires). Cascades only execute on genuine `DELETE` statements (Super-Admin hard delete or data-retention purges), so the rules above are the *hard-delete* contract.

---

## 6. Indexing & Scalability Strategy

| Strategy | Detail |
|----------|--------|
| **Surrogate BIGINT PKs** | Sequential, narrow, clustered-index-friendly; avoid UUID PK fragmentation. Public exposure via ULID `public_id`. |
| **Covering composite indexes** | e.g., `articles(status, published_at)` serves the common "published, newest-first" listing without a filesort. |
| **Per-locale unique indexes** | `(*_id, locale)` and `(locale, slug)` make translation lookups and slug routing O(log n). |
| **Foreign-key indexes** | Every FK column is explicitly indexed (MySQL requires/benefits for join + cascade performance). |
| **Soft-delete predicate** | `IDX(deleted_at)` (or partial-style filtered queries) keep `deleted_at IS NULL` scans cheap. |
| **Append-only partitioning** | `activity_logs` and `analytics` partitioned by date range (`RANGE` on `created_at`/`period_date`) for fast pruning/archival and bounded index size. |
| **Counter denormalization** | `view_count`, `report_count` denormalized on base rows to avoid expensive aggregations; updated via atomic increments / async jobs. |
| **External search** | Heavy full-text/multilingual search delegated to Meilisearch/OpenSearch (Doc 04 §6); DB `FULLTEXT` is an MVP fallback only. |
| **Read replicas** | Read-heavy public traffic served from replicas (Doc 01 §8); writes to primary. |
| **Connection pooling** | Prisma connection pool sized per instance; consider a proxy (e.g., ProxySQL) at scale. |
| **Archival** | Old analytics/log partitions archived to cold storage on a retention schedule. |

---

## 7. Migration Strategy

| Aspect | Approach |
|--------|----------|
| **Tooling** | **Prisma Migrate** — declarative schema in `schema.prisma`; `prisma migrate dev` (local) / `prisma migrate deploy` (CI/CD). |
| **Source of truth** | The Prisma schema; migrations are generated SQL committed to version control and reviewed. |
| **Forward-only in prod** | Production uses forward migrations (`migrate deploy`); no destructive auto-resets. Rollbacks are explicit compensating migrations. |
| **Expand/contract pattern** | For breaking changes (e.g., adding a locale, renaming a column): (1) expand — add new structures, (2) backfill, (3) switch app, (4) contract — drop old. Zero-downtime. |
| **Adding a language** | ALTER the `locale` ENUM to add the value; backfill translation rows; validation tooling (Doc 04 §7) begins enforcing parity. No table restructuring. |
| **Seed data** | Roles (4 system roles), default settings, and an initial Super Admin seeded via a versioned seed script. |
| **Charset migrations** | Enforce `utf8mb4` at DB/table/column creation to avoid later conversion pain. |
| **Index changes online** | Use MySQL 8 online DDL (`ALGORITHM=INPLACE, LOCK=NONE`) where possible to add indexes without blocking writes. |
| **Data integrity in migration** | FK checks and `*_translations` backfills wrapped so no entity is left without at least a default-locale translation. |

---

## Appendix A — Locale Enum

```
locale ENUM('en','hi','ur','ar')   -- used in every *_translations table and on UGC rows
```

| Value | Language | Direction (app layer) | Fallback |
|-------|----------|------------------------|----------|
| `en` | English | LTR | — (base) |
| `hi` | Hindi | LTR | en |
| `ur` | Urdu | RTL | en |
| `ar` | Arabic | RTL | en |

> Direction and fallback are **application concerns** (Doc 04) — the DB stores only the locale code; it does not encode direction. Translation completeness is derived by counting `*_translations` rows per entity / checking `translation_status`.

---

*End of Document 05 — Database Schema.*
