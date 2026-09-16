<?php
/**
 * The product stack card.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow = blackgold_meta( 'stack_eyebrow' );
$blackgold_title   = blackgold_meta( 'stack_title' );
$blackgold_prose   = blackgold_meta( 'stack_prose' );
?>

<div class="rounded-2xl border border-white/10 bg-panel p-6">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<?php if ( '' !== trim( $blackgold_title ) ) : ?>
		<h2 class="mt-2 text-xl font-bold text-white">
			<?php echo esc_html( $blackgold_title ); ?>
		</h2>
	<?php endif; ?>

	<?php blackgold_tag_pills(); ?>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mt-4 text-sm text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>
</div>
