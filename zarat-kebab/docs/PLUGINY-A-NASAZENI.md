# Doporučené pluginy a popis nasazení na produkční hosting

## 1. Seznam pluginů (důvěryhodné a minimální)

Samotná šablona **Zarat Kebab nevyžaduje žádný externí plugin** — veškerá správa menu, galerie, otevírací doby, kontaktů, Open Graph, sitemap a Schema.org/Restaurant je vestavěna přímo v jádru šablony. Tím odpadá riziko nekompatibility nebo napadení neudržovanými pluginy.

Pro dlouhodobý produkční provoz na vlastní doméně doporučujeme nainstalovat pouze tyto **volitelné, prověřené a aktivně udržované pluginy**:

| Plugin | Účel | Nutnost | Poznámka |
|---|---|---|---|
| **WP Super Cache** nebo **LiteSpeed Cache** (na LiteSpeed hostingu) | Rychlé kešování stránek | Doporučeno | Pozor: živý status „Otevřeno/Zavřeno“ se dopočítává v prohlížeči přes JavaScript, takže funguje správně i s agresivní cache! |
| **UpdraftPlus** | Automatické zálohy databáze a médií | Doporučeno | Pravidelné týdenní zálohy na externí úložiště (např. Google Drive). |
| **Limit Login Attempts Reloaded** (příp. ochrana přímo na hostingu) | Ochrana přihlášení `/wp-admin/` před hrubou silou | Doporučeno | Omezí počet neúspěšných pokusů o heslo. |
| **Converter for Media** (volitelně) | Automatický převod JPG/PNG do WebP/AVIF | Volitelné | Nové verze WordPressu podporují WebP nativně; plugin pomůže při nahrávání fotek přímo z mobilu. |

### Čemu se vyhnout
- **Neinstalujte** page buildery (Elementor, Divi, WPBakery) — zpomalují Core Web Vitals a duplikují stylování.
- **Neinstalujte** těžké SEO balíky (Yoast/RankMath) pouze kvůli základním metadatům — šablona již generuje čisté lokální SEO meta tagy, Open Graph, `robots.txt` i kompletní dynamickou `Schema.org/Restaurant` s menu. (Pokud byste později přesto aktivovali externí SEO plugin, zkontrolujte vypnutí duplicitního OG/Schema výstupu.)

---

## 2. Nasazení na vlastní doménu a hosting (krok za krokem)

Postup platí pro běžné české hostingy (Wedos, Český hosting, Forpsi, Active24, Vas-hosting apod.):

1. **Doména a SSL certifikát (HTTPS):**
   - Připojte doménu k hostingu a v administraci hostingu zapněte bezplatný SSL certifikát **Let's Encrypt**.
   - Vynutťe přesměrování z `http://` na `https://`.
2. **Instalace čistého WordPressu a databáze:**
   - Vytvořte databázi MySQL/MariaDB (kódování `utf8mb4_unicode_ci`) a nainstalujte WordPress (přes 1-klik instalátor hostingu nebo ručně).
   - Nastavte **PHP 8.2** (nebo novější) a vypněte v administraci hostingu nepotřebné staré verze PHP.
3. **Bezpečná konfigurace `wp-config.php`:**
   - Ujistěte se, že `WP_DEBUG` a `WP_DEBUG_DISPLAY` jsou na produkci nastaveny na `false`:
     ```php
     define( 'WP_DEBUG', false );
     define( 'WP_DEBUG_DISPLAY', false );
     define( 'DISALLOW_FILE_EDIT', true );
     ```
   - `DISALLOW_FILE_EDIT` zakáže úpravu PHP kódu z administrace, čímž chrání web i při případném kompromitování účtu.
   - Používejte vlastní jedinečný prefix tabulek databáze (ne výchozí `wp_`) a unikátní bezpečnostní klíče (`AUTH_KEY` atd.).
4. **Omezení uživatelských práv:**
   - Pro běžné denní úpravy jídelního lístku a fotek stačí majiteli účet s rolí **Editor** (pro editaci menu a galerie) nebo **Administrator** (pokud upravuje i nastavení v sekci *Zarat Kebab*). Nikdy nepoužívejte přihlašovací jméno `admin` a nastavte silné heslo + případně dvoufázové ověření.
5. **Nahrání a aktivace šablony `zarat-kebab.zip`:**
   - Nahrajte šablonu přes **Vzhled → Šablony → Nahrát šablonu** a aktivujte ji.
   - Zkontrolujte v **Zarat Kebab → SEO & Kontrola**, že jsou doplněny reálné ceny, aktuální otevírací doba, vlastní fotky v galerii a e-mail/Instagram.
6. **Ověření po spuštění na doméně:**
   - Zkontrolujte `https://vasedomena.cz/robots.txt` a `https://vasedomena.cz/wp-sitemap.xml`.
   - Otestujte strukturovaná data přes [Google Rich Results Test](https://search.google.com/test/rich-results).
   - Změřte rychlost a Core Web Vitals přes [PageSpeed Insights](https://pagespeed.web.dev/).
   - Přidejte odkaz na nový web do profilu **Google Business Profile**, **Firmy.cz / Mapy.com**, **Můj Jičín** a na **Facebook stránku Zarat Kebab**.
