<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$user = wp_get_current_user();
$categories = get_terms([ 'taxonomy' => 'fatwa_category', 'hide_empty' => false ]);
if ( is_wp_error( $categories ) ) $categories = [];
$settings = get_option( 'fms_settings', FMS_Defaults::settings() );
$pages = get_option( 'fms_pages', [] );
$analytics_url = ! empty( $pages['staff_analytics'] ) ? get_permalink( $pages['staff_analytics'] ) : '';
$add_fatwa_url = ! empty( $pages['staff_dashboard'] ) ? add_query_arg( 'fms_add', '1', get_permalink( $pages['staff_dashboard'] ) ) : '#';
?>
<div class="fms-wrap fms-staff-dash">

    <!-- Header: Title + Actions -->
    <div class="fms-dash-header">
        <div>
            <h2 class="fms-dash-title">Staff Dashboard</h2>
            <p style="margin:4px 0 0;color:var(--fms-muted);font-size:14px">Manage and answer fatwa submissions.</p>
        </div>
        <div class="fms-sd-header-actions">
            <?php if ( $analytics_url ) : ?>
            <a href="<?php echo esc_url( $analytics_url ); ?>" class="fms-sd-header-btn fms-sd-header-btn--ghost" style="text-decoration:none">Analytics</a>
            <?php endif; ?>
            <a href="<?php echo esc_url( $add_fatwa_url ); ?>" class="fms-sd-header-btn fms-sd-header-btn--primary" style="text-decoration:none;color:var(--fms-sd-btn-text, #ffffff)">+ Add Fatwa</a>
            <div class="fms-sd-dropdown" id="fms-sd-date-wrap">
                <button type="button" class="fms-sd-dropdown__btn fms-sd-date-trigger">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span class="fms-sd-dropdown__label" id="fms-sd-date-label">Date Range</span>
                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="fms-sd-dropdown__menu fms-sd-date-panel">
                    <div class="fms-sd-date-field">
                        <label class="fms-sd-date-label">From</label>
                        <button type="button" class="fms-sd-date-pick-btn" id="fms-date-from-btn" data-target="from">
                            <span id="fms-date-from-text">Select date</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="hidden" id="fms-staff-date-from">
                    </div>
                    <div class="fms-sd-date-field">
                        <label class="fms-sd-date-label">To</label>
                        <button type="button" class="fms-sd-date-pick-btn" id="fms-date-to-btn" data-target="to">
                            <span id="fms-date-to-text">Select date</span>
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        </button>
                        <input type="hidden" id="fms-staff-date-to">
                    </div>
                    <!-- Custom Calendar -->
                    <div id="fms-sd-calendar" class="fms-sd-cal" style="display:none">
                        <div class="fms-sd-cal__header">
                            <button type="button" class="fms-sd-cal__nav" id="fms-cal-prev">&lsaquo;</button>
                            <span class="fms-sd-cal__title" id="fms-cal-title"></span>
                            <button type="button" class="fms-sd-cal__nav" id="fms-cal-next">&rsaquo;</button>
                        </div>
                        <div class="fms-sd-cal__days">
                            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                        </div>
                        <div class="fms-sd-cal__grid" id="fms-cal-grid"></div>
                    </div>
                    <div class="fms-sd-date-actions">
                        <button type="button" id="fms-sd-date-apply" class="fms-sd-date-apply-btn">Apply</button>
                        <button type="button" id="fms-sd-date-clear" class="fms-sd-date-clear-btn">Clear</button>
                    </div>
                </div>
            </div>
            <button type="button" id="fms-sd-export-btn" class="fms-sd-header-btn fms-sd-header-btn--ghost">Export</button>
        </div>
    </div>

    <!-- Filters: Search + Status + Category in one row -->
    <div class="fms-sd-filters-bar">
        <input type="text" id="fms-staff-search" class="fms-sd-filter-input fms-sd-search-field" placeholder="Search by title, ID, or category..." autocomplete="off">
        <div class="fms-sd-dropdown" id="fms-sd-status-wrap">
            <button type="button" class="fms-sd-dropdown__btn">
                <span class="fms-sd-dropdown__label" id="fms-sd-status-label">All Statuses</span>
                <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="fms-sd-dropdown__menu">
                <button type="button" class="fms-sd-dropdown__item fms-sd-dropdown__item--active" data-filter="status" data-value="all">All Statuses</button>
                <button type="button" class="fms-sd-dropdown__item" data-filter="status" data-value="pending">Pending</button>
                <button type="button" class="fms-sd-dropdown__item" data-filter="status" data-value="answered">Answered</button>
            </div>
        </div>
        <div class="fms-sd-dropdown" id="fms-sd-cat-wrap">
            <button type="button" class="fms-sd-dropdown__btn">
                <span class="fms-sd-dropdown__label" id="fms-sd-cat-label">All Categories</span>
                <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="fms-sd-dropdown__menu fms-sd-dropdown__menu--scroll">
                <button type="button" class="fms-sd-dropdown__item fms-sd-dropdown__item--active" data-filter="category" data-value="">All Categories</button>
                <?php foreach ( $categories as $cat ) : ?>
                <button type="button" class="fms-sd-dropdown__item" data-filter="category" data-value="<?php echo esc_attr( $cat->term_id ); ?>"><?php echo esc_html( $cat->name ); ?></button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Export Modal -->
    <div id="fms-sd-export-overlay" class="fms-sd-modal-overlay" style="display:none">
        <div class="fms-sd-modal">
            <div class="fms-sd-modal__header">
                <h4 class="fms-sd-modal__title">Export Fatwas</h4>
                <button type="button" id="fms-sd-export-close" class="fms-sd-modal__close">&times;</button>
            </div>
            <p style="font-size:13px;color:var(--fms-muted);margin:0 0 20px">Export will include all fatwas matching your current filters (status, category, date range, search).</p>
            <div style="display:flex;gap:8px">
                <button type="button" id="fms-sd-do-export" class="fms-sd-header-btn fms-sd-header-btn--primary">Download CSV</button>
                <button type="button" id="fms-sd-export-cancel" class="fms-sd-header-btn fms-sd-header-btn--ghost">Cancel</button>
            </div>
        </div>
    </div>

    <div class="fms-sd-table-wrap">
        <table class="fms-dash-table fms-sd-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Question</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody id="fms-staff-dash-body">
                <tr>
                    <td colspan="6" style="text-align:center;padding:32px">
                        <div class="fms-spinner"></div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Mobile cards -->
    <div class="fms-sd-cards" id="fms-staff-dash-cards"></div>

    <div id="fms-staff-dash-pagination" class="fms-pagination fms-sd-pagination"></div>

</div>
