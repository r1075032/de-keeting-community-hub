<?php
/**
 * [keeting_gift] toont een betaalcode voor bank-apps. [keeting_formulier] stuurt een e-mail.
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'keeting_gift', function () {
	wp_enqueue_script( 'keeting-qr', get_theme_file_uri( 'assets/qrcode.js' ), array(), '2.0.4', true );
	wp_enqueue_script( 'keeting-gift', get_theme_file_uri( 'assets/gift.js' ), array( 'keeting-qr' ), '1.0.0', true );
	ob_start();
	?>
	<div class="split top-align" data-gift>
		<div>
			<h1>Doe een gift</h1>
			<p class="lead">Kies een bedrag en scan de code met je bank-app.</p>
			<fieldset class="amounts">
				<legend>Bedrag</legend>
				<?php foreach ( array( 10, 25, 50 ) as $amount ) : ?>
					<label><input type="radio" name="amount" value="<?php echo (int) $amount; ?>"<?php checked( 25, $amount ); ?>><span>€<?php echo (int) $amount; ?></span></label>
				<?php endforeach; ?>
				<label><input type="radio" name="amount" value="own"><span>Ander bedrag</span></label>
			</fieldset>
			<div class="field" data-own hidden>
				<label for="own">Jouw bedrag in euro</label>
				<input id="own" inputmode="decimal" aria-describedby="own-help">
				<small id="own-help">Bijvoorbeeld 12,50.</small>
			</div>
		</div>
		<div class="bubble qr" aria-live="polite">
			<div class="code" data-code><noscript>Zet JavaScript aan of schrijf over naar BE86 0012 5612 5950.</noscript></div>
			<p><strong data-text></strong></p>
			<p data-check>Controleer in je bank-app of er "De Keeting vzw" staat.</p>
		</div>
	</div>
	<?php
	return ob_get_clean();
} );

add_shortcode( 'keeting_formulier', function () {
	$result   = sanitize_key( $_GET['bericht'] ?? '' );
	$messages = array(
		'verstuurd' => 'Je bericht is verstuurd. We antwoorden zo snel mogelijk.',
		'fout'      => 'Je bericht is niet verstuurd. Probeer opnieuw of bel 015 27 09 25.',
		'onvolledig' => 'Vul je naam, een geldig e-mailadres en je bericht in.',
	);
	ob_start();
	?>
	<form class="form" id="formulier" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
		<h2>Stel je vraag</h2>
		<?php if ( isset( $messages[ $result ] ) ) : ?>
			<p class="notice" role="<?php echo 'verstuurd' === $result ? 'status' : 'alert'; ?>"><?php echo esc_html( $messages[ $result ] ); ?></p>
		<?php endif; ?>
		<input type="hidden" name="action" value="keeting_formulier">
		<input type="hidden" name="terug" value="<?php echo esc_url( get_permalink() ); ?>">
		<?php wp_nonce_field( 'keeting_formulier', 'keeting_nonce', false ); ?>
		<p hidden><label>Laat dit leeg <input name="website" tabindex="-1" autocomplete="off"></label></p>
		<div class="field"><label for="naam">Naam</label><input id="naam" name="naam" autocomplete="name" required></div>
		<div class="field"><label for="email">E-mail</label><input id="email" name="email" type="email" autocomplete="email" required></div>
		<div class="field"><label for="bericht">Bericht</label><textarea id="bericht" name="bericht" rows="6" required></textarea></div>
		<button class="btn" type="submit">Verstuur je bericht</button>
	</form>
	<?php
	return ob_get_clean();
} );

function keeting_handle_form() {
	$back = wp_validate_redirect( esc_url_raw( wp_unslash( $_POST['terug'] ?? '' ) ), home_url( '/contact/' ) );
	$done = function ( $result ) use ( $back ) {
		wp_safe_redirect( add_query_arg( 'bericht', $result, $back ) . '#formulier' );
		exit;
	};
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['keeting_nonce'] ?? '' ) ), 'keeting_formulier' ) ) {
		$done( 'fout' );
	}
	if ( ! empty( $_POST['website'] ) ) {
		$done( 'verstuurd' ); // Een robot vulde het verborgen veld in.
	}
	$name    = sanitize_text_field( wp_unslash( $_POST['naam'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['bericht'] ?? '' ) );
	if ( ! $name || ! is_email( $email ) || ! $message ) {
		$done( 'onvolledig' );
	}
	$sent = wp_mail( keeting_options()['email'], "Vraag van $name via de website", "$message\n\n$name\n$email", array( "Reply-To: $email" ) );
	$done( $sent ? 'verstuurd' : 'fout' );
}
add_action( 'admin_post_keeting_formulier', 'keeting_handle_form' );
add_action( 'admin_post_nopriv_keeting_formulier', 'keeting_handle_form' );
