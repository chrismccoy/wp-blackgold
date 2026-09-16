<?php
/**
 * The product index.
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/hero-home' );
?>

<main id="primary" class="mx-auto max-w-6xl px-6 pb-20">
	<div id="work" class="mb-8 flex flex-wrap items-center justify-between gap-4 scroll-mt-24">
		<h2 class="text-2xl font-bold text-white">
			<?php echo esc_html( blackgold_mod( 'blackgold_grid_heading' ) ); ?>
		</h2>

		<?php get_template_part( 'template-parts/filter-bar' ); ?>
	</div>

	<div
		id="blackgold-grid"
		class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 blackgold-fade"
		aria-busy="false"
	>
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content-card', null, [ 'meta_style' => 'home' ] );
			endwhile;
		else :
			get_template_part( 'template-parts/content-none' );
		endif;
		?>
	</div>

	<div id="blackgold-pagination">
		<?php blackgold_pagination(); ?>
	</div>

	<p id="blackgold-filter-status" class="sr-only" role="status" aria-live="polite"></p>

	<?php
	get_template_part( 'template-parts/stack-panel' );
	get_template_part( 'template-parts/cta-contact' );
	?>
</main>

<?php
get_footer();
