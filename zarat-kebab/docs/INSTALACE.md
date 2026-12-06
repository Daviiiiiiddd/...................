# Návod na instalaci WordPress šablony Zarat Kebab

Tato šablona je navržena tak, aby ji bylo možné nainstalovat na jakýkoli běžný WordPress (verze 6.4+ a PHP 8.1+) během několika minut bez nutnosti instalovat externí page buildery nebo další pluginy.

## 1. Požadavky na systém
- **WordPress:** 6.4 nebo novější (doporučeno v češtině `Čeština`)
- **PHP:** 8.1 / 8.2 / 8.3
- **Databáze:** MySQL 8.0+ nebo MariaDB 10.6+
- **Node.js:** na produkčním serveru **není potřeba** (TypeScript je již předkompilován do `assets/js/main.js`).

## 2. Instalace přes administraci WordPressu (doporučeno)
1. Přihlaste se do administrace WordPressu (`/wp-admin/`).
2. V levém menu klikněte na **Vzhled → Šablony**.
3. Nahoře klikněte na **Přidat novou šablonu** a poté na **Nahrát šablonu**.
4. Vyberte připravený soubor **`zarat-kebab.zip`** a klikněte na **Instalovat nyní**.
5. Po dokončení nahrávání klikněte na **Aktivovat**.

## 3. Alternativní instalace přes FTP / SFTP
1. Rozbalte archiv `zarat-kebab.zip` (nebo zkopírujte složku `zarat-kebab/`).
2. Pomocí FTP klienta (např. FileZilla) nahrajte celou složku `zarat-kebab` do adresáře `/wp-content/themes/zarat-kebab/` na vašem hostingu.
3. V administraci WordPressu přejděte na **Vzhled → Šablony** a aktivujte šablonu **Zarat Kebab**.

## 4. Co se stane automaticky po aktivaci
Po aktivaci šablony se jednorázově a bezpečně spustí výchozí inicializace (`inc/demo-seeder.php`), která vytvoří:
- **6 kategorií jídel** (*Döner*, *Dürüm*, *Kebab Box*, *Kebab Talíř*, *Vegetariánské & Falafel*, *Nápoje*),
- **orientační položky jídelního lístku** jasně označené stavem **„K ověření“**,
- **ukázkové položky fotogalerie** označené jako **„Ukázkový motiv“**,
- **100% ověřené kontakty** (Židovská 69, vchod z Palackého ulice, GPS `50.4378481, 15.3519061`, telefon `+420 721 830 303`, IČO `07252781`, Facebook, Po–So `11:00–22:00`).

> **Poznámka:** Pokud šablona běží již na existujícím WordPressu, zkontrolujte v **Nastavení → Čtení**, že úvodní stránka zobrazuje *Nejnovější příspěvky* nebo zvolenou *Statickou stránku* — šablona `front-page.php` se v obou případech použije automaticky pro hlavní prezentaci.

## 5. Kontrola trvalých odkazů (Permalinks) a jazyka
1. V **Nastavení → Obecné** ověřte:
   - **Jazyk webu:** Čeština
   - **Časové pásmo:** Praha (`Europe/Prague`) — důležité pro přesné zobrazování živého stavu *Otevřeno / Zavřeno*.
2. V **Nastavení → Trvalé odkazy** vyberte **Název příspěvku** a uložte.
