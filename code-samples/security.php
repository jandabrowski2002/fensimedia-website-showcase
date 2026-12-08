<?php
/**
 * Excerpt from the fensimedia-core plugin (inc/security.php), shortened. Comments translated to English.
 *
 * Login lockout: 5 failed attempts for an account within 15 minutes lock that account for 15 minutes.
 * Counted per account, not per IP – the site sits behind a CDN, so the visitor's IP is not reliable.
 * Every attempt during the lockout extends it. A password reset lifts it.
 */

defined( 'ABSPATH' ) || exit;

const FENSIMEDIA_LOGIN_MAX_FAILS = 5;
const FENSIMEDIA_LOGIN_WINDOW    = 15 * MINUTE_IN_SECONDS;

// XML-RPC is unused and lets attackers test hundreds of passwords in one request – off entirely.
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );

// Hide usernames from anonymous visitors: REST users endpoint, author archives (/?author=1).
add_filter(
	'rest_endpoints',
	function ( $endpoints ) {
		if ( is_user_logged_in() ) {
			return $endpoints;
		}
		foreach ( array_keys( $endpoints ) as $route ) {
			if ( str_starts_with( $route, '/wp/v2/users' ) ) {
				unset( $endpoints[ $route ] );
			}
		}
		return $endpoints;
	}
);

/** Transient key for a login or e-mail; empty for unknown accounts (nothing to protect, nothing stored). */
function fensimedia_login_key( $login ) {
	$user = is_email( $login ) ? get_user_by( 'email', $login ) : get_user_by( 'login', $login );
	return $user ? 'fm_login_fails_' . $user->ID : '';
}

add_filter(
	'authenticate',
	function ( $user, $username ) {
		$key = $username ? fensimedia_login_key( $username ) : '';
		if ( $key && (int) get_transient( $key ) >= FENSIMEDIA_LOGIN_MAX_FAILS ) {
			return new WP_Error( 'fensimedia_locked', __( 'Too many failed login attempts. Try again in 15 minutes or reset your password.', 'fensimedia-core' ) );
		}
		return $user;
	},
	99, // after core authentication, so the lockout wins over a correct password
	2
);

add_action(
	'wp_login_failed',
	function ( $username ) {
		$key = fensimedia_login_key( $username );
		if ( $key ) {
			set_transient( $key, (int) get_transient( $key ) + 1, FENSIMEDIA_LOGIN_WINDOW );
		}
	}
);

add_action( 'wp_login', fn( $login, $user ) => delete_transient( 'fm_login_fails_' . $user->ID ), 10, 2 );
add_action( 'after_password_reset', fn( $user ) => delete_transient( 'fm_login_fails_' . $user->ID ) );

// Comments are not shown anywhere on the site, so they are closed (otherwise bots spam the dashboard).
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

add_action(
	'send_headers',
	function () {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );
		header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
		if ( is_ssl() ) {
			header( 'Strict-Transport-Security: max-age=31536000' );
		}
	}
);

remove_action( 'wp_head', 'wp_generator' );
