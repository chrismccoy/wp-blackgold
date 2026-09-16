<?php
/**
 * The product changelog.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_rows = blackgold_repeater( 'changelog' );

if ( empty( $blackgold_rows ) ) {
	return;
}

$blackgold_title = blackgold_meta( 'changelog_title' );
?>

<section class="py-10">
	<?php if ( '' !== trim( $blackgold_title ) ) : ?>
		<h2 class="text-2xl font-bold text-white"><?php echo esc_html( $blackgold_title ); ?></h2>
	<?php endif; ?>

	<div class="mt-6 space-y-4">
		<?php foreach ( $blackgold_rows as $blackgold_index => $blackgold_row ) : ?>
			<?php
			$blackgold_is_latest = ( 0 === (int) $blackgold_index );

			$blackgold_card_class = $blackgold_is_latest
				? 'rounded-2xl border border-white/10 bg-panel p-6'
				: 'rounded-2xl border border-white/10 bg-panel p-6 opacity-70';

			$blackgold_badge_class = $blackgold_is_latest
				? 'rounded bg-accent px-2 py-1 font-mono text-xs font-bold text-ink'
				: 'rounded bg-white/10 px-2 py-1 font-mono text-xs text-slate-300';

			$blackgold_notes = array_values(
				array_filter(
					array_map( 'trim', explode( "\n", (string) ( $blackgold_row['notes'] ?? '' ) ) ),
					'strlen'
				)
			);
			?>
			<div class="<?php echo esc_attr( $blackgold_card_class ); ?>">
				<div class="flex flex-wrap items-center gap-3">
					<?php if ( '' !== trim( $blackgold_row['version'] ?? '' ) ) : ?>
						<span class="<?php echo esc_attr( $blackgold_badge_class ); ?>">
							<?php echo esc_html( $blackgold_row['version'] ); ?>
						</span>
					<?php endif; ?>

					<?php if ( '' !== trim( $blackgold_row['date'] ?? '' ) ) : ?>
						<span class="font-mono text-xs text-meta">
							<?php echo esc_html( $blackgold_row['date'] ); ?>
						</span>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $blackgold_notes ) ) : ?>
					<ul class="mt-3 list-disc space-y-1 pl-5 text-sm text-slate-400">
						<?php foreach ( $blackgold_notes as $blackgold_note ) : ?>
							<li><?php echo esc_html( $blackgold_note ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php
	blackgold_button(
		blackgold_meta( 'changelog_link_text' ),
		blackgold_meta( 'changelog_link_url' ),
		'mt-4 inline-block font-mono text-sm text-accent hover:underline'
	);
	?>
</section>
