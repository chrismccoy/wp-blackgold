<?php
/**
 * Date, author and generic archives.
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/hero-archive' );
?>

<main id="primary" class="mx-auto max-w-6xl px-6 pb-20">
	<div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content-card', null, [ 'meta_style' => 'date' ] );
			endwhile;
		else :
			get_template_part( 'template-parts/content-none' );
		endif;
		?>
	</div>

	<?php blackgold_pagination(); ?>
</main>

<?php
get_footer();
