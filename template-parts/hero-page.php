<?php
/**
 * The static page hero.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow = blackgold_mod( 'blackgold_page_eyebrow' );
$blackgold_label   = blackgold_mod( 'blackgold_page_label' );
$blackgold_updated = blackgold_is_updated();
?>

<section class="mx-auto max-w-3xl px-6 pb-8 pt-16 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">
		<?php the_title(); ?>
	</h1>

	<?php if ( '' !== trim( $blackgold_label ) || $blackgold_updated ) : ?>
		<p class="mt-3 font-mono text-xs text-meta">
			<?php if ( '' !== trim( $blackgold_label ) ) : ?>
				<?php echo esc_html( $blackgold_label ); ?><?php echo $blackgold_updated ? ' <span aria-hidden="true">&bull;</span> ' : ''; ?>
			<?php endif; ?>
			<?php blackgold_updated_on(); ?>
		</p>
	<?php endif; ?>
</section>
