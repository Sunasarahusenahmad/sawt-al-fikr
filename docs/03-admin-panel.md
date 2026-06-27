# Admin Panel Architecture — Sawt al-Fikr (صوتِ فکر)

> **Document:** 03 — Admin Panel Architecture Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Component:** Admin Panel (React SPA)
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Admin Platform Architecture
> **Last Updated:** 2026-06-26
> **Related:** [01 — Project Overview](./01-project-overview.md) · [02 — Frontend Architecture](./02-frontend-architecture.md)

---

## Table of Contents

1. [Overview & Design Principles](#1-overview--design-principles)
2. [Global Admin Shell](#2-global-admin-shell)
3. [Modules](#3-modules)
   - [3.1 Dashboard](#31-dashboard)
   - [3.2 Categories](#32-categories)
   - [3.3 Articles](#33-articles)
   - [3.4 Videos](#34-videos)
   - [3.5 Questions](#35-questions)
   - [3.6 Comments](#36-comments)
   - [3.7 Contact Submissions](#37-contact-submissions)
   - [3.8 Media Library](#38-media-library)
   - [3.9 Global Settings](#39-global-settings)
   - [3.10 SEO](#310-seo)
   - [3.11 Analytics](#311-analytics)
   - [3.12 User Roles](#312-user-roles)
4. [Roles & Permissions Matrix](#4-roles--permissions-matrix)
5. [Notification System](#5-notification-system)
6. [Moderation Queue](#6-moderation-queue)
7. [Activity Logs](#7-activity-logs)
8. [Audit Trail](#8-audit-trail)
9. [Appendix A — Cross-Cutting Conventions](#appendix-a--cross-cutting-conventions)

---

## 1. Overview & Design Principles

The Admin Panel is a **role-based, multilingual content operations console** for managing every aspect of the public platform. It is a separate React (Vite) SPA consuming the same backend API as the public site, secured behind authentication and RBAC.

### 1.1 Design Principles
- **Role-driven UI** — navigation, screens, and actions render conditionally based on the signed-in user's permissions; the server independently enforces them.
- **Translation-first authoring** — every content entity (articles, videos, questions, categories) is editable per language (English, Hindi, Urdu, Arabic) with RTL-aware editors for Urdu/Arabic.
- **Workflow over CRUD** — content moves through states (Draft → In Review → Published → Archived); moderation items move through a queue.
- **Consistency** — every list module shares the same shell: filters bar, bulk actions, data table, pagination, detail drawer/page.
- **Accountability** — every privileged action is logged (activity log) and security-relevant changes are immutably recorded (audit trail).
- **Safety** — destructive actions require confirmation; deletes are soft by default with restore.

### 1.2 Standard Module Anatomy
Each list-based module follows a consistent layout:

```
┌────────────────────────────────────────────────────────────┐
│  Module Title            [ + Create ]   [ Bulk Actions ▾ ]  │
├────────────────────────────────────────────────────────────┤
│  Filters:  [Search] [Status ▾] [Language ▾] [Category ▾] …  │
├────────────────────────────────────────────────────────────┤
│  ☐ | Column | Column | Column | Status | Updated | Actions  │
│  ──┼────────┼────────┼────────┼────────┼─────────┼───────── │
│  …rows…                                                     │
├────────────────────────────────────────────────────────────┤
│  Showing 1–20 of N      « 1 2 3 … »      [Rows per page ▾]   │
└────────────────────────────────────────────────────────────┘
```

---

## 2. Global Admin Shell

Shared chrome wrapping all modules:

| Element | Purpose |
|---------|---------|
| **Top bar** | Global search, language toggle (admin UI locale), notifications bell, profile menu (account, theme, logout). |
| **Sidebar** | Module navigation, filtered by role; collapsible; shows moderation/contact unread badges. |
| **Breadcrumb** | Current location and quick navigation. |
| **Content area** | The active module (list/detail/form). |
| **Detail drawer / slide-over** | Quick view/edit without leaving the list. |
| **Toast/notification region** | Action feedback and async results. |
| **Confirmation modals** | Guard destructive/irreversible actions. |

---

## 3. Modules

> For every module: **Purpose · UI Screens · Forms · Table Columns · Filters · Actions.**

---

### 3.1 Dashboard

**Purpose:** At-a-glance operational overview — content health, pending workload, engagement, and traffic — personalized to the user's role.

**UI Screens:**
- Main dashboard with KPI cards, charts, and activity feed.
- Role-aware widgets (Moderator sees moderation backlog first; Editor sees their drafts).

**Widgets / Cards:**
- KPIs: total articles, videos, questions, pending comments, unread contacts, new questions.
- Content by language breakdown (EN/HI/UR/AR).
- Engagement trend charts (views, comments, shares over time).
- Moderation queue summary (pending counts by type).
- Recent activity feed (latest publishes, edits, replies).
- Quick actions ("New Article", "Review Comments").

**Forms:** None (read-only); optional date-range / language filter controls.

**Table Columns (Recent Activity widget):** Actor · Action · Entity · Language · Timestamp.

**Filters:** Date range · Language · Content type.

**Actions:** Navigate to module · Refresh · Export summary (Admin+).

---

### 3.2 Categories

**Purpose:** Manage the taxonomy that organizes articles, videos, and questions, with per-language names and slugs.

**UI Screens:** Category list (optionally tree/nested view) · Create/Edit form · Detail drawer.

**Forms — Create/Edit Category:**
- Name *(per language: EN/HI/UR/AR)*
- Slug *(per language; auto-generated, editable)*
- Description *(per language, optional)*
- Parent category (optional, for nesting)
- Icon/thumbnail (from Media Library)
- Display order
- Status (Active/Inactive)
- SEO override (meta title/description per language, optional)

**Table Columns:** Name · Slug · Parent · Content count · Order · Status · Updated · Actions.

**Filters:** Search (name/slug) · Status · Parent · Language (which translation exists/missing).

**Actions:** Create · Edit · Activate/Deactivate · Reorder (drag) · Delete (soft, blocked/warn if in use) · Manage translations.

---

### 3.3 Articles

**Purpose:** Author, translate, and publish rich-text articles (Mazmun) — the core content type.

**UI Screens:**
- Articles list.
- Article editor (multi-tab: Content · Translations · Media · SEO · Settings).
- Preview (renders public layout per language, including RTL).
- Revision history.

**Forms — Article Editor:**
- Title *(per language)*
- Slug *(per language, auto/editable)*
- Body — **rich text editor** *(per language; RTL editing for UR/AR)*
- Excerpt/summary *(per language)*
- Featured image (Media Library)
- Category / tags
- Author / attribution
- Status (Draft / In Review / Published / Archived)
- Publish date (immediate or scheduled)
- SEO tab: meta title, description, OG image, canonical, schema toggle *(per language)*
- Settings: allow comments (on/off), featured flag, language-availability indicators.

**Table Columns:** Title · Category · Author · Languages (✓/missing per locale) · Status · Comments · Published/Updated · Actions.

**Filters:** Search · Status · Category · Language (available/missing) · Author · Date range · Featured.

**Actions:** Create · Edit · Preview · Submit for review · Approve & Publish · Unpublish · Schedule · Duplicate · Manage translations · View revisions/restore · Soft delete/restore.

---

### 3.4 Videos

**Purpose:** Manage video content — embedded (YouTube/Vimeo) or self-hosted — with localized metadata.

**UI Screens:** Videos list (grid + table toggle) · Video editor · Preview.

**Forms — Video Editor:**
- Title *(per language)*
- Slug *(per language)*
- Description *(per language, rich text)*
- Source type (YouTube / Vimeo / Self-hosted)
- Video URL / embed ID / upload reference
- Thumbnail (auto-fetched or from Media Library)
- Duration (auto/manual)
- Category / tags
- Status (Draft / Published / Archived)
- Publish/schedule date
- SEO tab *(per language; VideoObject schema fields)*
- Settings: allow comments, featured flag.

**Table Columns:** Thumbnail · Title · Source · Duration · Category · Languages · Status · Views · Updated · Actions.

**Filters:** Search · Status · Source type · Category · Language · Date range · Featured.

**Actions:** Create · Edit · Preview · Publish/Unpublish · Schedule · Manage translations · Soft delete/restore.

---

### 3.5 Questions (Sawal)

**Purpose:** Manage user-submitted questions and publish authoritative answers in the submitter's language.

**UI Screens:** Questions list · Question detail/answer screen · Public publish preview.

**Forms — Answer/Edit Question:**
- Question text (editable; original captured)
- **Detected/submitter language** (read-only, with override)
- Answer — rich text *(authored in the submitter's language; RTL-aware)*
- Category / tags
- Assigned answerer (scholar/editor)
- Status (New / Assigned / Answered / Published / Rejected)
- Visibility (public/private)
- Internal notes (not public)

**Table Columns:** Question (excerpt) · Language · Category · Submitter · Status · Assignee · Submitted · Actions.

**Filters:** Search · Status · Language · Category · Assignee · Date range · Answered/Unanswered.

**Actions:** Assign · Answer · Publish · Reject (with reason) · Reply in same language · Edit · Move to category · Soft delete/restore.

---

### 3.6 Comments

**Purpose:** Moderate user comments on articles and videos across all languages.

**UI Screens:** Comments list / moderation view · Comment thread/context view · Reply panel.

**Forms — Reply / Moderate:**
- Reply text *(in commenter's language; RTL-aware)*
- Moderation decision (Approve / Reject / Spam / Hide)
- Rejection reason (templated/custom)
- Internal note.

**Table Columns:** Comment (excerpt) · Author/email · Language · On (article/video) · Status · Flags/Reports · Submitted · Actions.

**Filters:** Search · Status (Pending/Approved/Rejected/Spam) · Language · Content type · Reported · Date range.

**Actions:** Approve · Reject · Mark spam · Hide/Unhide · Reply (same language) · Bulk approve/reject · Ban author/email · Soft delete.

---

### 3.7 Contact Submissions

**Purpose:** Manage inbound contact-form messages with status tracking and replies.

**UI Screens:** Inbox-style list · Submission detail · Reply composer.

**Forms — Reply / Update:**
- Reply message (email/internal)
- Status (New / Open / In Progress / Resolved / Spam)
- Assignee
- Internal notes / tags.

**Table Columns:** Name · Email · Subject · Language · Status · Assignee · Received · Actions.

**Filters:** Search · Status · Language · Assignee · Date range · Tag.

**Actions:** View · Reply · Assign · Change status · Mark spam · Export · Soft delete.

---

### 3.8 Media Library

**Purpose:** Centralized repository for images, thumbnails, and documents reused across content.

**UI Screens:** Media grid (thumbnails) · Upload modal/drag-drop · Asset detail panel · Picker (embedded in content forms).

**Forms — Upload / Edit Asset:**
- File upload (drag-drop, multi-file)
- Alt text *(per language — accessibility & SEO)*
- Caption/title *(per language)*
- Folder/collection
- Tags.

**Table / Grid Columns:** Preview · Filename · Type · Dimensions · Size · Used-in count · Uploaded by · Date · Actions.

**Filters:** Search · Type (image/doc/video-thumb) · Folder · Uploader · Date range · Unused.

**Actions:** Upload · Edit metadata · Replace · Copy URL · Move/organize · Delete (warn if in use) · Bulk delete.

---

### 3.9 Global Settings

**Purpose:** Configure site-wide identity, localization, integrations, and defaults.

**UI Screens:** Tabbed settings page — General · Localization · Social/WhatsApp · Integrations · Email · Advanced.

**Forms by tab:**
- **General:** site name/logo/favicon *(per language)*, tagline, default timezone, maintenance mode.
- **Localization:** enabled languages, default language, fallback language, RTL config.
- **Social/WhatsApp:** social profile links, **WhatsApp share defaults**, **WhatsApp channel links**, share message templates *(per language)*.
- **Integrations:** analytics IDs (GA4/Plausible), API keys (masked), webhook/revalidation endpoints.
- **Email:** transactional email sender, reply templates *(per language)*.
- **Advanced:** cache/revalidation controls, feature flags, data export.

**Table Columns:** N/A (settings forms). Optional "Change history" list: Setting · Old → New · Changed by · Date.

**Filters:** N/A (tabbed). Change history filterable by date/user.

**Actions:** Edit/Save (with confirmation) · Reset to default · View change history (audit-linked).

---

### 3.10 SEO

**Purpose:** Manage search-visibility configuration globally and per entity.

**UI Screens:** SEO dashboard · Per-page/template meta defaults · Sitemap & robots controls · Redirects manager.

**Forms:**
- **Global defaults:** title template, default meta description, default OG image, Twitter handle *(per language)*.
- **Template defaults:** per content type (article/video/category/question) metadata patterns.
- **Sitemap:** enable/segment per language, include/exclude rules, last-generated status, regenerate.
- **Robots.txt:** managed allow/disallow rules.
- **Redirects:** source → destination, type (301/302), status.
- **hreflang:** verify locale alternates configuration.

**Table Columns (Redirects):** Source · Destination · Type · Hits · Status · Updated · Actions.

**Filters:** Search · Type · Status · Language · Content type.

**Actions:** Edit defaults · Regenerate sitemap · Edit robots · Add/edit/delete redirect · Audit missing meta (report).

---

### 3.11 Analytics

**Purpose:** Surface content performance and engagement insights for decision-making.

**UI Screens:** Analytics overview · Content performance · Engagement · Language insights · Search insights.

**Widgets / Reports:**
- Traffic (views, sessions, sources) over time.
- Top articles/videos/questions.
- Engagement: comments, shares (incl. WhatsApp), avg. time.
- **Language breakdown** of traffic and engagement.
- Search insights: top queries, zero-result queries.
- Moderation throughput (items processed, avg. response time).

**Forms:** Filter/segment controls (date range, language, content type); report scheduling (optional).

**Table Columns (Top Content):** Title · Type · Language · Views · Comments · Shares · Avg. time · Trend.

**Filters:** Date range · Language · Content type · Category · Source.

**Actions:** Change range/segment · Drill-down · Export (CSV/PDF) · Schedule report (Admin+).

---

### 3.12 User Roles (User Management)

**Purpose:** Manage admin users, assign roles, and control access (RBAC administration).

**UI Screens:** Users list · Create/Edit user · Role/permission viewer · Invitations.

**Forms — Create/Edit User:**
- Name, email
- Role (Super Admin / Admin / Editor / Moderator)
- Language scope (optional — restrict to specific languages they manage)
- Status (Active / Suspended / Invited)
- 2FA enforcement toggle
- Temporary password / invite link.

**Table Columns:** Name · Email · Role · Language scope · Status · 2FA · Last login · Created · Actions.

**Filters:** Search · Role · Status · Language scope · Last-login range.

**Actions:** Invite · Edit · Change role · Suspend/Reactivate · Force password reset · Enforce/Reset 2FA · View activity log · Delete (Super Admin only).

> **Note:** Role *definitions* and the permission matrix are system-managed (see §4). Super Admin assigns roles; only Super Admin manages other Super Admins.

---

## 4. Roles & Permissions Matrix

### 4.1 Role Definitions

| Role | Scope |
|------|-------|
| **Super Admin** | Full control of platform, settings, integrations, users (including other admins), and audit. |
| **Admin** | Manages all content, categories, media, SEO, analytics, and moderation; cannot manage Super Admins or critical system config. |
| **Editor** | Creates/edits/translates content (articles, videos, questions, categories); submits for review/publishes per policy. |
| **Moderator** | Handles community input — comments, questions, contact submissions — and the moderation queue. |

### 4.2 Permissions Matrix

> Legend: **F** = Full (CRUD + manage) · **W** = Create/Edit (write) · **R** = Read-only · **M** = Moderate (approve/reject/reply) · **—** = No access

| Module / Capability | Super Admin | Admin | Editor | Moderator |
|---------------------|:-----------:|:-----:|:------:|:---------:|
| **Dashboard** | F | F | R (own scope) | R (moderation scope) |
| **Categories** | F | F | W | R |
| **Articles** | F | F | W (+publish per policy) | R |
| **Videos** | F | F | W | R |
| **Questions** | F | F | W (answer) | M (review/assign/answer) |
| **Comments** | F | F | R | M |
| **Contact Submissions** | F | F | — | M |
| **Media Library** | F | F | W (own uploads) | R |
| **Global Settings** | F | R (limited) | — | — |
| **SEO** | F | F | W (entity-level only) | — |
| **Analytics** | F | F | R | R (moderation metrics) |
| **User Management** | F | W (non-admin roles) | — | — |
| **Publish content** | ✓ | ✓ | Per policy | — |
| **Approve/reject moderation** | ✓ | ✓ | — | ✓ |
| **Manage roles/permissions** | ✓ | Limited (assign Editor/Moderator) | — | — |
| **Manage Super Admins** | ✓ | — | — | — |
| **Integrations & API keys** | ✓ | R (masked) | — | — |
| **View Activity Logs** | ✓ | ✓ | Own actions | Own actions |
| **View Audit Trail** | ✓ | R | — | — |
| **Soft delete / restore** | ✓ | ✓ | Own content | Comments/contacts |
| **Hard delete** | ✓ | — | — | — |
| **Export data** | ✓ | ✓ | — | Limited |

> **Enforcement:** the matrix is enforced **server-side** on every endpoint (the UI only hides/disables affordances). An optional **language scope** can further restrict Editors/Moderators to specific languages (e.g., an Urdu-only editor).

---

## 5. Notification System

**Purpose:** Keep the right people informed of events requiring attention, in-app and via email.

| Aspect | Detail |
|--------|--------|
| **Channels** | In-app (bell + toast), Email (digest/immediate), optional future push. |
| **Event types** | New comment/question/contact submission; content submitted for review; content published/scheduled; moderation decision; user invited/role changed; system/security alerts. |
| **Routing by role** | Moderators → new community items; Editors → review outcomes on their content; Admins → publishing/system events; Super Admin → security/user/role events. |
| **Targeting** | Honors **language scope** (e.g., Urdu moderator only notified of Urdu items). |
| **In-app center** | Bell with unread count; list grouped by type; mark read/all-read; deep-link to the item. |
| **Preferences** | Per-user toggles per event type and channel; digest frequency (immediate/hourly/daily). |
| **Real-time** | WebSocket/SSE for live badges; graceful fallback to polling. |
| **Deduplication** | Bundling of high-volume events (e.g., "12 new comments") to avoid noise. |

---

## 6. Moderation Queue

**Purpose:** A unified workflow for reviewing user-generated content (comments, questions, contact submissions, reported items) before it goes public.

**Workflow states:** `Pending → In Review → Approved | Rejected | Spam → (Published/Hidden)`

| Aspect | Detail |
|--------|--------|
| **Unified inbox** | Single queue aggregating comments, questions, contacts, and reported content; tabs/filters per type. |
| **Queue columns** | Type · Excerpt · Language · Target (article/video) · Reporter/flags · Submitted · Status · Assignee · Actions. |
| **Filters** | Type · Status · Language · Content type · Reported-only · Assignee · Date range · SLA breaches. |
| **Item actions** | Approve · Reject (reason) · Mark spam · Reply in submitter's language · Assign/claim · Escalate. |
| **Bulk actions** | Approve/reject/spam multiple items at once. |
| **Assignment** | Claim or auto-assign by language scope; prevents two moderators acting on the same item (locking). |
| **Context** | Side-by-side view of the item and the content it belongs to; submitter history; previous decisions. |
| **SLA tracking** | Age indicators and overdue highlighting; feeds the dashboard backlog and analytics throughput. |
| **Spam tooling** | Heuristic/AI pre-flagging, allow/block lists, ban author/email. |
| **Audit linkage** | Every decision recorded in activity log; rejections/bans recorded in audit trail. |

---

## 7. Activity Logs

**Purpose:** A chronological record of **operational actions** for transparency, debugging, and accountability (the "who did what, when").

| Aspect | Detail |
|--------|--------|
| **Captured events** | Content create/edit/publish/unpublish/delete/restore; moderation decisions; replies; settings changes; logins/logouts; media uploads/deletes; user/role changes. |
| **Fields** | Actor (user + role) · Action · Entity type & ID · Language · Before/after summary (where relevant) · Source IP · User agent · Timestamp. |
| **UI** | Searchable, filterable log viewer; per-entity "History" tab (e.g., an article's activity); per-user activity view. |
| **Filters** | User · Role · Action type · Entity type · Language · Date range · IP. |
| **Access** | Super Admin & Admin see all; Editors/Moderators see their own actions. |
| **Retention** | Configurable retention window; exportable (CSV) for Admin+. |
| **Nature** | Operational and broad; used for day-to-day visibility and troubleshooting. |

---

## 8. Audit Trail

**Purpose:** An **immutable, security-grade** record of sensitive and compliance-relevant changes — stronger guarantees than general activity logs.

| Aspect | Detail |
|--------|--------|
| **Scope (high-sensitivity)** | Role/permission changes; user creation/suspension/deletion; access to integrations/API keys; global/security settings changes; data exports; failed-login/lockout events; hard deletes; audit-config changes. |
| **Immutability** | Append-only, tamper-evident records (no edit/delete via UI); separated from operational logs; integrity protected (hash-chaining/signing). |
| **Fields** | Actor · Action · Target subject · Old value → New value · Justification/reason (where required) · Correlation ID · IP/device · Precise timestamp (UTC). |
| **Access** | **Super Admin only** for full trail; Admin read-only subset; never editable by anyone via the app. |
| **Use cases** | Security investigations, compliance/privacy audits, incident forensics, accountability for privileged actions. |
| **Retention & export** | Long-term retention per policy; secure export with access itself audited. |
| **Difference from activity log** | Activity log = broad operational visibility (mutable retention). Audit trail = narrow, sensitive, **immutable**, forensic. |

---

## Appendix A — Cross-Cutting Conventions

| Convention | Standard |
|------------|----------|
| **Soft delete** | Default for content/community data; restorable; hard delete is Super-Admin-only and audited. |
| **Confirmations** | Required for delete, publish, unpublish, role change, settings save, bulk destructive actions. |
| **Translations indicator** | Every content list shows per-locale availability (EN/HI/UR/AR ✓/missing). |
| **RTL editing** | Rich-text editors switch direction for Urdu/Arabic; preview matches public RTL rendering. |
| **Optimistic UI + rollback** | Fast feedback on actions, with rollback on server rejection. |
| **Server-side enforcement** | All permissions, validation, and state transitions enforced by the API; UI is a convenience layer. |
| **Pagination & bulk** | Consistent server-side pagination, sorting, and bulk actions across all list modules. |
| **Empty/error states** | Standardized localized empty, loading, and error components. |

---

*End of Document 03 — Admin Panel Architecture.*
