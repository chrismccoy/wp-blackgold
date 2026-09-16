<?php
/**
 * Template Name: Downloads
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	get_template_part( 'template-parts/hero-downloads' );

	$blackgold_downloads = new WP_Query( blackgold_download_query_args() );

	$blackgold_downloads->posts = blackgold_sort_downloads( $blackgold_downloads->posts );

	$blackgold_ids = wp_list_pluck( $blackgold_downloads->posts, 'ID' );

	$blackgold_shown = count( $blackgold_ids );

	$blackgold_truncated = ( $blackgold_shown >= blackgold_download_limit() );
	$blackgold_total     = $blackgold_truncated ? blackgold_download_total() : $blackgold_shown;
	$blackgold_truncated = $blackgold_total > $blackgold_shown;

	$blackgold_terms        = blackgold_download_categories( $blackgold_ids );
	$blackgold_grid_heading = blackgold_meta( 'dl_page_grid_heading' );
	?>

	<main id="primary" class="mx-auto max-w-6xl px-6 pb-20">
		<?php if ( ! empty( $blackgold_ids ) ) : ?>
			<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
				<?php if ( '' !== trim( $blackgold_grid_heading ) ) : ?>
					<h2 class="text-2xl font-bold text-white">
						<?php echo esc_html( $blackgold_grid_heading ); ?>
					</h2>
				<?php endif; ?>

				<?php if ( ! empty( $blackgold_terms ) ) : ?>
					<div
						id="blackgold-download-filters"
						class="flex flex-wrap gap-2 text-sm"
						role="group"
						aria-label="<?php esc_attr_e( 'Filter downloads by category', 'wp-blackgold' ); ?>"
					>
						<button
							type="button"
							class="blackgold-download-filter blackgold-tap rounded-full bg-accent px-4 py-1.5 font-semibold text-ink"
							data-filter=""
							aria-pressed="true"
						>
							<?php echo esc_html( blackgold_mod( 'blackgold_filter_all_label' ) ); ?>
						</button>

						<?php foreach ( $blackgold_terms as $blackgold_term ) : ?>
							<button
								type="button"
								class="blackgold-download-filter blackgold-tap rounded-full bg-white/10 px-4 py-1.5 hover:bg-white/20"
								data-filter="<?php echo esc_attr( $blackgold_term->slug ); ?>"
								aria-pressed="false"
							>
								<?php echo esc_html( $blackgold_term->name ); ?>
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div id="blackgold-download-grid" class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
				<?php
				while ( $blackgold_downloads->have_posts() ) :
					$blackgold_downloads->the_post();

					get_template_part( 'template-parts/download-card' );
				endwhile;

				wp_reset_postdata();
				?>
			</div>

			<p id="blackgold-download-empty" class="mt-10 text-center text-slate-400" hidden></p>

			<?php if ( $blackgold_truncated ) : ?>
				<p class="mt-8 text-center font-mono text-xs text-meta">
					<?php
					printf(
						/* translators: 1: number of files shown, 2: total number available. */
						esc_html__( 'Showing %1$s of %2$s files.', 'wp-blackgold' ),
						esc_html( number_format_i18n( $blackgold_shown ) ),
						esc_html( number_format_i18n( $blackgold_total ) )
					);
					?>
				</p>
			<?php endif; ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content-none' ); ?>
		<?php endif; ?>

		<?php
		get_template_part( 'template-parts/downloads-archive-table' );

		if ( '' !== trim( get_the_content() ) ) :
			?>
			<div class="blackgold-prose mt-10 rounded-2xl border border-white/10 bg-panel p-8 md:p-10">
				<?php the_content(); ?>
			</div>
			<?php
		endif;

		$blackgold_verify1 = blackgold_meta( 'dl_verify_line1' );
		$blackgold_verify2 = blackgold_meta( 'dl_verify_line2' );

		if ( '' !== trim( $blackgold_verify1 ) || '' !== trim( $blackgold_verify2 ) ) :
			?>
			<div class="mt-10 rounded-2xl border border-white/10 bg-panel p-6 font-mono text-xs text-meta">
				<p class="flex flex-wrap items-center justify-between gap-2">
					<span><?php echo esc_html( $blackgold_verify1 ); ?></span>

					<?php
					blackgold_button(
						blackgold_meta( 'dl_verify_link_text' ),
						blackgold_meta( 'dl_verify_link_url' ),
						'text-accent hover:underline'
					);
					?>
				</p>

				<?php if ( '' !== trim( $blackgold_verify2 ) ) : ?>
					<p class="mt-2 break-all text-slate-400"><?php echo esc_html( $blackgold_verify2 ); ?></p>
				<?php endif; ?>
			</div>
			<?php
		endif;
		?>
	</main>

	<?php
endwhile;

get_footer();
