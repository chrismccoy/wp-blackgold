<?php
/**
 * REST API endpoints.
 */

defined( 'ABSPATH' ) || exit;

/**
 * REST namespace for this theme.
 */
const BLACKGOLD_REST_NAMESPACE = 'wp-blackgold/v1';

/**
 * Register the theme's REST routes.
 */
function blackgold_register_rest_routes() {
	register_rest_route(
		BLACKGOLD_REST_NAMESPACE,
		'/products',
		[
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'blackgold_rest_products',
			'permission_callback' => '__return_true',
			'args'                => [
				'category' => [
					'type'              => 'string',
					'default'           => '',
					'sanitize_callback' => 'sanitize_title',
				],
				'page'     => [
					'type'              => 'integer',
					'default'           => 1,
					'sanitize_callback' => 'absint',
					'validate_callback' => 'blackgold_rest_validate_page',
				],
			],
		]
	);

	register_rest_route(
		BLACKGOLD_REST_NAMESPACE,
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'blackgold_rest_contact',
			'permission_callback' => 'blackgold_rest_contact_permission',
			'args'                => [
				'name'    => [ 'type' => 'string' ],
				'email'   => [ 'type' => 'string' ],
				'type'    => [ 'type' => 'string' ],
				'budget'  => [ 'type' => 'string' ],
				'message' => [ 'type' => 'string' ],
				'website' => [ 'type' => 'string' ],
			],
		]
	);
}

/**
 * How long an edge may cache the product listing.
 */
function blackgold_rest_cache_max_age() {
	/**
	 * Filters how long the product listing may be cached by an edge.
	 */
	return (int) apply_filters( 'blackgold_rest_cache_max_age', 5 * MINUTE_IN_SECONDS );
}

/**
 * Reject a page number no interface could have produced.
 */
function blackgold_rest_validate_page( $value ) {
	$page = (int) $value;

	/**
	 * Filters the highest page the product endpoint will serve.
	 */
	$max = (int) apply_filters( 'blackgold_rest_max_page', 1000 );

	if ( $page < 1 || $page > $max ) {
		return new WP_Error(
			'blackgold_page_out_of_range',
			sprintf(
				__( 'Page must be between 1 and %d.', 'wp-blackgold' ),
				$max
			),
			[ 'status' => 400 ]
		);
	}

	return true;
}

/**
 * Return a page of product cards for the index filter.
 */
function blackgold_rest_products( $request ) {
	$category = (string) $request->get_param( 'category' );
	$page     = max( 1, (int) $request->get_param( 'page' ) );

	$args = [
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => (int) get_option( 'posts_per_page' ),
		'paged'          => $page,
	];

	if ( '' !== $category ) {
		$args['category_name'] = $category;
	}

	$query = new WP_Query( $args );

	if ( $query->max_num_pages > 0 && $page > $query->max_num_pages ) {
		wp_reset_postdata();

		$response = rest_ensure_response(
			[
				'html'       => '',
				'pagination' => '',
				'found'      => (int) $query->found_posts,
				'maxPages'   => (int) $query->max_num_pages,
				'category'   => $category,
			]
		);

		blackgold_rest_cache_headers( $response );

		return $response;
	}

	$html = '';

	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/content-card', null, [ 'meta_style' => 'home' ] );
		}
	} else {
		get_template_part( 'template-parts/content-none' );
	}

	$html = (string) ob_get_clean();

	$pagination = blackgold_get_pagination(
		$query,
		[
			'filter'    => $category,
			'is_search' => false,
			'search'    => '',
		]
	);

	$payload = [
		'html'       => $html,
		'pagination' => $pagination,
		'found'      => (int) $query->found_posts,
		'maxPages'   => (int) $query->max_num_pages,
	];

	wp_reset_postdata();

	$payload['category'] = $category;

	$response = rest_ensure_response( $payload );

	blackgold_rest_cache_headers( $response );

	return $response;
}

/**
 * Apply the caching headers for the product listing.
 */
function blackgold_rest_cache_headers( $response ) {
	$response->header( 'Cache-Control', blackgold_rest_cache_header() );
	$response->header( 'Vary', 'Cookie' );
}

/**
 * Build the Cache-Control value for the product listing.
 */
function blackgold_rest_cache_header() {
	if ( is_user_logged_in() ) {
		return 'private, no-store';
	}

	$max_age = blackgold_rest_cache_max_age();

	return $max_age > 0
		? sprintf( 'public, max-age=%d', $max_age )
		: 'no-store';
}

/**
 * Permission check for the contact endpoint.
 */
function blackgold_rest_contact_permission( $request ) {
	$nonce = $request->get_header( 'X-WP-Nonce' );

	if ( ! $nonce || ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
		return new WP_Error(
			'blackgold_invalid_nonce',
			__( 'Your session expired. Please reload the page and try again.', 'wp-blackgold' ),
			[ 'status' => 403 ]
		);
	}

	return true;
}

/**
 * Handle a contact form submission over REST.
 */
function blackgold_rest_contact( $request ) {
	$result = blackgold_process_contact(
		[
			'name'    => (string) $request->get_param( 'name' ),
			'email'   => (string) $request->get_param( 'email' ),
			'type'    => (string) $request->get_param( 'type' ),
			'budget'  => (string) $request->get_param( 'budget' ),
			'message' => (string) $request->get_param( 'message' ),
			'website' => (string) $request->get_param( 'website' ),
		]
	);

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return rest_ensure_response(
		[
			'sent'    => true,
			'message' => blackgold_mod( 'blackgold_contact_success' ),
		]
	);
}

