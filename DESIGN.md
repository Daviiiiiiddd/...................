---
name: "Zarat Kebab Jičín"
description: "Push Pin Plakát design system for Zarat Kebab in Jičín — warm cream poster stock, crisp double-ruled charcoal ink frames, and flat unshaded spice fills."
world: "brand-identity-canon-push-pin-poster"
colors:
  bg-poster: "#F7EDD8"
  bg-poster-deep: "#EFE4CC"
  bg-highlight: "#F4E0B5"
  bg-night: "#1F151C"
  bg-night-soft: "#2C1E28"
  ink: "#15140F"
  ink-muted: "#463D34"
  ink-on-night: "#F7EDD8"
  ink-on-night-muted: "#DDD0B5"
  crimson: "#BE3628"
  crimson-dark: "#9B281C"
  marigold: "#EAA83A"
  marigold-deep: "#D49121"
  teal: "#39765B"
  rule-hair: "rgba(21, 20, 15, 0.24)"
typography:
  display:
    fontFamily: '"Antonio", "Barlow Condensed", sans-serif'
    fontSize: "clamp(3rem, 6vw, 5.3rem)"
    fontWeight: 700
    lineHeight: 1.12
    letterSpacing: "0.015em"
  headline:
    fontFamily: '"Antonio", "Barlow Condensed", sans-serif'
    fontSize: "clamp(2.2rem, 4.2vw, 3.4rem)"
    fontWeight: 700
    lineHeight: 1
    letterSpacing: "0.02em"
  title:
    fontFamily: '"Zilla Slab", Georgia, serif'
    fontSize: "clamp(1.35rem, 2.2vw, 1.75rem)"
    fontWeight: 700
    lineHeight: 1.15
  body:
    fontFamily: '"Golos Text", system-ui, -apple-system, sans-serif'
    fontSize: "16px"
    fontWeight: 400
    lineHeight: 1.55
  label:
    fontFamily: '"Golos Text", system-ui, -apple-system, sans-serif'
    fontSize: "0.85rem"
    fontWeight: 600
    lineHeight: 1.2
rounded:
  none: "0px"
  xs: "4px"
  sm: "5px"
  pill: "999px"
  circle: "50%"
spacing:
  xs: "8px"
  sm: "12px"
  md: "20px"
  lg: "24px"
  xl: "32px"
  container-inline: "clamp(18px, 3vw, 44px)"
  section-block: "clamp(52px, 6.5vw, 88px)"
  container-max: "1340px"
components:
  button-primary:
    backgroundColor: "{colors.crimson}"
    textColor: "{colors.bg-poster}"
    rounded: "{rounded.sm}"
    padding: "11px 24px"
    height: "48px"
  button-primary-hover:
    backgroundColor: "{colors.crimson-dark}"
  button-outline:
    backgroundColor: "{colors.bg-poster}"
    textColor: "{colors.ink}"
    rounded: "{rounded.sm}"
    padding: "11px 24px"
    height: "48px"
  button-outline-hover:
    backgroundColor: "{colors.marigold}"
  phone-pill:
    backgroundColor: "{colors.marigold}"
    textColor: "{colors.ink}"
    rounded: "{rounded.pill}"
    padding: "9px 18px"
    height: "44px"
  phone-pill-hover:
    backgroundColor: "{colors.marigold-deep}"
  category-tab:
    backgroundColor: "{colors.bg-poster}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "9px 18px"
    height: "44px"
  category-tab-hover:
    backgroundColor: "{colors.marigold}"
  category-tab-active:
    backgroundColor: "{colors.crimson}"
    textColor: "{colors.bg-poster}"
  status-pill:
    backgroundColor: "{colors.bg-poster-deep}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "7px 12px"
  header-nav:
    backgroundColor: "{colors.bg-poster}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "12px clamp(18px, 3vw, 44px)"
  spotlight-card:
    backgroundColor: "{colors.bg-poster}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "26px 22px 22px"
  spotlight-card-hover:
    backgroundColor: "{colors.bg-poster-deep}"
  menu-dish-row:
    backgroundColor: "{colors.bg-poster}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "16px 0"
---

# Design System: Zarat Kebab Jičín

## Overview

**Creative North Star: "The Jičín Push Pin Street Poster"**

Zarat Kebab Jičín translates the flat graphic energy of Push Pin Studios street posters into a fast, owner-editable Czech restaurant showcase. Instead of dark-neon fast-food tropes or sterile white templates, every screen reads like a printed broadside on warm cream poster stock, bounded by crisp charcoal ink rules where bold food silhouettes, flowing flat-color ribbons, symmetrical street plaques, and clear Czech wayfinding sit side by side.

