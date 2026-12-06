# Návod na správu obsahu pro majitele (bez znalosti programování)

Celá administrativa webu je přehledně rozdělená do tří míst v levém menu WordPressu: **Jídelní lístek**, **Fotogalerie** a **Zarat Kebab**. Vzhled stránek, barvy ani rozvržení není možné náhodnými úpravami rozbít.

---

## 1. Jak změnit cenu jídla (za 10 sekund)
1. Přihlaste se do WordPress administrace (`/wp-admin/`).
2. V levém menu klikněte na **Jídelní lístek**.
3. V tabulce okamžitě vidíte název pokrmu, kategorii, aktuální **Cenu** a štítek stavu (**Ověřeno** nebo žlutý **K ověření**).
4. **Rychlá varianta:** Najeďte myší na název jídla, klikněte na **Rychlé úpravy**, přepište číslo v poli **Cena (Kč)**, zaškrtněte *Označit cenu jako ověřenou* a klikněte na **Aktualizovat**.
5. **Plná úprava:** Klikněte přímo na název jídla -> v boxu **Parametry pokrmu** změňte cenu, velikost porce, popis surovin, alergeny nebo příznaky (*Oblíbené*, *Vegetariánské*, *Pikantní*) -> odškrtněte *Vyžaduje kontrolu majitele* -> vpravo klikněte na **Aktualizovat**.
6. Nová cena se ihned zobrazí na webu.

## 2. Jak přidat nové jídlo nebo skrýt vyprodané jídlo
- **Přidání:** Klikněte na **Jídelní lístek → Přidat jídlo** -> zadejte název, parametry v boxu níže, vpravo vyberte kategorii (**Kategorie jídel**) a případně nahrajte **Fotografii jídla** -> klikněte na **Publikovat**.
- **Dočasné skrytí:** Otevřete pokrm a odškrtněte volbu *Aktivní na webu* (nemusíte položku mazat).
- **Správa kategorií:** V **Jídelní lístek → Kategorie jídel** lze přidávat, přejmenovávat a řadit kategorie pomocí pole **Pořadí zobrazení** (menší číslo = dřívější pozice v menu).

## 3. Jak nahrát reálné fotografie jídel a provozovny
1. V levém menu klikněte na **Fotogalerie**.
2. Úvodní ukázkové položky jsou označené jako **Ukázka k výměně**. Stačí jednu z nich otevřít, vpravo kliknout na **Vybrat nebo nahrát fotografii** a vybrat vlastní fotku z počítače.
3. Dole v boxu odškrtněte pole *Ukázkový náhled* a uložte změny tlačítkem **Aktualizovat**.
4. Další snímky přidáte přes **Fotogalerie → Nahrát fotografii** (vyberte skupinu *Jídlo* nebo *Provozovna* a doplňte krátký popisek).

> **Tip pro kvalitu a rychlost:** Před nahráním doporučujeme fotky z mobilu zmenšit na šířku přibližně 1200–1600 px (formát JPG nebo WebP). WordPress automaticky vytvoří responzivní náhledy a zapne líné načítání (`lazy loading`).

## 4. Jak upravit texty, otevírací dobu, kontakty a sociální sítě
V levém menu otevřete položku **Zarat Kebab**. Najdete zde šest přehledných záložek:
- **Úvodní sekce:** Hlavní nadpis, krátký text pod nadpisem, popisky tří horních odznaků a možnost nahrát vlastní úvodní fotografii.
- **O nás & Služby:** Příběh podniku (nezapomeňte zaškrtnout *Text sekce O nás je zkontrolován*), fotka provozovny, hodnocení zákazníků a přepínače služeb (platba kartou, Pluxee, Wi-Fi, bezbariérový přístup).
- **Otevírací doba:** Tabulka Pondělí–Neděle s časy Od–Do a zaškrtávátkem *Zavřeno*. Podle této tabulky se automaticky přepíná odznak **Právě otevřeno / Zavřeno** v hlavičce webu i strukturovaná data pro Google.
- **Kontakty & Mapa:** Adresa, upřesnění vchodu z Palackého ulice, telefon, e-mail, IČO, GPS souřadnice a odkazy na Mapy.com / Google Mapy.
- **Sociální sítě & Rozvoz:** Odkazy na Facebook, Instagram (jakmile jej doplníte, ikona se na webu sama zobrazí) a rozvozovou službu *Jídlo pod nos*.
- **SEO & Kontrola:** Náhled titulku a popisu pro Google, Open Graph obrázek pro sdílení na Facebooku a přehledný **Kontrolní seznam** všech neověřených údajů.
