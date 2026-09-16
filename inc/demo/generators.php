<?php
/**
 * Demo content generators.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Produce a stable pseudo-random integer for a product.
 */
function blackgold_demo_number( $seed, $min, $max ) {
	$hash = crc32( $seed );
	$span = ( $max - $min ) + 1;

	return $min + ( $hash % $span );
}

/**
 * Format a download count the way the design writes them.
 */
function blackgold_demo_count( $count ) {
	if ( $count >= 1000 ) {
		$thousands = $count / 1000;

		return ( $thousands === floor( $thousands ) )
			? sprintf( '%dk', $thousands )
			: sprintf( '%.1fk', $thousands );
	}

	return (string) $count;
}

/**
 * Tag pools by category.
 */
function blackgold_demo_tag_pool() {
	return [
		'ui'        => [ 'TypeScript', 'Headless', 'ARIA', 'Keyboard', 'Tree-shakeable', 'a11y audited' ],
		'data'      => [ 'TypeScript', 'Canvas', 'Streaming', 'IndexedDB', 'Web Workers', 'SSR-safe' ],
		'utils'     => [ 'TypeScript', 'Zero deps', 'ESM + CJS', 'Node 18+', 'Isomorphic', '.d.ts included' ],
		'motion'    => [ 'TypeScript', 'Compositor', 'Reduced motion', 'RAF-free', 'Canvas', '60fps verified' ],
		'dev-tools' => [ 'TypeScript', 'CLI', 'Vite', 'Vitest', 'CI ready', 'Source maps' ],
	];
}

/**
 * Pick the tags for a product.
 */
function blackgold_demo_tags( $product ) {
	$pool = blackgold_demo_tag_pool();
	$tags = $pool[ $product['cat'] ] ?? $pool['utils'];

	$signature = array_pop( $tags );
	$count     = blackgold_demo_number( $product['name'] . 'tags', 3, 5 );
	$offset    = blackgold_demo_number( $product['name'] . 'offset', 0, max( 0, count( $tags ) - 1 ) );

	$rotated  = array_merge( array_slice( $tags, $offset ), array_slice( $tags, 0, $offset ) );
	$selected = array_slice( $rotated, 0, $count );

	$selected[] = $signature;

	return $selected;
}

/**
 * Generic feature pools, used to top a product up to six cards.
 */
function blackgold_demo_feature_pool() {
	return [
		'ui'        => [
			[ '♿', 'Accessibility audited', 'Tested against screen readers on three platforms, with the findings published in the repository.' ],
			[ '📦', 'ESM and types', 'Ships module and CommonJS builds with hand-written type definitions and source maps.' ],
			[ '🎨', 'Styling stays yours', '{name} sets no colours and no spacing. Every visual decision belongs to your design system.' ],
			[ '🌙', 'Dark mode ready', 'Reads from CSS custom properties, so a theme switch needs no JavaScript at all.' ],
			[ '📐', 'Container aware', 'Adapts to the box it is given rather than the viewport, so it works in a sidebar.' ],
		],
		'data'      => [
			[ '📦', 'ESM and types', 'Ships module and CommonJS builds with hand-written type definitions and source maps.' ],
			[ '🧵', 'Off the main thread', 'Heavy work moves to a worker automatically when one is available.' ],
			[ '♿', 'Accessible output', 'Every visual is paired with a text alternative that reflects the same data.' ],
			[ '🖨️', 'Export built in', 'One call produces PNG, SVG or the underlying values as CSV.' ],
			[ '🌙', 'Six themes', 'Token-driven, so bringing your own palette is a single object.' ],
		],
		'utils'     => [
			[ '📦', 'ESM and types', 'Ships module and CommonJS builds with hand-written type definitions and source maps.' ],
			[ '🌲', 'Tree-shakes cleanly', 'Every export is side-effect free, so importing one function costs one function.' ],
			[ '🧪', 'Tested to the edges', 'Ninety-eight percent branch coverage, with the awkward cases written first.' ],
			[ '🖥️', 'Node and browser', 'One build runs in both, with no conditional exports to get wrong.' ],
			[ '📖', 'Documented properly', 'Every public function has a worked example, not just a signature.' ],
		],
		'motion'    => [
			[ '♿', 'Respects reduced motion', 'Reads the user preference and falls back to an instant state change.' ],
			[ '📦', 'ESM and types', 'Ships module and CommonJS builds with hand-written type definitions and source maps.' ],
			[ '⚡', 'Sixty frames, measured', 'Performance is asserted in CI against a recorded trace, not assumed.' ],
			[ '🧵', 'Compositor friendly', 'Animates transform and opacity only, so nothing triggers layout.' ],
			[ '🎛️', 'Fully controllable', 'Play, pause, reverse and seek, all from a plain object.' ],
		],
		'dev-tools' => [
			[ '📦', 'ESM and types', 'Ships module and CommonJS builds with hand-written type definitions and source maps.' ],
			[ '🤖', 'CI first', 'Exits with a meaningful status code and prints machine-readable output on request.' ],
			[ '🔧', 'Config optional', 'Sensible defaults mean {name} does something useful before you configure anything.' ],
			[ '🧪', 'Works with your test runner', 'No runner lock-in; the API is a plain function you can call anywhere.' ],
			[ '📊', 'Readable reports', 'Terminal output for humans, JSON for everything else.' ],
		],
	];
}