Visual hierarchy relies on print discipline rather than digital ornament. Box shadows, blurs, gradients, and soft card elevations are eliminated completely; structure comes from bordered poster frames, `-6px` inset hairline outlines, tabular CZK pricing alignment, and a deliberate rhythmic contrast between sunlit cream menu bands and deep aubergine night bands framed with marigold inset hairlines for editorial storytelling and footer grounding.

**Key Characteristics:**
- Zero drop shadows or soft blurs anywhere; depth comes solely from `2px` charcoal rules, `-6px` inset `1px` double outlines, and flat tonal paper shifts.
- Warm cream poster stock paired with three unshaded flat spice accents: harissa crimson, saffron marigold, and herb teal.
- Self-hosted three-voice Czech typography (`Antonio` display, `Zilla Slab` titles and controls, `Golos Text` body and tabular numerals).
- Controlled shape hierarchy: crisp `0px` poster frames and menu containers, tactile `5px` / `4px` micro-radii on CTA buttons and hero chips, and `999px` pill signals for phone calls and filter chips.
- Transparent verification badging (`Orientační · k ověření`) and inline flat SVG artwork replacing emoji and generic stock placeholders.

## Colors

A sunlit cream-paper palette anchored in deep charcoal woodcut ink, punctuated by flat unshaded harissa, marigold, and herb teal fills calibrated to WCAG AA text contrast, plus an inverted aubergine night register with AAA marigold focus rings.

### Primary
- **Harissa Crimson** (`#BE3628`): Primary conversion CTA fill, active menu category tab background, spicy dish flags, `4,7` review headline score, closed-status dot, navigation hover ink, and Döner spotlight frame (4.82:1 contrast against cream poster stock).
- **Deep Harissa** (`#9B281C`): Hover state background for primary CTA buttons, darkening smoothly while preserving 6.65:1 contrast with cream button text.

### Secondary
- **Saffron Marigold** (`#EAA83A`): High-visibility header phone CTA pill background (8.92:1 contrast with charcoal ink), featured dish flags, Palackého entrance callout block, hover fills for outline buttons and category tabs, footer brand wordmark, night-band inset rules, and AAA `:focus-visible` outlines (`8.59:1` on `#1F151C`) plus amenity highlights inside the night band.
- **Burnt Saffron** (`#D49121`): Hover state fill for the marigold phone CTA pill (6.91:1 with charcoal ink), inner outline on the Kebab Talíře spotlight card, and decorative 5-star icons inside the cream rating poster.

### Tertiary
- **Herb Teal** (`#39765B`): Live open-now status indicator dot, vegetarian dish flags, delivery portal link pill, hero street plaque inner hairline and symmetrical scroll ornaments, Falafel & Vege spotlight frame, and decorative ribbon paths (4.61:1 contrast against cream poster stock).

### Neutral
- **Warm Poster Cream** (`#F7EDD8`): Primary page stock background, framed cards and panels, dish list surface, lightbox modal ground, and inverted ink on crimson and teal fills.
- **Aged Poster Buff** (`#EFE4CC`): Recessed secondary cream paper for the live status pill, dish portion tags, mobile menu toggle, interactive map schematic backdrop, social link pills, hours notes, and spotlight card hover background.
- **Warm Saffron Highlight** (`#F4E0B5`): Highlighted cream surface for the menu verification notice banner (`.zarat-truth-banner`), per-dish verification badges (`.zarat-verify-tag`), and the current-day row (`tr.is-today`) inside the opening-hours schedule (14.20:1 contrast with `#15140F` ink).
- **Charcoal Woodcut Ink** (`#15140F`): Primary body text, uppercase display headlines, tabular CZK prices, outer `2px` poster borders, inset hairline outlines, and active filter chip fill (15.86:1 contrast on `#F7EDD8`).
- **Roasted Umber** (`#463D34`): Secondary body copy including hero leads, section subtitles, dish descriptions, allergen lines, gallery captions, and contact definition terms (9.13:1 contrast on `#F7EDD8`).
- **Deep Aubergine Night** (`#1F151C`): Dark contrast-band background for the About/Reviews section and the site footer, separating editorial credibility from daytime menu scanning.
- **Soft Aubergine** (`#2C1E28`): Recessed dark chip fill for amenity badges resting inside the night band.
- **Cream Ink on Night** (`#F7EDD8`): Primary headings and story copy inside night bands (15.28:1 contrast on `#1F151C`).
- **Parchment Muted Ink** (`#DDD0B5`): Operator metadata, footer addresses, footer links, and legal notes inside night bands (11.64:1 contrast on `#1F151C`).
- **Hairline Ink Rule** (`rgba(21, 20, 15, 0.24)`): Subtle `1px` dashed and solid interior dividers between menu dish rows, portion badges, opening-hours rows, and contact `<dl>` entries.

