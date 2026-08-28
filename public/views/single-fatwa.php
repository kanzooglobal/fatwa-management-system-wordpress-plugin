<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$settings   = get_option( 'fms_settings', FMS_Defaults::settings() );
$design     = get_option( 'fms_design', FMS_Defaults::design() );
$pages      = get_option( 'fms_pages', [] );
// Multilingual typography config (English / Arabic / Urdu) — shared by question + answer.
$fms_default_lang = ( ( $design['sfp_lang_default'] ?? 'ar' ) === 'ur' ) ? 'ur' : 'ar';
$fms_detect_on    = ! isset( $design['sfp_lang_detect'] ) || $design['sfp_lang_detect'];
$fatwa_id   = is_string( get_post_meta( $post->ID, 'fatwa_id', true ) ) ? get_post_meta( $post->ID, 'fatwa_id', true ) : '';
$asked_date = is_string( get_post_meta( $post->ID, 'asked_date', true ) ) ? get_post_meta( $post->ID, 'asked_date', true ) : '';
$answer     = is_string( get_post_meta( $post->ID, 'answer_html', true ) ) ? get_post_meta( $post->ID, 'answer_html', true ) : '';
$status     = is_string( get_post_meta( $post->ID, 'status_workflow', true ) ) ? get_post_meta( $post->ID, 'status_workflow', true ) : '';
$answered_at = is_string( get_post_meta( $post->ID, 'answered_at', true ) ) ? get_post_meta( $post->ID, 'answered_at', true ) : '';
$view_count = intval( get_post_meta( $post->ID, 'fms_view_count', true ) );

// Scholar attribution with fallbacks
$answered_by_name   = is_string( get_post_meta( $post->ID, 'fms_answered_by_name', true ) ) ? get_post_meta( $post->ID, 'fms_answered_by_name', true ) : '';
$authorized_by_name = is_string( get_post_meta( $post->ID, 'fms_authorized_by_name', true ) ) ? get_post_meta( $post->ID, 'fms_authorized_by_name', true ) : '';
if ( ! $answered_by_name )   $answered_by_name   = $settings['default_answered_by'] ?? '';
if ( ! $authorized_by_name ) $authorized_by_name = $settings['default_authorized_by'] ?? '';
if ( ! $answered_by_name ) {
    $uid = intval( get_post_meta( $post->ID, 'answered_by', true ) );
    $u   = $uid ? get_user_by( 'ID', $uid ) : null;
    $answered_by_name = $u ? $u->display_name : '';
}

$cats = get_the_terms( $post->ID, 'fatwa_category' );
$cat_name = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';
$date_format = $settings['date_format'] ?? 'M d, Y';
$display_date = $asked_date ? date_i18n( $date_format, strtotime( $asked_date ) ) : get_the_date( $date_format, $post );
$directory_url = ! empty( $pages['directory'] ) ? get_permalink( $pages['directory'] ) : home_url();
$show_views = ! empty( $settings['show_view_count'] );
$views_fmt = $view_count >= 1000 ? number_format( $view_count / 1000, $view_count >= 10000 ? 0 : 1 ) . 'K' : $view_count;

// Next answered fatwa
$next_fatwa = null;
$nq = new \WP_Query([
    'post_type' => 'fatwa', 'post_status' => 'publish', 'posts_per_page' => 1,
    'orderby' => 'date', 'order' => 'ASC',
    'date_query' => [ [ 'after' => $post->post_date, 'inclusive' => false ] ],
    'meta_query' => [ [ 'key' => 'status_workflow', 'value' => 'answered' ] ],
]);
if ( $nq->have_posts() ) $next_fatwa = $nq->posts[0];
wp_reset_postdata();

// Previous answered fatwa
$prev_fatwa = null;
$pq = new \WP_Query([
    'post_type' => 'fatwa', 'post_status' => 'publish', 'posts_per_page' => 1,
    'orderby' => 'date', 'order' => 'DESC',
    'date_query' => [ [ 'before' => $post->post_date, 'inclusive' => false ] ],
    'meta_query' => [ [ 'key' => 'status_workflow', 'value' => 'answered' ] ],
]);
if ( $pq->have_posts() ) $prev_fatwa = $pq->posts[0];
wp_reset_postdata();

