<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;

$pages = get_option( 'fms_pages', [] );
$dash_url = ! empty( $pages['staff_dashboard'] ) ? get_permalink( $pages['staff_dashboard'] ) : '';
?>
<div class="fms-wrap fms-analytics">

    <!-- Header -->
    <div class="fms-an-header">
        <div>
            <h2 class="fms-dash-title">Analytics</h2>
            <p style="margin:4px 0 0;color:var(--fms-muted);font-size:14px">Performance insights and trends.</p>
        </div>
        <div class="fms-an-header-actions">
            <?php if ( $dash_url ) : ?>
            <a href="<?php echo esc_url( $dash_url ); ?>" class="fms-an-back-link">&larr; Staff Dashboard</a>
            <?php endif; ?>
            <div class="fms-an-dropdown" id="fms-an-range-wrap">
                <button type="button" class="fms-an-dropdown__btn" id="fms-an-range-btn">
                    <span id="fms-an-range-label">Last 30 Days</span>
                    <svg width="10" height="6" viewBox="0 0 10 6" fill="none"><path d="M1 1l4 4 4-4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </button>
                <div class="fms-an-dropdown__menu" id="fms-an-range-menu">
                    <button type="button" class="fms-an-dropdown__item" data-value="all">All Time</button>
                    <button type="button" class="fms-an-dropdown__item" data-value="year">This Year</button>
                    <button type="button" class="fms-an-dropdown__item fms-an-dropdown__item--active" data-value="30d">Last 30 Days</button>
                    <button type="button" class="fms-an-dropdown__item" data-value="7d">Last 7 Days</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Hero Stats -->
    <div class="fms-an-hero" id="fms-an-hero">
        <div class="fms-an-stat">
            <span class="fms-an-stat__label">Total Fatwas</span>
            <span class="fms-an-stat__num" id="an-total">—</span>
        </div>
        <div class="fms-an-stat">
            <span class="fms-an-stat__label">Answered</span>
            <span class="fms-an-stat__num" id="an-answered">—</span>
            <span class="fms-an-stat__sub" id="an-rate"></span>
        </div>
        <div class="fms-an-stat fms-an-stat--pending">
            <span class="fms-an-stat__label">Pending</span>
            <span class="fms-an-stat__num" id="an-pending">—</span>
        </div>
        <div class="fms-an-stat">
            <span class="fms-an-stat__label">This Month</span>
            <span class="fms-an-stat__num" id="an-month">—</span>
            <span class="fms-an-stat__sub" id="an-month-trend"></span>
        </div>
        <div class="fms-an-stat">
            <span class="fms-an-stat__label">Avg / Month</span>
            <span class="fms-an-stat__num" id="an-avg">—</span>
        </div>
        <div class="fms-an-stat">
            <span class="fms-an-stat__label">Avg Response</span>
            <span class="fms-an-stat__num" id="an-response">—</span>
            <span class="fms-an-stat__sub">days</span>
        </div>
    </div>

    <!-- Charts -->
    <div class="fms-an-charts">
        <div class="fms-an-chart-card">
            <h3 class="fms-an-card-title">Monthly Submissions</h3>
            <div class="fms-an-chart-body" id="fms-an-monthly-chart">
                <div style="text-align:center;padding:40px;color:var(--fms-muted)"><div class="fms-spinner"></div></div>
            </div>
        </div>
        <div class="fms-an-chart-card">
            <h3 class="fms-an-card-title">Top Categories</h3>
            <div class="fms-an-chart-body" id="fms-an-cat-chart">
                <div style="text-align:center;padding:40px;color:var(--fms-muted)"><div class="fms-spinner"></div></div>
            </div>
        </div>
    </div>

    <!-- Insights -->
    <h3 class="fms-an-section-title">Insights</h3>
    <div class="fms-an-insights" id="fms-an-insights">
        <div class="fms-an-insight">
            <span class="fms-an-insight__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
            </span>
            <div>
                <span class="fms-an-insight__label">Busiest Category</span>
                <span class="fms-an-insight__value" id="an-busiest">—</span>
            </div>
        </div>
        <div class="fms-an-insight">
            <span class="fms-an-insight__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
            </span>
            <div>
                <span class="fms-an-insight__label">This Week vs Last Week</span>
                <span class="fms-an-insight__value" id="an-weekly">—</span>
            </div>
        </div>
        <div class="fms-an-insight">
            <span class="fms-an-insight__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </span>
            <div>
                <span class="fms-an-insight__label">Oldest Unanswered</span>
                <span class="fms-an-insight__value" id="an-oldest">—</span>
            </div>
        </div>
        <div class="fms-an-insight">
            <span class="fms-an-insight__icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </span>
            <div>
                <span class="fms-an-insight__label">Answer Rate</span>
                <span class="fms-an-insight__value" id="an-answer-rate">—</span>
            </div>
        </div>
    </div>

</div>
