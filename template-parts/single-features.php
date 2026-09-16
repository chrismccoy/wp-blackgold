<?php
/**
 * The product feature grid.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_rows = blackgold_repeater( 'features' );

if ( empty( $blackgold_rows ) ) {
	return;
}

$blackgold_title = blackgold_meta( 'features_title' );
?>

<section class="py-10">
	<?php if ( '' !== trim( $blackgold_title ) ) : ?>
		<h2 class="text-2xl font-bold text-white"><?php echo esc_html( $blackgold_title ); ?></h2>
	<?php endif; ?>

	<div class="mt-6 grid gap-4 md:grid-cols-3">
		<?php foreach ( $blackgold_rows as $blackgold_row ) : ?>
			<div class="rounded-2xl border border-white/10 bg-panel p-6">
				<?php if ( '' !== trim( $blackgold_row['icon'] ?? '' ) ) : ?>
					<p class="text-2xl" aria-hidden="true"><?php echo esc_html( $blackgold_row['icon'] ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== trim( $blackgold_row['heading'] ?? '' ) ) : ?>
					<h3 class="mt-3 font-bold text-white"><?php echo esc_html( $blackgold_row['heading'] ); ?></h3>
				<?php endif; ?>

				<?php if ( '' !== trim( $blackgold_row['prose'] ?? '' ) ) : ?>
					<p class="mt-1 text-sm text-slate-400"><?php echo esc_html( $blackgold_row['prose'] ); ?></p>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
