<?php
/**
 * The category archive hero.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$blackgold_pill  = blackgold_mod( 'blackgold_category_pill' );
$blackgold_label = blackgold_mod( 'blackgold_category_label' );

$blackgold_description = wp_strip_all_tags( category_description() );

if ( '' === trim( $blackgold_description ) ) {
	$blackgold_description = blackgold_mod( 'blackgold_category_prose' );
}

$blackgold_count = (int) $wp_query->found_posts;
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16">
	<div class="rounded-2xl border border-white/10 bg-panel p-8 text-center md:p-12">
		<?php if ( '' !== trim( $blackgold_pill ) ) : ?>
			<p class="mx-auto w-fit rounded-full bg-accent/15 px-3 py-1 font-mono text-xs text-accent">
				<?php echo esc_html( $blackgold_pill ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-4 text-4xl font-extrabold text-white">
			<?php echo esc_html( single_cat_title( '', false ) ); ?>
		</h1>

		<?php if ( '' !== trim( $blackgold_description ) ) : ?>
			<p class="mx-auto mt-3 max-w-lg text-slate-400">
				<?php echo esc_html( $blackgold_description ); ?>
			</p>
		<?php endif; ?>

		<div class="mt-5 flex flex-wrap justify-center gap-4 font-mono text-xs text-meta">
			<span>
				<?php
				printf(
					/* translators: %s: number of products in this category. */
					esc_html( _n( '%s item', '%s items', $blackgold_count, 'wp-blackgold' ) ),
					esc_html( number_format_i18n( $blackgold_count ) )
				);
				?>
			</span>

			<?php if ( '' !== trim( $blackgold_label ) ) : ?>
				<span aria-hidden="true">&bull;</span>
				<span><?php echo esc_html( $blackgold_label ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</section>
