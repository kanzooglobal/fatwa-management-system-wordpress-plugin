(function($) {
    'use strict';

    // === DIRECTORY ===
    var dirState = { search: '', category: 0, page: 1, loading: false };
    var debounceTimer = null;

    function loadDirectory() {
        if (dirState.loading) return;
        var $container = $('#fms-directory-results');
        var $pagination = $('#fms-directory-pagination');
        if (!$container.length) return;

        dirState.loading = true;
        $container.html('<div class="fms-loading"><div class="fms-spinner"></div><p>Loading fatwas...</p></div>');

        $.post(FMS.ajax_url, {
            action: 'fms_directory_fetch',
            nonce: FMS.nonce,
            search: dirState.search,
            category: dirState.category,
            page: dirState.page
        }, function(res) {
            dirState.loading = false;
            if (!res.success) {
                $container.html('<div class="fms-no-results">Failed to load fatwas.</div>');
                return;
            }
            var data = res.data;
            if (!data.fatwas.length) {
                $container.html('<div class="fms-no-results">No fatwas found matching your criteria.</div>');
                $pagination.html('');
                return;
            }

            var html = '';
            data.fatwas.forEach(function(f) {
                var catName = '';
                if (f.categories && f.categories.length) {
                    catName = f.categories[0].name;
                }
                // Strip time from date
                var dateOnly = (f.date || '').split(' ')[0];

                // Format view count
                var viewsDisplay = '';
                if (FMS.show_view_count && typeof f.views !== 'undefined') {
                    var v = parseInt(f.views) || 0;
                    var vText = v >= 1000 ? (v / 1000).toFixed(v >= 10000 ? 0 : 1) + 'K' : v.toString();
                    viewsDisplay = '<span class="fms-fatwa-card__views"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>' + vText + '</span>';
                }

                html += '<a href="' + esc(f.permalink) + '" class="fms-fatwa-card" role="article" aria-label="' + esc(f.title) + '">';
                html += '<div class="fms-fatwa-card__meta">';
                html += '<span class="fms-fatwa-card__date">' + esc(dateOnly) + '</span>';
                html += '<span class="fms-fatwa-card__dot"></span>';
                html += '<span class="fms-fatwa-card__id">' + esc(f.fatwa_id) + '</span>';
                if (catName) {
                    html += '<span class="fms-fatwa-card__dot"></span>';
                    html += '<span class="fms-fatwa-card__category">' + esc(catName) + '</span>';
                }
                if (viewsDisplay) {
                    html += '<span class="fms-fatwa-card__dot"></span>';
                    html += viewsDisplay;
                }
                html += '</div>';
                html += '<h3 class="fms-fatwa-card__title ' + fmsLangClass(f.title) + '" dir="auto">' + esc(f.title) + '</h3>';
                if (f.excerpt) {
                    html += '<p class="fms-fatwa-card__excerpt ' + fmsLangClass(f.excerpt) + '" dir="auto">' + esc(f.excerpt) + '</p>';
                }
                html += '<span class="fms-fatwa-card__arrow-btn"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg></span>';
                html += '</a>';
            });
            $container.html(html);

            // Pagination
            buildPagination('#fms-directory-pagination', data, 'fms-dir-page');

        }).fail(function() {
            dirState.loading = false;
            $container.html('<div class="fms-no-results">An error occurred. Please try again.</div>');
        });
    }

    // Search
    $(document).on('input', '#fms-search', function() {
        var val = $(this).val();
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(function() {
            dirState.search = val;
            dirState.page = 1;
            loadDirectory();
        }, FMS.debounce || 350);
    });

    // Category pills (including "All" with data-cat="0")
    $(document).on('click', '.fms-pill', function() {
        var catId = parseInt($(this).data('cat')) || 0;

        if (catId === 0) {
            // "All" pill — reset filter
            dirState.category = 0;
            $('.fms-pill').removeClass('fms-pill-active');
            $(this).addClass('fms-pill-active');
        } else if (dirState.category === catId) {
            // Clicking active category — reset to All
            dirState.category = 0;
            $('.fms-pill').removeClass('fms-pill-active');
            $('.fms-pill[data-cat="0"]').addClass('fms-pill-active');
        } else {
            // Select specific category
            dirState.category = catId;
            $('.fms-pill').removeClass('fms-pill-active');
            $(this).addClass('fms-pill-active');
        }
        dirState.page = 1;
        loadDirectory();
    });

    // Pagination
    $(document).on('click', '.fms-dir-page:not(:disabled)', function() {
        dirState.page = parseInt($(this).data('page'));
        loadDirectory();
        $('html, body').animate({ scrollTop: $('#fms-directory-results').offset().top - 100 }, 300);
    });

    // Init directory on load
    if ($('#fms-directory-results').length) {
        loadDirectory();
    }

    // === LOGIN ===
    $(document).on('submit', '#fms-login-form', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.fms-btn-submit');
        var $msg = $form.find('.fms-form-message');

        $btn.prop('disabled', true).text('Logging in...');
        $msg.hide();

        $.post(FMS.ajax_url, {
            action: 'fms_login',
            nonce: FMS.nonce,
            username: $form.find('[name="username"]').val(),
            password: $form.find('[name="password"]').val(),
            remember: $form.find('[name="remember"]').is(':checked') ? 1 : 0,
            redirect_to: $form.find('[name="redirect_to"]').val() || ''
        }, function(res) {
            if (res.success) {
                $msg.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message).show();
                setTimeout(function() { window.location.href = res.data.redirect; }, 800);
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
                $btn.prop('disabled', false).text('Login');
            }
        }).fail(function() {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text('Login');
        });
    });

    // === REGISTER ===
    $(document).on('submit', '#fms-register-form', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.fms-btn-submit');
        var $msg = $form.find('.fms-form-message');

        $btn.prop('disabled', true).text('Creating account...');
        $msg.hide();

        $.post(FMS.ajax_url, {
            action: 'fms_register',
            nonce: FMS.nonce,
            name: $form.find('[name="name"]').val(),
            email: $form.find('[name="email"]').val(),
            password: $form.find('[name="password"]').val(),
            confirm_password: $form.find('[name="confirm_password"]').val()
        }, function(res) {
            if (res.success) {
                $msg.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message).show();
                setTimeout(function() { window.location.href = res.data.redirect; }, 800);
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
                $btn.prop('disabled', false).text('Create Account');
            }
        }).fail(function() {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text('Create Account');
        });
    });

    // === ASK QUESTION ===
    // Category search
    var catTimer = null;
    $(document).on('input', '#fms-cat-search', function() {
        var val = $(this).val().trim();
        clearTimeout(catTimer);
        if (val.length < 2) {
            $('#fms-cat-dropdown').hide();
            return;
        }
        catTimer = setTimeout(function() {
            $.post(FMS.ajax_url, {
                action: 'fms_search_categories',
                nonce: FMS.nonce,
                search: val
            }, function(res) {
                if (!res.success) return;
                var $dd = $('#fms-cat-dropdown');
                var html = '';
                res.data.forEach(function(cat) {
                    html += '<div class="fms-cat-option" data-id="' + cat.id + '">' + esc(cat.name) + '</div>';
                });
                html += '<div class="fms-cat-new" data-text="' + esc(val) + '">+ Suggest "' + esc(val) + '" as new category</div>';
                $dd.html(html).show();
            });
        }, 250);
    });

    $(document).on('click', '.fms-cat-option', function() {
        var id = $(this).data('id');
        var name = $(this).text();
        $('#fms-cat-id').val(id);
        $('#fms-cat-new').val('');
        $('#fms-cat-search').val('');
        $('#fms-cat-selected').html('<span class="fms-cat-selected">' + esc(name) + ' <span class="fms-cat-remove">&times;</span></span>').show();
        $('#fms-cat-dropdown').hide();
    });

    $(document).on('click', '.fms-cat-new', function() {
        var text = $(this).data('text');
        $('#fms-cat-id').val('');
        $('#fms-cat-new').val(text);
        $('#fms-cat-search').val('');
        $('#fms-cat-selected').html('<span class="fms-cat-selected">' + esc(text) + ' (new) <span class="fms-cat-remove">&times;</span></span>').show();
        $('#fms-cat-dropdown').hide();
    });

    $(document).on('click', '.fms-cat-remove', function() {
        $('#fms-cat-id').val('');
        $('#fms-cat-new').val('');
        $('#fms-cat-selected').html('').hide();
    });

    // Hide dropdown on outside click
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.fms-cat-search-wrap').length) {
            $('#fms-cat-dropdown').hide();
        }
    });

    // Submit question
    $(document).on('submit', '#fms-ask-form', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.fms-aq-submit-btn');
        var $msg = $form.find('.fms-form-message');

        $btn.prop('disabled', true).text('Submitting...');
        $msg.hide();

        $.post(FMS.ajax_url, {
            action: 'fms_submit_question',
            nonce: FMS.nonce,
            title: $form.find('[name="title"]').val(),
            question: $form.find('[name="question"]').val(),
            category_id: $form.find('#fms-cat-id').val(),
            category_new: $form.find('#fms-cat-new').val()
        }, function(res) {
            if (res.success) {
                $msg.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message).show();
                $form[0].reset();
                $('#fms-cat-selected').html('').hide();
                $btn.prop('disabled', false).text('Submit Question');
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
                $btn.prop('disabled', false).text('Submit Question');
            }
        }).fail(function() {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text('Submit Question');
        });
    });

    // === USER DASHBOARD ===
    var userDashPage = 1;

    function loadUserDash(page) {
        var $wrap = $('#fms-user-dash-body');
        var $cards = $('#fms-user-dash-cards');
        if (!$wrap.length) return;
        userDashPage = page || 1;

        $wrap.html('<tr><td colspan="5" style="text-align:center;padding:32px"><div class="fms-spinner"></div></td></tr>');
        $cards.html('<div style="text-align:center;padding:32px"><div class="fms-spinner"></div></div>');

        $.post(FMS.ajax_url, {
            action: 'fms_user_fatwas',
            nonce: FMS.nonce,
            page: userDashPage
        }, function(res) {
            if (!res.success || !res.data.fatwas.length) {
                // Hide table, show friendly empty state
                $('.fms-mq-table-wrap').hide();
                $cards.hide();
                $('#fms-user-dash-empty').show();
                $('#fms-user-dash-pagination').html('');
                return;
            }
            // Ensure table is visible, empty state hidden
            $('.fms-mq-table-wrap').show();
            $('#fms-user-dash-empty').hide();
            var tableHtml = '';
            var cardHtml = '';
            res.data.fatwas.forEach(function(f) {
                var statusClass = f.status === 'answered' ? 'fms-status-answered' : 'fms-status-pending';
                var statusLabel = f.status === 'answered' ? 'Answered' : 'Pending';
                var lc = fmsLangClass(f.title);
                var titleHtml = f.permalink ? '<a href="' + esc(f.permalink) + '" class="' + lc + '" dir="auto">' + esc(f.title) + '</a>' : '<span class="' + lc + '" dir="auto">' + esc(f.title) + '</span>';
                var titleCardHtml = f.permalink ? '<a href="' + esc(f.permalink) + '" class="fms-mq-card__title-link ' + lc + '" dir="auto">' + esc(f.title) + '</a>' : '<span class="' + lc + '" dir="auto">' + esc(f.title) + '</span>';
                // Table row
                tableHtml += '<tr>';
                tableHtml += '<td><span class="fms-fatwa-id">' + esc(f.fatwa_id) + '</span></td>';
                tableHtml += '<td>' + titleHtml + '</td>';
                tableHtml += '<td>' + esc(f.date) + '</td>';
                tableHtml += '<td>' + esc(f.category) + '</td>';
                tableHtml += '<td><span class="fms-status-badge ' + statusClass + '">' + statusLabel + '</span></td>';
                tableHtml += '</tr>';
                // Mobile card
                cardHtml += '<div class="fms-mq-card">';
                cardHtml += '<div class="fms-mq-card__header">';
                cardHtml += '<span class="fms-mq-card__id">' + esc(f.fatwa_id) + '</span>';
                cardHtml += '<span class="fms-status-badge ' + statusClass + '">' + statusLabel + '</span>';
                cardHtml += '</div>';
                cardHtml += '<div class="fms-mq-card__title">' + titleCardHtml + '</div>';
                cardHtml += '<div class="fms-mq-card__meta">';
                cardHtml += '<span>' + esc(f.date) + '</span>';
                if (f.category) cardHtml += '<span class="fms-mq-card__dot"></span><span>' + esc(f.category) + '</span>';
                cardHtml += '</div>';
                cardHtml += '</div>';
            });
            $wrap.html(tableHtml);
            $cards.html(cardHtml);
            buildPagination('#fms-user-dash-pagination', res.data, 'fms-user-page');
        });
    }

    $(document).on('click', '.fms-user-page:not(:disabled)', function() {
        loadUserDash(parseInt($(this).data('page')));
    });

    if ($('#fms-user-dash-body').length) {
        loadUserDash(1);
    }

    // === STAFF DASHBOARD V2 ===
    var staffState = { page: 1, filter: 'all', search: '', category: 0, date_from: '', date_to: '' };

    function loadStaffStats() {
        $.post(FMS.ajax_url, { action: 'fms_staff_stats', nonce: FMS.nonce }, function(res) {
            if (!res.success) return;
            $('#fms-stat-total').text(res.data.total);
            $('#fms-stat-answered').text(res.data.answered);
            $('#fms-stat-pending').text(res.data.pending);
            $('#fms-stat-month').text(res.data.this_month);
            $('#fms-stat-categories').text(res.data.categories);
        });
    }

    function loadStaffDash() {
        var $wrap = $('#fms-staff-dash-body');
        var $cards = $('#fms-staff-dash-cards');
        if (!$wrap.length) return;

        $wrap.html('<tr><td colspan="6" style="text-align:center;padding:32px"><div class="fms-spinner"></div></td></tr>');
        if ($cards.length) $cards.html('<div style="text-align:center;padding:32px"><div class="fms-spinner"></div></div>');

        $.post(FMS.ajax_url, {
            action: 'fms_staff_fatwas',
            nonce: FMS.nonce,
            page: staffState.page,
            filter: staffState.filter,
            search: staffState.search,
            category: staffState.category,
            date_from: staffState.date_from,
            date_to: staffState.date_to
        }, function(res) {
            if (!res.success || !res.data.fatwas.length) {
                $wrap.html('<tr><td colspan="6" class="fms-no-results">No fatwas found.</td></tr>');
                if ($cards.length) $cards.html('<div class="fms-no-results" style="text-align:center;padding:32px">No fatwas found.</div>');
                $('#fms-staff-dash-pagination').html('');
                return;
            }
            var tableHtml = '';
            var cardHtml = '';
            res.data.fatwas.forEach(function(f) {
                var statusClass = f.status === 'answered' ? 'fms-status-answered' : 'fms-status-pending';
                var statusLabel = f.status === 'answered' ? 'Answered' : 'Pending';
                var actionLabel = f.status === 'answered' ? 'Edit' : 'Answer';
                var titleUrl = (f.status === 'answered' && f.permalink) ? f.permalink : (f.answer_url || '#');
                var actionUrl = f.answer_url || '#';
                tableHtml += '<tr>';
                tableHtml += '<td><span class="fms-fatwa-id">' + esc(f.fatwa_id) + '</span></td>';
                tableHtml += '<td><a href="' + esc(titleUrl) + '" class="' + fmsLangClass(f.title) + '" dir="auto">' + esc(f.title) + '</a></td>';
                tableHtml += '<td>' + esc(f.date) + '</td>';
                tableHtml += '<td>' + esc(f.category) + '</td>';
                tableHtml += '<td><span class="fms-status-badge ' + statusClass + '">' + statusLabel + '</span></td>';
                tableHtml += '<td><a href="' + esc(actionUrl) + '" class="fms-btn fms-btn-sm fms-staff-action-btn">' + actionLabel + '</a></td>';
                tableHtml += '</tr>';
                cardHtml += '<div class="fms-sd-card">';
                cardHtml += '<div class="fms-sd-card__header"><span class="fms-sd-card__id">' + esc(f.fatwa_id) + '</span><span class="fms-status-badge ' + statusClass + '">' + statusLabel + '</span></div>';
                cardHtml += '<div class="fms-sd-card__title"><a href="' + esc(titleUrl) + '" class="' + fmsLangClass(f.title) + '" dir="auto">' + esc(f.title) + '</a></div>';
                cardHtml += '<div class="fms-sd-card__meta"><span>' + esc(f.date) + '</span>';
                if (f.category && f.category !== '—') cardHtml += '<span class="fms-sd-card__dot"></span><span>' + esc(f.category) + '</span>';
                cardHtml += '</div>';
                cardHtml += '<div class="fms-sd-card__action"><a href="' + esc(actionUrl) + '" class="fms-btn fms-btn-sm fms-staff-action-btn">' + actionLabel + '</a></div></div>';
            });
            $wrap.html(tableHtml);
            if ($cards.length) $cards.html(cardHtml);
            buildPagination('#fms-staff-dash-pagination', res.data, 'fms-staff-page');
        });
    }

    // Custom dropdown toggles
    $(document).on('click', '.fms-sd-dropdown__btn', function(e) {
        e.stopPropagation();
        var $wrap = $(this).closest('.fms-sd-dropdown');
        // Close others
        $('.fms-sd-dropdown').not($wrap).removeClass('fms-sd-dropdown--open');
        $wrap.toggleClass('fms-sd-dropdown--open');
    });
    $(document).on('click', '.fms-sd-dropdown__item', function() {
        var $item = $(this);
        var $wrap = $item.closest('.fms-sd-dropdown');
        var filterType = $item.data('filter');
        var val = $item.data('value');
        // Update label and active state
        $wrap.find('.fms-sd-dropdown__label').text($item.text());
        $wrap.find('.fms-sd-dropdown__item').removeClass('fms-sd-dropdown__item--active');
        $item.addClass('fms-sd-dropdown__item--active');
        $wrap.removeClass('fms-sd-dropdown--open');
        // Update state and reload
        if (filterType === 'status') {
            staffState.filter = val;
        } else if (filterType === 'category') {
            staffState.category = parseInt(val) || 0;
        }
        staffState.page = 1;
        loadStaffDash();
    });
    // Close dropdowns on outside click
    $(document).on('click', function() {
        $('.fms-sd-dropdown').removeClass('fms-sd-dropdown--open');
    });

    // Date range panel
    var calTarget = null; // 'from' or 'to'
    var calMonth = new Date().getMonth();
    var calYear = new Date().getFullYear();
    var monthNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];

    function renderCalendar() {
        var $grid = $('#fms-cal-grid');
        $('#fms-cal-title').text(monthNames[calMonth] + ' ' + calYear);
        var firstDay = new Date(calYear, calMonth, 1).getDay();
        var daysInMonth = new Date(calYear, calMonth + 1, 0).getDate();
        var today = new Date();
        var todayStr = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');
        var selectedVal = calTarget === 'from' ? $('#fms-staff-date-from').val() : $('#fms-staff-date-to').val();
        var html = '';
        // Empty cells for days before 1st
        for (var e = 0; e < firstDay; e++) {
            html += '<span class="fms-sd-cal__cell fms-sd-cal__cell--empty"></span>';
        }
        for (var d = 1; d <= daysInMonth; d++) {
            var dateStr = calYear + '-' + String(calMonth+1).padStart(2,'0') + '-' + String(d).padStart(2,'0');
            var cls = 'fms-sd-cal__cell';
            if (dateStr === todayStr) cls += ' fms-sd-cal__cell--today';
            if (dateStr === selectedVal) cls += ' fms-sd-cal__cell--selected';
            html += '<button type="button" class="' + cls + '" data-date="' + dateStr + '">' + d + '</button>';
        }
        $grid.html(html);
    }

    $(document).on('click', '.fms-sd-date-pick-btn', function(e) {
        e.stopPropagation();
        calTarget = $(this).data('target');
        $('.fms-sd-date-pick-btn').removeClass('fms-sd-date-pick-btn--active');
        $(this).addClass('fms-sd-date-pick-btn--active');
        // Set calendar to selected date's month or current month
        var val = calTarget === 'from' ? $('#fms-staff-date-from').val() : $('#fms-staff-date-to').val();
        if (val) {
            var parts = val.split('-');
            calYear = parseInt(parts[0]);
            calMonth = parseInt(parts[1]) - 1;
        } else {
            var now = new Date();
            calMonth = now.getMonth();
            calYear = now.getFullYear();
        }
        $('#fms-sd-calendar').slideDown(150);
        renderCalendar();
    });

    $(document).on('click', '#fms-cal-prev', function(e) {
        e.stopPropagation();
        calMonth--;
        if (calMonth < 0) { calMonth = 11; calYear--; }
        renderCalendar();
    });
    $(document).on('click', '#fms-cal-next', function(e) {
        e.stopPropagation();
        calMonth++;
        if (calMonth > 11) { calMonth = 0; calYear++; }
        renderCalendar();
    });

    $(document).on('click', '.fms-sd-cal__cell:not(.fms-sd-cal__cell--empty)', function(e) {
        e.stopPropagation();
        var dateStr = $(this).data('date');
        if (!dateStr) return;
        if (calTarget === 'from') {
            $('#fms-staff-date-from').val(dateStr);
            $('#fms-date-from-text').text(dateStr);
        } else {
            $('#fms-staff-date-to').val(dateStr);
            $('#fms-date-to-text').text(dateStr);
        }
        $('.fms-sd-date-pick-btn').removeClass('fms-sd-date-pick-btn--active');
        $('#fms-sd-calendar').slideUp(150);
        calTarget = null;
    });

    $(document).on('click', '#fms-sd-date-apply', function(e) {
        e.stopPropagation();
        staffState.date_from = $('#fms-staff-date-from').val();
        staffState.date_to = $('#fms-staff-date-to').val();
        staffState.page = 1;
        var label = 'Date Range';
        if (staffState.date_from && staffState.date_to) {
            label = staffState.date_from + ' \u2192 ' + staffState.date_to;
        } else if (staffState.date_from) {
            label = 'From ' + staffState.date_from;
        } else if (staffState.date_to) {
            label = 'Until ' + staffState.date_to;
        }
        $('#fms-sd-date-label').text(label);
        $('#fms-sd-date-wrap').removeClass('fms-sd-dropdown--open');
        $('#fms-sd-calendar').hide();
        loadStaffDash();
    });
    $(document).on('click', '#fms-sd-date-clear', function(e) {
        e.stopPropagation();
        $('#fms-staff-date-from, #fms-staff-date-to').val('');
        $('#fms-date-from-text').text('Select date');
        $('#fms-date-to-text').text('Select date');
        staffState.date_from = '';
        staffState.date_to = '';
        staffState.page = 1;
        $('#fms-sd-date-label').text('Date Range');
        $('#fms-sd-date-wrap').removeClass('fms-sd-dropdown--open');
        $('#fms-sd-calendar').hide();
        loadStaffDash();
    });
    // Prevent date panel clicks from closing dropdown
    $(document).on('click', '.fms-sd-date-panel', function(e) {
        e.stopPropagation();
    });

    // Search
    var staffSearchTimer = null;
    $(document).on('input', '#fms-staff-search', function() {
        var val = $(this).val().trim();
        clearTimeout(staffSearchTimer);
        staffSearchTimer = setTimeout(function() {
            staffState.search = val;
            staffState.page = 1;
            loadStaffDash();
        }, 350);
    });

    // Pagination
    $(document).on('click', '.fms-staff-page:not(:disabled)', function() {
        staffState.page = parseInt($(this).data('page'));
        loadStaffDash();
    });

    // Export modal
    $(document).on('click', '#fms-sd-export-btn', function() {
        $('#fms-sd-export-overlay').fadeIn(150);
        $('#fms-add-fatwa-panel').slideUp(200);
    });
    $(document).on('click', '#fms-sd-export-cancel, #fms-sd-export-close', function() {
        $('#fms-sd-export-overlay').fadeOut(150);
    });
    $(document).on('click', '#fms-sd-export-overlay', function(e) {
        if (e.target === this) $(this).fadeOut(150);
    });
    $(document).on('click', '#fms-sd-do-export', function() {
        var params = new URLSearchParams({
            action: 'fms_staff_export',
            nonce: FMS.nonce,
            filter: staffState.filter,
            search: staffState.search,
            category: staffState.category,
            date_from: staffState.date_from,
            date_to: staffState.date_to
        });
        window.location.href = FMS.ajax_url + '?' + params.toString();
        $('#fms-sd-export-overlay').fadeOut(150);
    });

    // === ADD FATWA PAGE ===
    // Category search (same pattern as answer page)
    var addCatTimer = null;
    $(document).on('input', '#fms-add-cat-search', function() {
        var val = $(this).val().trim();
        clearTimeout(addCatTimer);
        if (val.length < 1) { $('#fms-add-cat-dropdown').hide(); return; }
        addCatTimer = setTimeout(function() {
            $.post(FMS.ajax_url, { action: 'fms_search_categories', nonce: FMS.nonce, search: val }, function(res) {
                if (!res.success || !res.data.length) { $('#fms-add-cat-dropdown').hide(); return; }
                var html = '';
                res.data.forEach(function(c) {
                    html += '<div class="fms-cat-option" data-id="' + c.id + '">' + esc(c.name) + '</div>';
                });
                $('#fms-add-cat-dropdown').html(html).show();
            });
        }, 250);
    });
    $(document).on('click', '#fms-add-cat-dropdown .fms-cat-option', function() {
        var id = $(this).data('id');
        var name = $(this).text();
        $('#fms-add-cat-id').val(id);
        $('#fms-add-cat-search').val('');
        $('#fms-add-cat-selected').html('<span class="fms-cat-selected">' + esc(name) + ' <span class="fms-cat-remove fms-add-cat-clear">&times;</span></span>');
        $('#fms-add-cat-dropdown').hide();
    });
    $(document).on('click', '.fms-add-cat-clear', function() {
        $('#fms-add-cat-id').val('');
        $('#fms-add-cat-selected').html('');
    });

    // === SCHOLAR PICKER COMPONENT ===
    $(document).on('input', '.fms-scholar-picker__input', function() {
        var $picker = $(this).closest('.fms-scholar-picker');
        var $suggestions = $picker.find('.fms-scholar-picker__suggestions');
        var val = $(this).val().trim().toLowerCase();
        var scholars = $picker.data('scholars') || [];

        if (val.length < 1) {
            $suggestions.removeClass('fms-scholar-picker__suggestions--open');
            return;
        }

        var matches = scholars.filter(function(s) {
            return s.toLowerCase().indexOf(val) !== -1;
        });

        if (!matches.length) {
            $suggestions.removeClass('fms-scholar-picker__suggestions--open');
            // Set custom value directly
            $picker.find('.fms-scholar-picker__value').val($(this).val().trim());
            return;
        }

        var html = '';
        matches.forEach(function(name) {
            var highlighted = name.replace(new RegExp('(' + val.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + ')', 'gi'), '<strong>$1</strong>');
            html += '<button type="button" class="fms-scholar-picker__opt" data-name="' + esc(name) + '">' + highlighted + '</button>';
        });
        $suggestions.html(html).addClass('fms-scholar-picker__suggestions--open');
    });

    // Select from suggestions
    $(document).on('click', '.fms-scholar-picker__opt', function(e) {
        e.stopPropagation();
        var name = $(this).data('name');
        var $picker = $(this).closest('.fms-scholar-picker');
        $picker.find('.fms-scholar-picker__value').val(name);
        $picker.find('.fms-scholar-picker__name').text(name);
        $picker.find('.fms-scholar-picker__pill').show();
        $picker.find('.fms-scholar-picker__input').val('').hide();
        $picker.find('.fms-scholar-picker__suggestions').removeClass('fms-scholar-picker__suggestions--open');
    });

    // Remove pill
    $(document).on('click', '.fms-scholar-picker__remove', function() {
        var $picker = $(this).closest('.fms-scholar-picker');
        $picker.find('.fms-scholar-picker__value').val('');
        $picker.find('.fms-scholar-picker__pill').hide();
        $picker.find('.fms-scholar-picker__input').val('').show().focus();
    });

    // Set custom value on blur (if no pill selected)
    $(document).on('blur', '.fms-scholar-picker__input', function() {
        var $picker = $(this).closest('.fms-scholar-picker');
        var val = $(this).val().trim();
        setTimeout(function() {
            $picker.find('.fms-scholar-picker__suggestions').removeClass('fms-scholar-picker__suggestions--open');
            if (val && !$picker.find('.fms-scholar-picker__pill').is(':visible')) {
                $picker.find('.fms-scholar-picker__value').val(val);
            }
        }, 200);
    });

    // Enter key → set custom value as pill
    $(document).on('keydown', '.fms-scholar-picker__input', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            var val = $(this).val().trim();
            if (!val) return;
            var $picker = $(this).closest('.fms-scholar-picker');
            $picker.find('.fms-scholar-picker__value').val(val);
            $picker.find('.fms-scholar-picker__name').text(val);
            $picker.find('.fms-scholar-picker__pill').show();
            $(this).val('').hide();
            $picker.find('.fms-scholar-picker__suggestions').removeClass('fms-scholar-picker__suggestions--open');
        }
    });

    // Close suggestions on outside click
    $(document).on('click', function() {
        $('.fms-scholar-picker__suggestions').removeClass('fms-scholar-picker__suggestions--open');
    });
    $(document).on('click', '.fms-scholar-picker', function(e) { e.stopPropagation(); });

    // Add Fatwa page: custom calendar
    var addCalMonth = new Date().getMonth();
    var addCalYear = new Date().getFullYear();

    function renderAddCal() {
        var mNames = ['January','February','March','April','May','June','July','August','September','October','November','December'];
        $('#fms-add-cal-title').text(mNames[addCalMonth] + ' ' + addCalYear);
        var firstDay = new Date(addCalYear, addCalMonth, 1).getDay();
        var daysInMonth = new Date(addCalYear, addCalMonth + 1, 0).getDate();
        var today = new Date();
        var todayStr = today.getFullYear() + '-' + String(today.getMonth()+1).padStart(2,'0') + '-' + String(today.getDate()).padStart(2,'0');
        var selectedVal = $('#fms-add-date').val();
        var html = '';
        for (var e = 0; e < firstDay; e++) html += '<span class="fms-sd-cal__cell fms-sd-cal__cell--empty"></span>';
        for (var d = 1; d <= daysInMonth; d++) {
            var ds = addCalYear + '-' + String(addCalMonth+1).padStart(2,'0') + '-' + String(d).padStart(2,'0');
            var cls = 'fms-sd-cal__cell fms-add-cal-day';
            if (ds === todayStr) cls += ' fms-sd-cal__cell--today';
            if (ds === selectedVal) cls += ' fms-sd-cal__cell--selected';
            html += '<button type="button" class="' + cls + '" data-date="' + ds + '">' + d + '</button>';
        }
        $('#fms-add-cal-grid').html(html);
    }

    $(document).on('click', '#fms-add-date-btn', function(e) {
        e.stopPropagation();
        var $cal = $('#fms-add-cal');
        if ($cal.is(':visible')) { $cal.hide(); return; }
        var val = $('#fms-add-date').val();
        if (val) { var p = val.split('-'); addCalYear = parseInt(p[0]); addCalMonth = parseInt(p[1])-1; }
        else { var n = new Date(); addCalMonth = n.getMonth(); addCalYear = n.getFullYear(); }
        renderAddCal();
        $cal.show();
    });
    $(document).on('click', '#fms-add-cal-prev', function(e) { e.stopPropagation(); addCalMonth--; if(addCalMonth<0){addCalMonth=11;addCalYear--;} renderAddCal(); });
    $(document).on('click', '#fms-add-cal-next', function(e) { e.stopPropagation(); addCalMonth++; if(addCalMonth>11){addCalMonth=0;addCalYear++;} renderAddCal(); });
    $(document).on('click', '.fms-add-cal-day', function(e) {
        e.stopPropagation();
        var ds = $(this).data('date');
        $('#fms-add-date').val(ds);
        $('#fms-add-date-text').text(ds);
        $('#fms-add-cal').hide();
    });
    $(document).on('click', function() { $('#fms-add-cal').hide(); });
    $(document).on('click', '.fms-add-date-wrap', function(e) { e.stopPropagation(); });

    // Publish (Add Fatwa page)
    $(document).on('click', '#fms-add-publish-btn', function() {
        var $btn = $(this);
        var $result = $('#fms-add-result');

        var answerContent = '';
        if (typeof tinyMCE !== 'undefined' && tinyMCE.get('fms_add_answer_content')) {
            answerContent = tinyMCE.get('fms_add_answer_content').getContent();
        } else {
            answerContent = $('#fms_add_answer_content').val();
        }

        $btn.prop('disabled', true).text('Publishing...');
        $result.hide();

        $.post(FMS.ajax_url, {
            action: 'fms_staff_add_fatwa',
            nonce: FMS.nonce,
            title: $('#fms-manual-title').val(),
            question: $('#fms-manual-question').val(),
            answer: answerContent,
            category: $('#fms-add-cat-id').val(),
            date: $('#fms-add-date').val(),
            answered_by_name: $('#fms-add-answered-by').val(),
            authorized_by_name: $('#fms-add-authorized-by').val()
        }, function(res) {
            if (res.success) {
                $result.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message + ' Redirecting...').show();
                setTimeout(function() {
                    var url = window.location.href.split('?')[0];
                    window.location.href = url;
                }, 1500);
            } else {
                $result.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
                $btn.prop('disabled', false).text('Publish Fatwa');
            }
        }).fail(function() {
            $result.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text('Publish Fatwa');
        });
    });

    // Edit Question (inline swap on answer page)
    $(document).on('click', '#fms-edit-question-btn', function() {
        var rawText = $('#fms-question-display').text().trim();
        $('#fms-question-edit-text').val(rawText);
        $('#fms-question-display').hide();
        $('#fms-question-edit-wrap').show();
        $('#fms-edit-question-btn').hide();
        $('#fms-question-save-btn, #fms-question-cancel-btn').show();
        $('#fms-question-edit-text').focus();
    });
    $(document).on('click', '#fms-question-cancel-btn', function() {
        $('#fms-question-edit-wrap').hide();
        $('#fms-question-display').show();
        $('#fms-edit-question-btn').show();
        $('#fms-question-save-btn, #fms-question-cancel-btn').hide();
    });
    $(document).on('click', '#fms-question-save-btn', function() {
        if (!confirm('Are you sure you want to edit this question?')) return;
        var $btn = $(this);
        var postId = $('#fms-answer-post-id').val();
        var newText = $('#fms-question-edit-text').val();
        $btn.prop('disabled', true).text('Saving...');

        $.post(FMS.ajax_url, {
            action: 'fms_staff_edit_question',
            nonce: FMS.nonce,
            post_id: postId,
            question: newText
        }, function(res) {
            if (res.success) {
                $('#fms-question-display').html('<p>' + newText.replace(/\n/g, '</p><p>') + '</p>');
                $('#fms-question-edit-wrap').hide();
                $('#fms-question-display').show();
                $('#fms-edit-question-btn').show();
                $('#fms-question-save-btn, #fms-question-cancel-btn').hide();
            } else {
                alert(res.data || 'Failed to update question.');
            }
            $btn.prop('disabled', false).text('Save');
        });
    });

    // Init
    if ($('#fms-staff-dash-body').length) {
        loadStaffDash();
    }

    // Approve suggested category
    $(document).on('click', '.fms-cat-approve', function() {
        var $banner = $(this).closest('.fms-suggested-banner');
        var fatwaId = $banner.data('fatwa-id');
        var text = $banner.data('text');
        $.post(FMS.ajax_url, {
            action: 'fms_staff_category_action',
            nonce: FMS.nonce,
            fatwa_id: fatwaId,
            cat_action: 'approve',
            category_text: text
        }, function(res) {
            if (res.success) {
                $banner.html('<span style="color:#166534">&#10003; Category approved and assigned.</span>');
                if (res.data.term_id) {
                    $('#fms-answer-cat-id').val(res.data.term_id);
                }
            }
        });
    });

    // Reject suggested category
    $(document).on('click', '.fms-cat-reject', function() {
        var $banner = $(this).closest('.fms-suggested-banner');
        var fatwaId = $banner.data('fatwa-id');
        $.post(FMS.ajax_url, {
            action: 'fms_staff_category_action',
            nonce: FMS.nonce,
            fatwa_id: fatwaId,
            cat_action: 'reject',
            category_text: ''
        }, function(res) {
            if (res.success) {
                $banner.html('<span style="color:#991b1b">Category suggestion rejected.</span>');
            }
        });
    });

    // Save answer
    $(document).on('click', '#fms-save-answer', function() {
        var $btn = $(this);
        var $msg = $('.fms-answer-message');
        var postId = $('#fms-answer-post-id').val();

        // Sync TinyMCE visual editor to textarea, then read from textarea
        // This is the most reliable method — works in both Visual and Text mode
        if (typeof tinyMCE !== 'undefined') {
            tinyMCE.triggerSave();
        }
        var answer = $('#fms_answer_content').val() || '';

        var catId = $('#fms-answer-cat-id').val();

        // Scholar attribution
        var answeredName = $('#fms-answered-by-final').val();
        var authorizedName = $('#fms-authorized-by-final').val();

        if (!answer.trim()) {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('Please write an answer.').show();
            return;
        }

        // Check fatwa ID validity
        var customFatwaId = $('#fms-fatwa-id-input').val().trim();
        if (!customFatwaId) {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('Fatwa ID is required.').show();
            return;
        }
        if ($('#fms-fatwa-id-status').hasClass('fms-id-error')) {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('Please fix the Fatwa ID before saving. The current ID already exists.').show();
            return;
        }

        $btn.prop('disabled', true).text('Saving...');
        $msg.hide();

        $.post(FMS.ajax_url, {
            action: 'fms_staff_save_answer',
            nonce: FMS.nonce,
            fatwa_id: postId,
            answer_html: answer,
            category_id: catId,
            custom_fatwa_id: customFatwaId,
            answered_by_name: answeredName,
            authorized_by_name: authorizedName
        }, function(res) {
            if (res.success) {
                $msg.removeClass('fms-alert-error').addClass('fms-alert-success').html(res.data.message).show();
                setTimeout(function() {
                    // Go back to dashboard
                    var dashUrl = window.location.href.split('?')[0];
                    window.location.href = dashUrl;
                }, 1000);
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
            }
            $btn.prop('disabled', false).text($btn.data('original-text') || 'Publish Answer');
        }).fail(function() {
            $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html('An error occurred.').show();
            $btn.prop('disabled', false).text($btn.data('original-text') || 'Publish Answer');
        });
    });

    // === WORDPRESS TINYMCE EDITOR ===
    // No custom editor code needed — WordPress TinyMCE handles everything.
    // Content is read via tinyMCE.get('fms_answer_content').getContent() in save handler.

    // === STAFF CATEGORY SEARCH ===
    var staffCatTimer = null;
    $(document).on('input', '#fms-staff-cat-search', function() {
        var val = $(this).val().trim();
        clearTimeout(staffCatTimer);
        if (val.length < 2) { $('#fms-staff-cat-dropdown').hide(); return; }
        staffCatTimer = setTimeout(function() {
            $.post(FMS.ajax_url, {
                action: 'fms_search_categories',
                nonce: FMS.nonce,
                search: val
            }, function(res) {
                if (!res.success) return;
                var $dd = $('#fms-staff-cat-dropdown');
                var html = '';
                res.data.forEach(function(cat) {
                    html += '<div class="fms-cat-option" data-id="' + cat.id + '">' + esc(cat.name) + '</div>';
                });
                html += '<div class="fms-cat-new" data-text="' + esc(val) + '">+ Create "' + esc(val) + '"</div>';
                $dd.html(html).show();
            });
        }, 250);
    });

    // Staff: select existing category
    $(document).on('click', '#fms-staff-cat-dropdown .fms-cat-option', function() {
        var id = $(this).data('id');
        var name = $(this).text();
        $('#fms-answer-cat-id').val(id);
        $('#fms-staff-cat-search').val('');
        $('#fms-staff-cat-selected').html('<span class="fms-cat-selected">' + esc(name) + ' <span class="fms-cat-remove" data-target="staff">&times;</span></span>');
        $('#fms-staff-cat-dropdown').hide();
    });

    // Staff: create new category inline
    $(document).on('click', '#fms-staff-cat-dropdown .fms-cat-new', function() {
        var text = $(this).data('text');
        // Create category via AJAX then assign
        $.post(FMS.ajax_url, {
            action: 'fms_staff_category_action',
            nonce: FMS.nonce,
            fatwa_id: $('#fms-answer-post-id').val(),
            cat_action: 'approve',
            category_text: text
        }, function(res) {
            if (res.success && res.data.term_id) {
                $('#fms-answer-cat-id').val(res.data.term_id);
                $('#fms-staff-cat-selected').html('<span class="fms-cat-selected">' + esc(text) + ' <span class="fms-cat-remove" data-target="staff">&times;</span></span>');
            }
        });
        $('#fms-staff-cat-search').val('');
        $('#fms-staff-cat-dropdown').hide();
    });

    // Staff: remove selected category
    $(document).on('click', '.fms-cat-remove[data-target="staff"]', function() {
        $('#fms-answer-cat-id').val('');
        $('#fms-staff-cat-selected').html('');
    });

    // Hide staff category dropdown on outside click
    $(document).on('click', function(e) {
        if (!$(e.target).closest('.fms-staff-cat-wrap').length) {
            $('#fms-staff-cat-dropdown').hide();
        }
    });

    // === HELPERS ===
    function esc(str) {
        if (!str) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(str));
        return div.innerHTML;
    }

    // Language class for an untagged (AJAX) title/excerpt — mirrors PHP classify_arabic_script().
    // Returns 'fms-lang-ur' (Urdu → Nastaliq), 'fms-lang-ar' (Arabic → Naskh), or '' (English).
    function fmsLangClass(t) {
        t = String(t || '');
        if (!/[؀-ۿݐ-ݿࢠ-ࣿﭐ-﷿ﹰ-﻿]/.test(t)) return '';
        var urduStrong = (t.match(/[ٹڈڑںھۀ-ۃےۓی]/g) || []).length;
        var urduWeak   = (t.match(/[پچژگکڭ]/g) || []).length;
        var arabicLean = (t.match(/[ةكيى]/g) || []).length;
        var quranic    = /[ؐ-ًؚ-ٰٟۖ-ۭ]/.test(t) ? 1 : 0;
        if (quranic && urduStrong === 0) return 'fms-lang-ar';
        var urduScore = urduStrong * 3 + urduWeak;
        var arabScore = arabicLean * 2 + quranic * 5;
        if (urduScore > 0 && urduScore >= arabScore) return 'fms-lang-ur';
        if (arabScore > 0) return 'fms-lang-ar';
        if (urduScore > 0) return 'fms-lang-ur';
        return 'fms-lang-ar';
    }

    function buildPagination(selector, data, btnClass) {
        var $el = $(selector);
        if (data.pages <= 1) { $el.html(''); return; }

        var current = data.current;
        var total = data.pages;
        var html = '';

        // Prev button
        html += '<button class="fms-page-btn fms-page-prev ' + btnClass + '" data-page="' + (current - 1) + '" ' + (current <= 1 ? 'disabled' : '') + '><span class="fms-pag-full">&laquo; Prev</span><span class="fms-pag-short">&lsaquo;</span></button>';

        // Build page number set with ellipsis
        var pages = [];
        var sibling = 1; // pages on each side of current
        var startBound = 3; // pages shown at the beginning
        var endBound = 2;   // pages shown at the end

        // Always include first pages
        for (var i = 1; i <= Math.min(startBound, total); i++) pages.push(i);
        // Pages around current
        for (var i = Math.max(2, current - sibling); i <= Math.min(total - 1, current + sibling); i++) pages.push(i);
        // Always include last pages
        for (var i = Math.max(total - endBound + 1, 2); i <= total; i++) pages.push(i);

        // Deduplicate and sort
        pages = pages.filter(function(v, idx, arr) { return arr.indexOf(v) === idx; }).sort(function(a, b) { return a - b; });

        // Render with ellipsis gaps
        for (var idx = 0; idx < pages.length; idx++) {
            var p = pages[idx];
            // Insert ellipsis if gap
            if (idx > 0 && p - pages[idx - 1] > 1) {
                html += '<span class="fms-page-ellipsis">&hellip;</span>';
            }
            html += '<button class="fms-page-btn ' + btnClass + (p === current ? ' fms-page-btn-active' : '') + '" data-page="' + p + '">' + p + '</button>';
        }

        // Next button
        html += '<button class="fms-page-btn fms-page-next ' + btnClass + '" data-page="' + (current + 1) + '" ' + (current >= total ? 'disabled' : '') + '><span class="fms-pag-full">Next &raquo;</span><span class="fms-pag-short">&rsaquo;</span></button>';

        $el.html(html);
    }

    // === EDITABLE FATWA ID — REAL-TIME UNIQUENESS CHECK ===
    var fatwaIdTimer = null;
    $(document).on('input', '#fms-fatwa-id-input', function() {
        var val = $(this).val().trim();
        var $status = $('#fms-fatwa-id-status');
        clearTimeout(fatwaIdTimer);

        if (!val) {
            $status.removeClass('fms-id-ok fms-id-error').html('<span style="color:var(--fms-muted)">Fatwa ID is required.</span>');
            return;
        }

        $status.removeClass('fms-id-ok fms-id-error').html('<span style="color:var(--fms-muted)">Checking...</span>');

        fatwaIdTimer = setTimeout(function() {
            var postId = $('#fms-answer-post-id').val();
            $.post(FMS.ajax_url, {
                action: 'fms_check_fatwa_id',
                nonce: FMS.nonce,
                fatwa_id_value: val,
                post_id: postId
            }, function(res) {
                if (res.success) {
                    $status.removeClass('fms-id-error').addClass('fms-id-ok')
                        .html('<span style="color:#16a34a">✓ Available</span>');
                } else {
                    $status.removeClass('fms-id-ok').addClass('fms-id-error')
                        .html('<span style="color:#dc2626">✕ ' + res.data + '</span>');
                }
            });
        }, 400);
    });

    // === FORGOT PASSWORD — OTP FLOW ===
    var forgotEmail = '';
    var forgotToken = '';

    // Step 1: Send code
    $(document).on('click', '#fms-forgot-send', function() {
        var $btn = $(this);
        var $msg = $('#fms-forgot-step1 .fms-form-message');
        forgotEmail = $('#fms-forgot-email').val().trim();
        if (!forgotEmail) { $msg.addClass('fms-alert-error').html('Please enter your email.').show(); return; }
        $btn.prop('disabled', true).text('Sending...');
        $msg.hide();
        $.post(FMS.ajax_url, { action: 'fms_forgot_send', nonce: FMS.nonce, email: forgotEmail }, function(res) {
            $btn.prop('disabled', false).text('Send Reset Code');
            if (res.success) {
                $('#fms-forgot-step1').hide();
                $('#fms-forgot-step2').show();
                startResendTimer();
            } else {
                $msg.addClass('fms-alert-error').html(res.data).show();
            }
        }).fail(function() {
            $btn.prop('disabled', false).text('Send Reset Code');
            $msg.addClass('fms-alert-error').html('An error occurred.').show();
        });
    });

    // Resend timer
    function startResendTimer() {
        var seconds = 60;
        var $btn = $('#fms-forgot-resend');
        var $timer = $('#fms-resend-timer');
        $btn.prop('disabled', true);
        var interval = setInterval(function() {
            seconds--;
            $timer.text('(' + seconds + 's)');
            if (seconds <= 0) {
                clearInterval(interval);
                $timer.text('');
                $btn.prop('disabled', false);
            }
        }, 1000);
    }

    // Resend code
    $(document).on('click', '#fms-forgot-resend:not(:disabled)', function() {
        var $msg = $('#fms-forgot-step2 .fms-form-message');
        $msg.hide();
        $.post(FMS.ajax_url, { action: 'fms_forgot_send', nonce: FMS.nonce, email: forgotEmail }, function(res) {
            $msg.removeClass('fms-alert-error').addClass('fms-alert-success').html('Code resent!').show();
            startResendTimer();
        });
    });

    // Step 2: Verify code
    $(document).on('click', '#fms-forgot-verify', function() {
        var $btn = $(this);
        var $msg = $('#fms-forgot-step2 .fms-form-message');
        var code = $('#fms-forgot-code').val().trim();
        if (!code) { $msg.addClass('fms-alert-error').html('Please enter the code.').show(); return; }
        $btn.prop('disabled', true).text('Verifying...');
        $msg.hide();
        $.post(FMS.ajax_url, { action: 'fms_forgot_verify', nonce: FMS.nonce, email: forgotEmail, code: code }, function(res) {
            $btn.prop('disabled', false).text('Verify Code');
            if (res.success) {
                forgotToken = res.data.token;
                $('#fms-forgot-step2').hide();
                $('#fms-forgot-step3').show();
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
            }
        }).fail(function() {
            $btn.prop('disabled', false).text('Verify Code');
        });
    });

    // Step 3: Reset password
    $(document).on('click', '#fms-forgot-reset', function() {
        var $btn = $(this);
        var $msg = $('#fms-forgot-step3 .fms-form-message');
        var pass = $('#fms-forgot-pass').val();
        var pass2 = $('#fms-forgot-pass2').val();
        if (!pass || pass.length < 6) { $msg.addClass('fms-alert-error').html('Password must be at least 6 characters.').show(); return; }
        if (pass !== pass2) { $msg.addClass('fms-alert-error').html('Passwords do not match.').show(); return; }
        $btn.prop('disabled', true).text('Resetting...');
        $msg.hide();
        $.post(FMS.ajax_url, { action: 'fms_forgot_reset', nonce: FMS.nonce, email: forgotEmail, token: forgotToken, password: pass }, function(res) {
            $btn.prop('disabled', false).text('Reset Password');
            if (res.success) {
                $('#fms-forgot-step3').hide();
                $('#fms-forgot-step4').show();
            } else {
                $msg.removeClass('fms-alert-success').addClass('fms-alert-error').html(res.data).show();
            }
        }).fail(function() {
            $btn.prop('disabled', false).text('Reset Password');
        });
    });

    // === MOBILE SEARCH PLACEHOLDER ===
    function updateSearchPlaceholder() {
        var $search = $('#fms-search');
        if (!$search.length) return;
        if (window.innerWidth <= 640) {
            $search.attr('placeholder', 'Search...');
        } else {
            $search.attr('placeholder', 'Search by title, category, or reference code...');
        }
    }
    updateSearchPlaceholder();
    $(window).on('resize', updateSearchPlaceholder);

    // === STAFF ANALYTICS ===
    function loadAnalytics(range) {
        if (!$('#fms-an-hero').length) return;

        $.post(FMS.ajax_url, {
            action: 'fms_staff_analytics',
            nonce: FMS.nonce,
            range: range || '30d'
        }, function(res) {
            if (!res.success) return;
            var d = res.data;
            var h = d.hero;

            // Hero stats
            $('#an-total').text(h.total.toLocaleString());
            $('#an-answered').text(h.answered.toLocaleString());
            $('#an-rate').text(h.answer_rate + '% answer rate').attr('class', 'fms-an-stat__sub');
            $('#an-pending').text(h.pending.toLocaleString());
            // Pending warning state
            var $pendingCard = $('.fms-an-stat--pending');
            if (h.pending > 50) {
                $pendingCard.addClass('fms-an-stat--warn');
            } else {
                $pendingCard.removeClass('fms-an-stat--warn');
            }
            $('#an-month').text(h.this_month.toLocaleString());
            var mDiff = h.this_month - h.last_month;
            var mPct = h.last_month > 0 ? Math.round((mDiff / h.last_month) * 100) : (h.this_month > 0 ? 100 : 0);
            if (mDiff >= 0) {
                $('#an-month-trend').text('\u2191 +' + mPct + '% vs last month').attr('class', 'fms-an-stat__sub fms-an-stat__sub--up');
            } else {
                $('#an-month-trend').text('\u2193 ' + Math.abs(mPct) + '% vs last month').attr('class', 'fms-an-stat__sub fms-an-stat__sub--down');
            }
            $('#an-avg').text(h.avg_per_month);
            if (h.avg_response !== null && h.avg_response > 0) {
                $('#an-response').text(h.avg_response);
            } else {
                $('#an-response').text('N/A').css('font-size', '20px');
                $('#an-response').next('.fms-an-stat__sub').text('No data yet');
            }

            renderMonthlyChart(d.monthly);
            renderCatChart(d.cat_data);

            // Insights
            var ins = d.insights;
            $('#an-busiest').text(ins.busiest_cat + (ins.busiest_cnt > 0 ? ' (' + ins.busiest_cnt + ')' : ''));
            var wDiff = ins.this_week - ins.last_week;
            var wTxt = ins.this_week + ' this week vs ' + ins.last_week + ' last week';
            if (wDiff > 0) wTxt += ' (\u2191+' + wDiff + ')';
            else if (wDiff < 0) wTxt += ' (\u2193' + wDiff + ')';
            else wTxt += ' (no change)';
            $('#an-weekly').text(wTxt);
            if (ins.oldest_days > 0) {
                $('#an-oldest').text(ins.oldest_days + ' day' + (ins.oldest_days !== 1 ? 's' : ''));
                if (ins.oldest_days > 30) {
                    $('#an-oldest').css('color', 'var(--fms-an-danger, #dc2626)');
                }
            } else {
                $('#an-oldest').html('No pending questions \ud83c\udf89');
            }
            $('#an-answer-rate').text(ins.answer_rate + '%');
        });
    }

    // Tooltip helper
    function showTooltip($container, x, y, html) {
        var $tip = $container.find('.fms-an-tooltip');
        if (!$tip.length) {
            $tip = $('<div class="fms-an-tooltip"></div>').appendTo($container);
        }
        $tip.html(html).css({ left: x + 'px', top: (y - 10) + 'px' }).addClass('fms-an-tooltip--visible');
    }
    function hideTooltip($container) {
        $container.find('.fms-an-tooltip').removeClass('fms-an-tooltip--visible');
    }

    function renderMonthlyChart(data) {
        var $el = $('#fms-an-monthly-chart');
        if (!data || !data.length) {
            $el.html('<div class="fms-an-empty"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>No submission data for this period</div>');
            return;
        }
        var maxVal = Math.max.apply(null, data.map(function(m){ return parseInt(m.total); })) || 1;
        var chartH = 200;
        var count = data.length;
        var gap = 6;
        var barW = Math.max(16, Math.min(44, Math.floor(($el.width() - 55 - 10) / count) - gap));
        var svgW = count * (barW + gap) + 65;
        var monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

        var svg = '<svg viewBox="0 0 ' + svgW + ' ' + (chartH + 60) + '" xmlns="http://www.w3.org/2000/svg">';
        var topPad = 16;
        // Grid
        for (var g = 0; g <= 4; g++) {
            var gy = topPad + chartH - (chartH * g / 4);
            svg += '<line x1="55" y1="' + gy + '" x2="' + (svgW - 5) + '" y2="' + gy + '" stroke="var(--fms-an-chart-grid, #e5e7eb)" stroke-width="0.5"/>';
            svg += '<text x="49" y="' + (gy + 4) + '" fill="var(--fms-an-label, #9ca3af)" font-size="10" text-anchor="end" font-family="inherit">' + Math.round(maxVal * g / 4).toLocaleString() + '</text>';
        }
        data.forEach(function(m, i) {
            var x = 60 + i * (barW + gap);
            var total = parseInt(m.total);
            var answered = parseInt(m.answered || 0);
            var pending = total - answered;
            var hT = Math.max(1, (total / maxVal) * chartH);
            var hA = (answered / maxVal) * chartH;
            var monthIdx = parseInt(m.month.substring(5)) - 1;
            var label = monthNames[monthIdx] || m.month.substring(5);
            var tip = '<strong>' + label + '</strong><span>Total: ' + total + '</span><span>Answered: ' + answered + '</span><span>Pending: ' + pending + '</span>';
            // Pending bar
            if (pending > 0) {
                var hP = hT - hA;
                svg += '<rect class="fms-an-bar" x="' + x + '" y="' + (topPad + chartH - hT) + '" width="' + barW + '" height="' + hP + '" rx="3" fill="var(--fms-an-chart-pending, #d4c8bb)" data-tip="' + esc(tip) + '" style="animation-delay:' + (i * 0.04) + 's"/>';
            }
            // Answered bar
            if (answered > 0) {
                svg += '<rect class="fms-an-bar" x="' + x + '" y="' + (topPad + chartH - hA) + '" width="' + barW + '" height="' + Math.max(1, hA) + '" rx="3" fill="var(--fms-an-chart-answered, #4a3c2f)" data-tip="' + esc(tip) + '" style="animation-delay:' + (i * 0.04) + 's"/>';
            }
            // Label
            svg += '<text x="' + (x + barW / 2) + '" y="' + (topPad + chartH + 16) + '" fill="var(--fms-an-label, #9ca3af)" font-size="10" text-anchor="middle" font-family="inherit">' + label + '</text>';
        });
        // Legend
        svg += '<rect x="60" y="' + (topPad + chartH + 28) + '" width="10" height="8" rx="2" fill="var(--fms-an-chart-answered, #4a3c2f)"/>';
        svg += '<text x="74" y="' + (topPad + chartH + 36) + '" fill="var(--fms-an-label, #6b7280)" font-size="10" font-family="inherit">Answered</text>';
        svg += '<rect x="130" y="' + (topPad + chartH + 28) + '" width="10" height="8" rx="2" fill="var(--fms-an-chart-pending, #d4c8bb)"/>';
        svg += '<text x="144" y="' + (topPad + chartH + 36) + '" fill="var(--fms-an-label, #6b7280)" font-size="10" font-family="inherit">Pending</text>';
        svg += '</svg>';
        $el.html(svg);

        // Tooltip events
        $el.on('mouseenter', 'rect[data-tip]', function(e) {
            var rect = this.getBoundingClientRect();
            var parentRect = $el[0].getBoundingClientRect();
            var raw = $(this).attr('data-tip'); var decoded = raw.replace(/&lt;/g,'<').replace(/&gt;/g,'>').replace(/&amp;/g,'&').replace(/&quot;/g,'"'); showTooltip($el, rect.left - parentRect.left + rect.width / 2 - 60, rect.top - parentRect.top - 16, decoded);
        }).on('mouseleave', 'rect[data-tip]', function() {
            hideTooltip($el);
        });
    }

    function renderCatChart(data) {
        var $el = $('#fms-an-cat-chart');
        if (!data || !data.length) {
            $el.html('<div class="fms-an-empty"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>No category data for this period</div>');
            return;
        }
        var maxVal = parseInt(data[0].cnt) || 1;
        var total = 0;
        data.forEach(function(c){ total += parseInt(c.cnt); });

        var html = '';
        data.forEach(function(c, i) {
            var cnt = parseInt(c.cnt);
            var pct = Math.round((cnt / total) * 100);
            var w = Math.round((cnt / maxVal) * 100);
            html += '<div class="fms-an-cat-row" style="animation:fmsBarGrow 0.4s ' + (i * 0.05) + 's both">';
            html += '<span class="fms-an-cat-name" title="' + esc(c.name) + '">' + esc(c.name) + '</span>';
            html += '<div class="fms-an-cat-bar-wrap"><div class="fms-an-cat-bar" style="width:' + w + '%"></div></div>';
            html += '<span class="fms-an-cat-count">' + cnt + ' (' + pct + '%)</span>';
            html += '</div>';
        });
        $el.html(html);
    }

    // Analytics init
    if ($('#fms-an-hero').length) {
        loadAnalytics('30d');
    }
    // Custom dropdown toggle
    $(document).on('click', '#fms-an-range-btn', function(e) {
        e.stopPropagation();
        $('#fms-an-range-wrap').toggleClass('fms-an-dropdown--open');
    });
    $(document).on('click', '.fms-an-dropdown__item', function() {
        var val = $(this).data('value');
        var label = $(this).text();
        $('#fms-an-range-label').text(label);
        $('.fms-an-dropdown__item').removeClass('fms-an-dropdown__item--active');
        $(this).addClass('fms-an-dropdown__item--active');
        $('#fms-an-range-wrap').removeClass('fms-an-dropdown--open');
        loadAnalytics(val);
    });
    $(document).on('click', function() {
        $('#fms-an-range-wrap').removeClass('fms-an-dropdown--open');
    });

    // ---- Multilingual answer editor: language marks (English / Arabic / Urdu) ----
    var FMS_LANG_FORMATS = ['fmslang_en', 'fmslang_ar', 'fmslang_ur'];

    // Register the custom formats + inject the font preview on an editor. Idempotent, and runs
    // AFTER init so it can never interfere with the editor loading its stored content.
    function fmsInitLangEditor(ed) {
        if (!ed || !ed.formatter) return;
        try {
            ed.formatter.register('fmslang_en', { inline: 'span', classes: 'fms-lang-en', attributes: { lang: 'en' } });
            ed.formatter.register('fmslang_ar', { inline: 'span', classes: 'fms-lang-ar', attributes: { lang: 'ar', dir: 'rtl' } });
            ed.formatter.register('fmslang_ur', { inline: 'span', classes: 'fms-lang-ur', attributes: { lang: 'ur', dir: 'rtl' } });
        } catch (e) {}
        try {
            var css = (window.FMS && FMS.editor_font_css) ? FMS.editor_font_css : '';
            var doc = ed.getDoc && ed.getDoc();
            if (css && doc && doc.head && !doc.getElementById('fms-typo-inline')) {
                var st = doc.createElement('style');
                st.id = 'fms-typo-inline';
                st.appendChild(doc.createTextNode(css));
                doc.head.appendChild(st);
            }
        } catch (e) {}
    }

    // Wire existing + future editors, retrying briefly while TinyMCE finishes loading.
    function fmsWireEditors() {
        if (!window.tinymce) return false;
        tinymce.on('AddEditor', function(e) {
            e.editor.on('init', function() { fmsInitLangEditor(e.editor); });
        });
        (tinymce.editors || []).forEach(function(ed) {
            if (ed.initialized) { fmsInitLangEditor(ed); }
            else { ed.on('init', function() { fmsInitLangEditor(ed); }); }
        });
        return true;
    }
    if (!fmsWireEditors()) {
        var fmsTries = 0;
        var fmsTimer = setInterval(function() {
            if (fmsWireEditors() || ++fmsTries > 40) clearInterval(fmsTimer);
        }, 150);
    }

    $(document).on('click', '.fms-lang-btn', function(e) {
        e.preventDefault();
        var lang = String($(this).data('lang') || '');
        var edId = String($(this).data('editor') || '');
        if (!window.tinymce || !edId) return;
        var ed = tinymce.get(edId);
        if (!ed || ed.isHidden()) return; // editor in Text/Code mode — nothing to format
        fmsInitLangEditor(ed); // ensure formats exist even if the init wiring was missed
        ed.focus();
        FMS_LANG_FORMATS.forEach(function(fmt) { ed.formatter.remove(fmt); });
        if (lang === 'en' || lang === 'ar' || lang === 'ur') {
            ed.formatter.apply('fmslang_' + lang);
        }
        ed.nodeChanged();
        ed.undoManager.add();
    });

})(jQuery);
