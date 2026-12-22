<?php
/**
 * Thema De Keeting.
 *
 * inc/openingsuren.php  openingsuren, status en de instellingenpagina
 * inc/activiteiten.php  activiteiten met een datum, voor de agenda
 * inc/formulieren.php   gift met betaalcode en het contactformulier
 * inc/inhoud.php        de tekst van elke pagina, als blokken
 * inc/start.php         maakt bij het activeren de pagina's aan
 */

defined( 'ABSPATH' ) || exit;

foreach ( array( 'openingsuren', 'activiteiten', 'formulieren', 'inhoud', 'start' ) as $keeting_part ) {
	require get_theme_file_path( "inc/$keeting_part.php" );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/keeting.css', 'assets/wordpress.css' ) );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'wp_enqueue_scripts', function () {
	foreach ( array( 'keeting', 'wordpress' ) as $name ) {
		$file = "assets/$name.css";
		wp_enqueue_style( "de-keeting-$name", get_theme_file_uri( $file ), array(), filemtime( get_theme_file_path( $file ) ) );
	}
} );

add_action( 'wp_head', function () {
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) ) );
	$description = is_singular() ? get_post_meta( get_the_ID(), 'keeting_description', true ) : '';
	if ( $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}
} );
