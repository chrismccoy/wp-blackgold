<?php
/**
 * The "older versions" table on the downloads page.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_heading = blackgold_meta( 'dl_archive_heading' );
$blackgold_rows    = blackgold_repeater( 'dl_archive' );

if ( '' === trim( $blackgold_heading ) || empty( $blackgold_rows ) ) {
	return;
}

$blackgold_eyebrow = blackgold_meta( 'dl_archive_eyebrow' );
$blackgold_prose   = blackgold_meta( 'dl_archive_prose' );
?>

<section class="mt-16 rounded-2xl border border-white/10 bg-panel p-8 md:p-10">
	<div class="flex flex-wrap items-center justify-between gap-4">
		<div>
			<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
				<p class="font-mono text-xs uppercase tracking-widest text-accent">
					<?php echo esc_html( $blackgold_eyebrow ); ?>
				</p>
			<?php endif; ?>

			<h2 class="mt-2 text-2xl font-extrabold text-white">
				<?php echo esc_html( $blackgold_heading ); ?>
			</h2>

			<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
				<p class="mt-2 text-sm text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		blackgold_button(
			blackgold_meta( 'dl_archive_link_text' ),
			blackgold_meta( 'dl_archive_link_url' ),
			'rounded-xl border border-white/15 px-5 py-2.5 text-sm font-semibold hover:bg-white/5'
		);
		?>
	</div>

	<div class="mt-6 overflow-x-auto">
		<table class="w-full min-w-[560px] text-left text-sm">
			<caption class="sr-only"><?php echo esc_html( $blackgold_heading ); ?></caption>

			<thead>
				<tr class="border-b border-white/10 font-mono text-xs text-meta">
					<th scope="col" class="pb-3 pr-4"><?php esc_html_e( 'version', 'wp-blackgold' ); ?></th>
					<th scope="col" class="pb-3 pr-4"><?php esc_html_e( 'date', 'wp-blackgold' ); ?></th>
					<th scope="col" class="pb-3 pr-4"><?php esc_html_e( 'size', 'wp-blackgold' ); ?></th>
					<th scope="col" class="pb-3 pr-4"><?php esc_html_e( 'notes', 'wp-blackgold' ); ?></th>
					<th scope="col" class="pb-3 text-right"><?php esc_html_e( 'download', 'wp-blackgold' ); ?></th>
				</tr>
			</thead>

			<tbody class="font-mono text-xs">
				<?php
				$blackgold_last = count( $blackgold_rows ) - 1;

				foreach ( $blackgold_rows as $blackgold_index => $blackgold_row ) :
					$blackgold_row_class = ( $blackgold_index === $blackgold_last )
						? 'text-slate-300'
						: 'border-b border-white/5 text-slate-300';
					?>
					<tr class="<?php echo esc_attr( $blackgold_row_class ); ?>">
						<td class="py-4 pr-4 text-white"><?php echo esc_html( $blackgold_row['version'] ?? '' ); ?></td>
						<td class="py-4 pr-4"><?php echo esc_html( $blackgold_row['date'] ?? '' ); ?></td>
						<td class="py-4 pr-4"><?php echo esc_html( $blackgold_row['size'] ?? '' ); ?></td>
						<td class="py-4 pr-4 font-sans"><?php echo esc_html( $blackgold_row['notes'] ?? '' ); ?></td>
						<td class="py-4 text-right">
							<?php
							blackgold_button(
								$blackgold_row['label'] ?? '',
								$blackgold_row['url'] ?? '',
								'text-accent hover:underline',
								/* translators: 1: download label, 2: version. */
								sprintf( __( '%1$s for version %2$s', 'wp-blackgold' ), $blackgold_row['label'] ?? '', $blackgold_row['version'] ?? '' )
							);
							?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
</section>
