<?php
/**
 * The two-up highlight and stack cards.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_has_why   = '' !== trim( blackgold_meta( 'why_title' ) );
$blackgold_tags      = get_the_tags();
$blackgold_has_stack = '' !== trim( blackgold_meta( 'stack_title' ) )
	|| ( ! empty( $blackgold_tags ) && ! is_wp_error( $blackgold_tags ) );

if ( ! $blackgold_has_why && ! $blackgold_has_stack ) {
	return;
}
?>

<section class="grid gap-6 pb-6 md:grid-cols-2">
	<?php
	if ( $blackgold_has_why ) {
		get_template_part( 'template-parts/single-why' );
	}

	if ( $blackgold_has_stack ) {
		get_template_part( 'template-parts/single-stack' );
	}
	?>
</section>
