<?php
/**
 * Demo content importer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Option key holding the IDs of everything the importer created.
 */
const BLACKGOLD_DEMO_STATE = 'blackgold_demo_state';

/**
 * Meta key marking demo content.
 */
const BLACKGOLD_DEMO_FLAG = '_blackgold_demo';

/**
 * How many products to create between writes of the import state.
 */
const BLACKGOLD_DEMO_STATE_INTERVAL = 10;

/**
 * Get the recorded import state.
 */
function blackgold_demo_state() {
	$state = get_option( BLACKGOLD_DEMO_STATE, [] );

	return wp_parse_args(
		is_array( $state ) ? $state : [],
		[
			'posts'       => [],
			'pages'       => [],
			'attachments' => [],
			'terms'       => [],
			'menu'        => 0,
			'imported_at' => '',
		]
	);
}

/**
 * Persist the import state.
 */
function blackgold_demo_save_state( $state ) {
	update_option( BLACKGOLD_DEMO_STATE, $state, false );
}

/**
 * Track whether invalidation is currently suspended.
 */
function blackgold_demo_invalidation_suspended( $set = null ) {
	static $suspended = false;

	if ( null !== $set ) {
		$suspended = (bool) $set;
	}

	return $suspended;
}

/**
 * Turn off this theme's cache invalidation for the duration of an import.
 */
function blackgold_demo_suspend_invalidation() {
	blackgold_demo_invalidation_suspended( true );

	remove_action( 'save_post', 'blackgold_invalidate_post_caches' );
	remove_action( 'set_object_terms', 'blackgold_invalidate_term_caches', 10 );
	remove_action( 'before_delete_post', 'blackgold_snapshot_post_tags' );
	remove_action( 'deleted_post', 'blackgold_invalidate_post_caches' );
	remove_action( 'deleted_post', 'blackgold_forget_deleted_post', 20 );

	/* The importer writes all three source keys, then syncs the flag once. */
	remove_action( 'added_post_meta', 'blackgold_sync_download_flag_on_meta', 10 );
	remove_action( 'updated_post_meta', 'blackgold_sync_download_flag_on_meta', 10 );
	remove_action( 'deleted_post_meta', 'blackgold_sync_download_flag_on_meta', 10 );
}

/**
 * Restore the hooks blackgold_demo_suspend_invalidation() removed.
 */
function blackgold_demo_resume_invalidation() {
	blackgold_demo_invalidation_suspended( false );

	add_action( 'save_post', 'blackgold_invalidate_post_caches' );
	add_action( 'set_object_terms', 'blackgold_invalidate_term_caches', 10, 6 );
	add_action( 'before_delete_post', 'blackgold_snapshot_post_tags' );
	add_action( 'deleted_post', 'blackgold_invalidate_post_caches' );
	add_action( 'deleted_post', 'blackgold_forget_deleted_post', 20 );

	add_action( 'added_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );
	add_action( 'updated_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );
	add_action( 'deleted_post_meta', 'blackgold_sync_download_flag_on_meta', 10, 3 );
}

/**
 * Run the full import.
 */
function blackgold_demo_import( $args = [] ) {
	$args = wp_parse_args(
		$args,
		[
			'images'    => true,
			'reset'     => true,
			'customize' => true,
		]
	);

	$log = [];

	blackgold_demo_suspend_invalidation();

	if ( $args['reset'] ) {
		$log = array_merge( $log, blackgold_demo_reset() );
	}

	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 600 );
	}

	wp_defer_term_counting( true );

	$state = blackgold_demo_state();

	$state['terms'] = blackgold_demo_create_terms( $log );
	blackgold_demo_save_state( $state );

	$state = blackgold_demo_create_products( $state, $args, $log );
	$state = blackgold_demo_create_pages( $state, $log );
	blackgold_demo_save_state( $state );

	$state['menu'] = blackgold_demo_create_menu( $state, $log );

	blackgold_demo_resume_invalidation();

	wp_defer_term_counting( false );

	if ( $args['customize'] ) {
		blackgold_demo_apply_customizer( $log );
	}

	blackgold_demo_apply_settings( $log );

	$state['imported_at'] = current_time( 'mysql' );

	blackgold_demo_save_state( $state );
	blackgold_flush_caches();

	$log[] = sprintf(
		__( 'Done. %1$d products and %2$d pages created.', 'wp-blackgold' ),
		count( $state['posts'] ),
		count( $state['pages'] )
	);

	return $log;
}

/**
 * Create the product categories.
 */
