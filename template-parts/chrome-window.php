<?php
/**
 * The mock browser window holding the product preview.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_filename = blackgold_preview_filename();
?>

<div id="demo" class="overflow-hidden rounded-2xl border border-white/10 bg-panel scroll-mt-24">
	<div class="flex items-center gap-1.5 border-b border-white/10 px-5 py-4">
		<span class="h-3 w-3 rounded-full bg-red-400" aria-hidden="true"></span>
		<span class="h-3 w-3 rounded-full bg-yellow-400" aria-hidden="true"></span>
		<span class="h-3 w-3 rounded-full bg-green-400" aria-hidden="true"></span>

		<?php if ( '' !== $blackgold_filename ) : ?>
			<span class="ml-auto font-mono text-xs text-meta">
				<?php echo esc_html( $blackgold_filename ); ?>
			</span>
		<?php endif; ?>
	</div>

	<?php blackgold_preview_image(); ?>
</div>
