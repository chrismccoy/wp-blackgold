<?php
/**
 * Search results.
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/hero-search' );

$blackgold_index = 0;
?>

<main id="primary" class="mx-auto max-w-6xl px-6 pb-20">
	<?php if ( have_posts() ) : ?>
		<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part(
					'template-parts/content-card',
					null,
					[
						'meta_style' => 'search',
						'first'      => ( 0 === $blackgold_index && ! is_paged() ),
					]
				);

				++$blackgold_index;
			endwhile;
			?>
		</div>

		<?php blackgold_pagination(); ?>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/content-none' ); ?>
</main>

<?php
get_footer();
