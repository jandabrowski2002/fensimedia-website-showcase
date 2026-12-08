<?php
/**
 * Excerpt from the fensimedia-core plugin (inc/packages.php), shortened. Comments translated to English.
 *
 * Packages and prices – a single source of truth. The client edits prices in Settings → Fensi Media,
 * and every page, FAQ answer and service tile picks them up through a shortcode:
 *   [cena id="content-day"]               → "od 1 790 zł jednorazowo"  ("from 1,790 PLN one-off")
 *   [cena id="content-day" pokaz="kwota"] → "1 790 zł"
 */

defined( 'ABSPATH' ) || exit;

const FENSIMEDIA_PRICES_OPTION = 'fensimedia_prices';

/**
 * Packages: id => [name, default price, suffix, service page URL].
 */
function fensimedia_packages() {
	$cd = array( 'suffix' => 'jednorazowo', 'url' => '/content-day/#pakiety' ); // "one-off"
	$sm = array( 'suffix' => 'miesięcznie', 'url' => '/social-media/#pakiety' ); // "monthly"

	return array(
		'content-day'          => array( 'name' => 'Content Day MINI', 'price' => 1790 ) + $cd,
		'content-day-standard' => array( 'name' => 'Content Day STANDARD', 'price' => 2600 ) + $cd,
		'social-media'         => array( 'name' => 'Fensi Studio – Package 1', 'price' => 1290 ) + $sm,
		// … 12 more packages
	);
}

/** Current price: saved in settings, otherwise the default. */
function fensimedia_get_price( $id ) {
	$packages = fensimedia_packages();
	if ( ! isset( $packages[ $id ] ) ) {
		return null;
	}
	$saved = get_option( FENSIMEDIA_PRICES_OPTION, array() );
	return isset( $saved[ $id ] ) ? (int) $saved[ $id ] : $packages[ $id ]['price'];
}

/** Polish money format: 1790 → "1 790 zł", with non-breaking spaces so it never wraps. */
function fensimedia_format_price( $amount ) {
	return number_format( $amount, 0, ',', "\u{00A0}" ) . "\u{00A0}zł";
}

add_shortcode(
	'cena',
	function ( $atts ) {
		$atts     = shortcode_atts( array( 'id' => '', 'pokaz' => 'pelna' ), $atts, 'cena' );
		$id       = sanitize_key( $atts['id'] );
		$price    = fensimedia_get_price( $id );
		$packages = fensimedia_packages();

		if ( null === $price ) {
			// Typo in a shortcode: visible to editors, invisible to visitors.
			return current_user_can( 'edit_posts' ) ? '[cena: unknown package "' . esc_html( $id ) . '"]' : '';
		}

		$amount = fensimedia_format_price( $price );
		if ( 'kwota' === $atts['pokaz'] ) {
			return esc_html( $amount );
		}
		return esc_html( trim( 'od ' . $amount . ' ' . $packages[ $id ]['suffix'] ) );
	}
);

// Settings API: only known package ids are stored, every value cast to a non-negative integer.
add_action(
	'admin_init',
	function () {
		register_setting(
			'fensimedia_settings',
			FENSIMEDIA_PRICES_OPTION,
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => function ( $input ) {
					$clean = array();
					foreach ( array_keys( fensimedia_packages() ) as $id ) {
						if ( isset( $input[ $id ] ) && '' !== $input[ $id ] ) {
							$clean[ $id ] = absint( $input[ $id ] );
						}
					}
					return $clean;
				},
			)
		);
	}
);
