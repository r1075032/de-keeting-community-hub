<?php
/**
 * Activiteiten met een datum. Voorbije activiteiten verdwijnen vanzelf uit [keeting_agenda].
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'activiteit', array(
		'labels'       => array(
			'name'               => 'Activiteiten',
			'singular_name'      => 'Activiteit',
			'add_new'            => 'Nieuwe activiteit',
			'add_new_item'       => 'Nieuwe activiteit',
			'edit_item'          => 'Activiteit bewerken',
			'search_items'       => 'Activiteiten zoeken',
			'not_found'          => 'Er zijn nog geen activiteiten.',
			'not_found_in_trash' => 'Geen activiteiten in de prullenbak.',
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-calendar-alt',
		'supports'     => array( 'title' ),
	) );
} );

function keeting_activity_fields() {
	return array(
		'datum' => array( 'Datum', 'date', '' ),
		'uur'   => array( 'Uur', 'text', 'Bijvoorbeeld: 14.00 tot 16.30 uur' ),
		'uitleg' => array( 'Uitleg', 'text', 'Bijvoorbeeld: Schrijf je in ten laatste op vrijdag 8 januari.' ),
	);
}

add_action( 'add_meta_boxes_activiteit', function () {
	add_meta_box( 'keeting', 'Wanneer en wat', function ( $post ) {
		wp_nonce_field( 'keeting_activiteit', 'keeting_nonce' );
		foreach ( keeting_activity_fields() as $key => list( $label, $type, $help ) ) {
			printf(
				'<p><label for="k-%1$s"><strong>%2$s</strong></label><br><input id="k-%1$s" class="widefat" type="%3$s" name="keeting_%1$s" value="%4$s"%5$s><br><span class="description">%6$s</span></p>',
				esc_attr( $key ), esc_html( $label ), esc_attr( $type ),
				esc_attr( get_post_meta( $post->ID, $key, true ) ),
				'datum' === $key ? ' required' : '', esc_html( $help )
			);
		}
	}, 'activiteit', 'normal', 'high' );
} );

add_action( 'save_post_activiteit', function ( $post_id ) {
	$nonce = sanitize_text_field( wp_unslash( $_POST['keeting_nonce'] ?? '' ) );
	if ( ! wp_verify_nonce( $nonce, 'keeting_activiteit' ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	foreach ( array_keys( keeting_activity_fields() ) as $key ) {
		update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $_POST[ "keeting_$key" ] ?? '' ) ) );
	}
} );

add_filter( 'manage_activiteit_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Activiteit', 'datum' => 'Datum', 'uur' => 'Uur' );
} );
add_action( 'manage_activiteit_posts_custom_column', function ( $column, $post_id ) {
	$value = get_post_meta( $post_id, $column, true );
	echo esc_html( 'datum' === $column && $value ? wp_date( 'd/m/Y', strtotime( $value . ' 12:00' ) ) : $value );
}, 10, 2 );

add_shortcode( 'keeting_agenda', function () {
	$today = keeting_now();
	$items = array();
	$posts = get_posts( array(
		'post_type'   => 'activiteit',
		'numberposts' => 50,
		'meta_key'    => 'datum',
		'meta_query'  => array( array( 'key' => 'datum', 'value' => $today->format( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ),
	) );
	foreach ( $posts as $post ) {
		$items[] = array( get_post_meta( $post->ID, 'datum', true ), get_the_title( $post ), get_post_meta( $post->ID, 'uur', true ), get_post_meta( $post->ID, 'uitleg', true ) );
	}
	// Het Repair Café is elke eerste zaterdag, dus dat rekenen we uit.
	$saturday = keeting_options()['days']['6'];
	if ( $saturday['from'] && $saturday['to'] ) {
		$repair = $today;
		for ( $i = 0; $i < 90 && ( '6' !== $repair->format( 'w' ) || ! keeting_opening( $repair ) ); $i++ ) {
			$repair = $repair->modify( '+1 day' );
		}
		$items[] = array( $repair->format( 'Y-m-d' ), 'Repair Café', keeting_hour( $saturday['from'] ) . ' tot ' . keeting_hour( $saturday['to'] ) . ' uur', 'Laat kledij, een fiets of klein elektro gratis herstellen.' );
	}
	sort( $items );

	$days   = array( 'Zondag', 'Maandag', 'Dinsdag', 'Woensdag', 'Donderdag', 'Vrijdag', 'Zaterdag' );
	$months = array( 'jan', 'feb', 'mrt', 'apr', 'mei', 'jun', 'jul', 'aug', 'sep', 'okt', 'nov', 'dec' );
	$html   = '<ol class="agenda">';
	foreach ( $items as list( $date, $title, $hour, $note ) ) {
		$d     = new DateTimeImmutable( $date );
		$html .= sprintf(
			'<li><p class="date"><b>%s</b>%s</p><div><h2>%s</h2><p><strong>%s</strong></p><p>%s</p></div></li>',
			esc_html( $d->format( 'j' ) ),
			esc_html( $months[ (int) $d->format( 'n' ) - 1 ] ),
			esc_html( $title ),
			esc_html( $days[ (int) $d->format( 'w' ) ] . ( $hour ? ", $hour" : '' ) ),
			esc_html( $note )
		);
	}
	return $html . '</ol>';
} );
