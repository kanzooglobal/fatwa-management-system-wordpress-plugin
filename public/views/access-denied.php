<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$design = get_option( 'fms_design', FMS_Defaults::design() );
$pages = get_option( 'fms_pages', [] );

// Determine context-specific title/message
$context_title = $design['sd_lo_title'] ?? 'Login Required';
$context_message = $design['sd_lo_message'] ?? 'Please log in to access the Staff Dashboard.';

// Build login URL with redirect back
$login_page_id = intval( $pages['login'] ?? 0 );
$login_url = $login_page_id ? get_permalink( $login_page_id ) : wp_login_url();
$current_url = get_permalink();
if ( $login_page_id && $current_url ) {
    $login_url = add_query_arg( 'redirect_to', urlencode( $current_url ), $login_url );
}

// Register link
$register_page_id = intval( $pages['register'] ?? 0 );
$register_url = '';
if ( $register_page_id ) {
    $register_url = get_permalink( $register_page_id );
    if ( $current_url ) {
        $register_url = add_query_arg( 'redirect_to', urlencode( $current_url ), $register_url );
    }
}
?>
<div class="fms-wrap">
    <div class="fms-aq-logged-out">
        <div class="fms-aq-lo-card">
            <div class="fms-aq-lo-icon">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>
            <h3 class="fms-aq-lo-title"><?php echo esc_html( $context_title ); ?></h3>
            <p class="fms-aq-lo-message"><?php echo esc_html( $context_message ); ?></p>
            <div class="fms-aq-lo-actions">
                <a href="<?php echo esc_url( $login_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-primary">Log In</a>
                <?php if ( $register_page_id ) : ?>
                <a href="<?php echo esc_url( $register_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-secondary">Create Account</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
