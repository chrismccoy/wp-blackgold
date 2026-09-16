<?php
/**
 * Asset registration for the front end, the Customizer preview and wp-admin.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get a cache-busting version string for a theme asset.
 */
function blackgold_asset_version( $relative_path ) {
	if ( 'production' === wp_get_environment_type() ) {
		return BLACKGOLD_VERSION;
	}

	$absolute = BLACKGOLD_DIR . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $absolute ) ) {
		return (string) filemtime( $absolute );
	}

	return BLACKGOLD_VERSION;
}

/**
 * Enqueue front-end styles and scripts.
 */
function blackgold_enqueue_assets() {
	wp_enqueue_style(
		'wp-blackgold-theme',
		BLACKGOLD_URI . '/assets/css/theme.css',
		[],
		blackgold_asset_version( 'assets/css/theme.css' )
	);

	$script_args = [
		'in_footer' => true,
		'strategy'  => 'defer',
	];

	wp_enqueue_script(
		'wp-blackgold-navigation',
		BLACKGOLD_URI . '/assets/js/navigation.js',
		[],
		blackgold_asset_version( 'assets/js/navigation.js' ),
		$script_args
	);

	if ( is_singular() ) {
		wp_enqueue_script(
			'wp-blackgold-copy',
			BLACKGOLD_URI . '/assets/js/copy.js',
			[],
			blackgold_asset_version( 'assets/js/copy.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-blackgold-copy',
			'blackgoldCopy',
			[
				'copied' => esc_html__( 'Copied', 'wp-blackgold' ),
				'manual' => esc_html__( 'Select and copy', 'wp-blackgold' ),
			]
		);
	}

	if ( blackgold_is_product_index() || is_page_template( 'template-pages/template-downloads.php' ) ) {
		wp_enqueue_script(
			'wp-blackgold-filters',
			BLACKGOLD_URI . '/assets/js/filters.js',
			[],
			blackgold_asset_version( 'assets/js/filters.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-blackgold-filters',
			'blackgoldFilters',
			[
				'endpoint'  => esc_url_raw( rest_url( 'wp-blackgold/v1/products' ) ),
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'allLabel'  => blackgold_mod( 'blackgold_filter_all_label' ),
				'emptyText' => esc_html__( 'No products in this category yet.', 'wp-blackgold' ),
				'announce'  => esc_html__( '%1$d products, filtered by %2$s', 'wp-blackgold' ),
				'announceAll' => esc_html__( '%d products, showing all', 'wp-blackgold' ),
			]
		);
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'wp-blackgold-contact-form',
			BLACKGOLD_URI . '/assets/js/contact-form.js',
			[],
			blackgold_asset_version( 'assets/js/contact-form.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-blackgold-contact-form',
			'blackgoldContact',
			[
				'endpoint' => esc_url_raw( rest_url( 'wp-blackgold/v1/contact' ) ),
				'nonce'    => wp_create_nonce( 'wp_rest' ),
				'success'  => blackgold_mod( 'blackgold_contact_success' ),
				'error'    => blackgold_mod( 'blackgold_contact_error' ),
				'sending'  => esc_html__( 'Sending…', 'wp-blackgold' ),
			]
		);
	}
}

/**
 * Preload the font files.
 */
function blackgold_preload_fonts() {
	$fonts = blackgold_available_fonts();

	foreach ( $fonts as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( BLACKGOLD_URI . '/' . $font )
		);
	}
}

/**
 * Get the font files that are actually present.
 */
function blackgold_available_fonts() {
	$candidates = [
		'assets/fonts/inter-variable.woff2',
		'assets/fonts/jetbrains-mono-variable.woff2',
	];

	return array_values(
		array_filter(
			$candidates,
			static function ( $font ) {
				return file_exists( BLACKGOLD_DIR . '/' . $font );
			}
		)
	);
}

/**
 * Remove block editor stylesheets from the front end.
 */
function blackgold_dequeue_block_assets() {
	$handles = [
		'wp-block-library',
		'wp-block-library-theme',
		'global-styles',
		'classic-theme-styles',
	];

	foreach ( $handles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
}

/**
 * Enqueue the meta box UI on post and page edit screens.
 */
function blackgold_enqueue_admin_assets( $hook_suffix ) {
	$is_editor = in_array( $hook_suffix, [ 'post.php', 'post-new.php' ], true );
	$is_demo   = ( 'tools_page_blackgold-demo' === $hook_suffix );

	if ( ! $is_editor && ! $is_demo ) {
		return;
	}

	if ( $is_editor ) {
		$screen = get_current_screen();

		if ( ! $screen instanceof WP_Screen || ! in_array( $screen->post_type, [ 'post', 'page' ], true ) ) {
			return;
		}
	}

	wp_enqueue_style(
		'wp-blackgold-admin',
		BLACKGOLD_URI . '/assets/css/admin.css',
		[],
		blackgold_asset_version( 'assets/css/admin.css' )
	);

	if ( $is_demo ) {
		return;
	}

	wp_enqueue_script(
		'wp-blackgold-admin-meta-boxes',
		BLACKGOLD_URI . '/assets/js/admin-meta-boxes.js',
		[ 'jquery', 'jquery-ui-sortable' ],
		blackgold_asset_version( 'assets/js/admin-meta-boxes.js' ),
		[ 'in_footer' => true ]
	);

	wp_localize_script(
		'wp-blackgold-admin-meta-boxes',
		'blackgoldAdmin',
		[
			'confirmRemove' => esc_html__( 'Remove this row?', 'wp-blackgold' ),
			'rowLabel'      => esc_html__( 'Row', 'wp-blackgold' ),
			'dragLabel'     => esc_html__( 'Drag to reorder', 'wp-blackgold' ),
			'removeLabel'   => esc_html__( 'Remove row', 'wp-blackgold' ),
		]
	);
}
