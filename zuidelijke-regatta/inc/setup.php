<?php
/**
 * Eenmalige inrichting: media in de Mediabibliotheek, vijf pagina's, hoofdmenu en voorpagina.
 * Te starten via Dashboard → Zuidelijke Regatta → "Pagina's, menu en media installeren".
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

/**
 * De vijf pagina's: slug => [titel, patroon, sjabloon, menutitel].
 */
function zr_pages() {
	return array(
		'home'       => array( 'Home', 'page-home', '', '' ),
		'wedstrijd'  => array( 'Wedstrijd', 'page-wedstrijd', '', 'Wedstrijd' ),
		'deelnemers' => array( 'Deelnemers', 'page-deelnemers', '', 'Deelnemers' ),
		'bezoekers'  => array( 'Bezoekers', 'page-bezoekers', '', 'Bezoekers' ),
		'locatie'    => array( 'Locatie & bereikbaarheid', 'page-locatie', '', 'Locatie' ),
	);
}

/**
 * Meegeleverde mediabestanden in de Mediabibliotheek zetten.
 *
 * @return array naam => bijlage-ID
 */
function zr_import_media() {
	require_once ABSPATH . 'wp-admin/includes/image.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';

	$titles = array(
		'hero-desktop.mp4'        => 'Openingsvideo (desktop)',
		'hero-mobile.mp4'         => 'Openingsvideo (mobiel)',
		'hero-poster-desktop.jpg' => 'Startbeeld openingsvideo (desktop)',
		'hero-poster-mobile.jpg'  => 'Startbeeld openingsvideo (mobiel)',
		'clip-wedstrijd.mp4'      => 'Clip: acht en haal door het water',
		'clip-wedstrijd.jpg'      => 'Startbeeld clip wedstrijd',
		'clip-publiek.mp4'        => 'Clip: publiek langs de baan',
		'clip-publiek.jpg'        => 'Startbeeld clip publiek',
		'clip-deelnemers.mp4'     => 'Clip: ploeg draagt boot naar het vlot',
		'clip-deelnemers.jpg'     => 'Startbeeld clip deelnemers',
		'IMG_8757.jpg'            => 'Vier roeiers juichen in gele boot',
		'IMG_8761.jpg'            => 'Vier roeit tussen de ballenlijnen',
		'IMG_8893.jpg'            => 'Gele boten aan de start',
		'IMG_8894.jpg'            => 'Watersportbaan richting de brug',
		'IMG_8895.jpg'            => 'Ploegen en juryboot op de baan',
		'IMG_8896.jpg'            => 'Publiek onder de Vidar-parasols',
		'IMG_8897.jpg'            => 'Ploegen op de baan tussen de bomen',
		'IMG_8759.jpg'            => 'Twee roeien met spetters',
		'IMG_8760.jpg'            => 'Twee juichen na de finish',
		'zr26-publiek.jpg'        => 'Supporters langs de kant moedigen hun ploeg aan',
		'zr26-boot-dragen.jpg'    => 'Ploeg draagt een gele boot langs de baan naar het water',
		'zr26-shirt.jpg'          => 'Winnaar wordt zijn shirt afgescheurd voor de banner',
		'zr26-jury.jpg'           => 'Jury in de motorboot met de witte vlag',
		'zr26-vier.jpg'           => 'Een vier roeit langs het riet tussen de oranje ballen',
		'zr26-fiets.jpg'          => 'Coach fietst over het zandpad langs het water',
		'zr26-munt.jpg'           => 'Munt van de Zuidelijke Regatta 2026',
		'NW_09927.jpg'            => 'Teamfoto op het podium van de Zuidelijke Regatta',
		'logo-zuidelijke-regatta.png' => 'Logo Zuidelijke Regatta',
		'icon-zuidelijke-regatta.png' => 'Pictogram Zuidelijke Regatta (kompasroos)',
	);

	$map = get_option( 'zr_media_map', array() );
	foreach ( $titles as $name => $title ) {
		if ( ! empty( $map[ $name ] ) && get_post( $map[ $name ] ) ) {
			continue;
		}
		$src = ZR_DIR . '/assets/media/' . $name;
		if ( ! file_exists( $src ) ) {
			continue;
		}
		$upload = wp_upload_bits( 'zuidelijke-regatta-' . $name, null, file_get_contents( $src ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $upload['error'] ) ) {
			continue;
		}
		$type = wp_check_filetype( $upload['file'] );
		$id   = wp_insert_attachment(
			array(
				'post_mime_type' => $type['type'],
				'post_title'     => $title,
				'post_status'    => 'inherit',
			),
			$upload['file']
		);
		if ( is_wp_error( $id ) || ! $id ) {
			continue;
		}
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
		if ( 'image' === substr( $type['type'], 0, 5 ) ) {
			update_post_meta( $id, '_wp_attachment_image_alt', 0 === strpos( $name, 'logo-' ) ? 'Zuidelijke Regatta' : $title );
		}
		$map[ $name ] = $id;
	}
	update_option( 'zr_media_map', $map, false );
	return $map;
}

/**
 * Pagina's aanmaken (of bijwerken als $overwrite).
 *
 * @param bool $overwrite Bestaande pagina's overschrijven.
 * @return array slug => post-ID
 */
