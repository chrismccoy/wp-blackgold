<?php
/**
 * The closing accent call to action on a product page.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_meta( 'cta_heading' );

if ( '' === trim( $blackgold_heading ) ) {
	return;
}

$blackgold_prose = blackgold_meta( 'cta_prose' );
?>

<section class="mb-20 rounded-2xl bg-accent p-10 text-center text-ink">
	<h2 class="text-2xl font-extrabold"><?php echo esc_html( $blackgold_heading ); ?></h2>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-2 max-w-md font-medium"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>

	<div class="mt-5 flex flex-wrap justify-center gap-3">
		<?php
		blackgold_button(
			blackgold_meta( 'cta_btn1_text' ),
			blackgold_meta( 'cta_btn1_url' ),
			'rounded-xl bg-ink px-6 py-3 font-bold text-white hover:bg-ink/90'
		);

		blackgold_button(
			blackgold_meta( 'cta_btn2_text' ),
			blackgold_meta( 'cta_btn2_url' ),
			'rounded-xl border-2 border-ink px-6 py-3 font-bold hover:bg-ink/10'
		);
		?>
	</div>
</section>