/**
 * Build the six feature cards for a product.
 */
function blackgold_demo_features( $product ) {
	$rows = [];

	foreach ( $product['feats'] as $feature ) {
		$rows[] = [
			'icon'    => $feature[0],
			'heading' => $feature[1],
			'prose'   => $feature[2],
		];
	}

	$pool   = blackgold_demo_feature_pool();
	$extras = $pool[ $product['cat'] ] ?? $pool['utils'];
	$offset = blackgold_demo_number( $product['name'] . 'feat', 0, count( $extras ) - 1 );

	$rotated = array_merge( array_slice( $extras, $offset ), array_slice( $extras, 0, $offset ) );

	foreach ( $rotated as $feature ) {
		if ( count( $rows ) >= 6 ) {
			break;
		}

		$rows[] = [
			'icon'    => $feature[0],
			'heading' => str_replace( '{name}', $product['name'], $feature[1] ),
			'prose'   => str_replace( '{name}', $product['name'], $feature[2] ),
		];
	}

	return $rows;
}

/**
 * Derive two earlier version numbers from the current one.
 */
function blackgold_demo_prior_versions( $version ) {
	$parts = array_map( 'intval', explode( '.', $version ) );

	$major = $parts[0] ?? 1;
	$minor = $parts[1] ?? 0;
	$patch = $parts[2] ?? 0;

	$previous = [];

	for ( $step = 0; $step < 2; $step++ ) {
		if ( $patch > 0 ) {
			--$patch;
		} elseif ( $minor > 0 ) {
			--$minor;
			$patch = blackgold_demo_number( $version . $step, 0, 4 );
		} elseif ( $major > 0 ) {
			--$major;
			$minor = 9;
			$patch = 0;
		}

		$previous[] = $patch > 0
			? sprintf( '%d.%d.%d', $major, $minor, $patch )
			: sprintf( '%d.%d', $major, $minor );
	}

	return $previous;
}

/**
 * Generic changelog notes, used for the two historical releases.
 */
function blackgold_demo_note_pool() {
	return [
		[ 'Fixed a memory leak on repeated teardown', 'Source maps now published with every build' ],
		[ 'Type definitions rewritten by hand', 'Dropped the last runtime dependency' ],
		[ 'Safari 16 compatibility fixes', 'Bundle size reduced by eleven percent' ],
		[ 'Improved error messages for invalid options', 'Added twenty regression tests' ],
		[ 'Node 18 is now the minimum supported version', 'CommonJS build restored for older bundlers' ],
		[ 'Reworked the public API for consistency', 'Deprecated helpers removed' ],
	];
}

