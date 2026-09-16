<?php
/**
 * Transient caching helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build a namespaced transient key.
 */
function blackgold_cache_key( $group, $suffix = '' ) {
	$key = 'blackgold_' . sanitize_key( $group );

	if ( '' !== $suffix ) {
		$key .= '_' . $suffix;
	}

	if ( strlen( $key ) > 160 ) {
		$key = 'blackgold_' . sanitize_key( $group ) . '_' . md5( $key );
	}

	return $key;
}

/**
 * Read a cached value, computing and storing it on a miss.
 */
function blackgold_cache_remember( $key, $callback, $ttl = HOUR_IN_SECONDS ) {
	$cached = get_transient( $key );

	if ( false !== $cached ) {
		return $cached;
	}

	$value = call_user_func( $callback );

	if ( false !== $value ) {
		set_transient( $key, $value, $ttl );
	}

	return $value;
}

/**
 * Delete a set of transients in one statement.
 */
function blackgold_delete_transients( $keys ) {
	global $wpdb;

	$keys = array_values( array_unique( array_filter( (array) $keys, 'strlen' ) ) );

	if ( empty( $keys ) ) {
		return 0;
	}

	if ( wp_using_ext_object_cache() ) {
		foreach ( $keys as $key ) {
			delete_transient( $key );
		}

		return count( $keys );
	}

	$deleted = 0;

	foreach ( array_chunk( $keys, 100 ) as $chunk ) {
		$names = [];

		foreach ( $chunk as $key ) {
			$names[] = '_transient_' . $key;
			$names[] = '_transient_timeout_' . $key;
		}

		$placeholders = implode( ', ', array_fill( 0, count( $names ), '%s' ) );

		$deleted += (int) $wpdb->query(
			$wpdb->prepare(
				"DELETE FROM {$wpdb->options} WHERE option_name IN ( {$placeholders} )", // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- placeholders built from a counted array.
				$names
			)
		);

		foreach ( $names as $name ) {
			wp_cache_delete( $name, 'options' );
		}
	}

	return $deleted;
}

/**
 * Whether a post ID refers to real, cacheable content.
 */
function blackgold_is_real_post( $post_id ) {
	$post_id = (int) $post_id;

	if ( ! $post_id ) {
		return false;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return false;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return false;
	}

	return 'post' === blackgold_cached_post_type( $post_id );
}

/**
 * Get a post's type, falling back to the snapshot taken before deletion.
 */
function blackgold_cached_post_type( $post_id ) {
	$snapshot = blackgold_deleted_post_type( $post_id );

	if ( null !== $snapshot ) {
		return $snapshot;
	}

	$type = get_post_type( $post_id );

	return $type ? $type : '';
}

/**
 * Read or write the pre-deletion post type for a post.
 */
function blackgold_deleted_post_type( $post_id, $store = null ) {
	static $types = [];

	$post_id = (int) $post_id;

	if ( false === $store ) {
		unset( $types[ $post_id ] );

		return null;
	}

	if ( null !== $store ) {
		$types[ $post_id ] = (string) $store;

		return $types[ $post_id ];
	}

	return $types[ $post_id ] ?? null;
}

/**
 * Delete the cached entries belonging to one post.
 */
function blackgold_invalidate_post_caches( $post_id ) {
	if ( ! blackgold_is_real_post( $post_id ) ) {
		return;
	}

	$post_id = (int) $post_id;

	$keys = [];

	foreach ( blackgold_cached_related_counts() as $count ) {
		$keys[] = blackgold_cache_key( 'related_posts', $post_id . '_' . $count );
	}

	$keys[] = blackgold_cache_key( 'download_cats' );
	$keys[] = blackgold_cache_key( 'download_total' );

	foreach ( blackgold_tag_keys( blackgold_post_tag_ids( $post_id ) ) as $key ) {
		$keys[] = $key;
	}

	blackgold_delete_transients( $keys );
}

/**
 * Build the related-tag cache keys for a set of tags.
 */
function blackgold_tag_keys( $term_ids ) {
	$keys = [];

	foreach ( (array) $term_ids as $term_id ) {
		foreach ( blackgold_cached_related_counts() as $count ) {
			$keys[] = blackgold_cache_key( 'related_tags', (int) $term_id . '_' . $count );
		}
	}

	return $keys;
}

/**
 * Get a post's tag IDs, using the snapshot taken before deletion when there is one
 */
