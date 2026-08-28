<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

class Email {

    public static function init(): void {
        // Hook into content type for HTML emails
        add_filter( 'wp_mail_content_type', function() {
            return 'text/html';
        });
    }

    private static function safe( $val ): string {
        return is_string( $val ) ? $val : '';
    }

    /**
     * Notify staff when a new question is submitted
     */
    public static function notify_staff_new_question( int $post_id, string $title, string $user_name ): void {
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        if ( empty( $settings['enable_emails'] ) ) return;

        $to = $settings['staff_email'] ?? get_option( 'admin_email' );
        $fatwa_id = self::safe( get_post_meta( $post_id, 'fatwa_id', true ) );
        $edit_link = admin_url( "post.php?post={$post_id}&action=edit" );

        $subject = "New Fatwa Question: {$title}";
        $body = self::email_template(
            'New Question Submitted',
            "<p>A new question has been submitted by <strong>" . esc_html( $user_name ) . "</strong>.</p>
            <table style='width:100%;border-collapse:collapse;margin:16px 0'>
                <tr><td style='padding:8px;border-bottom:1px solid #eee;color:#666'>Fatwa ID</td><td style='padding:8px;border-bottom:1px solid #eee;font-weight:600'>" . esc_html( $fatwa_id ) . "</td></tr>
                <tr><td style='padding:8px;border-bottom:1px solid #eee;color:#666'>Title</td><td style='padding:8px;border-bottom:1px solid #eee;font-weight:600'>" . esc_html( $title ) . "</td></tr>
            </table>
            <p><a href='" . esc_url( $edit_link ) . "' style='display:inline-block;padding:10px 24px;background:#4a3c2f;color:#fff;text-decoration:none;border-radius:6px'>Review Question</a></p>"
        );

        wp_mail( $to, $subject, $body );
    }

    /**
     * Notify user when their fatwa is answered
     */
    public static function notify_user_answered( int $post_id ): void {
        $settings = get_option( 'fms_settings', FMS_Defaults::settings() );
        if ( empty( $settings['enable_emails'] ) ) return;

        $post = get_post( $post_id );
        if ( ! $post ) return;

        $author = get_user_by( 'ID', $post->post_author );
        if ( ! $author ) return;

        $link = get_permalink( $post_id );
        $title = $post->post_title;

        $subject = "Your Question Has Been Answered: {$title}";
        $body = self::email_template(
            'Your Question Has Been Answered',
            "<p>Assalamu Alaikum <strong>" . esc_html( $author->display_name ) . "</strong>,</p>
            <p>Your question <strong>" . esc_html( $title ) . "</strong> has been answered by our scholars.</p>
            <p><a href='" . esc_url( $link ) . "' style='display:inline-block;padding:10px 24px;background:#4a3c2f;color:#fff;text-decoration:none;border-radius:6px'>View Answer</a></p>
            <p style='color:#666;font-size:13px;margin-top:24px'>JazakAllahu Khairan for your patience.</p>"
        );

        wp_mail( $author->user_email, $subject, $body );
    }

    /**
     * Email template wrapper
     */
    private static function email_template( string $heading, string $content ): string {
        $site_name = get_bloginfo( 'name' );
        return "<!DOCTYPE html>
<html>
<head><meta charset='utf-8'></head>
<body style='margin:0;padding:0;background:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,sans-serif'>
<div style='max-width:560px;margin:40px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.08)'>
    <div style='background:#1e293b;padding:24px 32px'>
        <h1 style='margin:0;color:#fff;font-size:18px;font-weight:600'>" . esc_html( $site_name ) . " — Fatwa System</h1>
    </div>
    <div style='padding:32px'>
        <h2 style='margin:0 0 16px;font-size:20px;color:#111827'>" . esc_html( $heading ) . "</h2>
        {$content}
    </div>
    <div style='padding:16px 32px;background:#f8fafc;border-top:1px solid #e5e7eb;text-align:center'>
        <p style='margin:0;font-size:12px;color:#9ca3af'>Sent by Fatwa Management System</p>
    </div>
</div>
</body>
</html>";
    }
}
