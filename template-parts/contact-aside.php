<?php
/**
 * The contact page sidebar.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_channels = blackgold_repeater( 'contact_channels' );
$blackgold_heading  = blackgold_meta( 'contact_channels_heading' );

$blackgold_available_heading = blackgold_meta( 'contact_available_heading' );
$blackgold_available_eyebrow = blackgold_meta( 'contact_available_eyebrow' );
$blackgold_available_prose   = blackgold_meta( 'contact_available_prose' );

$blackgold_has_channels  = ! empty( $blackgold_channels ) && '' !== trim( $blackgold_heading );
$blackgold_has_available = '' !== trim( $blackgold_available_heading );

if ( ! $blackgold_has_channels && ! $blackgold_has_available ) {
	return;
}
?>

<aside class="grid content-start gap-6 md:col-span-2">
	<?php if ( $blackgold_has_channels ) : ?>
		<div class="rounded-2xl border border-white/10 bg-panel p-6">
			<h2 class="font-bold text-white"><?php echo esc_html( $blackgold_heading ); ?></h2>

			<div class="mt-4 space-y-3 text-sm">
				<?php foreach ( $blackgold_channels as $blackgold_index => $blackgold_channel ) : ?>
					<?php
					$blackgold_url   = trim( $blackgold_channel['url'] ?? '' );
					$blackgold_value = trim( $blackgold_channel['value'] ?? '' );
					$blackgold_label = trim( $blackgold_channel['label'] ?? '' );

					if ( '' === $blackgold_value ) {
						continue;
					}

					$blackgold_value_class = ( 0 === (int) $blackgold_index )
						? 'block font-semibold text-accent'
						: 'block font-semibold text-white';
					?>

					<?php if ( '' !== $blackgold_url ) : ?>
						<a
							href="<?php echo esc_url( $blackgold_url ); ?>"
							class="block rounded-xl border border-white/10 px-4 py-3 hover:border-accent/60"
						>
							<?php if ( '' !== $blackgold_label ) : ?>
								<span class="font-mono text-xs text-meta"><?php echo esc_html( $blackgold_label ); ?></span>
							<?php endif; ?>
							<span class="<?php echo esc_attr( $blackgold_value_class ); ?>"><?php echo esc_html( $blackgold_value ); ?></span>
						</a>
					<?php else : ?>
						<div class="block rounded-xl border border-white/10 px-4 py-3">
							<?php if ( '' !== $blackgold_label ) : ?>
								<span class="font-mono text-xs text-meta"><?php echo esc_html( $blackgold_label ); ?></span>
							<?php endif; ?>
							<span class="block font-semibold text-white"><?php echo esc_html( $blackgold_value ); ?></span>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>

	<?php if ( $blackgold_has_available ) : ?>
		<div class="rounded-2xl bg-accent p-6 text-ink">
			<?php if ( '' !== trim( $blackgold_available_eyebrow ) ) : ?>
				<p class="font-mono text-xs font-bold"><?php echo esc_html( $blackgold_available_eyebrow ); ?></p>
			<?php endif; ?>

			<p class="mt-2 font-bold"><?php echo esc_html( $blackgold_available_heading ); ?></p>

			<?php if ( '' !== trim( $blackgold_available_prose ) ) : ?>
				<p class="mt-1 text-sm font-medium"><?php echo esc_html( $blackgold_available_prose ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</aside>