### Named Rules
**The Poster Paper & Spice Rule.** Warm cream poster stock (`#F7EDD8`) carries the majority of the daytime surface area, while flat unshaded spice fills (`#BE3628`, `#EAA83A`, `#39765B`) act as distinct functional signals rather than decorative wallpaper.

**The Night Band Contrast Rule.** Editorial storytelling and footer grounding invert cleanly onto deep aubergine (`#1F151C`) with cream (`#F7EDD8`) and marigold (`#EAA83A`) accents—including marigold `-6px` inset framing rules and AAA marigold `:focus-visible` outlines—avoiding muddy mid-tone grays or crimson-on-night focus rings.

## Typography

**Display Font:** `Antonio` (with `"Barlow Condensed", sans-serif` fallback) — self-hosted variable WOFF2 (`600 700` weights, Czech `latin-ext` + `latin`)
**Title / Control Font:** `Zilla Slab` (with `Georgia, serif` fallback) — self-hosted static WOFF2 (`600`, `700` weights, Czech `latin-ext` + `latin`)
**Body / Label Font:** `Golos Text` (with `system-ui, -apple-system, sans-serif` fallback) — self-hosted variable WOFF2 (`400 700` weights, Czech `latin-ext` + `latin`)

**Character:** Tight condensed woodblock poster display lettering commands street-level impact, anchored by sturdy slab serif menu headers and crisp geometric Czech sans-serif copy for effortless mobile scanning.

### Hierarchy
- **Display** (`700`, `clamp(3rem, 6vw, 5.3rem)`, `1.12` line-height, `0.015em` tracking, uppercase): Reserved for the hero poster headline (`POCTIVÝ KEBAB V JIČÍNĚ`) and echoed in scaled-down form by the header wordmark (`clamp(1.65rem, 2.3vw, 2.2rem)`, `1` line-height), footer wordmark (`2rem`), and `4,7` review score (`3rem`).
- **Headline** (`700`, `clamp(2.2rem, 4.2vw, 3.4rem)`, `1` line-height, `0.02em` tracking, uppercase): Major section titles (`JÍDELNÍ LÍSTEK`, `O NAŠEM BISTRU`, `FOTOGALERIE JÍDEL A PROVOZOVNY`, `KUDY K NÁM & OTEVÍRACÍ DOBA`).
- **Title** (`700`, `clamp(1.35rem, 2.2vw, 1.75rem)` down to `1.15rem`, `1.15` line-height on spotlight titles): `Zilla Slab` bold for category group headers, contact panel headings (`1.5rem`), spotlight card headings (`1.32rem`), dish names (`1.15rem`), tabular CZK prices (`1.28rem`), CTA buttons (`1rem`), and category tabs (`0.96rem`).
- **Body** (`400`, `16px` base, `1.55` line-height): `Golos Text` for general prose, hero leads (`clamp(1rem, 1.25vw, 1.12rem)`, `44ch` max measure), story paragraphs (`1.05rem`, `1.65` line-height, `62ch` max measure), section subtitles (`1.02rem`, `66ch` max measure), and dish descriptions (`0.94rem`, `68ch` max measure).
- **Label** (`600`–`700`, `0.75rem`–`0.9rem`, `1.2` line-height): Compact metadata for live status pills (`0.85rem`), hero factual chips (`0.83rem`), dish portion pills (`0.82rem`), dietary flags (`0.78rem`, `700`), and verification badges (`0.75rem`).

### Named Rules
**The Three-Voice Poster Stack Rule.** Display headlines speak exclusively in uppercase condensed `Antonio`, menu headers and primary actions speak in bold `Zilla Slab`, and dense descriptions, navigation, and metadata read in `Golos Text`—never substituting unbundled fonts lacking Czech `latin-ext` diacritics.

**The Tabular Alignment Rule.** All CZK prices, opening-hours schedules, live countdown text, telephone numbers, and GPS coordinates enforce `font-variant-numeric: tabular-nums` so columns stay vertically locked.

