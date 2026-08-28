<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;
$design = get_option( 'fms_design', FMS_Defaults::design() );
$aq_shadow = ! empty( $design['aq_form_shadow'] ) ? ' fms-ask-form-card--shadow' : '';
?>
<?php if ( is_user_logged_in() ) : ?>
<div class="fms-wrap fms-ask-wrap">
    <div class="fms-ask-container">
        <h2 class="fms-ask-title">Ask a Question</h2>
        <p class="fms-ask-subtitle">Submit your question and our scholars will review and respond.</p>

        <div class="fms-ask-form-card<?php echo esc_attr( $aq_shadow ); ?>">
            <form id="fms-ask-form">
                <div class="fms-form-message fms-alert" style="display:none"></div>

                <div class="fms-form-group">
                    <label class="fms-ask-label">Title</label>
                    <input type="text" name="title" class="fms-ask-input" placeholder="Brief title for your question" required>
                </div>

                <div class="fms-form-group">
                    <label class="fms-ask-label">Your Question</label>
                    <textarea name="question" class="fms-ask-input fms-ask-textarea" placeholder="Describe your question in detail..." required></textarea>
                </div>

                <div class="fms-form-group">
                    <label class="fms-ask-label">Category</label>
                    <div class="fms-cat-search-wrap">
                        <input type="text" id="fms-cat-search" class="fms-ask-input" placeholder="Search or suggest a category..." autocomplete="off">
                        <input type="hidden" id="fms-cat-id" name="category_id" value="">
                        <input type="hidden" id="fms-cat-new" name="category_new" value="">
                        <div id="fms-cat-dropdown" class="fms-cat-dropdown"></div>
                        <div id="fms-cat-selected" style="display:none"></div>
                    </div>
                </div>

                <button type="submit" class="fms-aq-submit-btn">Submit Question</button>
            </form>
        </div>
    </div>
</div>
<?php else :
    $pages = get_option( 'fms_pages', [] );
    $login_page_id = intval( $pages['login'] ?? 0 );
    $login_url = $login_page_id ? get_permalink( $login_page_id ) : wp_login_url();
    $current_url = get_permalink();
    if ( $login_page_id && $current_url ) {
        $login_url = add_query_arg( 'redirect_to', urlencode( $current_url ), $login_url );
    }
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
            <h3 class="fms-aq-lo-title">Login Required</h3>
            <p class="fms-aq-lo-message">You must be logged in to ask a question. Please log in or create an account to continue.</p>
            <div class="fms-aq-lo-actions">
                <a href="<?php echo esc_url( $login_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-primary">Log In</a>
                <?php if ( $register_page_id ) : ?>
                <a href="<?php echo esc_url( $register_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-secondary">Create Account</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>
