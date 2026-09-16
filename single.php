<?php
/**
 * A single product.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="mx-auto max-w-6xl px-6">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class(); ?>>
			<?php
			get_template_part( 'template-parts/single-hero' );

			get_template_part( 'template-parts/single-cards' );

			get_template_part( 'template-parts/single-content' );

			get_template_part( 'template-parts/single-features' );

			get_template_part( 'template-parts/single-downloads-cta' );

			get_template_part( 'template-parts/single-changelog' );

			get_template_part( 'template-parts/related-posts' );

			get_template_part( 'template-parts/cta-single' );
			?>
		</article>
		<?php
	endwhile;
	?>
</main>

<?php
get_footer();
