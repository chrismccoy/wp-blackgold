<?php
/**
 * Custom rewrite rules for the filtered product index.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the /filter/ rewrite rules.
 */
function blackgold_register_rewrites() {
	add_rewrite_rule(
		'^filter/([^/]+)/page/([0-9]+)/?$',
		'index.php?blackgold_filter=$matches[1]&paged=$matches[2]',
		'top'
	);

	add_rewrite_rule(
		'^filter/([^/]+)/?$',
		'index.php?blackgold_filter=$matches[1]',
		'top'
	);
}

/**
 * Register the filter query variable.
 */
function blackgold_register_query_vars( $vars ) {
	$vars[] = 'blackgold_filter';

	return $vars;
}

/**
 * Apply the category filter to the main query.
 */
function blackgold_filter_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$slug = sanitize_title( (string) $query->get( 'blackgold_filter' ) );

	if ( '' === $slug ) {
		return;
	}

	$query->set( 'category_name', $slug );
	$query->set( 'post_type', 'post' );

	$query->set( 'ignore_sticky_posts', true );

	$query->is_home     = true;
	$query->is_archive  = false;
	$query->is_category = false;
	$query->is_tax      = false;
	$query->is_page     = false;
	$query->is_single   = false;
	$query->is_404      = false;
}

/**
 * Redirect /filter/{slug}/ to the index when the category does not exist.
 */
function blackgold_validate_filter() {
	global $wp_query;

	$slug = blackgold_active_filter();

	if ( '' === $slug ) {
		return;
	}

	if ( $wp_query instanceof WP_Query && $wp_query->post_count > 0 ) {
		return;
	}

	if ( get_term_by( 'slug', $slug, 'category' ) ) {
		return;
	}

	wp_safe_redirect( blackgold_index_url(), 302 );
	exit;
}

/**
 * Flush rewrite rules once, on theme activation.
 */
function blackgold_flush_rewrites() {
	blackgold_register_rewrites();
	flush_rewrite_rules();
}
