<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Schema {

    public static function init(): void {
        add_action( 'wp_head', [ __CLASS__, 'output_schema' ] );
    }

    private static function safe( $val ): string {
        return is_string( $val ) ? $val : '';
    }

    public static function output_schema(): void {
        if ( ! is_singular( 'fatwa' ) ) return;

        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        if ( empty( $settings['enable_schema'] ) ) return;

        $post_id = get_the_ID();
        $status  = self::safe( get_post_meta( $post_id, 'status_workflow', true ) );
        if ( $status !== 'answered' ) return;

        $title   = get_the_title();
        $question = wp_strip_all_tags( get_the_content() );
        $answer  = wp_strip_all_tags( self::safe( get_post_meta( $post_id, 'answer_html', true ) ) );
        $date    = self::safe( get_post_meta( $post_id, 'asked_date', true ) ) ?: get_the_date( 'c' );
        $ans_date = self::safe( get_post_meta( $post_id, 'answered_at', true ) ) ?: $date;
        $answerer_id = intval( get_post_meta( $post_id, 'answered_by', true ) );
        $answerer = $answerer_id ? get_user_by( 'ID', $answerer_id ) : null;
        $answerer_name = $answerer ? $answerer->display_name : get_bloginfo( 'name' );

        $schema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'QAPage',
            'mainEntity' => [
                '@type'        => 'Question',
                'name'         => $title,
                'text'         => $question,
                'dateCreated'  => $date,
                'answerCount'  => 1,
                'acceptedAnswer' => [
                    '@type'       => 'Answer',
                    'text'        => $answer,
                    'dateCreated' => $ans_date,
                    'author'      => [
                        '@type' => 'Person',
                        'name'  => $answerer_name,
                    ],
                ],
            ],
        ];

        echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
    }
}

// Auto-init schema
Schema::init();
