<?php
/**
 * Demo importer admin screen.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the Tools screen.
 */
function blackgold_demo_admin_menu() {
	add_management_page(
		__( 'Black Gold Demo Content', 'wp-blackgold' ),
		__( 'Black Gold Demo', 'wp-blackgold' ),
		'manage_options',
		'blackgold-demo',
		'blackgold_demo_render_admin_page'
	);
}

/**
 * Handle a form submission from the Tools screen.
 */
function blackgold_demo_handle_admin_post() {
	if ( ! isset( $_POST['blackgold_demo_action'] ) ) {
		return;
	}

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage demo content.', 'wp-blackgold' ) );
	}

	check_admin_referer( 'blackgold_demo', 'blackgold_demo_nonce' );

	$action = sanitize_key( wp_unslash( $_POST['blackgold_demo_action'] ) );

	if ( 'reset' === $action ) {
		$log = blackgold_demo_reset();

		if ( empty( $log ) ) {
			$log[] = __( 'Nothing to remove — no demo content was recorded.', 'wp-blackgold' );
		}
	} else {
		$log = blackgold_demo_import(
			[
				'images'    => ! empty( $_POST['blackgold_demo_images'] ),
				'reset'     => true,
				'customize' => ! empty( $_POST['blackgold_demo_customize'] ),
			]
		);
	}

	set_transient( 'blackgold_demo_log', $log, 5 * MINUTE_IN_SECONDS );

	wp_safe_redirect( admin_url( 'tools.php?page=blackgold-demo&done=1' ) );
	exit;
}

/**
 * Render the Tools screen.
 */
function blackgold_demo_render_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$state = blackgold_demo_state();
	$log   = get_transient( 'blackgold_demo_log' );

	if ( $log ) {
		delete_transient( 'blackgold_demo_log' );
	}

	$has_content = ! empty( $state['posts'] ) || ! empty( $state['pages'] );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Black Gold Demo Content', 'wp-blackgold' ); ?></h1>

		<p class="description blackgold-demo__intro">
			<?php
			esc_html_e(
				'Populates this site with a complete fictional catalogue so every part of the theme has something to show: 35 products with all meta boxes filled in, generated preview images, categories and tags, an About page, a Contact page, a Downloads page, a primary menu, and every Customizer setting.',
				'wp-blackgold'
			);
			?>
		</p>

		<?php if ( is_array( $log ) && ! empty( $log ) ) : ?>
			<div class="notice notice-success">
				<?php foreach ( $log as $line ) : ?>
					<p><?php echo esc_html( $line ); ?></p>
				<?php endforeach; ?>
				<p>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'View the site →', 'wp-blackgold' ); ?></a>
				</p>
			</div>
		<?php endif; ?>

		<?php if ( $has_content ) : ?>
			<div class="notice notice-info inline">
				<p>
					<?php
					printf(
						esc_html__( 'Demo content is currently installed: %1$d products and %2$d pages, imported %3$s. Running the import again replaces it.', 'wp-blackgold' ),
						count( $state['posts'] ),
						count( $state['pages'] ),
						esc_html( $state['imported_at'] )
					);
					?>
				</p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'What this changes', 'wp-blackgold' ); ?></h2>
		<ul class="ul-disc blackgold-demo__list">
			<li><?php esc_html_e( 'Creates 35 posts, 3 pages, 5 categories and a navigation menu.', 'wp-blackgold' ); ?></li>
			<li><?php esc_html_e( 'Overwrites every Black Gold Customizer setting, the site title and the tagline.', 'wp-blackgold' ); ?></li>
			<li><?php esc_html_e( 'Sets posts per page to 6 and switches permalinks to post name if they are still plain.', 'wp-blackgold' ); ?></li>
			<li><?php esc_html_e( 'Existing posts, pages and media are never touched — only content this importer created is removed on reset.', 'wp-blackgold' ); ?></li>
		</ul>

		<form method="post" action="">
			<?php wp_nonce_field( 'blackgold_demo', 'blackgold_demo_nonce' ); ?>

			<table class="form-table" role="presentation">
				<tbody>
					<tr>
						<th scope="row"><?php esc_html_e( 'Options', 'wp-blackgold' ); ?></th>
						<td>
							<fieldset>
								<label>
									<input type="checkbox" name="blackgold_demo_images" value="1" checked>
									<?php esc_html_e( 'Generate preview images', 'wp-blackgold' ); ?>
								</label>
								<p class="description">
									<?php esc_html_e( 'Draws a branded 800×450 graphic for each product with GD. Adds about a minute to the import.', 'wp-blackgold' ); ?>
								</p>
								<br>
								<label>
									<input type="checkbox" name="blackgold_demo_customize" value="1" checked>
									<?php esc_html_e( 'Write Customizer settings', 'wp-blackgold' ); ?>
								</label>
								<p class="description">
									<?php esc_html_e( 'Uncheck to keep your own copy and import only the content.', 'wp-blackgold' ); ?>
								</p>
							</fieldset>
						</td>
					</tr>
				</tbody>
			</table>

			<p class="submit">
				<button
					type="submit"
					name="blackgold_demo_action"
					value="import"
					class="button button-primary"
					onclick="return confirm(<?php echo esc_js( wp_json_encode( __( 'Import demo content? This replaces any previous demo import and overwrites your Customizer settings.', 'wp-blackgold' ) ) ); ?>);"
				>
					<?php esc_html_e( 'Import demo content', 'wp-blackgold' ); ?>
				</button>

				<?php if ( $has_content ) : ?>
					<button
						type="submit"
						name="blackgold_demo_action"
						value="reset"
						class="button button-secondary"
						onclick="return confirm(<?php echo esc_js( wp_json_encode( __( 'Permanently delete all demo content created by this importer?', 'wp-blackgold' ) ) ); ?>);"
					>
						<?php esc_html_e( 'Remove demo content', 'wp-blackgold' ); ?>
					</button>
				<?php endif; ?>
			</p>
		</form>

		<h2><?php esc_html_e( 'From the command line', 'wp-blackgold' ); ?></h2>
		<p><?php esc_html_e( 'The same import runs under WP-CLI:', 'wp-blackgold' ); ?></p>
		<pre class="blackgold-demo__cli"><code>wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php
wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php --no-images
wp eval-file wp-content/themes/wp-blackgold/bin/import-demo.php reset</code></pre>
	</div>
	<?php
}
