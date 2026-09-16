<?php
/**
 * Customizer registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Describe every Customizer section and control.
 */
function blackgold_customizer_schema() {
	return [

		'blackgold_section_logo' => [
			'title'    => __( 'Logo', 'wp-blackgold' ),
			'priority' => 10,
			'partial'  => 'logo',
			'controls' => [
				'blackgold_logo_primary' => [
					'label'       => __( 'Logo — first word', 'wp-blackgold' ),
					'description' => __( 'Rendered in white.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_logo_accent'  => [
					'label'       => __( 'Logo — second word', 'wp-blackgold' ),
					'description' => __( 'Rendered in the accent colour.', 'wp-blackgold' ),
					'type'        => 'text',
				],
			],
		],

		'blackgold_section_hero' => [
			'title'    => __( 'Home Hero', 'wp-blackgold' ),
			'priority' => 20,
			'partial'  => 'hero',
			'controls' => [
				'blackgold_hero_eyebrow'      => [
					'label' => __( 'Eyebrow pill', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_hero_title'        => [
					'label'       => __( 'Headline', 'wp-blackgold' ),
					'description' => __( 'The plain part of the headline.', 'wp-blackgold' ),
					'type'        => 'textarea',
				],
				'blackgold_hero_title_accent' => [
					'label'       => __( 'Headline — accent words', 'wp-blackgold' ),
					'description' => __( 'Appended to the headline in the accent colour.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_hero_prose'        => [
					'label' => __( 'Intro paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_hero_btn1_text'    => [
					'label' => __( 'Primary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_hero_btn1_url'     => [
					'label'       => __( 'Primary button — URL', 'wp-blackgold' ),
					'description' => __( 'An on-page anchor such as #work also works.', 'wp-blackgold' ),
					'type'        => 'url',
				],
				'blackgold_hero_btn2_text'    => [
					'label' => __( 'Secondary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_hero_btn2_url'     => [
					'label' => __( 'Secondary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_section_home' => [
			'title'    => __( 'Product Grid', 'wp-blackgold' ),
			'priority' => 30,
			'controls' => [
				'blackgold_grid_heading'     => [
					'label' => __( 'Grid heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_filter_all_label' => [
					'label'       => __( 'Filter — "all" label', 'wp-blackgold' ),
					'description' => __( 'The remaining filter pills are generated from your categories.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_card_link_text'   => [
					'label'       => __( 'Card link label', 'wp-blackgold' ),
					'description' => __( 'Each card link also carries the product name as its accessible name.', 'wp-blackgold' ),
					'type'        => 'text',
				],
			],
		],

		'blackgold_section_stack' => [
			'title'    => __( 'Stack Panel', 'wp-blackgold' ),
			'priority' => 40,
			'partial'  => 'stack',
			'controls' => [
				'blackgold_stack_heading' => [
					'label' => __( 'Eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_stack_prose'   => [
					'label' => __( 'Statement', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_stack_pills'   => [
					'label'       => __( 'Pills', 'wp-blackgold' ),
					'description' => __( 'Comma separated. Leave empty to hide the pill row.', 'wp-blackgold' ),
					'type'        => 'text',
				],
			],
		],

		'blackgold_section_cta' => [
			'title'    => __( 'Home Call To Action', 'wp-blackgold' ),
			'priority' => 50,
			'partial'  => 'cta',
			'controls' => [
				'blackgold_cta_heading'  => [
					'label' => __( 'Heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_cta_prose'    => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_cta_btn_text' => [
					'label' => __( 'Button label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_cta_btn_url'  => [
					'label'       => __( 'Button URL', 'wp-blackgold' ),
					'description' => __( 'A mailto: address is accepted.', 'wp-blackgold' ),
					'type'        => 'url',
				],
			],
		],

		'blackgold_section_archives' => [
			'title'       => __( 'Archives & Search', 'wp-blackgold' ),
			'priority'    => 60,
			'description' => __( 'Counts and titles come from WordPress. These fields cover the surrounding copy. Clearing a label removes it and its separator.', 'wp-blackgold' ),
			'controls'    => [
				'blackgold_archive_eyebrow'       => [
					'label' => __( 'Date archive — eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_archive_prose'         => [
					'label'       => __( 'Date archive — paragraph', 'wp-blackgold' ),
					'description' => __( '{count} is replaced with the number of posts found.', 'wp-blackgold' ),
					'type'        => 'textarea',
				],
				'blackgold_archive_label'         => [
					'label' => __( 'Date archive — meta label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_category_pill'         => [
					'label' => __( 'Category — pill label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_category_prose'        => [
					'label'       => __( 'Category — fallback paragraph', 'wp-blackgold' ),
					'description' => __( 'Shown when a category has no description of its own.', 'wp-blackgold' ),
					'type'        => 'textarea',
				],
				'blackgold_category_label'        => [
					'label' => __( 'Category — meta label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_tag_eyebrow'           => [
					'label' => __( 'Tag — eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_tag_prose'             => [
					'label'       => __( 'Tag — paragraph', 'wp-blackgold' ),
					'description' => __( '{count} and {tag} are replaced with the post count and tag name.', 'wp-blackgold' ),
					'type'        => 'textarea',
				],
				'blackgold_tag_related_label'     => [
					'label'       => __( 'Tag — related tags label', 'wp-blackgold' ),
					'description' => __( 'Hidden automatically when no related tags are found.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_tag_label'             => [
					'label' => __( 'Tag — meta label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_eyebrow'        => [
					'label' => __( 'Search — eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_label'          => [
					'label' => __( 'Search — meta label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_hint'           => [
					'label' => __( 'Search — hint', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_placeholder'    => [
					'label' => __( 'Search — field placeholder', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_button'         => [
					'label' => __( 'Search — button label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_search_best_match'     => [
					'label'       => __( 'Search — first result badge', 'wp-blackgold' ),
					'description' => __( 'Shown on the first result of the first page. Clear it to remove the badge.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_search_none_prose'     => [
					'label' => __( 'Search — empty state paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_search_none_link_text' => [
					'label' => __( 'Search — empty state link', 'wp-blackgold' ),
					'type'  => 'text',
				],
			],
		],

		'blackgold_section_page' => [
			'title'    => __( 'Pages', 'wp-blackgold' ),
			'priority' => 70,
			'controls' => [
				'blackgold_page_eyebrow'        => [
					'label' => __( 'Eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_page_label'          => [
					'label' => __( 'Meta label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_page_updated_prefix' => [
					'label'       => __( 'Last-updated prefix', 'wp-blackgold' ),
					'description' => __( 'Shown only when a page was edited more than a day after publishing.', 'wp-blackgold' ),
					'type'        => 'text',
				],
			],
		],

		'blackgold_section_related' => [
			'title'       => __( 'Related Products', 'wp-blackgold' ),
			'priority'    => 75,
			'description' => __( 'Shown at the foot of a single product, above the closing call to action. Clear the heading to hide the section.', 'wp-blackgold' ),
			'controls'    => [
				'blackgold_related_eyebrow' => [
					'label' => __( 'Eyebrow', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_related_heading' => [
					'label' => __( 'Heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
			],
		],

		'blackgold_section_404' => [
			'title'    => __( '404 Page', 'wp-blackgold' ),
			'priority' => 80,
			'controls' => [
				'blackgold_404_home_link'    => [
					'label' => __( 'Header link label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_eyebrow'      => [
					'label' => __( 'Eyebrow pill', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_title'        => [
					'label' => __( 'Display code', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_title_accent' => [
					'label'       => __( 'Display code — accent suffix', 'wp-blackgold' ),
					'description' => __( 'The trailing underscore in the design.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_404_heading'      => [
					'label' => __( 'Heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_prose'        => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_404_btn1_text'    => [
					'label' => __( 'Primary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_btn1_url'     => [
					'label'       => __( 'Primary button — URL', 'wp-blackgold' ),
					'description' => __( 'Leave empty to link to the home page.', 'wp-blackgold' ),
					'type'        => 'url',
				],
				'blackgold_404_btn2_text'    => [
					'label' => __( 'Secondary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_btn2_url'     => [
					'label'       => __( 'Secondary button — URL', 'wp-blackgold' ),
					'description' => __( 'Leave empty to link to the product index.', 'wp-blackgold' ),
					'type'        => 'url',
				],
				'blackgold_404_link1_text'   => [
					'label' => __( 'Quick link 1 — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_link1_url'    => [
					'label' => __( 'Quick link 1 — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'blackgold_404_link2_text'   => [
					'label' => __( 'Quick link 2 — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_link2_url'    => [
					'label' => __( 'Quick link 2 — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'blackgold_404_link3_text'   => [
					'label' => __( 'Quick link 3 — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_404_link3_url'    => [
					'label' => __( 'Quick link 3 — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_section_footer' => [
			'title'       => __( 'Footer', 'wp-blackgold' ),
			'priority'    => 90,
			'partial'     => 'footer',
			'description' => __( 'The footer reads: copyright line — context suffix. On a single product the suffix is the product name and version.', 'wp-blackgold' ),
			'controls'    => [
				'blackgold_footer_text'            => [
					'label'       => __( 'Copyright line', 'wp-blackgold' ),
					'description' => __( '{year} is replaced with the current year.', 'wp-blackgold' ),
					'type'        => 'text',
				],
				'blackgold_footer_suffix_home'     => [
					'label' => __( 'Suffix — product index', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_archive'  => [
					'label' => __( 'Suffix — date archive', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_category' => [
					'label' => __( 'Suffix — category archive', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_tag'      => [
					'label' => __( 'Suffix — tag archive', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_search'   => [
					'label' => __( 'Suffix — search results', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_page'     => [
					'label' => __( 'Suffix — pages', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_suffix_404'      => [
					'label' => __( 'Suffix — 404', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'blackgold_footer_single_link'     => [
					'label' => __( 'Single product — back link label', 'wp-blackgold' ),
					'type'  => 'text',
				],
			],
		],

		'blackgold_section_contact' => [
			'title'       => __( 'Contact Form', 'wp-blackgold' ),
			'priority'    => 100,
			'description' => __( 'Applies to any page using the Contact template.', 'wp-blackgold' ),
			'controls'    => [
				'blackgold_contact_email'   => [
					'label'       => __( 'Send submissions to', 'wp-blackgold' ),
					'description' => __( 'Defaults to the site administration address.', 'wp-blackgold' ),
					'type'        => 'email',
				],
				'blackgold_contact_success' => [
					'label' => __( 'Success message', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'blackgold_contact_error'   => [
					'label' => __( 'Error message', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
			],
		],
	];
}

/**
 * Map a control type to its sanitize callback.
 */
function blackgold_sanitize_callback( $type ) {
	switch ( $type ) {
		case 'url':
			return 'blackgold_sanitize_url';

		case 'email':
			return 'sanitize_email';

		case 'textarea':
			return 'sanitize_textarea_field';

		case 'text':
		default:
			return 'sanitize_text_field';
	}
}

/**
 * Sanitize a URL setting that may hold an on-page anchor.
 */
function blackgold_sanitize_url( $value ) {
	$value = trim( (string) $value );

	if ( '' === $value ) {
		return '';
	}

	if ( str_starts_with( $value, '#' ) ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}

	return esc_url_raw( $value );
}

/**
 * Selective refresh partial definitions.
 */
function blackgold_customizer_partials() {
	return [
		'logo'   => [
			'selector'  => '.blackgold-logo',
			'callback'  => 'blackgold_render_partial_logo',
			'inclusive' => false,
		],
		'hero'   => [
			'selector'  => '.blackgold-hero',
			'callback'  => 'blackgold_render_partial_hero',
			'inclusive' => true,
		],
		'stack'  => [
			'selector'  => '.blackgold-stack',
			'callback'  => 'blackgold_render_partial_stack',
			'inclusive' => true,
		],
		'cta'    => [
			'selector'  => '.blackgold-cta',
			'callback'  => 'blackgold_render_partial_cta',
			'inclusive' => true,
		],
		'footer' => [
			'selector'  => '.blackgold-footer-line',
			'callback'  => 'blackgold_render_partial_footer',
			'inclusive' => false,
		],
	];
}

/**
 * Render a template part into a string.
 */
function blackgold_render_part( $slug ) {
	ob_start();
	get_template_part( $slug );

	return (string) ob_get_clean();
}

/**
 * Render the logo partial.
 */
function blackgold_render_partial_logo() {
	ob_start();
	blackgold_site_logo();

	return (string) ob_get_clean();
}

/**
 * Render the home hero partial.
 */
function blackgold_render_partial_hero() {
	return blackgold_render_part( 'template-parts/hero-home' );
}

/**
 * Render the stack panel partial.
 */
function blackgold_render_partial_stack() {
	return blackgold_render_part( 'template-parts/stack-panel' );
}

/**
 * Render the home call-to-action partial.
 */
function blackgold_render_partial_cta() {
	return blackgold_render_part( 'template-parts/cta-contact' );
}

/**
 * Render the footer line partial.
 */
function blackgold_render_partial_footer() {
	ob_start();
	blackgold_footer_line();

	return (string) ob_get_clean();
}

/**
 * Register the panel, sections, settings, controls and partials.
 */
function blackgold_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'blackgold_panel',
		[
			'title'       => __( 'Black Gold', 'wp-blackgold' ),
			'description' => __( 'Every editable string in the theme, grouped by where it appears.', 'wp-blackgold' ),
			'priority'    => 30,
		]
	);

	$partials = blackgold_customizer_partials();

	foreach ( blackgold_customizer_schema() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			[
				'title'       => $section['title'],
				'panel'       => 'blackgold_panel',
				'priority'    => $section['priority'],
				'description' => $section['description'] ?? '',
			]
		);

		$partial_key = $section['partial'] ?? '';
		$has_partial = '' !== $partial_key && isset( $partials[ $partial_key ] );

		foreach ( $section['controls'] as $setting_id => $control ) {
			$type = $control['type'] ?? 'text';

			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => blackgold_default( $setting_id ),
					'sanitize_callback' => blackgold_sanitize_callback( $type ),
					'transport'         => $has_partial ? 'postMessage' : 'refresh',
				]
			);

			$wp_customize->add_control(
				$setting_id,
				[
					'label'       => $control['label'],
					'description' => $control['description'] ?? '',
					'section'     => $section_id,
					'type'        => $type,
				]
			);
		}

		if ( ! $has_partial || ! isset( $wp_customize->selective_refresh ) ) {
			continue;
		}

		$wp_customize->selective_refresh->add_partial(
			'blackgold_partial_' . $partial_key,
			[
				'selector'            => $partials[ $partial_key ]['selector'],
				'settings'            => array_keys( $section['controls'] ),
				'render_callback'     => $partials[ $partial_key ]['callback'],
				'container_inclusive' => (bool) $partials[ $partial_key ]['inclusive'],
			]
		);
	}
}
