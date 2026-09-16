<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'blackgold_skip_link' ) ) :
	/**
	 * Print the skip-to-content link.
	 */
	function blackgold_skip_link() {
		printf(
			'<a class="blackgold-skip-link" href="#primary">%s</a>',
			esc_html__( 'Skip to content', 'wp-blackgold' )
		);
	}
endif;

if ( ! function_exists( 'blackgold_site_logo' ) ) :
	/**
	 * Print the typographic site logo.
	 */
	function blackgold_site_logo() {
		$primary = blackgold_mod( 'blackgold_logo_primary' );
		$accent  = blackgold_mod( 'blackgold_logo_accent' );

		printf(
			'<a href="%1$s" class="font-mono text-lg font-bold text-white" rel="home">%2$s<span class="text-accent">%3$s</span></a>',
			esc_url( home_url( '/' ) ),
			esc_html( $primary ),
			esc_html( $accent )
		);
	}
endif;

if ( ! function_exists( 'blackgold_button' ) ) :
	/**
	 * Print a link styled as a button, skipping it when incomplete.
	 */
	function blackgold_button( $text, $url, $classes, $label = '' ) {
		$text = trim( (string) $text );
		$url  = trim( (string) $url );

		if ( '' === $text || '' === $url ) {
			return;
		}

		printf(
			'<a href="%1$s" class="%2$s"%3$s>%4$s</a>',
			esc_url( $url ),
			esc_attr( $classes ),
			'' !== $label ? ' aria-label="' . esc_attr( $label ) . '"' : '',
			esc_html( $text )
		);
	}
endif;

if ( ! function_exists( 'blackgold_stat_row' ) ) :
	/**
	 * Print a mono statistic row from a comma-separated setting.
	 */
	function blackgold_stat_row( $value, $classes ) {
		$items = blackgold_split_list( $value );

		if ( empty( $items ) ) {
			return;
		}

		printf( '<div class="%s">', esc_attr( $classes ) );

		foreach ( $items as $item ) {
			printf( '<span>%s</span>', esc_html( $item ) );
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'blackgold_tag_pills' ) ) :
	/**
	 * Print the current post's tags as clickable pills.
	 */
	function blackgold_tag_pills() {
		$tags = get_the_tags();

		if ( empty( $tags ) || is_wp_error( $tags ) ) {
			return;
		}

		$last = count( $tags ) - 1;

		echo '<div class="mt-4 flex flex-wrap gap-2 font-mono text-xs">';

		foreach ( array_values( $tags ) as $index => $tag ) {
			$classes = 'rounded-full border border-white/15 px-3 py-1 hover:border-accent/60';

			if ( $index === $last ) {
				$classes = 'rounded-full border border-accent/40 bg-accent/10 px-3 py-1 text-accent hover:bg-accent/20';
			}

			printf(
				'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s</a>',
				esc_url( get_tag_link( $tag ) ),
				esc_attr( $classes ),
				esc_attr( sprintf( __( 'View all products tagged %s', 'wp-blackgold' ), $tag->name ) ),
				esc_html( $tag->name )
			);
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'blackgold_card_meta' ) ) :
	/**
	 * Print the meta line at the top of a product card.
	 */
	function blackgold_card_meta( $style = 'home', $first = false ) {
		$parts = [];

		switch ( $style ) {
			case 'date':
				$parts[] = get_the_date( 'M d' );
				$parts[] = blackgold_meta( 'version' );
				break;

			case 'term':
				$categories = get_the_category();

				if ( ! empty( $categories ) ) {
					$parts[] = $categories[0]->name;
				}

				$parts[] = blackgold_meta( 'card_meta' );
				break;

			case 'tags':
				$tags = get_the_tags();

				if ( empty( $tags ) || is_wp_error( $tags ) ) {
					return;
				}

				$links = [];

				foreach ( array_slice( $tags, 0, 2 ) as $tag ) {
					$links[] = sprintf(
						'<a href="%1$s" class="hover:underline">#%2$s</a>',
						esc_url( get_tag_link( $tag ) ),
						esc_html( $tag->name )
					);
				}

				printf(
					'<div class="mb-4 font-mono text-xs text-accent">%s</div>',
					implode( ' ', $links )
				);

				return;

			case 'search':
				if ( $first ) {
					$parts[] = blackgold_mod( 'blackgold_search_best_match' );
					break;
				}

				$categories = get_the_category();

				if ( ! empty( $categories ) ) {
					$parts[] = $categories[0]->name;
				}

				$parts[] = blackgold_meta( 'card_meta' );
				break;

			case 'home':
			default:
				if ( is_sticky() ) {
					$parts[] = _x( '★ Featured', 'sticky product badge', 'wp-blackgold' );
				}

				$parts[] = blackgold_meta( 'version' );
				$parts[] = blackgold_meta( 'card_meta' );
				break;
		}

		$parts = array_values( array_filter( array_map( 'trim', $parts ), 'strlen' ) );

		if ( empty( $parts ) ) {
			return;
		}

		printf(
			'<div class="mb-4 font-mono text-xs text-accent">%s</div>',
			esc_html( implode( ' • ', $parts ) )
		);
	}
