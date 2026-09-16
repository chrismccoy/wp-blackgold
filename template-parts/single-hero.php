<?php
/**
 * The single product hero.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_eyebrow = blackgold_meta( 'eyebrow' );
$blackgold_install = blackgold_meta( 'install_command' );
$blackgold_stars   = blackgold_meta( 'stars' );
$blackgold_stars_url = blackgold_meta( 'stars_url' );
$blackgold_alt_url   = blackgold_meta( 'github_url' );
$blackgold_alt_label = blackgold_meta( 'github_label' );

$blackgold_has_chips = '' !== trim( $blackgold_install )
	|| ( '' !== trim( $blackgold_stars ) && '' !== trim( $blackgold_stars_url ) )
	|| ( '' !== trim( $blackgold_alt_label ) && '' !== trim( $blackgold_alt_url ) );
?>

<section class="grid items-center gap-10 py-16 md:grid-cols-2">
	<div>
		<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
			<p class="w-fit rounded-full border border-white/15 bg-white/5 px-3 py-1 font-mono text-xs text-accent">
				<?php echo esc_html( $blackgold_eyebrow ); ?>
			</p>
		<?php endif; ?>

		<h1 class="mt-4 text-4xl font-extrabold text-white md:text-5xl">
			<?php the_title(); ?>
		</h1>

		<?php if ( has_excerpt() || '' !== trim( get_the_excerpt() ) ) : ?>
			<p class="mt-4 text-slate-400">
				<?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?>
			</p>
		<?php endif; ?>

		<div class="mt-6 flex flex-wrap gap-3">
			<?php
			blackgold_button(
				blackgold_meta( 'live_demo_label' ),
				blackgold_meta( 'live_demo_url' ),
				'rounded-xl bg-accent px-6 py-3 font-semibold text-ink hover:bg-yellow-300'
			);

			blackgold_button(
				blackgold_meta( 'downloads_label' ),
				blackgold_meta( 'downloads_url' ),
				'rounded-xl border border-white/15 px-6 py-3 font-semibold hover:bg-white/5'
			);
			?>
		</div>

		<?php if ( $blackgold_has_chips ) : ?>
			<div class="mt-6 flex flex-wrap gap-2 font-mono text-xs">
				<?php if ( '' !== trim( $blackgold_install ) ) : ?>
					<button
						type="button"
						class="blackgold-copy blackgold-tap rounded-lg border border-white/15 bg-panel px-4 py-2 hover:border-accent/60"
						data-copy="<?php echo esc_attr( $blackgold_install ); ?>"
					>
						<span class="blackgold-copy__label"><?php echo esc_html( $blackgold_install ); ?></span>
						<span aria-hidden="true">&#9187;</span>
					</button>
				<?php endif; ?>

				<?php
				blackgold_button(
					$blackgold_stars,
					$blackgold_stars_url,
					'blackgold-tap rounded-lg border border-white/15 px-4 py-2 hover:border-accent/60'
				);

				blackgold_button(
					$blackgold_alt_label,
					$blackgold_alt_url,
					'blackgold-tap rounded-lg border border-white/15 px-4 py-2 hover:border-accent/60',
					/* translators: 1: link label, 2: product name. */
					sprintf( __( '%1$s for %2$s', 'wp-blackgold' ), $blackgold_alt_label, get_the_title() )
				);
				?>
			</div>
		<?php endif; ?>

		<?php blackgold_stat_row( blackgold_meta( 'hero_stats' ), 'mt-4 flex flex-wrap gap-6 font-mono text-xs text-meta' ); ?>
	</div>

	<?php get_template_part( 'template-parts/chrome-window' ); ?>
</section>
