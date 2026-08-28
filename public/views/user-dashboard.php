<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

if ( ! is_user_logged_in() ) :
    // Logged-out state: show login card
    $design = get_option( 'fms_design', FMS_Defaults::design() );
    $pages = get_option( 'fms_pages', [] );
    $lo_title = $design['mq_lo_title'] ?? 'Login Required';
    $lo_message = $design['mq_lo_message'] ?? 'Please log in to view your questions and track your submissions.';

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
            <h3 class="fms-aq-lo-title"><?php echo esc_html( $lo_title ); ?></h3>
            <p class="fms-aq-lo-message"><?php echo esc_html( $lo_message ); ?></p>
            <div class="fms-aq-lo-actions">
                <a href="<?php echo esc_url( $login_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-primary">Log In</a>
                <?php if ( $register_page_id ) : ?>
                <a href="<?php echo esc_url( $register_url ); ?>" class="fms-aq-lo-btn fms-aq-lo-btn-secondary">Create Account</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php else :

$user  = wp_get_current_user();
$pages = get_option( 'fms_pages', [] );
$ask_url = ! empty( $pages['ask_question'] ) ? get_permalink( $pages['ask_question'] ) : '#';
?>
<div class="fms-wrap fms-my-questions">

    <div class="fms-dash-header">
        <div>
            <h2 class="fms-dash-title">My Questions</h2>
            <p style="margin:4px 0 0;color:var(--fms-muted);font-size:14px">Welcome, <?php echo esc_html( $user->display_name ); ?></p>
        </div>
        <a href="<?php echo esc_url( $ask_url ); ?>" class="fms-btn fms-mq-ask-btn">Ask New Question</a>
    </div>

    <!-- Desktop table -->
    <div class="fms-mq-table-wrap">
        <table class="fms-dash-table fms-mq-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="fms-user-dash-body">
                <tr>
                    <td colspan="5" style="text-align:center;padding:32px">
                        <div class="fms-spinner"></div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Mobile cards -->
    <div class="fms-mq-cards" id="fms-user-dash-cards"></div>

    <!-- Empty state (shown when no questions exist) -->
    <?php
    $design = get_option( 'fms_design', FMS_Defaults::design() );
    $empty_title = $design['mq_empty_title'] ?? 'No questions yet';
    $empty_text  = $design['mq_empty_text'] ?? 'You haven\'t asked any questions yet. Once you submit a question, it will appear here so you can track its status.';
    $empty_btn   = $design['mq_empty_btn'] ?? 'Ask Your First Question';
    ?>
    <div id="fms-user-dash-empty" class="fms-mq-empty" style="display:none">
        <div class="fms-mq-empty__icon">
            <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><path d="M9 9h.01M15 9h.01M8 14s1.5 2 4 2 4-2 4-2"/>
            </svg>
        </div>
        <h3 class="fms-mq-empty__title"><?php echo esc_html( $empty_title ); ?></h3>
        <p class="fms-mq-empty__text"><?php echo esc_html( $empty_text ); ?></p>
        <a href="<?php echo esc_url( $ask_url ); ?>" class="fms-btn fms-mq-ask-btn"><?php echo esc_html( $empty_btn ); ?></a>
    </div>

    <div id="fms-user-dash-pagination" class="fms-pagination fms-mq-pagination"></div>

    <div style="text-align:center;margin-top:24px">
        <a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="fms-btn fms-mq-logout-btn">Logout</a>
    </div>

</div>
<?php endif; ?>
