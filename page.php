<?php
/**
 * A static page.
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/hero-page' );
	?>

	<main id="primary" class="mx-auto max-w-3xl px-6 pb-20">
		<?php get_template_part( 'template-parts/content-page' ); ?>
	</main>

	<?php
endwhile;

get_footer();
