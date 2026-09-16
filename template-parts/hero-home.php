<?php
/**
 * The product index hero.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow      = blackgold_mod( 'blackgold_hero_eyebrow' );
$blackgold_title        = blackgold_mod( 'blackgold_hero_title' );
$blackgold_title_accent = blackgold_mod( 'blackgold_hero_title_accent' );
$blackgold_prose        = blackgold_mod( 'blackgold_hero_prose' );
?>

<section class="blackgold-hero mx-auto max-w-6xl px-6 pb-16 pt-20 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="mx-auto mb-4 w-fit rounded-full border border-white/15 bg-white/5 px-4 py-1 font-mono text-xs text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mx-auto max-w-3xl text-4xl font-extrabold leading-tight text-white md:text-6xl">
		<?php
		echo esc_html( $blackgold_title );

		if ( '' !== trim( $blackgold_title_accent ) ) {
			printf(
				' <span class="text-accent">%s</span>',
				esc_html( $blackgold_title_accent )
			);
		}
		?>
	</h1>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-5 max-w-xl text-slate-400">
			<?php echo esc_html( $blackgold_prose ); ?>
		</p>
	<?php endif; ?>

	<div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
		<?php
		blackgold_button(
			blackgold_mod( 'blackgold_hero_btn1_text' ),
			blackgold_mod( 'blackgold_hero_btn1_url' ),
			'rounded-xl bg-white px-6 py-3 font-semibold text-ink hover:bg-accent'
		);

		blackgold_button(
			blackgold_mod( 'blackgold_hero_btn2_text' ),
			blackgold_mod( 'blackgold_hero_btn2_url' ),
			'rounded-xl border border-white/15 px-6 py-3 hover:bg-white/5'
		);
		?>
	</div>
</section>
