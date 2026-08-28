<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Admin {

    public static function init(): void {
        add_action( 'admin_menu', [ __CLASS__, 'add_menus' ] );
        add_action( 'admin_enqueue_scripts', [ __CLASS__, 'enqueue_assets' ] );
        add_action( 'admin_init', [ __CLASS__, 'handle_saves' ] );

        // Fatwa CPT admin list customizations
        add_filter( 'manage_fatwa_posts_columns', [ __CLASS__, 'fatwa_columns' ] );
        add_action( 'manage_fatwa_posts_custom_column', [ __CLASS__, 'fatwa_column_content' ], 10, 2 );
        add_filter( 'views_edit-fatwa', [ __CLASS__, 'fatwa_status_views' ] );
        add_action( 'pre_get_posts', [ __CLASS__, 'fatwa_filter_by_status' ] );
        add_filter( 'manage_edit-fatwa_sortable_columns', [ __CLASS__, 'fatwa_sortable_columns' ] );

        // Remove "Private" from bulk/quick edit and inline display
        add_filter( 'post_row_actions', [ __CLASS__, 'fatwa_row_actions' ], 10, 2 );
    }

    public static function add_menus(): void {
        add_menu_page(
            'Fatwa Management',
            'FMS',
            'manage_options',
            'fms-dashboard',
            [ __CLASS__, 'render_settings_page' ],
            'dashicons-book-alt',
            30
        );

        add_submenu_page(
            'fms-dashboard',
            'Settings',
            'Settings',
            'manage_options',
            'fms-dashboard',
            [ __CLASS__, 'render_settings_page' ]
        );

        add_submenu_page(
            'fms-dashboard',
            'Setup Wizard',
            'Setup Wizard',
            'manage_options',
            'fms-wizard',
            [ __CLASS__, 'render_wizard_page' ]
        );

        add_submenu_page(
            'fms-dashboard',
            'Shortcodes',
            'Shortcodes',
            'manage_options',
            'fms-shortcodes',
            [ __CLASS__, 'render_shortcodes_page' ]
        );

        add_submenu_page(
            'fms-dashboard',
            'Import / Export',
            'Import / Export',
            'manage_options',
            'fms-import-export',
            [ __CLASS__, 'render_import_export_page' ]
        );

        add_submenu_page(
            'fms-dashboard',
            'Support',
            'Support',
            'manage_options',
            'fms-support',
            [ __CLASS__, 'render_support_page' ]
        );

        // Link to manage fatwas
        add_submenu_page(
            'fms-dashboard',
            'All Fatwas',
            'All Fatwas',
            'manage_options',
            'edit.php?post_type=fatwa'
        );

        add_submenu_page(
            'fms-dashboard',
            'Categories',
            'Categories',
            'manage_options',
            'edit-tags.php?taxonomy=fatwa_category&post_type=fatwa'
        );
    }

    public static function enqueue_assets( string $hook ): void {
        $fms_pages = [
            'toplevel_page_fms-dashboard',
            'fms_page_fms-wizard',
            'fms_page_fms-shortcodes',
            'fms_page_fms-import-export',
            'fms_page_fms-support',
        ];
        if ( ! in_array( $hook, $fms_pages, true ) ) {
            return;
        }

        $css_ver = file_exists( FMS_PLUGIN_DIR . 'admin/css/fms-admin.css' ) ? filemtime( FMS_PLUGIN_DIR . 'admin/css/fms-admin.css' ) : FMS_VERSION;
        $js_ver  = file_exists( FMS_PLUGIN_DIR . 'admin/js/fms-admin.js' ) ? filemtime( FMS_PLUGIN_DIR . 'admin/js/fms-admin.js' ) : FMS_VERSION;

        wp_enqueue_style( 'fms-admin', FMS_PLUGIN_URL . 'admin/css/fms-admin.css', [], $css_ver );
        wp_enqueue_script( 'fms-admin', FMS_PLUGIN_URL . 'admin/js/fms-admin.js', [ 'jquery' ], $js_ver, true );
        wp_localize_script( 'fms-admin', 'FMS_Admin', [
            'ajax_url' => admin_url( 'admin-ajax.php' ),
            'nonce'    => wp_create_nonce( 'fms_admin_nonce' ),
        ]);
    }

    public static function handle_saves(): void {
        // Save general settings
        if ( isset( $_POST['fms_save_settings'] ) ) {
            check_admin_referer( 'fms_settings_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;

            // Fatwa ID prefix: allow letters, digits and hyphens only; uppercase; fall back to SB.
            $id_prefix = strtoupper( preg_replace( '/[^A-Za-z0-9\-]/', '', sanitize_text_field( $_POST['id_prefix'] ?? '' ) ) );
            if ( $id_prefix === '' ) {
                $id_prefix = 'SB';
            }

            $settings = [
                'per_page'              => intval( $_POST['per_page'] ?? 10 ),
                'date_format'           => sanitize_text_field( $_POST['date_format'] ?? 'M d, Y' ),
                'search_debounce'       => intval( $_POST['search_debounce'] ?? 350 ),
                'id_prefix'             => $id_prefix,
                'enable_schema'         => isset( $_POST['enable_schema'] ),
                'enable_emails'         => isset( $_POST['enable_emails'] ),
                'staff_email'           => sanitize_email( $_POST['staff_email'] ?? '' ),
                'popular_categories'    => array_map( 'intval', $_POST['popular_categories'] ?? [] ),
                'show_ask_button'       => isset( $_POST['show_ask_button'] ),
                'show_view_count'       => isset( $_POST['show_view_count'] ),
                'scholars_answered'     => array_filter( array_map( 'sanitize_text_field', explode( "\n", $_POST['scholars_answered'] ?? '' ) ) ),
                'scholars_authorized'   => array_filter( array_map( 'sanitize_text_field', explode( "\n", $_POST['scholars_authorized'] ?? '' ) ) ),
                'default_answered_by'   => sanitize_text_field( $_POST['default_answered_by'] ?? '' ),
                'default_authorized_by' => sanitize_text_field( $_POST['default_authorized_by'] ?? '' ),
            ];
            update_option( 'fms_settings', $settings );
            add_settings_error( 'fms_messages', 'fms_saved', 'Settings saved successfully.', 'updated' );
        }

        // Save design settings
        if ( isset( $_POST['fms_save_design'] ) ) {
            check_admin_referer( 'fms_design_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;

            $fields = array_keys( FMS_Defaults::design() );
            $design = [];
            foreach ( $fields as $f ) {
                if ( $f === 'dark_mode' || $f === 'dir_section_shadow' || $f === 'single_section_shadow' || $f === 'sfp_q_shadow' || $f === 'sfp_a_shadow' || $f === 'sfp_sb_shadow' || $f === 'sfp_nav_shadow' || $f === 'auth_card_shadow' || $f === 'aq_form_shadow' || $f === 'sfp_lang_detect' ) {
                    $design[ $f ] = isset( $_POST[ $f ] );
                } else {
                    $design[ $f ] = sanitize_text_field( wp_unslash( $_POST[ $f ] ?? '' ) );
                }
            }
            update_option( 'fms_design', $design );
            add_settings_error( 'fms_messages', 'fms_saved', 'Design settings saved.', 'updated' );
        }

        // Manual: clear the multilingual typography render cache
        if ( isset( $_POST['fms_clear_typo_cache'] ) ) {
            check_admin_referer( 'fms_fonts_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;
            $n = self::clear_typography_cache();
            add_settings_error( 'fms_messages', 'fms_typo_cleared', "Typography cache cleared for {$n} fatwa(s).", 'updated' );
        }

        // Save page assignments
        if ( isset( $_POST['fms_save_pages'] ) ) {
            check_admin_referer( 'fms_pages_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;

            $page_keys = array_keys( FMS_Defaults::pages() );
            $pages = [];
            foreach ( $page_keys as $key ) {
                $pages[ $key ] = intval( $_POST[ "page_{$key}" ] ?? 0 );
            }
            update_option( 'fms_pages', $pages );
            add_settings_error( 'fms_messages', 'fms_saved', 'Page assignments saved.', 'updated' );
        }

        // Auto-create pages
        if ( isset( $_POST['fms_create_pages'] ) ) {
            check_admin_referer( 'fms_wizard_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;

            $page_defs = FMS_Defaults::pages();
            $pages = get_option( 'fms_pages', [] );

            foreach ( $page_defs as $key => $def ) {
                if ( ! empty( $pages[ $key ] ) && get_post( $pages[ $key ] ) ) {
                    continue; // Already exists
                }
                $page_id = wp_insert_post([
                    'post_title'   => $def['title'],
                    'post_content' => $def['shortcode'],
                    'post_status'  => 'publish',
                    'post_type'    => 'page',
                ]);
                if ( $page_id && ! is_wp_error( $page_id ) ) {
                    $pages[ $key ] = $page_id;
                }
            }
            update_option( 'fms_pages', $pages );
            update_option( 'fms_wizard_completed', true );
            add_settings_error( 'fms_messages', 'fms_created', 'All pages created and assigned successfully!', 'updated' );
        }

        // Support form
        if ( isset( $_POST['fms_send_support'] ) ) {
            check_admin_referer( 'fms_support_nonce' );
            if ( ! current_user_can( 'manage_options' ) ) return;

            $name    = sanitize_text_field( $_POST['support_name'] ?? '' );
            $email   = sanitize_email( $_POST['support_email'] ?? '' );
            $subject = sanitize_text_field( $_POST['support_subject'] ?? '' );
            $message = sanitize_textarea_field( $_POST['support_message'] ?? '' );

            if ( $name && $email && $subject && $message ) {
                $body = "Name: {$name}\nEmail: {$email}\n\n{$message}";
                $sent = wp_mail( 'info@kanzooglobal.com', "FMS Support: {$subject}", $body, [
                    "From: {$name} <{$email}>",
                    "Reply-To: {$email}",
                ]);
                if ( $sent ) {
                    add_settings_error( 'fms_messages', 'fms_sent', 'Support message sent successfully!', 'updated' );
                } else {
                    add_settings_error( 'fms_messages', 'fms_error', 'Failed to send message. Please try again.', 'error' );
                }
            } else {
                add_settings_error( 'fms_messages', 'fms_error', 'Please fill in all fields.', 'error' );
            }
        }
    }

    public static function render_settings_page(): void {
        $tab = sanitize_text_field( $_GET['tab'] ?? 'general' );
        include FMS_PLUGIN_DIR . 'admin/views/settings.php';
    }

    public static function render_wizard_page(): void {
        include FMS_PLUGIN_DIR . 'admin/views/wizard.php';
    }

    public static function render_shortcodes_page(): void {
        include FMS_PLUGIN_DIR . 'admin/views/shortcodes.php';
    }

    public static function render_import_export_page(): void {
        include FMS_PLUGIN_DIR . 'admin/views/import-export.php';
    }

    public static function render_support_page(): void {
        include FMS_PLUGIN_DIR . 'admin/views/support.php';
    }

    // =========================================================
    // Fatwa CPT Admin List — Custom Columns & Status Views
    // =========================================================

    /**
     * Custom columns for fatwa CPT admin list
     */
    public static function fatwa_columns( array $columns ): array {
        $new = [];
        $new['cb']                      = $columns['cb'] ?? '<input type="checkbox" />';
        $new['title']                   = 'Question';
        $new['fatwa_id']                = 'Fatwa ID';
        $new['taxonomy-fatwa_category'] = 'Category';
        $new['fatwa_status']            = 'Status';
        $new['fatwa_views']             = 'Views';
        $new['author']                  = 'Asked By';
        $new['date']                    = 'Date';
        return $new;
    }

    /**
     * Render custom column content
     */
    public static function fatwa_column_content( string $column, int $post_id ): void {
        switch ( $column ) {
            case 'fatwa_id':
                $fid = get_post_meta( $post_id, 'fatwa_id', true );
                echo '<code>' . esc_html( is_string( $fid ) ? $fid : '' ) . '</code>';
                break;

            case 'fatwa_status':
                $status = get_post_meta( $post_id, 'status_workflow', true );
                $status = is_string( $status ) ? $status : 'pending';
                if ( $status === 'answered' ) {
                    echo '<span style="display:inline-flex;align-items:center;padding:3px 10px;background:#dcfce7;color:#166534;border-radius:20px;font-size:12px;font-weight:600">Published</span>';
                } else {
                    echo '<span style="display:inline-flex;align-items:center;padding:3px 10px;background:#fef3c7;color:#92400e;border-radius:20px;font-size:12px;font-weight:600">Pending</span>';
                }
                break;

            case 'fatwa_views':
                $views = intval( get_post_meta( $post_id, 'fms_view_count', true ) );
                $formatted = $views >= 1000 ? number_format( $views / 1000, $views >= 10000 ? 0 : 1 ) . 'K' : $views;
                echo '<span style="font-weight:500;color:#6b7280">' . esc_html( $formatted ) . '</span>';
                break;
        }
    }

    /**
     * Replace WordPress default status views with FMS workflow views
     */
    public static function fatwa_status_views( array $views ): array {
        global $wpdb;

        // Remove confusing default views (Published, Draft, Private)
        unset( $views['publish'], $views['draft'], $views['private'], $views['trash'] );

        $total    = intval( $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'fatwa' AND post_status = 'publish'" ) );
        $pending  = intval( $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->postmeta} m ON p.ID = m.post_id
                 WHERE p.post_type = 'fatwa' AND p.post_status = 'publish'
                 AND m.meta_key = 'status_workflow' AND m.meta_value = %s",
                'pending'
            )
        ) );
        $answered = intval( $wpdb->get_var(
            $wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->posts} p
                 INNER JOIN {$wpdb->postmeta} m ON p.ID = m.post_id
                 WHERE p.post_type = 'fatwa' AND p.post_status = 'publish'
                 AND m.meta_key = 'status_workflow' AND m.meta_value = %s",
                'answered'
            )
        ) );

        $current = sanitize_text_field( $_GET['fms_status'] ?? '' );
        $base    = admin_url( 'edit.php?post_type=fatwa' );

        $new_views = [];
        $new_views['all']      = '<a href="' . esc_url( $base ) . '"'
            . ( ! $current ? ' class="current"' : '' )
            . '>All <span class="count">(' . $total . ')</span></a>';

        $new_views['pending']  = '<a href="' . esc_url( add_query_arg( 'fms_status', 'pending', $base ) ) . '"'
            . ( $current === 'pending' ? ' class="current"' : '' )
            . '>Pending <span class="count">(' . $pending . ')</span></a>';

        $new_views['answered'] = '<a href="' . esc_url( add_query_arg( 'fms_status', 'answered', $base ) ) . '"'
            . ( $current === 'answered' ? ' class="current"' : '' )
            . '>Published <span class="count">(' . $answered . ')</span></a>';

        // Sorting shortcuts
        $order_param = sanitize_text_field( $_GET['orderby'] ?? '' );
        $order_dir   = sanitize_text_field( $_GET['order'] ?? '' );

        $most_url  = add_query_arg( [ 'orderby' => 'fatwa_views', 'order' => 'desc' ], $base );
        $least_url = add_query_arg( [ 'orderby' => 'fatwa_views', 'order' => 'asc' ], $base );

        $new_views['most_viewed']  = '<a href="' . esc_url( $most_url ) . '"'
            . ( $order_param === 'fatwa_views' && $order_dir === 'desc' ? ' class="current"' : '' )
            . '>Most Viewed</a>';

        $new_views['least_viewed'] = '<a href="' . esc_url( $least_url ) . '"'
            . ( $order_param === 'fatwa_views' && $order_dir === 'asc' ? ' class="current"' : '' )
            . '>Least Viewed</a>';

        return $new_views;
    }

    /**
     * Filter fatwa list by workflow status when fms_status param is present
     */
    public static function fatwa_filter_by_status( $query ): void {
        if ( ! is_admin() || ! $query->is_main_query() ) {
            return;
        }

        $post_type = $query->get( 'post_type' );
        if ( $post_type !== 'fatwa' ) {
            return;
        }

        // Status filter
        $status = sanitize_text_field( $_GET['fms_status'] ?? '' );
        if ( in_array( $status, [ 'pending', 'answered' ], true ) ) {
            $meta = $query->get( 'meta_query' ) ?: [];
            $meta[] = [
                'key'   => 'status_workflow',
                'value' => $status,
            ];
            $query->set( 'meta_query', $meta );
        }

        // Views sorting
        $orderby = $query->get( 'orderby' );
        if ( $orderby === 'fatwa_views' ) {
            $query->set( 'meta_key', 'fms_view_count' );
            $query->set( 'orderby', 'meta_value_num' );
        }
    }

    /**
     * Make Fatwa ID column sortable
     */
    public static function fatwa_sortable_columns( array $columns ): array {
        $columns['fatwa_id'] = 'fatwa_id';
        $columns['fatwa_views'] = 'fatwa_views';
        return $columns;
    }

    /**
     * Clean up row actions — remove Quick Edit to avoid WP status confusion
     */
    public static function fatwa_row_actions( array $actions, $post ): array {
        if ( ! is_object( $post ) || ( $post->post_type ?? '' ) !== 'fatwa' ) {
            return $actions;
        }
        unset( $actions['inline hide-if-no-js'] );
        return $actions;
    }

    /** Clear the cached processed question/answer HTML for all fatwas. Returns the count cleared. */
    private static function clear_typography_cache(): int {
        global $wpdb;
        $ids = $wpdb->get_col(
            "SELECT DISTINCT post_id FROM {$wpdb->postmeta}
             WHERE meta_key IN ( '_fms_typo_answer_hash', '_fms_typo_question_hash', '_fms_typo_hash' )"
        );
        $keys = [
            '_fms_typo_answer_hash', '_fms_typo_answer_html',
            '_fms_typo_question_hash', '_fms_typo_question_html',
            '_fms_typo_hash', '_fms_typo_html', // legacy (pre-slot) keys
        ];
        $n = 0;
        foreach ( (array) $ids as $id ) {
            foreach ( $keys as $k ) {
                delete_post_meta( (int) $id, $k );
            }
            $n++;
        }
        return $n;
    }
}
