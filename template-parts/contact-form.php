<?php
/**
 * The contact form.
 */

defined( 'ABSPATH' ) || exit;

$blackgold_input_class = 'w-full rounded-xl border border-white/15 bg-ink px-4 py-3 text-white placeholder:text-meta focus:border-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 focus-visible:ring-offset-panel';
$blackgold_label_class = 'mb-2 block font-mono text-xs text-slate-400';

$blackgold_submit = blackgold_meta( 'contact_submit_label' );
$blackgold_note   = blackgold_meta( 'contact_note' );

if ( '' === trim( $blackgold_submit ) ) {
	$blackgold_submit = __( 'Send message', 'wp-blackgold' );
}

$blackgold_status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : '';

$blackgold_project_types = [
	__( 'Custom JS library', 'wp-blackgold' ),
	__( 'Dashboard / app', 'wp-blackgold' ),
	__( 'Design system', 'wp-blackgold' ),
	__( 'Other', 'wp-blackgold' ),
];

$blackgold_budgets = [
	__( '$1k – $2k', 'wp-blackgold' ),
	__( '$2k – $5k', 'wp-blackgold' ),
	__( '$5k+', 'wp-blackgold' ),
];
?>

<form
	id="contact-form"
	class="blackgold-contact-form rounded-2xl border border-white/10 bg-panel p-8 md:col-span-3"
	action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
	method="post"
	novalidate
>
	<input type="hidden" name="action" value="blackgold_contact">
	<input type="hidden" name="blackgold_redirect" value="<?php echo esc_url( get_permalink() ); ?>">
	<?php wp_nonce_field( 'blackgold_contact', 'blackgold_contact_nonce' ); ?>

	<div
		class="blackgold-contact-form__status mb-5 rounded-xl px-4 py-3 text-sm<?php echo '' === $blackgold_status ? ' hidden' : ''; ?><?php echo 'sent' === $blackgold_status ? ' border border-accent/40 bg-accent/10 text-accent' : ''; ?><?php echo 'error' === $blackgold_status ? ' border border-red-400/40 bg-red-400/10 text-red-200' : ''; ?>"
		role="alert"
		aria-live="polite"
	>
		<?php
		if ( 'sent' === $blackgold_status ) {
			echo esc_html( blackgold_mod( 'blackgold_contact_success' ) );
		} elseif ( 'error' === $blackgold_status ) {
			echo esc_html( blackgold_mod( 'blackgold_contact_error' ) );
		}
		?>
	</div>

	<div class="grid gap-5 sm:grid-cols-2">
		<div>
			<label for="blackgold-contact-name" class="<?php echo esc_attr( $blackgold_label_class ); ?>">
				<?php esc_html_e( 'name *', 'wp-blackgold' ); ?>
			</label>
			<input
				type="text"
				id="blackgold-contact-name"
				name="name"
				required
				aria-required="true"
				autocomplete="name"
				placeholder="<?php esc_attr_e( 'Ada Lovelace', 'wp-blackgold' ); ?>"
				class="<?php echo esc_attr( $blackgold_input_class ); ?>"
				aria-describedby="blackgold-error-name"
			>
			<p id="blackgold-error-name" class="blackgold-field-error mt-2 text-xs text-red-300" hidden></p>
		</div>

		<div>
			<label for="blackgold-contact-email" class="<?php echo esc_attr( $blackgold_label_class ); ?>">
				<?php esc_html_e( 'email *', 'wp-blackgold' ); ?>
			</label>
			<input
				type="email"
				id="blackgold-contact-email"
				name="email"
				required
				aria-required="true"
				autocomplete="email"
				placeholder="<?php esc_attr_e( 'you@company.com', 'wp-blackgold' ); ?>"
				class="<?php echo esc_attr( $blackgold_input_class ); ?>"
				aria-describedby="blackgold-error-email"
			>
			<p id="blackgold-error-email" class="blackgold-field-error mt-2 text-xs text-red-300" hidden></p>
		</div>
	</div>

	<div class="mt-5 grid gap-5 sm:grid-cols-2">
		<div>
			<label for="blackgold-contact-type" class="<?php echo esc_attr( $blackgold_label_class ); ?>">
				<?php esc_html_e( 'project type', 'wp-blackgold' ); ?>
			</label>
			<select
				id="blackgold-contact-type"
				name="type"
				class="<?php echo esc_attr( $blackgold_input_class ); ?>"
			>
				<?php foreach ( $blackgold_project_types as $blackgold_option ) : ?>
					<option value="<?php echo esc_attr( $blackgold_option ); ?>"><?php echo esc_html( $blackgold_option ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div>
			<label for="blackgold-contact-budget" class="<?php echo esc_attr( $blackgold_label_class ); ?>">
				<?php esc_html_e( 'budget', 'wp-blackgold' ); ?>
			</label>
			<select
				id="blackgold-contact-budget"
				name="budget"
				class="<?php echo esc_attr( $blackgold_input_class ); ?>"
			>
				<?php foreach ( $blackgold_budgets as $blackgold_option ) : ?>
					<option value="<?php echo esc_attr( $blackgold_option ); ?>"><?php echo esc_html( $blackgold_option ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
	</div>

	<div class="mt-5">
		<label for="blackgold-contact-message" class="<?php echo esc_attr( $blackgold_label_class ); ?>">
			<?php esc_html_e( 'message *', 'wp-blackgold' ); ?>
		</label>
		<textarea
			id="blackgold-contact-message"
			name="message"
			rows="5"
			required
			aria-required="true"
			placeholder="<?php esc_attr_e( 'What are we building? Timeline? Links?', 'wp-blackgold' ); ?>"
			class="<?php echo esc_attr( $blackgold_input_class ); ?>"
			aria-describedby="blackgold-error-message"
		></textarea>
		<p id="blackgold-error-message" class="blackgold-field-error mt-2 text-xs text-red-300" hidden></p>
	</div>

	<div class="sr-only" aria-hidden="true">
		<label for="blackgold-contact-website"><?php esc_html_e( 'Leave this field empty', 'wp-blackgold' ); ?></label>
		<input type="text" id="blackgold-contact-website" name="website" tabindex="-1" autocomplete="off" value="">
	</div>

	<button
		type="submit"
		class="blackgold-contact-form__submit mt-6 w-full rounded-xl bg-accent px-6 py-3 font-bold text-ink hover:bg-yellow-300 disabled:opacity-60"
	>
		<?php echo esc_html( $blackgold_submit ); ?>
	</button>

	<?php if ( '' !== trim( $blackgold_note ) ) : ?>
		<p class="mt-3 text-center font-mono text-xs text-meta">
			<?php echo esc_html( $blackgold_note ); ?>
		</p>
	<?php endif; ?>
</form>
