<?php
/**
 * Fatwa Management System — Uninstall
 *
 * Fired when the plugin is deleted (not deactivated).
 * Removes all plugin data: roles, capabilities, options, post types, and meta.
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// ─── 1. Remove custom roles ───
remove_role( 'fms_user' );
remove_role( 'fms_staff' );

// ─── 2. Remove custom capabilities from core roles ───
$fms_caps = [
    'fms_manage_fatwas',
    'fms_answer_fatwas',
    'fms_publish_fatwas',
    'fms_ask_fatwa',
];

foreach ( [ 'administrator', 'subscriber' ] as $role_name ) {
    $role = get_role( $role_name );
    if ( $role ) {
        foreach ( $fms_caps as $cap ) {
            $role->remove_cap( $cap );
        }
    }
}

// ─── 3. Delete all plugin options ───
$options = [
    'fms_settings',
    'fms_design',
    'fms_pages',
    'fms_version',
    'fms_wizard_completed',
    'fms_migrated_draft_status',
    'fms_fonts',
    'fms_bundled_fonts_set',
    'fms_answer_fonts_v2',
    'fms_answer_fonts_v3',
    'fms_answer_fonts_v4',
    'fms_primary_color_v1',
];
foreach ( $options as $opt ) {
    delete_option( $opt );
}

// ─── 3b. Remove self-hosted answer fonts ───
$fms_upload = wp_upload_dir();
if ( empty( $fms_upload['error'] ) && ! empty( $fms_upload['basedir'] ) ) {
    $fms_font_dir = trailingslashit( $fms_upload['basedir'] ) . 'fms-fonts';
    if ( is_dir( $fms_font_dir ) ) {
        foreach ( (array) glob( trailingslashit( $fms_font_dir ) . '*' ) as $fms_font_file ) {
            if ( is_file( $fms_font_file ) ) {
                @unlink( $fms_font_file );
            }
        }
        @rmdir( $fms_font_dir );
    }
}

// ─── 4. Delete all fatwa posts and their meta ───
$fatwas = get_posts([
    'post_type'      => 'fatwa',
    'post_status'    => 'any',
    'posts_per_page' => -1,
    'fields'         => 'ids',
]);

foreach ( $fatwas as $id ) {
    wp_delete_post( $id, true ); // force delete, bypass trash
}

// ─── 5. Delete custom taxonomy terms ───
$terms = get_terms([
    'taxonomy'   => 'fatwa_category',
    'hide_empty' => false,
    'fields'     => 'ids',
]);

if ( ! is_wp_error( $terms ) ) {
    foreach ( $terms as $term_id ) {
        wp_delete_term( $term_id, 'fatwa_category' );
    }
}

// ─── 6. Clean up any remaining transients ───
global $wpdb;
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_fms_%'" );
$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_timeout_fms_%'" );

// ─── 7. Flush rewrite rules ───
flush_rewrite_rules();
