<?php
/**
 * The accent call-to-action block on the product index.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_mod( 'blackgold_cta_heading' );
$blackgold_prose   = blackgold_mod( 'blackgold_cta_prose' );

if ( '' === trim( $blackgold_heading ) ) {
	return;
}
?>

<section id="contact" class="blackgold-cta mt-10 scroll-mt-24 rounded-2xl bg-accent p-10 text-center text-ink">
	<h2 class="text-3xl font-extrabold"><?php echo esc_html( $blackgold_heading ); ?></h2>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-2 max-w-md font-medium"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>

	<?php
	blackgold_button(
		blackgold_mod( 'blackgold_cta_btn_text' ),
		blackgold_mod( 'blackgold_cta_btn_url' ),
		'blackgold-lift mt-6 inline-block rounded-xl bg-ink px-8 py-3 font-bold text-white'
	);
	?>
</section>
