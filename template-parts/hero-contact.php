<?php
/**
 * The contact page hero.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow = blackgold_meta( 'contact_eyebrow' );
$blackgold_title   = blackgold_meta( 'contact_title' );
$blackgold_prose   = blackgold_meta( 'contact_prose' );

if ( '' === trim( $blackgold_title ) ) {
	$blackgold_title = get_the_title();
}
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-3 text-4xl font-extrabold text-white md:text-5xl">
		<?php echo esc_html( $blackgold_title ); ?>
	</h1>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-3 max-w-md text-slate-400"><?php echo esc_html( $blackgold_prose ); ?></p>
	<?php endif; ?>
</section>
