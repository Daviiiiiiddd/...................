<?php
/**
 * Vektorové SVG ilustrace, ornamenty a jednotná sada ikon ve stylu Push Pin Plakát.
 * Vrací čistý SVG výstup bez použití emoji či generických bloků.
 *
 * @package ZaratKebab
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Vykreslí hlavní Push Pin plakátovou ilustraci (silueta rožně a kebabu s barevnými stuhami).
 */
function zarat_svg_hero_illustration(): string {
	ob_start();
	?>
	<svg class="zarat-hero-svg" viewBox="0 0 760 440" width="760" height="440" role="img" aria-label="<?php esc_attr_e( 'Ilustrace grilovaného kebabu a tortilly se stuhami', 'zarat-kebab' ); ?>">
		<!-- Plynoucí ploché stuhy Push Pin bez stínů -->
		<g class="zarat-ribbons" aria-hidden="true">
			<!-- Červená stuha (harissa) horní vlna -->
			<path d="M168 78 C240 24, 340 16, 446 44 C548 72, 650 38, 760 8 L760 66 C660 88, 560 112, 444 82 C345 56, 258 64, 186 106 Z" fill="#BE3628" />
			<!-- Krémová mezera / tenká linka -->
			<path d="M178 102 C258 58, 350 52, 448 80 C558 112, 658 84, 760 62 L760 76 C658 100, 558 128, 446 96 C348 68, 256 72, 182 114 Z" fill="#F7EDD8" />
			<!-- Teal stuha (bylinky) střední vlna -->
			<path d="M182 112 C276 74, 368 82, 466 122 C568 164, 668 148, 760 112 L760 220 C676 244, 578 240, 476 184 C378 130, 276 118, 190 144 Z" fill="#39765B" />
			<!-- Šafránová žlutá stuha (marigold) -->
			<path d="M190 142 C284 120, 382 134, 472 192 C566 254, 664 252, 760 218 L760 278 C662 308, 556 302, 462 232 C374 166, 282 152, 196 172 Z" fill="#EAA83A" />
			<!-- Spodní červená a krémová stuha -->
			<path d="M206 188 C298 188, 376 244, 464 316 C552 388, 652 396, 760 356 L760 440 L638 440 C538 424, 452 356, 378 286 C312 224, 246 208, 198 220 Z" fill="#BE3628" />
			<!-- Spodní šafránový oblouk dole -->
			<path d="M220 260 C310 288, 370 364, 458 440 L374 440 C318 378, 266 322, 206 304 Z" fill="#EAA83A" />
			<!-- Spodní zelené pole vpravo dole -->
			<path d="M510 342 C606 364, 686 346, 760 302 L760 440 L488 440 C486 398, 496 364, 510 342 Z" fill="#39765B" />
			<!-- Jemné krémové oddělovací pruhy uvnitř vln -->
			<path d="M228 158 C318 144, 404 168, 494 226 C578 280, 666 286, 760 258" fill="none" stroke="#F7EDD8" stroke-width="6" stroke-linecap="round" />
			<path d="M254 222 C336 244, 406 304, 488 372 C558 430, 652 436, 756 396" fill="none" stroke="#F7EDD8" stroke-width="5" stroke-linecap="round" />
		</g>

		<!-- Černá silueta vertikálního kebabového rožně -->
		<g class="zarat-silhouette-skewer" transform="translate(88, 38)">
			<!-- Horní jehla -->
			<rect x="64" y="0" width="8" height="38" rx="3" fill="#15140F" />
			<!-- Vrstevnaté maso na rožni -->
			<path d="M26 42 C46 32, 92 32, 114 42 L126 78 C126 88, 118 92, 102 96 L120 108 L112 146 L94 156 L114 170 L106 208 L86 218 L104 232 L96 266 C82 282, 54 282, 40 266 L32 232 L46 216 L24 202 L32 162 L52 152 L22 138 L28 96 L46 86 L18 72 Z" fill="#15140F" />
			<!-- Kontury řezů masa pro Push Pin detail -->
			<path d="M34 86 C60 80, 90 80, 112 88 M38 148 C64 142, 90 144, 108 152 M42 212 C66 208, 86 208, 102 216" fill="none" stroke="#F7EDD8" stroke-width="4" stroke-linecap="round" />
			<!-- Spodní háček a talířek -->
			<rect x="52" y="278" width="32" height="8" rx="4" fill="#15140F" />
			<path d="M68 286 L68 326 C68 340, 86 344, 92 332" fill="none" stroke="#15140F" stroke-width="7" stroke-linecap="round" />
		</g>

		<!-- Černá konturová silueta tortilly Dürüm vpředu vlevo -->
		<g class="zarat-silhouette-durum" transform="translate(26, 224) rotate(-26 70 90)">
			<!-- Zelenina a maso vykukující z horního okraje -->
			<path d="M24 32 C18 14, 34 4, 48 16 C56 2, 76 2, 84 16 C98 6, 114 18, 106 34 Z" fill="#15140F" />
			<path d="M34 32 C38 20, 54 22, 62 32 C72 20, 88 22, 96 34" fill="none" stroke="#F7EDD8" stroke-width="3.5" stroke-linecap="round" />
			<!-- Tělo přeložené tortilly -->
			<path d="M18 38 L112 38 L100 176 C98 190, 32 190, 30 176 Z" fill="#15140F" />
			<!-- Převisy a tečkování placky v krémové lince -->
			<path d="M22 44 C52 78, 82 104, 100 166" fill="none" stroke="#F7EDD8" stroke-width="3.5" stroke-linecap="round" />
			<path d="M108 44 C82 78, 62 110, 44 166" fill="none" stroke="#F7EDD8" stroke-width="3.5" stroke-linecap="round" />
			<circle cx="42" cy="112" r="2.2" fill="#F7EDD8" />
			<circle cx="52" cy="142" r="2.2" fill="#F7EDD8" />
			<circle cx="88" cy="118" r="2.2" fill="#F7EDD8" />
			<circle cx="76" cy="148" r="2.2" fill="#F7EDD8" />
		</g>
	</svg>
	<?php
	return (string) ob_get_clean();
}

