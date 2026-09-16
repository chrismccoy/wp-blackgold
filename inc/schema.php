<?php
/**
 * Schema.org JSON-LD output.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print the JSON-LD graph for the current request.
 */
function blackgold_output_schema() {
	$graph = [];

	$website = blackgold_schema_website();

	if ( ! empty( $website ) ) {
		$graph[] = $website;
	}

	if ( is_singular() ) {
		$primary = blackgold_schema_singular();

		if ( ! empty( $primary ) ) {
			$graph[] = $primary;
		}
	}

	$breadcrumbs = blackgold_schema_breadcrumbs();

	if ( ! empty( $breadcrumbs ) ) {
		$graph[] = $breadcrumbs;
	}

	if ( empty( $graph ) ) {
		return;
	}

	$payload = [
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	];

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * Build the WebSite node.
 */
function blackgold_schema_website() {
	$node = [
		'@type' => 'WebSite',
		'@id'   => home_url( '/#website' ),
		'url'   => home_url( '/' ),
		'name'  => get_bloginfo( 'name' ),
	];

	$description = get_bloginfo( 'description' );

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	if ( is_front_page() || is_home() ) {
		$search_base = get_option( 'permalink_structure' )
			? home_url( '/search/{search_term_string}/' )
			: home_url( '/?s={search_term_string}' );

		$node['potentialAction'] = [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => $search_base,
			],
			'query-input' => 'required name=search_term_string',
		];
	}

	return $node;
}

/**
 * Build the primary node for a single post or page.
 */
function blackgold_schema_singular() {
	$post_id = get_the_ID();

	if ( ! $post_id ) {
		return [];
	}

	$is_product = '' !== blackgold_meta( 'version', $post_id )
		&& '' !== blackgold_meta( 'download_url', $post_id );

	$node = [
		'@type'         => $is_product ? 'SoftwareApplication' : ( is_page() ? 'WebPage' : 'Article' ),
		'@id'           => get_permalink( $post_id ) . '#primary',
		'url'           => get_permalink( $post_id ),
		'name'          => get_the_title( $post_id ),
		'headline'      => get_the_title( $post_id ),
		'datePublished' => get_the_date( DATE_W3C, $post_id ),
		'dateModified'  => get_the_modified_date( DATE_W3C, $post_id ),
		'isPartOf'      => [ '@id' => home_url( '/#website' ) ],
	];

	$excerpt = get_the_excerpt( $post_id );

	if ( '' !== $excerpt ) {
		$node['description'] = wp_strip_all_tags( $excerpt );
	}

	$thumbnail = get_the_post_thumbnail_url( $post_id, 'blackgold-preview' );

	if ( $thumbnail ) {
		$node['image'] = $thumbnail;
	}

	$author_id = (int) get_post_field( 'post_author', $post_id );

	$author = $author_id ? get_userdata( $author_id ) : false;

	if ( $author ) {
		$node['author'] = [
			'@type' => 'Person',
			'name'  => $author->display_name,
			'url'   => get_author_posts_url( $author_id, $author->user_nicename ),
		];
	}

	if ( ! $is_product ) {
		return $node;
	}

	$node['softwareVersion'] = blackgold_meta( 'version', $post_id );
	$node['downloadUrl']     = blackgold_meta( 'download_url', $post_id );
	$node['applicationCategory'] = 'DeveloperApplication';
	$node['operatingSystem']     = 'Any';

	$size = blackgold_meta( 'download_size', $post_id );

	if ( '' !== $size ) {
		$node['fileSize'] = $size;
	}

	$categories = get_the_category( $post_id );

	if ( ! empty( $categories ) ) {
		$node['applicationSubCategory'] = $categories[0]->name;
	}

	$node['offers'] = [
		'@type'         => 'Offer',
		'price'         => '0',
		'priceCurrency' => 'USD',
	];

	return $node;
}

/**
 * Build the BreadcrumbList node.
 */
function blackgold_schema_breadcrumbs() {
	if ( is_front_page() ) {
		return [];
	}

	$items = [
		[
			'name' => get_bloginfo( 'name' ),
			'url'  => home_url( '/' ),
		],
	];

	if ( is_singular() ) {
		$post_id    = get_the_ID();
		$categories = get_the_category( $post_id );

		if ( is_single() && ! empty( $categories ) ) {
			$items[] = [
				'name' => $categories[0]->name,
				'url'  => get_category_link( $categories[0]->term_id ),
			];
		}

		if ( is_page() ) {
			foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $ancestor_id ) {
				$items[] = [
					'name' => get_the_title( $ancestor_id ),
					'url'  => get_permalink( $ancestor_id ),
				];
			}
		}

		$items[] = [
			'name' => get_the_title( $post_id ),
			'url'  => get_permalink( $post_id ),
		];
	} elseif ( is_category() || is_tag() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$items[] = [
				'name' => $term->name,
				'url'  => get_term_link( $term ),
			];
		}
	} elseif ( is_search() ) {
		$items[] = [
			'name' => sprintf(
				__( 'Search results for %s', 'wp-blackgold' ),
				get_search_query()
			),
			'url'  => get_search_link( get_search_query() ),
		];
	} elseif ( is_archive() ) {
		$items[] = [
			'name' => wp_strip_all_tags( get_the_archive_title() ),
			'url'  => home_url( add_query_arg( [] ) ),
		];
	}

	if ( count( $items ) < 2 ) {
		return [];
	}

	$list = [];

	foreach ( array_values( $items ) as $index => $item ) {
		$entry = [
			'@type'    => 'ListItem',
			'position' => $index + 1,
			'name'     => $item['name'],
		];

		if ( ! empty( $item['url'] ) && ! is_wp_error( $item['url'] ) ) {
			$entry['item'] = $item['url'];
		}

		$list[] = $entry;
	}

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => home_url( '/#breadcrumbs' ),
		'itemListElement' => $list,
	];
}