function blackgold_demo_create_terms( &$log ) {
	$created = [];

	foreach ( blackgold_demo_categories() as $slug => $name ) {
		$existing = get_term_by( 'slug', $slug, 'category' );

		if ( $existing instanceof WP_Term ) {
			continue;
		}

		$term = wp_insert_term( $name, 'category', [ 'slug' => $slug ] );

		if ( ! is_wp_error( $term ) ) {
			$created[] = (int) $term['term_id'];
			update_term_meta( (int) $term['term_id'], BLACKGOLD_DEMO_FLAG, 1 );
		}
	}

	$descriptions = [
		'ui'        => 'Interface primitives — tables, dialogs, menus and pickers. Headless where it matters, accessible everywhere.',
		'data'      => 'Charts, caches, sync engines and anything else that moves records around. Canvas rendering, worker-backed.',
		'utils'     => 'The small pieces every project reinvents: validation, dates, retries, workers and storage.',
		'motion'    => 'Animation that respects the compositor and the reader. Springs, scroll timelines and sprite loops.',
		'dev-tools' => 'Tooling for the build and the test run — routing, diffing, mocking and bundle analysis.',
	];

	foreach ( $descriptions as $slug => $description ) {
		$term = get_term_by( 'slug', $slug, 'category' );

		if ( $term instanceof WP_Term ) {
			wp_update_term( $term->term_id, 'category', [ 'description' => $description ] );
		}
	}

	$log[] = sprintf(
		__( 'Categories ready (%d).', 'wp-blackgold' ),
		count( blackgold_demo_categories() )
	);

	return $created;
}

/**
 * Create the 35 product posts with every meta field populated.
 */
function blackgold_demo_create_products( $state, $args, &$log ) {
	$persona  = blackgold_demo_persona();
	$products = blackgold_demo_products();
	$sticky   = [];
	$now      = current_time( 'timestamp' );

	foreach ( $products as $index => $product ) {
		$name    = $product['name'];
		$slug    = sanitize_title( $name );
		$package = strtolower( $slug ) . '-js';

		$timestamp = $now - ( $index * 11 * DAY_IN_SECONDS ) - ( 3 * HOUR_IN_SECONDS );

		$post_id = wp_insert_post(
			[
				'post_title'   => $name,
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'post',
				'post_excerpt' => $product['blurb'],
				'post_content' => blackgold_demo_product_body( $product, $package ),
				'post_date'    => gmdate( 'Y-m-d H:i:s', $timestamp ),
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			],
			true
		);

		if ( is_wp_error( $post_id ) ) {
			$log[] = sprintf(
				__( 'Skipped %1$s: %2$s', 'wp-blackgold' ),
				$name,
				$post_id->get_error_message()
			);

			continue;
		}

		$post_id = (int) $post_id;

		update_post_meta( $post_id, BLACKGOLD_DEMO_FLAG, 1 );
		$state['posts'][] = $post_id;

		wp_set_post_categories( $post_id, [ blackgold_demo_term_id( $product['cat'] ) ] );
		wp_set_post_tags( $post_id, blackgold_demo_tags( $product ) );

		blackgold_demo_set_product_meta( $post_id, $product, $index, $timestamp, $persona, $package );

		if ( $args['images'] ) {
			$attachment_id = blackgold_demo_attach_preview( $post_id, $name, $index );

			if ( $attachment_id ) {
				$state['attachments'][] = $attachment_id;
			}
		}

		if ( 0 === ( ( $index + 1 ) % BLACKGOLD_DEMO_STATE_INTERVAL ) ) {
			blackgold_demo_save_state( $state );
		}

		if ( in_array( $index, [ 0, 4 ], true ) ) {
			$sticky[] = $post_id;
		}
	}

	blackgold_demo_save_state( $state );

	if ( ! empty( $sticky ) ) {
		$existing = get_option( 'sticky_posts', [] );
		$existing = is_array( $existing ) ? array_map( 'intval', $existing ) : [];

		update_option(
			'sticky_posts',
			array_values( array_unique( array_merge( $existing, $sticky ) ) )
		);
	}

	$log[] = sprintf(
		__( 'Created %d products with full meta.', 'wp-blackgold' ),
		count( $state['posts'] )
	);

	return $state;
}

/**
 * Write every meta field for one product.
 */