/**
 * Vykreslí jemný rohový ornament pro plakátové rámečky (bez kolize s okrajem rámečku).
 */
function zarat_svg_corner_flourish(): string {
	return '<svg class="zarat-flourish" viewBox="0 0 28 28" width="18" height="18" aria-hidden="true"><path d="M4 22 C4 12, 12 4, 22 4 M7 9 C11 9, 13 13, 9 15 C6 16, 5 12, 7 9 Z" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="20" cy="9" r="1.4" fill="currentColor"/></svg>';
}

/**
 * Vykreslí horní/dolní symetrickou rozetu pro adresní štítek v úvodní sekci.
 */
function zarat_svg_plaque_scroll(): string {
	return '<svg class="zarat-plaque-scroll" viewBox="0 0 120 18" width="96" height="14" aria-hidden="true"><path d="M8 9 H44 M76 9 H112 M60 3 L65 9 L60 15 L55 9 Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/><path d="M44 9 C48 3, 53 3, 55 9 M76 9 C72 3, 67 3, 65 9" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>';
}

/**
 * Vykreslí plakátovou ilustraci kategorie jídel (ploché Push Pin vrstvy).
 *
 * @param string $type Identifikátor kategorie (doner, durum, box, plate, vege, drink).
 */
function zarat_svg_category_art( string $type ): string {
	ob_start();
	switch ( $type ) {
		case 'plate':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<ellipse cx="60" cy="54" rx="46" ry="26" fill="#F7EDD8" stroke="#15140F" stroke-width="2.5" />
				<ellipse cx="60" cy="54" rx="37" ry="19" fill="#EAA83A" opacity="0.28" />
				<!-- Salát -->
				<path d="M26 52 C22 38, 38 30, 48 40 C56 32, 66 42, 54 58 Z" fill="#39765B" />
				<circle cx="38" cy="48" r="5" fill="#BE3628" />
				<!-- Hranolky -->
				<g fill="#EAA83A" stroke="#15140F" stroke-width="1.4">
					<rect x="62" y="34" width="6" height="24" rx="2" transform="rotate(-14 65 46)" />
					<rect x="70" y="30" width="6" height="26" rx="2" transform="rotate(-4 73 43)" />
					<rect x="78" y="33" width="6" height="24" rx="2" transform="rotate(8 81 45)" />
					<rect x="85" y="37" width="6" height="22" rx="2" transform="rotate(18 88 48)" />
				</g>
				<!-- Maso -->
				<path d="M38 56 C46 46, 68 46, 78 56 C76 68, 44 70, 38 56 Z" fill="#7D291C" stroke="#15140F" stroke-width="1.8" />
				<path d="M46 56 L68 56 M48 61 L64 61" stroke="#F7EDD8" stroke-width="1.8" stroke-linecap="round" />
			</svg>
			<?php
			break;

		case 'vege':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<path d="M24 54 C24 72, 96 72, 96 54 Z" fill="#39765B" stroke="#15140F" stroke-width="2.2" />
				<path d="M30 52 C28 40, 46 34, 52 44 C60 32, 76 34, 82 46 C92 38, 96 48, 90 54 Z" fill="#2E7D6B" />
				<!-- Cizrnové falafely -->
				<circle cx="48" cy="44" r="10" fill="#8C4820" stroke="#15140F" stroke-width="2" />
				<circle cx="72" cy="44" r="10" fill="#8C4820" stroke="#15140F" stroke-width="2" />
				<circle cx="60" cy="34" r="11" fill="#A65A2A" stroke="#15140F" stroke-width="2" />
				<circle cx="60" cy="52" r="10" fill="#EAA83A" stroke="#15140F" stroke-width="2" />
				<circle cx="60" cy="52" r="5.5" fill="#F7EDD8" />
			</svg>
			<?php
			break;

		case 'box':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<path d="M36 42 L84 42 L78 82 L42 82 Z" fill="#BE3628" stroke="#15140F" stroke-width="2.2" />
				<path d="M26 30 L42 42 L78 42 L94 30 L80 24 L40 24 Z" fill="#EAA83A" stroke="#15140F" stroke-width="2" />
				<rect x="44" y="20" width="6" height="22" rx="2" fill="#EAA83A" stroke="#15140F" stroke-width="1.4" transform="rotate(-12 47 31)" />
				<rect x="54" y="18" width="6" height="24" rx="2" fill="#EAA83A" stroke="#15140F" stroke-width="1.4" />
				<path d="M64 28 C70 22, 82 26, 78 38 L58 38 Z" fill="#39765B" stroke="#15140F" stroke-width="1.6" />
			</svg>
			<?php
			break;

		case 'drink':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<path d="M44 28 L76 28 L72 80 C72 84, 48 84, 48 80 Z" fill="#F7EDD8" stroke="#15140F" stroke-width="2.4" />
				<path d="M46 42 L74 42 L72 78 C72 80, 48 80, 48 78 Z" fill="#39765B" />
				<ellipse cx="60" cy="28" rx="16" ry="5" fill="#EAA83A" stroke="#15140F" stroke-width="2" />
				<path d="M64 28 L74 10 L82 10" fill="none" stroke="#BE3628" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
			</svg>
			<?php
			break;

		case 'durum':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<g transform="rotate(-16 60 48)">
					<path d="M36 28 C44 14, 76 14, 84 28 Z" fill="#39765B" stroke="#15140F" stroke-width="2" />
					<circle cx="52" cy="22" r="4.5" fill="#BE3628" />
					<rect x="38" y="26" width="44" height="54" rx="10" fill="#EAA83A" stroke="#15140F" stroke-width="2.2" />
					<path d="M40 38 L80 62 M80 38 L40 62" stroke="#15140F" stroke-width="2" />
				</g>
			</svg>
			<?php
			break;

		case 'extra':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<path d="M26 52 L94 52 C92 72, 78 80, 60 80 C42 80, 28 72, 26 52 Z" fill="#EAA83A" stroke="#15140F" stroke-width="2.2" />
				<ellipse cx="60" cy="52" rx="34" ry="8" fill="#F7EDD8" stroke="#15140F" stroke-width="2.2" />
				<circle cx="44" cy="36" r="9" fill="#39765B" stroke="#15140F" stroke-width="2" />
				<circle cx="44" cy="36" r="3" fill="#BE3628" />
				<circle cx="72" cy="34" r="10" fill="#BE3628" stroke="#15140F" stroke-width="2" />
				<circle cx="72" cy="34" r="4" fill="#EAA83A" />
			</svg>
			<?php
			break;

		case 'combo':
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<rect x="74" y="20" width="24" height="56" rx="4" fill="#BE3628" stroke="#15140F" stroke-width="2.2" />
				<ellipse cx="86" cy="20" rx="12" ry="4" fill="#F7EDD8" stroke="#15140F" stroke-width="2" />
				<path d="M44 46 L70 46 L66 78 L48 78 Z" fill="#EAA83A" stroke="#15140F" stroke-width="2" />
				<rect x="49" y="28" width="5" height="20" rx="1.5" fill="#EAA83A" stroke="#15140F" stroke-width="1.4" />
				<rect x="57" y="24" width="5" height="24" rx="1.5" fill="#EAA83A" stroke="#15140F" stroke-width="1.4" />
				<g transform="rotate(-14 34 52)">
					<rect x="20" y="34" width="26" height="44" rx="7" fill="#39765B" stroke="#15140F" stroke-width="2" />
					<path d="M22 44 L44 64 M44 44 L22 64" stroke="#F7EDD8" stroke-width="1.8" />
				</g>
			</svg>
			<?php
			break;

		case 'doner':
		default:
			?>
			<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">
				<rect x="58" y="10" width="4" height="76" rx="2" fill="#15140F" />
				<path d="M40 20 C52 14, 68 14, 80 20 L84 36 L76 42 L82 54 L72 60 L76 72 C68 78, 52 78, 44 72 L48 60 L38 52 L44 40 L36 34 Z" fill="#BE3628" stroke="#15140F" stroke-width="2.2" />
				<path d="M44 36 L76 36 M44 54 L76 54" stroke="#EAA83A" stroke-width="3" stroke-linecap="round" />
				<path d="M26 68 C32 58, 38 66, 34 78" fill="none" stroke="#EAA83A" stroke-width="3.5" stroke-linecap="round" />
				<path d="M94 68 C88 58, 82 66, 86 78" fill="none" stroke="#EAA83A" stroke-width="3.5" stroke-linecap="round" />
			</svg>
			<?php
			break;
	}
	return (string) ob_get_clean();
}

