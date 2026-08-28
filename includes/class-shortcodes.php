<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Shortcodes {

    public static function init(): void {
        add_shortcode( 'fms_fatwa_directory', [ __CLASS__, 'directory' ] );
        add_shortcode( 'fms_single_fatwa', [ __CLASS__, 'single_fatwa' ] );
        add_shortcode( 'fms_ask_question', [ __CLASS__, 'ask_question' ] );
        add_shortcode( 'fms_login_form', [ __CLASS__, 'login_form' ] );
        add_shortcode( 'fms_register_form', [ __CLASS__, 'register_form' ] );
        add_shortcode( 'fms_forgot_password', [ __CLASS__, 'forgot_password' ] );
        add_shortcode( 'fms_user_dashboard', [ __CLASS__, 'user_dashboard' ] );
        add_shortcode( 'fms_staff_dashboard', [ __CLASS__, 'staff_dashboard' ] );
        add_shortcode( 'fms_staff_analytics', [ __CLASS__, 'staff_analytics' ] );
    }

    private static function safe( $val ): string {
        return is_string( $val ) ? $val : '';
    }

    /**
     * Fatwa Directory
     */
    public static function directory( $atts ): string {
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $design   = get_option( 'fms_design', FMS_Defaults::design() );
        $per_page = intval( $settings['per_page'] ?? 10 );
        $layout   = $design['directory_layout'] ?? 'grid';

        // Get popular categories — only show manually selected ones
        $popular_ids = $settings['popular_categories'] ?? [];
        $categories  = [];
        if ( ! empty( $popular_ids ) ) {
            $categories = get_terms([
                'taxonomy'   => 'fatwa_category',
                'include'    => $popular_ids,
                'hide_empty' => true,
            ]);
        }
        if ( is_wp_error( $categories ) ) {
            $categories = [];
        }

        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/directory.php';
        return ob_get_clean();
    }

    /**
     * Single Fatwa
     */
    public static function single_fatwa( $atts ): string {
        $fatwa_id = intval( $atts['id'] ?? get_the_ID() );
        if ( ! $fatwa_id ) {
            return '<div class="fms-wrap"><div class="fms-alert fms-alert-error">Fatwa not found.</div></div>';
        }

        $post = get_post( $fatwa_id );
        if ( ! $post || $post->post_type !== 'fatwa' ) {
            return '<div class="fms-wrap"><div class="fms-alert fms-alert-error">Fatwa not found.</div></div>';
        }

        $status = self::safe( get_post_meta( $fatwa_id, 'status_workflow', true ) );
        if ( $status !== 'answered' ) {
            if ( ! is_user_logged_in() ) {
                return '<div class="fms-wrap"><div class="fms-alert fms-alert-info">This fatwa has not been published yet.</div></div>';
            }
            $user = wp_get_current_user();
            if ( $post->post_author != $user->ID && ! current_user_can( 'fms_manage_fatwas' ) ) {
                return '<div class="fms-wrap"><div class="fms-alert fms-alert-info">This fatwa has not been published yet.</div></div>';
            }
        }

        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/single-fatwa.php';
        return ob_get_clean();
    }

    /**
     * Ask Question
     */
    public static function ask_question( $atts ): string {
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/ask-question.php';
        return ob_get_clean();
    }

    /**
     * Login Form
     */
    public static function login_form( $atts ): string {
        if ( is_user_logged_in() ) {
            $pages = get_option( 'fms_pages', [] );
            $dash_url = ! empty( $pages['user_dashboard'] ) ? get_permalink( $pages['user_dashboard'] ) : home_url();
            return '<div class="fms-wrap"><div class="fms-alert fms-alert-success">You are already logged in. <a href="' . esc_url( $dash_url ) . '">Go to Dashboard</a></div></div>';
        }
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/login.php';
        return ob_get_clean();
    }

    /**
     * Register Form
     */
    public static function register_form( $atts ): string {
        if ( is_user_logged_in() ) {
            return '<div class="fms-wrap"><div class="fms-alert fms-alert-info">You are already registered and logged in.</div></div>';
        }
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/register.php';
        return ob_get_clean();
    }

    /**
     * User Dashboard
     */
    public static function forgot_password( $atts ): string {
        if ( is_user_logged_in() ) {
            return '<div class="fms-wrap"><div class="fms-alert fms-alert-info">You are already logged in.</div></div>';
        }
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/forgot-password.php';
        return ob_get_clean();
    }

    /**
     * User Dashboard (My Questions)
     */
    public static function user_dashboard( $atts ): string {
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/user-dashboard.php';
        return ob_get_clean();
    }

    /**
     * Staff Dashboard
     */
    public static function staff_dashboard( $atts ): string {
        if ( ! is_user_logged_in() ) {
            // Show login card
            ob_start();
            include FMS_PLUGIN_DIR . 'public/views/access-denied.php';
            return ob_get_clean();
        }
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            // Logged in but not staff — show restriction card
            $design = get_option( 'fms_design', FMS_Defaults::design() );
            $title = $design['sd_unauth_title'] ?? 'Staff Access Required';
            $message = $design['sd_unauth_message'] ?? 'This area is restricted to authorized staff members. If you believe you should have access, please contact an administrator.';
            return '<div class="fms-wrap"><div class="fms-aq-logged-out"><div class="fms-aq-lo-card">
                <div class="fms-aq-lo-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg></div>
                <h3 class="fms-aq-lo-title">' . esc_html( $title ) . '</h3>
                <p class="fms-aq-lo-message">' . esc_html( $message ) . '</p>
            </div></div></div>';
        }

        // Dedicated answer page mode
        $answer_id = intval( $_GET['fms_answer'] ?? 0 );
        if ( $answer_id > 0 ) {
            $post = get_post( $answer_id );
            if ( $post && $post->post_type === 'fatwa' ) {
                wp_enqueue_editor();
                ob_start();
                include FMS_PLUGIN_DIR . 'public/views/staff-answer-page.php';
                return ob_get_clean();
            }
        }

        // Add fatwa page mode
        if ( isset( $_GET['fms_add'] ) ) {
            wp_enqueue_editor();
            ob_start();
            include FMS_PLUGIN_DIR . 'public/views/staff-add-fatwa.php';
            return ob_get_clean();
        }

        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/staff-dashboard.php';
        return ob_get_clean();
    }

    /**
     * Staff Analytics
     */
    public static function staff_analytics( $atts ): string {
        if ( ! is_user_logged_in() ) {
            ob_start();
            include FMS_PLUGIN_DIR . 'public/views/access-denied.php';
            return ob_get_clean();
        }
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            $design = get_option( 'fms_design', FMS_Defaults::design() );
            $title = $design['sd_unauth_title'] ?? 'Staff Access Required';
            $message = $design['sd_unauth_message'] ?? 'This area is restricted to authorized staff members.';
            return '<div class="fms-wrap"><div class="fms-aq-logged-out"><div class="fms-aq-lo-card">
                <div class="fms-aq-lo-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg></div>
                <h3 class="fms-aq-lo-title">' . esc_html( $title ) . '</h3>
                <p class="fms-aq-lo-message">' . esc_html( $message ) . '</p>
            </div></div></div>';
        }
        ob_start();
        include FMS_PLUGIN_DIR . 'public/views/staff-analytics.php';
        return ob_get_clean();
    }
}
