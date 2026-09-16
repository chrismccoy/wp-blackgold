<?php
/**
 * Meta box and field definitions.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Describe every meta box.
 */
function blackgold_meta_box_schema() {
	static $schema = null;

	if ( null !== $schema ) {
		return $schema;
	}

	$schema = [

		'blackgold_card' => [
			'title'       => __( 'Product — Card', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'description' => __( 'The meta line and links shown on the product grid and archive cards. The excerpt supplies the card description.', 'wp-blackgold' ),
			'fields'      => [
				'version'        => [
					'label'       => __( 'Version', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'v2.0',
					'description' => __( 'Also used on the single product hero, the downloads card and the footer.', 'wp-blackgold' ),
				],
				'card_meta'      => [
					'label'       => __( 'Card meta', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '8kb gzipped',
					'description' => __( 'The second half of the card meta line, after the version.', 'wp-blackgold' ),
				],
				'live_demo_url'  => [
					'label' => __( 'Live demo URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'live_demo_label' => [
					'label' => __( 'Live demo label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'github_url'     => [
					'label'       => __( 'Secondary link URL', 'wp-blackgold' ),
					'type'        => 'url',
					'description' => __( 'GitHub, npm or docs — whatever this product needs.', 'wp-blackgold' ),
				],
				'github_label'   => [
					'label'       => __( 'Secondary link label', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'GitHub',
				],
			],
		],

		'blackgold_hero' => [
			'title'       => __( 'Product — Hero', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'description' => __( 'The top of the single product page. The title and excerpt come from the post itself; the featured image fills the mock browser window.', 'wp-blackgold' ),
			'fields'      => [
				'eyebrow'         => [
					'label'       => __( 'Eyebrow pill', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'v2.0 • Data • 14kb gzipped • MIT',
				],
				'downloads_url'   => [
					'label' => __( 'Downloads button URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'downloads_label' => [
					'label' => __( 'Downloads button label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'install_command' => [
					'label'       => __( 'Install command', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'npm i chartforge-js',
					'description' => __( 'Rendered as a click-to-copy button.', 'wp-blackgold' ),
				],
				'stars'           => [
					'label'       => __( 'Stars badge', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '★ 4.2k',
				],
				'stars_url'       => [
					'label' => __( 'Stars badge URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'hero_stats'      => [
					'label'       => __( 'Stat row', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '↓ 12k / week, ● MIT, ● TS 5.0+',
					'description' => __( 'Comma separated. Each item becomes one mono stat.', 'wp-blackgold' ),
				],
			],
		],

		'blackgold_why' => [
			'title'       => __( 'Product — Highlight Card', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The icon card beside the stack card. Clear the heading to hide the whole card.', 'wp-blackgold' ),
			'fields'      => [
				'why_icon'    => [
					'label'       => __( 'Icon', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '◧',
					'description' => __( 'A single character or emoji.', 'wp-blackgold' ),
				],
				'why_eyebrow' => [
					'label'       => __( 'Eyebrow', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '// why chartforge',
				],
				'why_title'   => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Built for speed',
				],
				'why_prose'   => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'why_stats'   => [
					'label'       => __( 'Stat row', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '● 8ms render, ● 60fps, ● 0 deps',
					'description' => __( 'Comma separated.', 'wp-blackgold' ),
				],
			],
		],

		'blackgold_stack' => [
			'title'       => __( 'Product — Stack Card', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The pills in this card are this post\'s tags, each linking to its tag archive. The last tag is highlighted in the accent colour.', 'wp-blackgold' ),
			'fields'      => [
				'stack_eyebrow' => [
					'label'       => __( 'Eyebrow', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '// stack',
				],
				'stack_title'   => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Vanilla-first',
				],
				'stack_prose'   => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
			],
		],

		'blackgold_features' => [
			'title'       => __( 'Product — Features', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'Drag rows by their handle to reorder. The section is hidden when there are no rows.', 'wp-blackgold' ),
			'fields'      => [
				'features_title' => [
					'label' => __( 'Section heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'features'       => [
					'label'      => __( 'Feature cards', 'wp-blackgold' ),
					'type'       => 'repeater',
					'add_label'  => __( 'Add feature', 'wp-blackgold' ),
					'row_label'  => __( 'Feature', 'wp-blackgold' ),
					'subfields'  => [
						'icon'    => [
							'label'       => __( 'Icon', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => '⚡',
							'width'       => 'narrow',
						],
						'heading' => [
							'label'       => __( 'Heading', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'Zero-dep canvas',
						],
						'prose'   => [
							'label' => __( 'Description', 'wp-blackgold' ),
							'type'  => 'textarea',
						],
					],
				],
			],
		],

		'blackgold_downloads_cta' => [
			'title'       => __( 'Product — Downloads Strip', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The accent-tinted band between the features and the changelog. Clear the heading to hide it.', 'wp-blackgold' ),
			'fields'      => [
				'dl_cta_heading'   => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Get ChartForge v2.0',
				],
				'dl_cta_prose'     => [
					'label'       => __( 'Meta line', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '9 files • .min.js 14kb • .zip 48kb • sha384 verified',
				],
				'dl_cta_btn_text'  => [
					'label' => __( 'Primary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'dl_cta_btn_url'   => [
					'label' => __( 'Primary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'dl_cta_btn2_text' => [
					'label' => __( 'Secondary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'dl_cta_btn2_url'  => [
					'label' => __( 'Secondary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_changelog' => [
			'title'       => __( 'Product — Changelog', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The first row is styled as the current release; later rows are dimmed. Drag to reorder.', 'wp-blackgold' ),
			'fields'      => [
				'changelog_title'     => [
					'label' => __( 'Section heading', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'changelog'           => [
					'label'     => __( 'Releases', 'wp-blackgold' ),
					'type'      => 'repeater',
					'add_label' => __( 'Add release', 'wp-blackgold' ),
					'row_label' => __( 'Release', 'wp-blackgold' ),
					'subfields' => [
						'version' => [
							'label'       => __( 'Version', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'v2.0',
							'width'       => 'narrow',
						],
						'date'    => [
							'label'       => __( 'Date', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'Aug 21 2026 • latest',
							'width'       => 'narrow',
						],
						'notes'   => [
							'label'       => __( 'Notes', 'wp-blackgold' ),
							'type'        => 'textarea',
							'description' => __( 'One bullet per line.', 'wp-blackgold' ),
						],
					],
				],
				'changelog_link_text' => [
					'label' => __( 'Archive link — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'changelog_link_url'  => [
					'label' => __( 'Archive link — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_cta' => [
			'title'       => __( 'Product — Closing Call To Action', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'The accent block at the foot of the product page. Clear the heading to hide it.', 'wp-blackgold' ),
			'fields'      => [
				'cta_heading'   => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Ship charts today.',
				],
				'cta_prose'     => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'cta_btn1_text' => [
					'label' => __( 'Primary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'cta_btn1_url'  => [
					'label' => __( 'Primary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'cta_btn2_text' => [
					'label' => __( 'Secondary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'cta_btn2_url'  => [
					'label' => __( 'Secondary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_download' => [
			'title'       => __( 'Downloads Page — File', 'wp-blackgold' ),
			'screen'      => [ 'post' ],
			'context'     => 'side',
			'priority'    => 'default',
			'description' => __( 'This post appears on the Downloads page only when the file name, URL and version are all filled in. Its category becomes the card badge and the filter it answers to.', 'wp-blackgold' ),
			'fields'      => [
				'download_text'        => [
					'label'       => __( 'File name', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'chartforge.min.js',
					'description' => __( 'Shown as the card heading.', 'wp-blackgold' ),
				],
				'download_url'         => [
					'label' => __( 'File URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'download_button_text' => [
					'label'       => __( 'Button label', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Download .min.js ↓',
				],
				'download_size'        => [
					'label'       => __( 'File size', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '14kb',
				],
				'download_meta'        => [
					'label'       => __( 'Build details', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'ESM • minified',
					'description' => __( 'Appended to the version on the card subtitle.', 'wp-blackgold' ),
				],
				'download_stats'       => [
					'label'       => __( 'Stat row', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '↓ 8.4k / week, ● sha verified',
					'description' => __( 'Comma separated.', 'wp-blackgold' ),
				],
			],
		],

		'blackgold_page' => [
			'title'       => __( 'Page Options', 'wp-blackgold' ),
			'screen'      => [ 'page' ],
			'context'     => 'normal',
			'priority'    => 'default',
			'description' => __( 'Buttons shown beneath the page content, and the footer wording for this page.', 'wp-blackgold' ),
			'fields'      => [
				'page_btn1_text' => [
					'label' => __( 'Primary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'page_btn1_url'  => [
					'label' => __( 'Primary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'page_btn2_text' => [
					'label' => __( 'Secondary button — label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'page_btn2_url'  => [
					'label' => __( 'Secondary button — URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'footer_suffix'  => [
					'label'       => __( 'Footer suffix', 'wp-blackgold' ),
					'type'        => 'text',
					'description' => __( 'Overrides the site-wide page suffix for this page only.', 'wp-blackgold' ),
				],
			],
		],

		'blackgold_downloads_page' => [
			'title'       => __( 'Downloads Page', 'wp-blackgold' ),
			'screen'      => [ 'page' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'template'    => 'template-pages/template-downloads.php',
			'description' => __( 'The hero, archive table and integrity note on the Downloads template. The file cards themselves come from posts with download details filled in.', 'wp-blackgold' ),
			'fields'      => [
				'dl_page_eyebrow'       => [
					'label'       => __( 'Eyebrow pill', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'v2.0 • Data • 14kb gzipped • MIT',
				],
				'dl_page_title'         => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'description' => __( 'Defaults to the page title when empty.', 'wp-blackgold' ),
				],
				'dl_page_prose'         => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'dl_page_npm'           => [
					'label'       => __( 'Install command', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'npm i chartforge-js',
					'description' => __( 'Rendered as a copy bar. Leave empty to hide it.', 'wp-blackgold' ),
				],
				'dl_page_copy_label'    => [
					'label' => __( 'Copy button label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'dl_page_grid_heading'  => [
					'label'       => __( 'Grid heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'All files • v2.0',
				],
				'dl_archive_eyebrow'    => [
					'label'       => __( 'Archive panel — eyebrow', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '// view archive',
				],
				'dl_archive_heading'    => [
					'label'       => __( 'Archive panel — heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Older versions',
					'description' => __( 'Clear this to hide the whole archive panel.', 'wp-blackgold' ),
				],
				'dl_archive_prose'      => [
					'label' => __( 'Archive panel — paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'dl_archive_link_text'  => [
					'label' => __( 'Archive panel — link label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'dl_archive_link_url'   => [
					'label' => __( 'Archive panel — link URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
				'dl_archive'            => [
					'label'     => __( 'Older versions', 'wp-blackgold' ),
					'type'      => 'repeater',
					'add_label' => __( 'Add version', 'wp-blackgold' ),
					'row_label' => __( 'Version', 'wp-blackgold' ),
					'subfields' => [
						'version' => [
							'label'       => __( 'Version', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'v1.9.4',
							'width'       => 'narrow',
						],
						'date'    => [
							'label'       => __( 'Date', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'Jul 12 2026',
							'width'       => 'narrow',
						],
						'size'    => [
							'label'       => __( 'Size', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => '13kb',
							'width'       => 'narrow',
						],
						'notes'   => [
							'label'       => __( 'Notes', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'UMD fix, IE11 shim',
						],
						'url'     => [
							'label' => __( 'Download URL', 'wp-blackgold' ),
							'type'  => 'url',
						],
						'label'   => [
							'label'       => __( 'Download label', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => '.zip ↓',
							'width'       => 'narrow',
						],
					],
				],
				'dl_verify_line1'       => [
					'label'       => __( 'Integrity note — first line', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '// verify integrity — v2.0',
				],
				'dl_verify_line2'       => [
					'label'       => __( 'Integrity note — second line', 'wp-blackgold' ),
					'type'        => 'textarea',
					'placeholder' => 'sha384: 9f2c…a41e • MIT',
				],
				'dl_verify_link_text'   => [
					'label' => __( 'Integrity note — link label', 'wp-blackgold' ),
					'type'  => 'text',
				],
				'dl_verify_link_url'    => [
					'label' => __( 'Integrity note — link URL', 'wp-blackgold' ),
					'type'  => 'url',
				],
			],
		],

		'blackgold_contact_page' => [
			'title'       => __( 'Contact Page', 'wp-blackgold' ),
			'screen'      => [ 'page' ],
			'context'     => 'normal',
			'priority'    => 'high',
			'template'    => 'template-pages/template-contact.php',
			'description' => __( 'The hero and sidebar on the Contact template. Submissions are emailed to the address set in Customizer → Black Gold → Contact Form.', 'wp-blackgold' ),
			'fields'      => [
				'contact_eyebrow'            => [
					'label'       => __( 'Eyebrow', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '// contact',
				],
				'contact_title'              => [
					'label'       => __( 'Heading', 'wp-blackgold' ),
					'type'        => 'text',
					'description' => __( 'Defaults to the page title when empty.', 'wp-blackgold' ),
				],
				'contact_prose'              => [
					'label' => __( 'Paragraph', 'wp-blackgold' ),
					'type'  => 'textarea',
				],
				'contact_submit_label'       => [
					'label'       => __( 'Submit button label', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Send message →',
				],
				'contact_note'               => [
					'label'       => __( 'Note under the button', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'no spam, no newsletter. just reply.',
				],
				'contact_channels_heading'   => [
					'label'       => __( 'Sidebar — heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => 'Direct channels',
				],
				'contact_channels'           => [
					'label'     => __( 'Sidebar — channels', 'wp-blackgold' ),
					'type'      => 'repeater',
					'add_label' => __( 'Add channel', 'wp-blackgold' ),
					'row_label' => __( 'Channel', 'wp-blackgold' ),
					'subfields' => [
						'label' => [
							'label'       => __( 'Label', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'email',
							'width'       => 'narrow',
						],
						'value' => [
							'label'       => __( 'Value', 'wp-blackgold' ),
							'type'        => 'text',
							'placeholder' => 'hello@fris.js',
						],
						'url'   => [
							'label' => __( 'URL', 'wp-blackgold' ),
							'type'  => 'url',
						],
					],
				],
				'contact_available_eyebrow'  => [
					'label'       => __( 'Availability — eyebrow', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '● available now',
				],
				'contact_available_heading'  => [
					'label'       => __( 'Availability — heading', 'wp-blackgold' ),
					'type'        => 'text',
					'placeholder' => '1 slot left for September 2026.',
					'description' => __( 'Clear this to hide the availability box.', 'wp-blackgold' ),
				],
				'contact_available_prose'    => [
					'label' => __( 'Availability — paragraph', 'wp-blackgold' ),
					'type'  => 'text',
				],
			],
		],
	];

	return $schema;
}

/**
 * Get a flat map of every field key to its type.
 */
function blackgold_meta_field_map() {
	static $map = null;

	if ( null !== $map ) {
		return $map;
	}

	$map = [];

	foreach ( blackgold_meta_box_schema() as $box ) {
		foreach ( $box['fields'] as $key => $field ) {
			$map[ $key ] = $field;
		}
	}

	return $map;
}