function blackgold_demo_set_product_meta( $post_id, $product, $index, $timestamp, $persona, $package ) {
	$name    = $product['name'];
	$version = 'v' . $product['ver'];
	$repo    = $persona['github'] . '/' . sanitize_title( $name );

	$weekly  = blackgold_demo_number( $name . 'weekly', 180, 24000 );
	$stars   = blackgold_demo_number( $name . 'stars', 220, 9800 );
	$render  = blackgold_demo_number( $name . 'render', 2, 19 );
	$deps    = 0;
	$files   = blackgold_demo_number( $name . 'files', 4, 12 );
	$zip     = blackgold_demo_number( $name . 'zip', 22, 96 );
	$dl_week = blackgold_demo_number( $name . 'dlweek', 120, 9400 );

	$categories = blackgold_demo_categories();
	$cat_name   = $categories[ $product['cat'] ] ?? 'Utils';

	$meta = [
		'version'              => $version,
		'card_meta'            => $product['size'] . ' gzipped',
		'live_demo_url'        => 'https://' . $persona['site'] . '/demo/' . sanitize_title( $name ) . '/',
		'live_demo_label'      => 'Live demo',
		'github_url'           => $repo,
		'github_label'         => 'GitHub',

		'eyebrow'              => sprintf( '%s • %s • %s gzipped • MIT', $version, $cat_name, $product['size'] ),
		'downloads_url'        => home_url( '/downloads/' ),
		'downloads_label'      => 'Downloads ↓',
		'install_command'      => 'npm i ' . $package,
		'stars'                => '★ ' . blackgold_demo_count( $stars ),
		'stars_url'            => $repo . '/stargazers',
		'hero_stats'           => sprintf(
			'↓ %s / week, ● MIT, ● TS 5.0+',
			blackgold_demo_count( $weekly )
		),

		'why_icon'             => $product['icon'],
		'why_eyebrow'          => '// why ' . strtolower( $name ),
		'why_title'            => $product['why'][0],
		'why_prose'            => $product['why'][1],
		'why_stats'            => blackgold_demo_why_stats( $product, $render, $deps ),

		'stack_eyebrow'        => '// stack',
		'stack_title'          => $product['stack'][0],
		'stack_prose'          => $product['stack'][1],

		'features_title'       => 'Features',
		'features'             => blackgold_demo_features( $product ),

		'dl_cta_heading'       => sprintf( 'Get %s %s', $name, $version ),
		'dl_cta_prose'         => sprintf(
			'%d files • %s %s • .zip %dkb • sha384 verified',
			$files,
			$product['ext'],
			$product['size'],
			$zip
		),
		'dl_cta_btn_text'      => 'All downloads ↓',
		'dl_cta_btn_url'       => home_url( '/downloads/' ),
		'dl_cta_btn2_text'     => 'Changelog',
		'dl_cta_btn2_url'      => $repo . '/releases',

		'changelog_title'      => 'Changelog',
		'changelog'            => blackgold_demo_changelog( $product, $timestamp ),
		'changelog_link_text'  => 'View full archive →',
		'changelog_link_url'   => $repo . '/releases',

		'cta_heading'          => blackgold_demo_cta_heading( $product ),
		'cta_prose'            => 'MIT licensed. Commercial friendly. Five-minute setup.',
		'cta_btn1_text'        => 'Read docs',
		'cta_btn1_url'         => 'https://' . $persona['site'] . '/docs/' . sanitize_title( $name ) . '/',
		'cta_btn2_text'        => 'Download',
		'cta_btn2_url'         => home_url( '/downloads/' ),

		'download_text'        => $product['file'],
		'download_url'         => 'https://' . $persona['site'] . '/dist/' . $product['file'],
		'download_button_text' => 'Download ' . $product['ext'] . ' ↓',
		'download_size'        => $product['size'],
		'download_meta'        => blackgold_demo_build_flavour( $index ),
		'download_stats'       => sprintf(
			'↓ %s / week, ● sha verified',
			blackgold_demo_count( $dl_week )
		),
	];

	foreach ( $meta as $key => $value ) {
		update_post_meta( $post_id, '_blackgold_' . $key, $value );
	}

	blackgold_sync_download_flag( $post_id );
}

/**
 * Build the highlight card's stat row, phrased for the product's category.
 */
function blackgold_demo_why_stats( $product, $render, $deps ) {
	switch ( $product['cat'] ) {
		case 'utils':
			return sprintf( '● %d deps, ● %s gzipped, ● tree-shakeable', $deps, $product['size'] );

		case 'dev-tools':
			return sprintf( '● %d deps, ● %dms cold start, ● CI ready', $deps, $render );

		case 'motion':
			return sprintf( '● 60fps, ● %dms frame cost, ● %d deps', max( 1, (int) round( $render / 3 ) ), $deps );

		case 'ui':
		case 'data':
		default:
			return sprintf( '● %dms render, ● 60fps, ● %d deps', $render, $deps );
	}
}

