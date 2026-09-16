<?php
/**
 * The site header.
 */

defined( 'ABSPATH' ) || exit;

if ( is_404() ) :
	$blackgold_home_link = blackgold_mod( 'blackgold_404_home_link' );
	?>
	<header class="border-b border-white/10 bg-ink/80 backdrop-blur">
		<nav
			class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
			aria-label="<?php esc_attr_e( 'Primary', 'wp-blackgold' ); ?>"
		>
			<span class="blackgold-logo"><?php blackgold_site_logo(); ?></span>

			<?php if ( '' !== trim( $blackgold_home_link ) ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="font-mono text-sm hover:text-accent">
					<?php echo esc_html( $blackgold_home_link ); ?>
				</a>
			<?php endif; ?>
		</nav>
	</header>
	<?php
	return;
endif;
?>

<header class="sticky top-0 z-50 border-b border-white/10 bg-ink/80 backdrop-blur">
	<nav
		class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4"
		aria-label="<?php esc_attr_e( 'Primary', 'wp-blackgold' ); ?>"
	>
		<span class="blackgold-logo"><?php blackgold_site_logo(); ?></span>

		<div class="hidden md:block">
			<?php blackgold_nav_menu( false ); ?>
		</div>

		<button
			type="button"
			id="blackgold-menu-toggle"
			class="rounded p-2 hover:bg-white/10 md:hidden"
			aria-expanded="false"
			aria-controls="blackgold-mobile-menu"
		>
			<span class="sr-only"><?php esc_html_e( 'Menu', 'wp-blackgold' ); ?></span>
			<svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true" focusable="false">
				<path d="M3 5h14M3 10h14M3 15h14" stroke-linecap="round"></path>
			</svg>
		</button>
	</nav>

	<div id="blackgold-mobile-menu" class="px-6 pb-4 md:hidden" hidden>
		<?php blackgold_nav_menu( true ); ?>
	</div>
</header>