/**
 * Ukázková plakátová karta pro prázdné položky galerie před nahráním fotek majitelem.
 *
 * @param string $type Typ motivu (durum, plate, entrance, vege).
 */
function zarat_svg_gallery_placeholder( string $type ): string {
	ob_start();
	?>
	<svg class="zarat-gallery-placeholder-svg" viewBox="0 0 400 300" width="400" height="300" aria-hidden="true">
		<rect width="400" height="300" fill="#EFE4CC" />
		<rect x="14" y="14" width="372" height="272" fill="none" stroke="#15140F" stroke-width="2" />
		<?php if ( 'entrance' === $type ) : ?>
			<!-- Architektonický motiv ulice Palackého -->
			<path d="M0 240 C100 200, 260 220, 400 180 L400 300 L0 300 Z" fill="#39765B" opacity="0.22" />
			<rect x="120" y="72" width="160" height="170" fill="#F7EDD8" stroke="#15140F" stroke-width="3" />
			<path d="M110 72 L290 72 L280 104 L120 104 Z" fill="#BE3628" stroke="#15140F" stroke-width="2.5" />
			<rect x="155" y="128" width="90" height="114" rx="45" fill="#15140F" />
			<rect x="172" y="146" width="56" height="58" rx="4" fill="#EAA83A" />
		<?php elseif ( 'plate' === $type ) : ?>
			<path d="M0 110 C120 60, 260 150, 400 80 L400 160 C270 210, 140 130, 0 180 Z" fill="#EAA83A" opacity="0.35" />
			<g transform="translate(110, 82) scale(1.5)">
				<?php echo str_replace( array( '<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">', '</svg>' ), '', zarat_svg_category_art( 'plate' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</g>
		<?php elseif ( 'vege' === $type ) : ?>
			<path d="M0 190 C130 140, 270 220, 400 150 L400 300 L0 300 Z" fill="#39765B" opacity="0.25" />
			<g transform="translate(110, 82) scale(1.5)">
				<?php echo str_replace( array( '<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">', '</svg>' ), '', zarat_svg_category_art( 'vege' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</g>
		<?php else : ?>
			<path d="M0 120 C140 70, 260 170, 400 100 L400 180 C250 230, 130 150, 0 200 Z" fill="#BE3628" opacity="0.28" />
			<g transform="translate(110, 80) scale(1.5)">
				<?php echo str_replace( array( '<svg viewBox="0 0 120 96" width="120" height="96" aria-hidden="true">', '</svg>' ), '', zarat_svg_category_art( 'durum' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</g>
		<?php endif; ?>
	</svg>
	<?php
	return (string) ob_get_clean();
}

/**
 * Vrací jednotnou vektorovou UI ikonu (náhrada za emoji).
 *
 * @param string $name Název ikony.
 */
function zarat_svg_icon( string $name ): string {
	$icons = array(
		'phone'         => '<path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 2 .7 2.8a2 2 0 0 1-.4 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7A2 2 0 0 1 22 16.9z"/>',
		'star'          => '<polygon points="12 2 15.1 8.3 22 9.3 17 14.1 18.2 21 12 17.8 5.8 21 7 14.1 2 9.3 8.9 8.3 12 2" fill="currentColor" stroke="none"/>',
		'card'          => '<rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>',
		'fries'         => '<path d="M7 10l1 11h8l1-11H7z"/><path d="M9 10V4M12 10V3M15 10V5"/>',
		'leaf'          => '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.4 19 2c1 2 2 4.2 2 8 0 5.5-4.8 10-10 10z"/><path d="M2 21c0-3 1.9-5.4 5.1-6.5"/>',
		'flame'         => '<path d="M12 2c.5 3.5-2 5.5-2 8.5a4 4 0 0 0 8 0c0-3.5-2.5-6-6-8.5z"/><path d="M8.5 14.5A3.5 3.5 0 0 0 12 18a3.5 3.5 0 0 0 3.5-3.5"/>',
		'map-pin'       => '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
		'clock'         => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
		'wifi'          => '<path d="M5 12.5a10 10 0 0 1 14 0"/><path d="M8.5 16a5 5 0 0 1 7 0"/><circle cx="12" cy="19.5" r="1" fill="currentColor" stroke="none"/>',
		'wheelchair'    => '<circle cx="12" cy="4.5" r="1.5" fill="currentColor" stroke="none"/><path d="M11 8v6h5l2 5"/><path d="M11 11H8a4 4 0 1 0 4 6"/>',
		'takeaway'      => '<path d="M6 7h12l1 13H5L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/>',
		'facebook'      => '<path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>',
		'instagram'     => '<rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>',
		'delivery'      => '<circle cx="7" cy="17" r="2.5"/><circle cx="17" cy="17" r="2.5"/><path d="M3 17h1.5M9.5 17h5M19.5 17H21v-5l-3-4h-4v9H9.5"/><path d="M4 9h8"/>',
		'external'      => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
		'close'         => '<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>',
		'chevron-left'  => '<polyline points="15 18 9 12 15 6"/>',
		'chevron-right' => '<polyline points="9 18 15 12 9 6"/>',
		'menu'          => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
	);

	$body = $icons[ $name ] ?? $icons['star'];

	return '<svg class="zarat-icon zarat-icon-' . esc_attr( $name ) . '" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $body . '</svg>';
}
