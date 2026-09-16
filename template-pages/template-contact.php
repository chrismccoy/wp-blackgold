<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/hero-contact' );
	?>

	<main id="primary" class="mx-auto grid max-w-6xl gap-6 px-6 pb-20 md:grid-cols-5">
		<?php
		get_template_part( 'template-parts/contact-form' );
		get_template_part( 'template-parts/contact-aside' );
		?>
	</main>

	<?php
endwhile;

get_footer();
