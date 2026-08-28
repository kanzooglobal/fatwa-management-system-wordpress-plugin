(function($) {
    'use strict';

    // === DESIGN SUB-TAB NAVIGATION ===
    $(document).on('click', '.fms-design-nav-btn', function(e) {
        e.preventDefault();
        var target = $(this).data('section');
        $('.fms-design-nav-btn').removeClass('active');
        $(this).addClass('active');
        $('.fms-design-section').removeClass('active');
        $('#fms-ds-' + target).addClass('active');
        // Save active tab
        if (window.sessionStorage) {
            sessionStorage.setItem('fms_design_tab', target);
        }
    });
    // Restore last active tab
    if ($('.fms-design-nav-btn').length) {
        var saved = window.sessionStorage ? sessionStorage.getItem('fms_design_tab') : null;
        if (saved && $('.fms-design-nav-btn[data-section="' + saved + '"]').length) {
            $('.fms-design-nav-btn[data-section="' + saved + '"]').trigger('click');
        } else {
            $('.fms-design-nav-btn').first().trigger('click');
        }
    }

    // Copy shortcode to clipboard
    $(document).on('click', '.fms-copy-btn', function() {
        const btn = $(this);
        const code = btn.data('code');
        if (!code) return;

        navigator.clipboard.writeText(code).then(function() {
            const original = btn.text();
            btn.addClass('fms-copied').text('Copied!');
            setTimeout(function() {
                btn.removeClass('fms-copied').text(original);
            }, 1500);
        });
    });

    // Color input sync
    $(document).on('input', '.fms-color-input', function() {
        const hex = $(this).val();
        $(this).siblings('.fms-input').val(hex);
    });
    $(document).on('input', '.fms-color-group .fms-input', function() {
        const hex = $(this).val();
        $(this).siblings('.fms-color-input').val(hex);
    });

    // CSV Import
    // Track last imported IDs
    var lastImportedIds = [];

    $(document).on('click', '#fms-import-btn', function(e) {
        e.preventDefault();
        const fileInput = document.getElementById('fms-csv-file');
        if (!fileInput || !fileInput.files.length) {
            alert('Please select a CSV file first.');
            return;
        }

        const formData = new FormData();
        formData.append('action', 'fms_import_csv');
        formData.append('nonce', FMS_Admin.nonce);
        formData.append('csv_file', fileInput.files[0]);

        const btn = $(this);
        btn.prop('disabled', true).text('Importing...');
        $('#fms-post-import-views').hide();
        $('#fms-views-result').hide();

        $.ajax({
            url: FMS_Admin.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    $('#fms-import-result')
                        .removeClass('fms-alert-error').addClass('fms-alert-success')
                        .html(res.data.message).show();
                    // Show view generator if fatwas were imported
                    if (res.data.imported_ids && res.data.imported_ids.length > 0) {
                        lastImportedIds = res.data.imported_ids;
                        $('#fms-imported-count').text(res.data.imported_ids.length);
                        $('#fms-post-import-views').slideDown(200);
                    }
                } else {
                    $('#fms-import-result')
                        .removeClass('fms-alert-success').addClass('fms-alert-error')
                        .html(res.data).show();
                }
            },
            error: function() {
                $('#fms-import-result')
                    .removeClass('fms-alert-success').addClass('fms-alert-error')
                    .html('Import failed. Please try again.').show();
            },
            complete: function() {
                btn.prop('disabled', false).text('Import CSV');
            }
        });
    });

    // CSV Export
    $(document).on('click', '#fms-export-btn', function(e) {
        e.preventDefault();
        const status = $('#export-status').val() || 'all';
        const from   = $('#export-from').val() || '';
        const to     = $('#export-to').val() || '';
        const limit  = $('#export-limit').val() || 0;

        const params = new URLSearchParams({
            action: 'fms_export_csv',
            nonce: FMS_Admin.nonce,
            status: status,
            from: from,
            to: to,
            limit: limit
        });

        window.location.href = FMS_Admin.ajax_url + '?' + params.toString();
    });

    // Download sample CSV
    $(document).on('click', '#fms-download-sample', function(e) {
        e.preventDefault();
        const csv = 'Title,Question,Answer,Category,Date,Status\n"What is Wudu?","How do I perform Wudu correctly?","Wudu is the Islamic act of washing...","Purification","2026-01-15","answered"\n"Is Taraweeh mandatory?","Is praying Taraweeh mandatory in Ramadan?","","Prayer","2026-03-01","pending"';
        const blob = new Blob([csv], { type: 'text/csv' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = 'fatwas-sample.csv';
        link.click();
    });

    // Generate view counts for just-imported fatwas
    $(document).on('click', '#fms-generate-views-btn', function(e) {
        e.preventDefault();
        const $btn = $(this);
        const $result = $('#fms-views-result');
        const min = parseInt($('#fms-views-min').val()) || 1000;
        const max = parseInt($('#fms-views-max').val()) || 10000;

        if (min > max) {
            $result.removeClass('fms-alert-success').addClass('fms-alert-error').html('Minimum must be less than or equal to maximum.').show();
            return;
        }
        if (!lastImportedIds.length) {
            $result.removeClass('fms-alert-success').addClass('fms-alert-error').html('No imported fatwas to update.').show();
            return;
        }

        $btn.prop('disabled', true).text('Generating...');
        $result.hide();

        $.post(ajaxurl, {
            action: 'fms_generate_views',
            nonce: FMS_Admin.nonce,
            min: min,
            max: max,
            ids: lastImportedIds
        }, function(res) {
            if (res.success) {
                $result.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message).show();
                $btn.prop('disabled', true).text('Done');
            } else {
                $result.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
                $btn.prop('disabled', false).text('Generate Views');
            }
        }).fail(function() {
            $result.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text('Generate Views');
        });
    });

    // Skip view generation
    $(document).on('click', '#fms-skip-views-btn', function(e) {
        e.preventDefault();
        $('#fms-post-import-views').slideUp(200);
        lastImportedIds = [];
    });

})(jQuery);