## Layout

Full-bleed cream poster stock sits inside `.zarat-poster-shell` (`8px` viewport margin on desktop/tablet, tightening to `4px` at `≤640px`), bounded by a crisp `2px` outer ink border. Inside, content centers within a `1340px` max-width container with fluid horizontal padding (`clamp(18px, 3vw, 44px)`) and generous section vertical rhythm (`clamp(52px, 6.5vw, 88px)`), divided horizontally by full-width `2px` solid ink rules. On desktop (`>1060px`), the hero illustration column bleeds cleanly to the outer frame edge via calculated negative right margin while `.zarat-hero` clips horizontal overflow.

Grid density adapts through three explicit breakpoints:
- **`1060px` (`@media (max-width: 1060px)`)**: Multi-column poster compositions—the asymmetric hero grid (`0.92fr` copy / `1.18fr` artwork, resetting hero visual right margin to `0`), 3-column category spotlight strip, `1.15fr / 0.85fr` about grid, 2-column contact/hours grid, and 3-column footer grid—collapse cleanly to single-column stacks.
- **`900px` (`@media (max-width: 900px)`)**: Desktop header actions hide; compact mobile `Zavolat` pill and `Menu` drawer toggle appear; primary navigation switches to an absolute cream drawer bounded by top and bottom `2px` ink borders.
- **`640px` (`@media (max-width: 640px)`)**: Outer shell narrows margin to `4px` with `outline: none`; the hero street plaque unpins statically beneath the ribbon illustration; dish rows collapse thumbnails/prices cleanly to single-column layout with split price/verification row; map schematic and lightbox controls stack vertically.

### Named Rules
**The Framed Poster Shell Rule.** Every page section stacks vertically inside the shared `2px`-bordered poster shell (`1340px` container cap), separated by crisp `2px` full-span ink borders rather than floating whitespace cards.

## Elevation & Depth

This system uses **zero box shadows** (`box-shadow: none` everywhere) and zero blur filters. Tactile hierarchy and spatial layering come entirely from stroke weight, inset double rules, flat color blocking, and crisp mechanical micro-lifts on hover.

- **Page & Hero Layering:** Stacked poster planes rely on solid opaque fills (`#F7EDD8` cream over `#15140F` ink strokes), with the hero address plaque (`z-index: 3`) overlapping flat ribbon artwork cleanly via a `2px` outer border and `1px` teal inset rule.
- **Double-Ruled Depth:** Category spotlight cards, generic poster panels, the rating box, the primary CTA (`-5px` inset), and the night bands (`rgba(234, 168, 58, 0.35)` at `-6px` inset) convey print depth through concentric border-and-outline framing rather than blurred shadows.
- **Interactive Hover Lift:** Interactive buttons, phone pills, and spotlight cards lift `1px–2px` upward (`translateY(-1px)` or `translateY(-2px)`) over `150ms cubic-bezier(0.22, 1, 0.36, 1)` while shifting flat background fill—never adding drop shadows on hover.
- **Modal Backdrop:** Only `<dialog>` lightbox modals dim the underlying poster with a flat charcoal scrim (`rgba(21, 20, 15, 0.82)`) behind a `3px` solid ink-framed cream dialog.

### Named Rules
**The Zero-Shadow Ink Rule.** Box shadows and blurred ambient glows are strictly prohibited across all surfaces; depth is expressed exclusively through `1.5px–3px` charcoal rules, `-6px` inset `1px` outlines, flat paper tonal shifts (`#F7EDD8` to `#EFE4CC`), and `1px–2px` hover translation.

## Shapes

Form language is governed by cut-paper print discipline: structural frames remain sharp (`0px` border radius), hero CTA buttons and factual chips carry subtle tactile corner softening (`5px` and `4px`), and rounded pills (`999px`) and dots (`50%`) act as scarce functional signals.

- **Double-Ruled Poster Frames (`0px`):** Category spotlight cards, generic poster panels, the rating poster, the street plaque (crowned top and bottom with mirrored `96px × 14px` teal scroll ornaments), and both dark night bands pair outer framing with `-6px` inset `1px` outlines; spotlight cards and contact panels carry `18px × 18px` SVG corner flourishes inset at `10px`.
- **Single-Ruled Containers (`0px`):** Outer poster shell, menu category boxes, gallery cards, dish thumbnails (`88px × 66px`), map card, category tabs, status pills, and dietary flags use sharp `1px–2px` rectangular strokes.
- **Micro-Rounded Interactive Controls (`4px` / `5px`):** Primary and outline CTA buttons use `5px` radius (`2px` border) for tactile button separation from structural panels, while hero factual chips use `4px` radius (`1.5px` border).
- **Functional Pills (`999px`) & Live Dots (`50%`):** Full pill geometry is reserved strictly for the marigold phone CTA pill and taxonomy/gallery filter chips, while `50%` circles are used exclusively for the `9px × 9px` live status dot.

