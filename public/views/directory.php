<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$design = get_option( 'fms_design', FMS_Defaults::design() );
$settings = get_option( 'fms_settings', FMS_Defaults::settings() );
$pages = get_option( 'fms_pages', [] );
$layout_class = ( $design['directory_layout'] ?? 'grid' ) === 'list' ? 'fms-directory-list' : 'fms-directory-grid';
$shadow_class = ! empty( $design['dir_section_shadow'] ) ? ' fms-directory-section--shadow' : '';
$show_ask = ! empty( $settings['show_ask_button'] );
$ask_url = ! empty( $pages['ask_question'] ) ? get_permalink( $pages['ask_question'] ) : '';
?>
<div class="fms-wrap">
    <div class="fms-directory-section<?php echo esc_attr( $shadow_class ); ?>">

        <div class="fms-directory-header">
            <div class="fms-search-row">
                <div class="fms-search-box">
                    <span class="fms-search-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </span>
                    <input type="text" id="fms-search" class="fms-search-input" placeholder="Search by title, category, or reference code...">
                </div>
                <?php if ( $show_ask && $ask_url ) : ?>
                <a href="<?php echo esc_url( $ask_url ); ?>" class="fms-btn fms-btn-primary fms-ask-btn">Ask a Question</a>
                <?php endif; ?>
            </div>

            <?php if ( ! empty( $categories ) ) : ?>
            <div class="fms-pills">
                <button type="button" class="fms-pill fms-pill-active" data-cat="0">All</button>
                <?php foreach ( $categories as $cat ) : ?>
                    <button type="button" class="fms-pill" data-cat="<?php echo esc_attr( $cat->term_id ); ?>">
                        <?php echo esc_html( $cat->name ); ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div id="fms-directory-results" class="<?php echo esc_attr( $layout_class ); ?>">
            <div class="fms-loading">
                <div class="fms-spinner"></div>
                <p>Loading fatwas...</p>
            </div>
        </div>

        <div id="fms-directory-pagination" class="fms-pagination"></div>

    </div>
</div>
