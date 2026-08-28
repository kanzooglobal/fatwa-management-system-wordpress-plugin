<?php
/**
 * Plugin Name: Fatwa Management System
 * Plugin URI: https://kanzooglobal.com
 * Description: A modern, SaaS-grade Fatwa management platform for WordPress. Shortcode-based frontend with directory, Q&A, user/staff dashboards, and full admin settings.
 * Version: 7.9.14
 * Author: Kanzoo Global
 * Author URI: https://kanzooglobal.com
 * Text Domain: fatwa-management-system
 * Domain Path: /languages
 * Requires PHP: 8.0
 * Requires at least: 6.2
 * License: GPL v2 or later
 */

namespace FMS;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin constants
define( 'FMS_VERSION', '7.9.14' );
define( 'FMS_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FMS_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'FMS_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );

// Autoloader
spl_autoload_register( function ( $class ) {
    $prefix = 'FMS\\';
    if ( strncmp( $prefix, $class, strlen( $prefix ) ) !== 0 ) {
        return;
    }
    $relative = substr( $class, strlen( $prefix ) );
    $file     = FMS_PLUGIN_DIR . 'includes/class-' . strtolower( str_replace( '_', '-', $relative ) ) . '.php';
    if ( file_exists( $file ) ) {
        require_once $file;
    }
});

// Core includes
require_once FMS_PLUGIN_DIR . 'includes/class-fms-defaults.php';

/**
 * Activation hook
 */
function fms_activate() {
    Roles::create_roles();
    Post_Types::register();
    flush_rewrite_rules();
    update_option( 'fms_version', FMS_VERSION );
    if ( ! get_option( 'fms_settings' ) ) {
        update_option( 'fms_settings', FMS_Defaults::settings() );
    }
    if ( ! get_option( 'fms_design' ) ) {
        update_option( 'fms_design', FMS_Defaults::design() );
    }
    if ( ! get_option( 'fms_pages' ) ) {
        update_option( 'fms_pages', [] );
    }
    if ( ! get_option( 'fms_wizard_completed' ) ) {
        update_option( 'fms_wizard_completed', false );
    }
}
register_activation_hook( __FILE__, __NAMESPACE__ . '\\fms_activate' );

/**
 * Deactivation hook
 */
function fms_deactivate() {
    Roles::remove_roles();
    flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, __NAMESPACE__ . '\\fms_deactivate' );

/**
 * Boot the plugin
 */
function fms_init() {
    Post_Types::register();
    Shortcodes::init();
    Ajax::init();
    Email::init();

    // Load schema support
    require_once FMS_PLUGIN_DIR . 'includes/class-schema.php';

    if ( is_admin() ) {
        Admin::init();
    }
}
add_action( 'init', __NAMESPACE__ . '\\fms_init' );

/**
 * Hide WordPress admin bar for FMS front-end users (fms_user, fms_staff).
 * True admins keep full backend access.
 */
function fms_hide_admin_bar() {
    if ( ! is_user_logged_in() ) return;
    $user = wp_get_current_user();
    if ( array_intersect( [ 'fms_user', 'fms_staff' ], (array) $user->roles ) && ! current_user_can( 'manage_options' ) ) {
        show_admin_bar( false );
    }
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\fms_hide_admin_bar' );

/**
 * Block wp-admin access for FMS front-end users.
 * Allows admin-ajax.php so AJAX still works.
 */
function fms_block_admin_access() {
    if ( wp_doing_ajax() ) return;
    if ( ! is_user_logged_in() ) return;
    if ( current_user_can( 'manage_options' ) ) return;

    $user = wp_get_current_user();
    if ( ! array_intersect( [ 'fms_user', 'fms_staff' ], (array) $user->roles ) ) return;

    $pages = get_option( 'fms_pages', [] );

    if ( in_array( 'fms_staff', (array) $user->roles, true ) && ! empty( $pages['staff_dashboard'] ) ) {
        wp_safe_redirect( get_permalink( $pages['staff_dashboard'] ) );
        exit;
    }
    if ( ! empty( $pages['user_dashboard'] ) ) {
        wp_safe_redirect( get_permalink( $pages['user_dashboard'] ) );
        exit;
    }
    wp_safe_redirect( home_url() );
    exit;
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_block_admin_access' );

/**
 * Auto-create missing pages (e.g., Forgot Password added in v5.0)
 */
function fms_ensure_pages() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) return;

    $pages = get_option( 'fms_pages', [] );
    $page_defs = FMS_Defaults::pages();
    $updated = false;

    foreach ( $page_defs as $key => $def ) {
        if ( ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) ) continue;
        // Only auto-create if wizard was already completed
        if ( ! get_option( 'fms_wizard_completed' ) ) continue;

        $page_id = wp_insert_post([
            'post_title'   => $def['title'],
            'post_content' => $def['shortcode'],
            'post_status'  => 'publish',
            'post_type'    => 'page',
        ]);
        if ( $page_id && ! is_wp_error( $page_id ) ) {
            $pages[ $key ] = $page_id;
            $updated = true;
        }
    }

    if ( $updated ) {
        update_option( 'fms_pages', $pages );
    }
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_ensure_pages' );