### Named Rules
**The Sharp Frame / Tactile CTA Rule.** Structural containers, cards, tabs, and menu tables stay strictly sharp-cornered (`0px`); subtle micro-radii (`5px` on CTA buttons, `4px` on hero factual chips) distinguish primary triggers from frames, `999px` pill rounding is reserved exclusively for the header phone CTA and interactive filter chips, and `50%` circles only for the `9px` status dot.

## Components

Every interactive component delivers crisp high-contrast flat fills, sharp or signal-pill borders, and immediate mechanical feedback (`150ms cubic-bezier(0.22, 1, 0.36, 1)`), with reduced-motion clamping (`0.01ms`) when requested.

### Buttons
- **Shape:** Tactile `5px` radius with `2px` solid ink border (`#15140F`), minimum `48px` height (`11px 24px` padding), and bold `Zilla Slab` (`1rem`) label; header phone pill uses `999px` pill geometry with `44px` minimum height (`9px 18px` padding).
- **Primary:** Harissa crimson fill (`#BE3628`) with cream poster text (`#F7EDD8`) and an inset `1px` semi-translucent cream outline (`rgba(247, 237, 216, 0.65)` at `-5px` offset).
- **Hover / Focus:** Primary shifts to `#9B281C` with `translateY(-1px)`; outline button shifts from cream (`#F7EDD8`) to saffron marigold (`#EAA83A`) with `translateY(-1px)`; phone pill shifts from `#EAA83A` to `#D49121` with `translateY(-1px)`. Keyboard `:focus-visible` renders a `3px` solid outline (`#BE3628` on cream, `#EAA83A` inside night bands) with `3px` offset.
- **Secondary / Category Tabs:** Sharp `0px` `Zilla Slab` tabs (`44px` min-height, `9px 18px` padding, `2px` ink border) shifting to `#EAA83A` on hover and `#BE3628` with `#F7EDD8` text when active (`is-active`).

### Chips & Status Badges
- **Style:** Non-interactive status pills (`7px 12px` padding, `1.5px` ink border, `#EFE4CC` fill, `0px` radius) pair a `9px` circular live dot (`#39765B` when open, `#BE3628` when closed) with tabular Czech hours. Hero highlight chips (`5px 12px` padding, `4px` radius, `1.5px` ink border) frame key proof points cleanly, while dietary flags (`2px 8px` in `#EAA83A`, `#39765B`, `#BE3628`) and night-band amenity chips (`8px 14px` in `#2C1E28` with `#EAA83A` border) remain crisp rectangles (`0px`).
- **Interactive Filter Chips:** Taxonomy and gallery filter chips use `999px` pill geometry (`44px` min-height, `1.5px` ink border, `7px 14px` padding, `150ms cubic-bezier(0.22, 1, 0.36, 1)` transition), shifting to `#EFE4CC` on hover and inverting to `#15140F` ink fill with `#F7EDD8` text when pressed (`is-active`).

### Cards / Containers
- **Corner Style:** Strictly `0px` sharp corners across spotlight cards, generic poster panels, menu group boxes, gallery cards, rating poster, street plaque, and map schematic card.
- **Background:** Warm cream stock (`#F7EDD8`), shifting to `#EFE4CC` on hover for spotlight cards (`translateY(-2px)`) and resting on `#EFE4CC` for the map facade.
- **Shadow Strategy:** None (`box-shadow: none` across all states).
- **Border:** Double-ruled `2px` outer border + `-6px` inset `1px` outline on spotlight cards (crimson, marigold-deep, or teal variants), generic poster panels, hero street plaque (teal inset outline + mirrored scroll ornaments), and the marigold-framed rating poster; single `2px` ink frame on menu groups, gallery cards, and map card.
- **Internal Padding:** `26px 22px 22px` on spotlight cards (`98px` art track); `clamp(32px, 3.8vw, 40px) clamp(22px, 3vw, 34px) clamp(24px, 3vw, 32px)` on poster panels (clearing corner flourishes cleanly); `clamp(18px, 2.5vw, 28px)` on menu category groups; `24px` on the rating poster; `16px 14px` on the street plaque; `10px` inner matte on gallery cards.