/**
 * Vary the build description shown on download cards.
 */
function blackgold_demo_build_flavour( $index ) {
	$flavours = [
		'ESM • minified',
		'ESM • sourcemap',
		'UMD • script tag',
		'CJS • bundler ready',
		'ESM • tree-shakeable',
	];

	return $flavours[ $index % count( $flavours ) ];
}

/**
 * Build a closing call-to-action heading that suits the product.
 */
function blackgold_demo_cta_heading( $product ) {
	$verbs = [
		'ui'        => 'Ship the interface today.',
		'data'      => 'Ship the dashboard today.',
		'utils'     => 'Drop it in this afternoon.',
		'motion'    => 'Make it move today.',
		'dev-tools' => 'Wire it into CI today.',
	];

	return $verbs[ $product['cat'] ] ?? 'Ship it today.';
}

/**
 * Compose the post body for a product.
 */
function blackgold_demo_product_body( $product, $package ) {
	$name = $product['name'];

	$paragraphs = [
		sprintf(
			'<p>%s started as a single file in a client project and stayed small on purpose. It does one job, it does it in %s gzipped, and it has no runtime dependencies.</p>',
			esc_html( $name ),
			esc_html( $product['size'] )
		),
		sprintf( '<h2>Getting started</h2><p>Install it, import it, call it:</p><pre><code>npm i %s</code></pre>', esc_html( $package ) ),
		sprintf(
			'<p>%s</p>',
			esc_html( $product['why'][1] )
		),
		'<h2>What it does not do</h2><p>It does not manage your state, style your components or ship a plugin system. Those are your decisions, and keeping them out is what keeps the bundle honest.</p>',
		sprintf(
			'<ul><li>%s</li><li>%s</li><li>MIT licensed, commercially friendly</li></ul>',
			esc_html( $product['feats'][0][1] ),
			esc_html( $product['feats'][1][1] )
		),
	];

	return implode( "\n\n", $paragraphs );
}

/**
 * Get a category term ID by slug.
 */
function blackgold_demo_term_id( $slug ) {
	$term = get_term_by( 'slug', $slug, 'category' );

	return $term instanceof WP_Term ? (int) $term->term_id : (int) get_option( 'default_category' );
}

/**
 * Generate a preview image and attach it to a product.
 */
