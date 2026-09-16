<?php
/**
 * Related products.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_mod( 'blackgold_related_heading' );

if ( '' === trim( $blackgold_heading ) ) {
	return;
}

$blackgold_related = blackgold_get_related_posts( get_the_ID(), 3 );

if ( empty( $blackgold_related ) ) {
	return;
}

$blackgold_eyebrow = blackgold_mod( 'blackgold_related_eyebrow' );

global $post;
?>

<section class="py-10">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h2 class="mt-2 text-2xl font-bold text-white"><?php echo esc_html( $blackgold_heading ); ?></h2>

	<div class="mt-6 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
		<?php
		foreach ( $blackgold_related as $post ) :
			setup_postdata( $post );

			get_template_part( 'template-parts/content-card', null, [ 'meta_style' => 'date' ] );
		endforeach;

		wp_reset_postdata();
		?>
	</div>
</section>
