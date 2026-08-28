<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Ajax {

    /** Search term shared with the posts_clauses search filter (directory, staff dashboard, export). */
    private static string $dir_search = '';

    public static function init(): void {
        // Public AJAX
        add_action( 'wp_ajax_fms_directory_fetch', [ __CLASS__, 'directory_fetch' ] );
        add_action( 'wp_ajax_nopriv_fms_directory_fetch', [ __CLASS__, 'directory_fetch' ] );

        // Auth AJAX
        add_action( 'wp_ajax_fms_submit_question', [ __CLASS__, 'submit_question' ] );
        add_action( 'wp_ajax_fms_login', [ __CLASS__, 'login' ] );
        add_action( 'wp_ajax_nopriv_fms_login', [ __CLASS__, 'login' ] );
        add_action( 'wp_ajax_fms_register', [ __CLASS__, 'register' ] );
        add_action( 'wp_ajax_nopriv_fms_register', [ __CLASS__, 'register' ] );

        // Forgot password
        add_action( 'wp_ajax_nopriv_fms_forgot_send', [ __CLASS__, 'forgot_send' ] );
        add_action( 'wp_ajax_nopriv_fms_forgot_verify', [ __CLASS__, 'forgot_verify' ] );
        add_action( 'wp_ajax_nopriv_fms_forgot_reset', [ __CLASS__, 'forgot_reset' ] );

        // Fatwa ID uniqueness check
        add_action( 'wp_ajax_fms_check_fatwa_id', [ __CLASS__, 'check_fatwa_id' ] );

        // User dashboard
        add_action( 'wp_ajax_fms_user_fatwas', [ __CLASS__, 'user_fatwas' ] );

        // Staff AJAX
        add_action( 'wp_ajax_fms_staff_fatwas', [ __CLASS__, 'staff_fatwas' ] );
        add_action( 'wp_ajax_fms_staff_get_fatwa', [ __CLASS__, 'staff_get_fatwa' ] );
        add_action( 'wp_ajax_fms_staff_save_answer', [ __CLASS__, 'staff_save_answer' ] );
        add_action( 'wp_ajax_fms_staff_category_action', [ __CLASS__, 'staff_category_action' ] );
        add_action( 'wp_ajax_fms_staff_stats', [ __CLASS__, 'staff_stats' ] );
        add_action( 'wp_ajax_fms_staff_analytics', [ __CLASS__, 'staff_analytics_data' ] );
        add_action( 'wp_ajax_fms_staff_add_fatwa', [ __CLASS__, 'staff_add_fatwa' ] );
        add_action( 'wp_ajax_fms_staff_export', [ __CLASS__, 'staff_export' ] );
        add_action( 'wp_ajax_fms_staff_edit_question', [ __CLASS__, 'staff_edit_question' ] );

        // Category search
        add_action( 'wp_ajax_fms_search_categories', [ __CLASS__, 'search_categories' ] );
        add_action( 'wp_ajax_nopriv_fms_search_categories', [ __CLASS__, 'search_categories' ] );

        // Import/Export
        add_action( 'wp_ajax_fms_export_csv', [ __CLASS__, 'export_csv' ] );
        add_action( 'wp_ajax_fms_import_csv', [ __CLASS__, 'import_csv' ] );
        add_action( 'wp_ajax_fms_generate_views', [ __CLASS__, 'generate_views' ] );
        add_action( 'wp_ajax_fms_clear_views', [ __CLASS__, 'clear_views' ] );
    }

    private static function safe( $val ): string {
        return is_string( $val ) ? $val : '';
    }

    /**
     * Sanitize answer HTML — preserves all formatting from the WYSIWYG editor.
     * Unlike wp_kses_post, this explicitly allows style/dir attributes on all block elements
     * and permits all CSS properties used by the editor (text-align, font-family, direction).
     */
    private static function sanitize_answer( string $html ): string {
        // Ensure magic quotes are removed before parsing HTML
        $html = wp_unslash( $html );
        // Note: 'lang' is allowed on block/inline tags so explicit language marks (English /
        // Arabic / Urdu) applied in the editor survive save. Without this they are stripped.
        $allowed = [
            'p'          => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'div'        => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'span'       => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'strong'     => [],
            'b'          => [],
            'em'         => [],
            'i'          => [],
            'u'          => [],
            'br'         => [],
            'ul'         => [ 'style' => true ],
            'ol'         => [ 'style' => true ],
            'li'         => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'blockquote' => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'h1'         => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'h2'         => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'h3'         => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'h4'         => [ 'style' => true, 'dir' => true, 'class' => true, 'lang' => true ],
            'a'          => [ 'href' => true, 'title' => true, 'target' => true, 'rel' => true ],
        ];

        // Allow all CSS properties the editor uses
        $css_filter = function( $styles ) {
            return array_merge( $styles, [
                'text-align', 'direction', 'font-family', 'font-size',
                'font-weight', 'font-style', 'line-height', 'color',
                'background-color', 'margin', 'padding',
            ]);
        };
        add_filter( 'safe_style_css', $css_filter, 99 );

        $clean = wp_kses( $html, $allowed );

        remove_filter( 'safe_style_css', $css_filter, 99 );

        return $clean;
    }

    /**
     * Directory: fetch fatwas with search, category, pagination
     */
    public static function directory_fetch(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        $search   = sanitize_text_field( $_POST['search'] ?? '' );
        $category = intval( $_POST['category'] ?? 0 );
        $page     = max( 1, intval( $_POST['page'] ?? 1 ) );
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $per_page = intval( $settings['per_page'] ?? 10 );

        $args = [
            'post_type'      => 'fatwa',
            'post_status'    => 'publish',
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'meta_query'     => [
                [
                    'key'   => 'status_workflow',
                    'value' => 'answered',
                ],
            ],
        ];

        // Custom search across title, question (post_content), answer_html and fatwa_id meta.
        // Uses posts_clauses instead of WP_Query's `s` so a match in the answer alone still returns
        // the fatwa (the answer lives in post meta, which `s` never searches).
        $searching = ( $search !== '' );
        if ( $searching ) {
            self::$dir_search = $search;
            add_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10, 2 );
        }

        if ( $category ) {
            $args['tax_query'] = [
                [
                    'taxonomy' => 'fatwa_category',
                    'field'    => 'term_id',
                    'terms'    => $category,
                ],
            ];
        }

        $query = new \WP_Query( $args );

        if ( $searching ) {
            remove_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10 );
            self::$dir_search = '';
        }

        $fatwas = [];

        if ( $query->have_posts() ) {
            while ( $query->have_posts() ) {
                $query->the_post();
                $id = get_the_ID();
                $cats = get_the_terms( $id, 'fatwa_category' );
                $cat_names = [];
                if ( $cats && ! is_wp_error( $cats ) ) {
                    foreach ( $cats as $cat ) {
                        $cat_names[] = [
                            'id'   => $cat->term_id,
                            'name' => html_entity_decode( $cat->name, ENT_QUOTES, 'UTF-8' ),
                            'slug' => $cat->slug,
                        ];
                    }
                }
                $fatwa_id = self::safe( get_post_meta( $id, 'fatwa_id', true ) );
                $asked    = self::safe( get_post_meta( $id, 'asked_date', true ) );

                $fatwas[] = [
                    'id'         => $id,
                    'fatwa_id'   => $fatwa_id,
                    'title'      => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
                    'excerpt'    => html_entity_decode( wp_trim_words( get_the_excerpt(), 25, '...' ), ENT_QUOTES, 'UTF-8' ),
                    'date'       => $asked ?: get_the_date( $settings['date_format'] ?? 'M d, Y' ),
                    'permalink'  => get_permalink(),
                    'categories' => $cat_names,
                    'views'      => intval( get_post_meta( $id, 'fms_view_count', true ) ),
                ];
            }
            wp_reset_postdata();
        }

        wp_send_json_success([
            'fatwas'     => $fatwas,
            'total'      => $query->found_posts,
            'pages'      => $query->max_num_pages,
            'current'    => $page,
        ]);
    }

    /**
     * Extend the directory query to search the answer body and Fatwa ID in addition to
     * the title and question. Scoped: only active while directory_fetch is running.
     */
    public static function directory_search_clauses( array $clauses, \WP_Query $q ): array {
        global $wpdb;

        $term = self::$dir_search;
        if ( $term === '' ) {
            return $clauses;
        }

        $like = '%' . $wpdb->esc_like( $term ) . '%';

        // Join the answer_html and fatwa_id meta rows for this search only (unique aliases).
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} fms_s_ans ON ( {$wpdb->posts}.ID = fms_s_ans.post_id AND fms_s_ans.meta_key = 'answer_html' )";
        $clauses['join'] .= " LEFT JOIN {$wpdb->postmeta} fms_s_fid ON ( {$wpdb->posts}.ID = fms_s_fid.post_id AND fms_s_fid.meta_key = 'fatwa_id' )";

        $clauses['where'] .= $wpdb->prepare(
            " AND ( {$wpdb->posts}.post_title LIKE %s"
            . " OR {$wpdb->posts}.post_content LIKE %s"
            . " OR fms_s_ans.meta_value LIKE %s"
            . " OR fms_s_fid.meta_value LIKE %s )",
            $like, $like, $like, $like
        );

        // The answer_html/status joins can multiply rows — dedupe.
        $clauses['groupby'] = "{$wpdb->posts}.ID";

        return $clauses;
    }

    /**
     * Submit a new question
     */
    public static function submit_question(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        if ( ! is_user_logged_in() ) {
            wp_send_json_error( 'You must be logged in.' );
        }

        // Rate limit: max 5 questions per hour per user
        $user_id = get_current_user_id();
        $throttle_key = 'fms_ask_throttle_' . $user_id;
        $count = intval( get_transient( $throttle_key ) );
        if ( $count >= 5 ) {
            wp_send_json_error( 'You are submitting questions too frequently. Please wait a while before trying again.' );
        }
        set_transient( $throttle_key, $count + 1, HOUR_IN_SECONDS );

        $title    = sanitize_text_field( $_POST['title'] ?? '' );
        $question = sanitize_textarea_field( $_POST['question'] ?? '' );
        $cat_id   = intval( $_POST['category_id'] ?? 0 );
        $cat_new  = sanitize_text_field( $_POST['category_new'] ?? '' );

        if ( ! $title || ! $question ) {
            wp_send_json_error( 'Title and question are required.' );
        }

        $user = wp_get_current_user();

        $post_id = wp_insert_post([
            'post_type'    => 'fatwa',
            'post_title'   => $title,
            'post_content' => $question,
            'post_status'  => 'draft', // Stays draft until staff answers and publishes
            'post_author'  => $user->ID,
        ]);

        if ( is_wp_error( $post_id ) ) {
            wp_send_json_error( 'Failed to submit question.' );
        }

        // Generate fatwa ID
        $fatwa_id = Post_Types::generate_fatwa_id( $post_id );
        update_post_meta( $post_id, 'fatwa_id', $fatwa_id );
        update_post_meta( $post_id, 'asked_date', current_time( 'Y-m-d H:i:s' ) );
        update_post_meta( $post_id, 'status_workflow', 'pending' );

        // Handle category
        if ( $cat_id > 0 ) {
            wp_set_object_terms( $post_id, $cat_id, 'fatwa_category' );
        } elseif ( $cat_new ) {
            update_post_meta( $post_id, 'suggested_category_text', $cat_new );
            update_post_meta( $post_id, 'suggested_category_status', 'pending' );
        }

        // Notify staff
        Email::notify_staff_new_question( $post_id, $title, $user->display_name );

        wp_send_json_success([
            'message'  => 'Your question has been submitted successfully! You can track it in your dashboard.',
            'fatwa_id' => $fatwa_id,
        ]);
    }

    /**
     * Login
     */
    public static function login(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        // Rate limit: max 10 login attempts per hour per IP
        $ip = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' );
        $throttle_key = 'fms_login_throttle_' . md5( $ip );
        $count = intval( get_transient( $throttle_key ) );
        if ( $count >= 10 ) {
            wp_send_json_error( 'Too many login attempts. Please try again later.' );
        }
        set_transient( $throttle_key, $count + 1, HOUR_IN_SECONDS );

        $username = sanitize_text_field( $_POST['username'] ?? '' );
        $password = $_POST['password'] ?? '';
        $remember = ! empty( $_POST['remember'] );

        if ( ! $username || ! $password ) {
            wp_send_json_error( 'Please enter your username and password.' );
        }

        $user = wp_signon([
            'user_login'    => $username,
            'user_password' => $password,
            'remember'      => $remember,
        ]);

        if ( is_wp_error( $user ) ) {
            wp_send_json_error( 'Invalid username or password.' );
        }

        $pages = get_option( 'fms_pages', [] );
        $redirect = ! empty( $pages['user_dashboard'] ) ? get_permalink( $pages['user_dashboard'] ) : home_url();

        // If staff, redirect to staff dashboard
        if ( user_can( $user, 'fms_manage_fatwas' ) && ! empty( $pages['staff_dashboard'] ) ) {
            $redirect = get_permalink( $pages['staff_dashboard'] );
        }

        // Honor redirect_to parameter (e.g. from Ask a Question page)
        $redirect_to = sanitize_text_field( $_POST['redirect_to'] ?? '' );
        if ( $redirect_to && wp_validate_redirect( $redirect_to ) ) {
            $redirect = $redirect_to;
        }

        wp_send_json_success([
            'message'  => 'Login successful! Redirecting...',
            'redirect' => $redirect,
        ]);
    }

    /**
     * Register
     */
    public static function register(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        // Rate limit: max 3 registrations per hour per IP
        $ip = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' );
        $throttle_key = 'fms_reg_throttle_' . md5( $ip );
        $count = intval( get_transient( $throttle_key ) );
        if ( $count >= 3 ) {
            wp_send_json_error( 'Too many registration attempts. Please try again later.' );
        }
        set_transient( $throttle_key, $count + 1, HOUR_IN_SECONDS );

        $name     = sanitize_text_field( $_POST['name'] ?? '' );
        $email    = sanitize_email( $_POST['email'] ?? '' );
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if ( ! $name || ! $email || ! $password ) {
            wp_send_json_error( 'All fields are required.' );
        }
        if ( $password !== $confirm ) {
            wp_send_json_error( 'Passwords do not match.' );
        }
        if ( strlen( $password ) < 6 ) {
            wp_send_json_error( 'Password must be at least 6 characters.' );
        }
        if ( email_exists( $email ) ) {
            wp_send_json_error( 'An account with this email already exists.' );
        }
        if ( username_exists( $email ) ) {
            wp_send_json_error( 'This username is already taken.' );
        }

        $user_id = wp_create_user( $email, $password, $email );
        if ( is_wp_error( $user_id ) ) {
            wp_send_json_error( 'Registration failed. Please try again.' );
        }

        wp_update_user([
            'ID'           => $user_id,
            'display_name' => $name,
            'first_name'   => $name,
            'role'         => 'fms_user',
        ]);

        // Auto login
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id );

        $pages = get_option( 'fms_pages', [] );
        $redirect = ! empty( $pages['user_dashboard'] ) ? get_permalink( $pages['user_dashboard'] ) : home_url();

        wp_send_json_success([
            'message'  => 'Registration successful! Redirecting...',
            'redirect' => $redirect,
        ]);
    }

    /**
     * User dashboard: fetch user's own fatwas
     */
    public static function user_fatwas(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! is_user_logged_in() ) wp_send_json_error( 'Not logged in.' );

        $page     = max( 1, intval( $_POST['page'] ?? 1 ) );
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $per_page = intval( $settings['per_page'] ?? 10 );

        $query = new \WP_Query([
            'post_type'      => 'fatwa',
            'post_status'    => [ 'publish', 'draft' ],
            'author'         => get_current_user_id(),
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ]);

        $fatwas = [];
        while ( $query->have_posts() ) {
            $query->the_post();
            $id = get_the_ID();
            $cats = get_the_terms( $id, 'fatwa_category' );
            $cat_name = ( $cats && ! is_wp_error( $cats ) ) ? html_entity_decode( $cats[0]->name, ENT_QUOTES, 'UTF-8' ) : '—';
            $status = self::safe( get_post_meta( $id, 'status_workflow', true ) ) ?: 'pending';

            $raw_date = self::safe( get_post_meta( $id, 'asked_date', true ) ) ?: get_the_date();
            $fatwas[] = [
                'id'         => $id,
                'fatwa_id'   => self::safe( get_post_meta( $id, 'fatwa_id', true ) ),
                'title'      => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
                'date'       => substr( trim( $raw_date ), 0, 10 ),
                'category'   => $cat_name,
                'status'     => $status,
                'permalink'  => $status === 'answered' ? get_permalink() : '',
            ];
        }
        wp_reset_postdata();

        wp_send_json_success([
            'fatwas'  => $fatwas,
            'total'   => $query->found_posts,
            'pages'   => $query->max_num_pages,
            'current' => $page,
        ]);
    }

    /**
     * Staff dashboard: fetch all fatwas
     */
    public static function staff_fatwas(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $page     = max( 1, intval( $_POST['page'] ?? 1 ) );
        $filter   = sanitize_text_field( $_POST['filter'] ?? 'all' );
        $search   = sanitize_text_field( $_POST['search'] ?? '' );
        $category = intval( $_POST['category'] ?? 0 );
        $date_from = sanitize_text_field( $_POST['date_from'] ?? '' );
        $date_to   = sanitize_text_field( $_POST['date_to'] ?? '' );
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $per_page = intval( $settings['per_page'] ?? 10 );

        $args = [
            'post_type'      => 'fatwa',
            'post_status'    => [ 'publish', 'draft' ],
            'posts_per_page' => $per_page,
            'paged'          => $page,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        // Search title, question, answer AND Fatwa ID (reuses the directory's custom clauses),
        // so staff can look a fatwa up by its SB-YYYY-ID code — the default `s` never searches meta.
        if ( $search ) {
            self::$dir_search = $search;
            add_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10, 2 );
        }

        if ( $category > 0 ) {
            $args['tax_query'] = [
                [ 'taxonomy' => 'fatwa_category', 'field' => 'term_id', 'terms' => $category ],
            ];
        }

        $meta_query = [];
        if ( $filter !== 'all' ) {
            $meta_query[] = [ 'key' => 'status_workflow', 'value' => $filter ];
        }
        if ( $date_from ) {
            $meta_query[] = [ 'key' => 'asked_date', 'value' => $date_from, 'compare' => '>=', 'type' => 'DATE' ];
        }
        if ( $date_to ) {
            $meta_query[] = [ 'key' => 'asked_date', 'value' => $date_to, 'compare' => '<=', 'type' => 'DATE' ];
        }
        if ( ! empty( $meta_query ) ) {
            $args['meta_query'] = $meta_query;
        }

        $query = new \WP_Query( $args );

        if ( $search ) {
            remove_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10 );
            self::$dir_search = '';
        }

        $fatwas = [];

        // Get staff dashboard page URL for answer links
        $dash_pages = get_option( 'fms_pages', [] );
        $dash_url = ! empty( $dash_pages['staff_dashboard'] ) ? get_permalink( $dash_pages['staff_dashboard'] ) : '';

        while ( $query->have_posts() ) {
            $query->the_post();
            $id = get_the_ID();
            $cats = get_the_terms( $id, 'fatwa_category' );
            $cat_name = ( $cats && ! is_wp_error( $cats ) ) ? html_entity_decode( $cats[0]->name, ENT_QUOTES, 'UTF-8' ) : '—';
            $status = self::safe( get_post_meta( $id, 'status_workflow', true ) ) ?: 'pending';
            $author = get_the_author();
            $suggested = self::safe( get_post_meta( $id, 'suggested_category_text', true ) );
            $suggested_status = self::safe( get_post_meta( $id, 'suggested_category_status', true ) );
            $raw_date = self::safe( get_post_meta( $id, 'asked_date', true ) ) ?: get_the_date();
            // Strip time — show only date portion
            $date_only = substr( trim( $raw_date ), 0, 10 );
            $answer_url = $dash_url ? add_query_arg( 'fms_answer', $id, $dash_url ) : '';

            $fatwas[] = [
                'id'                 => $id,
                'fatwa_id'           => self::safe( get_post_meta( $id, 'fatwa_id', true ) ),
                'title'              => html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
                'date'               => $date_only,
                'category'           => $cat_name,
                'status'             => $status,
                'author'             => $author,
                'suggested_category' => $suggested,
                'suggested_status'   => $suggested_status,
                'permalink'          => get_permalink(),
                'answer_url'         => $answer_url,
            ];
        }
        wp_reset_postdata();

        wp_send_json_success([
            'fatwas'  => $fatwas,
            'total'   => $query->found_posts,
            'pages'   => $query->max_num_pages,
            'current' => $page,
        ]);
    }

    /**
     * Staff: get single fatwa for answering
     */
    public static function staff_get_fatwa(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $post_id = intval( $_POST['fatwa_id'] ?? 0 );
        $post = get_post( $post_id );
        if ( ! $post || $post->post_type !== 'fatwa' ) {
            wp_send_json_error( 'Fatwa not found.' );
        }

        $cats = get_the_terms( $post_id, 'fatwa_category' );
        $cat_id = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->term_id : 0;
        $cat_name = ( $cats && ! is_wp_error( $cats ) ) ? html_entity_decode( $cats[0]->name, ENT_QUOTES, 'UTF-8' ) : '';

        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );

        wp_send_json_success([
            'id'                    => $post_id,
            'fatwa_id'              => self::safe( get_post_meta( $post_id, 'fatwa_id', true ) ),
            'title'                 => $post->post_title,
            'question'              => $post->post_content,
            'answer_html'           => self::safe( get_post_meta( $post_id, 'answer_html', true ) ),
            'status'                => self::safe( get_post_meta( $post_id, 'status_workflow', true ) ),
            'category_id'           => $cat_id,
            'category_name'         => $cat_name,
            'suggested_category'    => self::safe( get_post_meta( $post_id, 'suggested_category_text', true ) ),
            'suggested_status'      => self::safe( get_post_meta( $post_id, 'suggested_category_status', true ) ),
            'author_name'           => get_the_author_meta( 'display_name', $post->post_author ),
            'asked_date'            => self::safe( get_post_meta( $post_id, 'asked_date', true ) ),
            'answered_by_name'      => self::safe( get_post_meta( $post_id, 'fms_answered_by_name', true ) ),
            'authorized_by_name'    => self::safe( get_post_meta( $post_id, 'fms_authorized_by_name', true ) ),
            'scholars_answered'     => $settings['scholars_answered'] ?? [],
            'scholars_authorized'   => $settings['scholars_authorized'] ?? [],
            'default_answered_by'   => $settings['default_answered_by'] ?? '',
            'default_authorized_by' => $settings['default_authorized_by'] ?? '',
        ]);
    }

    /**
     * Staff: save answer and publish fatwa
     */
    public static function staff_save_answer(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $post_id         = intval( $_POST['fatwa_id'] ?? 0 );
        $answer          = self::sanitize_answer( wp_unslash( $_POST['answer_html'] ?? '' ) );
        $cat_id          = intval( $_POST['category_id'] ?? 0 );
        $answered_name   = sanitize_text_field( $_POST['answered_by_name'] ?? '' );
        $authorized_name = sanitize_text_field( $_POST['authorized_by_name'] ?? '' );
        $custom_fid      = sanitize_text_field( $_POST['custom_fatwa_id'] ?? '' );

        if ( ! $post_id || ! $answer ) {
            wp_send_json_error( 'Fatwa ID and answer are required.' );
        }

        $post = get_post( $post_id );
        if ( ! $post || $post->post_type !== 'fatwa' ) {
            wp_send_json_error( 'Fatwa not found.' );
        }

        // Validate custom fatwa ID uniqueness
        if ( $custom_fid ) {
            $existing = get_posts([
                'post_type'      => 'fatwa',
                'post_status'    => 'any',
                'posts_per_page' => 1,
                'meta_query'     => [
                    [ 'key' => 'fatwa_id', 'value' => $custom_fid ],
                ],
                'fields'         => 'ids',
            ]);
            if ( ! empty( $existing ) && $existing[0] !== $post_id ) {
                wp_send_json_error( 'This Fatwa ID already exists. Please use a different Fatwa ID.' );
            }
            update_post_meta( $post_id, 'fatwa_id', $custom_fid );
        }

        // Fallback to defaults if names not provided
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        if ( ! $answered_name ) {
            $answered_name = $settings['default_answered_by'] ?? '';
        }
        if ( ! $authorized_name ) {
            $authorized_name = $settings['default_authorized_by'] ?? '';
        }

        update_post_meta( $post_id, 'answer_html', $answer );
        update_post_meta( $post_id, 'status_workflow', 'answered' );
        update_post_meta( $post_id, 'answered_by', get_current_user_id() );
        update_post_meta( $post_id, 'answered_at', current_time( 'Y-m-d H:i:s' ) );
        update_post_meta( $post_id, 'fms_answered_by_name', $answered_name );
        update_post_meta( $post_id, 'fms_authorized_by_name', $authorized_name );

        // Publish the post so it becomes publicly accessible
        wp_update_post([
            'ID'          => $post_id,
            'post_status' => 'publish',
        ]);

        if ( $cat_id > 0 ) {
            wp_set_object_terms( $post_id, $cat_id, 'fatwa_category' );
        }

        // Auto-add new names to scholar lists if not already present
        $settings_dirty = false;
        if ( $answered_name ) {
            $list = $settings['scholars_answered'] ?? [];
            if ( ! in_array( $answered_name, $list, true ) ) {
                $list[] = $answered_name;
                $settings['scholars_answered'] = $list;
                $settings_dirty = true;
            }
        }
        if ( $authorized_name ) {
            $list = $settings['scholars_authorized'] ?? [];
            if ( ! in_array( $authorized_name, $list, true ) ) {
                $list[] = $authorized_name;
                $settings['scholars_authorized'] = $list;
                $settings_dirty = true;
            }
        }
        if ( $settings_dirty ) {
            update_option( 'fms_settings', $settings );
        }

        // Notify user
        Email::notify_user_answered( $post_id );

        wp_send_json_success([ 'message' => 'Fatwa answered and published successfully!' ]);
    }

    /**
     * Staff: handle suggested category actions
     */
    public static function staff_category_action(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $post_id = intval( $_POST['fatwa_id'] ?? 0 );
        $action  = sanitize_text_field( $_POST['cat_action'] ?? '' );
        $text    = sanitize_text_field( $_POST['category_text'] ?? '' );

        if ( ! $post_id ) {
            wp_send_json_error( 'Missing fatwa ID.' );
        }

        switch ( $action ) {
            case 'approve':
                // Create the category and assign it
                $term = wp_insert_term( $text, 'fatwa_category' );
                if ( ! is_wp_error( $term ) ) {
                    wp_set_object_terms( $post_id, $term['term_id'], 'fatwa_category' );
                    update_post_meta( $post_id, 'suggested_category_status', 'approved' );
                    wp_send_json_success([
                        'message' => 'Category created and assigned.',
                        'term_id' => $term['term_id'],
                    ]);
                } else {
                    // Category might already exist
                    $existing = get_term_by( 'name', $text, 'fatwa_category' );
                    if ( $existing ) {
                        wp_set_object_terms( $post_id, $existing->term_id, 'fatwa_category' );
                        update_post_meta( $post_id, 'suggested_category_status', 'approved' );
                        wp_send_json_success([
                            'message' => 'Existing category assigned.',
                            'term_id' => $existing->term_id,
                        ]);
                    }
                    wp_send_json_error( 'Failed to create category.' );
                }
                break;

            case 'reject':
                update_post_meta( $post_id, 'suggested_category_status', 'rejected' );
                wp_send_json_success([ 'message' => 'Suggested category rejected.' ]);
                break;

            default:
                wp_send_json_error( 'Invalid action.' );
        }
    }

    /**
     * Staff stats
     */
    public static function staff_stats(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) wp_send_json_error( 'Unauthorized.' );

        global $wpdb;
        $total = intval( $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='fatwa' AND post_status IN ('publish','draft')" ) );
        $answered = intval( $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} pm ON p.ID=pm.post_id AND pm.meta_key='status_workflow' WHERE p.post_type='fatwa' AND p.post_status IN ('publish','draft') AND pm.meta_value=%s", 'answered'
        ) ) );
        $pending = $total - $answered;
        $month_start = gmdate( 'Y-m-01 00:00:00' );
        $this_month = intval( $wpdb->get_var( $wpdb->prepare(
            "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type='fatwa' AND post_status IN ('publish','draft') AND post_date >= %s", $month_start
        ) ) );
        $categories = intval( wp_count_terms([ 'taxonomy' => 'fatwa_category', 'hide_empty' => false ]) );

        wp_send_json_success([
            'total'      => $total,
            'answered'   => $answered,
            'pending'    => $pending,
            'this_month' => $this_month,
            'categories' => $categories,
        ]);
    }

    /**
     * Staff analytics: comprehensive data
     */
    public static function staff_analytics_data(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) wp_send_json_error( 'Unauthorized.' );

        global $wpdb;
        $range = sanitize_text_field( $_POST['range'] ?? 'all' );

        // Build date constraint
        $date_where = '';
        $now = current_time( 'Y-m-d H:i:s' );
        if ( $range === '7d' ) {
            $date_where = $wpdb->prepare( " AND p.post_date >= %s", gmdate( 'Y-m-d 00:00:00', strtotime( '-7 days' ) ) );
        } elseif ( $range === '30d' ) {
            $date_where = $wpdb->prepare( " AND p.post_date >= %s", gmdate( 'Y-m-d 00:00:00', strtotime( '-30 days' ) ) );
        } elseif ( $range === 'year' ) {
            $date_where = $wpdb->prepare( " AND p.post_date >= %s", gmdate( 'Y-01-01 00:00:00' ) );
        }

        $base_where = "p.post_type='fatwa' AND p.post_status IN ('publish','draft')";

        // Hero stats
        $total = intval( $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where} {$date_where}" ) );
        $answered = intval( $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} pm ON p.ID=pm.post_id AND pm.meta_key='status_workflow' AND pm.meta_value='answered' WHERE {$base_where} {$date_where}" ) );
        $pending = $total - $answered;
        $answer_rate = $total > 0 ? round( ( $answered / $total ) * 100, 1 ) : 0;

        // This month
        $month_start = gmdate( 'Y-m-01 00:00:00' );
        $this_month = intval( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where} AND p.post_date >= %s", $month_start ) ) );
        $last_month_start = gmdate( 'Y-m-01 00:00:00', strtotime( 'first day of last month' ) );
        $last_month_end = gmdate( 'Y-m-t 23:59:59', strtotime( 'last month' ) );
        $last_month = intval( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where} AND p.post_date >= %s AND p.post_date <= %s", $last_month_start, $last_month_end ) ) );

        // Avg per month (based on months with data)
        $months_active = intval( $wpdb->get_var( "SELECT COUNT(DISTINCT DATE_FORMAT(p.post_date, '%Y-%m')) FROM {$wpdb->posts} p WHERE {$base_where}" ) );
        $total_all = intval( $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where}" ) );
        $avg_per_month = $months_active > 0 ? round( $total_all / $months_active, 1 ) : 0;

        // Avg response time (days between post_date and answered_at meta)
        $avg_response = $wpdb->get_var( "SELECT AVG(DATEDIFF(am.meta_value, p.post_date)) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} am ON p.ID=am.post_id AND am.meta_key='answered_at' WHERE {$base_where} {$date_where} AND am.meta_value IS NOT NULL AND am.meta_value != ''" );
        $avg_response_days = $avg_response !== null ? round( floatval( $avg_response ), 1 ) : null;

        // Monthly data (last 12 months)
        $monthly = $wpdb->get_results( "SELECT DATE_FORMAT(p.post_date, '%Y-%m') as month, COUNT(*) as total, SUM(CASE WHEN pm.meta_value='answered' THEN 1 ELSE 0 END) as answered FROM {$wpdb->posts} p LEFT JOIN {$wpdb->postmeta} pm ON p.ID=pm.post_id AND pm.meta_key='status_workflow' WHERE {$base_where} AND p.post_date >= DATE_SUB(NOW(), INTERVAL 12 MONTH) GROUP BY month ORDER BY month ASC", ARRAY_A );

        // Category distribution (top 10)
        $cat_data = $wpdb->get_results( "SELECT t.name, COUNT(*) as cnt FROM {$wpdb->term_relationships} tr INNER JOIN {$wpdb->term_taxonomy} tt ON tr.term_taxonomy_id=tt.term_taxonomy_id AND tt.taxonomy='fatwa_category' INNER JOIN {$wpdb->terms} t ON tt.term_id=t.term_id INNER JOIN {$wpdb->posts} p ON tr.object_id=p.ID AND {$base_where} {$date_where} GROUP BY t.term_id ORDER BY cnt DESC LIMIT 10", ARRAY_A );

        // Decode HTML entities in category names
        if ( $cat_data ) {
            foreach ( $cat_data as &$row ) {
                $row['name'] = html_entity_decode( $row['name'], ENT_QUOTES, 'UTF-8' );
            }
            unset( $row );
        }

        // Insights
        $busiest_cat = ! empty( $cat_data ) ? $cat_data[0]['name'] : '—';
        $busiest_cnt = ! empty( $cat_data ) ? intval( $cat_data[0]['cnt'] ) : 0;

        // This week vs last week
        $this_week = intval( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where} AND p.post_date >= %s", gmdate( 'Y-m-d 00:00:00', strtotime( 'monday this week' ) ) ) ) );
        $last_week = intval( $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} p WHERE {$base_where} AND p.post_date >= %s AND p.post_date < %s", gmdate( 'Y-m-d 00:00:00', strtotime( 'monday last week' ) ), gmdate( 'Y-m-d 00:00:00', strtotime( 'monday this week' ) ) ) ) );

        // Oldest unanswered
        $oldest = $wpdb->get_var( "SELECT MIN(p.post_date) FROM {$wpdb->posts} p INNER JOIN {$wpdb->postmeta} pm ON p.ID=pm.post_id AND pm.meta_key='status_workflow' AND pm.meta_value='pending' WHERE {$base_where}" );
        $oldest_days = $oldest ? intval( ( time() - strtotime( $oldest ) ) / 86400 ) : 0;

        $categories_count = intval( wp_count_terms([ 'taxonomy' => 'fatwa_category', 'hide_empty' => false ]) );

        wp_send_json_success([
            'hero' => [
                'total'          => $total,
                'answered'       => $answered,
                'pending'        => $pending,
                'answer_rate'    => $answer_rate,
                'this_month'     => $this_month,
                'last_month'     => $last_month,
                'avg_per_month'  => $avg_per_month,
                'avg_response'   => $avg_response_days,
                'categories'     => $categories_count,
            ],
            'monthly'  => $monthly ?: [],
            'cat_data' => $cat_data ?: [],
            'insights' => [
                'busiest_cat'    => $busiest_cat,
                'busiest_cnt'    => $busiest_cnt,
                'this_week'      => $this_week,
                'last_week'      => $last_week,
                'answer_rate'    => $answer_rate,
                'oldest_days'    => $oldest_days,
                'pending'        => $pending,
            ],
        ]);
    }

    /**
     * Staff: manually add a fatwa
     */
    public static function staff_add_fatwa(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) wp_send_json_error( 'Unauthorized.' );

        $title    = sanitize_text_field( $_POST['title'] ?? '' );
        $question = sanitize_textarea_field( $_POST['question'] ?? '' );
        $answer   = self::sanitize_answer( wp_unslash( $_POST['answer'] ?? '' ) );
        $cat_id   = intval( $_POST['category'] ?? 0 );
        $date_raw = sanitize_text_field( $_POST['date'] ?? '' );

        if ( ! $title ) wp_send_json_error( 'Title is required.' );
        if ( ! $answer ) wp_send_json_error( 'Answer is required.' );

        $post_date = '';
        $asked_date = current_time( 'Y-m-d' );
        if ( $date_raw && preg_match( '/^\d{4}-\d{2}-\d{2}/', $date_raw ) ) {
            $ts = strtotime( $date_raw );
            if ( $ts !== false ) {
                $asked_date = substr( $date_raw, 0, 10 );
                $post_date = gmdate( 'Y-m-d H:i:s', $ts );
            }
        }

        $post_args = [
            'post_type'    => 'fatwa',
            'post_title'   => $title,
            'post_content' => $question,
            'post_status'  => 'publish',
            'post_author'  => get_current_user_id(),
        ];
        if ( $post_date ) {
            $post_args['post_date'] = $post_date;
            $post_args['post_date_gmt'] = get_gmt_from_date( $post_date );
        }

        $post_id = wp_insert_post( $post_args );
        if ( is_wp_error( $post_id ) ) wp_send_json_error( 'Failed to create fatwa.' );

        $fatwa_id = Post_Types::generate_fatwa_id( $post_id );
        update_post_meta( $post_id, 'fatwa_id', $fatwa_id );
        update_post_meta( $post_id, 'asked_date', $asked_date );
        update_post_meta( $post_id, 'status_workflow', 'answered' );
        update_post_meta( $post_id, 'answer_html', $answer );
        update_post_meta( $post_id, 'answered_by', get_current_user_id() );
        update_post_meta( $post_id, 'answered_at', current_time( 'Y-m-d H:i:s' ) );

        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $answered_name = sanitize_text_field( $_POST['answered_by_name'] ?? '' );
        if ( ! $answered_name ) {
            $answered_name = $settings['default_answered_by'] ?? '';
        }
        if ( $answered_name ) {
            update_post_meta( $post_id, 'fms_answered_by_name', $answered_name );
        }

        $authorized_name = sanitize_text_field( $_POST['authorized_by_name'] ?? '' );
        if ( ! $authorized_name ) {
            $authorized_name = $settings['default_authorized_by'] ?? '';
        }
        if ( $authorized_name ) {
            update_post_meta( $post_id, 'fms_authorized_by_name', $authorized_name );
        }

        if ( $cat_id > 0 ) {
            wp_set_object_terms( $post_id, $cat_id, 'fatwa_category' );
        }

        wp_send_json_success([ 'message' => 'Fatwa created and published successfully.', 'fatwa_id' => $fatwa_id ]);
    }

    /**
     * Staff: export filtered fatwas as CSV
     */
    public static function staff_export(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) wp_die( 'Unauthorized' );

        $filter    = sanitize_text_field( $_GET['filter'] ?? 'all' );
        $search    = sanitize_text_field( $_GET['search'] ?? '' );
        $category  = intval( $_GET['category'] ?? 0 );
        $date_from = sanitize_text_field( $_GET['date_from'] ?? '' );
        $date_to   = sanitize_text_field( $_GET['date_to'] ?? '' );

        $args = [
            'post_type'      => 'fatwa',
            'post_status'    => [ 'publish', 'draft' ],
            'posts_per_page' => -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        // Match the dashboard's search (title / question / answer / Fatwa ID) so the export
        // reflects exactly what the staff member is looking at.
        if ( $search ) {
            self::$dir_search = $search;
            add_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10, 2 );
        }
        if ( $category > 0 ) {
            $args['tax_query'] = [[ 'taxonomy' => 'fatwa_category', 'field' => 'term_id', 'terms' => $category ]];
        }

        $meta_query = [];
        if ( $filter !== 'all' ) $meta_query[] = [ 'key' => 'status_workflow', 'value' => $filter ];
        if ( $date_from ) $meta_query[] = [ 'key' => 'asked_date', 'value' => $date_from, 'compare' => '>=', 'type' => 'DATE' ];
        if ( $date_to ) $meta_query[] = [ 'key' => 'asked_date', 'value' => $date_to, 'compare' => '<=', 'type' => 'DATE' ];
        if ( ! empty( $meta_query ) ) $args['meta_query'] = $meta_query;

        $query = new \WP_Query( $args );

        if ( $search ) {
            remove_filter( 'posts_clauses', [ __CLASS__, 'directory_search_clauses' ], 10 );
            self::$dir_search = '';
        }

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=fatwas-staff-export-' . gmdate( 'Y-m-d' ) . '.csv' );
        $output = fopen( 'php://output', 'w' );
        fprintf( $output, chr(0xEF) . chr(0xBB) . chr(0xBF) ); // UTF-8 BOM
        fputcsv( $output, [ 'Fatwa ID', 'Title', 'Question', 'Answer', 'Category', 'Date', 'Status' ] );

        while ( $query->have_posts() ) {
            $query->the_post();
            $id = get_the_ID();
            $cats = get_the_terms( $id, 'fatwa_category' );
            $cat = ( $cats && ! is_wp_error( $cats ) ) ? html_entity_decode( $cats[0]->name, ENT_QUOTES, 'UTF-8' ) : '';
            fputcsv( $output, [
                self::safe( get_post_meta( $id, 'fatwa_id', true ) ),
                html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
                html_entity_decode( get_the_content(), ENT_QUOTES, 'UTF-8' ),
                self::safe( get_post_meta( $id, 'answer_html', true ) ),
                $cat,
                substr( trim( self::safe( get_post_meta( $id, 'asked_date', true ) ) ?: get_the_date( 'Y-m-d' ) ), 0, 10 ),
                self::safe( get_post_meta( $id, 'status_workflow', true ) ),
            ]);
        }
        wp_reset_postdata();
        fclose( $output );
        exit;
    }

    /**
     * Staff: edit question text
     */
    public static function staff_edit_question(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) wp_send_json_error( 'Unauthorized.' );

        $post_id  = intval( $_POST['post_id'] ?? 0 );
        $question = sanitize_textarea_field( wp_unslash( $_POST['question'] ?? '' ) );

        if ( ! $post_id || ! $question ) wp_send_json_error( 'Post ID and question text are required.' );

        $post = get_post( $post_id );
        if ( ! $post || $post->post_type !== 'fatwa' ) wp_send_json_error( 'Fatwa not found.' );

        wp_update_post([ 'ID' => $post_id, 'post_content' => $question ]);

        wp_send_json_success([ 'message' => 'Question updated successfully.' ]);
    }

    /**
     * Search categories for autocomplete
     */
    public static function search_categories(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        $search = sanitize_text_field( $_POST['search'] ?? '' );
        $terms = get_terms([
            'taxonomy'   => 'fatwa_category',
            'search'     => $search,
            'hide_empty' => false,
            'number'     => 20,
        ]);

        $results = [];
        if ( ! is_wp_error( $terms ) ) {
            foreach ( $terms as $term ) {
                $results[] = [
                    'id'   => $term->term_id,
                    'name' => html_entity_decode( $term->name, ENT_QUOTES, 'UTF-8' ),
                ];
            }
        }
        wp_send_json_success( $results );
    }

    /**
     * Export CSV
     */
    public static function export_csv(): void {
        check_ajax_referer( 'fms_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) wp_die( 'Unauthorized' );

        $status = sanitize_text_field( $_GET['status'] ?? 'all' );
        $limit  = intval( $_GET['limit'] ?? 0 );
        $from   = sanitize_text_field( $_GET['from'] ?? '' );
        $to     = sanitize_text_field( $_GET['to'] ?? '' );

        $args = [
            'post_type'      => 'fatwa',
            'post_status'    => [ 'publish', 'draft' ],
            'posts_per_page' => $limit > 0 ? $limit : -1,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $meta_query = [];
        if ( $status !== 'all' ) {
            $meta_query[] = [ 'key' => 'status_workflow', 'value' => $status ];
        }
        if ( $from ) {
            $meta_query[] = [ 'key' => 'asked_date', 'value' => $from, 'compare' => '>=', 'type' => 'DATE' ];
        }
        if ( $to ) {
            $meta_query[] = [ 'key' => 'asked_date', 'value' => $to, 'compare' => '<=', 'type' => 'DATE' ];
        }
        if ( ! empty( $meta_query ) ) {
            $args['meta_query'] = $meta_query;
        }

        $query = new \WP_Query( $args );

        header( 'Content-Type: text/csv; charset=utf-8' );
        header( 'Content-Disposition: attachment; filename=fatwas-export-' . gmdate( 'Y-m-d' ) . '.csv' );

        $output = fopen( 'php://output', 'w' );
        fputcsv( $output, [ 'Fatwa ID', 'Title', 'Question', 'Answer', 'Category', 'Date', 'Status' ] );

        while ( $query->have_posts() ) {
            $query->the_post();
            $id = get_the_ID();
            $cats = get_the_terms( $id, 'fatwa_category' );
            $cat = ( $cats && ! is_wp_error( $cats ) ) ? html_entity_decode( $cats[0]->name, ENT_QUOTES, 'UTF-8' ) : '';

            fputcsv( $output, [
                self::safe( get_post_meta( $id, 'fatwa_id', true ) ),
                html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' ),
                html_entity_decode( get_the_content(), ENT_QUOTES, 'UTF-8' ),
                self::safe( get_post_meta( $id, 'answer_html', true ) ),
                $cat,
                substr( trim( self::safe( get_post_meta( $id, 'asked_date', true ) ) ?: get_the_date( 'Y-m-d' ) ), 0, 10 ),
                self::safe( get_post_meta( $id, 'status_workflow', true ) ),
            ]);
        }
        wp_reset_postdata();
        fclose( $output );
        exit;
    }

    /**
     * Import CSV
     */
    public static function import_csv(): void {
        check_ajax_referer( 'fms_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        if ( empty( $_FILES['csv_file'] ) ) {
            wp_send_json_error( 'No file uploaded.' );
        }

        $file = $_FILES['csv_file'];
        if ( $file['error'] !== UPLOAD_ERR_OK ) {
            wp_send_json_error( 'Upload error.' );
        }

        $handle = fopen( $file['tmp_name'], 'r' );
        if ( ! $handle ) {
            wp_send_json_error( 'Cannot read file.' );
        }

        // Read header and build column map (case-insensitive)
        $raw_header = fgetcsv( $handle );
        $header = array_map( function( $h ) {
            return strtolower( trim( str_replace( ["\xEF\xBB\xBF"], '', $h ) ) );
        }, $raw_header );

        $col = [];
        $known = [ 'title', 'question', 'answer', 'category', 'date', 'status', 'fatwa id', 'fatwa_id' ];
        foreach ( $header as $i => $name ) {
            foreach ( $known as $k ) {
                if ( $name === $k ) {
                    $key = str_replace( ' ', '_', $k );
                    $col[ $key ] = $i;
                }
            }
        }

        if ( ! isset( $col['title'] ) ) {
            fclose( $handle );
            wp_send_json_error( 'CSV must contain a "Title" column.' );
        }

        $imported = 0;
        $imported_ids = [];
        $errors = 0;

        while ( ( $row = fgetcsv( $handle ) ) !== false ) {
            $get = function( $key ) use ( $col, $row ) {
                return isset( $col[ $key ] ) && isset( $row[ $col[ $key ] ] ) ? trim( $row[ $col[ $key ] ] ) : '';
            };

            $title    = sanitize_text_field( $get( 'title' ) );
            $question = sanitize_textarea_field( $get( 'question' ) );
            $answer   = wp_kses_post( $get( 'answer' ) );
            $cat_name = sanitize_text_field( $get( 'category' ) );
            $date_raw = sanitize_text_field( $get( 'date' ) );
            $status   = sanitize_text_field( $get( 'status' ) ) ?: 'pending';

            if ( ! $title ) {
                $errors++;
                continue;
            }

            // Validate and normalize date
            $post_date = '';
            $asked_date = current_time( 'Y-m-d' );
            if ( $date_raw ) {
                // Accept YYYY-MM-DD or YYYY-MM-DD HH:MM:SS
                if ( preg_match( '/^\d{4}-\d{2}-\d{2}/', $date_raw ) ) {
                    $ts = strtotime( $date_raw );
                    if ( $ts !== false ) {
                        $asked_date = substr( $date_raw, 0, 10 );
                        $post_date = gmdate( 'Y-m-d H:i:s', $ts );
                    }
                }
            }

            $valid_status = in_array( $status, ['pending','answered'], true ) ? $status : 'pending';
            $post_args = [
                'post_type'    => 'fatwa',
                'post_title'   => $title,
                'post_content' => $question,
                'post_status'  => $valid_status === 'answered' ? 'publish' : 'draft',
            ];
            if ( $post_date ) {
                $post_args['post_date']     = $post_date;
                $post_args['post_date_gmt'] = get_gmt_from_date( $post_date );
            }

            $post_id = wp_insert_post( $post_args );

            if ( is_wp_error( $post_id ) ) {
                $errors++;
                continue;
            }

            $fatwa_id = Post_Types::generate_fatwa_id( $post_id );
            update_post_meta( $post_id, 'fatwa_id', $fatwa_id );
            update_post_meta( $post_id, 'asked_date', $asked_date );
            update_post_meta( $post_id, 'status_workflow', $valid_status );

            if ( $answer ) {
                update_post_meta( $post_id, 'answer_html', $answer );
            }

            if ( $cat_name ) {
                $term = term_exists( $cat_name, 'fatwa_category' );
                if ( ! $term ) {
                    $term = wp_insert_term( $cat_name, 'fatwa_category' );
                }
                if ( ! is_wp_error( $term ) ) {
                    $term_id = is_array( $term ) ? $term['term_id'] : $term;
                    wp_set_object_terms( $post_id, intval( $term_id ), 'fatwa_category' );
                }
            }

            $imported++;
            $imported_ids[] = $post_id;
        }

        fclose( $handle );

        wp_send_json_success([
            'message'      => "{$imported} fatwas imported successfully." . ( $errors > 0 ? " {$errors} rows had errors." : '' ),
            'imported'     => $imported,
            'imported_ids' => $imported_ids,
            'errors'       => $errors,
        ]);
    }

    // =========================================================
    // VIEW COUNT GENERATOR
    // =========================================================

    /**
     * Generate random view counts for specific imported fatwas.
     */
    public static function generate_views(): void {
        check_ajax_referer( 'fms_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $min = max( 1, intval( $_POST['min'] ?? 1000 ) );
        $max = max( $min, intval( $_POST['max'] ?? 10000 ) );
        $ids = isset( $_POST['ids'] ) ? array_map( 'intval', (array) $_POST['ids'] ) : [];

        if ( empty( $ids ) ) {
            wp_send_json_error( 'No fatwa IDs provided.' );
        }

        $count = 0;
        foreach ( $ids as $id ) {
            if ( $id <= 0 ) continue;
            $post = get_post( $id );
            if ( ! $post || $post->post_type !== 'fatwa' ) continue;
            $views = wp_rand( $min, $max );
            update_post_meta( $id, 'fms_view_count', $views );
            $count++;
        }

        wp_send_json_success([
            'message' => "{$count} imported fatwas updated with view counts between {$min} and {$max}.",
            'count'   => $count,
        ]);
    }

    /**
     * Reset all fatwa view counts to zero.
     */
    public static function clear_views(): void {
        check_ajax_referer( 'fms_admin_nonce', 'nonce' );
        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $fatwas = get_posts([
            'post_type'      => 'fatwa',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ]);

        $count = 0;
        foreach ( $fatwas as $id ) {
            update_post_meta( $id, 'fms_view_count', 0 );
            $count++;
        }

        wp_send_json_success([
            'message' => "View counts reset to zero for {$count} fatwas.",
            'count'   => $count,
        ]);
    }

    // =========================================================
    // =========================================================
    // FATWA ID UNIQUENESS CHECK
    // =========================================================

    public static function check_fatwa_id(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );
        if ( ! current_user_can( 'fms_manage_fatwas' ) ) {
            wp_send_json_error( 'Unauthorized.' );
        }

        $fatwa_id = sanitize_text_field( $_POST['fatwa_id_value'] ?? '' );
        $post_id  = intval( $_POST['post_id'] ?? 0 );

        if ( ! $fatwa_id ) {
            wp_send_json_error( 'Fatwa ID is required.' );
        }

        // Check if this fatwa_id exists on any other post
        $existing = get_posts([
            'post_type'      => 'fatwa',
            'post_status'    => 'any',
            'posts_per_page' => 1,
            'meta_query'     => [
                [ 'key' => 'fatwa_id', 'value' => $fatwa_id ],
            ],
            'fields'         => 'ids',
        ]);

        if ( ! empty( $existing ) && $existing[0] !== $post_id ) {
            wp_send_json_error( 'This Fatwa ID already exists. Please use a different Fatwa ID.' );
        }

        wp_send_json_success([ 'available' => true ]);
    }

    // FORGOT PASSWORD — OTP FLOW
    // =========================================================

    /**
     * Step 1: Send OTP code to email
     */
    public static function forgot_send(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        // Rate limit: max 5 reset requests per hour per IP
        $ip = sanitize_text_field( $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0' );
        $throttle_key = 'fms_forgot_throttle_' . md5( $ip );
        $count = intval( get_transient( $throttle_key ) );
        if ( $count >= 5 ) {
            wp_send_json_error( 'Too many reset requests. Please try again later.' );
        }
        set_transient( $throttle_key, $count + 1, HOUR_IN_SECONDS );

        $email = sanitize_email( $_POST['email'] ?? '' );
        if ( ! $email ) {
            wp_send_json_error( 'Please enter your email address.' );
        }

        // Generic response for privacy — don't reveal if email exists
        $user = get_user_by( 'email', $email );
        if ( ! $user ) {
            // Still say success for privacy
            wp_send_json_success([ 'message' => 'If an account exists with this email, a reset code has been sent.' ]);
        }

        // Generate 6-digit OTP
        $code = str_pad( wp_rand( 0, 999999 ), 6, '0', STR_PAD_LEFT );
        $expiry = time() + 900; // 15 minutes

        // Store code in transient
        set_transient( 'fms_otp_' . md5( $email ), [
            'code'    => $code,
            'expiry'  => $expiry,
            'user_id' => $user->ID,
            'attempts'=> 0,
        ], 900 );

        // Send email
        $subject = 'Password Reset Code — Fatwa Management System';
        $message = "Assalamu Alaikum,\n\n";
        $message .= "Your password reset code is: {$code}\n\n";
        $message .= "This code will expire in 15 minutes.\n\n";
        $message .= "If you did not request this, please ignore this email.\n\n";
        $message .= "JazakAllahu Khairan";

        wp_mail( $email, $subject, $message );

        wp_send_json_success([ 'message' => 'If an account exists with this email, a reset code has been sent.' ]);
    }

    /**
     * Step 2: Verify OTP code
     */
    public static function forgot_verify(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        $email = sanitize_email( $_POST['email'] ?? '' );
        $code  = sanitize_text_field( $_POST['code'] ?? '' );

        if ( ! $email || ! $code ) {
            wp_send_json_error( 'Email and code are required.' );
        }

        $stored = get_transient( 'fms_otp_' . md5( $email ) );
        if ( ! $stored ) {
            wp_send_json_error( 'Code has expired. Please request a new one.' );
        }

        // Check attempts (max 5)
        if ( ( $stored['attempts'] ?? 0 ) >= 5 ) {
            delete_transient( 'fms_otp_' . md5( $email ) );
            wp_send_json_error( 'Too many attempts. Please request a new code.' );
        }

        // Increment attempts
        $stored['attempts'] = ( $stored['attempts'] ?? 0 ) + 1;
        set_transient( 'fms_otp_' . md5( $email ), $stored, 900 );

        if ( $stored['code'] !== $code ) {
            wp_send_json_error( 'Invalid code. Please try again.' );
        }

        if ( time() > $stored['expiry'] ) {
            delete_transient( 'fms_otp_' . md5( $email ) );
            wp_send_json_error( 'Code has expired. Please request a new one.' );
        }

        // Generate a reset token for step 3
        $token = wp_generate_password( 32, false );
        set_transient( 'fms_reset_token_' . md5( $email ), [
            'token'   => $token,
            'user_id' => $stored['user_id'],
        ], 600 ); // 10 minutes

        // Clear OTP
        delete_transient( 'fms_otp_' . md5( $email ) );

        wp_send_json_success([ 'message' => 'Code verified successfully.', 'token' => $token ]);
    }

    /**
     * Step 3: Reset password
     */
    public static function forgot_reset(): void {
        check_ajax_referer( 'fms_public_nonce', 'nonce' );

        $email    = sanitize_email( $_POST['email'] ?? '' );
        $token    = sanitize_text_field( $_POST['token'] ?? '' );
        $password = $_POST['password'] ?? '';

        if ( ! $email || ! $token || ! $password ) {
            wp_send_json_error( 'All fields are required.' );
        }

        if ( strlen( $password ) < 6 ) {
            wp_send_json_error( 'Password must be at least 6 characters.' );
        }

        $stored = get_transient( 'fms_reset_token_' . md5( $email ) );
        if ( ! $stored || $stored['token'] !== $token ) {
            wp_send_json_error( 'Invalid or expired reset session. Please start over.' );
        }

        // Reset password
        wp_set_password( $password, $stored['user_id'] );

        // Cleanup
        delete_transient( 'fms_reset_token_' . md5( $email ) );

        wp_send_json_success([ 'message' => 'Password reset successfully! You can now login with your new password.' ]);
    }
}