// SVG icon helpers
$icon_back     = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
$icon_prev     = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>';
$icon_hash     = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>';
$icon_calendar = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>';
$icon_tag      = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.59 13.41l-7.17 7.17a2 2 0 01-2.83 0L2 12V2h10l8.59 8.59a2 2 0 010 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>';
$icon_eye      = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>';
$icon_user     = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>';
$icon_shield   = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>';
$icon_next     = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>';
$single_shadow = ! empty( $design['single_section_shadow'] ) ? ' fms-single-wrapper--shadow' : '';
$q_shadow      = ! empty( $design['sfp_q_shadow'] ) ? ' fms-question-card--shadow' : '';
$a_shadow      = ! empty( $design['sfp_a_shadow'] ) ? ' fms-answer-card--shadow' : '';
$sb_shadow     = ! empty( $design['sfp_sb_shadow'] ) ? ' fms-sidebar-card--shadow' : '';
$nav_shadow    = ! empty( $design['sfp_nav_shadow'] ) ? ' fms-fatwa-nav--shadow' : '';
?>
<div class="fms-wrap">

    <div class="fms-single-nav-top">
        <a href="<?php echo esc_url( $directory_url ); ?>" class="fms-back-btn"><?php echo $icon_back; ?> Back to Fatawa Directory</a>
    </div>

    <div class="fms-single-wrapper<?php echo esc_attr( $single_shadow ); ?>">

    <!-- Title Banner — full width above the two-column layout -->
    <div class="fms-single-title-banner">
        <h1 class="fms-single-title"><?php echo esc_html( $post->post_title ); ?></h1>
    </div>

    <div class="fms-single-layout">

        <!-- Main Content -->
        <div class="fms-single-main">

            <div class="fms-question-card<?php echo esc_attr( $q_shadow ); ?>">
                <div class="fms-section-label">Question</div>
                <?php
                $question_html = wpautop( $post->post_content );
                if ( $fms_detect_on ) {
                    $question_html = FMS_Defaults::get_typography_cached( (int) $post->ID, $question_html, $fms_default_lang, 'question' );
                }
                ?>
                <div class="fms-question-content fms-mixed-content">
                    <?php echo wp_kses_post( $question_html ); ?>
                </div>
            </div>

            <?php if ( $status === 'answered' && $answer ) : ?>
            <div class="fms-answer-card<?php echo esc_attr( $a_shadow ); ?>">
                <div class="fms-section-label">Answer</div>

                <!-- Arabic opening — rendered by template, not stored in answer -->
                <div class="fms-arabic-frame fms-arabic-bismillah">بِسْمِ اللهِ الرَّحْمٰنِ الرَّحِيْمِ</div>
                <div class="fms-arabic-frame fms-arabic-opening">الجواب وباللہ التوفیق</div>

                <?php
                // Answer typography (English / Arabic / Urdu) — render-time + cached.
                $processed_answer = $fms_detect_on
                    ? FMS_Defaults::get_typography_cached( (int) $post->ID, $answer, $fms_default_lang, 'answer' )
                    : $answer;
                $answer_base_size = esc_attr( $design['sfp_a_font_size'] ?? '16' );
                $answer_base_lh   = esc_attr( $design['sfp_a_line_height'] ?? '1.9' );
                ?>
                <style>
                .fms-answer-content { font-size: <?php echo $answer_base_size; ?>px; line-height: <?php echo $answer_base_lh; ?>; }
                <?php echo FMS_Defaults::answer_typography_css( $design ); ?>
                </style>
                <div class="fms-answer-content fms-mixed-content">
                    <?php echo wp_kses_post( $processed_answer ); ?>
                </div>

                <!-- Arabic closing — rendered by template -->
                <div class="fms-arabic-frame fms-arabic-closing">فقط واللہ اعلم بالصواب</div>
            </div>
            <?php elseif ( $status !== 'answered' ) : ?>
            <div class="fms-alert fms-alert-info">This question is currently pending review and has not been answered yet.</div>
            <?php endif; ?>

        </div>

        <!-- Sidebar -->
        <aside class="fms-single-sidebar">
            <div class="fms-sidebar-card<?php echo esc_attr( $sb_shadow ); ?>">

                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_hash; ?> ID</div>
                    <div class="fms-sidebar-value fms-sidebar-mono"><?php echo esc_html( $fatwa_id ); ?></div>
                </div>

                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_calendar; ?> Issued</div>
                    <div class="fms-sidebar-value"><?php echo esc_html( $display_date ); ?></div>
                </div>

                <?php if ( $cat_name ) : ?>
                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_tag; ?> Category</div>
                    <div class="fms-sidebar-value"><?php echo esc_html( $cat_name ); ?></div>
                </div>
                <?php endif; ?>

                <?php if ( $show_views ) : ?>
                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_eye; ?> Views</div>
                    <div class="fms-sidebar-value"><?php echo esc_html( $views_fmt ); ?></div>
                </div>
                <?php endif; ?>

                <?php if ( $answered_by_name ) : ?>
                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_user; ?> Answered By</div>
                    <div class="fms-sidebar-value"><?php echo esc_html( $answered_by_name ); ?></div>
                </div>
                <?php endif; ?>

                <?php if ( $authorized_by_name ) : ?>
                <div class="fms-sidebar-item">
                    <div class="fms-sidebar-label"><?php echo $icon_shield; ?> Authorized By</div>
                    <div class="fms-sidebar-value"><?php echo esc_html( $authorized_by_name ); ?></div>
                </div>
                <?php endif; ?>

            </div>
        </aside>

    </div>

    <!-- Previous / Next Navigation — below both content and sidebar -->
    <?php if ( $prev_fatwa || $next_fatwa ) : ?>
    <div class="fms-fatwa-nav<?php echo esc_attr( $nav_shadow ); ?>">
        <?php if ( $prev_fatwa ) : ?>
        <a href="<?php echo esc_url( get_permalink( $prev_fatwa->ID ) ); ?>" class="fms-fatwa-nav__item fms-fatwa-nav__prev">
            <?php echo $icon_prev; ?>
            <div class="fms-fatwa-nav__text">
                <span class="fms-fatwa-nav__label">Previous Fatwa</span>
                <span class="fms-fatwa-nav__title"><?php echo esc_html( $prev_fatwa->post_title ); ?></span>
            </div>
        </a>
        <?php else : ?>
        <div></div>
        <?php endif; ?>

        <?php if ( $next_fatwa ) : ?>
        <a href="<?php echo esc_url( get_permalink( $next_fatwa->ID ) ); ?>" class="fms-fatwa-nav__item fms-fatwa-nav__next">
            <div class="fms-fatwa-nav__text" style="text-align:right">
                <span class="fms-fatwa-nav__label">Next Fatwa</span>
                <span class="fms-fatwa-nav__title"><?php echo esc_html( $next_fatwa->post_title ); ?></span>
            </div>
            <?php echo $icon_next; ?>
        </a>
        <?php else : ?>
        <div></div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    </div>

</div>
