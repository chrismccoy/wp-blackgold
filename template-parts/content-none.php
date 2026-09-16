<?php
/**
 * The empty state.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_prose     = blackgold_mod( 'blackgold_search_none_prose' );
$blackgold_link_text = blackgold_mod( 'blackgold_search_none_link_text' );
?>

<div class="mx-auto mt-10 max-w-xl rounded-2xl border border-dashed border-white/15 p-8 text-center md:col-span-2 lg:col-span-3">
	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>

	<?php if ( '' !== trim( $blackgold_link_text ) ) : ?>
		<a
			href="<?php echo esc_url( blackgold_index_url() ); ?>"
			class="mt-2 inline-block font-mono text-sm text-accent hover:underline"
		>
			<?php echo esc_html( $blackgold_link_text ); ?>
		</a>
	<?php endif; ?>
</div>
