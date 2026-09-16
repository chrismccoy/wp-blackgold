<?php
/**
 * The product highlight card.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_icon    = blackgold_meta( 'why_icon' );
$blackgold_eyebrow = blackgold_meta( 'why_eyebrow' );
$blackgold_title   = blackgold_meta( 'why_title' );
$blackgold_prose   = blackgold_meta( 'why_prose' );
?>

<div class="flex items-start gap-5 rounded-2xl border border-white/10 bg-panel p-6">
	<?php if ( '' !== trim( $blackgold_icon ) ) : ?>
		<div
			class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-accent text-2xl font-bold text-ink"
			aria-hidden="true"
		>
			<?php echo esc_html( $blackgold_icon ); ?>
		</div>
	<?php endif; ?>

	<div>
		<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
			<p class="font-mono text-xs uppercase tracking-widest text-accent">
				<?php echo esc_html( $blackgold_eyebrow ); ?>
			</p>
		<?php endif; ?>

		<h2 class="mt-2 text-xl font-bold text-white">
			<?php echo esc_html( $blackgold_title ); ?>
		</h2>

		<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
			<p class="mt-2 text-sm text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
		<?php endif; ?>

		<?php blackgold_stat_row( blackgold_meta( 'why_stats' ), 'mt-4 flex flex-wrap gap-4 font-mono text-xs text-meta' ); ?>
	</div>
</div>
