<?php
/**
 * The tag archive hero.
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;

$blackgold_term = get_queried_object();

if ( ! $blackgold_term instanceof WP_Term ) {
	return;
}

$blackgold_eyebrow = blackgold_mod( 'blackgold_tag_eyebrow' );
$blackgold_label   = blackgold_mod( 'blackgold_tag_label' );

$blackgold_prose = blackgold_tokens(
	blackgold_mod( 'blackgold_tag_prose' ),
	[
		'count' => number_format_i18n( (int) $wp_query->found_posts ),
		'tag'   => $blackgold_term->name,
	]
);

$blackgold_related       = blackgold_related_tags( $blackgold_term->term_id );
$blackgold_related_label = blackgold_mod( 'blackgold_tag_related_label' );
?>

<section class="mx-auto max-w-6xl px-6 pb-10 pt-16 text-center">
	<?php if ( '' !== trim( $blackgold_eyebrow ) ) : ?>
		<p class="font-mono text-xs uppercase tracking-widest text-meta">
			<?php echo esc_html( $blackgold_eyebrow ); ?>
		</p>
	<?php endif; ?>

	<h1 class="mt-2 text-4xl font-extrabold text-white md:text-5xl">
		<span class="text-accent">#</span><?php echo esc_html( $blackgold_term->name ); ?>
	</h1>

	<?php if ( '' !== trim( $blackgold_prose ) || ! empty( $blackgold_related ) ) : ?>
		<p class="mt-3 text-slate-400">
			<?php echo esc_html( $blackgold_prose ); ?>

			<?php if ( ! empty( $blackgold_related ) ) : ?>
				<?php if ( '' !== trim( $blackgold_related_label ) ) : ?>
					<?php echo ' ' . esc_html( $blackgold_related_label ) . ' '; ?>
				<?php endif; ?>

				<?php
				$blackgold_last = count( $blackgold_related ) - 1;

				foreach ( array_values( $blackgold_related ) as $blackgold_index => $blackgold_related_tag ) :
					?>
					<a
						href="<?php echo esc_url( get_tag_link( $blackgold_related_tag ) ); ?>"
						class="blackgold-inline-link"
					>#<?php echo esc_html( $blackgold_related_tag->name ); ?></a><?php echo $blackgold_index < $blackgold_last ? ', ' : ''; ?>
					<?php
				endforeach;
				?>
			<?php endif; ?>
		</p>
	<?php endif; ?>

	<?php blackgold_archive_meta_line( blackgold_mod( 'blackgold_tag_label' ), false ); ?>
</section>
