<?php
/**
 * Pretty search URLs.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect ?s= search requests to /search/{term}/.
 */
function blackgold_redirect_search_url() {
	if ( ! is_search() || is_admin() ) {
		return;
	}

	if ( ! get_option( 'permalink_structure' ) ) {
		return;
	}

	if ( ! isset( $_GET['s'] ) ) {
		return;
	}

	$term = get_query_var( 's' );

	if ( '' === trim( (string) $term ) ) {
		return;
	}

	$destination = get_search_link( $term );

	$paged = (int) get_query_var( 'paged' );

	if ( $paged > 1 ) {
		$destination = trailingslashit( $destination ) . user_trailingslashit( 'page/' . $paged );
	}

	wp_safe_redirect( $destination, 301 );
	exit;
}

/**
 * Get the search form action URL.
 */
function blackgold_search_action_url() {
	return home_url( '/' );
}