### Navigation
- **Style & Typography:** Full-width cream bar bounded below by a `2px` solid ink border and inset `1px` hairline `::after` rule (`12px clamp(18px, 3vw, 44px)` padding). Brand wordmark renders in uppercase `Antonio` (`clamp(1.65rem, 2.3vw, 2.2rem)`); links use `Golos Text` `600` (`0.98rem`) with `44px` minimum target height and `2px` transparent bottom border.
- **States & Mobile Treatment:** Hover/focus shifts link text and bottom border to `#BE3628`. Below `900px`, links and live status/phone stack inside an absolute full-width cream poster drawer (`border-top` and `border-bottom: 2px solid #15140F`), triggered by a `44px` bordered `Menu` button paired with a compact marigold `Zavolat` pill.

### Signature Component: Tabular Menu Dish Row
- **Structure:** Asymmetric grid (`minmax(0, 1fr) auto`, or `88px minmax(0, 1fr) auto` when dish thumbnail is present) separated by `1px dashed rgba(21, 20, 15, 0.24)` rules (`16px 0` padding). Left column pairs `Zilla Slab` `700` dish title (`1.15rem`) inline with `0.82rem` portion tags and dietary flags above `68ch`-capped `Golos Text` description and allergens; right column locks right-aligned `Zilla Slab` tabular CZK price (`1.28rem`) above optional `#F4E0B5` verification tags. Collapses to a single vertical column with split price row at `≤640px`.

### Named Rules
**The 44px Street-Tap Floor Rule.** Every interactive link, tab, filter chip, pill, social button, and modal trigger enforces a `44px` minimum target height (`48px` on primary/outline CTA buttons) with explicit `3px` `:focus-visible` outlines and `prefers-reduced-motion` safety.

## Do's and Don'ts

### Do:
- **Do** use warm cream poster stock (`#F7EDD8`) for primary daytime surfaces and pair high-contrast charcoal ink (`#15140F`, 15.86:1; `#463D34`, 9.13:1) or calibrated spice accents (`#BE3628` at 4.82:1, `#39765B` at 4.61:1) to satisfy WCAG AA across every label.
- **Do** express depth solely through `2px` solid ink borders, `-6px` inset `1px` double outlines, flat cream-to-buff (`#EFE4CC`) or cream-to-highlight (`#F4E0B5`) paper shifts, and `1px–2px` mechanical hover lifts.
- **Do** preserve the self-hosted Czech `latin-ext` typography trio (`Antonio` uppercase display, `Zilla Slab` bold headers/CTAs, `Golos Text` body/labels) with `font-variant-numeric: tabular-nums` on every price, schedule row, phone number, and GPS coordinate.
- **Do** maintain at least `44px` interactive touch-target height (`48px` for primary/outline buttons) and enforce `:focus-visible` `3px` outlines in `#BE3628` on cream surfaces and `#EAA83A` (`8.59:1` AAA contrast) inside `#1F151C` night bands.
- **Do** mark unverified pricing, placeholder gallery motifs, and owner-editable prose honestly using flat `#F4E0B5` bordered banners and verification tags, and clamp transitions to `0.01ms` under `@media (prefers-reduced-motion: reduce)`.

### Don't:
- **Don't** introduce `box-shadow`, blur filters, soft gradients, 3D bevels, dark-neon kebab clichés, or heavy rounded card corners (`≥8px`)—structural frames stay sharp (`0px`), CTA buttons/chips stay at `5px`/`4px`, and `999px` pills are reserved strictly for the phone CTA and filter chips.
- **Don't** use burnt saffron (`#D49121`) for body copy or functional icons over `#F7EDD8` cream (2.29:1 contrast), place harissa crimson (`#BE3628`) text directly onto `#F4E0B5` highlight surfaces (4.32:1), or leave crimson focus/text ink over `#1F151C` aubergine night bands (3.17:1 contrast).
- **Don't** substitute Unicode emoji, external icon libraries, or unbundled Google/CDN fonts—all UI icons, corner flourishes, plaque scrolls, and Push Pin artwork ship as inline SVGs alongside local `WOFF2` fonts.
- **Don't** ship interactive filter pills or buttons shorter than `44px` or omit smooth `150ms cubic-bezier(0.22, 1, 0.36, 1)` hover/focus transitions.
