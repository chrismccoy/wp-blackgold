<?php
/**
 * The search form.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_form_id = wp_unique_id( 'blackgold-search-' );
?>

<form
	role="search"
	method="get"
	class="mt-6 flex gap-2"
	action="<?php echo esc_url( blackgold_search_action_url() ); ?>"
>
	<label class="sr-only" for="<?php echo esc_attr( $blackgold_form_id ); ?>">
		<?php echo esc_html_x( 'Search products', 'label for the search field', 'wp-blackgold' ); ?>
	</label>

	<input
		type="search"
		id="<?php echo esc_attr( $blackgold_form_id ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php echo esc_attr( blackgold_mod( 'blackgold_search_placeholder' ) ); ?>"
		class="w-full rounded-xl border border-white/15 bg-panel px-5 py-3 text-white placeholder:text-meta focus:border-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-ink"
	>

	<button
		type="submit"
		class="shrink-0 rounded-xl bg-accent px-6 py-3 font-semibold text-ink hover:bg-yellow-300"
	>
		<?php echo esc_html( blackgold_mod( 'blackgold_search_button' ) ); ?>
	</button>
</form>
