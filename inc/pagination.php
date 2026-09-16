<?php
/**
 * Custom pagination.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Class strings for each pagination element, matching the source design.
 */
function blackgold_pagination_classes() {
	return [
		'nav'      => 'mt-12 flex flex-wrap items-center justify-center gap-2 font-mono text-sm',
		'link'     => 'blackgold-tap rounded-lg border border-white/10 px-4 py-2 hover:bg-white/5',
		'current'  => 'blackgold-tap rounded-lg bg-accent px-4 py-2 font-bold text-ink',
		'disabled' => 'blackgold-tap rounded-lg border border-white/10 px-4 py-2 text-meta',
		'dots'     => 'px-2 text-meta',
	];
}

/**
 * Build the URL for a given page number.
 */
function blackgold_page_url( $page, $context = [] ) {
	$page    = max( 1, (int) $page );
	$context = blackgold_pagination_context( $context );
	$filter  = $context['filter'];

	if ( '' !== $filter ) {
		$path = 'filter/' . $filter;

		if ( $page > 1 ) {
			$path .= '/page/' . $page;
		}

		return home_url( user_trailingslashit( $path ) );
	}

	if ( $context['is_search'] ) {
		$term = $context['search'];

		if ( '' !== trim( (string) $term ) ) {
			$path = 'search/' . rawurlencode( $term );

			if ( $page > 1 ) {
				$path .= '/page/' . $page;
			}

			return home_url( user_trailingslashit( $path ) );
		}
	}

	return (string) get_pagenum_link( $page );
}

/**
 * Normalise a pagination context
 */
function blackgold_pagination_context( $context = [] ) {
	if ( is_array( $context ) && ! empty( $context['_normalised'] ) ) {
		return $context;
	}

	$defaults = [
		'filter'    => blackgold_active_filter(),
		'is_search' => is_search(),
		'search'    => get_search_query( false ),
	];

	$context = wp_parse_args( is_array( $context ) ? $context : [], $defaults );

	return [
		'filter'      => sanitize_title( (string) $context['filter'] ),
		'is_search'   => (bool) $context['is_search'],
		'search'      => (string) $context['search'],
		'_normalised' => true,
	];
}

/**
 * Compute the list of page numbers to display.
 */
function blackgold_pagination_window( $current, $total, $mid_size = 1 ) {
	$current  = max( 1, (int) $current );
	$total    = max( 1, (int) $total );
	$mid_size = max( 1, (int) $mid_size );

	$window_start = max( 1, $current - $mid_size );
	$window_end   = min( $total, $current + $mid_size );

	$span = ( $mid_size * 2 ) + 1;

	if ( ( $window_end - $window_start + 1 ) < $span ) {
		if ( 1 === $window_start ) {
			$window_end = min( $total, $window_start + $span - 1 );
		} elseif ( $total === $window_end ) {
			$window_start = max( 1, $window_end - $span + 1 );
		}
	}

	$pages = [];

	for ( $page = $window_start; $page <= $window_end; $page++ ) {
		$pages[] = $page;
	}

	if ( ! in_array( 1, $pages, true ) ) {
		if ( 2 === $window_start ) {
			array_unshift( $pages, 1 );
		} else {
			array_unshift( $pages, 1, 'dots' );
		}
	}

	if ( ! in_array( $total, $pages, true ) ) {
		if ( ( $total - 1 ) === $window_end ) {
			$pages[] = $total;
		} else {
			$pages[] = 'dots';
			$pages[] = $total;
		}
	}

	return $pages;
}

/**
 * Build the pagination markup.
 */
function blackgold_get_pagination( $query = null, $context = [] ) {
	if ( ! $query instanceof WP_Query ) {
		global $wp_query;
		$query = $wp_query;
	}

	$context = blackgold_pagination_context( $context );

	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return '';
	}

	$current = (int) $query->get( 'paged' );

	if ( $current < 1 ) {
		$current = max( 1, (int) get_query_var( 'paged' ) );
	}

	$current = min( $current, $total );
	$classes = blackgold_pagination_classes();

	$html = sprintf(
		'<nav class="%1$s" aria-label="%2$s">',
		esc_attr( $classes['nav'] ),
		esc_attr__( 'Pagination', 'wp-blackgold' )
	);

	$prev_label = esc_html__( '← Prev', 'wp-blackgold' );

	if ( $current > 1 ) {
		$html .= sprintf(
			'<a href="%1$s" class="%2$s" rel="prev">%3$s</a>',
			esc_url( blackgold_page_url( $current - 1, $context ) ),
			esc_attr( $classes['link'] ),
			$prev_label
		);
	} else {
		$html .= sprintf(
			'<span class="%1$s" aria-hidden="true">%2$s</span>',
			esc_attr( $classes['disabled'] ),
			$prev_label
		);
	}

	foreach ( blackgold_pagination_window( $current, $total ) as $item ) {
		if ( 'dots' === $item ) {
			$html .= sprintf(
				'<span class="%1$s" aria-hidden="true">%2$s</span>',
				esc_attr( $classes['dots'] ),
				'…'
			);

			continue;
		}

		$number = number_format_i18n( $item );

		if ( (int) $item === $current ) {
			$html .= sprintf(
				'<span class="%1$s" aria-current="page">%2$s</span>',
				esc_attr( $classes['current'] ),
				esc_html( $number )
			);

			continue;
		}

		$html .= sprintf(
			'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s</a>',
			esc_url( blackgold_page_url( $item, $context ) ),
			esc_attr( $classes['link'] ),
			esc_attr( sprintf( __( 'Go to page %s', 'wp-blackgold' ), $number ) ),
			esc_html( $number )
		);
	}

	$next_label = esc_html__( 'Next →', 'wp-blackgold' );

	if ( $current < $total ) {
		$html .= sprintf(
			'<a href="%1$s" class="%2$s" rel="next">%3$s</a>',
			esc_url( blackgold_page_url( $current + 1, $context ) ),
			esc_attr( $classes['link'] ),
			$next_label
		);
	} else {
		$html .= sprintf(
			'<span class="%1$s" aria-hidden="true">%2$s</span>',
			esc_attr( $classes['disabled'] ),
			$next_label
		);
	}

	$html .= '</nav>';

	return $html;
}

/**
 * Print the pagination markup.
 */
function blackgold_pagination( $query = null, $context = [] ) {
	echo blackgold_get_pagination( $query, $context );
}
