<?php
/**
 * Black Gold theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'BLACKGOLD_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'BLACKGOLD_DIR', get_template_directory() );
define( 'BLACKGOLD_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 1152;
}

require BLACKGOLD_DIR . '/inc/defaults.php';
require BLACKGOLD_DIR . '/inc/cache.php';
require BLACKGOLD_DIR . '/inc/template-functions.php';
require BLACKGOLD_DIR . '/inc/template-tags.php';
require BLACKGOLD_DIR . '/inc/setup.php';
require BLACKGOLD_DIR . '/inc/enqueue.php';
require BLACKGOLD_DIR . '/inc/navigation.php';
require BLACKGOLD_DIR . '/inc/pagination.php';
require BLACKGOLD_DIR . '/inc/rewrites.php';
require BLACKGOLD_DIR . '/inc/search.php';
require BLACKGOLD_DIR . '/inc/related-posts.php';
require BLACKGOLD_DIR . '/inc/schema.php';
require BLACKGOLD_DIR . '/inc/rest.php';

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require BLACKGOLD_DIR . '/inc/meta-fields.php';
	require BLACKGOLD_DIR . '/inc/meta-boxes.php';
	require BLACKGOLD_DIR . '/inc/meta-save.php';

	add_action( 'add_meta_boxes', 'blackgold_register_meta_boxes' );
	add_action( 'save_post', 'blackgold_save_meta_boxes', 10, 2 );
}

if ( isset( $GLOBALS['wp_customize'] ) || is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require BLACKGOLD_DIR . '/inc/customizer.php';

	add_action( 'customize_register', 'blackgold_customize_register' );
}

if ( is_admin() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	require BLACKGOLD_DIR . '/inc/demo/data.php';
	require BLACKGOLD_DIR . '/inc/demo/generators.php';
	require BLACKGOLD_DIR . '/inc/demo/import.php';
	require BLACKGOLD_DIR . '/inc/demo/admin.php';

	add_action( 'admin_menu', 'blackgold_demo_admin_menu' );
	add_action( 'admin_init', 'blackgold_demo_handle_admin_post' );
}

add_action( 'after_setup_theme', 'blackgold_setup' );
add_action( 'after_switch_theme', 'blackgold_seed_theme_mods' );
add_action( 'after_switch_theme', 'blackgold_flush_rewrites' );
add_filter( 'use_block_editor_for_post_type', 'blackgold_disable_block_editor', 10, 2 );
add_filter( 'comments_open', 'blackgold_close_comments', 10, 2 );
add_filter( 'pings_open', 'blackgold_close_comments', 10, 2 );
add_filter( 'feed_links_show_comments_feed', '__return_false' );
add_filter( 'image_size_names_choose', 'blackgold_media_size_names' );
add_filter( 'excerpt_more', 'blackgold_excerpt_more' );
add_filter( 'excerpt_length', 'blackgold_excerpt_length' );
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );
add_filter( 'default_post_metadata', 'blackgold_default_post_metadata', 10, 3 );

add_action( 'added_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );
add_action( 'updated_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );
add_action( 'deleted_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );

add_action( 'wp_enqueue_scripts', 'blackgold_enqueue_assets' );
add_action( 'wp_enqueue_scripts', 'blackgold_dequeue_block_assets', 100 );
add_action( 'wp_head', 'blackgold_preload_fonts', 1 );
add_action( 'admin_enqueue_scripts', 'blackgold_enqueue_admin_assets' );

add_action( 'init', 'blackgold_register_rewrites' );
add_filter( 'query_vars', 'blackgold_register_query_vars' );
add_action( 'pre_get_posts', 'blackgold_filter_query' );
add_action( 'template_redirect', 'blackgold_validate_filter' );
add_action( 'template_redirect', 'blackgold_redirect_search_url' );

add_action( 'wp_head', 'blackgold_output_schema', 20 );

add_action( 'save_post', 'blackgold_invalidate_post_caches' );
add_action( 'before_delete_post', 'blackgold_snapshot_post_tags' );
add_action( 'deleted_post', 'blackgold_invalidate_post_caches' );
add_action( 'deleted_post', 'blackgold_forget_deleted_post', 20 );
add_action( 'set_object_terms', 'blackgold_invalidate_term_caches', 10, 6 );
add_action( 'switch_theme', 'blackgold_flush_caches' );

add_action( 'rest_api_init', 'blackgold_register_rest_routes' );
add_action( 'admin_post_nopriv_blackgold_contact', 'blackgold_handle_contact_post' );
add_action( 'admin_post_blackgold_contact', 'blackgold_handle_contact_post' );
