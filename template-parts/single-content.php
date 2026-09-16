<?php
/**
 * The product body copy.
 */

defined( 'ABSPATH' ) || exit;

if ( '' === trim( get_the_content() ) ) {
	return;
}
?>

<section class="pb-6">
	<div class="rounded-2xl border border-white/10 bg-panel p-8 md:p-10">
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
	</div>
</section>