/**
 * One-time migration (v9.3.0): Move pending fatwas from 'publish' to 'draft'.
 * Answered fatwas stay published. Runs once per site on update.
 */
function fms_migrate_pending_to_draft() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) return;
    if ( get_option( 'fms_migrated_draft_status' ) ) return; // already done

    global $wpdb;

    // Find all fatwa posts that are 'publish' but have status_workflow != 'answered'
    $pending_ids = $wpdb->get_col(
        "SELECT p.ID FROM {$wpdb->posts} p
         INNER JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = 'status_workflow'
         WHERE p.post_type = 'fatwa'
           AND p.post_status = 'publish'
           AND pm.meta_value != 'answered'"
    );

    // Also catch fatwas with no status_workflow meta at all (edge case)
    $no_meta_ids = $wpdb->get_col(
        "SELECT p.ID FROM {$wpdb->posts} p
         LEFT JOIN {$wpdb->postmeta} pm ON p.ID = pm.post_id AND pm.meta_key = 'status_workflow'
         WHERE p.post_type = 'fatwa'
           AND p.post_status = 'publish'
           AND pm.meta_value IS NULL"
    );

    $all_ids = array_unique( array_merge( $pending_ids, $no_meta_ids ) );

    foreach ( $all_ids as $id ) {
        wp_update_post([
            'ID'          => intval( $id ),
            'post_status' => 'draft',
        ]);
    }

    update_option( 'fms_migrated_draft_status', true );
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_migrate_pending_to_draft' );

/**
 * One-time (v7.9.0): adopt the bundled answer fonts — Burhani for Arabic, Jameel Noori
 * Nastaleeq for Urdu. Runs once; afterwards the admin can freely change fonts in Settings.
 */
function fms_migrate_bundled_fonts() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) return;
    if ( get_option( 'fms_bundled_fonts_set' ) ) return;

    $design = get_option( 'fms_design' );
    if ( is_array( $design ) ) {
        $design['sfp_arabic_font'] = 'Scheherazade New';
        $design['sfp_ur_font']     = 'Jameel Noori Nastaleeq';
        update_option( 'fms_design', $design );
    }
    update_option( 'fms_bundled_fonts_set', true );
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_migrate_bundled_fonts' );

/**
 * One-time (v7.9.4): Arabic = Scheherazade New, Arabic + Urdu answer text at 20px.
 * Runs once; the admin can freely re-tune fonts/sizes in Settings afterwards.
 */
function fms_migrate_answer_fonts_v4() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) return;
    if ( get_option( 'fms_answer_fonts_v4' ) ) return;

    $design = get_option( 'fms_design' );
    if ( is_array( $design ) ) {
        $design['sfp_arabic_font'] = 'Scheherazade New';
        $design['sfp_arabic_size'] = '20';
        $design['sfp_arabic_lh']   = '2.0';
        $design['sfp_ur_font']     = 'Jameel Noori Nastaleeq';
        $design['sfp_ur_size']     = '20';
        $design['sfp_ur_lh']       = '2.2';
        update_option( 'fms_design', $design );
    }
    update_option( 'fms_answer_fonts_v4', true );
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_migrate_answer_fonts_v4' );

/**
 * One-time (v7.9.14): change the brand primary color #7a6653 → #4a3c2f (and its hover shade
 * #655443 → #3a2e23) in the saved design. Only exact-match brand values are swapped, so any
 * other custom colors the admin set are left untouched. Runs once.
 */
