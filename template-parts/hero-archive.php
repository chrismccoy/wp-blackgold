<?php
/**
 * The date and author archive hero.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$blackgold_eyebrow = blackgold_mod( 'blackgold_archive_eyebrow' );

$blackgold_title = wp_strip_all_tags( get_the_archive_title() );

$blackgold_prose = blackgold_tokens(
	blackgold_mod( 'blackgold_archive_prose' ),
	[ 'count' => number_format_i18n( (int) $wp_query->found_posts ) ]
);
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">
		<?php echo esc_html( $blackgold_title ); ?>
	</h1>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-3 max-w-md text-slate-400">
			<?php echo esc_html( $blackgold_prose ); ?>
		</p>
	<?php endif; ?>

	<?php blackgold_archive_meta_line( blackgold_mod( 'blackgold_archive_label' ) ); ?>
</section>
