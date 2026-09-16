<?php
/**
 * Static page content.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_btn1_text = blackgold_meta( 'page_btn1_text' );
$blackgold_btn1_url  = blackgold_meta( 'page_btn1_url' );
$blackgold_btn2_text = blackgold_meta( 'page_btn2_text' );
$blackgold_btn2_url  = blackgold_meta( 'page_btn2_url' );

$blackgold_has_buttons = ( '' !== trim( $blackgold_btn1_text ) && '' !== trim( $blackgold_btn1_url ) )
	|| ( '' !== trim( $blackgold_btn2_text ) && '' !== trim( $blackgold_btn2_url ) );
?>

<article <?php post_class( 'rounded-2xl border border-white/10 bg-panel p-8 md:p-10' ); ?>>
	<div class="blackgold-prose">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages(
		[
			'before'      => '<div class="mt-8 flex flex-wrap gap-2 font-mono text-xs text-meta">',
			'after'       => '</div>',
			'link_before' => '<span class="rounded-lg border border-white/10 px-3 py-1.5">',
			'link_after'  => '</span>',
		]
	);
	?>

	<?php if ( $blackgold_has_buttons ) : ?>
		<div class="mt-8 flex flex-wrap gap-3">
			<?php
			blackgold_button(
				$blackgold_btn1_text,
				$blackgold_btn1_url,
				'rounded-xl bg-accent px-6 py-3 font-semibold text-ink hover:bg-yellow-300'
			);

			blackgold_button(
				$blackgold_btn2_text,
				$blackgold_btn2_url,
				'rounded-xl border border-white/15 px-6 py-3 hover:bg-white/5'
			);
			?>
		</div>
	<?php endif; ?>
</article>