/**
 * Validate, rate-limit and send a contact submission.
 */
function blackgold_process_contact( $data ) {
	if ( '' !== trim( $data['website'] ?? '' ) ) {
		return true;
	}

	$name    = sanitize_text_field( $data['name'] ?? '' );
	$email   = sanitize_email( $data['email'] ?? '' );
	$type    = sanitize_text_field( $data['type'] ?? '' );
	$budget  = sanitize_text_field( $data['budget'] ?? '' );
	$message = sanitize_textarea_field( $data['message'] ?? '' );

	$errors = [];

	if ( '' === $name ) {
		$errors['name'] = __( 'Please enter your name.', 'wp-blackgold' );
	}

	if ( '' === $email || ! is_email( $email ) ) {
		$errors['email'] = __( 'Please enter a valid email address.', 'wp-blackgold' );
	}

	if ( '' === $message ) {
		$errors['message'] = __( 'Please tell me what you are building.', 'wp-blackgold' );
	}

	if ( ! empty( $errors ) ) {
		return new WP_Error(
			'blackgold_invalid_submission',
			__( 'Please check the highlighted fields.', 'wp-blackgold' ),
			[
				'status' => 400,
				'fields' => $errors,
			]
		);
	}

	$throttle_key = blackgold_cache_key( 'contact_throttle', md5( blackgold_client_ip() ) );

	if ( false !== get_transient( $throttle_key ) ) {
		return new WP_Error(
			'blackgold_rate_limited',
			__( 'You just sent a message. Please wait a moment before sending another.', 'wp-blackgold' ),
			[ 'status' => 429 ]
		);
	}

	$recipient = blackgold_mod( 'blackgold_contact_email' );

	if ( ! is_email( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	$subject = sprintf(
		__( '[%1$s] New enquiry from %2$s', 'wp-blackgold' ),
		get_bloginfo( 'name' ),
		$name
	);

	$body_lines = [
		sprintf( /* translators: %s: sender name. */ __( 'Name: %s', 'wp-blackgold' ), $name ),
		sprintf( /* translators: %s: sender email address. */ __( 'Email: %s', 'wp-blackgold' ), $email ),
	];

	if ( '' !== $type ) {
		$body_lines[] = sprintf( __( 'Project type: %s', 'wp-blackgold' ), $type );
	}

	if ( '' !== $budget ) {
		$body_lines[] = sprintf( __( 'Budget: %s', 'wp-blackgold' ), $budget );
	}

	$body_lines[] = '';
	$body_lines[] = $message;

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $email ),
	];

	set_transient( $throttle_key, time(), MINUTE_IN_SECONDS );

	add_action( 'phpmailer_init', 'blackgold_limit_mail_timeout' );

	$sent = wp_mail( $recipient, $subject, implode( "\n", $body_lines ), $headers );

	remove_action( 'phpmailer_init', 'blackgold_limit_mail_timeout' );

	if ( ! $sent ) {
		return new WP_Error(
			'blackgold_mail_failed',
			blackgold_mod( 'blackgold_contact_error' ),
			[ 'status' => 500 ]
		);
	}

	return true;
}

/**
 * Cap how long an outbound SMTP connection may block the request.
 */
function blackgold_limit_mail_timeout( $phpmailer ) {
	/**
	 * Filters the outbound mail timeout for contact form submissions.
	 */
	$timeout = (int) apply_filters( 'blackgold_mail_timeout', 10 );

	$phpmailer->Timeout = $timeout;

	if ( property_exists( $phpmailer, 'Timelimit' ) ) {
		$phpmailer->Timelimit = $timeout;
	}
}

/**
 * Get the client IP address for rate limiting.
 */
function blackgold_client_ip() {
	if ( empty( $_SERVER['REMOTE_ADDR'] ) ) {
		return '';
	}

	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

	return (string) filter_var( $ip, FILTER_VALIDATE_IP );
}

/**
 * Handle a contact submission posted without JavaScript.
 */
function blackgold_handle_contact_post() {
	$redirect = isset( $_POST['blackgold_redirect'] )
		? esc_url_raw( wp_unslash( $_POST['blackgold_redirect'] ) )
		: home_url( '/' );

	if ( ! isset( $_POST['blackgold_contact_nonce'] ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['blackgold_contact_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'blackgold_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'contact', 'error', $redirect ) );
		exit;
	}

	$result = blackgold_process_contact(
		[
			'name'    => isset( $_POST['name'] ) ? wp_unslash( $_POST['name'] ) : '',
			'email'   => isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '',
			'type'    => isset( $_POST['type'] ) ? wp_unslash( $_POST['type'] ) : '',
			'budget'  => isset( $_POST['budget'] ) ? wp_unslash( $_POST['budget'] ) : '',
			'message' => isset( $_POST['message'] ) ? wp_unslash( $_POST['message'] ) : '',
			'website' => isset( $_POST['website'] ) ? wp_unslash( $_POST['website'] ) : '',
		]
	);

	$status = is_wp_error( $result ) ? 'error' : 'sent';

	wp_safe_redirect( add_query_arg( 'contact', $status, $redirect ) . '#contact-form' );
	exit;
}
