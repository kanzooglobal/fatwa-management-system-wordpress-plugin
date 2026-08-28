<?php
/**
 * Template for single fatwa post type
 * Falls back to theme's header/footer
 */

if ( ! defined( 'ABSPATH' ) ) exit;

get_header();

$design = get_option( 'fms_design', \FMS\FMS_Defaults::design() );
$css_vars = \FMS\FMS_Defaults::css_variables( $design );

// Ensure CSS variables are available. NOTE: do NOT esc_html() here — the values include quoted
// font-family names, and escaping the quotes produces invalid CSS (e.g. --fms-font-ar breaks,
// which silently drops the Bismillah/frame font). css_variables() output is already sanitised.
echo '<style>:root { ' . $css_vars . ' }</style>';

// Enqueue public styles if not already loaded
if ( ! wp_style_is( 'fms-public', 'enqueued' ) ) {
    wp_enqueue_style( 'fms-public', FMS_PLUGIN_URL . 'public/css/fms-public.css', [], FMS_VERSION );
}

while ( have_posts() ) :
    the_post();

    $post = get_post();
    include FMS_PLUGIN_DIR . 'public/views/single-fatwa.php';

endwhile;

get_footer();
