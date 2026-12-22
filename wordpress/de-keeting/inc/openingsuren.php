<?php
/**
 * Openingsuren: één plek voor de uren, op te vragen als [keeting_status] en [keeting_week].
 */

defined( 'ABSPATH' ) || exit;

/** Standaardwaarden. Bron: www.dekeeting.be, december 2026. */
function keeting_defaults() {
	return array(
		'days'   => array(
			'1' => array( 'from' => '09:00', 'to' => '13:30', 'what' => 'Brood met beleg', 'price' => '€1' ),
			'4' => array( 'from' => '09:00', 'to' => '13:30', 'what' => 'Brood, beleg en soep', 'price' => '€1' ),
			'5' => array( 'from' => '09:00', 'to' => '13:30', 'what' => 'Warme maaltijd', 'price' => '€3' ),
			'6' => array( 'from' => '09:30', 'to' => '12:00', 'what' => 'Repair Café', 'price' => 'Gratis' ),
			'0' => array( 'from' => '09:00', 'to' => '12:00', 'what' => 'Enkel ontmoetingsruimte', 'price' => '' ),
		),
		'closed' => "24/12\n25/12\n01/01",
		'note'   => 'Eet je vrijdag mee? Schrijf je in ten laatste op donderdag om 13.30 uur.',
		'email'  => 'info@dekeeting.be',
	);
}

function keeting_options() {
	return array_replace_recursive( keeting_defaults(), (array) get_option( 'keeting', array() ) );
}

function keeting_day_names() {
	return array(
		'1' => 'Maandag',
		'4' => 'Donderdag',
		'5' => 'Vrijdag',
		'6' => 'Eerste zaterdag',
		'0' => 'Zondag, in de winter',
	);
}

function keeting_now() {
	return new DateTimeImmutable( 'now', new DateTimeZone( 'Europe/Brussels' ) );
}

/** "09:30" wordt "9.30". */
function keeting_hour( $time ) {
	return ltrim( substr( $time, 0, 2 ), '0' ) . '.' . substr( $time, 3, 2 );
}

/** De opening op een dag, of null als De Keeting gesloten is. */
function keeting_opening( DateTimeImmutable $date ) {
	$options = keeting_options();
	$closed  = array_map( 'trim', explode( "\n", $options['closed'] ) );
	if ( in_array( $date->format( 'd/m' ), $closed, true ) || in_array( $date->format( 'd/m/Y' ), $closed, true ) ) {
		return null;
	}
	$weekday = $date->format( 'w' );
	if ( '6' === $weekday && (int) $date->format( 'j' ) > 7 ) {
		return null;
	}
	if ( '0' === $weekday && ! in_array( (int) $date->format( 'n' ), array( 11, 12, 1, 2 ), true ) ) {
		return null;
	}
	$opening = $options['days'][ $weekday ] ?? null;
	return $opening && $opening['from'] && $opening['to'] ? $opening : null;
}

function keeting_status( DateTimeImmutable $now ) {
	$today  = keeting_opening( $now );
	$time   = $now->format( 'H:i' );
	$detail = function ( $opening ) {
		return $opening['what'] . ( $opening['price'] ? ', ' . strtolower( $opening['price'] ) : '' );
	};
	if ( $today && $time >= $today['from'] && $time < $today['to'] ) {
		return array( 'Nu open tot ' . keeting_hour( $today['to'] ) . ' uur', $detail( $today ) );
	}
	if ( $today && $time < $today['from'] ) {
		return array( 'Vandaag open vanaf ' . keeting_hour( $today['from'] ) . ' uur', $detail( $today ) );
	}
	$names = array( 'Zondag', 'Maandag', 'Dinsdag', 'Woensdag', 'Donderdag', 'Vrijdag', 'Zaterdag' );
	for ( $i = 1; $i <= 14; $i++ ) {
		$next    = $now->modify( "+$i days" );
		$opening = keeting_opening( $next );
		if ( $opening ) {
			$when = 1 === $i ? 'Morgen' : $names[ (int) $next->format( 'w' ) ];
			return array( "$when open vanaf " . keeting_hour( $opening['from'] ) . ' uur', $detail( $opening ) );
		}
	}
	return array( 'Bel ons voor de openingsuren', '' );
}

add_shortcode( 'keeting_status', function () {
	list( $title, $detail ) = keeting_status( keeting_now() );
	return '<p class="status"><strong>' . esc_html( $title ) . '</strong>' . ( $detail ? '<span>' . esc_html( $detail ) . '</span>' : '' ) . '</p>';
} );