function blackgold_post_tag_ids( $post_id ) {
	$snapshot = blackgold_deleted_post_tags( $post_id );

	if ( null !== $snapshot ) {
		return $snapshot;
	}

	$tag_ids = wp_get_post_tags( $post_id, [ 'fields' => 'ids' ] );

	return is_wp_error( $tag_ids ) ? [] : $tag_ids;
}

/**
 * Read or write the pre-deletion tag snapshot for a post.
 */
function blackgold_deleted_post_tags( $post_id, $store = null ) {
	static $snapshots = [];

	$post_id = (int) $post_id;

	if ( false === $store ) {
		unset( $snapshots[ $post_id ] );

		return null;
	}

	if ( null !== $store ) {
		$snapshots[ $post_id ] = array_map( 'intval', (array) $store );

		return $snapshots[ $post_id ];
	}

	return $snapshots[ $post_id ] ?? null;
}

/**
 * Remember a post's tags before it is deleted.
 */
function blackgold_snapshot_post_tags( $post_id ) {
	blackgold_deleted_post_type( $post_id, (string) get_post_type( $post_id ) );

	if ( 'post' !== get_post_type( $post_id ) ) {
		return;
	}

	$tag_ids = wp_get_post_tags( $post_id, [ 'fields' => 'ids' ] );

	blackgold_deleted_post_tags( $post_id, is_wp_error( $tag_ids ) ? [] : $tag_ids );
}

/**
 * Release a deleted post's snapshots.
 */
function blackgold_forget_deleted_post( $post_id ) {
	if ( null === blackgold_deleted_post_type( $post_id ) ) {
		return;
	}

	blackgold_deleted_post_type( $post_id, false );
	blackgold_deleted_post_tags( $post_id, false );
}

/**
 * Delete the cached related-tag lists for the given tags.
 */
function blackgold_invalidate_tag_caches( $term_ids ) {
	blackgold_delete_transients( blackgold_tag_keys( $term_ids ) );
}

/**
 * Invalidate caches when an object's terms change outside a normal save.
 */
function blackgold_invalidate_term_caches( $object_id, $terms, $tt_ids, $taxonomy, $append = false, $old_tt_ids = [] ) {
	unset( $terms, $append );

	if ( 'post_tag' !== $taxonomy ) {
		return;
	}

	if ( ! blackgold_is_real_post( $object_id ) ) {
		return;
	}

	$affected = array_merge( (array) $tt_ids, (array) $old_tt_ids );

	blackgold_invalidate_tag_caches( blackgold_term_ids_from_tt_ids( $affected ) );
}

/**
 * Resolve term taxonomy IDs to term IDs.
 */
function blackgold_term_ids_from_tt_ids( $tt_ids ) {
	$tt_ids = array_values( array_unique( array_filter( array_map( 'intval', (array) $tt_ids ) ) ) );

	if ( empty( $tt_ids ) ) {
		return [];
	}

	$term_ids = get_terms(
		[
			'taxonomy'         => 'post_tag',
			'term_taxonomy_id' => $tt_ids,
			'fields'           => 'ids',
			'hide_empty'       => false,
		]
	);

	return is_wp_error( $term_ids ) ? [] : array_map( 'intval', $term_ids );
}

/**
 * The list sizes the theme actually requests from the cached helpers.
 */
function blackgold_cached_related_counts() {
	/**
	 * Filters the result counts the cache invalidator clears.
	 */
	return apply_filters( 'blackgold_cached_related_counts', [ 3 ] );
}

/**
 * Clear every theme cache.
 */
function blackgold_flush_caches() {
	global $wpdb;

	if ( wp_using_ext_object_cache() ) {
		if ( function_exists( 'wp_cache_supports' ) && wp_cache_supports( 'flush_group' ) ) {
			wp_cache_flush_group( 'transient' );

			return;
		}

		wp_cache_flush();

		return;
	}

	$like  = $wpdb->esc_like( '_transient_blackgold_' ) . '%';
	$like2 = $wpdb->esc_like( '_transient_timeout_blackgold_' ) . '%';

	$wpdb->query(
		$wpdb->prepare(
			"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
			$like,
			$like2
		)
	);

	if ( function_exists( 'wp_cache_supports' ) && wp_cache_supports( 'flush_group' ) ) {
		wp_cache_flush_group( 'options' );
	}

}
