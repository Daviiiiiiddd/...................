<?php
/**
 * Patička webu Zarat Kebab.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zarat_settings = zarat_get_settings();
$zarat_phone    = (string) ( $zarat_settings['phone'] ?? '+420 721 830 303' );
$zarat_tel_href = zarat_phone_href( $zarat_phone );
$zarat_seat     = (string) ( $zarat_settings['operator_seat'] ?? 'Karlovo nám. 51/40, Vnitřní Město, 674 01 Třebíč' );
$zarat_dic      = trim( (string) ( $zarat_settings['dic'] ?? '' ) );
$zarat_register = (string) ( $zarat_settings['trade_register'] ?? 'Podnikatel je zapsán v živnostenském rejstříku (RŽP).' );
$cookie_mode    = (string) ( $zarat_settings['cookie_banner_mode'] ?? 'technical_only' );
?>
	<footer class="zarat-footer" role="contentinfo">
		<div class="zarat-container zarat-footer-grid">
			<div class="zarat-footer-brand">
				<span class="zarat-footer-wordmark"><?php echo esc_html( (string) $zarat_settings['brand_name'] ); ?></span>
				<p class="zarat-footer-addr">
					<?php echo esc_html( (string) $zarat_settings['street'] . ', ' . (string) $zarat_settings['city_zip'] ); ?><br />
					<strong><?php echo esc_html( (string) $zarat_settings['entrance_note'] ); ?></strong>
				</p>
			</div>

			<div class="zarat-footer-links">
				<h2 class="zarat-footer-heading"><?php esc_html_e( 'Rychlá navigace', 'zarat-kebab' ); ?></h2>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => false,
							'menu_class'     => 'zarat-footer-nav',
							'depth'          => 1,
						)
					);
				} else {
					?>
					<ul class="zarat-footer-nav">
						<li><a href="<?php echo esc_url( home_url( '/#menu' ) ); ?>"><?php esc_html_e( 'Jídelní lístek', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#o-nas' ) ); ?>"><?php esc_html_e( 'O nás & Hodnocení', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#galerie' ) ); ?>"><?php esc_html_e( 'Fotogalerie', 'zarat-kebab' ); ?></a></li>
						<li><a href="<?php echo esc_url( home_url( '/#kontakt' ) ); ?>"><?php esc_html_e( 'Otevírací doba & Mapa', 'zarat-kebab' ); ?></a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<div class="zarat-footer-contact">
				<h2 class="zarat-footer-heading"><?php esc_html_e( 'Kontakt & Právní informace', 'zarat-kebab' ); ?></h2>
				<ul class="zarat-footer-nav">
					<?php if ( $zarat_tel_href ) : ?>
						<li><a href="<?php echo esc_url( $zarat_tel_href ); ?>"><?php echo esc_html( $zarat_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['email'] ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . (string) $zarat_settings['email'] ); ?>"><?php echo esc_html( (string) $zarat_settings['email'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['facebook_url'] ) ) : ?>
						<li><a href="<?php echo esc_url( (string) $zarat_settings['facebook_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Facebook Zarat Kebab', 'zarat-kebab' ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['delivery_url'] ) ) : ?>
						<li><a href="<?php echo esc_url( (string) $zarat_settings['delivery_url'] ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( (string) $zarat_settings['delivery_name'] ); ?></a></li>
					<?php endif; ?>
					<li><a href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>"><?php esc_html_e( 'Ochrana soukromí & Cookies', 'zarat-kebab' ); ?></a></li>
					<li><a href="<?php echo esc_url( zarat_get_legal_url( 'podminky' ) ); ?>"><?php esc_html_e( 'Povinné údaje & ČOI ADR', 'zarat-kebab' ); ?></a></li>
				</ul>
			</div>
		</div>

		<div class="zarat-footer-bottom">
			<div class="zarat-container zarat-footer-bottom-inner">
				<p>
					&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . (string) $zarat_settings['brand_name'] ); ?>
					<?php if ( ! empty( $zarat_settings['operator_name'] ) ) : ?>
						· <?php echo esc_html__( 'Podnikatel:', 'zarat-kebab' ) . ' ' . esc_html( (string) $zarat_settings['operator_name'] ); ?>
					<?php endif; ?>
					<?php if ( ! empty( $zarat_settings['ico'] ) ) : ?>
						· <?php echo esc_html__( 'IČO:', 'zarat-kebab' ) . ' ' . esc_html( (string) $zarat_settings['ico'] ); ?>
					<?php endif; ?>
					<?php if ( '' !== $zarat_dic ) : ?>
						· <?php echo esc_html__( 'DIČ:', 'zarat-kebab' ) . ' ' . esc_html( $zarat_dic ); ?>
					<?php endif; ?>
					<?php if ( '' !== $zarat_seat ) : ?>
						· <?php echo esc_html__( 'Sídlo:', 'zarat-kebab' ) . ' ' . esc_html( $zarat_seat ); ?>
					<?php endif; ?>
					· <?php echo esc_html( $zarat_register ); ?>
				</p>
				<p class="zarat-footer-legal-actions">
					<button type="button" class="zarat-footer-privacy-btn" data-cookie-settings-open>
						<?php esc_html_e( 'Nastavení soukromí a cookies', 'zarat-kebab' ); ?>
					</button>
					<span aria-hidden="true">·</span>
					<span><?php esc_html_e( 'Informační prezentace provozovny (nejde o e-shop).', 'zarat-kebab' ); ?></span>
				</p>
			</div>
		</div>
	</footer>
</div>

<?php if ( 'consent_banner' === $cookie_mode ) : ?>
	<aside class="zarat-cookie-banner" data-cookie-banner aria-label="<?php esc_attr_e( 'Nastavení souborů cookies', 'zarat-kebab' ); ?>" hidden>
		<div class="zarat-container zarat-cookie-banner-inner">
			<p class="zarat-cookie-banner-text">
				<?php esc_html_e( 'Používáme nezbytné technické uložení pro chod webu a po vašem souhlasu také volitelné prvky (např. interaktivní mapu OpenStreetMap nebo měření návštěvnosti).', 'zarat-kebab' ); ?>
				<a href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>"><?php esc_html_e( 'Podrobnosti v Zásadách soukromí', 'zarat-kebab' ); ?></a>.
			</p>
			<div class="zarat-cookie-banner-actions">
				<button type="button" class="zarat-btn-outline zarat-cookie-btn" data-cookie-reject>
					<?php esc_html_e( 'Odmítnout vše', 'zarat-kebab' ); ?>
				</button>
				<button type="button" class="zarat-btn-outline zarat-cookie-btn" data-cookie-settings-open>
					<?php esc_html_e( 'Nastavení', 'zarat-kebab' ); ?>
				</button>
				<button type="button" class="zarat-btn-primary zarat-cookie-btn" data-cookie-accept>
					<?php esc_html_e( 'Přijmout vše', 'zarat-kebab' ); ?>
				</button>
			</div>
		</div>
	</aside>
<?php endif; ?>

<dialog id="zarat-privacy-dialog" class="zarat-privacy-dialog" aria-labelledby="zarat-privacy-title">
	<div class="zarat-privacy-dialog-inner">
		<div class="zarat-privacy-dialog-head">
			<h2 id="zarat-privacy-title"><?php esc_html_e( 'Nastavení soukromí a cookies', 'zarat-kebab' ); ?></h2>
			<button type="button" class="zarat-lightbox-close" data-privacy-close aria-label="<?php esc_attr_e( 'Zavřít nastavení soukromí', 'zarat-kebab' ); ?>">
				<?php echo zarat_svg_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<p class="zarat-privacy-desc">
			<?php if ( 'consent_banner' === $cookie_mode ) : ?>
				<?php esc_html_e( 'Zde můžete kdykoliv udělit nebo odvolat souhlas s načítáním externích prvků a volitelných cookies.', 'zarat-kebab' ); ?>
			<?php else : ?>
				<?php esc_html_e( 'Tento web ve výchozím nastavení nepoužívá analytické ani reklamní cookies a písma načítá lokálně z vlastního serveru. Níže můžete spravovat souhlas s externí mapou OpenStreetMap.', 'zarat-kebab' ); ?>
			<?php endif; ?>
		</p>

		<div class="zarat-privacy-options">
			<div class="zarat-privacy-option">
				<div>
					<strong><?php esc_html_e( 'Nezbytné technické funkce', 'zarat-kebab' ); ?></strong>
					<p><?php esc_html_e( 'Zajišťují bezpečný provoz webu, navigaci a uložení vaší volby soukromí. Jsou vždy aktivní dle § 89 odst. 3 zákona č. 127/2005 Sb.', 'zarat-kebab' ); ?></p>
				</div>
				<span class="zarat-privacy-always"><?php esc_html_e( 'Vždy aktivní', 'zarat-kebab' ); ?></span>
			</div>

			<label class="zarat-privacy-option" for="zarat-consent-maps">
				<div>
					<strong><?php esc_html_e( 'Externí mapa OpenStreetMap', 'zarat-kebab' ); ?></strong>
					<p><?php esc_html_e( 'Povolí načtení vložené interaktivní mapy ze serverů openstreetmap.org (dochází k předání vaší IP adresy třetí straně).', 'zarat-kebab' ); ?></p>
				</div>
				<input type="checkbox" id="zarat-consent-maps" data-consent-maps />
			</label>

			<?php if ( 'consent_banner' === $cookie_mode ) : ?>
				<label class="zarat-privacy-option" for="zarat-consent-analytics">
					<div>
						<strong><?php esc_html_e( 'Analytické a statistické cookies', 'zarat-kebab' ); ?></strong>
						<p><?php esc_html_e( 'Pomáhají provozovateli porozumět návštěvnosti webu, pokud jsou v administraci aktivovány měřicí kódy.', 'zarat-kebab' ); ?></p>
					</div>
					<input type="checkbox" id="zarat-consent-analytics" data-consent-analytics />
				</label>
			<?php endif; ?>
		</div>

		<div class="zarat-privacy-actions">
			<button type="button" class="zarat-btn-outline" data-privacy-reject>
				<?php esc_html_e( 'Pouze nezbytné', 'zarat-kebab' ); ?>
			</button>
			<button type="button" class="zarat-btn-outline" data-privacy-save>
				<?php esc_html_e( 'Uložit výběr', 'zarat-kebab' ); ?>
			</button>
			<button type="button" class="zarat-btn-primary" data-privacy-accept-all>
				<?php esc_html_e( 'Přijmout vše', 'zarat-kebab' ); ?>
			</button>
		</div>

		<p class="zarat-privacy-links">
			<a class="zarat-inline-link" href="<?php echo esc_url( zarat_get_legal_url( 'gdpr' ) ); ?>"><?php esc_html_e( 'Celé Zásady ochrany osobních údajů', 'zarat-kebab' ); ?></a>
			<span aria-hidden="true">·</span>
			<a class="zarat-inline-link" href="<?php echo esc_url( zarat_get_legal_url( 'podminky' ) ); ?>"><?php esc_html_e( 'Povinné údaje & ČOI ADR', 'zarat-kebab' ); ?></a>
		</p>
	</div>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
