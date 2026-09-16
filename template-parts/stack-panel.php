<?php
/**
 * The "my stack" panel on the product index.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_mod( 'blackgold_stack_heading' );
$blackgold_prose   = blackgold_mod( 'blackgold_stack_prose' );
$blackgold_pills   = blackgold_split_list( blackgold_mod( 'blackgold_stack_pills' ) );

if ( '' === trim( $blackgold_heading ) && '' === trim( $blackgold_prose ) && empty( $blackgold_pills ) ) {
	return;
}
?>

<section id="stack" class="blackgold-stack mt-20 scroll-mt-24 rounded-2xl border border-white/10 bg-panel p-8">
	<?php if ( '' !== trim( $blackgold_heading ) ) : ?>
		<p class="font-mono text-sm text-accent"><?php echo esc_html( $blackgold_heading ); ?></p>
	<?php endif; ?>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<h2 class="mt-2 text-lg font-semibold text-white"><?php echo esc_html( $blackgold_prose ); ?></h2>
	<?php endif; ?>

	<?php if ( ! empty( $blackgold_pills ) ) : ?>
		<div class="mt-5 flex flex-wrap gap-2 font-mono text-xs">
			<?php foreach ( $blackgold_pills as $blackgold_pill ) : ?>
				<span class="rounded-full border border-white/15 px-3 py-1"><?php echo esc_html( $blackgold_pill ); ?></span>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
