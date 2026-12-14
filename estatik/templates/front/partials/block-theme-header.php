<?php

/**
 * Site header for plugin page templates in block themes.
 *
 * @see es_get_header()
 */

// Render template parts before wp_head() so their blocks can add styles to <head> (as wp-includes/template-canvas.php does).
$header = es_get_block_template_part( 'header' );
es_get_block_template_part( 'footer' ); ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="wp-site-blocks">
    <?php echo $header; ?>
    <div class="es-block-theme-content has-global-padding is-layout-constrained">
        <div class="alignwide">
