<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class FMS_Defaults {

    /** Typography engine version — bump to invalidate every cached processed answer. */
    const TYPO_ENGINE_VERSION = '2';

    /** Any Arabic-script character (Arabic block + Supplement + Extended-A + Presentation Forms A/B). */
    const RE_ARABIC = '/[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}]/u';

    /** A maximal Arabic-script run (letters + internal marks/tatweel/ZWNJ, keeping space-joined words together). */
    const RE_ARABIC_RUN = '/([\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}\x{200C}\x{200D}]+(?:[ ]+[\x{0600}-\x{06FF}\x{0750}-\x{077F}\x{08A0}-\x{08FF}\x{FB50}-\x{FDFF}\x{FE70}-\x{FEFF}\x{200C}\x{200D}]+)*)/u';

    /** Quranic vocalisation / annotation marks — near-exclusive to Arabic; protect āyāt embedded in Urdu. */
    const RE_QURANIC = '/[\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}]/u';

    public static function settings(): array {
        return [
            'per_page'              => 10,
            'date_format'           => 'M d, Y',
            'search_debounce'       => 350,
            'id_prefix'             => 'SB',
            'enable_schema'         => true,
            'enable_emails'         => true,
            'staff_email'           => get_option( 'admin_email' ),
            'popular_categories'    => [],
            'show_ask_button'       => true,
            'show_view_count'       => true,
            // Scholar attribution
            'scholars_answered'     => [],
            'scholars_authorized'   => [],
            'default_answered_by'   => '',
            'default_authorized_by' => '',
        ];
    }

    public static function design(): array {
        return [
            // Colors
            'bg_color'         => '#f8fafc',
            'surface_color'    => '#ffffff',
            'text_color'       => '#111827',
            'muted_color'      => '#6b7280',
            'accent_color'     => '#4a3c2f',
            'border_color'     => '#e5e7eb',
            'success_color'    => '#16a34a',
            'warning_color'    => '#f59e0b',
            'error_color'      => '#dc2626',
            // Typography
            'font_size_base'   => '16',
            'font_size_title'  => '28',
            'font_size_meta'   => '13',
            'font_size_button' => '14',
            // Shape
            'border_radius'    => '10',
            'container_width'  => '1200',
            'card_padding'     => '24',
            'spacing'          => '16',
            'button_radius'    => '8',
            'input_radius'     => '8',
            // Buttons
            'btn_bg'           => '#4a3c2f',
            'btn_text'         => '#ffffff',
            'btn_border'       => '#4a3c2f',
            'btn_hover_bg'     => '#3a2e23',
            'btn_hover_text'   => '#ffffff',
            'btn_hover_border' => '#3a2e23',
            // Category Pills
            'pill_bg'           => 'rgba(0,0,0,0.03)',
            'pill_text'         => '#6b7280',
            'pill_border'       => 'transparent',
            'pill_hover_bg'     => 'rgba(0,0,0,0.06)',
            'pill_hover_text'   => '#111827',
            'pill_hover_border' => 'transparent',
            'pill_active_bg'    => '#4a3c2f',
            'pill_active_text'  => '#ffffff',
            'pill_active_border'=> '#4a3c2f',
            'pill_radius'       => '6',
            'pill_pad_x'        => '16',
            'pill_pad_y'        => '6',
            // Pagination
            'pag_bg'            => '#ffffff',
            'pag_text'          => '#111827',
            'pag_border'        => '#e5e7eb',
            'pag_hover_bg'      => '#f8fafc',
            'pag_hover_text'    => '#111827',
            'pag_hover_border'  => '#d1d5db',
            'pag_active_bg'     => '#4a3c2f',
            'pag_active_text'   => '#ffffff',
            'pag_active_border' => '#4a3c2f',
            'pag_radius'        => '8',
            'pag_gap'           => '6',
            'pag_border_width'  => '1',
            'pag_hover_border_width' => '1',
            'pag_active_border_width'=> '2',
            'pag_ellipsis_color'    => '#9ca3af',
            'pag_ellipsis_size'     => '20',
            // Dark mode
            'dark_mode'        => false,
            // Dark palette
            'dark_bg'          => '#0f172a',
            'dark_surface'     => '#1e293b',
            'dark_text'        => '#f1f5f9',
            'dark_muted'       => '#94a3b8',
            'dark_border'      => '#334155',
            // Layout — Responsive
            'directory_layout'    => 'grid',
            'desktop_layout'      => 'grid',
            'desktop_columns'     => '3',
            'desktop_grid_gap'    => '20',
            'desktop_list_gap'    => '16',
            'tablet_layout'       => 'grid',
            'tablet_columns'      => '2',
            'tablet_grid_gap'     => '14',
            'tablet_list_gap'     => '12',
            'mobile_layout'       => 'grid',
            'mobile_columns'      => '1',
            'mobile_grid_gap'     => '10',
            'mobile_list_gap'     => '10',
            // Directory section wrapper
            'dir_section_bg'      => 'transparent',
            'dir_section_radius'  => '12',
            'dir_section_padding' => '24',
            'dir_section_border'  => '',
            'dir_section_shadow'  => false,
            // Directory: Search Bar
            'dir_search_bg'       => '#ffffff',
            'dir_search_text'     => '#111827',
            'dir_search_placeholder' => '#9ca3af',
            'dir_search_border'   => '#e5e7eb',
            'dir_search_border_w' => '1',
            'dir_search_focus'    => '#4a3c2f',
            'dir_search_focus_w'  => '2',
            'dir_search_radius'   => '10',
            'dir_search_height'   => '46',
            // Directory: Ask Button
            'dir_ask_bg'          => '#4a3c2f',
            'dir_ask_text'        => '#ffffff',
            'dir_ask_border'      => '#4a3c2f',
            'dir_ask_border_w'    => '1',
            'dir_ask_hover_bg'    => '#3a2e23',
            'dir_ask_hover_text'  => '#ffffff',
            'dir_ask_hover_border'=> '#3a2e23',
            'dir_ask_radius'      => '8',
            // Directory: Fatwa Cards
            'dir_card_bg'         => '#ffffff',
            'dir_card_border'     => '#e5e7eb',
            'dir_card_hover_border' => '#4a3c2f',
            'dir_card_radius'     => '10',
            'dir_card_padding'    => '20',
            'dir_card_title_color'=> '#111827',
            'dir_card_meta_color' => '#6b7280',
            'dir_card_excerpt_color' => '#374151',
            'dir_card_arrow_bg'   => '#f3f4f6',
            'dir_card_arrow_color'=> '#6b7280',
            // Directory empty state
            'dir_empty_color'     => '#6b7280',
            // Directory card hover arrow
            'dir_arrow_bg'        => 'rgba(0,0,0,0.05)',
            'dir_arrow_color'     => '#4a3c2f',
            // Directory loading state
            'dir_loading_text'    => '#6b7280',
            'dir_loading_spinner' => '#4a3c2f',
            // Ask a Question page
            'aq_wrapper_bg'       => 'transparent',
            'aq_wrap_radius'      => '0',
            'aq_wrap_border_color'=> 'transparent',
            'aq_wrap_border_w'    => '0',
            'aq_wrap_pt'          => '24',
            'aq_wrap_pr'          => '24',
            'aq_wrap_pb'          => '24',
            'aq_wrap_pl'          => '24',
            'aq_max_width'        => '640',
            'aq_title_color'      => '#111827',
            'aq_title_size'       => '22',
            'aq_subtitle_color'   => '#6b7280',
            'aq_subtitle_size'    => '14',
            'aq_subtitle_ml'      => '0',
            'aq_subtitle_mr'      => '0',
            'aq_form_bg'          => '#ffffff',
            'aq_form_border'      => '#e5e7eb',
            'aq_form_border_w'    => '1',
            'aq_form_radius'      => '10',
            'aq_form_pad'         => '24',
            'aq_form_shadow'      => false,
            'aq_label_color'      => '#374151',
            'aq_label_size'       => '13',
            'aq_input_bg'         => '#ffffff',
            'aq_input_text'       => '#111827',
            'aq_input_placeholder'=> '#9ca3af',
            'aq_input_border'     => '#e5e7eb',
            'aq_input_border_w'   => '1',
            'aq_input_focus'      => '#4a3c2f',
            'aq_input_focus_w'    => '2',
            'aq_input_radius'     => '8',
            'aq_textarea_height'  => '140',
            'aq_btn_bg'           => '#4a3c2f',
            'aq_btn_text'         => '#ffffff',
            'aq_btn_border'       => '#4a3c2f',
            'aq_btn_border_w'     => '1',
            'aq_btn_radius'       => '8',
            'aq_btn_hover_bg'     => '#3a2e23',
            'aq_btn_hover_text'   => '#ffffff',
            'aq_btn_hover_border' => '#3a2e23',
            // Ask Question: logged-out state
            'aq_lo_bg'            => '#ffffff',
            'aq_lo_border'        => '#e5e7eb',
            'aq_lo_border_w'      => '1',
            'aq_lo_radius'        => '14',
            'aq_lo_pad'           => '40',
            'aq_lo_text_color'    => '#374151',
            'aq_lo_text_size'     => '15',
            'aq_lo_btn_bg'        => '#4a3c2f',
            'aq_lo_btn_text'      => '#ffffff',
            'aq_lo_btn_border'    => '#4a3c2f',
            'aq_lo_btn_border_w'  => '1',
            'aq_lo_btn_radius'    => '8',
            'aq_lo_btn_hover_bg'  => '#3a2e23',
            'aq_lo_btn_hover_text'=> '#ffffff',
            'aq_lo_btn_hover_border'=> '#3a2e23',
            // Single fatwa wrapper
            'single_section_bg'      => 'transparent',
            'single_section_radius'  => '12',
            'single_section_padding' => '24',
            'single_section_border'  => '',
            'single_section_shadow'  => false,
            // Single fatwa page margins
            'single_page_margin_top'    => '0',
            'single_page_margin_right'  => '0',
            'single_page_margin_bottom' => '0',
            'single_page_margin_left'   => '0',
            // Single fatwa section spacing
            'single_section_gap'        => '20',
            'single_col_gap'            => '32',
            'sfp_a_mb'                  => '20',
            // Single fatwa title banner
            'single_title_bg'             => '#1e293b',
            'single_title_text'           => '#ffffff',
            'single_title_padding'        => '32',
            'single_title_radius'         => '10',
            'single_title_margin_top'     => '0',
            'single_title_margin_right'   => '0',
            'single_title_margin_bottom'  => '24',
            'single_title_margin_left'    => '0',
            // Title typography
            'single_title_font_size'      => '28',
            'single_title_font_weight'    => '700',
            'single_title_line_height'    => '1.3',
            'single_title_letter_spacing' => '0',
            'single_title_text_align'     => 'left',
            // Back to Library
            'sfp_back_bg'           => '#ffffff',
            'sfp_back_text'         => '#374151',
            'sfp_back_border'       => '#e5e7eb',
            'sfp_back_border_w'     => '1',
            'sfp_back_hover_bg'     => '#f3f4f6',
            'sfp_back_hover_text'   => '#111827',
            'sfp_back_hover_border' => '#d1d5db',
            'sfp_back_radius'       => '8',
            'sfp_back_pad_h'        => '16',
            'sfp_back_pad_v'        => '8',
            'sfp_back_size'         => '13',
            'sfp_back_mt'           => '0',
            'sfp_back_ml'           => '0',
            'sfp_back_mb'           => '20',
            // Question section
            'sfp_q_bg'              => '#ffffff',
            'sfp_q_text'            => '#111827',
            'sfp_q_label'           => '#6b7280',
            'sfp_q_border'          => '#e5e7eb',
            'sfp_q_border_w'        => '1',
            'sfp_q_radius'          => '10',
            'sfp_q_padding'         => '24',
            'sfp_q_shadow'          => false,
            'sfp_q_font_size'       => '16',
            'sfp_q_line_height'     => '1.8',
            // Answer section
            'sfp_a_bg'              => '#ffffff',
            'sfp_a_text'            => '#111827',
            'sfp_a_label'           => '#6b7280',
            'sfp_a_border'          => '#e5e7eb',
            'sfp_a_border_w'        => '1',
            'sfp_a_radius'          => '10',
            'sfp_a_padding'         => '24',
            'sfp_a_shadow'          => false,
            'sfp_a_font_size'       => '16',
            'sfp_a_line_height'     => '1.9',
            // Arabic typography in answer
            'sfp_arabic_font'       => 'Scheherazade New',
            'sfp_arabic_size'       => '20',
            'sfp_arabic_lh'         => '2.0',
            'sfp_ar_fallback'       => "'Amiri', 'Noto Naskh Arabic', serif",
            // English typography in answer
            'sfp_en_font'           => '',
            'sfp_en_fallback'       => "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif",
            // Urdu typography in answer
            'sfp_ur_font'           => 'Jameel Noori Nastaleeq',
            'sfp_ur_size'           => '20',
            'sfp_ur_lh'             => '2.2',
            'sfp_ur_fallback'       => "'Noto Nastaliq Urdu', serif",
            // Multilingual detection engine
            'sfp_lang_detect'       => true,
            'sfp_lang_default'      => 'ar',
            // Sidebar
            'sfp_sb_bg'             => '#ffffff',
            'sfp_sb_text'           => '#111827',
            'sfp_sb_label'          => '#6b7280',
            'sfp_sb_icon'           => '#6b7280',
            'sfp_sb_border'         => '#e5e7eb',
            'sfp_sb_border_w'       => '1',
            'sfp_sb_divider'        => '#e5e7eb',
            'sfp_sb_radius'         => '10',
            'sfp_sb_padding'        => '20',
            'sfp_sb_shadow'         => false,
            // Previous / Next navigation
            'sfp_nav_bg'            => '#ffffff',
            'sfp_nav_text'          => '#111827',
            'sfp_nav_label'         => '#6b7280',
            'sfp_nav_border'        => '#e5e7eb',
            'sfp_nav_border_w'      => '1',
            'sfp_nav_border_w'      => '1',
            'sfp_nav_hover_bg'      => '#f9fafb',
            'sfp_nav_hover_text'    => '#4a3c2f',
            'sfp_nav_hover_border'  => '#4a3c2f',
            'sfp_nav_hover_label'   => '#ffffff',
            'sfp_nav_hover_title'   => '#ffffff',
            'sfp_nav_radius'        => '10',
            'sfp_nav_padding'       => '16',
            'sfp_nav_shadow'        => false,
            'sfp_nav_gap'           => '16',
            // My Questions page
            'mq_wrap_bg'            => 'transparent',
            'mq_wrap_border_color'  => 'transparent',
            'mq_wrap_border_w'      => '0',
            'mq_wrap_radius'        => '0',
            'mq_wrap_padding'       => '0',
            // Table
            'mq_tbl_bg'             => '#ffffff',
            'mq_tbl_border'         => '#e5e7eb',
            'mq_tbl_head_bg'        => '#f8fafc',
            'mq_tbl_head_text'      => '#374151',
            'mq_tbl_text'           => '#111827',
            'mq_tbl_alt_bg'         => '#fafafa',
            'mq_tbl_radius'         => '10',
            // Mobile cards
            'mq_card_bg'            => '#ffffff',
            'mq_card_text'          => '#111827',
            'mq_card_border'        => '#e5e7eb',
            'mq_card_radius'        => '10',
            'mq_card_padding'       => '16',
            'mq_card_gap'           => '12',
            // Ask button
            'mq_ask_bg'             => '#4a3c2f',
            'mq_ask_text'           => '#ffffff',
            'mq_ask_border'         => '#4a3c2f',
            'mq_ask_border_w'       => '1',
            'mq_ask_hover_bg'       => '#3a2e23',
            'mq_ask_hover_text'     => '#ffffff',
            'mq_ask_hover_border'   => '#3a2e23',
            'mq_ask_radius'         => '8',
            // Pagination
            'mq_pg_bg'              => '#ffffff',
            'mq_pg_text'            => '#374151',
            'mq_pg_border'          => '#e5e7eb',
            'mq_pg_border_w'        => '1',
            'mq_pg_hover_bg'        => '#f3f4f6',
            'mq_pg_hover_text'      => '#374151',
            'mq_pg_hover_border'    => '#d1d5db',
            'mq_pg_hover_border_w'  => '1',
            'mq_pg_active_bg'       => '#4a3c2f',
            'mq_pg_active_text'     => '#ffffff',
            'mq_pg_active_border'   => '#4a3c2f',
            'mq_pg_active_border_w' => '2',
            'mq_pg_radius'          => '6',
            'mq_pg_gap'             => '6',
            'mq_pg_ellipsis_color'  => '#9ca3af',
            'mq_pg_ellipsis_size'   => '20',
            // Logout
            'mq_logout_bg'          => 'transparent',
            'mq_logout_text'        => '#6b7280',
            'mq_logout_border'      => '#e5e7eb',
            'mq_logout_border_w'    => '1',
            'mq_logout_hover_bg'    => '#f3f4f6',
            'mq_logout_hover_text'  => '#111827',
            'mq_logout_hover_border'=> '#d1d5db',
            'mq_logout_radius'      => '6',
            // My Questions: empty state
            'mq_empty_title'        => 'No questions yet',
            'mq_empty_text'         => 'You haven\'t asked any questions yet. Once you submit a question, it will appear here so you can track its status.',
            'mq_empty_btn'          => 'Ask Your First Question',
            'mq_empty_title_color'  => '#111827',
            'mq_empty_text_color'   => '#6b7280',
            'mq_empty_title_size'   => '18',
            'mq_empty_text_size'    => '14',
            // My Questions: logged-out state
            'mq_lo_title'           => 'Login Required',
            'mq_lo_message'         => 'Please log in to view your questions and track your submissions.',
            // Staff Dashboard
            'sd_wrap_bg'            => 'transparent',
            'sd_wrap_border_color'  => 'transparent',
            'sd_wrap_border_w'      => '0',
            'sd_wrap_radius'        => '0',
            'sd_wrap_padding'       => '0',
            'sd_tbl_bg'             => '#ffffff',
            'sd_tbl_border'         => '#e5e7eb',
            'sd_tbl_head_bg'        => '#f8fafc',
            'sd_tbl_head_text'      => '#374151',
            'sd_tbl_text'           => '#111827',
            'sd_tbl_alt_bg'         => '#fafafa',
            'sd_tbl_radius'         => '10',
            'sd_btn_bg'             => '#4a3c2f',
            'sd_btn_text'           => '#ffffff',
            'sd_btn_border'         => '#4a3c2f',
            'sd_btn_border_w'       => '1',
            'sd_btn_hover_bg'       => '#3a2e23',
            'sd_btn_hover_text'     => '#ffffff',
            'sd_btn_hover_border'   => '#3a2e23',
            'sd_btn_radius'         => '6',
            'sd_search_bg'          => '#ffffff',
            'sd_search_text'        => '#111827',
            'sd_search_placeholder' => '#9ca3af',
            'sd_search_border'      => '#e5e7eb',
            'sd_search_border_w'    => '1',
            'sd_search_focus'       => '#4a3c2f',
            'sd_search_focus_w'     => '2',
            'sd_search_radius'      => '8',
            'sd_pg_bg'              => '#ffffff',
            'sd_pg_text'            => '#374151',
            'sd_pg_border'          => '#e5e7eb',
            'sd_pg_border_w'        => '1',
            'sd_pg_hover_bg'        => '#f8fafc',
            'sd_pg_hover_text'      => '#374151',
            'sd_pg_hover_border'    => '#d1d5db',
            'sd_pg_hover_border_w'  => '1',
            'sd_pg_active_bg'       => '#4a3c2f',
            'sd_pg_active_text'     => '#ffffff',
            'sd_pg_active_border'   => '#4a3c2f',
            'sd_pg_active_border_w' => '2',
            'sd_pg_radius'          => '6',
            'sd_pg_gap'             => '6',
            'sd_pg_ellipsis_color'  => '#9ca3af',
            'sd_pg_ellipsis_size'   => '20',
            // Staff Dashboard: access messages
            'sd_lo_title'           => 'Login Required',
            'sd_lo_message'         => 'Please log in to access the Staff Dashboard.',
            'sd_unauth_title'       => 'Staff Access Required',
            'sd_unauth_message'     => 'This area is restricted to authorized staff members. If you believe you should have access, please contact an administrator.',

            // Staff Analytics
            'an_card_bg'            => '#ffffff',
            'an_card_border'        => '#e5e7eb',
            'an_card_radius'        => '12',
            'an_card_shadow'        => '1',
            'an_text_color'         => '#111827',
            'an_label_color'        => '#6b7280',
            'an_accent'             => '#4a3c2f',
            'an_success'            => '#059669',
            'an_warning'            => '#b45309',
            'an_danger'             => '#dc2626',
            'an_chart_answered'     => '#4a3c2f',
            'an_chart_pending'      => '#d4c8bb',
            'an_chart_hover'        => '#3a2e23',
            'an_chart_grid'         => '#e5e7eb',
            'an_section_gap'        => '28',
            'an_card_gap'           => '14',
            // Staff Dashboard filter pills
            'sd_filter_bg'          => 'transparent',
            'sd_filter_text'        => '#374151',
            'sd_filter_border'      => '#e5e7eb',
            'sd_filter_border_w'    => '1',
            'sd_filter_radius'      => '20',
            'sd_filter_hover_bg'    => '#f3f4f6',
            'sd_filter_hover_text'  => '#111827',
            'sd_filter_hover_border'=> '#d1d5db',
            'sd_filter_active_bg'   => '#4a3c2f',
            'sd_filter_active_text' => '#ffffff',
            'sd_filter_active_border'=> '#4a3c2f',
            'sd_filter_pad_h'       => '16',
            'sd_filter_pad_v'       => '6',
            'sd_filter_gap'         => '8',
            // Staff Answer Page
            'sa_wrap_bg'            => '#ffffff',
            'sa_wrap_border_color'  => '#e5e7eb',
            'sa_wrap_border_w'      => '1',
            'sa_wrap_radius'        => '12',
            'sa_wrap_padding'       => '32',
            'sa_wrap_shadow'        => '1',
            'sa_question_bg'        => '#ffffff',
            'sa_question_text'      => '#111827',
            'sa_question_border'    => '#e5e7eb',
            'sa_question_radius'    => '10',
            'sa_form_bg'            => '#ffffff',
            'sa_form_border'        => '#e5e7eb',
            'sa_form_radius'        => '10',
            'sa_editor_bg'          => '#ffffff',
            'sa_editor_border'      => '#e5e7eb',
            'sa_editor_text'        => '#111827',
            'sa_toolbar_bg'         => '#f8fafc',
            'sa_publish_bg'         => '#4a3c2f',
            'sa_publish_text'       => '#ffffff',
            'sa_publish_border'     => '#4a3c2f',
            'sa_publish_border_w'   => '1',
            'sa_publish_hover_bg'   => '#3a2e23',
            'sa_publish_hover_text' => '#ffffff',
            'sa_publish_hover_border'=> '#3a2e23',
            'sa_publish_radius'     => '8',
            // Auth pages (Login, Register, Forgot Password)
            'auth_wrap_bg'          => 'transparent',
            'auth_wrap_pad_t'       => '24',
            'auth_wrap_pad_r'       => '24',
            'auth_wrap_pad_b'       => '24',
            'auth_wrap_pad_l'       => '24',
            'auth_wrap_border'      => 'transparent',
            'auth_wrap_border_w'    => '0',
            'auth_wrap_radius'      => '0',
            'auth_card_bg'          => '#ffffff',
            'auth_card_border'      => '#e5e7eb',
            'auth_card_radius'      => '12',
            'auth_card_padding'     => '24',
            'auth_card_shadow'      => false,
            'auth_heading_color'    => '#111827',
            'auth_subtitle_color'   => '#6b7280',
            'auth_label_color'      => '#374151',
            'auth_input_bg'         => '#ffffff',
            'auth_input_text'       => '#111827',
            'auth_input_placeholder'=> '#9ca3af',
            'auth_input_border'     => '#e5e7eb',
            'auth_input_border_w'   => '1',
            'auth_input_focus'      => '#4a3c2f',
            'auth_input_focus_w'    => '2',
            'auth_input_radius'     => '8',
            'auth_btn_bg'           => '#4a3c2f',
            'auth_btn_text'         => '#ffffff',
            'auth_btn_border'       => '#4a3c2f',
            'auth_btn_border_w'     => '1',
            'auth_btn_hover_bg'     => '#3a2e23',
            'auth_btn_hover_text'   => '#ffffff',
            'auth_btn_hover_border' => '#3a2e23',
            'auth_btn_radius'       => '8',
            'auth_link_color'       => '#4a3c2f',
            'auth_link_hover'       => '#3a2e23',
        ];
    }

    public static function shortcodes(): array {
        return [
            'fms_fatwa_directory' => [
                'name'        => 'Fatwa Directory',
                'shortcode'   => '[fms_fatwa_directory]',
                'description' => 'Displays the public fatwa directory with search, category filters, and pagination.',
            ],
            'fms_single_fatwa' => [
                'name'        => 'Single Fatwa',
                'shortcode'   => '[fms_single_fatwa]',
                'description' => 'Displays a single fatwa page (also auto-handled via CPT template).',
            ],
            'fms_ask_question' => [
                'name'        => 'Ask Question',
                'shortcode'   => '[fms_ask_question]',
                'description' => 'Front-end form for logged-in users to submit a new question.',
            ],
            'fms_login_form' => [
                'name'        => 'Login Form',
                'shortcode'   => '[fms_login_form]',
                'description' => 'Front-end login form with remember me and lost password link.',
            ],
            'fms_register_form' => [
                'name'        => 'Register Form',
                'shortcode'   => '[fms_register_form]',
                'description' => 'Front-end registration form for new users.',
            ],
            'fms_forgot_password' => [
                'name'        => 'Forgot Password',
                'shortcode'   => '[fms_forgot_password]',
                'description' => 'Front-end forgot password flow with email OTP verification.',
            ],
            'fms_user_dashboard' => [
                'name'        => 'User Dashboard',
                'shortcode'   => '[fms_user_dashboard]',
                'description' => 'Dashboard for users to track their submitted questions.',
            ],
            'fms_staff_dashboard' => [
                'name'        => 'Staff Dashboard',
                'shortcode'   => '[fms_staff_dashboard]',
                'description' => 'Staff dashboard to manage, answer, and publish fatwas.',
            ],
            'fms_staff_analytics' => [
                'name'        => 'Staff Analytics',
                'shortcode'   => '[fms_staff_analytics]',
                'description' => 'Premium analytics dashboard with charts, trends, and insights.',
            ],
        ];
    }

    public static function pages(): array {
        return [
            'directory'      => [ 'title' => 'Fatwa Directory',   'shortcode' => '[fms_fatwa_directory]' ],
            'ask_question'   => [ 'title' => 'Ask a Question',    'shortcode' => '[fms_ask_question]' ],
            'login'          => [ 'title' => 'Login',             'shortcode' => '[fms_login_form]' ],
            'register'       => [ 'title' => 'Register',          'shortcode' => '[fms_register_form]' ],
            'forgot_password'=> [ 'title' => 'Forgot Password',   'shortcode' => '[fms_forgot_password]' ],
            'user_dashboard' => [ 'title' => 'My Questions',      'shortcode' => '[fms_user_dashboard]' ],
            'staff_dashboard'=> [ 'title' => 'Staff Dashboard',   'shortcode' => '[fms_staff_dashboard]' ],
            'staff_analytics'=> [ 'title' => 'Staff Analytics',   'shortcode' => '[fms_staff_analytics]' ],
        ];
    }

    public static function css_variables( array $design ): string {
        $d = wp_parse_args( $design, self::design() );
        $vars = [
            '--fms-bg'           => $d['bg_color'],
            '--fms-surface'      => $d['surface_color'],
            '--fms-text'         => $d['text_color'],
            '--fms-muted'        => $d['muted_color'],
            '--fms-accent'       => $d['accent_color'],
            '--fms-border'       => $d['border_color'],
            '--fms-success'      => $d['success_color'],
            '--fms-warning'      => $d['warning_color'],
            '--fms-error'        => $d['error_color'],
            '--fms-radius'       => $d['border_radius'] . 'px',
            '--fms-container'    => $d['container_width'] . 'px',
            '--fms-card-pad'     => $d['card_padding'] . 'px',
            '--fms-spacing'      => $d['spacing'] . 'px',
            '--fms-font-base'    => $d['font_size_base'] . 'px',
            '--fms-font-title'   => $d['font_size_title'] . 'px',
            '--fms-font-meta'    => $d['font_size_meta'] . 'px',
            '--fms-font-btn'     => $d['font_size_button'] . 'px',
            '--fms-btn-bg'       => $d['btn_bg'],
            '--fms-btn-text'     => $d['btn_text'],
            '--fms-btn-border'   => $d['btn_border'] ?: $d['btn_bg'],
            '--fms-btn-hover-bg' => $d['btn_hover_bg'],
            '--fms-btn-hover-text' => $d['btn_hover_text'],
            '--fms-btn-hover-border' => $d['btn_hover_border'] ?: $d['btn_hover_bg'],
            '--fms-btn-radius'   => $d['button_radius'] . 'px',
            '--fms-input-radius' => $d['input_radius'] . 'px',
            // Pills
            '--fms-pill-bg'          => $d['pill_bg'],
            '--fms-pill-text'        => $d['pill_text'],
            '--fms-pill-border'      => $d['pill_border'] ?: 'transparent',
            '--fms-pill-hover-bg'    => $d['pill_hover_bg'],
            '--fms-pill-hover-text'  => $d['pill_hover_text'],
            '--fms-pill-hover-border'=> $d['pill_hover_border'] ?: 'transparent',
            '--fms-pill-active-bg'   => $d['pill_active_bg'],
            '--fms-pill-active-text' => $d['pill_active_text'],
            '--fms-pill-active-border'=> $d['pill_active_border'] ?: $d['pill_active_bg'],
            '--fms-pill-radius'      => ( $d['pill_radius'] ?? '6' ) . 'px',
            '--fms-pill-pad'         => ( $d['pill_pad_y'] ?? '6' ) . 'px ' . ( $d['pill_pad_x'] ?? '16' ) . 'px',
            // Pagination
            '--fms-pag-bg'          => $d['pag_bg'],
            '--fms-pag-text'        => $d['pag_text'],
            '--fms-pag-border'      => $d['pag_border'],
            '--fms-pag-hover-bg'    => $d['pag_hover_bg'],
            '--fms-pag-hover-text'  => $d['pag_hover_text'],
            '--fms-pag-hover-border'=> $d['pag_hover_border'],
            '--fms-pag-active-bg'   => $d['pag_active_bg'],
            '--fms-pag-active-text' => $d['pag_active_text'],
            '--fms-pag-active-border'=> $d['pag_active_border'] ?: $d['pag_active_bg'],
            '--fms-pag-radius'      => ( $d['pag_radius'] ?? '8' ) . 'px',
            '--fms-pag-gap'         => ( $d['pag_gap'] ?? '6' ) . 'px',
            '--fms-pag-bw'          => ( $d['pag_border_width'] ?? '1' ) . 'px',
            '--fms-pag-hover-bw'    => ( $d['pag_hover_border_width'] ?? '1' ) . 'px',
            '--fms-pag-active-bw'   => ( $d['pag_active_border_width'] ?? '2' ) . 'px',
            '--fms-pag-ellipsis-color'=> $d['pag_ellipsis_color'] ?: '#9ca3af',
            '--fms-pag-ellipsis-size' => ( $d['pag_ellipsis_size'] ?? '20' ) . 'px',
            '--fms-shadow'       => '0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04)',
            '--fms-shadow-lg'    => '0 4px 12px rgba(0,0,0,0.08)',
            '--fms-dir-bg'       => $d['dir_section_bg'] ?: 'transparent',
            '--fms-dir-radius'   => ( $d['dir_section_radius'] ?? '12' ) . 'px',
            '--fms-dir-pad'      => ( $d['dir_section_padding'] ?? '24' ) . 'px',
            '--fms-dir-border'   => $d['dir_section_border'] ?: 'transparent',
            '--fms-dir-empty'    => $d['dir_empty_color'] ?: '#6b7280',
            '--fms-dir-arrow-bg' => $d['dir_arrow_bg'] ?: 'rgba(0,0,0,0.05)',
            '--fms-dir-arrow-color' => $d['dir_arrow_color'] ?: '#4a3c2f',
            '--fms-dir-loading-text' => $d['dir_loading_text'] ?: '#6b7280',
            '--fms-dir-loading-spinner' => $d['dir_loading_spinner'] ?: '#4a3c2f',
            // Directory elements
            '--fms-dir-search-bg'      => $d['dir_search_bg'] ?: '#ffffff',
            '--fms-dir-search-text'    => $d['dir_search_text'] ?: '#111827',
            '--fms-dir-search-placeholder' => $d['dir_search_placeholder'] ?: '#9ca3af',
            '--fms-dir-search-border'  => $d['dir_search_border'] ?: '#e5e7eb',
            '--fms-dir-search-border-w'=> ( $d['dir_search_border_w'] ?? '1' ) . 'px',
            '--fms-dir-search-focus'   => $d['dir_search_focus'] ?: '#4a3c2f',
            '--fms-dir-search-focus-w' => ( $d['dir_search_focus_w'] ?? '2' ) . 'px',
            '--fms-dir-search-radius'  => ( $d['dir_search_radius'] ?? '10' ) . 'px',
            '--fms-dir-search-height'  => ( $d['dir_search_height'] ?? '46' ) . 'px',
            '--fms-dir-ask-bg'         => $d['dir_ask_bg'] ?: '#4a3c2f',
            '--fms-dir-ask-text'       => $d['dir_ask_text'] ?: '#ffffff',
            '--fms-dir-ask-border'     => $d['dir_ask_border'] ?: '#4a3c2f',
            '--fms-dir-ask-border-w'   => ( $d['dir_ask_border_w'] ?? '1' ) . 'px',
            '--fms-dir-ask-hover'      => $d['dir_ask_hover_bg'] ?: '#3a2e23',
            '--fms-dir-ask-hover-text' => $d['dir_ask_hover_text'] ?: '#ffffff',
            '--fms-dir-ask-hover-border'=> $d['dir_ask_hover_border'] ?: '#3a2e23',
            '--fms-dir-ask-radius'     => ( $d['dir_ask_radius'] ?? '8' ) . 'px',
            '--fms-dir-card-bg'        => $d['dir_card_bg'] ?: '#ffffff',
            '--fms-dir-card-border'    => $d['dir_card_border'] ?: '#e5e7eb',
            '--fms-dir-card-hover-border' => $d['dir_card_hover_border'] ?: '#4a3c2f',
            '--fms-dir-card-radius'    => ( $d['dir_card_radius'] ?? '10' ) . 'px',
            '--fms-dir-card-pad'       => ( $d['dir_card_padding'] ?? '20' ) . 'px',
            '--fms-dir-card-title'     => $d['dir_card_title_color'] ?: '#111827',
            '--fms-dir-card-meta'      => $d['dir_card_meta_color'] ?: '#6b7280',
            '--fms-dir-card-excerpt'   => $d['dir_card_excerpt_color'] ?: '#374151',
            // Ask a Question
            '--fms-aq-wrapper-bg'      => $d['aq_wrapper_bg'] ?: 'transparent',
            '--fms-aq-wrap-radius'     => ( $d['aq_wrap_radius'] ?? '0' ) . 'px',
            '--fms-aq-wrap-border-color'=> $d['aq_wrap_border_color'] ?: 'transparent',
            '--fms-aq-wrap-border-w'   => ( $d['aq_wrap_border_w'] ?? '0' ) . 'px',
            '--fms-aq-wrap-pt'         => ( $d['aq_wrap_pt'] ?? '24' ) . 'px',
            '--fms-aq-wrap-pr'         => ( $d['aq_wrap_pr'] ?? '24' ) . 'px',
            '--fms-aq-wrap-pb'         => ( $d['aq_wrap_pb'] ?? '24' ) . 'px',
            '--fms-aq-wrap-pl'         => ( $d['aq_wrap_pl'] ?? '24' ) . 'px',
            '--fms-aq-max-width'       => ( ! empty( $d['aq_max_width'] ) ? $d['aq_max_width'] : '640' ) . 'px',
            '--fms-aq-title-color'     => $d['aq_title_color'] ?: '#111827',
            '--fms-aq-title-size'      => ( $d['aq_title_size'] ?? '22' ) . 'px',
            '--fms-aq-subtitle-color'  => $d['aq_subtitle_color'] ?: '#6b7280',
            '--fms-aq-subtitle-size'   => ( $d['aq_subtitle_size'] ?? '14' ) . 'px',
            '--fms-aq-subtitle-ml'     => ( $d['aq_subtitle_ml'] ?? '0' ) . 'px',
            '--fms-aq-subtitle-mr'     => ( $d['aq_subtitle_mr'] ?? '0' ) . 'px',
            '--fms-aq-form-bg'         => $d['aq_form_bg'] ?: '#ffffff',
            '--fms-aq-form-border'     => $d['aq_form_border'] ?: '#e5e7eb',
            '--fms-aq-form-border-w'   => ( $d['aq_form_border_w'] ?? '1' ) . 'px',
            '--fms-aq-form-radius'     => ( $d['aq_form_radius'] ?? '10' ) . 'px',
            '--fms-aq-form-pad'        => ( $d['aq_form_pad'] ?? '24' ) . 'px',
            '--fms-aq-label-color'     => $d['aq_label_color'] ?: '#374151',
            '--fms-aq-label-size'      => ( $d['aq_label_size'] ?? '13' ) . 'px',
            '--fms-aq-input-bg'        => $d['aq_input_bg'] ?: '#ffffff',
            '--fms-aq-input-text'      => $d['aq_input_text'] ?: '#111827',
            '--fms-aq-input-placeholder'=> $d['aq_input_placeholder'] ?: '#9ca3af',
            '--fms-aq-input-border'    => $d['aq_input_border'] ?: '#e5e7eb',
            '--fms-aq-input-border-w'  => ( $d['aq_input_border_w'] ?? '1' ) . 'px',
            '--fms-aq-input-focus'     => $d['aq_input_focus'] ?: '#4a3c2f',
            '--fms-aq-input-focus-w'   => ( $d['aq_input_focus_w'] ?? '2' ) . 'px',
            '--fms-aq-input-radius'    => ( $d['aq_input_radius'] ?? '8' ) . 'px',
            '--fms-aq-textarea-h'      => ( $d['aq_textarea_height'] ?? '140' ) . 'px',
            '--fms-aq-btn-bg'          => $d['aq_btn_bg'] ?: '#4a3c2f',
            '--fms-aq-btn-text'        => $d['aq_btn_text'] ?: '#ffffff',
            '--fms-aq-btn-border'      => $d['aq_btn_border'] ?: '#4a3c2f',
            '--fms-aq-btn-border-w'    => ( $d['aq_btn_border_w'] ?? '1' ) . 'px',
            '--fms-aq-btn-radius'      => ( $d['aq_btn_radius'] ?? '8' ) . 'px',
            '--fms-aq-btn-hover-bg'    => $d['aq_btn_hover_bg'] ?: '#3a2e23',
            '--fms-aq-btn-hover-text'  => $d['aq_btn_hover_text'] ?: '#ffffff',
            '--fms-aq-btn-hover-border'=> $d['aq_btn_hover_border'] ?: '#3a2e23',
            '--fms-aq-lo-bg'           => $d['aq_lo_bg'] ?: '#ffffff',
            '--fms-aq-lo-border'       => $d['aq_lo_border'] ?: '#e5e7eb',
            '--fms-aq-lo-border-w'     => ( $d['aq_lo_border_w'] ?? '1' ) . 'px',
            '--fms-aq-lo-radius'       => ( $d['aq_lo_radius'] ?? '14' ) . 'px',
            '--fms-aq-lo-pad'          => ( $d['aq_lo_pad'] ?? '40' ) . 'px',
            '--fms-aq-lo-text-color'   => $d['aq_lo_text_color'] ?: '#374151',
            '--fms-aq-lo-text-size'    => ( $d['aq_lo_text_size'] ?? '15' ) . 'px',
            '--fms-aq-lo-btn-bg'       => $d['aq_lo_btn_bg'] ?: '#4a3c2f',
            '--fms-aq-lo-btn-text'     => $d['aq_lo_btn_text'] ?: '#ffffff',
            '--fms-aq-lo-btn-border'   => $d['aq_lo_btn_border'] ?: '#4a3c2f',
            '--fms-aq-lo-btn-border-w' => ( $d['aq_lo_btn_border_w'] ?? '1' ) . 'px',
            '--fms-aq-lo-btn-radius'   => ( $d['aq_lo_btn_radius'] ?? '8' ) . 'px',
            '--fms-aq-lo-btn-hover-bg' => $d['aq_lo_btn_hover_bg'] ?: '#3a2e23',
            '--fms-aq-lo-btn-hover-text'=> $d['aq_lo_btn_hover_text'] ?: '#ffffff',
            '--fms-aq-lo-btn-hover-border'=> $d['aq_lo_btn_hover_border'] ?: '#3a2e23',
            '--fms-single-bg'       => $d['single_section_bg'] ?: 'transparent',
            '--fms-single-radius'   => ( $d['single_section_radius'] ?? '12' ) . 'px',
            '--fms-single-pad'      => ( $d['single_section_padding'] ?? '24' ) . 'px',
            '--fms-single-border'   => $d['single_section_border'] ?: 'transparent',
            '--fms-single-page-mt'  => ( $d['single_page_margin_top'] ?? '0' ) . 'px',
            '--fms-single-page-mr'  => ( $d['single_page_margin_right'] ?? '0' ) . 'px',
            '--fms-single-page-mb'  => ( $d['single_page_margin_bottom'] ?? '0' ) . 'px',
            '--fms-single-page-ml'  => ( $d['single_page_margin_left'] ?? '0' ) . 'px',
            '--fms-single-gap'      => ( $d['single_section_gap'] ?? '20' ) . 'px',
            '--fms-single-col-gap'  => ( $d['single_col_gap'] ?? '32' ) . 'px',
            '--fms-sfp-a-mb'        => ( $d['sfp_a_mb'] ?? '20' ) . 'px',
            '--fms-single-title-bg'    => $d['single_title_bg'] ?: '#1e293b',
            '--fms-single-title-text'  => $d['single_title_text'] ?: '#ffffff',
            '--fms-single-title-pad'   => ( $d['single_title_padding'] ?? '32' ) . 'px',
            '--fms-single-title-radius'=> ( $d['single_title_radius'] ?? '10' ) . 'px',
            '--fms-single-title-mt'    => ( $d['single_title_margin_top'] ?? '0' ) . 'px',
            '--fms-single-title-mr'    => ( $d['single_title_margin_right'] ?? '0' ) . 'px',
            '--fms-single-title-mb'    => ( $d['single_title_margin_bottom'] ?? '24' ) . 'px',
            '--fms-single-title-ml'    => ( $d['single_title_margin_left'] ?? '0' ) . 'px',
            '--fms-single-title-fsize' => ( $d['single_title_font_size'] ?? '28' ) . 'px',
            '--fms-single-title-fweight'=> $d['single_title_font_weight'] ?? '700',
            '--fms-single-title-lh'    => $d['single_title_line_height'] ?? '1.3',
            '--fms-single-title-ls'    => ( $d['single_title_letter_spacing'] ?? '0' ) . 'px',
            '--fms-single-title-align' => $d['single_title_text_align'] ?? 'left',
            // Back to Library
            '--fms-sfp-back-bg'        => $d['sfp_back_bg'] ?: '#ffffff',
            '--fms-sfp-back-text'      => $d['sfp_back_text'] ?: '#374151',
            '--fms-sfp-back-border'    => $d['sfp_back_border'] ?: '#e5e7eb',
            '--fms-sfp-back-border-w'  => ( $d['sfp_back_border_w'] ?? '1' ) . 'px',
            '--fms-sfp-back-hover-bg'  => $d['sfp_back_hover_bg'] ?: '#f3f4f6',
            '--fms-sfp-back-hover-text'=> $d['sfp_back_hover_text'] ?: '#111827',
            '--fms-sfp-back-hover-border'=> $d['sfp_back_hover_border'] ?: '#d1d5db',
            '--fms-sfp-back-radius'    => ( $d['sfp_back_radius'] ?? '8' ) . 'px',
            '--fms-sfp-back-pad-h'     => ( $d['sfp_back_pad_h'] ?? '16' ) . 'px',
            '--fms-sfp-back-pad-v'     => ( $d['sfp_back_pad_v'] ?? '8' ) . 'px',
            '--fms-sfp-back-size'      => ( $d['sfp_back_size'] ?? '13' ) . 'px',
            '--fms-sfp-back-mt'        => ( $d['sfp_back_mt'] ?? '0' ) . 'px',
            '--fms-sfp-back-ml'        => ( $d['sfp_back_ml'] ?? '0' ) . 'px',
            '--fms-sfp-back-mb'        => ( $d['sfp_back_mb'] ?? '20' ) . 'px',
            // Question
            '--fms-sfp-q-bg'           => $d['sfp_q_bg'] ?: '#ffffff',
            '--fms-sfp-q-text'         => $d['sfp_q_text'] ?: '#111827',
            '--fms-sfp-q-label'        => $d['sfp_q_label'] ?: '#6b7280',
            '--fms-sfp-q-border'       => $d['sfp_q_border'] ?: '#e5e7eb',
            '--fms-sfp-q-border-w'     => ( $d['sfp_q_border_w'] ?? '1' ) . 'px',
            '--fms-sfp-q-radius'       => ( $d['sfp_q_radius'] ?? '10' ) . 'px',
            '--fms-sfp-q-pad'          => ( $d['sfp_q_padding'] ?? '24' ) . 'px',
            '--fms-sfp-q-fsize'        => ( $d['sfp_q_font_size'] ?? '16' ) . 'px',
            '--fms-sfp-q-lh'           => $d['sfp_q_line_height'] ?? '1.8',
            // Answer
            '--fms-sfp-a-bg'           => $d['sfp_a_bg'] ?: '#ffffff',
            '--fms-sfp-a-text'         => $d['sfp_a_text'] ?: '#111827',
            '--fms-sfp-a-label'        => $d['sfp_a_label'] ?: '#6b7280',
            '--fms-sfp-a-border'       => $d['sfp_a_border'] ?: '#e5e7eb',
            '--fms-sfp-a-border-w'     => ( $d['sfp_a_border_w'] ?? '1' ) . 'px',
            '--fms-sfp-a-radius'       => ( $d['sfp_a_radius'] ?? '10' ) . 'px',
            '--fms-sfp-a-pad'          => ( $d['sfp_a_padding'] ?? '24' ) . 'px',
            '--fms-sfp-a-fsize'        => ( $d['sfp_a_font_size'] ?? '16' ) . 'px',
            '--fms-sfp-a-lh'           => $d['sfp_a_line_height'] ?? '1.9',
            '--fms-arabic-font'        => "'" . ( $d['sfp_arabic_font'] ?? 'Amiri' ) . "', serif",
            '--fms-arabic-size'        => ( $d['sfp_arabic_size'] ?? '19' ) . 'px',
            '--fms-arabic-lh'          => $d['sfp_arabic_lh'] ?? '2.4',
            // Per-language answer font stacks (English / Arabic / Urdu)
            // Empty saved fallbacks (?:) fall back to sensible defaults so English never drops to bare serif.
            '--fms-font-en'            => self::css_font_stack( $d['sfp_en_font'] ?? '', ( $d['sfp_en_fallback'] ?? '' ) ?: "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif" ),
            '--fms-font-ar'            => self::css_font_stack( ( $d['sfp_arabic_font'] ?? '' ) ?: 'Amiri', ( $d['sfp_ar_fallback'] ?? '' ) ?: "'Amiri', 'Noto Naskh Arabic', serif" ),
            '--fms-font-ur'            => self::css_font_stack( ( $d['sfp_ur_font'] ?? '' ) ?: 'Jameel Noori Nastaleeq', ( $d['sfp_ur_fallback'] ?? '' ) ?: "'Noto Nastaliq Urdu', serif" ),
            '--fms-ur-size'            => ( $d['sfp_ur_size'] ?? '20' ) . 'px',
            '--fms-ur-lh'              => $d['sfp_ur_lh'] ?? '2.6',
            // Sidebar
            '--fms-sfp-sb-bg'          => $d['sfp_sb_bg'] ?: '#ffffff',
            '--fms-sfp-sb-text'        => $d['sfp_sb_text'] ?: '#111827',
            '--fms-sfp-sb-label'       => $d['sfp_sb_label'] ?: '#6b7280',
            '--fms-sfp-sb-icon'        => $d['sfp_sb_icon'] ?: '#6b7280',
            '--fms-sfp-sb-border'      => $d['sfp_sb_border'] ?: '#e5e7eb',
            '--fms-sfp-sb-border-w'    => ( $d['sfp_sb_border_w'] ?? '1' ) . 'px',
            '--fms-sfp-sb-divider'     => $d['sfp_sb_divider'] ?: '#e5e7eb',
            '--fms-sfp-sb-radius'      => ( $d['sfp_sb_radius'] ?? '10' ) . 'px',
            '--fms-sfp-sb-pad'         => ( $d['sfp_sb_padding'] ?? '20' ) . 'px',
            // Nav
            '--fms-sfp-nav-bg'         => $d['sfp_nav_bg'] ?: '#ffffff',
            '--fms-sfp-nav-text'       => $d['sfp_nav_text'] ?: '#111827',
            '--fms-sfp-nav-label'      => $d['sfp_nav_label'] ?: '#6b7280',
            '--fms-sfp-nav-border'     => $d['sfp_nav_border'] ?: '#e5e7eb',
            '--fms-sfp-nav-border-w'   => ( $d['sfp_nav_border_w'] ?? '1' ) . 'px',
            '--fms-sfp-nav-hover-bg'   => $d['sfp_nav_hover_bg'] ?: '#f9fafb',
            '--fms-sfp-nav-hover-text' => $d['sfp_nav_hover_text'] ?: '#4a3c2f',
            '--fms-sfp-nav-hover-label' => $d['sfp_nav_hover_label'] ?: '#ffffff',
            '--fms-sfp-nav-hover-title' => $d['sfp_nav_hover_title'] ?: '#ffffff',
            '--fms-sfp-nav-hover'      => $d['sfp_nav_hover_border'] ?: '#4a3c2f',
            '--fms-sfp-nav-radius'     => ( $d['sfp_nav_radius'] ?? '10' ) . 'px',
            '--fms-sfp-nav-pad'        => ( $d['sfp_nav_padding'] ?? '16' ) . 'px',
            '--fms-sfp-nav-gap'        => ( $d['sfp_nav_gap'] ?? '16' ) . 'px',
            // My Questions
            '--fms-mq-wrap-bg'         => $d['mq_wrap_bg'] ?: 'transparent',
            '--fms-mq-wrap-border-color'=> $d['mq_wrap_border_color'] ?: 'transparent',
            '--fms-mq-wrap-border-w'   => ( $d['mq_wrap_border_w'] ?? '0' ) . 'px',
            '--fms-mq-wrap-radius'     => ( $d['mq_wrap_radius'] ?? '0' ) . 'px',
            '--fms-mq-wrap-pad'        => ( $d['mq_wrap_padding'] ?? '0' ) . 'px',
            '--fms-mq-tbl-bg'          => $d['mq_tbl_bg'] ?: '#ffffff',
            '--fms-mq-tbl-border'      => $d['mq_tbl_border'] ?: '#e5e7eb',
            '--fms-mq-tbl-head-bg'     => $d['mq_tbl_head_bg'] ?: '#f8fafc',
            '--fms-mq-tbl-head-text'   => $d['mq_tbl_head_text'] ?: '#374151',
            '--fms-mq-tbl-text'        => $d['mq_tbl_text'] ?: '#111827',
            '--fms-mq-tbl-alt'         => $d['mq_tbl_alt_bg'] ?: '#fafafa',
            '--fms-mq-tbl-radius'      => ( $d['mq_tbl_radius'] ?? '10' ) . 'px',
            '--fms-mq-card-bg'         => $d['mq_card_bg'] ?: '#ffffff',
            '--fms-mq-card-text'       => $d['mq_card_text'] ?: '#111827',
            '--fms-mq-card-border'     => $d['mq_card_border'] ?: '#e5e7eb',
            '--fms-mq-card-radius'     => ( $d['mq_card_radius'] ?? '10' ) . 'px',
            '--fms-mq-card-pad'        => ( $d['mq_card_padding'] ?? '16' ) . 'px',
            '--fms-mq-card-gap'        => ( $d['mq_card_gap'] ?? '12' ) . 'px',
            '--fms-mq-ask-bg'          => $d['mq_ask_bg'] ?: '#4a3c2f',
            '--fms-mq-ask-text'        => $d['mq_ask_text'] ?: '#ffffff',
            '--fms-mq-ask-border'      => $d['mq_ask_border'] ?: '#4a3c2f',
            '--fms-mq-ask-border-w'    => ( $d['mq_ask_border_w'] ?? '1' ) . 'px',
            '--fms-mq-ask-hover-bg'    => $d['mq_ask_hover_bg'] ?: '#3a2e23',
            '--fms-mq-ask-hover-text'  => $d['mq_ask_hover_text'] ?: '#ffffff',
            '--fms-mq-ask-hover-border'=> $d['mq_ask_hover_border'] ?: '#3a2e23',
            '--fms-mq-ask-radius'      => ( $d['mq_ask_radius'] ?? '8' ) . 'px',
            '--fms-mq-pg-bg'           => $d['mq_pg_bg'] ?: '#ffffff',
            '--fms-mq-pg-text'         => $d['mq_pg_text'] ?: '#374151',
            '--fms-mq-pg-border'       => $d['mq_pg_border'] ?: '#e5e7eb',
            '--fms-mq-pg-bw'           => ( $d['mq_pg_border_w'] ?? '1' ) . 'px',
            '--fms-mq-pg-hover-bg'     => $d['mq_pg_hover_bg'] ?: '#f3f4f6',
            '--fms-mq-pg-hover-text'   => $d['mq_pg_hover_text'] ?: '#374151',
            '--fms-mq-pg-hover-border' => $d['mq_pg_hover_border'] ?: '#d1d5db',
            '--fms-mq-pg-hover-bw'     => ( $d['mq_pg_hover_border_w'] ?? '1' ) . 'px',
            '--fms-mq-pg-active-bg'    => $d['mq_pg_active_bg'] ?: '#4a3c2f',
            '--fms-mq-pg-active-text'  => $d['mq_pg_active_text'] ?: '#ffffff',
            '--fms-mq-pg-active-border'=> $d['mq_pg_active_border'] ?: '#4a3c2f',
            '--fms-mq-pg-active-bw'    => ( $d['mq_pg_active_border_w'] ?? '2' ) . 'px',
            '--fms-mq-pg-radius'       => ( $d['mq_pg_radius'] ?? '6' ) . 'px',
            '--fms-mq-pg-gap'          => ( $d['mq_pg_gap'] ?? '6' ) . 'px',
            '--fms-mq-pg-ellipsis-color'=> $d['mq_pg_ellipsis_color'] ?: '#9ca3af',
            '--fms-mq-pg-ellipsis-size' => ( $d['mq_pg_ellipsis_size'] ?? '20' ) . 'px',
            '--fms-mq-empty-title-color'=> $d['mq_empty_title_color'] ?: '#111827',
            '--fms-mq-empty-text-color' => $d['mq_empty_text_color'] ?: '#6b7280',
            '--fms-mq-empty-title-size' => ( $d['mq_empty_title_size'] ?? '18' ) . 'px',
            '--fms-mq-empty-text-size'  => ( $d['mq_empty_text_size'] ?? '14' ) . 'px',
            '--fms-mq-logout-bg'       => $d['mq_logout_bg'] ?: 'transparent',
            '--fms-mq-logout-text'     => $d['mq_logout_text'] ?: '#6b7280',
            '--fms-mq-logout-border'   => $d['mq_logout_border'] ?: '#e5e7eb',
            '--fms-mq-logout-border-w' => ( $d['mq_logout_border_w'] ?? '1' ) . 'px',
            '--fms-mq-logout-hover-bg' => $d['mq_logout_hover_bg'] ?: '#f3f4f6',
            '--fms-mq-logout-hover-text'=> $d['mq_logout_hover_text'] ?: '#111827',
            '--fms-mq-logout-hover-border'=> $d['mq_logout_hover_border'] ?: '#d1d5db',
            '--fms-mq-logout-radius'   => ( $d['mq_logout_radius'] ?? '6' ) . 'px',
            // Staff Dashboard
            '--fms-sd-wrap-bg'         => $d['sd_wrap_bg'] ?: 'transparent',
            '--fms-sd-wrap-border-color'=> $d['sd_wrap_border_color'] ?: 'transparent',
            '--fms-sd-wrap-border-w'   => ( $d['sd_wrap_border_w'] ?? '0' ) . 'px',
            '--fms-sd-wrap-radius'     => ( $d['sd_wrap_radius'] ?? '0' ) . 'px',
            '--fms-sd-wrap-pad'        => ( $d['sd_wrap_padding'] ?? '0' ) . 'px',
            '--fms-sd-tbl-bg'          => $d['sd_tbl_bg'] ?: '#ffffff',
            '--fms-sd-tbl-border'      => $d['sd_tbl_border'] ?: '#e5e7eb',
            '--fms-sd-tbl-head-bg'     => $d['sd_tbl_head_bg'] ?: '#f8fafc',
            '--fms-sd-tbl-head-text'   => $d['sd_tbl_head_text'] ?: '#374151',
            '--fms-sd-tbl-text'        => $d['sd_tbl_text'] ?: '#111827',
            '--fms-sd-tbl-alt'         => $d['sd_tbl_alt_bg'] ?: '#fafafa',
            '--fms-sd-tbl-radius'      => ( $d['sd_tbl_radius'] ?? '10' ) . 'px',
            '--fms-sd-btn-bg'          => $d['sd_btn_bg'] ?: '#4a3c2f',
            '--fms-sd-btn-text'        => $d['sd_btn_text'] ?: '#ffffff',
            '--fms-sd-btn-border'      => $d['sd_btn_border'] ?: '#4a3c2f',
            '--fms-sd-btn-border-w'    => ( $d['sd_btn_border_w'] ?? '1' ) . 'px',
            '--fms-sd-btn-hover'       => $d['sd_btn_hover_bg'] ?: '#3a2e23',
            '--fms-sd-btn-hover-text'  => $d['sd_btn_hover_text'] ?: '#ffffff',
            '--fms-sd-btn-hover-border'=> $d['sd_btn_hover_border'] ?: '#3a2e23',
            '--fms-sd-btn-radius'      => ( $d['sd_btn_radius'] ?? '6' ) . 'px',
            '--fms-sd-search-bg'       => $d['sd_search_bg'] ?: '#ffffff',
            '--fms-sd-search-text'     => $d['sd_search_text'] ?: '#111827',
            '--fms-sd-search-placeholder' => $d['sd_search_placeholder'] ?: '#9ca3af',
            '--fms-sd-search-border'   => $d['sd_search_border'] ?: '#e5e7eb',
            '--fms-sd-search-border-w' => ( $d['sd_search_border_w'] ?? '1' ) . 'px',
            '--fms-sd-search-focus'    => $d['sd_search_focus'] ?: '#4a3c2f',
            '--fms-sd-search-focus-w'  => ( $d['sd_search_focus_w'] ?? '2' ) . 'px',
            '--fms-sd-search-radius'   => ( $d['sd_search_radius'] ?? '8' ) . 'px',
            '--fms-sd-pg-bg'           => $d['sd_pg_bg'] ?: '#ffffff',
            '--fms-sd-pg-text'         => $d['sd_pg_text'] ?: '#374151',
            '--fms-sd-pg-border'       => $d['sd_pg_border'] ?: '#e5e7eb',
            '--fms-sd-pg-bw'           => ( $d['sd_pg_border_w'] ?? '1' ) . 'px',
            '--fms-sd-pg-hover-bg'     => $d['sd_pg_hover_bg'] ?: '#f8fafc',
            '--fms-sd-pg-hover-text'   => $d['sd_pg_hover_text'] ?: '#374151',
            '--fms-sd-pg-hover-border' => $d['sd_pg_hover_border'] ?: '#d1d5db',
            '--fms-sd-pg-hover-bw'     => ( $d['sd_pg_hover_border_w'] ?? '1' ) . 'px',
            '--fms-sd-pg-active-bg'    => $d['sd_pg_active_bg'] ?: '#4a3c2f',
            '--fms-sd-pg-active-text'  => $d['sd_pg_active_text'] ?: '#ffffff',
            '--fms-sd-pg-active-border'=> $d['sd_pg_active_border'] ?: '#4a3c2f',
            '--fms-sd-pg-active-bw'    => ( $d['sd_pg_active_border_w'] ?? '2' ) . 'px',
            '--fms-sd-pg-radius'       => ( $d['sd_pg_radius'] ?? '6' ) . 'px',
            '--fms-sd-pg-gap'          => ( $d['sd_pg_gap'] ?? '6' ) . 'px',
            '--fms-sd-pg-ellipsis-color'=> $d['sd_pg_ellipsis_color'] ?: '#9ca3af',
            '--fms-sd-pg-ellipsis-size' => ( $d['sd_pg_ellipsis_size'] ?? '20' ) . 'px',
            '--fms-sd-fil-bg'          => $d['sd_filter_bg'] ?: 'transparent',
            '--fms-sd-fil-text'        => $d['sd_filter_text'] ?: '#374151',
            '--fms-sd-fil-border'      => $d['sd_filter_border'] ?: '#e5e7eb',
            '--fms-sd-fil-border-w'    => ( $d['sd_filter_border_w'] ?? '1' ) . 'px',
            '--fms-sd-fil-radius'      => ( $d['sd_filter_radius'] ?? '20' ) . 'px',
            '--fms-sd-fil-hover-bg'    => $d['sd_filter_hover_bg'] ?: '#f3f4f6',
            '--fms-sd-fil-hover-text'  => $d['sd_filter_hover_text'] ?: '#111827',
            '--fms-sd-fil-hover-border'=> $d['sd_filter_hover_border'] ?: '#d1d5db',
            '--fms-sd-fil-active-bg'   => $d['sd_filter_active_bg'] ?: '#4a3c2f',
            '--fms-sd-fil-active-text' => $d['sd_filter_active_text'] ?: '#ffffff',
            '--fms-sd-fil-active-border'=> $d['sd_filter_active_border'] ?: '#4a3c2f',
            '--fms-sd-fil-pad-h'       => ( $d['sd_filter_pad_h'] ?? '16' ) . 'px',
            '--fms-sd-fil-pad-v'       => ( $d['sd_filter_pad_v'] ?? '6' ) . 'px',
            '--fms-sd-fil-gap'         => ( $d['sd_filter_gap'] ?? '8' ) . 'px',
            // Staff Answer Page
            '--fms-sa-wrap-bg'         => $d['sa_wrap_bg'] ?: '#ffffff',
            '--fms-sa-wrap-border'     => $d['sa_wrap_border_color'] ?: '#e5e7eb',
            '--fms-sa-wrap-border-w'   => ( $d['sa_wrap_border_w'] ?? '1' ) . 'px',
            '--fms-sa-wrap-radius'     => ( $d['sa_wrap_radius'] ?? '12' ) . 'px',
            '--fms-sa-wrap-pad'        => ( $d['sa_wrap_padding'] ?? '32' ) . 'px',
            '--fms-sa-q-bg'            => $d['sa_question_bg'] ?: '#ffffff',
            '--fms-sa-q-text'          => $d['sa_question_text'] ?: '#111827',
            '--fms-sa-q-border'        => $d['sa_question_border'] ?: '#e5e7eb',
            '--fms-sa-q-radius'        => ( $d['sa_question_radius'] ?? '10' ) . 'px',
            '--fms-sa-form-bg'         => $d['sa_form_bg'] ?: '#ffffff',
            '--fms-sa-form-border'     => $d['sa_form_border'] ?: '#e5e7eb',
            '--fms-sa-form-radius'     => ( $d['sa_form_radius'] ?? '10' ) . 'px',
            '--fms-sa-editor-bg'       => $d['sa_editor_bg'] ?: '#ffffff',
            '--fms-sa-editor-border'   => $d['sa_editor_border'] ?: '#e5e7eb',
            '--fms-sa-editor-text'     => $d['sa_editor_text'] ?: '#111827',
            '--fms-sa-toolbar-bg'      => $d['sa_toolbar_bg'] ?: '#f8fafc',
            '--fms-sa-pub-bg'          => $d['sa_publish_bg'] ?: '#4a3c2f',
            '--fms-sa-pub-text'        => $d['sa_publish_text'] ?: '#ffffff',
            '--fms-sa-pub-border'      => $d['sa_publish_border'] ?: '#4a3c2f',
            '--fms-sa-pub-border-w'    => ( $d['sa_publish_border_w'] ?? '1' ) . 'px',
            '--fms-sa-pub-hover-bg'    => $d['sa_publish_hover_bg'] ?: '#3a2e23',
            '--fms-sa-pub-hover-text'  => $d['sa_publish_hover_text'] ?: '#ffffff',
            '--fms-sa-pub-hover-border'=> $d['sa_publish_hover_border'] ?: '#3a2e23',
            '--fms-sa-pub-radius'      => ( $d['sa_publish_radius'] ?? '8' ) . 'px',
            // Auth pages
            '--fms-auth-wrap-bg'       => $d['auth_wrap_bg'] ?: 'transparent',
            '--fms-auth-wrap-pad-t'    => ( $d['auth_wrap_pad_t'] ?? '24' ) . 'px',
            '--fms-auth-wrap-pad-r'    => ( $d['auth_wrap_pad_r'] ?? '24' ) . 'px',
            '--fms-auth-wrap-pad-b'    => ( $d['auth_wrap_pad_b'] ?? '24' ) . 'px',
            '--fms-auth-wrap-pad-l'    => ( $d['auth_wrap_pad_l'] ?? '24' ) . 'px',
            '--fms-auth-wrap-border'   => $d['auth_wrap_border'] ?: 'transparent',
            '--fms-auth-wrap-border-w' => ( $d['auth_wrap_border_w'] ?? '0' ) . 'px',
            '--fms-auth-wrap-radius'   => ( $d['auth_wrap_radius'] ?? '0' ) . 'px',
            '--fms-auth-card-bg'       => $d['auth_card_bg'] ?: '#ffffff',
            '--fms-auth-card-border'   => $d['auth_card_border'] ?: '#e5e7eb',
            '--fms-auth-card-radius'   => ( $d['auth_card_radius'] ?? '12' ) . 'px',
            '--fms-auth-card-pad'      => ( $d['auth_card_padding'] ?? '24' ) . 'px',
            '--fms-auth-heading'       => $d['auth_heading_color'] ?: '#111827',
            '--fms-auth-subtitle'      => $d['auth_subtitle_color'] ?: '#6b7280',
            '--fms-auth-label'         => $d['auth_label_color'] ?: '#374151',
            '--fms-auth-input-bg'      => $d['auth_input_bg'] ?: '#ffffff',
            '--fms-auth-input-text'    => $d['auth_input_text'] ?: '#111827',
            '--fms-auth-input-placeholder' => $d['auth_input_placeholder'] ?: '#9ca3af',
            '--fms-auth-input-border'  => $d['auth_input_border'] ?: '#e5e7eb',
            '--fms-auth-input-border-w'=> ( $d['auth_input_border_w'] ?? '1' ) . 'px',
            '--fms-auth-input-focus'   => $d['auth_input_focus'] ?: '#4a3c2f',
            '--fms-auth-input-focus-w' => ( $d['auth_input_focus_w'] ?? '2' ) . 'px',
            '--fms-auth-input-radius'  => ( $d['auth_input_radius'] ?? '8' ) . 'px',
            '--fms-auth-btn-bg'        => $d['auth_btn_bg'] ?: '#4a3c2f',
            '--fms-auth-btn-text'      => $d['auth_btn_text'] ?: '#ffffff',
            '--fms-auth-btn-border'    => $d['auth_btn_border'] ?: '#4a3c2f',
            '--fms-auth-btn-border-w'  => ( $d['auth_btn_border_w'] ?? '1' ) . 'px',
            '--fms-auth-btn-hover-bg'  => $d['auth_btn_hover_bg'] ?: '#3a2e23',
            '--fms-auth-btn-hover-text'=> $d['auth_btn_hover_text'] ?: '#ffffff',
            '--fms-auth-btn-hover-border'=> $d['auth_btn_hover_border'] ?: '#3a2e23',
            '--fms-auth-btn-radius'    => ( $d['auth_btn_radius'] ?? '8' ) . 'px',
            '--fms-auth-link'          => $d['auth_link_color'] ?: '#4a3c2f',
            '--fms-auth-link-hover'    => $d['auth_link_hover'] ?: '#3a2e23',
            // Analytics
            '--fms-an-card-bg'         => $d['an_card_bg'] ?: '#ffffff',
            '--fms-an-card-border'     => $d['an_card_border'] ?: '#e5e7eb',
            '--fms-an-card-radius'     => ( $d['an_card_radius'] ?? '12' ) . 'px',
            '--fms-an-text'            => $d['an_text_color'] ?: '#111827',
            '--fms-an-label'           => $d['an_label_color'] ?: '#6b7280',
            '--fms-an-accent'          => $d['an_accent'] ?: '#4a3c2f',
            '--fms-an-success'         => $d['an_success'] ?: '#059669',
            '--fms-an-warning'         => $d['an_warning'] ?: '#b45309',
            '--fms-an-danger'          => $d['an_danger'] ?: '#dc2626',
            '--fms-an-chart-answered'  => $d['an_chart_answered'] ?: '#4a3c2f',
            '--fms-an-chart-pending'   => $d['an_chart_pending'] ?: '#d4c8bb',
            '--fms-an-chart-hover'     => $d['an_chart_hover'] ?: '#3a2e23',
            '--fms-an-chart-grid'      => $d['an_chart_grid'] ?: '#e5e7eb',
            '--fms-an-section-gap'     => ( $d['an_section_gap'] ?? '28' ) . 'px',
            '--fms-an-card-gap'        => ( $d['an_card_gap'] ?? '14' ) . 'px',
        ];
        $out = '';
        foreach ( $vars as $k => $v ) {
            $out .= "{$k}: {$v}; ";
        }
        return $out;
    }

    /**
     * Generate responsive CSS for directory layout based on design settings
     */
    public static function responsive_css( array $design ): string {
        $d = wp_parse_args( $design, self::design() );

        $css = '';

        // Desktop (>= 1025px) — default state
        $desk_gap = $d['desktop_layout'] === 'list' ? intval( $d['desktop_list_gap'] ) : intval( $d['desktop_grid_gap'] );
        $css .= self::layout_css( $d['desktop_layout'], intval( $d['desktop_columns'] ), $desk_gap );

        // Tablet (641px – 1024px)
        $tab_gap = $d['tablet_layout'] === 'list' ? intval( $d['tablet_list_gap'] ) : intval( $d['tablet_grid_gap'] );
        $css .= '@media (max-width: 1024px) { ';
        $css .= self::layout_css( $d['tablet_layout'], intval( $d['tablet_columns'] ), $tab_gap );
        $css .= ' } ';

        // Mobile (<= 640px)
        $mob_gap = $d['mobile_layout'] === 'list' ? intval( $d['mobile_list_gap'] ) : intval( $d['mobile_grid_gap'] );
        $css .= '@media (max-width: 640px) { ';
        $css .= self::layout_css( $d['mobile_layout'], intval( $d['mobile_columns'] ), $mob_gap );
        $css .= ' } ';

        return $css;
    }

    /**
     * Generate layout CSS for a single breakpoint
     */
    private static function layout_css( string $layout, int $columns, int $gap = 16 ): string {
        $css = '';
        $gap_px = $gap . 'px';
        if ( $layout === 'list' ) {
            $css .= '.fms-directory-grid { display: block; } ';
            $css .= '.fms-directory-grid .fms-fatwa-card { margin-bottom: ' . $gap_px . '; } ';
        } else {
            $css .= '.fms-directory-grid { display: grid; gap: ' . $gap_px . '; } ';
            if ( $columns === 1 ) {
                $css .= '.fms-directory-grid { grid-template-columns: 1fr; } ';
            } elseif ( $columns === 2 ) {
                $css .= '.fms-directory-grid { grid-template-columns: repeat(2, 1fr); } ';
            } else {
                $css .= '.fms-directory-grid { grid-template-columns: repeat(3, 1fr); } ';
            }
        }
        return $css;
    }

    /**
     * Build a safe CSS font stack from an admin-entered family name + fallback string.
     * Strips characters that could break out of a CSS declaration.
     */
    public static function css_font_stack( string $family, string $fallback = 'serif' ): string {
        $family   = trim( preg_replace( '/[^A-Za-z0-9 _\-]/', '', $family ) );
        $fallback = trim( preg_replace( '/[^A-Za-z0-9 _,\'\-]/', '', $fallback ) );
        $stack = '';
        if ( $family !== '' ) {
            $stack = "'" . $family . "'";
        }
        if ( $fallback !== '' ) {
            $stack = $stack !== '' ? $stack . ', ' . $fallback : $fallback;
        }
        return $stack !== '' ? $stack : 'serif';
    }

    /** Numeric sanitiser for unit-less CSS values (e.g. line-height). */
    private static function num( $val, string $fallback ): string {
        $val = ( is_string( $val ) || is_numeric( $val ) ) ? (string) $val : $fallback;
        return preg_match( '/^\d+(\.\d+)?$/', $val ) ? $val : $fallback;
    }

    /**
     * Per-language answer typography as concrete CSS (not just vars), so the correct font
     * applies in every render context (shortcode view, CPT template, and the editor iframe).
     */
    public static function answer_typography_css( array $design ): string {
        $d = wp_parse_args( $design, self::design() );

        // Empty saved values (?:) fall back to sensible defaults so English never drops to bare serif.
        $en = self::css_font_stack( $d['sfp_en_font'] ?? '', ( $d['sfp_en_fallback'] ?? '' ) ?: "-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif" );
        $ar = self::css_font_stack( ( $d['sfp_arabic_font'] ?? '' ) ?: 'Amiri', ( $d['sfp_ar_fallback'] ?? '' ) ?: "'Amiri', 'Noto Naskh Arabic', serif" );
        $ur = self::css_font_stack( ( $d['sfp_ur_font'] ?? '' ) ?: 'Jameel Noori Nastaleeq', ( $d['sfp_ur_fallback'] ?? '' ) ?: "'Noto Nastaliq Urdu', serif" );

        $ar_size = intval( $d['sfp_arabic_size'] ?? 19 );
        $ar_lh   = self::num( $d['sfp_arabic_lh'] ?? '2.4', '2.4' );
        $ur_size = intval( $d['sfp_ur_size'] ?? 20 );
        $ur_lh   = self::num( $d['sfp_ur_lh'] ?? '2.6', '2.6' );

        // Applies to both the answer and the question containers.
        $scopes = [ '.fms-answer-content', '.fms-question-content' ];
        $sel = function( string $suffix ) use ( $scopes ) {
            return implode( ',', array_map( function( $s ) use ( $suffix ) { return $s . $suffix; }, $scopes ) );
        };

        $css  = $sel( '' ) . "{font-family:{$en};}";
        $css .= $sel( ' :lang(ar)' ) . ',' . $sel( ' .fms-lang-ar' ) . ',' . $sel( ' .fms-arabic-text' ) . "{font-family:{$ar};font-size:{$ar_size}px;line-height:{$ar_lh};unicode-bidi:isolate;text-rendering:optimizeLegibility;}";
        $css .= $sel( ' :lang(ur)' ) . ',' . $sel( ' .fms-lang-ur' ) . "{font-family:{$ur};font-size:{$ur_size}px;line-height:{$ur_lh};unicode-bidi:isolate;text-rendering:optimizeLegibility;}";
        $css .= $sel( ' :lang(en)' ) . ',' . $sel( ' .fms-lang-en' ) . "{font-family:{$en};}";
        $css .= $sel( ' [dir=\"rtl\"]' ) . "{text-align:right;}";
        // Bismillah / opening / closing frame — concrete Arabic font (not the CSS var), so it
        // renders correctly even if the var is mangled by the theme's CPT template output.
        $css .= ".fms-arabic-frame{font-family:{$ar};text-rendering:optimizeLegibility;}";
        return $css;
    }

    /**
     * @font-face rules for the plugin-bundled answer fonts (Scheherazade New, Jameel Noori
     * Nastaleeq). Every family whose file exists on disk is emitted, so whichever family the
     * admin selects resolves to a real face. Browsers only
     * download a face some rendered text actually uses, so the large Urdu font loads only on
     * Urdu-containing pages.
     */
    public static function font_face_css(): string {
        // Fixed registry of bundled fonts (family => list of [file, weight]).
        $registry = [
            'Scheherazade New' => [
                [ 'file' => 'ScheherazadeNew-Regular.woff2', 'weight' => '400' ],
                [ 'file' => 'ScheherazadeNew-Bold.woff2',    'weight' => '700' ],
            ],
            'Jameel Noori Nastaleeq' => [
                [ 'file' => 'JameelNooriNastaleeq.woff2', 'weight' => '400 700' ],
            ],
        ];

        $css = '';
        foreach ( $registry as $family => $files ) {
            foreach ( $files as $f ) {
                if ( defined( 'FMS_PLUGIN_DIR' ) && file_exists( FMS_PLUGIN_DIR . 'public/fonts/' . $f['file'] ) ) {
                    $css .= self::one_font_face( $family, FMS_PLUGIN_URL . 'public/fonts/' . $f['file'], 'woff2', $f['weight'] );
                }
            }
        }
        return $css;
    }

    /** Build a single @font-face rule (family sanitised, url escaped). '' if inputs are invalid. */
    private static function one_font_face( string $family, string $url, string $format, string $weight = '400 700' ): string {
        $fmt_map = [ 'woff2' => 'woff2', 'woff' => 'woff', 'ttf' => 'truetype', 'otf' => 'opentype' ];
        $fmt    = $fmt_map[ $format ] ?? null;
        $name   = trim( preg_replace( '/[^A-Za-z0-9 _\-]/', '', $family ) );
        $weight = preg_match( '/^[0-9 ]+$/', $weight ) ? trim( $weight ) : '400 700';
        if ( ! $fmt || $name === '' ) return '';
        $url = esc_url( $url );
        return "@font-face{font-family:'{$name}';src:url('{$url}') format('{$fmt}');font-display:swap;font-weight:{$weight};font-style:normal;}";
    }

    /**
     * Render-time multilingual typography engine (English / Arabic / Urdu).
     * Non-destructive: consumes stored answer HTML and returns a processed copy with
     * language-tagged inline spans + RTL block direction. Explicit lang marks always win.
     */
    public static function apply_language_typography( string $html, string $default_lang = 'ar' ): string {
        if ( trim( $html ) === '' ) return $html;
        if ( ! class_exists( '\DOMDocument' ) ) return $html;
        if ( $default_lang !== 'ur' ) $default_lang = 'ar';

        try {
            $doc = new \DOMDocument( '1.0', 'UTF-8' );
            libxml_use_internal_errors( true );
            // PHP 8.2-safe UTF-8 load: encode non-ASCII as numeric entities (replaces the
            // deprecated mb_convert_encoding(..., 'HTML-ENTITIES', ...)).
            $encoded = mb_encode_numericentity( $html, [ 0x80, 0x10FFFF, 0, 0x10FFFF ], 'UTF-8' );
            $doc->loadHTML(
                '<div id="fms-typo-root">' . $encoded . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
            libxml_clear_errors();

            $xpath = new \DOMXPath( $doc );

            // 1) Inline: wrap Arabic-script runs inside each text node (snapshot the live list
            //    first, since we replace nodes while iterating).
            foreach ( iterator_to_array( $xpath->query( '//text()' ) ) as $node ) {
                $text = $node->nodeValue;
                if ( $text === null || trim( $text ) === '' ) continue;
                if ( ! preg_match( self::RE_ARABIC, $text ) ) continue;
                if ( self::typo_has_lang_ancestor( $node ) ) continue;    // explicit mark wins
                if ( self::typo_is_marked( $node->parentNode ) ) continue; // already processed
                self::typo_wrap_node( $doc, $node, $default_lang );
            }

            // 2) Block direction: pure Arabic-script blocks (Arabic or Urdu) become RTL.
            foreach ( $xpath->query( '//p | //div | //li | //blockquote | //h1 | //h2 | //h3 | //h4' ) as $para ) {
                $text = $para->textContent;
                if ( trim( $text ) === '' ) continue;
                if ( $para->getAttribute( 'dir' ) !== '' ) continue;
                if ( ! preg_match( self::RE_ARABIC, $text ) ) continue;
                if ( preg_match( '/[a-zA-Z]/', $text ) ) continue; // mixed → base stays LTR
                $existing = $para->getAttribute( 'style' );
                $para->setAttribute( 'dir', 'rtl' );
                if ( stripos( (string) $existing, 'text-align' ) === false ) {
                    $para->setAttribute( 'style', 'text-align:right;direction:rtl;' . $existing );
                }
            }

            $root = $doc->getElementById( 'fms-typo-root' );
            if ( ! $root ) return $html;
            $output = '';
            foreach ( $root->childNodes as $child ) {
                $output .= $doc->saveHTML( $child );
            }
            return $output;
        } catch ( \Throwable $e ) {
            return $html;
        }
    }

    /** True if any ancestor carries an explicit lang attribute or fms-lang-* class. */
    private static function typo_has_lang_ancestor( \DOMNode $node ): bool {
        $p = $node->parentNode;
        while ( $p instanceof \DOMElement ) {
            if ( $p->getAttribute( 'id' ) === 'fms-typo-root' ) break;
            if ( $p->getAttribute( 'lang' ) !== '' ) return true;
            $cls = $p->getAttribute( 'class' );
            if ( $cls !== '' && strpos( $cls, 'fms-lang-' ) !== false ) return true;
            $p = $p->parentNode;
        }
        return false;
    }

    /** True if the element is one of our own language spans (from a prior pass). */
    private static function typo_is_marked( $el ): bool {
        if ( ! ( $el instanceof \DOMElement ) || $el->nodeName !== 'span' ) return false;
        $cls = $el->getAttribute( 'class' );
        return $cls !== '' && ( strpos( $cls, 'fms-lang-' ) !== false || strpos( $cls, 'fms-arabic-text' ) !== false );
    }

    /** Split one text node into Latin (left as-is) + Arabic-script runs (wrapped in lang spans). */
    private static function typo_wrap_node( \DOMDocument $doc, \DOMNode $node, string $default_lang ): void {
        $text  = $node->nodeValue;
        $parts = preg_split( self::RE_ARABIC_RUN, $text, -1, PREG_SPLIT_DELIM_CAPTURE );
        if ( ! is_array( $parts ) || count( $parts ) <= 1 ) return;

        $node_lang = self::classify_arabic_script( $text, $default_lang );
        $frag = $doc->createDocumentFragment();

        foreach ( $parts as $part ) {
            if ( $part === '' ) continue;
            if ( preg_match( self::RE_ARABIC, $part ) ) {
                // Peel Quranic passages to Arabic even inside an Urdu node.
                $run_lang = preg_match( self::RE_QURANIC, $part ) ? 'ar' : $node_lang;
                $span = $doc->createElement( 'span' );
                $span->setAttribute( 'class', 'fms-lang-' . $run_lang );
                $span->setAttribute( 'lang', $run_lang );
                $span->setAttribute( 'dir', 'rtl' );
                $span->appendChild( $doc->createTextNode( $part ) );
                $frag->appendChild( $span );
            } else {
                $frag->appendChild( $doc->createTextNode( $part ) );
            }
        }
        if ( $frag->hasChildNodes() ) {
            $node->parentNode->replaceChild( $frag, $node );
        }
    }

    /**
     * Heuristic Arabic-vs-Urdu classifier for a run of Arabic-script text. Explicit editor
     * marks bypass this; it is used only for un-marked content and is biased to Arabic when
     * uncertain (protects Quranic passages from receiving the Urdu Nastaliq font).
     */
    public static function classify_arabic_script( string $text, string $default_lang = 'ar' ): string {
        // Strong Urdu-only letters: ٹ ڈ ڑ ں ھ ہ ۀ ۂ ۃ ے ۓ ی (farsi yeh)
        $urdu_strong = preg_match_all( '/[\x{0679}\x{0688}\x{0691}\x{06BA}\x{06BE}\x{06C0}\x{06C1}\x{06C2}\x{06C3}\x{06D2}\x{06D3}\x{06CC}]/u', $text, $m1 ) ? count( $m1[0] ) : 0;
        // Persian/Urdu shared letters (weaker signal): پ چ ژ گ ک ڭ
        $urdu_weak = preg_match_all( '/[\x{067E}\x{0686}\x{0698}\x{06AF}\x{06A9}\x{06AD}]/u', $text, $m2 ) ? count( $m2[0] ) : 0;
        // Arabic-leaning letters: ة(teh marbuta) ك(arabic kaf) ي(arabic yeh) ى(alef maqsura)
        $arabic_lean = preg_match_all( '/[\x{0629}\x{0643}\x{064A}\x{0649}]/u', $text, $m3 ) ? count( $m3[0] ) : 0;
        $quranic = preg_match( self::RE_QURANIC, $text ) ? 1 : 0;

        if ( $quranic && $urdu_strong === 0 ) return 'ar';

        $urdu_score   = $urdu_strong * 3 + $urdu_weak;
        $arabic_score = $arabic_lean * 2 + $quranic * 5;

        if ( $urdu_score > 0 && $urdu_score >= $arabic_score ) return 'ur';
        if ( $arabic_score > 0 ) return 'ar';
        if ( $urdu_score > 0 ) return 'ur';
        return $default_lang === 'ur' ? 'ur' : 'ar';
    }

    /**
     * Cached wrapper around apply_language_typography(). Caches processed HTML in post meta
     * keyed by a hash of (answer + default + engine version). The authored answer_html is
     * never modified; the cache is derived and self-invalidates when the answer changes.
     */
    public static function get_typography_cached( int $post_id, string $html, string $default_lang = 'ar', string $slot = 'answer' ): string {
        $slot = preg_replace( '/[^a-z]/', '', $slot );
        if ( $slot === '' ) $slot = 'answer';
        $hash_key = '_fms_typo_' . $slot . '_hash';
        $html_key = '_fms_typo_' . $slot . '_html';

        $hash = md5( $html . '|' . $default_lang . '|' . self::TYPO_ENGINE_VERSION );
        if ( get_post_meta( $post_id, $hash_key, true ) === $hash ) {
            $cached = get_post_meta( $post_id, $html_key, true );
            if ( is_string( $cached ) && $cached !== '' ) return $cached;
        }
        $processed = self::apply_language_typography( $html, $default_lang );
        update_post_meta( $post_id, $html_key, $processed );
        update_post_meta( $post_id, $hash_key, $hash );
        return $processed;
    }

    /**
     * Back-compat shim for the previous binary Arabic wrapper. Delegates to the new engine.
     */
    public static function wrap_arabic_text( string $html ): string {
        return self::apply_language_typography( $html, 'ar' );
    }
}
