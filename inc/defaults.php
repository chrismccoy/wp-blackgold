<?php
/**
 * Default values for Customizer settings and post meta.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get every Customizer setting default, keyed by setting ID.
 */
function blackgold_customizer_defaults() {
	static $cached = null;

	if ( null !== $cached ) {
		return $cached;
	}

	$defaults = [

		'blackgold_logo_primary'          => 'fris',
		'blackgold_logo_accent'           => '.js',

		'blackgold_hero_eyebrow'          => '● 6 shipped • 42k weekly downloads',
		'blackgold_hero_title'            => 'Tiny JavaScript tools that do one job',
		'blackgold_hero_title_accent'     => 'brilliantly.',
		'blackgold_hero_prose'            => 'I build lightweight, dependency-free JS products for forms, charts, auth, and animation. No bloat, just speed.',
		'blackgold_hero_btn1_text'        => 'Browse products',
		'blackgold_hero_btn1_url'         => '#work',
		'blackgold_hero_btn2_text'        => 'Get custom build',
		'blackgold_hero_btn2_url'         => '#contact',

		'blackgold_grid_heading'          => 'Featured products',
		'blackgold_filter_all_label'      => 'All',
		'blackgold_card_link_text'        => 'View →',

		'blackgold_stack_heading'         => '// my stack',
		'blackgold_stack_prose'           => 'Vanilla-first, framework-friendly. Every product ships ESM + CJS + types.',
		'blackgold_stack_pills'           => 'TypeScript, Tailwind, Vite, Vitest, Cloudflare',

		'blackgold_cta_heading'           => 'Need custom JavaScript?',
		'blackgold_cta_prose'             => 'I take 2 client builds per month. Dashboards, libraries, design systems.',
		'blackgold_cta_btn_text'          => 'hello@fris.js',
		'blackgold_cta_btn_url'           => 'mailto:hello@fris.js',

		'blackgold_archive_eyebrow'       => '// date archive',
		'blackgold_archive_prose'         => '{count} products & updates shipped this month.',
		'blackgold_archive_label'         => 'archive.php',

		'blackgold_category_pill'         => 'category',
		'blackgold_category_prose'        => '',
		'blackgold_category_label'        => 'category.php',

		'blackgold_tag_eyebrow'           => 'browsing tag',
		'blackgold_tag_prose'             => '{count} products tagged with {tag}.',
		'blackgold_tag_related_label'     => 'Related:',
		'blackgold_tag_label'             => 'tag.php',

		'blackgold_search_eyebrow'        => '// search results',
		'blackgold_search_label'          => 'search.php',
		'blackgold_search_hint'           => 'Try “form”, “auth”, “table”',
		'blackgold_search_placeholder'    => 'Search products…',
		'blackgold_search_button'         => 'Search',
		'blackgold_search_best_match'     => '★ best match',
		'blackgold_search_none_prose'     => 'No more results? Try a new search.',
		'blackgold_search_none_link_text' => '← back to all products',

		'blackgold_page_eyebrow'          => '// page',
		'blackgold_page_label'            => 'page.php',
		'blackgold_page_updated_prefix'   => 'last updated',

		'blackgold_404_home_link'         => '← home',
		'blackgold_404_eyebrow'           => '// 404.php • module not found',
		'blackgold_404_title'             => '404',
		'blackgold_404_title_accent'      => '_',
		'blackgold_404_heading'           => 'This route doesn’t export anything.',
		'blackgold_404_prose'             => 'The product you’re looking for was moved, renamed, or never existed. Let’s get you back on track.',
		'blackgold_404_btn1_text'         => 'Back home',
		'blackgold_404_btn1_url'          => '',
		'blackgold_404_btn2_text'         => 'Browse archive',
		'blackgold_404_btn2_url'          => '',
		'blackgold_404_link1_text'        => '/category',
		'blackgold_404_link1_url'         => '',
		'blackgold_404_link2_text'        => '/tag',
		'blackgold_404_link2_url'         => '',
		'blackgold_404_link3_text'        => '/about',
		'blackgold_404_link3_url'         => '',

		'blackgold_related_eyebrow'       => '// related',
		'blackgold_related_heading'       => 'Related products',

		'blackgold_footer_text'           => '© {year} fris.js',
		'blackgold_footer_suffix_home'    => 'built with Tailwind + vanilla JS',
		'blackgold_footer_suffix_archive' => 'archive',
		'blackgold_footer_suffix_category' => 'category',
		'blackgold_footer_suffix_tag'     => 'tag',
		'blackgold_footer_suffix_search'  => 'search',
		'blackgold_footer_suffix_page'    => 'page',
		'blackgold_footer_suffix_404'     => '404',
		'blackgold_footer_single_link'    => '← all products',

		'blackgold_contact_email'         => '',
		'blackgold_contact_success'       => 'Thanks — I’ll reply within 24 hours.',
		'blackgold_contact_error'         => 'Something went wrong. Please email me directly instead.',
	];

	if ( '' === $defaults['blackgold_contact_email'] ) {
		$defaults['blackgold_contact_email'] = get_option( 'admin_email' );
	}

	/**
	 * Filters the Customizer default values.
	 */
	$cached = apply_filters( 'blackgold_customizer_defaults', $defaults );

	return $cached;
}

/**
 * Get the default value for a single Customizer setting.
 */
function blackgold_default( $key ) {
	$defaults = blackgold_customizer_defaults();

	return $defaults[ $key ] ?? '';
}

/**
 * Get a Customizer value, falling back to its registered default.
 */
function blackgold_mod( $key ) {
	return (string) get_theme_mod( $key, blackgold_default( $key ) );
}

/**
 * Write Customizer defaults to the database on theme activation.
 */
function blackgold_seed_theme_mods() {
	$seeded = get_option( 'blackgold_seeded_mods', [] );

	if ( ! is_array( $seeded ) ) {
		$seeded = [];
	}

	foreach ( blackgold_customizer_defaults() as $key => $value ) {
		if ( in_array( $key, $seeded, true ) ) {
			continue;
		}

		set_theme_mod( $key, $value );
		$seeded[] = $key;
	}

	update_option( 'blackgold_seeded_mods', $seeded, false );
}

/**
 * Get default values for post meta fields.
 */
function blackgold_meta_defaults() {
	$defaults = [
		'_blackgold_live_demo_label'      => 'Live demo',
		'_blackgold_downloads_label'      => 'Downloads ↓',
		'_blackgold_github_label'         => 'GitHub',
		'_blackgold_why_eyebrow'          => '// why',
		'_blackgold_stack_eyebrow'        => '// stack',
		'_blackgold_features_title'       => 'Features',
		'_blackgold_dl_cta_btn_text'      => 'All downloads ↓',
		'_blackgold_dl_cta_btn2_text'     => 'Changelog',
		'_blackgold_changelog_title'      => 'Changelog',
		'_blackgold_changelog_link_text'  => 'View full archive →',
		'_blackgold_cta_btn1_text'        => 'Read docs',
		'_blackgold_cta_btn2_text'        => 'Download',
		'_blackgold_download_button_text' => 'Download ↓',
		'_blackgold_dl_page_copy_label'   => 'copy',
	];

	/**
	 * Filters the post meta default values.
	 */
	return apply_filters( 'blackgold_meta_defaults', $defaults );
}

/**
 * Supply defaults for unset theme post meta.
 */
function blackgold_default_post_metadata( $value, $object_id, $meta_key ) {
	unset( $object_id );

	$defaults = blackgold_meta_defaults();

	if ( isset( $defaults[ $meta_key ] ) ) {
		return $defaults[ $meta_key ];
	}

	return $value;
}
