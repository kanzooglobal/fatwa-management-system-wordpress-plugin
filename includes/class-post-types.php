<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Post_Types {

    public static function register(): void {
        self::register_post_type();
        self::register_taxonomy();
        self::register_meta();
    }

    private static function register_post_type(): void {
        $labels = [
            'name'               => 'Fatwas',
            'singular_name'      => 'Fatwa',
            'add_new'            => 'Add New Fatwa',
            'add_new_item'       => 'Add New Fatwa',
            'edit_item'          => 'Edit Fatwa',
            'new_item'           => 'New Fatwa',
            'view_item'          => 'View Fatwa',
            'search_items'       => 'Search Fatwas',
            'not_found'          => 'No fatwas found',
            'not_found_in_trash' => 'No fatwas found in trash',
            'menu_name'          => 'Fatwas',
        ];

        register_post_type( 'fatwa', [
            'labels'              => $labels,
            'public'              => true,
            'has_archive'         => false,
            'show_in_menu'        => false, // We handle the menu ourselves
            'show_in_rest'        => true,
            'supports'            => [ 'title', 'editor', 'author', 'revisions' ],
            'rewrite'             => [ 'slug' => 'fatwa', 'with_front' => false ],
            'capability_type'     => 'post',
            'menu_icon'           => 'dashicons-book-alt',
            'exclude_from_search' => false,
        ]);
    }

    private static function register_taxonomy(): void {
        $labels = [
            'name'              => 'Fatwa Categories',
            'singular_name'     => 'Fatwa Category',
            'search_items'      => 'Search Categories',
            'all_items'         => 'All Categories',
            'parent_item'       => 'Parent Category',
            'parent_item_colon' => 'Parent Category:',
            'edit_item'         => 'Edit Category',
            'update_item'       => 'Update Category',
            'add_new_item'      => 'Add New Category',
            'new_item_name'     => 'New Category Name',
            'menu_name'         => 'Categories',
        ];

        register_taxonomy( 'fatwa_category', 'fatwa', [
            'labels'            => $labels,
            'hierarchical'      => true,
            'public'            => true,
            'show_in_rest'      => true,
            'show_admin_column' => true,
            'rewrite'           => [ 'slug' => 'fatwa-category' ],
        ]);
    }

    private static function register_meta(): void {
        $meta_fields = [
            'fatwa_id'                    => 'string',
            'asked_date'                  => 'string',
            'answer_html'                 => 'string',
            'status_workflow'             => 'string',
            'suggested_category_text'     => 'string',
            'suggested_category_status'   => 'string',
            'answered_by'                 => 'integer',
            'answered_at'                 => 'string',
            'fms_view_count'              => 'integer',
            'fms_answered_by_name'        => 'string',
            'fms_authorized_by_name'      => 'string',
        ];

        foreach ( $meta_fields as $key => $type ) {
            $sanitize = 'sanitize_text_field';
            if ( $type === 'integer' ) {
                $sanitize = 'absint';
            } elseif ( $key === 'answer_html' ) {
                // answer_html contains rich HTML from the editor — must NOT use sanitize_text_field
                $sanitize = 'wp_kses_post';
            }

            register_post_meta( 'fatwa', $key, [
                'type'              => $type,
                'single'            => true,
                'show_in_rest'      => true,
                'sanitize_callback' => $sanitize,
            ]);
        }
    }

    /**
     * Generate Fatwa ID in format PREFIX-YYYY-POSTID (e.g. SB-2026-4171).
     * The prefix is admin-configurable via the "Fatwa ID Prefix" setting; falls back to "SB".
     */
    public static function generate_fatwa_id( int $post_id ): string {
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        $prefix   = isset( $settings['id_prefix'] ) ? trim( (string) $settings['id_prefix'] ) : '';
        if ( $prefix === '' ) {
            $prefix = 'SB';
        }
        return $prefix . '-' . gmdate( 'Y' ) . '-' . $post_id;
    }
}