add_shortcode( 'keeting_week', function () {
	$options = keeting_options();
	$now     = keeting_now();
	$html    = '<ul>';
	foreach ( keeting_day_names() as $day => $name ) {
		$row = $options['days'][ $day ];
		if ( ! $row['from'] || ! $row['to'] ) {
			continue;
		}
		$is_today = (string) $day === $now->format( 'w' ) && keeting_opening( $now );
		$html    .= sprintf(
			'<li%s><strong>%s</strong><span>%s tot %s uur</span><span>%s</span><b>%s</b></li>',
			$is_today ? ' class="today"' : '',
			esc_html( $name ),
			esc_html( keeting_hour( $row['from'] ) ),
			esc_html( keeting_hour( $row['to'] ) ),
			esc_html( $row['what'] ),
			esc_html( $row['price'] )
		);
	}
	return $html . '</ul><p class="small">' . esc_html( $options['note'] ) . '</p>';
} );

/* Instellingen > De Keeting */
add_action( 'admin_menu', function () {
	add_options_page( 'De Keeting', 'De Keeting', 'manage_options', 'keeting', 'keeting_settings_page' );
} );

add_action( 'admin_init', function () {
	register_setting( 'keeting', 'keeting', array( 'type' => 'array', 'sanitize_callback' => 'keeting_sanitize' ) );
} );

function keeting_sanitize( $input ) {
	$clean = keeting_defaults();
	foreach ( $clean['days'] as $day => $row ) {
		foreach ( $row as $field => $default ) {
			$value = sanitize_text_field( $input['days'][ $day ][ $field ] ?? '' );
			if ( in_array( $field, array( 'from', 'to' ), true ) && ! preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $value ) ) {
				$value = '';
			}
			$clean['days'][ $day ][ $field ] = $value;
		}
	}
	$lines           = array_map( 'trim', explode( "\n", sanitize_textarea_field( $input['closed'] ?? '' ) ) );
	$clean['closed'] = implode( "\n", preg_grep( '/^\d{2}\/\d{2}(\/\d{4})?$/', $lines ) );
	$clean['note']   = sanitize_text_field( $input['note'] ?? '' );
	$email           = sanitize_email( $input['email'] ?? '' );
	$clean['email']  = $email ? $email : $clean['email'];
	return $clean;
}

function keeting_settings_page() {
	$options = keeting_options();
	?>
	<div class="wrap">
		<h1>De Keeting</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'keeting' ); ?>
			<h2>Openingsuren</h2>
			<p>Laat de uren leeg op een dag dat De Keeting niet meer opent.</p>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr><th>Dag</th><th>Van</th><th>Tot</th><th>Wat</th><th>Prijs</th></tr></thead>
				<tbody>
				<?php foreach ( keeting_day_names() as $day => $name ) : ?>
					<tr>
						<th scope="row"><?php echo esc_html( $name ); ?></th>
						<?php foreach ( array( 'from' => 'Van', 'to' => 'Tot', 'what' => 'Wat', 'price' => 'Prijs' ) as $field => $label ) : ?>
							<td><input type="<?php echo in_array( $field, array( 'from', 'to' ), true ) ? 'time' : 'text'; ?>" name="keeting[days][<?php echo esc_attr( $day ); ?>][<?php echo esc_attr( $field ); ?>]" value="<?php echo esc_attr( $options['days'][ $day ][ $field ] ); ?>" aria-label="<?php echo esc_attr( "$name, $label" ); ?>"></td>
						<?php endforeach; ?>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<table class="form-table">
				<tr><th scope="row"><label for="k-closed">Gesloten op</label></th><td><textarea id="k-closed" name="keeting[closed]" rows="6" cols="20"><?php echo esc_textarea( $options['closed'] ); ?></textarea><p class="description">Eén dag per lijn: 25/12 is elk jaar, 06/04/2027 is één keer.</p></td></tr>
				<tr><th scope="row"><label for="k-note">Zin onder de uren</label></th><td><input id="k-note" class="large-text" name="keeting[note]" value="<?php echo esc_attr( $options['note'] ); ?>"></td></tr>
				<tr><th scope="row"><label for="k-email">Berichten gaan naar</label></th><td><input id="k-email" class="regular-text" type="email" name="keeting[email]" value="<?php echo esc_attr( $options['email'] ); ?>"></td></tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
