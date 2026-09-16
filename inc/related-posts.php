<?php
/**
 * Related products.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get products related to the given post.
 */
function blackgold_get_related_posts( $post_id = null, $count = 3 ) {
	$post_id = $post_id ? (int) $post_id : get_the_ID();
	$count   = max( 1, (int) $count );

	if ( ! $post_id ) {
		return [];
	}

	$key = blackgold_cache_key( 'related_posts', $post_id . '_' . $count );

	$ids = blackgold_cache_remember(
		$key,
		static function () use ( $post_id, $count ) {
			return blackgold_query_related_ids( $post_id, $count );
		},
		12 * HOUR_IN_SECONDS
	);

	if ( empty( $ids ) ) {
		return [];
	}

	$posts = get_posts(
		[
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'post__in'            => $ids,
			'orderby'             => 'post__in',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		]
	);

	return $posts;
}

/**
 * Resolve related post IDs.
 */
function blackgold_query_related_ids( $post_id, $count ) {
	$found = [];

	$tag_ids = wp_get_post_tags( $post_id, [ 'fields' => 'ids' ] );

	if ( ! is_wp_error( $tag_ids ) && ! empty( $tag_ids ) ) {
		$found = get_posts(
			[
				'post_type'           => 'post',
				'post_status'         => 'publish',
				'posts_per_page'      => $count,
				'post__not_in'        => [ $post_id ],
				'fields'              => 'ids',
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
				'orderby'             => 'date',
				'order'               => 'DESC',
				'tax_query'           => [
					[
						'taxonomy' => 'post_tag',
						'field'    => 'term_id',
						'terms'    => $tag_ids,
					],
				],
			]
		);
	}

	if ( count( $found ) >= $count ) {
		return array_map( 'intval', $found );
	}

	$category_ids = wp_get_post_categories( $post_id );

	if ( is_wp_error( $category_ids ) || empty( $category_ids ) ) {
		return array_map( 'intval', $found );
	}

	$exclude = array_merge( [ $post_id ], $found );

	$fallback = get_posts(
		[
			'post_type'           => 'post',
			'post_status'         => 'publish',
			'posts_per_page'      => $count - count( $found ),
			'post__not_in'        => $exclude,
			'fields'              => 'ids',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'orderby'             => 'date',
			'order'               => 'DESC',
			'category__in'        => $category_ids,
		]
	);

	return array_map( 'intval', array_merge( $found, $fallback ) );
}
