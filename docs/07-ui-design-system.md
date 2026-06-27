# UI Design System — Sawt al-Fikr (صوتِ فکر)

> **Document:** 07 — UI/UX Design System Specification
> **Product:** Sawt al-Fikr — Multilingual Islamic Content Platform
> **Aesthetic:** Premium Islamic luxury — emerald & gold, calm, editorial, reverent
> **Version:** 1.0
> **Status:** Draft for Approval
> **Owner:** Design Systems
> **Last Updated:** 2026-06-26
> **Related:** [02 — Frontend](./02-frontend-architecture.md) · [04 — Multilingual](./04-multilingual-system.md)

---

## Table of Contents

0. [Design Philosophy](#0-design-philosophy)
1. [Design Tokens (Foundation)](#1-design-tokens-foundation)
2. [Color System & Usage](#2-color-system--usage)
3. [Spacing System](#3-spacing-system)
4. [Typography](#4-typography)
5. [Elevation & Shadows](#5-elevation--shadows)
6. [Radius, Borders & Dividers](#6-radius-borders--dividers)
7. [Buttons](#7-buttons)
8. [Cards](#8-cards)
9. [Form Controls](#9-form-controls)
10. [Tables](#10-tables)
11. [Badges & Tags](#11-badges--tags)
12. [Responsive Breakpoints](#12-responsive-breakpoints)
13. [Motion & Animation](#13-motion--animation)
14. [RTL Visual Considerations](#14-rtl-visual-considerations)
15. [Iconography & Imagery](#15-iconography--imagery)
16. [Accessibility](#16-accessibility)
17. [Appendix A — Token Reference](#appendix-a--token-reference)

---

## 0. Design Philosophy

Sawt al-Fikr should feel like a **finely bound book of knowledge** — quiet authority, generous whitespace, deep emerald and warm gold, and typography that honors four scripts equally. The aesthetic is **luxurious but restrained**: gold is an accent, never a flood; motion is gentle; surfaces are warm off-white rather than clinical pure white.

**Five principles**

1. **Reverent calm** — content first; generous spacing; no visual shouting.
2. **Emerald & gold restraint** — emerald carries identity/action; gold *highlights*, never dominates (≈5–10% of any view).
3. **Editorial typography** — long-form readability across Latin, Devanagari, Naskh, and Nastaʿlīq, each tuned to its script.
4. **Warm neutrals** — beige/cream surfaces evoke paper and manuscript, not corporate UI.
5. **Equal dignity in every language** — RTL is a first-class visual mode, not a mirror afterthought (Doc 04 §3).

---

## 1. Design Tokens (Foundation)

All values are exposed as CSS custom properties (and mapped into the Tailwind theme). Semantic tokens reference primitive tokens so the system can be re-themed centrally.

### 1.1 Color Primitives (provided theme)

```css
:root {
  /* Brand */
  --color-primary:        #0d4f3c;  /* deep emerald */
  --color-primary-light:  #1a7a5e;  /* emerald (hover/active) */
  --color-accent:         #c9a84c;  /* gold */
  --color-accent-light:   #e2c97e;  /* light gold */

  /* Neutrals — ink */
  --color-black:          #0a0a0a;
  --color-charcoal:       #1e1e1e;
  --color-text:           #2c2c2c;
  --color-text-muted:     #6b6b6b;

  /* Neutrals — paper */
  --color-white:          #f8f4ef;  /* warm off-white (page) */
  --color-beige:          #f0e8d8;  /* manuscript beige */
  --color-surface:        #ffffff;  /* card surface */
  --color-surface-2:      #f9f5f0;  /* subtle raised/alt surface */
  --color-border:         #e0d8cc;  /* warm hairline */
}
```

### 1.2 Derived Semantic Tokens (recommended additions)

The provided palette is the brand core; these derived tokens make it production-complete (states, feedback). They are tints/shades of the brand and do not alter the identity.

```css
:root {
  /* Semantic surfaces & text */
  --bg-page:            var(--color-white);
  --bg-surface:         var(--color-surface);
  --bg-surface-alt:     var(--color-surface-2);
  --bg-inverse:         var(--color-charcoal);
  --text-strong:        var(--color-black);
  --text-default:       var(--color-text);
  --text-muted:         var(--color-text-muted);
  --text-on-primary:    var(--color-white);
  --text-on-accent:     var(--color-charcoal);   /* gold needs dark text */

  /* Interaction */
  --focus-ring:         rgba(26,122,94,0.45);     /* primary-light @45% */
  --overlay-scrim:      rgba(10,10,10,0.55);

  /* Feedback (harmonized with palette) */
  --color-success:      #1a7a5e;   /* reuse emerald family */
  --color-warning:      #c9a84c;   /* gold family */
  --color-danger:       #9e2b2b;   /* muted brick red (not neon) */
  --color-info:         #2f6f8f;   /* desaturated teal-blue */
  --color-success-bg:   #e7f1ec;
  --color-warning-bg:   #f7efd9;
  --color-danger-bg:    #f6e7e7;
  --color-info-bg:      #e6eef2;
}
```

> **Note:** dark-mode tokens (Doc 03 admin theme toggle) can be added as a `[data-theme="dark"]` override mapping `--bg-page → charcoal`, `--bg-surface → #232323`, text → cream. Defined in Appendix A as a future extension.

---

## 2. Color System & Usage

### 2.1 Roles

| Role | Token | Usage | Avoid |
|------|-------|-------|-------|
| **Primary (emerald)** | `--color-primary` | Primary buttons, active nav, links, key headings, brand bars | Large flat backgrounds that fatigue |
| **Primary light** | `--color-primary-light` | Hover/active states, focus ring, success | — |
| **Accent (gold)** | `--color-accent` | Highlights, dividers, icons, featured badges, decorative rules | Body text, large fills, primary CTAs |
| **Accent light** | `--color-accent-light` | Subtle gold backgrounds, hover on gold elements, borders | — |
| **Ink (text/charcoal/black)** | `--color-text` / `--color-charcoal` | Body, headings, inverse surfaces | Pure `#000` for body (use `--color-text`) |
| **Paper (white/beige/surface)** | `--color-white` / `--color-beige` | Page bg, cards, sections | Stark `#ffffff` page bg (use warm white) |
| **Border** | `--color-border` | Hairlines, card edges, dividers, inputs | Heavy/dark borders |

### 2.2 The Gold Rule (Luxury Discipline)
Gold is the signature of the "luxury" feel **precisely because it is rare**:
- Use gold for **thin rules, small icons, featured/active accents, and hover sheen** — not for filled buttons or large areas.
- Target **≤ 10% gold coverage** per screen.
- **Gold always pairs with dark ink text** (`--text-on-accent`), never white-on-gold (fails contrast and looks cheap).

### 2.3 Color Pairing & Contrast

| Foreground | Background | Use | Contrast |
|------------|-----------|-----|----------|
| `--color-white` | `--color-primary` | Primary buttons, brand bars | AA (large + body) |
| `--color-charcoal` | `--color-accent` | Gold badges/chips | AA |
| `--color-text` | `--color-surface` / `--color-white` | Body content | AAA-ish |
| `--color-primary` | `--color-surface` | Links, headings | AA |
| `--color-text-muted` | `--color-surface` | Secondary text, captions | AA (≥ body size) |

### 2.4 Functional Color
Success/warning/danger/info use the harmonized feedback tokens (§1.2) with their `-bg` tints for alert surfaces, keeping the palette warm and on-brand rather than introducing saturated system colors.

### 2.5 Gradients & Decorative Treatments
- **Emerald depth gradient** (hero/section bands): `--color-primary → --color-charcoal` at low angle, very subtle.
- **Gold hairline gradient** for premium dividers: transparent → `--color-accent` → transparent.
- **Geometric pattern overlays** (Islamic geometry / arabesque) at **3–6% opacity** over emerald bands for texture without noise — a key part of the luxury aesthetic. Patterns are decorative (`aria-hidden`).

---

## 3. Spacing System

A **4px base** scale (8px rhythm) drives all margins, padding, and gaps for vertical harmony.

| Token | px | rem | Typical use |
|-------|----|-----|-------------|
| `space-0` | 0 | 0 | reset |
| `space-1` | 4 | 0.25 | icon gaps, fine tuning |
| `space-2` | 8 | 0.5 | tight padding, chip insets |
| `space-3` | 12 | 0.75 | compact control padding |
| `space-4` | 16 | 1 | **base unit** — card/control padding |
| `space-5` | 20 | 1.25 | between related blocks |
| `space-6` | 24 | 1.5 | card padding (comfortable), section gaps |
| `space-8` | 32 | 2 | between components |
| `space-10` | 40 | 2.5 | sub-section spacing |
| `space-12` | 48 | 3 | section padding (mobile) |
| `space-16` | 64 | 4 | section padding (desktop) |
| `space-20` | 80 | 5 | hero / major section rhythm |
| `space-24` | 96 | 6 | large editorial breathing room |

**Layout rules**
- **Container max-width:** 1280px (content), 720–760px for long-form article reading column (optimal measure).
- **Gutters:** 16px (mobile) → 24px (tablet) → 32px (desktop).
- **Section vertical rhythm:** 48–96px; generous whitespace is core to the calm/luxury feel.
- **Grid:** 12-column, 24px gap desktop.

---

## 4. Typography

Four Google fonts, **one per script**, each loaded conditionally per locale (Doc 02 §9 / Doc 04 §3.4) so users download only their script.

### 4.1 Font Families

| Script / Locale | Font | Token | Role |
|-----------------|------|-------|------|
| Latin (en) | **Noto Sans** | `--font-latin` | UI + body for English |
| Devanagari (hi) | **Noto Sans Devanagari** | `--font-devanagari` | Hindi |
| Arabic (ar) | **Noto Naskh Arabic** | `--font-naskh` | Arabic body/headings |
| Urdu (ur) | **Noto Nastaliq Urdu** | `--font-nastaliq` | Urdu |

```css
--font-latin:       "Noto Sans", system-ui, sans-serif;
--font-devanagari:  "Noto Sans Devanagari", "Noto Sans", sans-serif;
--font-naskh:       "Noto Naskh Arabic", serif;
--font-nastaliq:    "Noto Nastaliq Urdu", "Noto Naskh Arabic", serif;
```

The active locale sets the document font on `<html>` (Doc 04 §3.1). A heading may use Naskh even in Urdu UI where Nastaliq is too ornate for dense UI labels — see §4.5.

### 4.2 Type Scale (Latin baseline — fluid)
A modular scale (~1.250 major third), fluid via `clamp()` between mobile and desktop.

| Token | Size (mobile → desktop) | Weight | Line-height | Use |
|-------|--------------------------|--------|-------------|-----|
| `display` | 36 → 56px | 700 | 1.1 | hero titles |
| `h1` | 30 → 40px | 700 | 1.15 | page titles |
| `h2` | 24 → 32px | 600 | 1.2 | section titles |
| `h3` | 20 → 24px | 600 | 1.3 | card/sub headings |
| `h4` | 18 → 20px | 600 | 1.35 | minor headings |
| `body-lg` | 18px | 400 | 1.7 | article body |
| `body` | 16px | 400 | 1.6 | default text |
| `body-sm` | 14px | 400 | 1.55 | secondary |
| `caption` | 12–13px | 500 | 1.4 | labels, meta |
| `overline` | 12px / +0.08em tracking | 600 uppercase | 1.3 | eyebrow labels (Latin only) |

### 4.3 Reading Typography (article body)
- **Measure:** 65–75 characters (≈720px column).
- **Line-height:** 1.7 (Latin/Devanagari), **1.9–2.1 for Naskh/Nastaliq** (RTL scripts need more leading — Doc 04 §3.4).
- **Paragraph spacing:** `space-5`–`space-6`; headings get extra top space.
- **Links in body:** emerald, underline on hover; visited stays emerald.
- **Drop accents:** optional gold first-letter / gold section rule for featured articles.

### 4.4 Per-Script Adjustments

| Property | Latin / Devanagari | Naskh (Arabic) | Nastaliq (Urdu) |
|----------|-------------------|----------------|------------------|
| Base size offset | 1.0× | **+1–2px** | **+2–3px** (tall glyphs) |
| Line-height (body) | 1.6–1.7 | 1.9–2.0 | **2.0–2.2** |
| Letter-spacing | normal | **0 (never add)** | **0 (never add)** |
| Justification | optional | avoid forced | **never** |
| Font-weight range | 400–700 | 400–600 | 400–600 (Nastaliq weights limited) |

### 4.5 Headings in RTL UI
Nastaliq is beautiful for prose but cramped for dense UI (nav, table headers, buttons). Policy: **prose → Nastaliq; tight UI chrome in Urdu → Noto Naskh Arabic** for legibility, while Arabic locale uses Naskh throughout.

---

## 5. Elevation & Shadows

Shadows are **soft, warm, and low-contrast** — luxury implies subtlety, not drama. Use warm-tinted shadows (a hint of the ink color, never pure black at high opacity).

| Token | Value (conceptual) | Use |
|-------|--------------------|-----|
| `shadow-xs` | `0 1px 2px rgba(10,10,10,0.05)` | inputs, hairline lift |
| `shadow-sm` | `0 2px 6px rgba(10,10,10,0.06)` | cards (resting) |
| `shadow-md` | `0 6px 18px rgba(10,10,10,0.08)` | cards (hover), dropdowns |
| `shadow-lg` | `0 14px 36px rgba(10,10,10,0.10)` | modals, popovers |
| `shadow-xl` | `0 24px 60px rgba(10,10,10,0.14)` | hero overlays, dialogs |
| `shadow-gold` | `0 4px 14px rgba(201,168,76,0.25)` | featured/premium accent lift (sparingly) |
| `shadow-focus` | `0 0 0 3px var(--focus-ring)` | focus ring (a11y) |

**Rules:** prefer **border + xs/sm shadow** for most surfaces (paper aesthetic); reserve `md+` for true overlays. Avoid dark, spread-heavy shadows.

---

## 6. Radius, Borders & Dividers

### 6.1 Radius

| Token | px | Use |
|-------|----|-----|
| `radius-sm` | 6 | inputs, chips, badges |
| `radius-md` | 10 | buttons, cards |
| `radius-lg` | 16 | feature cards, modals |
| `radius-xl` | 24 | hero panels, media frames |
| `radius-pill` | 999 | tags, avatar, toggle |

> Soft, medium radii (8–16px) read as refined; avoid sharp 0px (austere) and overly round (playful).

### 6.2 Borders & Dividers
- Default border: `1px solid var(--color-border)` (warm hairline).
- **Premium gold divider:** centered gold hairline-gradient (§2.5) for section breaks and under featured headings — a signature flourish.
- Focus border: `--color-primary-light` + `shadow-focus`.

---

## 7. Buttons

Shared: `radius-md`, `font` weight 600, comfortable hit area (min 40px height; 44px touch), icon gap `space-2`, transition 150–200ms, visible focus ring, `disabled` = 45% opacity + no shadow.

### 7.1 Sizes

| Size | Height | Padding-x | Text |
|------|--------|-----------|------|
| `sm` | 32px | 12px | body-sm |
| `md` (default) | 40px | 16px | body |
| `lg` | 48px | 24px | body-lg |

### 7.2 Variants

| Variant | Background | Text | Border | Hover | Use |
|---------|-----------|------|--------|-------|-----|
| **Primary** | `--color-primary` | `--text-on-primary` | none | `--color-primary-light` + `shadow-sm` | main CTA (Read, Submit, Save) |
| **Secondary** | transparent | `--color-primary` | `1px --color-primary` | emerald @8% fill | secondary action |
| **Accent (Gold)** | `--color-accent` | `--text-on-accent` (charcoal) | none | `--color-accent-light` + `shadow-gold` | premium/featured CTA (use sparingly) |
| **Ghost / Tertiary** | transparent | `--color-text` | none | `--bg-surface-alt` | low-emphasis, toolbar |
| **Outline-neutral** | `--bg-surface` | `--color-text` | `1px --color-border` | border→primary | filters, segmented |
| **Danger** | `--color-danger` | white | none | darker brick | destructive (delete) |
| **Link** | none | `--color-primary` | none | underline | inline action |
| **Icon button** | transparent / surface | inherits | optional | `--bg-surface-alt` | toolbar/round actions |

**States:** hover (lighten/elevate), active (slight press, darker), focus (`shadow-focus`), loading (spinner + disabled, preserves width), disabled (45% opacity).

---

## 8. Cards

Cards are the workhorse of the content UI (articles, videos, questions). Resting state favors the **paper aesthetic**: warm surface, hairline border, minimal shadow.

### 8.1 Anatomy & Base
- Surface `--bg-surface`, border `1px --color-border`, `radius-lg`, `shadow-sm`, padding `space-6`.
- **Hover:** `shadow-md` + 2px lift (translateY) + image subtle zoom; title shifts to emerald.
- **Media frame:** `radius-md`, 16:9 (video) / 3:2 (article); object-fit cover; optional gold inner hairline for featured.

### 8.2 Card Variants

| Variant | Notes |
|---------|-------|
| **Article card** | Thumbnail, category chip (gold/emerald), title (h3, clamps 2 lines), excerpt (clamps 2–3), meta row (date · reading time), hover lift. |
| **Video card** | Thumbnail with centered play affordance, duration pill (charcoal @80%), title, category. |
| **Question (Sawal) card** | Quote/question-mark gold glyph, question text (clamp), answered badge, category. |
| **Featured card** | Larger, gold hairline border, `shadow-gold` accent, optional geometric overlay band. |
| **Category card** | Icon (gold), name, content count; emerald hover wash. |
| **Stat card (admin)** | KPI value (display/h1), label (overline), trend delta, subtle left emerald accent bar. |
| **List row card** | Compact horizontal layout for dense lists. |

### 8.3 Featured Treatment
Featured content uses the luxury kit: gold hairline, geometric overlay at low opacity, `shadow-gold`, and an "eyebrow" overline label — clearly elevated above standard cards without garishness.

---

## 9. Form Controls

Forms appear in contact, comments, questions, search, and across the admin. Calm, generous, clearly labeled, RTL-aware.

### 9.1 Text Input / Textarea / Select
- Height 44px (inputs), `radius-sm`, `1px --color-border`, `--bg-surface`, padding `space-3`–`space-4`.
- **Focus:** border `--color-primary-light` + `shadow-focus`.
- **Label:** above field, `caption`/`body-sm` weight 600, `--color-text`.
- **Placeholder:** `--color-text-muted`.
- **Helper text:** `body-sm` muted below.
- **Error:** border `--color-danger`, helper in danger, `danger-bg` tint optional; error icon at field **start** (RTL-aware).
- **Disabled/readonly:** `--bg-surface-alt`, muted text.
- **Textarea:** min 120px, vertical resize.
- **Select/Dropdown:** custom chevron at **end** (logical), menu uses `shadow-md`, `radius-md`, active option emerald wash.

### 9.2 Checkbox / Radio / Toggle
- Custom controls; **checked = emerald** fill with white check; focus ring; 20px hit visual / 44px touch.
- **Toggle (switch):** off = `--color-border` track; on = `--color-primary`; thumb white; knob slides to logical end (flips in RTL).

### 9.3 Rich Text Editor (admin)
- Toolbar on `--bg-surface-alt`, hairline divider, emerald active states; editor area uses the **target language's font + direction** (Doc 04 §4) — RTL toolbar mirrors.

### 9.4 Search Field
- Pill or `radius-md`; leading search icon (logical start); clear button at end; emerald focus; optional gold hairline for the homepage hero search.

### 9.5 Form Layout & Validation UX
- Single-column for readability; group related fields; required marked with emerald asterisk; inline validation on blur (Doc 02 §10); submit = Primary button, cancel = Ghost.
- **Language-tabbed fields** (admin multilingual inputs, Doc 04 §4): tab bar with per-locale completion dots (emerald=complete, gold=partial, muted=empty).

---

## 10. Tables

Primarily admin (Doc 03). Clean, scannable, restrained — no heavy gridlines; rely on whitespace + hairlines.

### 10.1 Structure
- **Header:** `--bg-surface-alt`, `caption`/`overline` weight 600, muted text, bottom border `--color-border`, sortable columns show emerald arrow.
- **Rows:** `--bg-surface`, row separation by `1px --color-border` (no vertical lines), padding `space-3`–`space-4`, min row height 52px.
- **Hover row:** `--bg-surface-alt` wash.
- **Selected row:** emerald @6% wash + emerald start-accent bar.
- **Zebra (optional):** alternate `--color-surface-2` for very dense tables only.

### 10.2 Cells & Content
- First column often a title/identity (weight 600).
- **Status** via Badges (§11); **language availability** via small locale dots (en/hi/ur/ar).
- **Numeric columns** right-aligned in LTR; remain LTR even in RTL tables (Doc 04 §3.3).
- **Actions** column at the logical end: icon buttons / overflow menu.

### 10.3 Table Features
- Sticky header on scroll; pagination footer (`space-4`) with row-count + page controls; bulk-select checkboxes (start); empty state with illustration + CTA; loading = skeleton rows.
- **Responsive:** below `md`, collapse to stacked "list cards" (label–value rows) rather than horizontal scroll for primary tables.

---

## 11. Badges & Tags

Compact, `radius-pill` or `radius-sm`, `caption` weight 600, padding `space-1 space-2`.

### 11.1 Status Badges (admin workflow)

| Status | Style |
|--------|-------|
| Published / Approved / Active / Answered | `success-bg` + emerald text |
| Draft / Pending / In Review | `warning-bg` + gold/ochre text |
| Rejected / Spam / Suspended | `danger-bg` + danger text |
| Archived / Inactive | `--bg-surface-alt` + muted text |
| Info / New | `info-bg` + info text |

### 11.2 Category / Topic Chips
- Soft emerald (`primary @8%` bg + emerald text) by default; **featured topics** use gold (`accent-light` bg + charcoal text).
- Removable chips (filters) show a clear "×" at the logical end.

### 11.3 Special Badges
- **Featured:** gold pill with small star/geometric glyph.
- **Language dots:** 4 small dots (en/hi/ur/ar) — filled emerald = translated, gold = partial, outline = missing (mirrors Doc 04 §7 completion).
- **Count badges:** small emerald circle (notifications, moderation queue).

---

## 12. Responsive Breakpoints

Mobile-first; breakpoints align with Tailwind defaults for implementation simplicity.

| Token | Min width | Target | Layout behavior |
|-------|-----------|--------|-----------------|
| `xs` | 0 | small phones | single column, stacked nav (drawer), 16px gutters |
| `sm` | 640px | large phones | larger type, 2-col card grids begin |
| `md` | 768px | tablets | 2–3 col grids, sidebar appears (admin), 24px gutters |
| `lg` | 1024px | small laptops | full nav bar, 3-col content, admin sidebar fixed |
| `xl` | 1280px | desktops | max content container (1280px), 4-col grids, 32px gutters |
| `2xl` | 1536px | large desktops | centered container, wider rhythm, no stretch |

**Patterns**
- **Navbar:** full horizontal ≥ `lg`; hamburger drawer < `lg`.
- **Content grids:** 1 → 2 → 3 → 4 columns across breakpoints.
- **Article reading column:** capped ~720px regardless of viewport.
- **Admin tables:** stack to list-cards < `md` (§10.3).
- **Touch targets:** ≥ 44px on touch breakpoints.

---

## 13. Motion & Animation

Powered by Framer Motion (Doc 02). **Gentle, purposeful, never flashy** — luxury motion is slow-in/soft-out, not bouncy.

### 13.1 Tokens

| Token | Value | Use |
|-------|-------|-----|
| `dur-fast` | 120–150ms | hovers, toggles, focus |
| `dur-base` | 200–250ms | buttons, dropdowns, cards |
| `dur-slow` | 300–400ms | modals, page sections |
| `ease-standard` | cubic-bezier(0.4, 0, 0.2, 1) | most transitions |
| `ease-emphasis` | cubic-bezier(0.2, 0.8, 0.2, 1) | entrances |

### 13.2 Patterns
- **Hover lift:** card translateY(-2px) + shadow-sm→md (`dur-base`).
- **Fade/slide in:** content sections fade + 8–12px rise on scroll-in (staggered lists).
- **Page transitions:** subtle cross-fade between routes (`dur-slow`).
- **Gold sheen:** a slow shimmer sweep on featured/premium elements on hover (very subtle, optional).
- **Skeletons:** soft shimmer on warm surface during load.
- **Modals/drawers:** scale-from-98% + fade (modal); slide from logical edge (drawer — flips in RTL).
- **Micro-feedback:** button press scale 0.98; success check draw-in.

### 13.3 Discipline
- Respect **`prefers-reduced-motion`** → reduce to opacity-only/none (Doc 02 a11y).
- No animation on critical content paint (don't delay LCP).
- Avoid parallax overload; one quiet hero motion max.

---

## 14. RTL Visual Considerations

RTL (Urdu, Arabic) is a **first-class visual mode** (Doc 04 §3). The design system is built on **logical properties** so the entire UI mirrors correctly.

### 14.1 Mirroring Rules

| Element | RTL behavior |
|---------|--------------|
| **Page flow / reading order** | Right-to-left; content starts at the right. |
| **Navbar** | Logo at right (logical start), nav items flow leftward, language switcher at logical end. |
| **Cards/grids** | First card at top-right; grid fills right→left. |
| **Text alignment** | `text-align: start` (right in RTL). |
| **Icons (directional)** | Chevrons, arrows, back/forward, "read more" arrow **mirror** horizontally. |
| **Icons (non-directional)** | Logos, play, check, clock, search glyph, brand marks **do NOT mirror**. |
| **Inputs** | Label/text/placeholder align to start; leading icon at start, chevron/clear at end (auto-flips). |
| **Toggles/sliders** | Knob travels to logical end (visually flips). |
| **Tables** | Columns flow right→left; action column at logical end; numeric columns stay LTR. |
| **Drawers/toasts** | Open/anchor from the logical edge (right in RTL). |
| **Breadcrumbs** | Separators and order reverse. |

### 14.2 Typography in RTL
- Apply Naskh/Nastaliq fonts + increased line-height (§4.4); **never** letter-spacing or forced justification on Arabic/Urdu.
- Mixed-direction snippets (an English term inside Urdu text) use inline `dir="auto"`/`bdi` so they read correctly (Doc 04 §3.1).
- Numerals/dates formatted via locale-aware formatters; numeric fields (phone/URL/email) may stay LTR within RTL forms.

### 14.3 Decorative & Asset Considerations
- Geometric/arabesque ornaments are symmetric or are mirrored intentionally; gold dividers are direction-neutral.
- Quotation marks and brackets use correct RTL forms (browser bidi handles when `lang`/`dir` set).
- Shadows/gradients that imply a light direction should feel neutral so they don't look "wrong" when mirrored.

### 14.4 Verification
Every component ships with an **LTR + RTL visual check** (Doc 04 §3.5): no hard-coded left/right, correct icon mirroring, legible RTL typography, correct embedded-LTR handling.

---

## 15. Iconography & Imagery

- **Icon style:** consistent line icons (1.5–2px stroke), rounded joints; emerald or charcoal default, gold for accents/featured.
- **Islamic motifs:** geometric stars, arabesque rules, subtle arch silhouettes — used as **decoration at low opacity**, never as functional controls (`aria-hidden`).
- **Imagery:** warm, calm, high-quality; avoid clichéd stock; respect content sensitivity. Apply consistent treatment (subtle warm overlay to harmonize with palette).
- **Avatars/sources:** circular (`radius-pill`), hairline border.
- **OG/social images:** branded template (emerald band + gold rule + logo) per locale (Doc 02 §8).

---

## 16. Accessibility

Design-system-level a11y guarantees (Doc 02 §6 NFRs, WCAG 2.1 AA):

- **Contrast:** body text ≥ 4.5:1, large/UI ≥ 3:1; gold only with dark text; muted text only at body+ sizes.
- **Focus:** always-visible `shadow-focus` ring on all interactive elements; never `outline: none` without replacement.
- **Targets:** ≥ 44px touch.
- **Semantics:** proper headings, labels tied to inputs, ARIA on custom controls, `lang`/`dir` correct per locale.
- **Motion:** honor `prefers-reduced-motion`.
- **State:** never color-only — pair status colors with text/icon (badges include labels).
- **RTL parity:** full feature/visual parity for Urdu/Arabic.

---

## Appendix A — Token Reference

### A.1 Color (primitive + semantic)
See [§1.1](#11-color-primitives-provided-theme) and [§1.2](#12-derived-semantic-tokens-recommended-additions).

### A.2 Spacing
`0,4,8,12,16,20,24,32,40,48,64,80,96` px → tokens `space-0 … space-24`.

### A.3 Radius
`sm 6 · md 10 · lg 16 · xl 24 · pill 999`.

### A.4 Shadows
`xs · sm · md · lg · xl · gold · focus` (see §5).

### A.5 Typography scale
`display, h1–h4, body-lg, body, body-sm, caption, overline` (see §4.2).

### A.6 Fonts
`--font-latin` Noto Sans · `--font-devanagari` Noto Sans Devanagari · `--font-naskh` Noto Naskh Arabic · `--font-nastaliq` Noto Nastaliq Urdu.

### A.7 Motion
`dur-fast/base/slow`, `ease-standard/emphasis` (see §13.1).

### A.8 Breakpoints
`xs 0 · sm 640 · md 768 · lg 1024 · xl 1280 · 2xl 1536` px.

### A.9 Dark Mode (future extension)
`[data-theme="dark"]`: page→charcoal, surface→#232323, surface-2→#2a2a2a, text→beige/cream, border→#3a3a3a; emerald lightens to `--color-primary-light`, gold unchanged. To be specified in a future revision.

---

*End of Document 07 — UI Design System.*
