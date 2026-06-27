# Development Roadmap — Sawt al-Fikr (صوتِ فکر)

> **Document:** 08 — Development Roadmap & Sprint Plan
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Engineering Project Management
> **Last Updated:** 2026-06-26
> **Related:** [01](./01-project-overview.md) · [02](./02-frontend-architecture.md) · [03](./03-admin-panel.md) · [04](./04-multilingual-system.md) · [05](./05-database-schema.md) · [06](./06-api-spec.md) · [07](./07-ui-design-system.md)

---

## Table of Contents

0. [Roadmap Overview & Assumptions](#0-roadmap-overview--assumptions)
1. [Phase 1 — Planning](#phase-1--planning)
2. [Phase 2 — Frontend UI with Demo Data](#phase-2--frontend-ui-with-demo-data)
3. [Phase 3 — Admin UI with Demo Data](#phase-3--admin-ui-with-demo-data)
4. [Phase 4 — Backend](#phase-4--backend)
5. [Phase 5 — Database Integration](#phase-5--database-integration)
6. [Phase 6 — Authentication](#phase-6--authentication)
7. [Phase 7 — Testing](#phase-7--testing)
8. [Phase 8 — Deployment](#phase-8--deployment)
9. [Sprint Plan](#9-sprint-plan)
10. [Cross-Phase Risk Register](#10-cross-phase-risk-register)
11. [Milestones & Definition of Done](#11-milestones--definition-of-done)

---

## 0. Roadmap Overview & Assumptions

### 0.1 Phase Map & Effort Summary

| Phase | Name | Est. Effort | Calendar (2-wk sprints) | Depends on |
|-------|------|-------------|--------------------------|------------|
| 1 | Planning | ~1–1.5 weeks | Sprint 0 | Docs 01–07 |
| 2 | Frontend UI + demo data | ~4–5 weeks | Sprints 1–2.5 | Phase 1 |
| 3 | Admin UI + demo data | ~4 weeks | Sprints 3–4 | Phase 1 (parallel w/ late Phase 2) |
| 4 | Backend (API) | ~4–5 weeks | Sprints 4–6 | Phase 1; contract from Doc 06 |
| 5 | Database integration | ~3 weeks | Sprints 6–7 | Phase 4 |
| 6 | Authentication | ~2 weeks | Sprint 7 | Phase 4/5 |
| 7 | Testing | ~3 weeks (+ continuous) | Sprints 8–9 | Phases 2–6 |
| 8 | Deployment | ~2 weeks | Sprint 9–10 | Phase 7 |

> **Total:** ~10 two-week sprints (~20 weeks / ~5 months) with the assumed team. Phases overlap (see §9). Effort is given as engineer-weeks ranges, not fixed dates.

### 0.2 Assumed Team
- 2 Frontend engineers, 2 Backend engineers, 1 Full-stack/Tech lead, 1 UI/UX designer (part-time after Phase 1), 1 QA engineer, 1 PM. Translators/content team engaged from Phase 2 onward.

### 0.3 Decision Gates (must be resolved before dependent work)

| # | Open decision | Blocks | Owner | Needed by |
|---|---------------|--------|-------|-----------|
| **DG-1** | **Database engine: MySQL+Prisma (Doc 05) vs. MongoDB+Mongoose (Doc 06).** Docs currently conflict. | Phases 4, 5 | Tech Lead + Arch | End of Phase 1 |
| DG-2 | Auth: registered public users in MVP or admin-only? (Doc 01 A-5) | Phases 3, 6 | Product | Phase 1 |
| DG-3 | Search engine choice (Meilisearch vs. OpenSearch vs. DB FULLTEXT for MVP) | Phase 4/5 search | Backend | Phase 4 start |
| DG-4 | Hosting target (managed PaaS vs. Kubernetes) | Phase 8 | DevOps | Phase 4 |
| DG-5 | Translation sourcing (in-house translators vs. agency) and timeline | Phases 2–5 content | Product/Content | Phase 1 |

> **DG-1 is the critical-path blocker.** The frontend (Phases 2–3) is unaffected because it codes against the `services/` mock seam (Doc 02 §11); but backend/DB work must not start until DG-1 is resolved.

### 0.4 Effort Legend
**S** ≤ 2 days · **M** 3–5 days · **L** 1–2 weeks · **XL** 2+ weeks (per stream).

---

## Phase 1 — Planning

**Goal:** Lock decisions, finalize contracts, and prepare the foundation so all later phases execute without architectural churn.

### Tasks
| Task | Effort |
|------|--------|
| Review & sign off Docs 01–07 with stakeholders | M |
| **Resolve all Decision Gates (esp. DG-1 DB engine)** | M |
| Finalize **API contract** (freeze Doc 06 DTOs) + shared TypeScript types / Zod schemas | M |
| Finalize **data model** per chosen engine (reconcile Doc 05/06) | M |
| Set up monorepo/repos, branching strategy, CI skeleton, linting/formatting (Doc 02) | M |
| Establish environments (dev/staging/prod) config plan; secrets strategy | S |
| Set up project board, sprint cadence, ceremonies, DoD | S |
| Translation operations plan (sourcing, glossary, EN-source workflow) | S |
| Design tokens handed to code (Doc 07 → Tailwind theme config) | S |

### Dependencies
Docs 01–07 complete. Stakeholder availability for sign-off.

### Estimated Effort
**~1–1.5 weeks** (Sprint 0).

### Risks
| Risk | Likelihood | Impact | Mitigation |
|------|-----------|--------|------------|
| DB decision (DG-1) delayed | Med | **High** (blocks backend) | Force decision in Sprint 0; document trade-offs (done in Docs 05/06). |
| Contract churn later | Med | High | Freeze DTOs; version the contract; change-control process. |
| Scope creep from stakeholders | Med | Med | Lock MVP scope; backlog "later" items. |

### Deliverables
Signed-off specs · **frozen API contract + shared types** · resolved decision log · repo/CI scaffold · environment & secrets plan · sprint board · design tokens in code.

---

## Phase 2 — Frontend UI with Demo Data

**Goal:** Build the complete public website against **mock data** (Doc 02 §11) — fully multilingual, RTL, SEO-ready — with zero backend dependency.

### Tasks
| Task | Effort |
|------|--------|
| App Router scaffold, `[locale]` routing, middleware, layouts (Doc 02 §3) | M |
| Implement design system in code: Tailwind theme, fonts (4 scripts), tokens (Doc 07) | M |
| **`services/` seam + mock JSON fixtures** across all 4 locales (Doc 02 §11) | M |
| Reusable components (Navbar, Footer, cards, ShareButtons, Pagination, Breadcrumb, RTLWrapper, RichTextRenderer) (Doc 02 §5) | L |
| i18n setup (next-intl), static catalogs EN/HI/UR/AR, RTL switching (Doc 04) | L |
| Pages: Home, About, Articles list, Single Article, Videos, Questions, Contact, Search, Category (Doc 02 §4) | XL |
| State (Zustand slices: locale/theme/filters/preferences) (Doc 02 §6) | M |
| Forms (contact, comment, question) with RHF+Zod (Doc 02) | M |
| SEO: Metadata API, JSON-LD, sitemap/robots, hreflang, OG images (Doc 02 §8) | L |
| Social/WhatsApp share + channel links (Doc 01) | S |
| Error/loading/not-found boundaries (Doc 02 §10) | S |
| Performance pass: images/fonts/code-splitting/CWV (Doc 02 §9) | M |
| RTL visual QA across all pages (Doc 04 §3.5 / Doc 07 §14) | M |

### Dependencies
Phase 1 (tokens, contract, mock fixtures shape). **No backend dependency** (mock seam).

### Estimated Effort
**~4–5 weeks** (Sprints 1–2.5).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| RTL/typography rendering issues (Nastaliq/Naskh) | High | Med | Early RTL spike; per-script tuning from Doc 07 §4.4; test on real content. |
| Mock contract drifts from Doc 06 | Med | Med | Mocks conform to frozen DTOs; Zod-validate at the seam. |
| SEO/SSR config complexity | Med | Med | Establish rendering strategy early (Doc 02 §2); Lighthouse in CI. |
| Demo content unavailable in 4 languages | Med | Low | Use placeholder translated fixtures; flag for real content later. |

### Deliverables
Fully navigable public site (all pages) on mock data, in 4 languages with RTL, SEO instrumentation, passing CWV targets, deployed to a **preview environment**.

---

## Phase 3 — Admin UI with Demo Data

**Goal:** Build the admin panel UI (Doc 03) against mock data — all modules, RBAC-aware navigation, multilingual authoring UX — independent of backend.

### Tasks
| Task | Effort |
|------|--------|
| Admin SPA scaffold (Vite/React), routing, admin shell (sidebar/topbar/breadcrumb) (Doc 03 §2) | M |
| Design-system components for admin (tables, forms, badges, modals, drawers) (Doc 07) | L |
| Mock auth + RBAC-conditional UI (role switcher for demo) (Doc 03 §4) | M |
| **Multilingual language-tabbed field component** (per-locale inputs + completion dots) (Doc 04 §4) | M |
| RTL-aware rich text editor integration (TipTap/CKEditor) (Doc 04 §4.3) | M |
| Modules: Dashboard, Categories, Articles, Videos, Questions, Comments, Contacts, Media, Settings, SEO, Analytics, Users (Doc 03 §3) | XL |
| Standard list shell (filters, bulk actions, table, pagination, detail drawer) (Doc 03 §1.2) | L |
| Moderation queue UI (Doc 03 §6) | M |
| Mock services mirroring admin API surface (Doc 06 `/admin/*`) | M |
| Notifications UI + activity-log/audit views (Doc 03 §5/§7/§8) | M |

### Dependencies
Phase 1; shares design-system code with Phase 2 (can start once components stabilize — parallelizable late Phase 2).

### Estimated Effort
**~4 weeks** (Sprints 3–4).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| Rich text editor RTL/multilingual quirks | High | Med | Editor spike early; validate paste/sanitize/RTL with Arabic+Urdu. |
| Module breadth → scope overrun | High | Med | Build the shared list shell once; prioritize core modules (content) first. |
| RBAC UI complexity | Med | Med | Drive from a single permission map (Doc 03 §4) reused by API later. |

### Deliverables
Full admin UI on mock data: all modules navigable, multilingual authoring with RTL, moderation queue, RBAC-conditional rendering, deployed to preview.

---

## Phase 4 — Backend

**Goal:** Implement the Node.js + Express API per the frozen Doc 06 contract (engine per DG-1).

### Tasks
| Task | Effort |
|------|--------|
| API scaffold (Express, structure, middleware, error envelope, logging) (Doc 06 §0/§12) | M |
| Validation layer (Zod/Joi) + shared types from contract | M |
| Domain modules: Categories, Articles, Videos (CRUD + workflow + translations) | L |
| Questions, Comments, Contacts (UGC + moderation + replies) (Doc 04 §5) | L |
| Settings, Analytics endpoints | M |
| **Upload/media APIs** (storage, validation, malware scan, thumbnails) (Doc 06 §11) | M |
| Search integration (DG-3) + index sync events (Doc 04 §6) | M |
| Publish pipeline side-effects: revalidation webhook, index sync, notifications, logging (Doc 06 §12.8) | M |
| Rate limiting (Redis), security headers, sanitization (Doc 01 SEC / Doc 06 §12.3) | M |
| RBAC middleware + language-scope enforcement (Doc 06 §12.2) | M |
| OpenAPI docs generation from contract | S |

### Dependencies
Phase 1 (frozen contract), **DG-1 resolved**. Can develop against an empty DB then wire Phase 5.

### Estimated Effort
**~4–5 weeks** (Sprints 4–6, overlapping Phase 3).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| **DG-1 unresolved** | Med | **High** | Hard gate — no backend start until decided. |
| Multilingual storage complexity (embedded vs. normalized) | Med | Med | Encapsulate in repository layer; keep API shape stable regardless of engine. |
| Upload security gaps | Med | High | Follow SEC-11 checklist; scan + allowlist + size caps; pen-test in Phase 7. |
| Search relevance for Arabic/Urdu | Med | Med | Configure analyzers/normalization early (Doc 04 §6); test with real script. |

### Deliverables
Deployed API (staging) implementing all Doc 06 endpoints, validated, rate-limited, RBAC-enforced, with OpenAPI docs and publish-pipeline side effects.

---

## Phase 5 — Database Integration

**Goal:** Wire the API to the real datastore; migrate the frontend/admin from mock seam to live API.

### Tasks
| Task | Effort |
|------|--------|
| Schema/migrations (Prisma migrations or Mongoose models per DG-1) (Doc 05) | M |
| Repository/data-access layer + indexes (incl. per-locale slug uniqueness) (Doc 05 §6) | M |
| Seed scripts (roles, settings, super admin, sample content) | S |
| Connect API handlers to persistence; transaction/consistency handling | L |
| **Frontend/admin flip:** `NEXT_PUBLIC_DATA_SOURCE=api`, Zod-validate responses, incremental cutover per domain (Doc 02 §11.5) | M |
| Search index backfill + sync verification | M |
| Soft-delete, audit logging, cascade behavior verified (Doc 05 §5) | M |
| Read-replica/caching wiring (Redis) where applicable (Doc 01 §8) | M |
| Performance/index tuning under sample load | M |

### Dependencies
Phase 4 (API), Phase 2/3 (clients to flip), DG-1, DG-3.

### Estimated Effort
**~3 weeks** (Sprints 6–7, overlapping Phase 4 tail).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| Contract drift surfaces on integration | Med | Med | Zod-validate at seam; integration tests; one-domain-at-a-time cutover. |
| Migration/data-integrity issues | Med | High | Expand/contract migrations (Doc 05 §7); backups; staging dry-run. |
| Performance regressions vs. mock | Med | Med | Indexing pass; query profiling; caching. |

### Deliverables
End-to-end working system on staging: clients consuming live API + DB, search live, seed data, verified soft-delete/audit/cascades.

---

## Phase 6 — Authentication

**Goal:** Production-grade auth & RBAC across admin (and public UGC protection).

### Tasks
| Task | Effort |
|------|--------|
| JWT access + refresh (httpOnly rotating cookie), RS256 signing (Doc 06 §12.1) | M |
| Login/refresh/logout/forgot/reset flows (Doc 06 §1) | M |
| Password hashing (argon2/bcrypt), account lockout/backoff (Doc 01 SEC-13) | S |
| RBAC enforcement end-to-end + language scope (Doc 06 §12.2) | M |
| Optional 2FA (TOTP) for admins (Doc 06 §1.6) | M |
| Public form protection: CAPTCHA/honeypot + rate limits (Doc 01 SEC-08/09) | S |
| Admin auth wiring (token storage, route guards, session UX) | M |
| Audit trail for auth/role/security events (Doc 03 §8 / Doc 05 §3.17) | S |

### Dependencies
Phase 4/5 (API + users persistence), DG-2.

### Estimated Effort
**~2 weeks** (Sprint 7).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| Token/cookie security misconfig | Med | High | Follow §12.1 precisely; security review in Phase 7; SameSite/Secure/httpOnly. |
| RBAC gaps (privilege escalation) | Med | High | Centralized authorize middleware; negative tests; audit. |
| 2FA complexity slips MVP | Low | Low | Mark 2FA optional/stretch if timeline pressured. |

### Deliverables
Secure auth in staging: full login lifecycle, enforced RBAC + language scope, hardened public forms, auth audit logging.

---

## Phase 7 — Testing

**Goal:** Validate functionality, multilingual/RTL correctness, performance, security, and accessibility before release. (Testing is continuous from Phase 2; this phase is the hardening/QA push.)

### Tasks
| Task | Effort |
|------|--------|
| Unit tests (components, utils, services, API handlers) | L |
| Integration/API tests against contract (incl. RBAC negative cases) | L |
| E2E tests (Playwright) for core journeys per locale (Doc 02) | L |
| **Multilingual + RTL QA matrix** (4 languages × key pages/flows) (Doc 04 §3.5) | M |
| SEO validation (metadata, JSON-LD, hreflang, sitemap, Lighthouse) | M |
| Performance/CWV testing + load testing API (Doc 01 §6/§8) | M |
| **Security review** (auth, XSS, injection, uploads, rate limits — Doc 01 SEC) | M |
| Accessibility audit (WCAG 2.1 AA) (Doc 07 §16) | M |
| Translation-completeness validation (Doc 04 §7) | S |
| UAT with stakeholders/content team | M |
| Bug triage & fix cycles | L |

### Dependencies
Phases 2–6 feature-complete on staging.

### Estimated Effort
**~3 weeks** dedicated (+ continuous throughout) (Sprints 8–9).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| RTL/script bugs found late | Med | Med | RTL tested continuously from Phase 2, not deferred. |
| Security findings requiring rework | Med | High | Security review mid-phase, not at the very end; threat-model early. |
| UAT scope expansion | Med | Med | UAT against frozen acceptance criteria; defer non-critical to backlog. |

### Deliverables
Test suites in CI, passing E2E across locales, security & a11y sign-off, performance report, UAT acceptance, release-candidate build.

---

## Phase 8 — Deployment

**Goal:** Production launch with observability, backups, and operational readiness.

### Tasks
| Task | Effort |
|------|--------|
| Infra provisioning (hosting per DG-4: PaaS/K8s), DB, Redis, object storage, CDN (Doc 01 §10.5) | L |
| CI/CD pipelines (build/test/deploy, migrations `deploy`) (Doc 05 §7) | M |
| Secrets management, env config, TLS/HSTS, security headers | M |
| Observability: logging, metrics, error tracking (Sentry), uptime/health checks | M |
| Backups + tested restore; data retention/archival jobs | M |
| Search index provisioning + production backfill | S |
| Performance/caching/CDN config; image optimization pipeline | M |
| Domain, DNS, email (transactional) setup | S |
| Production smoke tests + rollback plan | M |
| Runbook, on-call, content-team onboarding & handover docs | M |
| Go-live + post-launch monitoring window | M |

### Dependencies
Phase 7 (release candidate), DG-4.

### Estimated Effort
**~2 weeks** (Sprints 9–10).

### Risks
| Risk | L | I | Mitigation |
|------|---|---|------------|
| Production config drift from staging | Med | High | IaC/containers; parity between envs; staged rollout. |
| Migration failure in prod | Low | High | Forward-only migrations, backups, dry-run on staging clone, rollback plan. |
| Launch-day load/perf surprises | Med | Med | Load test in Phase 7; CDN + caching + autoscaling; soft launch. |
| Incident response gaps | Med | Med | Runbook + on-call + monitoring before go-live. |

### Deliverables
Production deployment, CI/CD, monitoring/alerting, backups+restore verified, runbook, content team onboarded, **launch**.

---

## 9. Sprint Plan

Two-week sprints; phases overlap where dependencies allow. Frontend (Phases 2–3) and Backend (Phases 4–6) run as **parallel tracks** that converge in Phase 5.

| Sprint | Primary Focus | Parallel Work | Exit Criteria / Milestone |
|--------|---------------|---------------|----------------------------|
| **S0** | Phase 1 — Planning | Tokens→code, CI scaffold | **M0:** Specs signed, **DG-1 resolved**, contract frozen |
| **S1** | Phase 2 — FE foundation (routing, i18n, design system, mock seam, core components) | — | Component library + i18n/RTL working on mock |
| **S2** | Phase 2 — Public pages (Home, Articles, Single, Category) + SEO | Backend scaffold prep | Core public pages navigable in 4 langs |
| **S3** | Phase 2 — Videos/Questions/Contact/Search + perf/RTL QA · **Phase 3 starts** (admin shell) | **Phase 4 starts** (API scaffold, validation) | **M1:** Public site complete on mock (preview) |
| **S4** | Phase 3 — Admin core modules (Categories/Articles/Videos) + multilingual editor | Phase 4 — content domain APIs | Admin authoring UX working on mock |
| **S5** | Phase 3 — Remaining modules (Questions/Comments/Contacts/Media/Settings/SEO/Analytics/Users) + moderation queue | Phase 4 — UGC/moderation/media/search APIs | **M2:** Admin UI complete on mock |
| **S6** | Phase 4 — finish APIs + publish pipeline · **Phase 5 starts** (schema/migrations, repo layer) | — | API feature-complete on staging |
| **S7** | Phase 5 — DB wiring + **client cutover to live API** · **Phase 6** (auth + RBAC) | — | **M3:** End-to-end system on staging w/ auth |
| **S8** | Phase 7 — unit/integration/E2E, multilingual+RTL QA, SEO, a11y | Bugfix | Test suites green; first security pass |
| **S9** | Phase 7 — security review, perf/load, UAT, triage · **Phase 8 starts** (infra/CI-CD) | Hardening | **M4:** Release candidate accepted (UAT) |
| **S10** | Phase 8 — prod deploy, observability, backups, smoke, handover | Post-launch monitoring | **M5:** 🚀 Production launch |

### 9.1 Parallelization Notes
- **Phases 2 & 3** share design-system code; admin starts once shared components stabilize (S3).
- **Phase 4** can begin at S3 in parallel with frontend because the **contract is frozen** and clients use the mock seam — they only converge at **Phase 5 cutover (S7)**.
- **Phase 6 (auth)** overlaps Phase 5 since both depend on the user/persistence layer.
- **Testing (Phase 7)** is continuous from S1; S8–S9 are the dedicated hardening push.

---

## 10. Cross-Phase Risk Register

| ID | Risk | Phase(s) | L | I | Mitigation | Owner |
|----|------|----------|---|---|------------|-------|
| R1 | **DB engine decision (DG-1) delayed** | 1→4/5 | Med | **High** | Force in S0; backend gated on it; trade-offs documented. | Tech Lead |
| R2 | Multilingual/RTL defects (Nastaliq/Naskh) found late | 2,3,7 | High | Med | Continuous RTL QA from S1; per-script tuning (Doc 07). | FE Lead |
| R3 | API contract drift FE↔BE | 2–5 | Med | High | Frozen DTOs + Zod validation at seam; change control. | Arch |
| R4 | Security findings (auth/upload/XSS) late | 4,6,7 | Med | High | Security review mid-Phase 7; SEC checklist baked into Phases 4/6. | Sec/BE |
| R5 | Translation content not ready in 4 langs | 2–5 | Med | Med | Mock/placeholder translations; content pipeline from Phase 1 (DG-5). | Product |
| R6 | Scope creep across 12 admin modules | 3 | High | Med | Shared list shell; prioritize content modules; backlog extras. | PM |
| R7 | Search relevance for Arabic/Urdu | 4,5,7 | Med | Med | Configure analyzers/normalization early; test real script. | BE |
| R8 | Performance/CWV regressions on cutover | 5,7 | Med | Med | Indexing + caching + load tests; compare vs. mock baseline. | FE/BE |
| R9 | Deployment/prod parity issues | 8 | Med | High | IaC/containers; staging parity; rollback + backups. | DevOps |

---

## 11. Milestones & Definition of Done

### 11.1 Milestones
| ID | Milestone | Sprint |
|----|-----------|--------|
| **M0** | Planning complete — specs signed, **DG-1 resolved**, contract frozen | S0 |
| **M1** | Public website complete on demo data (preview) | S3 |
| **M2** | Admin panel complete on demo data | S5 |
| **M3** | End-to-end integrated system on staging (live API + DB + auth) | S7 |
| **M4** | Release candidate — tested, secured, UAT-accepted | S9 |
| **M5** | 🚀 Production launch | S10 |

### 11.2 Global Definition of Done (per feature)
- Meets acceptance criteria; works in **all 4 languages** with correct **RTL**.
- Responsive (Doc 07 §12) and accessible (WCAG AA, Doc 07 §16).
- Validated inputs; error/loading/empty states handled (Doc 02 §10).
- Unit/integration tests written and passing; covered in E2E where a user journey.
- SEO metadata present where applicable (Doc 02 §8).
- Code reviewed, linted/formatted, documented; no critical security issues.
- Translatable strings externalized; no hard-coded copy (Doc 04 §7).

### 11.3 Release Readiness Checklist (pre-M5)
- All E2E journeys green across locales · Security & a11y sign-off · CWV targets met · Backups+restore tested · Monitoring/alerting live · Runbook + on-call ready · Rollback plan verified · Content team onboarded.

---

*End of Document 08 — Development Roadmap.*
