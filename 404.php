<?php
/**
 * The 404 template.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$blackgold_btn1_url = blackgold_mod( 'blackgold_404_btn1_url' );
$blackgold_btn2_url = blackgold_mod( 'blackgold_404_btn2_url' );

if ( '' === trim( $blackgold_btn1_url ) ) {
	$blackgold_btn1_url = home_url( '/' );
}

if ( '' === trim( $blackgold_btn2_url ) ) {
	$blackgold_btn2_url = blackgold_index_url();
}

$blackgold_quick_links = [];

for ( $blackgold_i = 1; $blackgold_i <= 3; $blackgold_i++ ) {
	$blackgold_text = blackgold_mod( 'blackgold_404_link' . $blackgold_i . '_text' );
	$blackgold_url  = blackgold_mod( 'blackgold_404_link' . $blackgold_i . '_url' );

	if ( '' !== trim( $blackgold_text ) && '' !== trim( $blackgold_url ) ) {
		$blackgold_quick_links[] = [
			'text' => $blackgold_text,
			'url'  => $blackgold_url,
		];
	}
}

$blackgold_title        = blackgold_mod( 'blackgold_404_title' );
$blackgold_title_accent = blackgold_mod( 'blackgold_404_title_accent' );
$blackgold_eyebrow      = blackgold_mod( 'blackgold_404_eyebrow' );
$blackgold_heading      = blackgold_mod( 'blackgold_404_heading' );
$blackgold_prose        = blackgold_mod( 'blackgold_404_prose' );
?>

<main id="primary" class="mx-auto max-w-2xl px-6 py-20 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="mx-auto w-fit rounded-full border border-white/15 bg-white/5 px-4 py-1 font-mono text-xs text-accent">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-6 font-mono text-7xl font-extrabold text-white md:text-8xl">
		<?php echo esc_html( $blackgold_title ); ?><span class="text-accent"><?php echo esc_html( $blackgold_title_accent ); ?></span>
	</h1>

	<?php if ( '' !== trim( $blackgold_heading ) ) : ?>
		<h2 class="mt-4 text-2xl font-bold text-white">
			<?php echo esc_html( $blackgold_heading ); ?>
		</h2>
	<?php endif; ?>

	<?php if ( '' !== trim( $blackgold_prose ) ) : ?>
		<p class="mx-auto mt-3 max-w-md text-slate-400">
			<?php echo esc_html( $blackgold_prose ); ?>
		</p>
	<?php endif; ?>

	<div class="mx-auto mt-8 max-w-md">
		<?php get_search_form(); ?>
	</div>

	<div class="mt-8 flex flex-wrap justify-center gap-3">
		<?php
		blackgold_button(
			blackgold_mod( 'blackgold_404_btn1_text' ),
			$blackgold_btn1_url,
			'rounded-xl bg-white px-6 py-3 font-semibold text-ink hover:bg-accent'
		);

		blackgold_button(
			blackgold_mod( 'blackgold_404_btn2_text' ),
			$blackgold_btn2_url,
			'rounded-xl border border-white/15 px-6 py-3 hover:bg-white/5'
		);
		?>
	</div>

	<?php if ( ! empty( $blackgold_quick_links ) ) : ?>
		<nav
			class="mt-10 flex flex-wrap justify-center gap-6 font-mono text-xs text-meta"
			aria-label="<?php esc_attr_e( 'Suggested pages', 'wp-blackgold' ); ?>"
		>
			<?php foreach ( $blackgold_quick_links as $blackgold_link ) : ?>
				<a href="<?php echo esc_url( $blackgold_link['url'] ); ?>" class="hover:text-accent">
					<?php echo esc_html( $blackgold_link['text'] ); ?>
				</a>
			<?php endforeach; ?>
		</nav>
	<?php endif; ?>
</main>

<?php
get_footer();
