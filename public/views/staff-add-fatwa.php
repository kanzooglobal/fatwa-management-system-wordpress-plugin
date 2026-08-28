<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$settings   = get_option( 'fms_settings', FMS_Defaults::settings() );
$pages      = get_option( 'fms_pages', [] );
$dash_url   = ! empty( $pages['staff_dashboard'] ) ? get_permalink( $pages['staff_dashboard'] ) : '';

$scholars_answered   = $settings['scholars_answered'] ?? [];
$scholars_authorized = $settings['scholars_authorized'] ?? [];
?>
<div class="fms-wrap">

    <div class="fms-answer-page">

    <!-- Back to Dashboard -->
    <div class="fms-single-nav-top">
        <a href="<?php echo esc_url( $dash_url ); ?>" class="fms-back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            Back to Dashboard
        </a>
        <span class="fms-status-badge fms-status-pending" style="margin-left:12px">New Fatwa</span>
    </div>

    <!-- Page Header -->
    <div class="fms-answer-page__question">
        <h2 class="fms-answer-page__title" style="margin-bottom:4px">Add Fatwa Manually</h2>
        <p style="color:var(--fms-muted);font-size:14px;margin:0">Create and publish a fatwa directly without a user submission.</p>
    </div>

    <!-- Form -->
    <div class="fms-answer-page__form">

        <!-- Title -->
        <div class="fms-form-group">
            <label class="fms-form-label">Title <span style="color:#dc2626">*</span></label>
            <input type="text" id="fms-manual-title" class="fms-form-input" placeholder="Enter fatwa title">
        </div>

        <!-- Question -->
        <div class="fms-form-group">
            <label class="fms-form-label">Question</label>
            <textarea id="fms-manual-question" class="fms-form-input" rows="4" style="resize:vertical" placeholder="Enter the question text..."></textarea>
        </div>

        <!-- Category (same as answer page) -->
        <div class="fms-form-group">
            <label class="fms-form-label">Category</label>
            <div class="fms-staff-cat-wrap">
                <input type="text" id="fms-add-cat-search" class="fms-form-input" placeholder="Search or type new category..." autocomplete="off">
                <input type="hidden" id="fms-add-cat-id" value="">
                <div id="fms-add-cat-dropdown" class="fms-cat-dropdown"></div>
                <div id="fms-add-cat-selected" style="margin-top:6px"></div>
            </div>
        </div>

        <!-- Answer (WordPress TinyMCE — identical to answer page) -->
        <div class="fms-form-group">
            <label class="fms-form-label">Answer <span style="color:#dc2626">*</span> <span style="font-weight:400;color:var(--fms-muted);font-size:12px">(Arabic framing is added automatically on the public page)</span></label>
            <div class="fms-lang-toolbar" style="display:flex;gap:6px;align-items:center;margin-bottom:8px;flex-wrap:wrap">
                <span style="font-size:12px;color:var(--fms-muted)">Language of selection:</span>
                <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="en" data-editor="fms_add_answer_content">English</button>
                <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="ar" data-editor="fms_add_answer_content">Arabic</button>
                <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="ur" data-editor="fms_add_answer_content">Urdu</button>
                <button type="button" class="fms-btn fms-btn-sm fms-lang-btn" data-lang="clear" data-editor="fms_add_answer_content">Clear</button>
                <span style="font-size:11px;color:var(--fms-muted)">Select text, then choose its language. Leave text unmarked to auto-detect.</span>
            </div>
            <?php
            // Language formats + font preview are registered via JS (fms-public.js) AFTER the
            // editor initialises, so they can never interfere with the editor content.
            wp_editor( '', 'fms_add_answer_content', [
                'textarea_name' => 'add_answer_html',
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
        <?php
        $default_answered = $settings['default_answered_by'] ?? '';
        $default_authorized = $settings['default_authorized_by'] ?? '';
        ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px">
            <div class="fms-form-group" style="margin-bottom:0">
                <label class="fms-form-label">Answered By</label>
                <div class="fms-scholar-picker" data-field="add-answered" data-scholars="<?php echo esc_attr( wp_json_encode( $scholars_answered ) ); ?>">
                    <div class="fms-scholar-picker__pill" style="<?php echo $default_answered ? '' : 'display:none'; ?>">
                        <span class="fms-scholar-picker__name"><?php echo esc_html( $default_answered ); ?></span>
                        <button type="button" class="fms-scholar-picker__remove">&times;</button>
                    </div>
                    <input type="text" class="fms-scholar-picker__input fms-form-input" placeholder="Search or type a name..." style="<?php echo $default_answered ? 'display:none' : ''; ?>" autocomplete="off">
                    <div class="fms-scholar-picker__suggestions"></div>
                    <input type="hidden" class="fms-scholar-picker__value" id="fms-add-answered-by" value="<?php echo esc_attr( $default_answered ); ?>">
                </div>
            </div>
            <div class="fms-form-group" style="margin-bottom:0">
                <label class="fms-form-label">Authorized By</label>
                <div class="fms-scholar-picker" data-field="add-authorized" data-scholars="<?php echo esc_attr( wp_json_encode( $scholars_authorized ) ); ?>">
                    <div class="fms-scholar-picker__pill" style="<?php echo $default_authorized ? '' : 'display:none'; ?>">
                        <span class="fms-scholar-picker__name"><?php echo esc_html( $default_authorized ); ?></span>
                        <button type="button" class="fms-scholar-picker__remove">&times;</button>
                    </div>
                    <input type="text" class="fms-scholar-picker__input fms-form-input" placeholder="Search or type a name..." style="<?php echo $default_authorized ? 'display:none' : ''; ?>" autocomplete="off">
                    <div class="fms-scholar-picker__suggestions"></div>
                    <input type="hidden" class="fms-scholar-picker__value" id="fms-add-authorized-by" value="<?php echo esc_attr( $default_authorized ); ?>">
                </div>
            </div>
        </div>

        <!-- Date -->
        <div class="fms-form-group">
            <label class="fms-form-label">Date <span style="font-weight:400;color:var(--fms-muted);font-size:12px">(defaults to today if empty)</span></label>
            <div class="fms-add-date-wrap" style="max-width:240px;position:relative">
                <button type="button" id="fms-add-date-btn" class="fms-form-input" style="display:flex;align-items:center;justify-content:space-between;cursor:pointer;text-align:left">
                    <span id="fms-add-date-text">Select date</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="opacity:0.4;flex-shrink:0"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                </button>
                <input type="hidden" id="fms-add-date">
                <div id="fms-add-cal" class="fms-modal-cal" style="display:none">
                    <div class="fms-sd-cal__header">
                        <button type="button" class="fms-sd-cal__nav" id="fms-add-cal-prev">&lsaquo;</button>
                        <span class="fms-sd-cal__title" id="fms-add-cal-title"></span>
                        <button type="button" class="fms-sd-cal__nav" id="fms-add-cal-next">&rsaquo;</button>
                    </div>
                    <div class="fms-sd-cal__days"><span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span></div>
                    <div class="fms-sd-cal__grid" id="fms-add-cal-grid"></div>
                </div>
            </div>
        </div>

        <div id="fms-add-result" class="fms-answer-message fms-alert" style="display:none"></div>

        <!-- Actions (same as answer page) -->
        <div class="fms-answer-page__actions">
            <button type="button" id="fms-add-publish-btn" class="fms-btn fms-btn-primary fms-staff-action-btn">Publish Fatwa</button>
            <a href="<?php echo esc_url( $dash_url ); ?>" class="fms-btn fms-btn-secondary">Cancel</a>
        </div>

    </div>

    </div>

</div>
