<?php
/**
 * Přehledná nástěnka a vestavěný návod pro majitele v WordPress administraci.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Přidá na Nástěnku přehledný rozcestník pro rychlou správu podniku.
 */
function zarat_register_dashboard_widget(): void {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	wp_add_dashboard_widget(
		'zarat_kebab_dashboard_widget',
		__( 'Zarat Kebab – Rychlá správa webu', 'zarat-kebab' ),
		'zarat_render_dashboard_widget'
	);
}
add_action( 'wp_dashboard_setup', 'zarat_register_dashboard_widget' );

/**
 * Vykreslí widget na Nástěnce.
 */
function zarat_render_dashboard_widget(): void {
	$checklist = zarat_get_verification_checklist();
	?>
	<div class="zarat-dash-widget">
		<p><?php esc_html_e( 'Vítejte v administraci Zarat Kebab Jičín. Nejčastější úpravy zvládnete jedním kliknutím:', 'zarat-kebab' ); ?></p>
		<div class="zarat-dash-actions">
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=zarat_menu_item' ) ); ?>" class="button button-primary"><?php esc_html_e( 'Upravit ceny & Jídelní lístek', 'zarat-kebab' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=zarat_menu_item' ) ); ?>" class="button"><?php esc_html_e( 'Přidat nové jídlo', 'zarat-kebab' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=zarat-kebab-settings&tab=hours' ) ); ?>" class="button"><?php esc_html_e( 'Změnit otevírací dobu', 'zarat-kebab' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'edit.php?post_type=zarat_gallery_item' ) ); ?>" class="button"><?php esc_html_e( 'Nahrát fotky do galerie', 'zarat-kebab' ); ?></a>
		</div>
		<?php if ( ! empty( $checklist ) ) : ?>
			<div class="zarat-dash-notice">
				<strong><?php esc_html_e( 'Položky čekající na vaši kontrolu:', 'zarat-kebab' ); ?></strong>
				<ul>
					<?php foreach ( $checklist as $item ) : ?>
						<li><a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Zobrazí administrační stránku s českým návodem krok za krokem.
 */
function zarat_render_guide_page(): void {
	if ( ! current_user_can( 'edit_posts' ) ) {
		wp_die( esc_html__( 'Nemáte oprávnění k zobrazení této stránky.', 'zarat-kebab' ) );
	}
	?>
	<div class="wrap zarat-admin-wrap">
		<h1><?php esc_html_e( 'Návod pro majitele: Jak upravovat web Zarat Kebab', 'zarat-kebab' ); ?></h1>
		<div class="zarat-guide-grid">
			<div class="zarat-guide-card">
				<h2><?php esc_html_e( '1. Jak změnit cenu nebo popis jídla', 'zarat-kebab' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'V levém menu klikněte na „Jídelní lístek“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Najděte jídlo (v tabulce hned vidíte jeho aktuální cenu i stav ověření).', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Klikněte na název jídla (nebo na „Rychlé úpravy“ pod názvem).', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'V boxu „Parametry pokrmu“ přepište číslo v poli Cena v Kč a odškrtněte „Vyžaduje kontrolu majitele“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Klikněte vpravo na modré tlačítko „Aktualizovat“. Změna se ihned projeví na webu.', 'zarat-kebab' ); ?></li>
				</ol>
			</div>

			<div class="zarat-guide-card">
				<h2><?php esc_html_e( '2. Jak přidat nové jídlo nebo kategorii', 'zarat-kebab' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Klikněte na „Jídelní lístek → Přidat jídlo“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Zadejte název (např. Dürüm speciál), cenu v Kč a krátký popis.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Vpravo vyberte „Kategorie jídel“ a v boxu „Fotografie jídla“ nahrajte fotku.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Publikujte. Kategorie lze spravovat a řadit v „Jídelní lístek → Kategorie jídel“.', 'zarat-kebab' ); ?></li>
				</ol>
			</div>

			<div class="zarat-guide-card">
				<h2><?php esc_html_e( '3. Otevírací doba, kontakty a texty', 'zarat-kebab' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'Otevřete v levém menu položku „Zarat Kebab“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Přepněte na záložku „Otevírací doba“, „Kontakty & Mapa“, „O nás“ nebo „Sociální sítě“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Upravte potřebné údaje a klikněte na „Uložit změny“. Podle otevírací doby se automaticky přepíná i odznak Otevřeno / Zavřeno na webu.', 'zarat-kebab' ); ?></li>
				</ol>
			</div>

			<div class="zarat-guide-card">
				<h2><?php esc_html_e( '4. Nahrávání fotek do galerie', 'zarat-kebab' ); ?></h2>
				<ol>
					<li><?php esc_html_e( 'V levém menu otevřete „Fotogalerie“.', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Existující ukázkové položky můžete rovnou otevřít a vpravo nahrát vlastní fotografii (a odškrtnout „Ukázkový náhled“).', 'zarat-kebab' ); ?></li>
					<li><?php esc_html_e( 'Nebo přidejte novou fotku tlačítkem „Nahrát fotografii“ a zařaďte ji do skupiny Jídlo nebo Provozovna.', 'zarat-kebab' ); ?></li>
				</ol>
			</div>
		</div>
	</div>
	<?php
}
