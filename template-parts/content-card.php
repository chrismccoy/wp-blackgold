<?php
/**
 * A product card.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	$args ?? [],
	[
		'meta_style' => 'home',
		'first'      => false,
	]
);

$blackgold_style      = (string) $args['meta_style'];
$blackgold_first      = (bool) $args['first'];
$blackgold_is_index   = ( 'home' === $blackgold_style );
$blackgold_categories = get_the_category();

$blackgold_highlighted = ( $blackgold_is_index && is_sticky() ) || ( 'search' === $blackgold_style && $blackgold_first );

$blackgold_classes = $blackgold_highlighted
	? 'blackgold-card rounded-2xl border border-accent/40 bg-panel p-6'
	: 'blackgold-card rounded-2xl border border-white/10 bg-panel p-6 hover:border-accent/60';

$blackgold_cat_slug = ! empty( $blackgold_categories ) ? $blackgold_categories[0]->slug : '';
?>

<article
	<?php post_class( $blackgold_classes ); ?>
	<?php if ( '' !== $blackgold_cat_slug ) : ?>
		data-cat="<?php echo esc_attr( $blackgold_cat_slug ); ?>"
	<?php endif; ?>
>
	<?php blackgold_card_meta( $blackgold_style, $blackgold_first ); ?>

	<h3 class="text-xl font-bold text-white">
		<a href="<?php the_permalink(); ?>" class="hover:text-accent">
			<?php the_title(); ?>
		</a>
	</h3>

	<?php if ( 'search' === $blackgold_style ) : ?>
		<?php blackgold_highlighted_excerpt(); ?>
	<?php else : ?>
		<p class="mt-2 text-sm text-slate-400"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
	<?php endif; ?>

	<?php if ( $blackgold_is_index ) : ?>

		<?php if ( ! empty( $blackgold_categories ) ) : ?>
			<div class="mt-4 flex flex-wrap gap-2 text-xs">
				<?php foreach ( array_slice( $blackgold_categories, 0, 2 ) as $blackgold_category ) : ?>
					<a
						href="<?php echo esc_url( get_category_link( $blackgold_category->term_id ) ); ?>"
						class="rounded bg-white/10 px-2 py-1 hover:bg-white/20"
					><?php echo esc_html( $blackgold_category->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php
		$blackgold_demo_url   = blackgold_meta( 'live_demo_url' );
		$blackgold_demo_label = blackgold_meta( 'live_demo_label' );
		$blackgold_alt_url    = blackgold_meta( 'github_url' );
		$blackgold_alt_label  = blackgold_meta( 'github_label' );

		$blackgold_has_links = ( '' !== trim( $blackgold_demo_url ) && '' !== trim( $blackgold_demo_label ) )
			|| ( '' !== trim( $blackgold_alt_url ) && '' !== trim( $blackgold_alt_label ) );
		?>

		<?php if ( $blackgold_has_links ) : ?>
			<div class="mt-6 flex flex-wrap gap-3 text-sm font-semibold">
				<?php
				blackgold_button(
					$blackgold_demo_label,
					$blackgold_demo_url,
					'text-accent hover:underline',
					sprintf( __( '%1$s for %2$s', 'wp-blackgold' ), $blackgold_demo_label, get_the_title() )
				);

				blackgold_button(
					$blackgold_alt_label,
					$blackgold_alt_url,
					'text-slate-300 hover:text-accent',
					sprintf( __( '%1$s for %2$s', 'wp-blackgold' ), $blackgold_alt_label, get_the_title() )
				);
				?>
			</div>
		<?php else : ?>
			<?php blackgold_card_link(); ?>
		<?php endif; ?>

	<?php else : ?>
		<?php blackgold_card_link(); ?>
	<?php endif; ?>
</article>
