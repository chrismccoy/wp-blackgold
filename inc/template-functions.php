<?php
/**
 * Utility helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current request renders the filterable product index.
 */
function blackgold_is_product_index() {
	return is_home() || '' !== (string) get_query_var( 'blackgold_filter' );
}

/**
 * Read a theme post meta value.
 */
function blackgold_meta( $key, $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$value = get_post_meta( $post_id, '_blackgold_' . $key, true );

	return is_string( $value ) ? $value : '';
}

/**
 * Read a repeatable meta field.
 */
function blackgold_repeater( $key, $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$rows = get_post_meta( $post_id, '_blackgold_' . $key, true );

	if ( ! is_array( $rows ) ) {
		return [];
	}

	return array_values( $rows );
}

/**
 * Split a comma-separated setting into a clean list.
 */
function blackgold_split_list( $value ) {
	if ( '' === trim( (string) $value ) ) {
		return [];
	}

	$items = explode( ',', (string) $value );
	$items = array_map( 'trim', $items );

	return array_values( array_filter( $items, 'strlen' ) );
}

/**
 * Replace {token} placeholders in a user-supplied string.
 */
function blackgold_tokens( $text, $tokens ) {
	$search  = [];
	$replace = [];

	foreach ( $tokens as $name => $value ) {
		$search[]  = '{' . $name . '}';
		$replace[] = (string) $value;
	}

	return str_replace( $search, $replace, (string) $text );
}

/**
 * Get the footer suffix for the current template context.
 */
function blackgold_footer_suffix() {
	if ( is_404() ) {
		return blackgold_mod( 'blackgold_footer_suffix_404' );
	}

	if ( is_search() ) {
		return blackgold_mod( 'blackgold_footer_suffix_search' );
	}

	if ( is_category() ) {
		return blackgold_mod( 'blackgold_footer_suffix_category' );
	}

	if ( is_tag() ) {
		return blackgold_mod( 'blackgold_footer_suffix_tag' );
	}

	if ( is_archive() ) {
		return blackgold_mod( 'blackgold_footer_suffix_archive' );
	}

	if ( is_page() ) {
		$page_suffix = blackgold_meta( 'footer_suffix', get_queried_object_id() );

		if ( '' !== $page_suffix ) {
			return $page_suffix;
		}

		return blackgold_mod( 'blackgold_footer_suffix_page' );
	}

	if ( is_single() ) {
		$version = blackgold_meta( 'version', get_queried_object_id() );
		$title   = get_the_title( get_queried_object_id() );

		return '' !== $version ? $title . ' ' . $version : $title;
	}

	return blackgold_mod( 'blackgold_footer_suffix_home' );
}

/**
 * Whether a post has the complete download data required to render a card.
 */
function blackgold_has_download( $post_id = null ) {
	foreach ( [ 'download_text', 'download_url', 'version' ] as $key ) {
		if ( '' === trim( blackgold_meta( $key, $post_id ) ) ) {
			return false;
		}
	}

	return true;
}

/**
 * The meta key marking a post as having complete download details.
 */
const BLACKGOLD_DOWNLOAD_FLAG = '_blackgold_has_download';

/**
 * How many download cards the downloads page renders.
 */
function blackgold_download_limit() {
	/**
	 * Filters the number of download cards rendered.
	 */
	return (int) apply_filters( 'blackgold_download_limit', 100 );
}

/**
 * Build the WP_Query arguments for the downloads page grid.
 */
function blackgold_download_query_args() {
	return [
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => blackgold_download_limit(),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_query'          => [
			[
				'key'     => BLACKGOLD_DOWNLOAD_FLAG,
				'compare' => 'EXISTS',
			],
		],
	];
}

/**
 * Move sticky posts to the front of a download result set.
 */
function blackgold_sort_downloads( $posts ) {
	$sticky = get_option( 'sticky_posts' );

	if ( ! is_array( $sticky ) || empty( $sticky ) ) {
		return $posts;
	}

	$sticky = array_map( 'intval', $sticky );

	$featured = [];
	$rest     = [];

	foreach ( $posts as $post ) {
		if ( in_array( (int) $post->ID, $sticky, true ) ) {
			$featured[] = $post;

			continue;
		}

		$rest[] = $post;
	}

	return array_merge( $featured, $rest );
}

/**
 * Count the posts eligible for the downloads page.
 */
