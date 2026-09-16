<?php
/**
 * The site header
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'bg-ink font-sans text-slate-200 antialiased' ); ?>>
<?php wp_body_open(); ?>

<?php blackgold_skip_link(); ?>

<?php get_template_part( 'template-parts/site-header' ); ?>
