<?php
/**
 * The downloads page hero.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow = blackgold_meta( 'dl_page_eyebrow' );
$blackgold_title   = blackgold_meta( 'dl_page_title' );
$blackgold_prose   = blackgold_meta( 'dl_page_prose' );
$blackgold_npm     = blackgold_meta( 'dl_page_npm' );

if ( '' === trim( $blackgold_title ) ) {
	$blackgold_title = get_the_title();
}
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="mx-auto w-fit rounded-full border border-white/15 bg-white/5 px-4 py-1 font-mono text-xs text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-4 text-4xl font-extrabold text-white md:text-5xl">
		<?php echo esc_html( $blackgold_title ); ?>
	</h1>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-3 max-w-md text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>

	<?php if ( '' !== trim( $blackgold_npm ) ) : ?>
		<div class="mx-auto mt-6 flex max-w-md items-center gap-2 rounded-xl border border-white/15 bg-panel p-2 pl-5 text-left font-mono text-sm">
			<span class="flex-1 truncate text-slate-300"><?php echo esc_html( $blackgold_npm ); ?></span>

			<button
				type="button"
				class="blackgold-copy blackgold-tap shrink-0 rounded-lg bg-white/10 px-4 py-2 text-xs hover:bg-accent hover:text-ink"
				data-copy="<?php echo esc_attr( $blackgold_npm ); ?>"
			>
				<span class="blackgold-copy__label"><?php echo esc_html( blackgold_meta( 'dl_page_copy_label' ) ); ?></span>
			</button>
		</div>
	<?php endif; ?>
</section>
