# REST API Specification — Sawt al-Fikr (صوتِ فکر)

> **Document:** 06 — Backend REST API Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Stack:** Node.js + Express + MongoDB (Mongoose) · JWT auth · RBAC
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Backend Architecture
> **Last Updated:** 2026-06-26
> **Related:** [01 — Overview](./01-project-overview.md) · [03 — Admin Panel](./03-admin-panel.md) · [04 — Multilingual](./04-multilingual-system.md) · [05 — DB Schema](./05-database-schema.md)

---

## ⚠️ Reconciliation Note (Read First)

Document 05 specified a **MySQL 8 + Prisma** relational schema. **This document specifies MongoDB + Mongoose**, per the current task. These are mutually exclusive persistence choices and **a final decision is required before implementation.**

- **The REST contract below is storage-agnostic** — endpoints, payloads, and validation are identical regardless of engine. Only the data layer differs.
- **MongoDB mapping note:** the normalized `*_translations` tables from Doc 05 become **embedded translation sub-documents / locale-keyed maps** in MongoDB (e.g., `title: { en, hi, ur, ar }`), which actually re-aligns with Doc 04's original object model. Per-locale slug uniqueness becomes a partial/compound index on `slug.<locale>`.
- **Recommendation:** pick **one** engine. MongoDB suits the embedded-translation document model and rapid iteration; MySQL suits strict relational integrity and per-language SQL querying. This spec proceeds on **MongoDB** as instructed.

---

## Table of Contents