function zr_create_pages( $overwrite = false ) {
	$ids = array();
	// Eerst alle pagina's laten bestaan, zodat links tussen pagina's kloppen.
	foreach ( zr_pages() as $slug => $def ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'page',
					'post_status' => 'publish',
					'post_title'  => $def[0],
					'post_name'   => $slug,
					'post_content' => '',
				)
			);
			$ids[ $slug ] = array( $id, true );
		} else {
			$ids[ $slug ] = array( $page->ID, $overwrite );
		}
	}
	foreach ( zr_pages() as $slug => $def ) {
		list( $id, $fill ) = $ids[ $slug ];
		if ( $fill && $id ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => wp_slash( zr_pattern_content( $def[1] ) ),
				)
			);
		}
		$ids[ $slug ] = $id;
	}
	return $ids;
}

/**
 * Hoofdmenu (navigatieblok) aanmaken.
 *
 * @param array $ids slug => post-ID.
 */
function zr_create_menu( $ids ) {
	$existing = get_posts(
		array(
			'post_type'   => 'wp_navigation',
			'title'       => 'Hoofdmenu',
			'post_status' => 'publish',
			'numberposts' => 1,
		)
	);
	$content = '';
	foreach ( zr_pages() as $slug => $def ) {
		if ( ! $def[3] || empty( $ids[ $slug ] ) ) {
			continue;
		}
		$attrs    = array(
			'label' => $def[3],
			'type'  => 'page',
			'id'    => (int) $ids[ $slug ],
			'url'   => get_permalink( $ids[ $slug ] ),
			'kind'  => 'post-type',
		);
		$content .= '<!-- wp:navigation-link ' . serialize_block_attributes( $attrs ) . ' /-->';
	}
	if ( $existing ) {
		wp_update_post( array( 'ID' => $existing[0]->ID, 'post_content' => wp_slash( $content ) ) );
		return $existing[0]->ID;
	}
	return wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => 'Hoofdmenu',
			'post_content' => wp_slash( $content ),
		)
	);
}

/**
 * Alles in één keer.
 *
 * @param bool $overwrite Bestaande pagina's overschrijven.
 */
function zr_run_setup( $overwrite = false ) {
	if ( '' === get_option( 'timezone_string' ) && 0 === (int) get_option( 'gmt_offset' ) ) {
		update_option( 'timezone_string', 'Europe/Amsterdam' );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		global $wp_rewrite;
		$wp_rewrite->set_permalink_structure( '/%postname%/' );
	}
	if ( in_array( get_option( 'blogname' ), array( '', 'Mijn WordPress website', 'My WordPress Website', 'WordPress' ), true ) ) {
		update_option( 'blogname', 'Zuidelijke Regatta' );
	}
	update_option( 'blogdescription', 'Studentenroeiwedstrijd van T.S.R. Vidar op de Watersportbaan Tilburg' );

	zr_import_media();
	$ids  = zr_create_pages( $overwrite );
	$menu = zr_create_menu( $ids );

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', (int) $ids['home'] );

	// Logo en sitepictogram van de Zuidelijke Regatta.
	$map = zr_import_media();
	if ( ! get_theme_mod( 'custom_logo' ) && ! empty( $map['logo-zuidelijke-regatta.png'] ) ) {
		set_theme_mod( 'custom_logo', (int) $map['logo-zuidelijke-regatta.png'] );
		update_option( 'site_logo', (int) $map['logo-zuidelijke-regatta.png'] );
	}
	if ( ! get_option( 'site_icon' ) && ! empty( $map['icon-zuidelijke-regatta.png'] ) ) {
		update_option( 'site_icon', (int) $map['icon-zuidelijke-regatta.png'] );
	}

	flush_rewrite_rules();
	update_option( 'zr_setup_done', time() );
	return array( 'pages' => $ids, 'menu' => $menu );
}

add_action(
	'admin_post_zr_setup',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_die( 'Je hebt geen rechten om dit te doen.' );
		}
		check_admin_referer( 'zr_setup' );
		zr_run_setup( ! empty( $_POST['zr_overwrite'] ) );
		wp_safe_redirect( admin_url( 'admin.php?page=zuidelijke-regatta&zr_setup=1' ) );
		exit;
	}
);

add_action(
	'admin_notices',
	function () {
		if ( isset( $_GET['zr_setup'] ) && current_user_can( 'edit_pages' ) ) { // phpcs:ignore
			echo '<div class="notice notice-success is-dismissible"><p><strong>Klaar.</strong> De pagina\'s, het hoofdmenu en de media staan erin. <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank" rel="noopener">Bekijk de site</a>.</p></div>';
			return;
		}
		if ( ! get_option( 'zr_setup_done' ) && current_user_can( 'edit_theme_options' ) ) {
			$screen = get_current_screen();
			if ( $screen && 'toplevel_page_zuidelijke-regatta' === $screen->id ) {
				return;
			}
			echo '<div class="notice notice-info"><p><strong>Zuidelijke Regatta-thema actief.</strong> Maak de pagina\'s, het menu en de media in één klik aan via <a href="' . esc_url( admin_url( 'admin.php?page=zuidelijke-regatta' ) ) . '">Dashboard → Zuidelijke Regatta</a>.</p></div>';
		}
	}
);

// WP-CLI: wp zr setup [--overwrite]
if ( defined( 'WP_CLI' ) && WP_CLI ) {
	WP_CLI::add_command(
		'zr setup',
		function ( $args, $assoc ) {
			$r = zr_run_setup( ! empty( $assoc['overwrite'] ) );
			WP_CLI::success( "Pagina's: " . wp_json_encode( $r['pages'] ) . ' · menu: ' . $r['menu'] );
		}
	);
}
