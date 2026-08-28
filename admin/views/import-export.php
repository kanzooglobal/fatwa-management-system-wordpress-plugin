<?php
namespace FMS;

if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="fms-admin">
<div class="fms-container">

    <div class="fms-header">
        <h1>Import / Export</h1>
        <p>Manage your fatwa data with CSV import and export.</p>
    </div>

    <!-- EXPORT -->
    <div class="fms-card">
        <h3 class="fms-card-title">Export Fatwas</h3>
        <div class="fms-grid fms-grid-3">
            <div class="fms-field">
                <label class="fms-label">Status Filter</label>
                <select id="export-status" class="fms-select">
                    <option value="all">All</option>
                    <option value="answered">Answered</option>
                    <option value="pending">Pending</option>
                </select>
            </div>
            <div class="fms-field">
                <label class="fms-label">From Date</label>
                <input type="date" id="export-from" class="fms-input">
            </div>
            <div class="fms-field">
                <label class="fms-label">To Date</label>
                <input type="date" id="export-to" class="fms-input">
            </div>
        </div>
        <div class="fms-field">
            <label class="fms-label">Limit <span class="fms-label-hint">(0 = no limit)</span></label>
            <input type="number" id="export-limit" class="fms-input" value="0" min="0" style="max-width:200px">
        </div>
        <button type="button" id="fms-export-btn" class="fms-button fms-button-primary">Export CSV</button>
    </div>

    <div class="fms-section-divider"></div>

    <!-- IMPORT -->
    <div class="fms-card">
        <h3 class="fms-card-title">Import Fatwas</h3>
        <p style="color:var(--fms-muted);font-size:13px;margin:0 0 16px">Upload a CSV file to import fatwas. The CSV should have columns: Title, Question, Answer, Category, Date, Status.</p>

        <div class="fms-field">
            <label class="fms-label">CSV File</label>
            <input type="file" id="fms-csv-file" accept=".csv" class="fms-input">
        </div>

        <div id="fms-import-result" class="fms-alert" style="display:none"></div>

        <!-- Post-import: Generate Views (hidden until import completes) -->
        <div id="fms-post-import-views" style="display:none;margin-top:16px;padding:20px;background:var(--fms-surface-alt, #f8fafc);border:1px solid var(--fms-border, #e5e7eb);border-radius:8px">
            <h4 style="font-size:14px;font-weight:600;margin:0 0 4px">Generate View Counts for Imported Fatwas</h4>
            <p style="color:var(--fms-muted);font-size:12px;margin:0 0 12px">Optional: assign realistic view counts to the <strong id="fms-imported-count">0</strong> fatwas you just imported. Real-time tracking continues normally afterwards.</p>
            <div class="fms-grid fms-grid-2">
                <div class="fms-field">
                    <label class="fms-label">Min Views</label>
                    <input type="number" id="fms-views-min" class="fms-input" value="1000" min="1" max="50000">
                </div>
                <div class="fms-field">
                    <label class="fms-label">Max Views</label>
                    <input type="number" id="fms-views-max" class="fms-input" value="10000" min="1" max="50000">
                </div>
            </div>
            <div id="fms-views-result" class="fms-alert" style="display:none;margin-top:8px"></div>
            <div class="fms-button-group" style="margin-top:12px">
                <button type="button" id="fms-generate-views-btn" class="fms-button fms-button-primary">Generate Views</button>
                <button type="button" id="fms-skip-views-btn" class="fms-button fms-button-secondary">Skip</button>
            </div>
        </div>

        <div class="fms-button-group">
            <button type="button" id="fms-import-btn" class="fms-button fms-button-primary">Import CSV</button>
            <button type="button" id="fms-download-sample" class="fms-button fms-button-secondary">Download Sample CSV</button>
        </div>
    </div>

</div>
</div>