function fms_migrate_primary_color() {
    if ( ! is_admin() || ! current_user_can( 'manage_options' ) ) return;
    if ( get_option( 'fms_primary_color_v1' ) ) return;

    $design = get_option( 'fms_design' );
    if ( is_array( $design ) ) {
        foreach ( $design as $k => $v ) {
            if ( $v === '#7a6653' )      $design[ $k ] = '#4a3c2f';
            elseif ( $v === '#655443' )  $design[ $k ] = '#3a2e23';
        }
        update_option( 'fms_design', $design );
    }
    update_option( 'fms_primary_color_v1', true );
}
add_action( 'admin_init', __NAMESPACE__ . '\\fms_migrate_primary_color' );

/**
 * True on any front-end page that renders FMS content (directory, single fatwa, dashboards…).
 */
function fms_page_wants_assets(): bool {
    static $wants = null;
    if ( $wants !== null ) return $wants;
    $wants = false;
    if ( is_singular( 'fatwa' ) ) {
        $wants = true;
    } else {
        global $post;
        if ( is_a( $post, 'WP_Post' ) ) {
            $shortcodes = [
                'fms_fatwa_directory', 'fms_single_fatwa', 'fms_ask_question',
                'fms_login_form', 'fms_register_form', 'fms_forgot_password',
                'fms_user_dashboard', 'fms_staff_dashboard', 'fms_staff_analytics',
            ];
            foreach ( $shortcodes as $sc ) {
                if ( has_shortcode( $post->post_content, $sc ) ) { $wants = true; break; }
            }
        }
    }
    return $wants;
}

/**
 * Preload the self-hosted Arabic font early so answer / frame / directory text does not flash
 * through fallback fonts on load. The large Urdu Nastaliq font is intentionally NOT preloaded —
 * it is only fetched when Urdu text is actually present on the page.
 */
function fms_preload_fonts() {
    if ( ! fms_page_wants_assets() ) return;
    foreach ( [ 'ScheherazadeNew-Regular.woff2', 'ScheherazadeNew-Bold.woff2' ] as $f ) {
        if ( file_exists( FMS_PLUGIN_DIR . 'public/fonts/' . $f ) ) {
            echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="'
                . esc_url( FMS_PLUGIN_URL . 'public/fonts/' . $f ) . '">' . "\n";
        }
    }
}
add_action( 'wp_head', __NAMESPACE__ . '\\fms_preload_fonts', 1 );

/**
 * Enqueue public assets only when shortcodes are present
 */
