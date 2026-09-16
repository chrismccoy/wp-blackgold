<?php
/**
 * A downloadable file card.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_categories = get_the_category();
$blackgold_category   = ! empty( $blackgold_categories ) ? $blackgold_categories[0] : null;

$blackgold_featured = is_sticky();

$blackgold_card_class = $blackgold_featured
	? 'blackgold-download rounded-2xl border border-accent/40 bg-panel p-6'
	: 'blackgold-download rounded-2xl border border-white/10 bg-panel p-6 hover:border-accent/60';

$blackgold_badge_class = $blackgold_featured
	? 'rounded bg-accent px-2 py-1 font-mono text-xs font-bold uppercase text-ink'
	: 'rounded bg-white/10 px-2 py-1 font-mono text-xs uppercase text-slate-300';

$blackgold_button_class = $blackgold_featured
	? 'mt-6 block rounded-xl bg-accent px-6 py-3 text-center font-bold text-ink hover:bg-yellow-300'
	: 'mt-6 block rounded-xl border border-white/15 px-6 py-3 text-center font-semibold hover:bg-white/5';

$blackgold_subtitle = array_values(
	array_filter(
		[
			trim( blackgold_meta( 'version' ) ),
			trim( blackgold_meta( 'download_meta' ) ),
		],
		'strlen'
	)
);

$blackgold_size = blackgold_meta( 'download_size' );
?>

<article
	class="<?php echo esc_attr( $blackgold_card_class ); ?>"
	<?php if ( $blackgold_category ) : ?>
		data-cat="<?php echo esc_attr( $blackgold_category->slug ); ?>"
	<?php endif; ?>
>
	<div class="flex items-center justify-between gap-3">
		<?php if ( $blackgold_category ) : ?>
			<span class="<?php echo esc_attr( $blackgold_badge_class ); ?>">
				<?php echo esc_html( $blackgold_category->name ); ?>
			</span>
		<?php else : ?>
			<span></span>
		<?php endif; ?>

		<?php if ( '' !== trim( $blackgold_size ) ) : ?>
			<span class="font-mono text-xs text-meta"><?php echo esc_html( $blackgold_size ); ?></span>
		<?php endif; ?>
	</div>

	<h3 class="mt-4 text-xl font-bold text-white">
		<?php echo esc_html( blackgold_meta( 'download_text' ) ); ?>
	</h3>

	<?php if ( ! empty( $blackgold_subtitle ) ) : ?>
		<p class="mt-1 font-mono text-xs text-meta">
			<?php echo esc_html( implode( ' • ', $blackgold_subtitle ) ); ?>
		</p>
	<?php endif; ?>

	<p class="mt-3 text-sm text-slate-400">
		<?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?>
	</p>

	<?php blackgold_stat_row( blackgold_meta( 'download_stats' ), 'mt-4 flex flex-wrap gap-4 font-mono text-xs text-meta' ); ?>

	<?php
	blackgold_button(
		blackgold_meta( 'download_button_text' ),
		blackgold_meta( 'download_url' ),
		$blackgold_button_class,
		/* translators: 1: button label, 2: file name. */
		sprintf( __( '%1$s — %2$s', 'wp-blackgold' ), blackgold_meta( 'download_button_text' ), blackgold_meta( 'download_text' ) )
	);
	?>
</article>
