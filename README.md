# Zarat Kebab Jičín – Vlastní WordPress šablona

Kompletní informační a prezentační webová prezentace pro bistro **Zarat Kebab** v centru Jičína (`Židovská 69`, vchod z `Palackého ulice`), vytvořená jako samostatná vlastní WordPress šablona **`zarat-kebab`** ve vizuálním stylu **Push Pin Plakát**.

## Klíčové soubory projektu

- `zarat-kebab/` – kompletní zdrojový kód instalovatelné WordPress šablony
- `zarat-kebab.zip` – instalační balíček připravený k nahrání do WordPressu (**Vzhled → Šablony → Nahrát šablonu**)
- `zarat-kebab/docs/INSTALACE.md` – postup instalace šablony
- `zarat-kebab/docs/SPRAVA-OBSAHU.md` – uživatelský manuál pro majitele (úprava cen, menu, fotek, otevírací doby)
- `zarat-kebab/docs/PLUGINY-A-NASAZENI.md` – doporučené pluginy a checklist nasazení na produkční hosting
- `PRODUCT.md` a `DESIGN.md` – produktová specifikace a dokumentace vizuálního systému

## Architektura šablony

- **Backend:** Čisté modulární PHP 8.1+ (`inc/cpt-menu.php`, `inc/cpt-gallery.php`, `inc/admin-settings.php`, `inc/admin-ux.php`, `inc/seo-schema.php`, `inc/security.php`, `inc/demo-seeder.php`).
- **Frontend:** Sémantické HTML5 (`header.php`, `front-page.php`, `template-parts/*.php`), samohostovaná písma WOFF2 (`Antonio`, `Zilla Slab`, `Golos Text`), plochý CSS systém bez externích frameworků (`assets/css/main.css`) a čistý TypeScript (`src/ts/*.ts`) zkompilovaný do bez-závislostního `assets/js/main.js`.
- **Správa obsahu bez kódu:**
  - **Jídelní lístek** (CPT `zarat_menu_item` + taxonomie `zarat_menu_category`) vč. Rychlých úprav ceny a štítků `K ověření`.
  - **Fotogalerie** (CPT `zarat_gallery_item` + taxonomie `zarat_gallery_group`) s přístupným lightboxem.
  - **Zarat Kebab** (nativní Settings API stránka rozdělená do 6 přehledných záložek + výběr fotek přes Knihovnu médií).

## Vývojové příkazy (volitelné při úpravách TS)

```bash
cd zarat-kebab
node scripts/build-js.mjs
```

Produkční hosting vyžaduje pouze standardní PHP + WordPress; Node.js na serveru není potřeba.