endif;

if ( ! function_exists( 'blackgold_card_link' ) ) :
	/**
	 * Print a product card's "View" link.
	 */
	function blackgold_card_link( $classes = 'mt-4 block text-sm font-semibold text-accent hover:underline' ) {
		printf(
			'<a href="%1$s" class="%2$s" aria-label="%3$s">%4$s</a>',
			esc_url( get_permalink() ),
			esc_attr( $classes ),
			esc_attr( sprintf( __( 'View %s', 'wp-blackgold' ), get_the_title() ) ),
			esc_html( blackgold_mod( 'blackgold_card_link_text' ) )
		);
	}
endif;

if ( ! function_exists( 'blackgold_highlighted_excerpt' ) ) :
	/**
	 * Print an excerpt with each occurrence of the search term accented.
	 */
	function blackgold_highlighted_excerpt( $classes = 'mt-2 text-sm text-slate-400' ) {
		$text = wp_strip_all_tags( get_the_excerpt() );
		$term = trim( (string) get_search_query() );

		printf( '<p class="%s">', esc_attr( $classes ) );

		if ( '' === $term ) {
			echo esc_html( $text );
			echo '</p>';

			return;
		}

		$use_mb    = function_exists( 'mb_stripos' ) && function_exists( 'mb_substr' );
		$term_len  = $use_mb ? mb_strlen( $term ) : strlen( $term );
		$offset    = 0;
		$text_len  = $use_mb ? mb_strlen( $text ) : strlen( $text );

		while ( $offset < $text_len ) {
			$position = $use_mb
				? mb_stripos( $text, $term, $offset )
				: stripos( $text, $term, $offset );

			if ( false === $position ) {
				break;
			}

			$before = $use_mb
				? mb_substr( $text, $offset, $position - $offset )
				: substr( $text, $offset, $position - $offset );

			$match = $use_mb
				? mb_substr( $text, $position, $term_len )
				: substr( $text, $position, $term_len );

			echo esc_html( $before );
			printf( '<span class="text-accent">%s</span>', esc_html( $match ) );

			$offset = $position + $term_len;
		}

		$remainder = $use_mb ? mb_substr( $text, $offset ) : substr( $text, $offset );

		echo esc_html( $remainder );
		echo '</p>';
	}
endif;

if ( ! function_exists( 'blackgold_updated_on' ) ) :
	/**
	 * Print the last-updated line for a page.
	 */
	function blackgold_updated_on() {
		if ( ! blackgold_is_updated() ) {
			return;
		}

		printf(
			'<time datetime="%1$s">%2$s %3$s</time>',
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( blackgold_mod( 'blackgold_page_updated_prefix' ) ),
			esc_html( get_the_modified_date( 'M Y' ) )
		);
	}
endif;

if ( ! function_exists( 'blackgold_archive_meta_line' ) ) :
	/**
	 * Print the mono meta line beneath an archive heading.
	 */
	function blackgold_archive_meta_line( $label, $show_page = true ) {
		global $wp_query;

		$found = (int) $wp_query->found_posts;
		$parts = [];

		if ( '' !== trim( (string) $label ) ) {
			$parts[] = trim( (string) $label );
		}

		$parts[] = sprintf(
			_n( '%s post', '%s posts', $found, 'wp-blackgold' ),
			number_format_i18n( $found )
		);

		$pages = (int) $wp_query->max_num_pages;

		if ( $show_page && $pages > 1 ) {
			$current = max( 1, (int) get_query_var( 'paged' ) );

			$parts[] = sprintf(
				__( 'page %1$s of %2$s', 'wp-blackgold' ),
				number_format_i18n( $current ),
				number_format_i18n( $pages )
			);
		}

		printf(
			'<p class="mt-4 font-mono text-xs text-meta">%s</p>',
			esc_html( implode( ' • ', $parts ) )
		);
	}
endif;

if ( ! function_exists( 'blackgold_preview_image' ) ) :
	/**
	 * Print the featured image for the chrome-window mock.
	 */
	function blackgold_preview_image() {
		$classes = 'h-64 w-full object-cover md:h-72';

		if ( has_post_thumbnail() ) {
			the_post_thumbnail(
				'blackgold-preview',
				[
					'class'         => $classes,
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'decoding'      => 'async',
				]
			);

			return;
		}

		printf(
			'<img src="%1$s" alt="" class="%2$s" width="800" height="450" decoding="async">',
			esc_url( BLACKGOLD_URI . '/assets/images/preview-fallback.svg' ),
			esc_attr( $classes )
		);
	}
endif;

if ( ! function_exists( 'blackgold_footer_line' ) ) :
	/**
	 * Print the footer copyright line.
	 */
	function blackgold_footer_line() {
		$text = blackgold_tokens(
			blackgold_mod( 'blackgold_footer_text' ),
			[ 'year' => date_i18n( 'Y' ) ]
		);

		$suffix = blackgold_footer_suffix();

		if ( '' !== trim( $suffix ) ) {
			$text .= ' — ' . $suffix;
		}

		echo esc_html( $text );
	}
endif;
