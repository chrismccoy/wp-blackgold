<?php
/**
 * The accent-tinted downloads strip on a product page.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_meta( 'dl_cta_heading' );

if ( '' === trim( $blackgold_heading ) ) {
	return;
}

$blackgold_prose = blackgold_meta( 'dl_cta_prose' );
?>

<section class="rounded-2xl border border-accent/30 bg-accent/5 p-8">
	<div class="flex flex-wrap items-center justify-between gap-4">
		<div>
			<h2 class="text-xl font-bold text-white"><?php echo esc_html( $blackgold_heading ); ?></h2>

			<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
				<p class="mt-1 font-mono text-xs text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
			<?php endif; ?>
		</div>

		<div class="flex flex-wrap gap-3">
			<?php
			blackgold_button(
				blackgold_meta( 'dl_cta_btn_text' ),
				blackgold_meta( 'dl_cta_btn_url' ),
				'rounded-xl bg-accent px-6 py-3 font-bold text-ink hover:bg-yellow-300'
			);

			blackgold_button(
				blackgold_meta( 'dl_cta_btn2_text' ),
				blackgold_meta( 'dl_cta_btn2_url' ),
				'rounded-xl border border-white/15 px-6 py-3 font-semibold hover:bg-white/5'
			);
			?>
		</div>
	</div>
</section>
