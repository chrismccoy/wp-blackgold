<?php
/**
 * WP-CLI for the Black Gold demo importer.
 *
 * Usage, from the WordPress root:
 *
 *     wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php
 *     wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php --no-images
 *     wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php --no-customizer
 *     wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php reset
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'blackgold_demo_import' ) ) {
	$blackgold_demo_dir = get_template_directory() . '/inc/demo/';

	if ( ! file_exists( $blackgold_demo_dir . 'import.php' ) ) {
		echo "Black Gold demo importer not found.\n";
		echo "Is the Black Gold theme the active theme?\n";

		return;
	}

	require $blackgold_demo_dir . 'data.php';
	require $blackgold_demo_dir . 'generators.php';
	require $blackgold_demo_dir . 'import.php';
}

$blackgold_cli_args = isset( $args ) && is_array( $args ) ? $args : [];

$blackgold_reset_only = in_array( 'reset', $blackgold_cli_args, true );
$blackgold_options    = [
	'images'    => ! in_array( '--no-images', $blackgold_cli_args, true ),
	'customize' => ! in_array( '--no-customizer', $blackgold_cli_args, true ),
	'reset'     => true,
];

if ( $blackgold_reset_only ) {
	echo "Removing Black Gold demo content…\n";

	$blackgold_log = blackgold_demo_reset();

	if ( empty( $blackgold_log ) ) {
		$blackgold_log = [ 'Nothing to remove — no demo content was recorded.' ];
	}
} else {
	echo "Importing Black Gold demo content…\n";
	echo '  preview images:      ' . ( $blackgold_options['images'] ? "yes\n" : "no\n" );
	echo '  customizer settings: ' . ( $blackgold_options['customize'] ? "yes\n" : "no\n" );
	echo "\n";

	$blackgold_start = microtime( true );
	$blackgold_log   = blackgold_demo_import( $blackgold_options );

	$blackgold_log[] = sprintf( 'Finished in %.1f seconds.', microtime( true ) - $blackgold_start );
}

foreach ( $blackgold_log as $blackgold_line ) {
	echo '  ' . $blackgold_line . "\n";
}

echo "\n";
echo '  Site: ' . home_url( '/' ) . "\n";

if ( ! $blackgold_reset_only ) {
	echo '  Downloads: ' . home_url( '/downloads/' ) . "\n";
	echo '  Contact:   ' . home_url( '/contact/' ) . "\n";
	echo '  About:     ' . home_url( '/about/' ) . "\n";
	echo "\n";
	echo "  If /filter/ or /search/ 404, re-save Settings → Permalinks.\n";
}