function blackgold_download_total() {
	global $wpdb;

	$args = blackgold_download_query_args();
	$meta = $args['meta_query'][0];

	return (int) blackgold_cache_remember(
		blackgold_cache_key( 'download_total' ),
		static function () use ( $wpdb, $args, $meta ) {
			return (int) $wpdb->get_var(
				$wpdb->prepare(
					"SELECT COUNT(DISTINCT p.ID) FROM {$wpdb->posts} p
					 INNER JOIN {$wpdb->postmeta} m ON m.post_id = p.ID
					 WHERE p.post_type = %s
					   AND p.post_status = %s
					   AND m.meta_key = %s",
					$args['post_type'],
					$args['post_status'],
					$meta['key']
				)
			);
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Keep the download flag in step with the fields it summarises.
 */
function blackgold_sync_download_flag( $post_id ) {
	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return false;
	}

	$complete = blackgold_has_download( $post_id );

	if ( $complete ) {
		update_post_meta( $post_id, BLACKGOLD_DOWNLOAD_FLAG, '1' );
	} elseif ( metadata_exists( 'post', $post_id, BLACKGOLD_DOWNLOAD_FLAG ) ) {
		delete_post_meta( $post_id, BLACKGOLD_DOWNLOAD_FLAG );
	}

	return $complete;
}

/**
 * Meta keys the download flag is derived from.
 */
const BLACKGOLD_DOWNLOAD_SOURCE_KEYS = [
	'_blackgold_download_text',
	'_blackgold_download_url',
	'_blackgold_version',
];

/**
 * Rewrite the download flag whenever a field it summarises changes.
 */
function blackgold_sync_download_flag_on_meta( $meta_id, $post_id, $meta_key ) {
	unset( $meta_id );

	if ( ! in_array( $meta_key, BLACKGOLD_DOWNLOAD_SOURCE_KEYS, true ) ) {
		return;
	}

	blackgold_sync_download_flag( $post_id );
}

/**
 * Get the categories used by downloadable posts.
 */
function blackgold_download_categories( $post_ids ) {
	if ( empty( $post_ids ) ) {
		return [];
	}

	$key = blackgold_cache_key( 'download_cats' );

	$term_ids = blackgold_cache_remember(
		$key,
		static function () use ( $post_ids ) {
			$terms = wp_get_object_terms(
				$post_ids,
				'category',
				[
					'orderby' => 'name',
					'fields'  => 'ids',
				]
			);

			return is_wp_error( $terms ) ? [] : $terms;
		},
		12 * HOUR_IN_SECONDS
	);

	if ( empty( $term_ids ) ) {
		return [];
	}

	$terms = get_terms(
		[
			'taxonomy' => 'category',
			'include'  => $term_ids,
			'orderby'  => 'name',
		]
	);

	return is_wp_error( $terms ) ? [] : $terms;
}

/**
 * Get the categories offered by the product index filter strip.
 */
function blackgold_filter_categories() {
	$terms = get_terms(
		[
			'taxonomy'   => 'category',
			'hide_empty' => true,
			'orderby'    => 'name',
		]
	);

	return is_wp_error( $terms ) ? [] : $terms;
}

/**
 * Get tags that co-occur with the current tag.
 */
function blackgold_related_tags( $term_id, $limit = 3 ) {
	$term_id = (int) $term_id;
	$limit   = max( 1, (int) $limit );

	if ( ! $term_id ) {
		return [];
	}

	$key = blackgold_cache_key( 'related_tags', $term_id . '_' . $limit );

	$related_ids = blackgold_cache_remember(
		$key,
		static function () use ( $term_id, $limit ) {
			$post_ids = get_posts(
				[
					'post_type'      => 'post',
					'post_status'    => 'publish',
					'posts_per_page' => 100,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'tax_query'      => [
						[
							'taxonomy' => 'post_tag',
							'field'    => 'term_id',
							'terms'    => $term_id,
						],
					],
				]
			);

			if ( empty( $post_ids ) ) {
				return [];
			}

			$tags = wp_get_object_terms( $post_ids, 'post_tag', [ 'fields' => 'ids' ] );

			if ( is_wp_error( $tags ) || empty( $tags ) ) {
				return [];
			}

			$counts = array_count_values( array_map( 'intval', $tags ) );
			unset( $counts[ $term_id ] );

			arsort( $counts );

			return array_slice( array_keys( $counts ), 0, $limit );
		},
		12 * HOUR_IN_SECONDS
	);

	if ( empty( $related_ids ) ) {
		return [];
	}

	$terms = get_terms(
		[
			'taxonomy' => 'post_tag',
			'include'  => $related_ids,
			'orderby'  => 'include',
		]
	);

	return is_wp_error( $terms ) ? [] : $terms;
}

/**
 * Whether a post was meaningfully edited after publication.
 */
function blackgold_is_updated( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();

	if ( ! $post_id ) {
		return false;
	}

	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	return ( $modified - $published ) > DAY_IN_SECONDS;
}

/**
 * Get the filename of a post's featured image.
 */
function blackgold_preview_filename( $post_id = null ) {
	$post_id       = $post_id ? (int) $post_id : get_the_ID();
	$attachment_id = $post_id ? get_post_thumbnail_id( $post_id ) : 0;

	if ( ! $attachment_id ) {
		return '';
	}

	$url = wp_get_attachment_url( $attachment_id );

	return $url ? wp_basename( $url ) : '';
}

/**
 * Get the URL of the product index, honouring an active category filter.
 */
function blackgold_filter_url( $slug = '' ) {
	$slug = sanitize_title( $slug );

	if ( '' === $slug ) {
		return blackgold_index_url();
	}

	return home_url( user_trailingslashit( 'filter/' . $slug ) );
}

/**
 * Get the URL of the product index itself.
 */
function blackgold_index_url() {
	$posts_page = (int) get_option( 'page_for_posts' );

	if ( $posts_page && 'page' === get_option( 'show_on_front' ) ) {
		return get_permalink( $posts_page );
	}

	return home_url( '/' );
}

/**
 * Get the currently active filter slug.
 */
function blackgold_active_filter() {
	return sanitize_title( (string) get_query_var( 'blackgold_filter' ) );
}
