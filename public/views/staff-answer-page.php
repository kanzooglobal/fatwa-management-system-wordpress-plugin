<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$fatwa_id   = $post->ID;
$settings   = get_option( 'fms_settings', FMS_Defaults::settings() );
$pages      = get_option( 'fms_pages', [] );
$dash_url   = ! empty( $pages['staff_dashboard'] ) ? get_permalink( $pages['staff_dashboard'] ) : '';

$fid         = is_string( get_post_meta( $fatwa_id, 'fatwa_id', true ) ) ? get_post_meta( $fatwa_id, 'fatwa_id', true ) : '';
$asked_date  = is_string( get_post_meta( $fatwa_id, 'asked_date', true ) ) ? get_post_meta( $fatwa_id, 'asked_date', true ) : '';
$answer_html = is_string( get_post_meta( $fatwa_id, 'answer_html', true ) ) ? get_post_meta( $fatwa_id, 'answer_html', true ) : '';
$status      = is_string( get_post_meta( $fatwa_id, 'status_workflow', true ) ) ? get_post_meta( $fatwa_id, 'status_workflow', true ) : '';
$answered_name   = is_string( get_post_meta( $fatwa_id, 'fms_answered_by_name', true ) ) ? get_post_meta( $fatwa_id, 'fms_answered_by_name', true ) : '';
$authorized_name = is_string( get_post_meta( $fatwa_id, 'fms_authorized_by_name', true ) ) ? get_post_meta( $fatwa_id, 'fms_authorized_by_name', true ) : '';

$cats     = get_the_terms( $fatwa_id, 'fatwa_category' );
$cat_id   = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->term_id : 0;
$cat_name = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0]->name : '';

$suggested      = is_string( get_post_meta( $fatwa_id, 'suggested_category_text', true ) ) ? get_post_meta( $fatwa_id, 'suggested_category_text', true ) : '';
$suggested_status = is_string( get_post_meta( $fatwa_id, 'suggested_category_status', true ) ) ? get_post_meta( $fatwa_id, 'suggested_category_status', true ) : '';

$scholars_answered   = $settings['scholars_answered'] ?? [];
$scholars_authorized = $settings['scholars_authorized'] ?? [];
$author = get_the_author_meta( 'display_name', $post->post_author );

