<?php
/**
 * Theme setup: supports, menus, image sizes, editor and comment behaviour.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, menus and image sizes.
 */
function blackgold_setup() {
	load_theme_textdomain( 'wp-blackgold', BLACKGOLD_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'wp-blackgold' ),
		]
	);

	set_post_thumbnail_size( 800, 450, true );
	add_image_size( 'blackgold-preview', 800, 450, true );

	blackgold_disable_comment_support();
}

/**
 * Remove comment and trackback support from posts and pages.
 */
function blackgold_disable_comment_support() {
	foreach ( [ 'post', 'page' ] as $post_type ) {
		if ( post_type_supports( $post_type, 'comments' ) ) {
			remove_post_type_support( $post_type, 'comments' );
		}

		if ( post_type_supports( $post_type, 'trackbacks' ) ) {
			remove_post_type_support( $post_type, 'trackbacks' );
		}
	}
}

/**
 * Force comments and pings closed.
 */
function blackgold_close_comments( $open, $post_id ) {
	unset( $open, $post_id );

	return false;
}

/**
 * Disable the block editor for every post type.
 */
function blackgold_disable_block_editor( $use_block_editor, $post_type ) {
	unset( $use_block_editor, $post_type );

	return false;
}

/**
 * Expose the preview image size in the media dialog.
 */
function blackgold_media_size_names( $sizes ) {
	$sizes['blackgold-preview'] = esc_html__( 'Preview (800×450)', 'wp-blackgold' );

	return $sizes;
}

/**
 * Replace the excerpt ellipsis.
 */
function blackgold_excerpt_more( $more ) {
	unset( $more );

	return '…';
}

/**
 * Set the excerpt length to match the card design.
 */
function blackgold_excerpt_length( $length ) {
	unset( $length );

	return 22;
}
