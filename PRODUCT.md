# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Classic custom WordPress theme (`zarat-kebab`): PHP 8.2+, semantic HTML5, modern modular CSS, and TypeScript (`src/ts/`) compiled during build into dependency-free static `assets/js/main.js` so production hosting runs on standard PHP + MySQL/MariaDB WordPress without Node.js or page-builder plugins.

## Users

Primary visitors: residents, students, commuters, and tourists in Jičín searching on mobile or desktop for Zarat Kebab's menu, current open/closed status, exact location and entrance from Palackého Street (`Židovská 69`), phone contact (`+420 721 830 303`), and local delivery link.
Secondary user: the non-technical restaurant owner/operator managing dishes, CZK prices, categories, photos, opening hours, contact details, and section copy inside WordPress admin (`wp-admin`).

## Product Purpose

Informational and brand showcase website for Zarat Kebab in Jičín (explicitly not an e-shop or checkout ordering platform). Success means visitors immediately grasp the menu and quality reputation, easily locate the Palackého Street entrance and live opening status, and the owner can safely update prices, dishes, opening hours, and photos in WordPress without touching code or breaking the design.

## Positioning

Highly rated (4.6–4.8/5 across Mapy.com and Firmy.cz) independent kebab bistro in Jičín's historic center (`Židovská 69`, entrance from `Palackého ulice`), operated by Akram Karoui (IČO `07252781`, Jičín establishment registered since September 2025; operator also runs *Mazarat Kebab & Pizza* in Třebíč), recognized by guests for generous portions, fresh salads, homemade fries, cleanliness, card and Pluxee benefit acceptance, Wi-Fi, barrier-free access, and friendly personal service.

## Operating Context

- Location: Židovská 69, 506 01 Jičín – Staré Město (entrance on Palackého ulice), GPS `50.4378481N, 15.3519061E`.
- Hours: Monday–Saturday `11:00–22:00` (Sunday closed; local delivery portal `jidlopodnos.cz` lists delivery hours until `21:30`).
- Services: dine-in and takeaway, card payment, Pluxee/Sodexo acceptance, Wi-Fi, wheelchair access, local delivery via `jidlopodnos.cz`.
- CMS workflow: Czech WordPress admin with dedicated `Jídelní lístek` CPT + `Kategorie jídel` taxonomy, `Fotogalerie` CPT, and `Zarat Kebab` Settings API options page.

## Capabilities and Constraints

- Purely informational restaurant site (no shopping cart or online checkout).
- Installable standalone custom WordPress theme (`zarat-kebab`), no dependency on unmaintained or paid plugins.
- Strict WordPress security: role/capability checks, nonces, input sanitization, output escaping, safe database queries, no unsafe PHP functions, no exposed secrets.
- Full SEO & performance: SEO meta tags, Open Graph, XML sitemap support, `robots.txt`, dynamic `Schema.org/Restaurant` JSON-LD, local Jičín SEO, image optimization, lazy loading, Core Web Vitals optimization, mobile-first responsiveness.
- Truthfulness guardrail: only 100% verified facts are presented as verified; unverified details (full Jičín price list, meat/sauce options, allergens, email, Instagram, brand story, and sample photos) must be included in starter/demo setup clearly marked for owner verification/replacement (`[K ověření]`).

## Brand Commitments

- Name: **Zarat Kebab** (also referenced as *Zarat kebab*).
- Language: Czech (`cs_CZ`).
- Never fabricate prices, testimonials, history, or unverified claims; preserve design integrity even when owner edits content in WordPress.

## Evidence on Hand

- Verified directories & registries: `mujjicin.info`, `mapy.com` (`https://en.mapy.com/s/celozucuba`), `firmy.cz`, `jidlopodnos.cz`, `kurzy.cz` (IČO `07252781`, Židovská 69 Jičín from 09/2025), `pluxee.cz`, `waze.com` (Facebook `https://www.facebook.com/profile.php?id=61579712503492`).
- Explicit absences requiring owner verification/completion: verified per-item Jičín menu prices and weights (indexed delivery items show tentative pricing alongside a `Mazarat` item name), complete drink/sauce/meat lists, allergen numbers, official email address, Instagram/TikTok accounts, licensed photography of interior/entrance/food (starter sample images must be labeled for replacement in WP admin), and owner-written brand story.

## Product Principles

1. **Zero-friction local wayfinding:** Mobile visitors in Jičín get immediate clarity on live open status, entrance location on Palackého Street, one-tap calling, and map navigation.
2. **Truthful transparency:** Verified facts lead; unverified prices, copy, and sample images are explicitly flagged for owner review rather than disguised as verified truth.
3. **Owner-proof CMS editing:** Changing a dish price, uploading a photo, or updating hours takes seconds in native Czech WP admin screens without risking layout regressions.
4. **Standard Czech hosting readiness:** Zero server-side Node.js runtime, zero paid plugin dependencies, clean installable ZIP and complete documentation.

## Accessibility & Inclusion

WCAG 2.1 AA color contrast, semantic HTML5 landmarks, keyboard-accessible navigation and interactive menu/gallery controls, visible focus states, screen-reader support in Czech, and explicit highlighting of the bistro's barrier-free access (`bezbariérový přístup`).
