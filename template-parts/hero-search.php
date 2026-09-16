<?php
/**
 * The search results hero.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$blackgold_eyebrow = blackgold_mod( 'blackgold_search_eyebrow' );
$blackgold_label   = blackgold_mod( 'blackgold_search_hint' );
$blackgold_prefix  = blackgold_mod( 'blackgold_search_label' );
$blackgold_found   = (int) $wp_query->found_posts;
$blackgold_query   = get_search_query();

$blackgold_meta_parts = array_values(
	array_filter(
		[ trim( $blackgold_prefix ), trim( $blackgold_label ) ],
		'strlen'
	)
);
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16">
	<div class="mx-auto max-w-2xl text-center">
		<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
			<p class="font-mono text-xs uppercase tracking-widest text-accent">
				<?php echo esc_html( $blackgold_eyebrow ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-3 text-3xl font-extrabold text-white md:text-4xl">
			<?php
			printf(
				/* translators: 1: number of results, 2: search term. */
				esc_html( _n( '%1$s result for “%2$s”', '%1$s results for “%2$s”', $blackgold_found, 'wp-blackgold' ) ),
				esc_html( number_format_i18n( $blackgold_found ) ),
				esc_html( $blackgold_query )
			);
			?>
		</h1>

		<?php get_search_form(); ?>

		<?php if ( ! empty( $blackgold_meta_parts ) ) : ?>
			<p class="mt-3 font-mono text-xs text-meta">
				<?php echo esc_html( implode( ' • ', $blackgold_meta_parts ) ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
