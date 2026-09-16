<?php
/**
 * Meta box registration and rendering.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register every meta box for the current screen.
 */
function blackgold_register_meta_boxes() {
	foreach ( blackgold_meta_box_schema() as $box_id => $box ) {
		add_meta_box(
			$box_id,
			$box['title'],
			'blackgold_render_meta_box',
			$box['screen'],
			$box['context'],
			$box['priority'],
			[ 'box_id' => $box_id ]
		);
	}
}

/**
 * Render a meta box.
 */
function blackgold_render_meta_box( $post, $meta_box ) {
	$box_id = $meta_box['args']['box_id'] ?? '';
	$schema = blackgold_meta_box_schema();

	if ( '' === $box_id || ! isset( $schema[ $box_id ] ) ) {
		return;
	}

	$box      = $schema[ $box_id ];
	$template = $box['template'] ?? '';

	wp_nonce_field( 'blackgold_save_meta', 'blackgold_meta_nonce' );

	printf(
		'<input type="hidden" name="blackgold_boxes[]" value="%s">',
		esc_attr( $box_id )
	);

	printf(
		'<div class="blackgold-meta"%s>',
		'' !== $template ? ' data-template="' . esc_attr( $template ) . '"' : ''
	);

	if ( ! empty( $box['description'] ) ) {
		printf(
			'<p class="blackgold-meta__intro description">%s</p>',
			esc_html( $box['description'] )
		);
	}

	foreach ( $box['fields'] as $key => $field ) {
		if ( 'repeater' === ( $field['type'] ?? 'text' ) ) {
			blackgold_render_repeater( $key, $field, $post->ID );

			continue;
		}

		blackgold_render_field( $key, $field, $post->ID );
	}

	echo '</div>';
}

/**
 * Render a single scalar field row.
 */
function blackgold_render_field( $key, $field, $post_id ) {
	$type  = $field['type'] ?? 'text';
	$name  = 'blackgold_meta[' . $key . ']';
	$id    = 'blackgold-field-' . $key;
	$value = blackgold_meta( $key, $post_id );

	echo '<div class="blackgold-meta__row">';

	printf(
		'<label class="blackgold-meta__label" for="%1$s">%2$s</label>',
		esc_attr( $id ),
		esc_html( $field['label'] )
	);

	echo '<div class="blackgold-meta__control">';

	blackgold_render_input( $type, $name, $id, $value, $field );

	if ( ! empty( $field['description'] ) ) {
		printf(
			'<p class="description">%s</p>',
			esc_html( $field['description'] )
		);
	}

	echo '</div></div>';
}

/**
 * Render the input element for a field.
 */
function blackgold_render_input( $type, $name, $id, $value, $field ) {
	$placeholder = $field['placeholder'] ?? '';
	$classes     = 'narrow' === ( $field['width'] ?? '' ) ? 'regular-text blackgold-meta__input--narrow' : 'large-text';

	$disabled = ! empty( $field['disabled'] ) ? ' disabled' : '';

	if ( 'textarea' === $type ) {
		printf(
			'<textarea class="large-text" rows="3" id="%1$s" name="%2$s" placeholder="%3$s"%5$s>%4$s</textarea>',
			esc_attr( $id ),
			esc_attr( $name ),
			esc_attr( $placeholder ),
			esc_textarea( $value ),
			$disabled
		);

		return;
	}

	$input_type = 'text';

	if ( 'url' === $type ) {
		$input_type = 'url';
	} elseif ( 'email' === $type ) {
		$input_type = 'email';
	}

	printf(
		'<input type="%1$s" class="%2$s" id="%3$s" name="%4$s" value="%5$s" placeholder="%6$s"%7$s>',
		esc_attr( $input_type ),
		esc_attr( $classes ),
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $value ),
		esc_attr( $placeholder ),
		$disabled
	);
}

/**
 * Render a repeatable field group.
 */
function blackgold_render_repeater( $key, $field, $post_id ) {
	$rows      = blackgold_repeater( $key, $post_id );
	$subfields = $field['subfields'] ?? [];
	$add_label = $field['add_label'] ?? __( 'Add row', 'wp-blackgold' );
	$row_label = $field['row_label'] ?? __( 'Row', 'wp-blackgold' );

	printf(
		'<div class="blackgold-repeater" data-key="%1$s" data-row-label="%2$s">',
		esc_attr( $key ),
		esc_attr( $row_label )
	);

	printf(
		'<div class="blackgold-repeater__header"><span class="blackgold-meta__label">%1$s</span></div>',
		esc_html( $field['label'] )
	);

	echo '<div class="blackgold-repeater__rows">';

	foreach ( $rows as $index => $row ) {
		blackgold_render_repeater_row( $key, $subfields, $row, (int) $index, $row_label, false );
	}

	echo '</div>';

	echo '<div class="blackgold-repeater__template" hidden>';
	blackgold_render_repeater_row( $key, $subfields, [], 0, $row_label, true );
	echo '</div>';

	printf(
		'<div class="blackgold-repeater__actions"><button type="button" class="button button-primary blackgold-repeater__add">%s</button></div>',
		esc_html( $add_label )
	);

	echo '</div>';
}

/**
 * Render one repeater row.
 */
function blackgold_render_repeater_row( $key, $subfields, $row, $index, $row_label, $is_template ) {
	$token = $is_template ? '__index__' : (string) $index;

	echo '<div class="blackgold-repeater__row">';

	printf(
		'<div class="blackgold-repeater__handle" aria-hidden="true" title="%1$s"><span class="dashicons dashicons-menu"></span><span class="blackgold-repeater__number">%2$s</span></div>',
		esc_attr__( 'Drag to reorder', 'wp-blackgold' ),
		esc_html( $is_template ? '' : (string) ( $index + 1 ) )
	);

	echo '<div class="blackgold-repeater__fields">';

	foreach ( $subfields as $sub_key => $sub ) {
		$name  = 'blackgold_meta[' . $key . '][' . $token . '][' . $sub_key . ']';
		$id    = 'blackgold-field-' . $key . '-' . $token . '-' . $sub_key;
		$value = isset( $row[ $sub_key ] ) ? (string) $row[ $sub_key ] : '';

		printf(
			'<div class="blackgold-repeater__field%s">',
			'narrow' === ( $sub['width'] ?? '' ) ? ' blackgold-repeater__field--narrow' : ''
		);

		printf(
			'<label class="blackgold-meta__label" for="%1$s">%2$s</label>',
			esc_attr( $id ),
			esc_html( $sub['label'] )
		);

		if ( $is_template ) {
			$sub['disabled'] = true;
		}

		blackgold_render_input( $sub['type'] ?? 'text', $name, $id, $value, $sub );

		if ( ! empty( $sub['description'] ) ) {
			printf( '<p class="description">%s</p>', esc_html( $sub['description'] ) );
		}

		echo '</div>';
	}

	echo '</div>';

	printf(
		'<button type="button" class="button-link blackgold-repeater__remove" aria-label="%1$s"><span class="dashicons dashicons-no-alt"></span></button>',
		esc_attr( sprintf( __( 'Remove this %s', 'wp-blackgold' ), $row_label ) )
	);

	echo '</div>';
}
