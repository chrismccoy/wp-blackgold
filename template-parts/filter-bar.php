<?php
/**
 * The product index filter pills.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_terms = blackgold_filter_categories();

if ( empty( $blackgold_terms ) ) {
	return;
}

$blackgold_active    = blackgold_active_filter();
$blackgold_all_label = blackgold_mod( 'blackgold_filter_all_label' );

$blackgold_on  = 'blackgold-filter blackgold-tap rounded-full bg-accent px-4 py-1.5 font-semibold text-ink';
$blackgold_off = 'blackgold-filter blackgold-tap rounded-full bg-white/10 px-4 py-1.5 hover:bg-white/20';
?>

<div
	id="blackgold-filters"
	class="flex flex-wrap gap-2 text-sm"
	role="group"
	aria-label="<?php esc_attr_e( 'Filter products by category', 'wp-blackgold' ); ?>"
>
	<a
		href="<?php echo esc_url( blackgold_filter_url() ); ?>"
		class="<?php echo esc_attr( '' === $blackgold_active ? $blackgold_on : $blackgold_off ); ?>"
		data-filter=""
		aria-pressed="<?php echo esc_attr( '' === $blackgold_active ? 'true' : 'false' ); ?>"
	>
		<?php echo esc_html( $blackgold_all_label ); ?>
	</a>

	<?php foreach ( $blackgold_terms as $blackgold_term ) : ?>
		<?php $blackgold_is_active = ( $blackgold_active === $blackgold_term->slug ); ?>
		<a
			href="<?php echo esc_url( blackgold_filter_url( $blackgold_term->slug ) ); ?>"
			class="<?php echo esc_attr( $blackgold_is_active ? $blackgold_on : $blackgold_off ); ?>"
			data-filter="<?php echo esc_attr( $blackgold_term->slug ); ?>"
			aria-pressed="<?php echo esc_attr( $blackgold_is_active ? 'true' : 'false' ); ?>"
		>
			<?php echo esc_html( $blackgold_term->name ); ?>
		</a>
	<?php endforeach; ?>
</div>