function fms_enqueue_public() {
    if ( ! fms_page_wants_assets() ) {
        return;
    }

    $css_ver = file_exists( FMS_PLUGIN_DIR . 'public/css/fms-public.css' ) ? filemtime( FMS_PLUGIN_DIR . 'public/css/fms-public.css' ) : FMS_VERSION;
    $js_ver  = file_exists( FMS_PLUGIN_DIR . 'public/js/fms-public.js' ) ? filemtime( FMS_PLUGIN_DIR . 'public/js/fms-public.js' ) : FMS_VERSION;

    // Scheherazade New is self-hosted (bundled) — kept out of this Google request to avoid a
    // duplicate-source conflict. These families are only used as fallbacks / secondary options.
    wp_enqueue_style( 'fms-arabic-font', 'https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Lateef:wght@400;700&family=Noto+Naskh+Arabic:wght@400;700&family=Noto+Nastaliq+Urdu:wght@400;700&display=swap', [], null );
    wp_enqueue_style( 'fms-public', FMS_PLUGIN_URL . 'public/css/fms-public.css', ['fms-arabic-font'], $css_ver );
    wp_enqueue_script( 'fms-public', FMS_PLUGIN_URL . 'public/js/fms-public.js', [ 'jquery' ], $js_ver, true );

    $design = get_option( 'fms_design', FMS_Defaults::design() );
    $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
    $pages = get_option( 'fms_pages', [] );

    wp_localize_script( 'fms-public', 'FMS', [
        'ajax_url'        => admin_url( 'admin-ajax.php' ),
        'nonce'           => wp_create_nonce( 'fms_public_nonce' ),
        'debounce'        => intval( $settings['search_debounce'] ?? 350 ),
        'per_page'        => intval( $settings['per_page'] ?? 10 ),
        'date_format'     => $settings['date_format'] ?? 'M d, Y',
        'pages'           => $pages,
        'show_view_count' => ! empty( $settings['show_view_count'] ),
        // Font @font-face + per-language rules injected into the answer editor iframe (JS-side).
        'editor_font_css' => FMS_Defaults::font_face_css() . FMS_Defaults::answer_typography_css( $design ),
    ]);

    // Inject @font-face (in <head>, so fonts resolve early and on AJAX/directory content) +
    // CSS variables + responsive layout CSS.
    $css_vars = FMS_Defaults::css_variables( $design );
    $responsive_css = FMS_Defaults::responsive_css( $design );
    wp_add_inline_style( 'fms-public', FMS_Defaults::font_face_css() . ":root { {$css_vars} } {$responsive_css}" );
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\fms_enqueue_public' );

/**
 * Handle single fatwa template
 */
function fms_single_fatwa_template( $template ) {
    if ( is_singular( 'fatwa' ) ) {
        $fatwa_template = FMS_PLUGIN_DIR . 'templates/single-fatwa.php';
        if ( file_exists( $fatwa_template ) ) {
            return $fatwa_template;
        }
    }
    return $template;
}
add_filter( 'single_template', __NAMESPACE__ . '\\fms_single_fatwa_template' );

/**
 * Restrict access to unanswered fatwas
 */
function fms_restrict_unanswered( $posts, $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return $posts;
    }
    if ( ! is_singular( 'fatwa' ) ) {
        return $posts;
    }
    foreach ( $posts as $key => $post ) {
        if ( $post->post_type !== 'fatwa' ) {
            continue;
        }
        $status = get_post_meta( $post->ID, 'status_workflow', true );
        $status = is_string( $status ) ? $status : '';
        if ( $status !== 'answered' ) {
            // Allow author or staff to view
            if ( is_user_logged_in() ) {
                $user = wp_get_current_user();
                if ( $post->post_author == $user->ID || current_user_can( 'fms_manage_fatwas' ) ) {
                    continue;
                }
            }
            unset( $posts[ $key ] );
            $query->set_404();
            status_header( 404 );
        }
    }
    return array_values( $posts );
}
add_filter( 'the_posts', __NAMESPACE__ . '\\fms_restrict_unanswered', 10, 2 );

/**
 * Track view counts for answered fatwas on single page visits
 */
function fms_track_view() {
    if ( is_admin() || ! is_singular( 'fatwa' ) ) {
        return;
    }
    if ( is_preview() ) {
        return;
    }

    $post_id = get_the_ID();
    if ( ! $post_id ) {
        return;
    }

    $status = get_post_meta( $post_id, 'status_workflow', true );
    if ( ! is_string( $status ) || $status !== 'answered' ) {
        return;
    }

    // Throttle: skip if this fatwa was already counted in this session (30 min window)
    $cookie_key = 'fms_viewed_' . $post_id;
    if ( isset( $_COOKIE[ $cookie_key ] ) ) {
        return;
    }

    // Increment
    $count = intval( get_post_meta( $post_id, 'fms_view_count', true ) );
    update_post_meta( $post_id, 'fms_view_count', $count + 1 );

    // Set throttle cookie (30 minutes)
    if ( ! headers_sent() ) {
        setcookie( $cookie_key, '1', time() + 1800, COOKIEPATH, COOKIE_DOMAIN, is_ssl(), true );
    }
}
add_action( 'template_redirect', __NAMESPACE__ . '\\fms_track_view' );

/**
 * Allow inline styles on common elements so WYSIWYG editor formatting
 * (alignment, direction, font-family) survives wp_kses_post.
 */
add_filter( 'wp_kses_allowed_html', function( $tags, $context ) {
    if ( $context !== 'post' ) return $tags;
    $style_tags = [ 'p', 'div', 'span', 'li', 'ul', 'ol', 'blockquote', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6' ];
    foreach ( $style_tags as $tag ) {
        if ( ! isset( $tags[ $tag ] ) ) $tags[ $tag ] = [];
        $tags[ $tag ]['style'] = true;
        $tags[ $tag ]['dir']   = true;
        $tags[ $tag ]['lang']  = true;  // preserve language marks on answer output
        $tags[ $tag ]['class'] = true;
    }
    return $tags;
}, 10, 2 );

/**
 * Allow CSS properties used by the WYSIWYG editor through wp_kses sanitization.
 */
add_filter( 'safe_style_css', function( $styles ) {
    return array_merge( $styles, [ 'direction', 'font-family', 'text-align' ] );
} );