0. [API Conventions](#0-api-conventions)
1. [Authentication APIs](#1-authentication-apis)
2. [User APIs](#2-user-apis)
3. [Categories APIs](#3-categories-apis)
4. [Articles APIs](#4-articles-apis)
5. [Videos APIs](#5-videos-apis)
6. [Questions APIs](#6-questions-apis)
7. [Comments APIs](#7-comments-apis)
8. [Contact APIs](#8-contact-apis)
9. [Settings APIs](#9-settings-apis)
10. [Analytics APIs](#10-analytics-apis)
11. [Upload (Media) APIs](#11-upload-media-apis)
12. [Cross-Cutting: Auth, RBAC, Rate Limiting, Pagination, Filters, Errors](#12-cross-cutting-specifications)

---

## 0. API Conventions

| Aspect | Convention |
|--------|-----------|
| **Base URL** | `https://api.sawt-al-fikr.com/api/v1` |
| **Format** | JSON only; `Content-Type: application/json` (except multipart upload). |
| **Versioning** | URI-versioned (`/api/v1`). |
| **Auth** | `Authorization: Bearer <accessToken>` (JWT). Public read endpoints need no auth. |
| **Locale** | Public reads accept `?locale=en|hi|ur|ar` (or `Accept-Language`); admin reads return all locales. |
| **IDs** | Public-facing `id` is the document's opaque id (Mongo `_id`/ULID). |
| **Timestamps** | ISO-8601 UTC (`2026-06-26T10:00:00.000Z`). |
| **Success envelope** | `{ "success": true, "data": <payload>, "meta": {…} }` |
| **Error envelope** | `{ "success": false, "error": { "code", "message", "details" } }` (see §12.6) |
| **Idempotency** | Mutations are not retried automatically; `POST` create supports optional `Idempotency-Key` header. |
| **HTTP semantics** | `200` OK, `201` Created, `204` No Content, `400/401/403/404/409/422/429/500` for errors. |

> Standard query params (`page`, `limit`, `sort`, `search`, `status`, `category`, `locale`, date filters) are defined once in [§12.4](#124-pagination) / [§12.5](#125-filtering) and referenced per endpoint.

---

## 1. Authentication APIs

> Admin/staff authentication. JWT access + refresh tokens; refresh token stored in an **httpOnly, Secure, SameSite cookie** (Doc 02 §6 / Doc 01 SEC).

### 1.1 Login
- **Method / URL:** `POST /auth/login`
- **Auth required:** No
- **Request body:**
  ```json
  { "email": "admin@example.com", "password": "••••••••" }
  ```
- **Validation:** `email` valid + required; `password` required, min 8.
- **Response `200`:**
  ```json
  {
    "success": true,
    "data": {
      "accessToken": "<jwt>",
      "user": { "id": "u_1", "name": "Admin", "email": "...", "role": "admin", "languageScope": null }
    }
  }
  ```
  (Refresh token set as httpOnly cookie.)
- **Errors:** `401 INVALID_CREDENTIALS`, `403 ACCOUNT_SUSPENDED`, `429 TOO_MANY_ATTEMPTS` (login rate-limited — §12.3), `422 VALIDATION_ERROR`.

### 1.2 Refresh Token
- **Method / URL:** `POST /auth/refresh`
- **Auth required:** Valid refresh cookie
- **Request body:** none (reads httpOnly cookie)
- **Response `200`:** `{ "data": { "accessToken": "<new jwt>" } }`
- **Errors:** `401 INVALID_REFRESH_TOKEN`, `401 REFRESH_EXPIRED`.

### 1.3 Logout
- **Method / URL:** `POST /auth/logout`
- **Auth required:** Yes
- **Response `204`** (clears refresh cookie, revokes token).

### 1.4 Current User (me)
- **Method / URL:** `GET /auth/me`
- **Auth required:** Yes
- **Response `200`:** `{ "data": { "id","name","email","role","permissions","languageScope" } }`
- **Errors:** `401 UNAUTHENTICATED`.

### 1.5 Forgot / Reset Password
- `POST /auth/forgot-password` — body `{ "email" }` → always `200` (no user enumeration). Rate-limited.
- `POST /auth/reset-password` — body `{ "token", "password" }` → `200` or `400 INVALID_OR_EXPIRED_TOKEN`; password policy enforced.

### 1.6 Two-Factor (optional, admins)
- `POST /auth/2fa/verify` — body `{ "code" }` after login challenge → `200` issues tokens; `401 INVALID_2FA_CODE`.

---

## 2. User APIs

> Admin user management (Doc 03 §3.12). **RBAC:** Super Admin full; Admin may manage non-admin roles; Editor/Moderator none.

### 2.1 List Users
- **Method / URL:** `GET /users`
- **Auth:** Yes — `users:read` (Admin+)
- **Query:** `page, limit, sort, search` (name/email), `role`, `status`.
- **Response `200`:** paginated list (§12.4) of user objects (no password hash).
- **Errors:** `401`, `403 FORBIDDEN`.

### 2.2 Get User
- **GET `/users/:id`** — Auth `users:read`. `200` user object · `404 USER_NOT_FOUND`.

### 2.3 Create / Invite User
- **Method / URL:** `POST /users`
- **Auth:** `users:create` (Super Admin; Admin for Editor/Moderator only)
- **Request body:**
  ```json
  { "name":"Editor One","email":"e1@x.com","role":"editor","languageScope":["ur"],"sendInvite":true }
  ```
- **Validation:** unique email; `role` in allowed set; Admin **cannot** assign `super_admin`/`admin`.
- **Response `201`:** created user.
- **Errors:** `409 EMAIL_EXISTS`, `403 ROLE_NOT_ALLOWED`, `422 VALIDATION_ERROR`.

### 2.4 Update User
- **PATCH `/users/:id`** — Auth `users:update`. Body: any of `name, role, status, languageScope, twoFactorEnabled`. `403` if escalating beyond caller's authority. `200` updated.

### 2.5 Suspend / Reactivate
- **PATCH `/users/:id/status`** — body `{ "status":"suspended|active" }` → `200`.

### 2.6 Delete User
- **DELETE `/users/:id`** — Auth `users:delete` (**Super Admin only**). Soft delete. `204` · `403` · `409 CANNOT_DELETE_SELF`.

### 2.7 Roles (reference)
- **GET `/roles`** — Auth `users:read`. Returns role definitions + permission matrix (Doc 03 §4). `200`.

---

## 3. Categories APIs

> Multilingual taxonomy. Public reads resolve to one locale; admin returns all locales.

### 3.1 List Categories (public)
- **GET `/categories`** — Auth: No.
- **Query:** `locale` (required-ish; defaults to `en`), `parent`, `status` (public sees active only), `page, limit, sort`.
- **Response `200`:**
  ```json
  { "data":[{ "id":"c_1","name":"Aqeedah","slug":"aqeedah","parentId":null,"order":1 }], "meta":{ "pagination":{…} } }
  ```
- **Errors:** `400 INVALID_LOCALE`.

### 3.2 Get Category by Slug (public)
- **GET `/categories/:slug?locale=ur`** — Auth: No. `200` localized category · `404 CATEGORY_NOT_FOUND`.

### 3.3 List Categories (admin, all locales)
- **GET `/admin/categories`** — Auth `categories:read`. Returns full translation objects + completion status. Filters as above + `language` (missing-translation filter).

### 3.4 Create Category
- **Method / URL:** `POST /admin/categories`
- **Auth:** `categories:create` (Editor+)
- **Request body:**
  ```json
  {
    "parentId": null,
    "order": 1,
    "status": "active",
    "iconMediaId": null,
    "translations": {
      "en": { "name":"Aqeedah","slug":"aqeedah","description":"" },
      "hi": { "name":"अक़ीदा","slug":"aqeedah-hi" },
      "ur": { "name":"عقیدہ","slug":"aqeedah-ur" },
      "ar": { "name":"العقيدة","slug":"al-aqeedah" }
    }
  }
  ```
- **Validation:** at least `en` translation required (policy, Doc 04 §7.4); slug unique per locale; valid `parentId`.
- **Response `201`:** created category (all locales).
- **Errors:** `409 SLUG_EXISTS` (`details.locale`), `422 VALIDATION_ERROR`, `400 INVALID_PARENT`.

### 3.5 Update / Reorder / Delete
- **PATCH `/admin/categories/:id`** — Auth `categories:update`. Partial translations allowed. `200`.
- **PATCH `/admin/categories/reorder`** — body `{ "items":[{"id","order"}] }` → `200`.
- **DELETE `/admin/categories/:id`** — Auth `categories:delete`. Soft delete. `409 CATEGORY_IN_USE` if it has children/content (reassign first); `204`.

---

## 4. Articles APIs

### 4.1 List Articles (public)
- **GET `/articles`** — Auth: No.
- **Query:** `locale`, `category`, `search`, `featured`, `page, limit, sort` (default `-publishedAt`), date range. Public sees `status=published` only.
- **Response `200`:** paginated localized cards:
  ```json
  {
    "data":[{
      "id":"a_1","title":"...","slug":"...","excerpt":"...",
      "category":{"id":"c_1","name":"..."},"featuredImage":{"url":"...","alt":"..."},
      "publishedAt":"2026-06-01T...","readingMinutes":6,
      "meta":{"localeResolved":"ur","isFallback":false}
    }],
    "meta":{ "pagination":{ "page":1,"limit":20,"total":134,"totalPages":7 } }
  }
  ```

### 4.2 Get Single Article (public)
- **GET `/articles/:slug?locale=ur`** — Auth: No.
- **Response `200`:** full localized article (body, SEO meta, related). Includes `meta.isFallback`.
- **Side-effect:** increments view counter (async; or via separate analytics event §10).
- **Errors:** `404 ARTICLE_NOT_FOUND`.

### 4.3 List Articles (admin)
- **GET `/admin/articles`** — Auth `articles:read`. All statuses + all locales + per-locale completion. Filters: `status, category, author, language, featured, search`, date range, pagination.

### 4.4 Get Article (admin)
- **GET `/admin/articles/:id`** — Auth `articles:read`. Full multilingual object incl. drafts. `404`.

### 4.5 Create Article
- **Method / URL:** `POST /admin/articles`
- **Auth:** `articles:create` (Editor+)
- **Request body:**
  ```json
  {
    "categoryId":"c_1","authorId":"u_3","status":"draft",
    "featuredImageId":"m_9","isFeatured":false,"allowComments":true,
    "translations":{
      "en":{"title":"...","slug":"...","excerpt":"...","body":"<p>…</p>",
            "seo":{"metaTitle":"...","metaDescription":"...","ogImageId":"m_9"}},
      "ur":{"title":"...","slug":"...","body":"…"}
    }
  }
  ```
- **Validation:** `en` required; per-locale slug unique; body sanitized (allowlist HTML, Doc 01 SEC-05); valid category/media refs.
- **Response `201`:** created article.
- **Errors:** `409 SLUG_EXISTS`, `422 VALIDATION_ERROR`, `400 INVALID_REFERENCE`.

### 4.6 Update Article
- **PATCH `/admin/articles/:id`** — Auth `articles:update`. Partial (per-locale) updates; updates `translationStatus`. `200`.

### 4.7 Workflow Actions
- **PATCH `/admin/articles/:id/status`** — body `{ "status":"in_review|published|archived","publishAt":"<ISO?>" }`
  - **Auth:** publishing requires `articles:publish` (Admin+, or Editor per policy).
  - **On publish:** triggers **on-demand revalidation webhook** + **search index sync** (Doc 02 §2 / Doc 04 §6).
  - **Errors:** `403 PUBLISH_NOT_ALLOWED`, `409 INVALID_TRANSITION`, `422 MISSING_REQUIRED_TRANSLATION` (publish gate, Doc 04 §7.4).
- **DELETE `/admin/articles/:id`** — Auth `articles:delete`. Soft delete. `204`.
- **POST `/admin/articles/:id/restore`** — Auth `articles:update`. `200`.

---

## 5. Videos APIs

> Mirror of Articles, with video source fields. Localized title/slug/description.

### 5.1 List Videos (public)
- **GET `/videos`** — Auth: No. Query: `locale, category, featured, search, page, limit, sort`. Published only. `200` paginated cards (thumbnail, title, duration, sourceType).

### 5.2 Get Video (public)
- **GET `/videos/:slug?locale=ur`** — Auth: No. `200` localized video (embed/source, description, SEO) · `404 VIDEO_NOT_FOUND`.

### 5.3 List / Get (admin)
- **GET `/admin/videos`** / **GET `/admin/videos/:id`** — Auth `videos:read`. All statuses/locales.

### 5.4 Create Video
- **POST `/admin/videos`** — Auth `videos:create`.
- **Request body:**
  ```json
  {
    "categoryId":"c_2","sourceType":"youtube","sourceUrl":"https://youtu.be/XXXX",
    "thumbnailMediaId":"m_4","durationSeconds":540,"status":"draft",
    "translations":{ "en":{"title":"...","slug":"...","description":"..."} }
  }
  ```
- **Validation:** `sourceType` in enum; `sourceUrl` valid URL/ID; `en` required; slug unique per locale.
- **Response `201`** · **Errors:** `409 SLUG_EXISTS`, `422 VALIDATION_ERROR`, `400 INVALID_SOURCE_URL`.

### 5.5 Update / Status / Delete
- **PATCH `/admin/videos/:id`** — Auth `videos:update`. `200`.
- **PATCH `/admin/videos/:id/status`** — publish/unpublish (revalidate + index sync). `200`.
- **DELETE `/admin/videos/:id`** — soft delete. `204`.

---

## 6. Questions APIs

> UGC question (single language, preserved — Doc 04 §5) + admin answers in the submitter's language.

### 6.1 Submit Question (public)
- **Method / URL:** `POST /questions`
- **Auth:** No (rate-limited + spam-protected, §12.3)
- **Request body:**
  ```json
  { "questionText":"...","language":"ur","categoryId":"c_1","submitterName":"Ali","submitterEmail":"ali@x.com" }
  ```
- **Validation:** `questionText` required (min/max length); `language` in enum (or auto-detected); optional email valid; honeypot/CAPTCHA token; size limits.
- **Response `201`:** `{ "data": { "id":"q_1","status":"new" } }` (not public until published).
- **Errors:** `422 VALIDATION_ERROR`, `429 TOO_MANY_REQUESTS`, `400 SPAM_DETECTED`.

### 6.2 List Questions (public)
- **GET `/questions`** — Auth: No. Query `locale, category, search, page, limit, sort`. Returns **published, public** Q&A only (question + primary answer).
- **GET `/questions/:slug?locale=ur`** — `200` question + answer · `404`.

### 6.3 List / Get (admin)
- **GET `/admin/questions`** — Auth `questions:read` / **Moderator** (moderation scope). Filters: `status, language, category, assignee, answered`, date range. Honors **language scope** (Doc 03).
- **GET `/admin/questions/:id`** — full record incl. internal notes.

### 6.4 Answer / Reply (admin)
- **Method / URL:** `POST /admin/questions/:id/replies`
- **Auth:** `questions:answer` (Editor/Admin) or Moderator (`moderation`)
- **Request body:**
  ```json
  { "locale":"ur", "answerText":"<p>…</p>", "isPrimary":true }
  ```
- **Validation:** `locale` defaults to question's `language`; `answerText` required + sanitized.
- **Response `201`** answer · **Errors:** `409 ANSWER_LOCALE_EXISTS`, `422`.

### 6.5 Assign / Status / Reject / Delete
- **PATCH `/admin/questions/:id/assign`** — body `{ "assignedTo":"u_5" }` → `200`.
- **PATCH `/admin/questions/:id/status`** — body `{ "status":"published|rejected","reason":"…" }`. Publish triggers revalidate+index. `403 NOT_ALLOWED`, `409 INVALID_TRANSITION`.
- **DELETE `/admin/questions/:id`** — soft delete. `204`.

---

## 7. Comments APIs

> UGC comments on articles/videos (single language preserved) + moderation + admin replies.

### 7.1 Submit Comment (public)
- **Method / URL:** `POST /comments`
- **Auth:** No (rate-limited + spam-protected)
- **Request body:**
  ```json
  { "commentableType":"article","commentableId":"a_1","language":"ur","body":"...","authorName":"Sara","authorEmail":"s@x.com" }
  ```
- **Validation:** target exists & `allowComments=true`; `language` enum; `body` length; CAPTCHA/honeypot.
- **Response `201`:** `{ "data": { "id":"cm_1","status":"pending" } }` (held for moderation, Doc 03 §6).
- **Errors:** `422 VALIDATION_ERROR`, `404 TARGET_NOT_FOUND`, `403 COMMENTS_DISABLED`, `429`.

### 7.2 List Comments (public)
- **GET `/comments?commentableType=article&commentableId=a_1&locale=ur&page=1`** — Auth: No. Returns **approved** comments (+ admin replies) for the target, paginated.

### 7.3 List Comments (admin / moderation)
- **GET `/admin/comments`** — Auth `comments:moderate` (Moderator+). Filters: `status` (pending/approved/rejected/spam/hidden), `language, commentableType, reported, search`, date range. Language scope honored. Powers the moderation queue.

### 7.4 Moderate Comment
- **PATCH `/admin/comments/:id/status`** — Auth `comments:moderate`.
- **Request body:** `{ "status":"approved|rejected|spam|hidden", "reason":"optional" }`
- **Response `200`** · **Errors:** `403`, `404 COMMENT_NOT_FOUND`.
- **Bulk:** `PATCH /admin/comments/bulk` — body `{ "ids":[…], "action":"approve|reject|spam" }` → `200` with per-item results.

### 7.5 Reply to Comment (admin)
- **POST `/admin/comments/:id/replies`** — Auth `comments:moderate`. Body `{ "language":"ur","body":"…" }` (defaults to comment's language). `201`.

### 7.6 Delete Comment
- **DELETE `/admin/comments/:id`** — Auth `comments:moderate`/`comments:delete`. Soft delete (cascades replies, Doc 05 §5). `204`.

---

## 8. Contact APIs

### 8.1 Submit Contact (public)
- **Method / URL:** `POST /contact`
- **Auth:** No (rate-limited + spam-protected)
- **Request body:**
  ```json
  { "name":"Ali","email":"ali@x.com","subject":"Query","message":"...","language":"ar" }
  ```
- **Validation:** name/email/message required; email valid; `language` enum; CAPTCHA/honeypot; length limits.
- **Response `201`:** `{ "data": { "id":"ct_1","status":"new" } }`
- **Errors:** `422 VALIDATION_ERROR`, `429 TOO_MANY_REQUESTS`, `400 SPAM_DETECTED`.

### 8.2 List Submissions (admin)
- **GET `/admin/contacts`** — Auth `contacts:moderate` (Moderator/Admin). Filters: `status, language, assignee, search`, date range, pagination.

### 8.3 Get / Reply / Update / Delete
- **GET `/admin/contacts/:id`** — `200` · `404`.
- **POST `/admin/contacts/:id/reply`** — body `{ "replyMessage":"…" }` (same language); sends email; sets `replied`. `200`.
- **PATCH `/admin/contacts/:id`** — body `{ "status","assignedTo","internalNotes","tags" }`. `200`.
- **DELETE `/admin/contacts/:id`** — soft delete. `204`.

---

## 9. Settings APIs

### 9.1 Get Public Settings
- **GET `/settings/public?locale=ur`** — Auth: No. Returns `is_public` settings (site name, social/WhatsApp links, share templates) resolved to locale. `200`.

### 9.2 Get All Settings (admin)
- **GET `/admin/settings`** — Auth `settings:read` (Super Admin; Admin limited). Optional `?group=`. Returns grouped settings incl. localized values. Secrets/API keys **masked**.

### 9.3 Update Settings
- **Method / URL:** `PATCH /admin/settings`
- **Auth:** `settings:update` (**Super Admin**)
- **Request body:**
  ```json
  { "updates":[
      { "group":"social","key":"whatsapp_channel_url","value":"https://...","locale":null },
      { "group":"general","key":"site_tagline","value":"...","locale":"ur" }
  ] }
  ```
- **Validation:** key exists / allowed; `value` matches `valueType`; URL keys valid URLs; locale in enum or null.
- **Response `200`** · **Errors:** `403 FORBIDDEN`, `422 VALIDATION_ERROR`. (Changes recorded in audit trail, Doc 03 §8.)

---

## 10. Analytics APIs

### 10.1 Record Event (public, internal)
- **Method / URL:** `POST /analytics/event`
- **Auth:** No (origin-restricted + rate-limited); used by the public site.
- **Request body:**
  ```json
  { "entityType":"article","entityId":"a_1","metric":"view","locale":"ur" }
  ```
- **Validation:** `entityType`/`metric` in enums; entity exists (best-effort). Aggregated server-side (Doc 05 §3.16).
- **Response `202`** (accepted) · **Errors:** `429`, `422`.
- **Metrics:** `view, share, whatsapp_share, comment, search, zero_result`.

### 10.2 Dashboard Summary (admin)
- **GET `/admin/analytics/summary`** — Auth `analytics:read`. Query `from, to, locale`. Returns KPI cards (content counts, pending moderation, views, engagement, language breakdown). `200`.

### 10.3 Reports (admin)
- **GET `/admin/analytics/content`** — top content by views/comments/shares. Query `from, to, type, locale, category, page, limit`.
- **GET `/admin/analytics/engagement`** — comments/shares/WhatsApp over time.
- **GET `/admin/analytics/languages`** — traffic/engagement per locale.
- **GET `/admin/analytics/search`** — top + zero-result queries.
- **GET `/admin/analytics/export?type=content&format=csv`** — Auth Admin+. `200` file stream.
- **Errors (all):** `401`, `403`, `400 INVALID_RANGE`.

---

## 11. Upload (Media) APIs

> Media binaries go to object storage/CDN; metadata persisted (Doc 05 §3.15). Alt/caption per-language.

### 11.1 Upload Media
- **Method / URL:** `POST /admin/media`
- **Auth:** `media:create` (Editor+)
- **Content-Type:** `multipart/form-data`
- **Body fields:** `file` (binary), `folder?`, `type?`, `translations?` (JSON: `{ "en":{"altText","caption"}, … }`)
- **Validation (Doc 01 SEC-11):** MIME allowlist (images/docs), **max size** (e.g., 10 MB images / 25 MB docs), dimension caps, malware scan, randomized stored name, checksum dedupe.
- **Response `201`:**
  ```json
  { "data":{ "id":"m_1","url":"https://cdn/.../x.webp","type":"image","width":1200,"height":800,"sizeBytes":84213 } }
  ```
- **Errors:** `413 FILE_TOO_LARGE`, `415 UNSUPPORTED_MEDIA_TYPE`, `422 VALIDATION_ERROR`, `400 MALWARE_DETECTED`.

### 11.2 List / Get / Update / Delete Media
- **GET `/admin/media`** — Auth `media:read`. Filters: `type, folder, search, uploader, unused`, date range, pagination (grid).
- **GET `/admin/media/:id`** — `200` asset + usage count · `404`.
- **PATCH `/admin/media/:id`** — body `{ "folder","translations":{locale:{altText,caption}} }`. `200`.
- **DELETE `/admin/media/:id`** — Auth `media:delete`. Soft delete; `409 MEDIA_IN_USE` warning unless `?force=true` (refs set null, Doc 05 §5). `204`.
- **POST `/admin/media/:id/replace`** — multipart; swaps binary, keeps id/refs. `200`.

---

## 12. Cross-Cutting Specifications

### 12.1 JWT Authentication
| Aspect | Detail |
|--------|--------|
| **Access token** | Short-lived JWT (~15 min). Carries `sub` (user id), `role`, `permissions` (or fetched), `scope` (language scope), `iat/exp`. Sent as `Authorization: Bearer`. |
| **Refresh token** | Longer-lived (~7–30 days), **httpOnly + Secure + SameSite=Strict cookie**; rotated on each refresh; server-side revocation list. |
| **Signing** | Asymmetric (RS256) recommended so the public site/API gateways can verify without the signing key. |
| **Validation** | Signature, expiry, issuer/audience checked on every protected request via middleware. |
| **Logout/Revoke** | Refresh token invalidated server-side; access tokens expire naturally (short TTL). |
| **2FA** | Optional TOTP step for admins before tokens are issued (§1.6). |

### 12.2 Role-Based Permissions (RBAC)
| Aspect | Detail |
|--------|--------|
| **Roles** | `super_admin`, `admin`, `editor`, `moderator` (Doc 03 §4). |
| **Enforcement** | `authorize(permission)` middleware on every protected route; **server-side is authoritative** (UI hints only). |
| **Permission keys** | `module:action` (e.g., `articles:publish`, `comments:moderate`, `users:delete`). Mapped from the Doc 03 matrix. |
| **Language scope** | Editors/Moderators may be restricted to locales; enforced on read filters and write validation (e.g., an Urdu moderator only acts on `language=ur`). |
| **Ownership rules** | Editors limited to own drafts where policy dictates; checked in handlers. |
| **Failure** | `403 FORBIDDEN` with `details.required` permission. |

### 12.3 Rate Limiting
| Scope | Limit (example/tunable) | Notes |
|-------|--------------------------|-------|
| **Public write (comments/questions/contact)** | e.g., 5/min, 30/hour per IP | Prevent spam (Doc 01 SEC-08); plus CAPTCHA/honeypot. |
| **Auth login / forgot-password** | e.g., 5/min, 20/hour per IP + per account | Brute-force protection; account lockout/backoff. |
| **Analytics event** | e.g., 60/min per IP | Origin-restricted. |
| **General authenticated API** | e.g., 600/min per user/token | Fair-use guard. |
| **Upload** | e.g., 30/hour per user | Abuse guard. |
| **Mechanism** | Sliding-window counters in **Redis**; `429 TOO_MANY_REQUESTS` + `Retry-After` + `X-RateLimit-*` headers. |

### 12.4 Pagination
- **Query params:** `page` (default 1), `limit` (default 20, max 100), `sort` (e.g., `-publishedAt`, `title`).
- **Response `meta.pagination`:**
  ```json
  { "page":1, "limit":20, "total":134, "totalPages":7, "hasNext":true, "hasPrev":false }
  ```
- **Large lists:** cursor pagination option (`?cursor=`) for high-volume admin tables (comments/analytics) to avoid deep-offset cost.

### 12.5 Filtering
| Param | Applies to | Example |
|-------|-----------|---------|
| `locale` | public reads | `?locale=ur` (content resolved to one language) |
| `search` | most lists | `?search=knowledge` (indexed/external search, Doc 04 §6) |
| `category` | articles/videos/questions | `?category=c_1` |
| `status` | admin lists | `?status=published` |
| `language` | admin (which translation / UGC language) | `?language=ur` |
| `featured` | articles/videos | `?featured=true` |
| `assignee` | questions/contacts | `?assignee=u_5` |
| `from` / `to` | date-bounded lists/reports | `?from=2026-01-01&to=2026-06-01` |
| `reported` | comments | `?reported=true` |

> Filters combine (AND). Invalid filter values → `400 INVALID_FILTER` with `details.field`.

### 12.6 Standard Error Responses
| HTTP | `error.code` | Meaning |
|------|--------------|---------|
| 400 | `BAD_REQUEST` / `INVALID_FILTER` / `INVALID_LOCALE` / `INVALID_REFERENCE` | Malformed request. |
| 401 | `UNAUTHENTICATED` / `INVALID_CREDENTIALS` / `INVALID_REFRESH_TOKEN` | Missing/invalid auth. |
| 403 | `FORBIDDEN` / `ROLE_NOT_ALLOWED` / `PUBLISH_NOT_ALLOWED` | Authenticated but not permitted. |
| 404 | `*_NOT_FOUND` | Resource missing. |
| 409 | `SLUG_EXISTS` / `EMAIL_EXISTS` / `INVALID_TRANSITION` / `*_IN_USE` | Conflict with current state. |
| 413 | `FILE_TOO_LARGE` | Upload exceeds limit. |
| 415 | `UNSUPPORTED_MEDIA_TYPE` | Disallowed file type. |
| 422 | `VALIDATION_ERROR` | Field validation failed (`details[]` per field). |
| 429 | `TOO_MANY_REQUESTS` | Rate limit hit (`Retry-After`). |
| 500 | `INTERNAL_ERROR` | Unhandled server error (correlation id logged). |

- **Error body shape:**
  ```json
  {
    "success": false,
    "error": {
      "code": "VALIDATION_ERROR",
      "message": "One or more fields are invalid.",
      "details": [ { "field": "translations.en.title", "issue": "required" } ],
      "correlationId": "req_01HXYZ..."
    }
  }
  ```

### 12.7 Validation Strategy
- **Schema validation** at the edge (Zod/Joi) for every request body/query before handlers (Doc 02 §1 contract parity).
- **HTML sanitization** (allowlist) for all rich-text body/answer fields (Doc 01 SEC-05).
- **Reference validation** — category/media/author ids verified to exist and be accessible.
- **Translation publish gates** — required-locale checks before `status=published` (Doc 04 §7.4) → `422 MISSING_REQUIRED_TRANSLATION`.
- **Consistent envelopes** — all responses use the success/error envelopes above.

### 12.8 Webhooks & Side Effects (publish pipeline)
On content publish/unpublish/delete the API emits, asynchronously:
1. **Frontend revalidation** — calls Next.js `revalidateTag`/`revalidatePath` (Doc 02 §2).
2. **Search index sync** — upserts/removes the entity in Meilisearch/OpenSearch (Doc 04 §6).
3. **Activity/audit log** — records the action (Doc 03 §7–§8 / Doc 05 §3.17).
4. **Notifications** — fans out to relevant roles (Doc 03 §5).

---

*End of Document 06 — REST API Specification.*