function blackgold_demo_attach_preview( $post_id, $name, $index ) {
	$png = blackgold_demo_preview_png( $name, $index );

	if ( false === $png ) {
		return 0;
	}

	$filename = sanitize_title( $name ) . '-preview.png';
	$upload   = wp_upload_bits( $filename, null, $png );

	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		[
			'post_mime_type' => 'image/png',
			'post_title'     => sprintf(
				__( '%s preview', 'wp-blackgold' ),
				$name
			),
			'post_content'   => '',
			'post_status'    => 'inherit',
		],
		$upload['file'],
		$post_id
	);

	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}

	$attachment_id = (int) $attachment_id;

	if ( ! function_exists( 'wp_generate_attachment_metadata' ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	wp_update_attachment_metadata(
		$attachment_id,
		wp_generate_attachment_metadata( $attachment_id, $upload['file'] )
	);

	update_post_meta(
		$attachment_id,
		'_wp_attachment_image_alt',
		sprintf(
			__( 'Abstract preview graphic for %s', 'wp-blackgold' ),
			$name
		)
	);

	update_post_meta( $attachment_id, BLACKGOLD_DEMO_FLAG, 1 );
	set_post_thumbnail( $post_id, $attachment_id );

	return $attachment_id;
}

/**
 * Create the About, Contact and Downloads pages.
 */
function blackgold_demo_create_pages( $state, &$log ) {
	$persona = blackgold_demo_persona();

	$pages = [
		'about'     => [
			'title'    => 'About',
			'template' => '',
			'content'  => blackgold_demo_about_content( $persona ),
			'meta'     => [
				'page_btn1_text' => 'Browse products',
				'page_btn1_url'  => home_url( '/' ),
				'page_btn2_text' => 'Contact',
				'page_btn2_url'  => home_url( '/contact/' ),
				'footer_suffix'  => 'about',
			],
		],
		'downloads' => [
			'title'    => 'Downloads',
			'template' => 'template-pages/template-downloads.php',
			'content'  => blackgold_demo_downloads_content(),
			'meta'     => blackgold_demo_downloads_meta( $persona ),
		],
		'contact'   => [
			'title'    => 'Contact',
			'template' => 'template-pages/template-contact.php',
			'content'  => '',
			'meta'     => blackgold_demo_contact_meta( $persona ),
		],
	];

	foreach ( $pages as $slug => $page ) {
		$page_id = wp_insert_post(
			[
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => $page['content'],
				'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
			],
			true
		);

		if ( is_wp_error( $page_id ) ) {
			$log[] = sprintf(
				__( 'Skipped page %1$s: %2$s', 'wp-blackgold' ),
				$page['title'],
				$page_id->get_error_message()
			);

			continue;
		}

		$page_id = (int) $page_id;

		update_post_meta( $page_id, BLACKGOLD_DEMO_FLAG, 1 );
		$state['pages'][ $slug ] = $page_id;

		if ( '' !== $page['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $page['template'] );
		}

		foreach ( $page['meta'] as $key => $value ) {
			update_post_meta( $page_id, '_blackgold_' . $key, $value );
		}
	}

	$log[] = sprintf(
		__( 'Created %d pages: About, Downloads, Contact.', 'wp-blackgold' ),
		count( $state['pages'] )
	);

	return $state;
}

/**
 * Body copy for the About page.
 */
function blackgold_demo_about_content( $persona ) {
	return implode(
		"\n\n",
		[
			sprintf(
				'<p>Hey, I am %s. I build tiny JavaScript products that do one job brilliantly. No frameworks required, no bloat shipped.</p>',
				esc_html( $persona['first'] )
			),
			'<h2>Why vanilla-first?</h2>',
			'<p>Every product ships as ESM and CommonJS with hand-written type definitions. Use it in React, Vue, or a plain script tag. One to twenty kilobytes gzipped, sixty frames a second by default.</p>',
			'<ul><li>Dependency-free and auditable in an afternoon</li><li>Accessible to AA out of the box, tested with real screen readers</li><li>MIT licensed, commercially friendly, no dual-licence surprises</li></ul>',
			'<h2>How I work</h2>',
			'<p>Each library starts as a problem in a client project. If the same problem shows up three times, it becomes a package. If it stops being useful, it gets archived honestly rather than left to rot on the registry.</p>',
			'<p>I do not chase stars. Some of these have nine thousand and some have two hundred, and the two-hundred ones are often the better code.</p>',
			'<h2>Availability</h2>',
			'<p>I take two custom builds per month — dashboards, component libraries and design systems. If the fit is wrong I will say so on the first call rather than three weeks in.</p>',
			sprintf(
				'<p>Reach me at <a href="mailto:%1$s">%1$s</a>. I reply within a day, usually the same one.</p>',
				esc_html( $persona['email'] )
			),
		]
	);
}

/**
 * Body copy shown beneath the downloads grid.
 */
function blackgold_demo_downloads_content() {
	return implode(
		"\n\n",
		[
			'<h2>Which build do I want?</h2>',
			'<p>Take the minified ESM build unless you have a reason not to. It is the one the install command gives you and the one that gets the most testing.</p>',
			'<ul><li><strong>ESM</strong> — modern bundlers, Vite, Rollup, esbuild</li><li><strong>CJS</strong> — older bundlers and server-side rendering</li><li><strong>UMD</strong> — a script tag with no build step</li><li><strong>Types</strong> — standalone definitions for CDN users</li></ul>',
			'<p>Every file is published with a sha384 hash. Verify before you deploy if your threat model calls for it.</p>',
		]
	);
}

/**
 * Meta for the Downloads page.
 */
function blackgold_demo_downloads_meta( $persona ) {
	$archive = [];
	$base    = current_time( 'timestamp' ) - ( 40 * DAY_IN_SECONDS );

	$rows = [
		[ 'v3.1.2', 'UMD build restored for legacy bundlers', '13kb' ],
		[ 'v3.0.0', 'Public API consolidated, deprecations removed', '13kb' ],
		[ 'v2.6.1', 'Accessibility pass across every component', '12kb' ],
		[ 'v2.4.0', 'Worker offloading for large inputs', '11kb' ],
		[ 'v2.0.0', 'First stable release of the rewrite', '9kb' ],
	];

	foreach ( $rows as $index => $row ) {
		$archive[] = [
			'version' => $row[0],
			'date'    => gmdate( 'M j Y', $base - ( $index * 71 * DAY_IN_SECONDS ) ),
			'size'    => $row[2],
			'notes'   => $row[1],
			'url'     => 'https://' . $persona['site'] . '/dist/archive/' . str_replace( '.', '-', $row[0] ) . '.zip',
			'label'   => '.zip ↓',
		];
	}

	return [
		'dl_page_eyebrow'      => 'v3.4 • 35 packages • MIT',
		'dl_page_title'        => 'Download the toolkit',
		'dl_page_prose'        => 'Thirty-five packages, one licence, no telemetry. Pick a build below or install the whole set from npm.',
		'dl_page_npm'          => 'npm i @' . str_replace( '.dev', '', $persona['site'] ) . '/toolkit',
		'dl_page_copy_label'   => 'copy',
		'dl_page_grid_heading' => 'All files',
		'dl_archive_eyebrow'   => '// view archive',
		'dl_archive_heading'   => 'Older versions',
		'dl_archive_prose'     => 'Need legacy support? Every build is kept. MIT forever, no takedowns.',
		'dl_archive_link_text' => 'Full changelog →',
		'dl_archive_link_url'  => $persona['github'],
		'dl_archive'           => $archive,
		'dl_verify_line1'      => '// verify integrity — v3.4',
		'dl_verify_line2'      => 'sha384: 9f2c1d7a4b8e6f03c5a2e91d4b7f8c60a41e • MIT • changelog: accessibility fixes, worker offloading',
		'dl_verify_link_text'  => '← back to products',
		'dl_verify_link_url'   => home_url( '/' ),
		'footer_suffix'        => 'downloads',
	];
}

/**
 * Meta for the Contact page.
 */
function blackgold_demo_contact_meta( $persona ) {
	return [
		'contact_eyebrow'           => '// contact',
		'contact_title'             => 'Let us build something small and fast.',
		'contact_prose'             => 'I take two custom builds per month. Reply within twenty-four hours, usually the same day.',
		'contact_submit_label'      => 'Send message →',
		'contact_note'              => 'no spam, no newsletter. just a reply.',
		'contact_channels_heading'  => 'Direct channels',
		'contact_channels'          => [
			[
				'label' => 'email',
				'value' => $persona['email'],
				'url'   => 'mailto:' . $persona['email'],
			],
			[
				'label' => 'github',
				'value' => $persona['handle'] . ' →',
				'url'   => $persona['github'],
			],
			[
				'label' => 'social',
				'value' => $persona['handle'] . ' →',
				'url'   => $persona['social'],
			],
			[
				'label' => 'calendar',
				'value' => 'Book 20 minutes →',
				'url'   => 'https://' . $persona['site'] . '/call/',
			],
		],
		'contact_available_eyebrow' => '● available now',
		'contact_available_heading' => '1 slot left for next month.',
		'contact_available_prose'   => 'Dashboards, component libraries, design systems.',
		'footer_suffix'             => 'contact',
	];
}

/**
 * Create the primary navigation menu.
 */
function blackgold_demo_create_menu( $state, &$log ) {
	$menu_name = __( 'Primary (demo)', 'wp-blackgold' );
	$existing  = wp_get_nav_menu_object( $menu_name );

	if ( $existing ) {
		wp_delete_nav_menu( $existing->term_id );
	}

	$menu_id = wp_create_nav_menu( $menu_name );

	if ( is_wp_error( $menu_id ) ) {
		$log[] = __( 'Could not create the navigation menu.', 'wp-blackgold' );

		return 0;
	}

	$menu_id = (int) $menu_id;

	$items = [
		[
			'title' => 'Products',
			'url'   => home_url( '/' ),
			'type'  => 'custom',
		],
		[
			'title' => 'Downloads',
			'page'  => $state['pages']['downloads'] ?? 0,
		],
		[
			'title' => 'About',
			'page'  => $state['pages']['about'] ?? 0,
		],
		[
			'title' => 'Hire me',
			'page'  => $state['pages']['contact'] ?? 0,
		],
	];

	$position = 0;

	foreach ( $items as $item ) {
		++$position;

		if ( ! empty( $item['page'] ) ) {
			wp_update_nav_menu_item(
				$menu_id,
				0,
				[
					'menu-item-title'     => $item['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $item['page'],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $position,
				]
			);

			continue;
		}

		wp_update_nav_menu_item(
			$menu_id,
			0,
			[
				'menu-item-title'    => $item['title'],
				'menu-item-url'      => $item['url'],
				'menu-item-type'     => 'custom',
				'menu-item-status'   => 'publish',
				'menu-item-position' => $position,
			]
		);
	}

	$locations             = get_theme_mod( 'nav_menu_locations', [] );
	$locations['primary']  = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );

	$log[] = __( 'Primary menu created and assigned: Products, Downloads, About, Hire me.', 'wp-blackgold' );

	return $menu_id;
}

/**
 * Write every Customizer setting for the demo persona.
 */
function blackgold_demo_apply_customizer( &$log ) {
	$persona = blackgold_demo_persona();

	$values = [
		'blackgold_logo_primary'           => $persona['logo_1'],
		'blackgold_logo_accent'            => $persona['logo_2'],

		'blackgold_hero_eyebrow'           => '● 35 shipped • 96k weekly downloads',
		'blackgold_hero_title'             => 'Small JavaScript tools that do one thing',
		'blackgold_hero_title_accent'      => 'properly.',
		'blackgold_hero_prose'             => 'I build lightweight, dependency-free libraries for interfaces, data, motion and the build itself. No bloat, no telemetry, no surprises at version two.',
		'blackgold_hero_btn1_text'         => 'Browse products',
		'blackgold_hero_btn1_url'          => '#work',
		'blackgold_hero_btn2_text'         => 'Get a custom build',
		'blackgold_hero_btn2_url'          => home_url( '/contact/' ),

		'blackgold_grid_heading'           => 'Featured products',
		'blackgold_filter_all_label'       => 'All',
		'blackgold_card_link_text'         => 'View →',

		'blackgold_stack_heading'          => '// my stack',
		'blackgold_stack_prose'            => 'Vanilla-first, framework-friendly. Every product ships ESM, CommonJS and hand-written types.',
		'blackgold_stack_pills'            => 'TypeScript, Vite, Vitest, Playwright, Tailwind, Cloudflare',

		'blackgold_cta_heading'            => 'Need custom JavaScript?',
		'blackgold_cta_prose'              => 'I take two client builds per month. Dashboards, component libraries, design systems.',
		'blackgold_cta_btn_text'           => $persona['email'],
		'blackgold_cta_btn_url'            => 'mailto:' . $persona['email'],

		'blackgold_archive_eyebrow'        => '// date archive',
		'blackgold_archive_prose'          => '{count} products and updates shipped in this period.',
		'blackgold_archive_label'          => 'archive',
		'blackgold_category_pill'          => 'category',
		'blackgold_category_prose'         => 'Small, focused libraries in this corner of the toolkit.',
		'blackgold_category_label'         => 'category',
		'blackgold_tag_eyebrow'            => 'browsing tag',
		'blackgold_tag_prose'              => '{count} products tagged with {tag}.',
		'blackgold_tag_related_label'      => 'Related:',
		'blackgold_tag_label'              => 'tag',
		'blackgold_search_eyebrow'         => '// search results',
		'blackgold_search_label'           => 'search',
		'blackgold_search_hint'            => 'Try “canvas”, “worker”, “router”',
		'blackgold_search_placeholder'     => 'Search products…',
		'blackgold_search_button'          => 'Search',
		'blackgold_search_best_match'      => '★ best match',
		'blackgold_search_none_prose'      => 'Nothing matched that. Try a broader term, or browse the whole catalogue.',
		'blackgold_search_none_link_text'  => '← back to all products',

		'blackgold_page_eyebrow'           => '// page',
		'blackgold_page_label'             => 'page',
		'blackgold_page_updated_prefix'    => 'last updated',

		'blackgold_related_eyebrow'        => '// related',
		'blackgold_related_heading'        => 'Related products',

		'blackgold_404_home_link'          => '← home',
		'blackgold_404_eyebrow'            => '// 404 • module not found',
		'blackgold_404_title'              => '404',
		'blackgold_404_title_accent'       => '_',
		'blackgold_404_heading'            => 'This route doesn’t export anything.',
		'blackgold_404_prose'              => 'The package you are looking for was moved, renamed, or never existed. Let us get you back on track.',
		'blackgold_404_btn1_text'          => 'Back home',
		'blackgold_404_btn1_url'           => home_url( '/' ),
		'blackgold_404_btn2_text'          => 'Browse downloads',
		'blackgold_404_btn2_url'           => home_url( '/downloads/' ),
		'blackgold_404_link1_text'         => '/ui',
		'blackgold_404_link1_url'          => home_url( '/filter/ui/' ),
		'blackgold_404_link2_text'         => '/data',
		'blackgold_404_link2_url'          => home_url( '/filter/data/' ),
		'blackgold_404_link3_text'         => '/about',
		'blackgold_404_link3_url'          => home_url( '/about/' ),

		'blackgold_footer_text'            => '© {year} ' . $persona['site'],
		'blackgold_footer_suffix_home'     => 'built with Tailwind and vanilla JS',
		'blackgold_footer_suffix_archive'  => 'archive',
		'blackgold_footer_suffix_category' => 'category',
		'blackgold_footer_suffix_tag'      => 'tag',
		'blackgold_footer_suffix_search'   => 'search',
		'blackgold_footer_suffix_page'     => 'page',
		'blackgold_footer_suffix_404'      => '404',
		'blackgold_footer_single_link'     => '← all products',

		'blackgold_contact_email'          => $persona['email'],
		'blackgold_contact_success'        => 'Thanks — I’ll reply within twenty-four hours.',
		'blackgold_contact_error'          => 'Something went wrong. Email ' . $persona['email'] . ' instead.',
	];

	foreach ( $values as $key => $value ) {
		set_theme_mod( $key, $value );
	}

	update_option( 'blackgold_seeded_mods', array_keys( blackgold_customizer_defaults() ), false );

	$log[] = sprintf(
		__( 'Wrote %d Customizer settings for the demo persona.', 'wp-blackgold' ),
		count( $values )
	);
}

/**
 * Apply the site settings the demo design assumes.
 */
function blackgold_demo_apply_settings( &$log ) {
	$persona = blackgold_demo_persona();

	update_option( 'blogname', $persona['site'] );
	update_option( 'blogdescription', $persona['tagline'] );

	update_option( 'posts_per_page', 6 );

	update_option( 'show_on_front', 'posts' );

	$structure = get_option( 'permalink_structure' );

	if ( empty( $structure ) ) {
		update_option( 'permalink_structure', '/%postname%/' );

		$log[] = __( 'Permalinks switched to post name — /filter/ and /search/ need a pretty structure.', 'wp-blackgold' );
	}

	blackgold_register_rewrites();
	flush_rewrite_rules( false );

	$log[] = __( 'Site title, tagline, six posts per page and rewrite rules configured.', 'wp-blackgold' );
}

/**
 * Remove everything a previous import created.
 */
function blackgold_demo_reset() {
	$suspend_here = ! blackgold_demo_invalidation_suspended();

	if ( $suspend_here ) {
		blackgold_demo_suspend_invalidation();
	}

	$state = blackgold_demo_state();
	$log   = [];

	$removed_posts = 0;

	foreach ( array_merge( $state['posts'], array_values( $state['pages'] ) ) as $post_id ) {
		if ( get_post_meta( (int) $post_id, BLACKGOLD_DEMO_FLAG, true ) ) {
			wp_delete_post( (int) $post_id, true );
			++$removed_posts;
		}
	}

	$removed_media = 0;

	foreach ( $state['attachments'] as $attachment_id ) {
		if ( get_post_meta( (int) $attachment_id, BLACKGOLD_DEMO_FLAG, true ) ) {
			wp_delete_attachment( (int) $attachment_id, true );
			++$removed_media;
		}
	}

	foreach ( $state['terms'] as $term_id ) {
		if ( get_term_meta( (int) $term_id, BLACKGOLD_DEMO_FLAG, true ) ) {
			wp_delete_term( (int) $term_id, 'category' );
		}
	}

	if ( ! empty( $state['menu'] ) ) {
		$menu = wp_get_nav_menu_object( (int) $state['menu'] );

		if ( $menu ) {
			wp_delete_nav_menu( $menu->term_id );
		}
	}

	delete_option( BLACKGOLD_DEMO_STATE );

	$sticky = get_option( 'sticky_posts', [] );

	if ( is_array( $sticky ) && ! empty( $sticky ) ) {
		$demo_ids = array_map( 'intval', $state['posts'] );

		update_option(
			'sticky_posts',
			array_values( array_diff( array_map( 'intval', $sticky ), $demo_ids ) )
		);
	}

	blackgold_flush_caches();

	if ( $suspend_here ) {
		blackgold_demo_resume_invalidation();
	}

	if ( $removed_posts || $removed_media ) {
		$log[] = sprintf(
			__( 'Removed previous demo content: %1$d posts and pages, %2$d images.', 'wp-blackgold' ),
			$removed_posts,
			$removed_media
		);
	}

	return $log;
}