/**
 * Build the changelog rows for a product.
 */
function blackgold_demo_changelog( $product, $timestamp ) {
	$rows = [
		[
			'version' => 'v' . $product['ver'],
			'date'    => gmdate( 'M j Y', $timestamp ) . ' • latest',
			'notes'   => implode( "\n", $product['note'] ),
		],
	];

	$older = blackgold_demo_prior_versions( $product['ver'] );
	$pool  = blackgold_demo_note_pool();
	$index = blackgold_demo_number( $product['name'] . 'notes', 0, count( $pool ) - 1 );

	$gap = 0;

	foreach ( $older as $step => $version ) {
		$gap  += blackgold_demo_number( $product['name'] . 'gap' . $step, 34, 96 );
		$notes = $pool[ ( $index + $step ) % count( $pool ) ];

		$rows[] = [
			'version' => 'v' . $version,
			'date'    => gmdate( 'M j Y', $timestamp - ( $gap * DAY_IN_SECONDS ) ),
			'notes'   => implode( "\n", $notes ),
		];
	}

	return $rows;
}

/**
 * Generate a branded preview image for a product.
 */
function blackgold_demo_preview_png( $name, $index ) {
	if ( ! function_exists( 'imagecreatetruecolor' ) ) {
		return false;
	}

	$width  = 800;
	$height = 450;

	$image = imagecreatetruecolor( $width, $height );

	$ink    = imagecolorallocate( $image, 11, 15, 26 );
	$panel  = imagecolorallocate( $image, 18, 24, 38 );
	$accent = imagecolorallocate( $image, 250, 204, 21 );
	$muted  = imagecolorallocate( $image, 138, 151, 171 );
	$dim    = imagecolorallocate( $image, 40, 48, 66 );

	imagefilledrectangle( $image, 0, 0, $width, $height, $ink );

	for ( $x = 0; $x <= $width; $x += 80 ) {
		imageline( $image, $x, 0, $x, $height, $dim );
	}

	for ( $y = 0; $y <= $height; $y += 75 ) {
		imageline( $image, 0, $y, $width, $y, $dim );
	}

	$pad    = 70;
	$plot_w = $width - ( $pad * 2 );
	$plot_h = $height - ( $pad * 2 );
	$motif  = $index % 5;

	if ( 0 === $motif ) {
		$bars  = 9;
		$slot  = intdiv( $plot_w, $bars );
		$gap   = intdiv( $slot, 4 );

		for ( $bar = 0; $bar < $bars; $bar++ ) {
			$value = blackgold_demo_number( $name . 'bar' . $bar, 22, 100 );
			$bar_h = (int) ( $plot_h * ( $value / 100 ) );
			$x1    = $pad + ( $bar * $slot );
			$y1    = $pad + $plot_h - $bar_h;

			imagefilledrectangle(
				$image,
				$x1,
				$y1,
				$x1 + $slot - $gap,
				$pad + $plot_h,
				( $value > 78 ) ? $accent : $panel
			);

			if ( $value <= 78 ) {
				imagerectangle( $image, $x1, $y1, $x1 + $slot - $gap, $pad + $plot_h, $muted );
			}
		}
	} elseif ( 1 === $motif ) {
		$points = 13;
		$step   = intdiv( $plot_w, $points - 1 );
		$coords = [];

		for ( $point = 0; $point < $points; $point++ ) {
			$value    = blackgold_demo_number( $name . 'pt' . $point, 15, 95 );
			$coords[] = [
				$pad + ( $point * $step ),
				$pad + $plot_h - (int) ( $plot_h * ( $value / 100 ) ),
			];
		}

		$polygon = [];

		foreach ( $coords as $coord ) {
			$polygon[] = $coord[0];
			$polygon[] = $coord[1];
		}

		$polygon[] = $pad + $plot_w;
		$polygon[] = $pad + $plot_h;
		$polygon[] = $pad;
		$polygon[] = $pad + $plot_h;

		imagefilledpolygon( $image, $polygon, $panel );

		imagesetthickness( $image, 4 );

		for ( $point = 0; $point < count( $coords ) - 1; $point++ ) {
			imageline(
				$image,
				$coords[ $point ][0],
				$coords[ $point ][1],
				$coords[ $point + 1 ][0],
				$coords[ $point + 1 ][1],
				$accent
			);
		}

		imagesetthickness( $image, 1 );

		foreach ( $coords as $coord ) {
			imagefilledellipse( $image, $coord[0], $coord[1], 10, 10, $ink );
			imagefilledellipse( $image, $coord[0], $coord[1], 6, 6, $accent );
		}
	} elseif ( 2 === $motif ) {
		$cx     = intdiv( $width, 2 );
		$cy     = intdiv( $height, 2 );
		$outer  = 250;
		$start  = blackgold_demo_number( $name . 'arc', 0, 90 );
		$slices = [ 42, 26, 18, 14 ];
		$colors = [ $accent, $panel, $muted, $dim ];

		foreach ( $slices as $slice => $share ) {
			$end = $start + (int) ( 360 * ( $share / 100 ) );

			imagefilledarc(
				$image,
				$cx,
				$cy,
				$outer,
				$outer,
				$start,
				$end,
				$colors[ $slice ],
				IMG_ARC_PIE
			);

			$start = $end;
		}

		imagefilledellipse( $image, $cx, $cy, 140, 140, $ink );
	} elseif ( 3 === $motif ) {
		$cols = 14;
		$rows = 7;
		$cw   = intdiv( $plot_w, $cols );
		$ch   = intdiv( $plot_h, $rows );

		for ( $row = 0; $row < $rows; $row++ ) {
			for ( $col = 0; $col < $cols; $col++ ) {
				$value = blackgold_demo_number( $name . 'c' . $row . '_' . $col, 0, 100 );

				if ( $value > 72 ) {
					$fill = $accent;
				} elseif ( $value > 46 ) {
					$fill = imagecolorallocate( $image, 120, 100, 30 );
				} elseif ( $value > 22 ) {
					$fill = $panel;
				} else {
					$fill = $dim;
				}

				imagefilledrectangle(
					$image,
					$pad + ( $col * $cw ) + 2,
					$pad + ( $row * $ch ) + 2,
					$pad + ( ( $col + 1 ) * $cw ) - 4,
					$pad + ( ( $row + 1 ) * $ch ) - 4,
					$fill
				);
			}
		}
	} else {
		$lanes = 4;
		$lane_h = intdiv( $plot_h, $lanes );

		for ( $lane = 0; $lane < $lanes; $lane++ ) {
			$base   = $pad + ( $lane * $lane_h ) + intdiv( $lane_h, 2 );
			$points = 20;
			$step   = intdiv( $plot_w, $points - 1 );
			$color  = ( 0 === $lane % 2 ) ? $accent : $muted;

			imagesetthickness( $image, ( 0 === $lane % 2 ) ? 3 : 2 );

			for ( $point = 0; $point < $points - 1; $point++ ) {
				$y1 = $base - blackgold_demo_number( $name . 'l' . $lane . '_' . $point, -18, 18 );
				$y2 = $base - blackgold_demo_number( $name . 'l' . $lane . '_' . ( $point + 1 ), -18, 18 );

				imageline(
					$image,
					$pad + ( $point * $step ),
					$y1,
					$pad + ( ( $point + 1 ) * $step ),
					$y2,
					$color
				);
			}
		}

		imagesetthickness( $image, 1 );
	}

	imagefilledrectangle( $image, 0, $height - 6, $width, $height, $accent );

	ob_start();
	imagepng( $image, null, 6 );
	$data = (string) ob_get_clean();

	imagedestroy( $image );

	return $data;
}
