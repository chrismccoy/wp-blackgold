<?php
/**
 * Meta box saving
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitize a single value according to its declared field type.
 */
function blackgold_sanitize_meta_value( $value, $type ) {
	$value = is_scalar( $value ) ? (string) $value : '';

	switch ( $type ) {
		case 'url':
			return esc_url_raw( trim( $value ) );

		case 'email':
			return sanitize_email( $value );

		case 'textarea':
			return sanitize_textarea_field( $value );

		case 'text':
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Sanitize the rows of a repeatable field.
 */
function blackgold_sanitize_repeater( $rows, $subfields ) {
	if ( ! is_array( $rows ) ) {
		return [];
	}

	$clean = [];

	foreach ( $rows as $index => $row ) {
		if ( '__index__' === (string) $index || ! is_array( $row ) ) {
			continue;
		}

		$entry    = [];
		$has_data = false;

		foreach ( $subfields as $sub_key => $sub ) {
			$raw   = $row[ $sub_key ] ?? '';
			$value = blackgold_sanitize_meta_value( $raw, $sub['type'] ?? 'text' );

			$entry[ $sub_key ] = $value;

			if ( '' !== $value ) {
				$has_data = true;
			}
		}

		if ( $has_data ) {
			$clean[] = $entry;
		}
	}

	return $clean;
}

/**
 * Save meta box values.
 */
function blackgold_save_meta_boxes( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['blackgold_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['blackgold_meta_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'blackgold_save_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( ! in_array( $post->post_type, [ 'post', 'page' ], true ) ) {
		return;
	}

	$submitted = isset( $_POST['blackgold_meta'] ) && is_array( $_POST['blackgold_meta'] )
		? wp_unslash( $_POST['blackgold_meta'] )
		: [];

	$rendered = isset( $_POST['blackgold_boxes'] ) && is_array( $_POST['blackgold_boxes'] )
		? array_map( 'sanitize_key', wp_unslash( $_POST['blackgold_boxes'] ) )
		: [];

	if ( empty( $rendered ) ) {
		return;
	}

	$schema = blackgold_meta_box_schema();
	$fields = [];

	foreach ( $rendered as $box_id ) {
		if ( ! isset( $schema[ $box_id ] ) ) {
			continue;
		}

		foreach ( $schema[ $box_id ]['fields'] as $key => $field ) {
			$fields[ $key ] = $field;
		}
	}

	foreach ( $fields as $key => $field ) {
		$meta_key = '_blackgold_' . $key;
		$type     = $field['type'] ?? 'text';

		if ( 'repeater' === $type ) {
			$value = blackgold_sanitize_repeater( $submitted[ $key ] ?? [], $field['subfields'] ?? [] );

			if ( empty( $value ) ) {
				blackgold_delete_meta_if_present( $post_id, $meta_key );

				continue;
			}

			update_post_meta( $post_id, $meta_key, $value );

			continue;
		}

		$value = blackgold_sanitize_meta_value( $submitted[ $key ] ?? '', $type );

		if ( '' === $value ) {
			blackgold_delete_meta_if_present( $post_id, $meta_key );

			continue;
		}

		update_post_meta( $post_id, $meta_key, $value );
	}
}

/**
 * Delete a meta key only when it actually exists.
 */
function blackgold_delete_meta_if_present( $post_id, $meta_key ) {
	if ( metadata_exists( 'post', $post_id, $meta_key ) ) {
		delete_post_meta( $post_id, $meta_key );
	}
}