// Multilingual typography for the question title + body (same engine as the public page).
$design           = get_option( 'fms_design', FMS_Defaults::design() );
$fms_default_lang = ( ( $design['sfp_lang_default'] ?? 'ar' ) === 'ur' ) ? 'ur' : 'ar';
$fms_detect       = ! isset( $design['sfp_lang_detect'] ) || $design['sfp_lang_detect'];
$q_title = $fms_detect ? FMS_Defaults::apply_language_typography( esc_html( $post->post_title ), $fms_default_lang ) : esc_html( $post->post_title );
$q_body  = $fms_detect ? FMS_Defaults::get_typography_cached( (int) $fatwa_id, wpautop( $post->post_content ), $fms_default_lang, 'question' ) : wpautop( $post->post_content );
?>
<style><?php echo FMS_Defaults::answer_typography_css( $design ); ?></style>
<div class="fms-wrap">

    <!-- Back to Dashboard -->
    <div class="fms-answer-page">

    <div class="fms-single-nav-top">
        <a href="<?php echo esc_url( $dash_url ); ?>" class="fms-back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Dashboard
        </a>
        <?php if ( $status === 'answered' ) : ?>
            <span class="fms-status-badge fms-status-answered" style="margin-left:12px">Published</span>
        <?php else : ?>
            <span class="fms-status-badge fms-status-pending" style="margin-left:12px">Pending</span>
        <?php endif; ?>
    </div>

        <!-- Question Details -->
        <div class="fms-answer-page__question">
            <div class="fms-answer-page__meta">
                <span class="fms-fatwa-card__id"><?php echo esc_html( $fid ); ?></span>
                <span class="fms-fatwa-card__dot"></span>
                <span><?php echo esc_html( $asked_date ); ?></span>
                <span class="fms-fatwa-card__dot"></span>
                <span>Asked by <?php echo esc_html( $author ); ?></span>
            </div>
            <h2 class="fms-answer-page__title fms-question-content"><?php echo wp_kses_post( $q_title ); ?></h2>
            <div class="fms-answer-page__body fms-question-content" id="fms-question-display"><?php echo wp_kses_post( $q_body ); ?></div>
            <div id="fms-question-edit-wrap" style="display:none">
                <textarea id="fms-question-edit-text" class="fms-form-input" rows="6" style="width:100%;resize:vertical;font-size:14px;line-height:1.6"></textarea>
            </div>
            <div style="margin-top:10px;display:flex;gap:8px">
                <button type="button" id="fms-edit-question-btn" class="fms-btn fms-btn-sm" style="font-size:12px;padding:5px 14px;background:transparent;color:var(--fms-muted, #6b7280);border:1px solid var(--fms-border, #e5e7eb);border-radius:6px">Edit Question</button>
                <button type="button" id="fms-question-save-btn" class="fms-btn fms-btn-sm fms-staff-action-btn" style="display:none;font-size:12px;padding:5px 14px">Save</button>
                <button type="button" id="fms-question-cancel-btn" class="fms-btn fms-btn-sm" style="display:none;font-size:12px;padding:5px 14px;background:transparent;color:var(--fms-muted);border:1px solid var(--fms-border, #e5e7eb);border-radius:6px">Cancel</button>
            </div>
        </div>

        <!-- Suggested category banner -->
        <?php if ( $suggested && $suggested_status === 'pending' ) : ?>
        <div class="fms-suggested-banner" data-fatwa-id="<?php echo esc_attr( $fatwa_id ); ?>" data-text="<?php echo esc_attr( $suggested ); ?>">
            <div><strong>Suggested Category:</strong> <?php echo esc_html( $suggested ); ?></div>
            <div class="fms-suggested-actions">
                <button type="button" class="fms-btn fms-btn-sm fms-btn-primary fms-cat-approve">Approve</button>
                <button type="button" class="fms-btn fms-btn-sm fms-btn-secondary fms-cat-reject">Reject</button>
            </div>
        </div>
        <?php endif; ?>

        <!-- Answer Form -->
        <div class="fms-answer-page__form">
            <input type="hidden" id="fms-answer-post-id" value="<?php echo esc_attr( $fatwa_id ); ?>">

            <!-- Fatwa ID -->
            <div class="fms-form-group">
                <label class="fms-form-label">Fatwa ID</label>
                <input type="text" id="fms-fatwa-id-input" class="fms-form-input" value="<?php echo esc_attr( $fid ); ?>" placeholder="e.g. SB-2026-4001">
                <div id="fms-fatwa-id-status" style="font-size:12px;margin-top:4px"></div>
                <p style="font-size:11px;color:var(--fms-muted);margin:4px 0 0">Auto-generated by default. Edit to assign a custom ID. Must be unique.</p>
            </div>

            <!-- Category -->
            <div class="fms-form-group">
                <label class="fms-form-label">Category</label>
                <div class="fms-staff-cat-wrap">
                    <input type="text" id="fms-staff-cat-search" class="fms-form-input" placeholder="Search or type new category..." autocomplete="off">
                    <input type="hidden" id="fms-answer-cat-id" value="<?php echo esc_attr( $cat_id ); ?>">
                    <div id="fms-staff-cat-dropdown" class="fms-cat-dropdown"></div>
                    <div id="fms-staff-cat-selected" style="margin-top:6px">
                        <?php if ( $cat_name ) : ?>
                            <span class="fms-cat-selected"><?php echo esc_html( $cat_name ); ?> <span class="fms-cat-remove" data-target="staff">&times;</span></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- WordPress TinyMCE Editor -->
            <div class="fms-form-group">
                <label class="fms-form-label">Your Answer <span style="font-weight:400;color:var(--fms-muted);font-size:12px">(Arabic framing is added automatically on the public page)</span></label>
                <div class="fms-lang-toolbar" style="display:flex;gap:6px;align-items:center;margin-bottom:8px;flex-wrap:wrap">
                    <span style="font-size:12px;color:var(--fms-muted)">Language of selection:</span>
                    <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="en" data-editor="fms_answer_content">English</button>
                    <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="ar" data-editor="fms_answer_content">Arabic</button>
                    <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="ur" data-editor="fms_answer_content">Urdu</button>
                    <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="clear" data-editor="fms_answer_content">Clear</button>
                    <span style="font-size:11px;color:var(--fms-muted)">Select text, then choose its language. Leave text unmarked to auto-detect.</span>
                </div>
                <?php
                // Language formats + font preview are registered via JS (fms-public.js) AFTER the
                // editor initialises, so they can never interfere with loading the stored content.
                wp_editor( $answer_html, 'fms_answer_content', [
                    'textarea_name' => 'answer_html',
                    'textarea_rows' => 15,
                    'media_buttons' => false,
                    'teeny'         => false,
                    'quicktags'     => true,
                    'tinymce'       => [
                        'toolbar1'        => 'bold,italic,underline,|,bullist,numlist,|,alignleft,aligncenter,alignright,|,ltr,rtl,|,removeformat,undo,redo',
                        'toolbar2'        => '',
                        'plugins'         => 'lists,paste,directionality',
                        'paste_as_text'   => false,
                        'valid_elements'  => 'p[style|dir|class|lang],div[style|dir|class|lang],span[style|dir|class|lang],strong,b,em,i,u,br,ul[style],ol[style],li[style|dir|class|lang],blockquote[style|dir|class|lang],a[href|title|target|rel],h1[style|dir|class|lang],h2[style|dir|class|lang],h3[style|dir|class|lang],h4[style|dir|class|lang]',
                        'valid_styles'    => '{ "*": "text-align,direction,font-family,font-size,font-weight,font-style,line-height,color,background-color,margin,padding,margin-left,margin-right,padding-left,padding-right" }',
                        'content_css'     => FMS_PLUGIN_URL . 'public/css/fms-public.css',
                        'body_class'      => 'fms-answer-content fms-mixed-content',
                        'directionality'  => 'ltr',
                    ],
                ] );
                ?>
            </div>

            <!-- Scholar Attribution -->
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
                <div class="fms-form-group" style="margin-bottom:0">
                    <label class="fms-form-label">Answered By</label>
                    <div class="fms-scholar-picker" data-field="answered" data-scholars="<?php echo esc_attr( wp_json_encode( $scholars_answered ) ); ?>">
                        <div class="fms-scholar-picker__pill" style="<?php echo $answered_name ? '' : 'display:none'; ?>">
                            <span class="fms-scholar-picker__name"><?php echo esc_html( $answered_name ); ?></span>
                            <button type="button" class="fms-scholar-picker__remove">&times;</button>
                        </div>
                        <input type="text" class="fms-scholar-picker__input fms-form-input" placeholder="Search or type a name..." style="<?php echo $answered_name ? 'display:none' : ''; ?>" autocomplete="off">
                        <div class="fms-scholar-picker__suggestions"></div>
                        <input type="hidden" class="fms-scholar-picker__value" id="fms-answered-by-final" value="<?php echo esc_attr( $answered_name ); ?>">
                    </div>
                </div>
                <div class="fms-form-group" style="margin-bottom:0">
                    <label class="fms-form-label">Authorized By</label>
                    <div class="fms-scholar-picker" data-field="authorized" data-scholars="<?php echo esc_attr( wp_json_encode( $scholars_authorized ) ); ?>">
                        <div class="fms-scholar-picker__pill" style="<?php echo $authorized_name ? '' : 'display:none'; ?>">
                            <span class="fms-scholar-picker__name"><?php echo esc_html( $authorized_name ); ?></span>
                            <button type="button" class="fms-scholar-picker__remove">&times;</button>
                        </div>
                        <input type="text" class="fms-scholar-picker__input fms-form-input" placeholder="Search or type a name..." style="<?php echo $authorized_name ? 'display:none' : ''; ?>" autocomplete="off">
                        <div class="fms-scholar-picker__suggestions"></div>
                        <input type="hidden" class="fms-scholar-picker__value" id="fms-authorized-by-final" value="<?php echo esc_attr( $authorized_name ); ?>">
                    </div>
                </div>
            </div>

            <div class="fms-answer-message fms-alert" style="display:none"></div>

            <!-- Actions -->
            <div class="fms-answer-page__actions">
                <div></div>
                <button type="button" class="fms-btn fms-btn-primary" id="fms-save-answer"><?php echo $status === 'answered' ? 'Update Answer' : 'Publish Answer'; ?></button>
            </div>
        </div>

    </div>
</div>
