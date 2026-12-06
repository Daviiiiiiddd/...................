<?php
/**
 * Vykreslí právní dokument: Zásady ochrany osobních údajů (GDPR & Cookies)
 * nebo Povinné údaje (§ 435 OZ), podmínky užívání a mimosoudní řešení sporů (ČOI).
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$override_doc   = (string) get_query_var( 'zarat_legal_doc_override', '' );
$doc            = '' !== $override_doc ? $override_doc : zarat_get_current_legal_doc();
if ( ! in_array( $doc, array( 'gdpr', 'podminky' ), true ) ) {
	$doc = 'gdpr';
}

$brand          = (string) ( $zarat_settings['brand_name'] ?? 'Zarat Kebab' );
$operator       = (string) ( $zarat_settings['operator_name'] ?? 'Akram Karoui' );
$seat           = (string) ( $zarat_settings['operator_seat'] ?? 'Karlovo nám. 51/40, Vnitřní Město, 674 01 Třebíč' );
$ico            = (string) ( $zarat_settings['ico'] ?? '07252781' );
$dic            = trim( (string) ( $zarat_settings['dic'] ?? '' ) );
$register       = (string) ( $zarat_settings['trade_register'] ?? 'Podnikatel je zapsán v živnostenském rejstříku (RŽP).' );
$premise        = trim( (string) ( $zarat_settings['street'] ?? 'Židovská 69' ) . ', ' . (string) ( $zarat_settings['city_zip'] ?? '506 01 Jičín – Staré Město' ) );
$entrance       = (string) ( $zarat_settings['entrance_note'] ?? 'Vchod do provozovny je z Palackého ulice' );
$phone          = (string) ( $zarat_settings['phone'] ?? '+420 721 830 303' );
$tel_href       = zarat_phone_href( $phone );
$privacy_email  = trim( (string) ( $zarat_settings['privacy_email'] ?? '' ) );
if ( '' === $privacy_email ) {
	$privacy_email = trim( (string) ( $zarat_settings['email'] ?? '' ) );
}
$custom_note    = trim( (string) ( $zarat_settings['custom_legal_note'] ?? '' ) );
$cookie_mode    = (string) ( $zarat_settings['cookie_banner_mode'] ?? 'technical_only' );
?>
<section class="zarat-section zarat-legal-section" aria-labelledby="zarat-legal-heading">
	<div class="zarat-container zarat-legal-container">
		<div class="zarat-legal-nav" aria-label="<?php esc_attr_e( 'Právní dokumenty', 'zarat-kebab' ); ?>">
			<a class="zarat-btn-outline" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				&larr; <?php esc_html_e( 'Zpět na hlavní stránku', 'zarat-kebab' ); ?>
			</a>
			<div class="zarat-legal-switcher">
				<a class="zarat-tab-btn <?php echo 'gdpr' === $doc ? 'is-active' : ''; ?>" href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>">
					<?php esc_html_e( 'Ochrana soukromí & Cookies', 'zarat-kebab' ); ?>
				</a>
				<a class="zarat-tab-btn <?php echo 'podminky' === $doc ? 'is-active' : ''; ?>" href="<?php echo esc_url( zarat_get_legal_url( 'podminky' ) ); ?>">
					<?php esc_html_e( 'Povinné údaje & Spotřebitelské informace', 'zarat-kebab' ); ?>
				</a>
			</div>
		</div>

		<article class="zarat-poster-panel zarat-legal-article">
			<span class="zarat-flourish-tl"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<span class="zarat-flourish-tr"><?php echo zarat_svg_corner_flourish(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>

			<?php if ( 'gdpr' === $doc ) : ?>
				<h1 id="zarat-legal-heading"><?php esc_html_e( 'Zásady ochrany osobních údajů (GDPR) & Cookies', 'zarat-kebab' ); ?></h1>
				<p class="zarat-legal-lead">
					<?php esc_html_e( 'Tento dokument vysvětluje, jak provozovatel webu nakládá s osobními údaji a soubory cookies v souladu s nařízením GDPR (EU) 2016/679 a § 89 odst. 3 zákona č. 127/2005 Sb., o elektronických komunikacích.', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '1. Správce osobních údajů', 'zarat-kebab' ); ?></h2>
				<ul class="zarat-legal-list">
					<li><strong><?php esc_html_e( 'Podnikatel:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $operator ); ?> (<?php echo esc_html( $brand ); ?>)</li>
					<li><strong><?php esc_html_e( 'IČO:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $ico ); ?><?php echo '' !== $dic ? ' · ' . esc_html__( 'DIČ:', 'zarat-kebab' ) . ' ' . esc_html( $dic ) : ''; ?></li>
					<li><strong><?php esc_html_e( 'Sídlo / místo podnikání:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $seat ); ?></li>
					<li><strong><?php esc_html_e( 'Provozovna:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $premise . ' (' . $entrance . ')' ); ?></li>
					<li><strong><?php esc_html_e( 'Evidence:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $register ); ?></li>
					<?php if ( $tel_href ) : ?>
						<li><strong><?php esc_html_e( 'Telefon:', 'zarat-kebab' ); ?></strong> <a class="zarat-inline-link" href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== $privacy_email ) : ?>
						<li><strong><?php esc_html_e( 'E-mail:', 'zarat-kebab' ); ?></strong> <a class="zarat-inline-link" href="<?php echo esc_url( 'mailto:' . $privacy_email ); ?>"><?php echo esc_html( $privacy_email ); ?></a></li>
					<?php endif; ?>
				</ul>

				<h2><?php esc_html_e( '2. Rozsah a účel zpracování na tomto informačním webu', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Tento web slouží výhradně jako informační prezentace provozovny Zarat Kebab v Jičíně. Neobsahuje e-shop, uživatelské účty, diskusní komentáře ani kontaktní formulář s ukládáním osobních dat do databáze.', 'zarat-kebab' ); ?>
				</p>
				<p>
					<?php esc_html_e( 'Při běžné návštěvě webu jsou zpracovávány pouze technické provozní záznamy serveru (IP adresa, datum a čas požadavku, typ prohlížeče), a to na základě oprávněného zájmu správce dle čl. 6 odst. 1 písm. f) GDPR za účelem zajištění bezpečnosti a spolehlivého chodu webu. Použitá písma webu jsou hostována přímo na vlastním serveru bez odesílání požadavků třetím stranám (Google Fonts apod.).', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '3. Soubory cookies a místní úložiště', 'zarat-kebab' ); ?></h2>
				<?php if ( 'consent_banner' === $cookie_mode ) : ?>
					<p>
						<?php esc_html_e( 'Web rozlišuje technicky nezbytné cookies (zajišťující základní funkčnost a uložení vaší volby soukromí) a volitelné externí/měřicí prvky, které jsou aktivovány výhradně po vašem výslovném aktivním souhlasu.', 'zarat-kebab' ); ?>
					</p>
				<?php else : ?>
					<p>
						<?php esc_html_e( 'Web ve výchozím nastavení nepoužívá žádné marketingové, reklamní ani analytické cookies třetích stran. V souladu s § 89 odst. 3 zákona č. 127/2005 Sb. a metodikou ÚOOÚ proto není pro běžné prohlížení vyžadován souhlas s reklamním sledováním. Technické cookies systému WordPress se uplatní pouze pro přihlášeného správce webu nebo k uložení vaší volby zobrazení mapy.', 'zarat-kebab' ); ?>
					</p>
				<?php endif; ?>
				<p>
					<button type="button" class="zarat-btn-outline" data-cookie-settings-open>
						<?php esc_html_e( 'Otevřít nastavení soukromí a cookies', 'zarat-kebab' ); ?>
					</button>
				</p>

				<h2><?php esc_html_e( '4. Externí mapa OpenStreetMap a odkazy na třetí strany', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Vložená interaktivní mapa OpenStreetMap (openstreetmap.org) je na stránce chráněna dvoukrokovým načtením. Při prvním zobrazení webu se k externím serverům nepřipojujeme. Teprve po vašem aktivním kliknutí na „Načíst interaktivní mapu“ (případně po udělení souhlasu v nastavení soukromí) naváže prohlížeč spojení se servery OpenStreetMap Foundation a předá jim vaši IP adresu a technické údaje prohlížeče.', 'zarat-kebab' ); ?>
				</p>
				<p>
					<?php esc_html_e( 'Odkazy směřující na externí portály (Mapy.com, Google Mapy, Facebook, Instagram, Jídlo pod nos) vedou mimo náš web a zpracování údajů na těchto platformách se řídí zásadami ochrany soukromí jejich provozovatelů.', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '5. Vaše práva a dozorový orgán', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Podle GDPR máte právo požadovat přístup ke svým osobním údajům, jejich opravu nebo výmaz, omezení zpracování, vznést námitku proti zpracování a podat stížnost u dozorového úřadu, kterým je Úřad pro ochranu osobních údajů (ÚOOÚ), Pplk. Sochora 27, 170 00 Praha 7, web:', 'zarat-kebab' ); ?>
					<a class="zarat-inline-link" href="https://uoou.gov.cz/" target="_blank" rel="noopener noreferrer">uoou.gov.cz</a>.
				</p>

			<?php else : ?>
				<h1 id="zarat-legal-heading"><?php esc_html_e( 'Povinné údaje, podmínky užívání & Spotřebitelské informace', 'zarat-kebab' ); ?></h1>
				<p class="zarat-legal-lead">
					<?php esc_html_e( 'Přehled zákonných údajů podnikatele podle § 435 občanského zákoníku, právního charakteru této webové prezentace, označování alergenů a informací o mimosoudním řešení sporů podle § 14 zákona č. 634/1992 Sb.', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '1. Identifikační údaje podnikatele (§ 435 zákona č. 89/2012 Sb.)', 'zarat-kebab' ); ?></h2>
				<ul class="zarat-legal-list">
					<li><strong><?php esc_html_e( 'Obchodní firma / jméno a příjmení:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $operator ); ?> (<?php esc_html_e( 'fyzická osoba podnikající dle živnostenského zákona', 'zarat-kebab' ); ?>)</li>
					<li><strong><?php esc_html_e( 'Sídlo / místo podnikání:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $seat ); ?></li>
					<li><strong><?php esc_html_e( 'IČO:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $ico ); ?></li>
					<?php if ( '' !== $dic ) : ?>
						<li><strong><?php esc_html_e( 'DIČ:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $dic ); ?></li>
					<?php endif; ?>
					<li><strong><?php esc_html_e( 'Zápis v evidenci:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $register ); ?></li>
					<li><strong><?php esc_html_e( 'Provozovna:', 'zarat-kebab' ); ?></strong> <?php echo esc_html( $brand . ', ' . $premise . ' (' . $entrance . ')' ); ?></li>
					<?php if ( $tel_href ) : ?>
						<li><strong><?php esc_html_e( 'Telefonický kontakt:', 'zarat-kebab' ); ?></strong> <a class="zarat-inline-link" href="<?php echo esc_url( $tel_href ); ?>"><?php echo esc_html( $phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== $privacy_email ) : ?>
						<li><strong><?php esc_html_e( 'E-mail:', 'zarat-kebab' ); ?></strong> <a class="zarat-inline-link" href="<?php echo esc_url( 'mailto:' . $privacy_email ); ?>"><?php echo esc_html( $privacy_email ); ?></a></li>
					<?php endif; ?>
				</ul>

				<h2><?php esc_html_e( '2. Povaha webu a platnost nabídky (nejde o e-shop)', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Tyto internetové stránky slouží výhradně k informační prezentaci podniku Zarat Kebab v Jičíně. Uvedený jídelní lístek a ceny nemají charakter závazné nabídky ani návrhu na uzavření smlouvy ve smyslu § 1732 odst. 2 občanského zákoníku a prostřednictvím tohoto webu nevznikají online kupní smlouvy.', 'zarat-kebab' ); ?>
				</p>
				<p>
					<?php esc_html_e( 'Kupní smlouva na pokrmy a nápoje je uzavírána osobně při objednávce na provozovně (kde jsou závazně vyvěšeny aktuální konečné ceny v Kč) nebo prostřednictvím externích rozvozových portálů třetích stran (např. Jídlo pod nos), jejichž obchodní podmínky, ceny doručení a reklamační pravidla platí pro objednávky uskutečněné na daném portálu.', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '3. Informace o alergenech a složení pokrmů', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'V souladu s nařízením (EU) č. 1169/2011, zákonem č. 110/1997 Sb. (§ 9a) a vyhláškou č. 417/2016 Sb. (§ 7) jsou aktuální a závazné informace o obsažených alergenech v konkrétním pokrmu k dispozici přímo na provozovně a na vyžádání vám je sdělí obsluha před uskutečněním objednávky. Seznam 14 sledovaných alergenů je rovněž přehledně uveden přímo v sekci Jídelní lístek.', 'zarat-kebab' ); ?>
				</p>

				<h2><?php esc_html_e( '4. Mimosoudní řešení spotřebitelských sporů (ADR) a dozorové orgány', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Podle § 14 zákona č. 634/1992 Sb., o ochraně spotřebitele, má spotřebitel v případě vzniku sporu z kupní smlouvy právo na mimosoudní řešení spotřebitelského sporu. Věcně příslušným subjektem pro oblast stravovacích služeb je Česká obchodní inspekce (ČOI), Ústřední inspektorát – oddělení ADR, Gorazdova 1969/24, 120 00 Praha 2, internetové stránky:', 'zarat-kebab' ); ?>
					<a class="zarat-inline-link" href="https://www.coi.cz/" target="_blank" rel="noopener noreferrer">www.coi.cz</a>
					(<?php esc_html_e( 'ADR portál:', 'zarat-kebab' ); ?>
					<a class="zarat-inline-link" href="https://adr.coi.cz/cs" target="_blank" rel="noopener noreferrer">adr.coi.cz/cs</a>).
				</p>
				<ul class="zarat-legal-list">
					<li><strong><?php esc_html_e( 'Potraviny, hygiena a alergeny:', 'zarat-kebab' ); ?></strong> <?php esc_html_e( 'Státní zemědělská a potravinářská inspekce (SZPI) / Krajská hygienická stanice (KHS)', 'zarat-kebab' ); ?></li>
					<li><strong><?php esc_html_e( 'Ochrana spotřebitele a označování cen:', 'zarat-kebab' ); ?></strong> <?php esc_html_e( 'Česká obchodní inspekce (ČOI)', 'zarat-kebab' ); ?></li>
					<li><strong><?php esc_html_e( 'Živnostenské podnikání:', 'zarat-kebab' ); ?></strong> <?php esc_html_e( 'Příslušný obecní živnostenský úřad', 'zarat-kebab' ); ?></li>
					<li><strong><?php esc_html_e( 'Ochrana osobních údajů:', 'zarat-kebab' ); ?></strong> <?php esc_html_e( 'Úřad pro ochranu osobních údajů (ÚOOÚ)', 'zarat-kebab' ); ?></li>
				</ul>

				<h2><?php esc_html_e( '5. Autorská práva a odkazy na třetí strany', 'zarat-kebab' ); ?></h2>
				<p>
					<?php esc_html_e( 'Texty, fotografie, ilustrace a grafické zpracování tohoto webu podléhají ochraně podle autorského zákona. Názvy služeb a platforem třetích stran (Mapy.com, Google Mapy, OpenStreetMap, Facebook, Instagram, Jídlo pod nos, Pluxee) jsou označeními jejich příslušných vlastníků. Provozovatel nenese odpovědnost za obsah a dostupnost externích webů, na které stránky odkazují.', 'zarat-kebab' ); ?>
				</p>

				<?php if ( '' !== $custom_note ) : ?>
					<h2><?php esc_html_e( '6. Doplňková ustanovení provozovatele', 'zarat-kebab' ); ?></h2>
					<p><?php echo nl2br( esc_html( $custom_note ) ); ?></p>
				<?php endif; ?>
			<?php endif; ?>
		</article>
	</div>
</section>
