<?php
/**
 * The site footer
 */

defined( 'ABSPATH' ) || exit;

$blackgold_back_link = is_single() ? blackgold_mod( 'blackgold_footer_single_link' ) : '';
?>

<footer class="border-t border-white/10 py-8 text-center font-mono text-xs text-meta">
	<div class="mx-auto max-w-6xl px-6">
		<?php if ( '' !== trim( $blackgold_back_link ) ) : ?>
			<a href="<?php echo esc_url( blackgold_index_url() ); ?>" class="hover:text-accent">
				<?php echo esc_html( $blackgold_back_link ); ?>
			</a>
			<span class="mx-2" aria-hidden="true">•</span>
		<?php endif; ?>

		<span class="blackgold-footer-line"><?php blackgold_footer_line(); ?></span>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
