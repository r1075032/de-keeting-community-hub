<?php
/**
 * Maakt bij het activeren de pagina's en de eerste activiteiten aan.
 * Bestaande pagina's blijven zoals ze zijn.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_switch_theme', function () {
	// add_option lukt maar één keer, ook als twee bezoekers op hetzelfde moment komen.
	if ( ! add_option( 'keeting_ready', 1 ) ) {
		return;
	}
	foreach ( keeting_pages() as $slug => $page ) {
		$existing = get_page_by_path( $slug );
		$id       = $existing ? $existing->ID : wp_insert_post( array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_name'    => $slug,
			'post_title'   => $page['title'],
			'post_content' => wp_slash( $page['blocks'] ),
			'meta_input'   => array( 'keeting_description' => $page['description'] ),
		) );
		// Een site die al een startpagina heeft, houdt die.
		if ( 'start' === $slug && 'page' !== get_option( 'show_on_front' ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $id );
		}
	}
	$activities = array(
		array( 'Nieuwjaarsbingo', '2027-01-15', '14.00 tot 16.30 uur', 'Schrijf je in ten laatste op vrijdag 8 januari.' ),
		array( 'Kookles: samen cake bakken', '2027-01-18', 'vraag het uur aan het onthaal', 'Inschrijven is verplicht. Er is plaats voor 15 mensen.' ),
		array( 'Nieuwjaarsreceptie', '2027-01-22', '11.00 tot 16.00 uur', 'Met een hapje, een drankje en slam poetry. Iedereen is welkom.' ),
		array( 'Casinonamiddag', '2027-02-26', '14.00 tot 16.30 uur', 'Schrijf je in ten laatste op vrijdag 19 februari.' ),
	);
	foreach ( $activities as list( $title, $date, $hour, $note ) ) {
		wp_insert_post( array(
			'post_type'   => 'activiteit',
			'post_status' => 'publish',
			'post_title'  => $title,
			'meta_input'  => array( 'datum' => $date, 'uur' => $hour, 'uitleg' => $note ),
		) );
	}
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
} );
