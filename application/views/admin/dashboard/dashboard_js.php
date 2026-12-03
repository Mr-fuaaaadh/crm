<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
var user_dashboard_visibility = <?php echo $user_dashboard_visibility; ?>  || [];
$(function() {
    $("[data-container]").sortable({
        connectWith: "[data-container]",
        helper: 'clone',
        handle: '.widget-dragger',
        tolerance: 'pointer',
        forcePlaceholderSize: true,
        placeholder: 'placeholder-dashboard-widgets',
        start: function(event, ui) {
            $("body,#wrapper").addClass('noscroll');
            $('body').find('[data-container]').css('min-height', '20px');
        },
        stop: function(event, ui) {
            $("body,#wrapper").removeClass('noscroll');
            $('body').find('[data-container]').removeAttr('style');
        },
        update: function(event, ui) {
            if (this === ui.item.parent()[0]) {
                var data = {};
                $.each($("[data-container]"), function() {
                    var cId = $(this).attr('data-container');
                    data[cId] = $(this).sortable('toArray');
                    if (data[cId].length == 0) {
                        data[cId] = 'empty';
                    }
                });
                $.post(admin_url + 'staff/save_dashboard_widgets_order', data, "json");
            }
        }
    });

    // Read more for dashboard todo items
    $('.read-more').readmore({
        collapsedHeight: 150,
        moreLink: "<a href=\"#\"><?php echo _l('read_more'); ?></a>",
        lessLink: "<a href=\"#\"><?php echo _l('show_less'); ?></a>",
    });

    $('body').on('click', '#viewWidgetableArea', function(e) {
        e.preventDefault();

        if (!$(this).hasClass('preview')) {
            $(this).html("<?php echo _l('hide_widgetable_area'); ?>");
            $('[data-container]').append(
                '<div class="placeholder-dashboard-widgets pl-preview"></div>');
        } else {
            $(this).html("<?php echo _l('view_widgetable_area'); ?>");
            $('[data-container]').find('.pl-preview').remove();
        }

        $('[data-container]').toggleClass('preview-widgets');
        $(this).toggleClass('preview');
    });

    var $widgets = $('.widget');
    var widgetsOptionsHTML = '';
    widgetsOptionsHTML += '<div id="dashboard-options">';
    widgetsOptionsHTML +=
        "<div class=\"tw-flex tw-space-x-4 tw-items-center\"><h4 class='tw-font-medium tw-text-neutral-600 tw-text-lg'><i class='fa-regular fa-circle-question' data-toggle='tooltip' data-placement=\"bottom\" data-title=\"<?php echo _l('widgets_visibility_help_text'); ?>\"></i> <?php echo _l('widgets'); ?></h4><a href=\"<?php echo admin_url('staff/reset_dashboard'); ?>\" class=\"tw-text-sm\"><?php echo _l('reset_dashboard'); ?></a>";

    widgetsOptionsHTML +=
        ' <a href=\"#\" id="viewWidgetableArea" class=\"tw-text-sm\"><?php echo _l('view_widgetable_area'); ?></a></div>';

    $.each($widgets, function() {
        var widget = $(this);
        var widgetOptionsHTML = '';
        if (widget.data('name') && widget.html().trim().length > 0) {
            widgetOptionsHTML += '<div class="checkbox">';
            var wID = widget.attr('id');
            wID = wID.split('widget-');
            wID = wID[wID.length - 1];
            var checked = ' ';
            var db_result = $.grep(user_dashboard_visibility, function(e) {
                return e.id == wID;
            });
            if (db_result.length >= 0) {
                // no options saved or really visible
                if (typeof(db_result[0]) == 'undefined' || db_result[0]['visible'] == 1) {
                    checked = ' checked ';
                }
            }
            widgetOptionsHTML += '<input type="checkbox" class="widget-visibility" value="' + wID +
                '"' + checked + 'id="widget_option_' + wID + '" name="dashboard_widgets[' + wID + ']">';
            widgetOptionsHTML += '<label for="widget_option_' + wID + '">' + widget.data('name') +
                '</label>';
            widgetOptionsHTML += '</div>';
        }
        widgetsOptionsHTML += widgetOptionsHTML;
    });

    $('.screen-options-area').append(widgetsOptionsHTML);
    $('body').find('#dashboard-options input.widget-visibility').on('change', function() {
        if ($(this).prop('checked') == false) {
            $('#widget-' + $(this).val()).addClass('hide');
        } else {
            $('#widget-' + $(this).val()).removeClass('hide');
        }

        var data = {};
        var options = $('#dashboard-options input[type="checkbox"]').map(function() {
            return {
                id: this.value,
                visible: this.checked ? 1 : 0
            };
        }).get();

        data.widgets = options;
        /*
                if (typeof(csrfData) !== 'undefined') {
                    data[csrfData['token_name']] = csrfData['hash'];
                }
        */
        $.post(admin_url + 'staff/save_dashboard_widgets_visibility', data).fail(function(data) {
            // Demo usage, prevent multiple alerts
            if ($('body').find('.float-alert').length == 0) {
                alert_float('danger', data.responseText);
            }
        });
    });

    // Defer status chart construction until the associated widget is visible.
    var dashboardCharts = [
        {id: 'tickets-awaiting-reply-by-department', data: <?php echo $tickets_awaiting_reply_by_department; ?>, redirect: false, fixed: false},
        {id: 'tickets-awaiting-reply-by-status', data: <?php echo $tickets_reply_by_status; ?>, redirect: true, fixed: false},
        {id: 'leads_status_stats', data: <?php echo $leads_status_stats; ?>, redirect: true, fixed: true},
        {id: 'projects_status_stats', data: <?php echo $projects_status_stats; ?>, redirect: true, fixed: true}
    ];
    dashboardCharts.forEach(function(config) {
        var element = document.getElementById(config.id);
        if (!element) return;
        var chart = null, observer = null;
        function renderChart() {
            if (chart || !$(element).is(':visible')) return;
            var options = {};
            if (config.fixed) options.maintainAspectRatio = false;
            if (config.redirect) options.onClick = function(evt) { onChartClickRedirect(evt, this); };
            chart = new Chart($(element), {type: 'doughnut', data: config.data, options: options});
            if (observer) observer.disconnect();
        }
        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) { if (entry.isIntersecting) renderChart(); });
            }, {rootMargin: '120px'});
        }
        function schedule() {
            if (!$(element).is(':visible')) return;
            if (chart) { chart.resize(); return; }
            if (observer) observer.observe(element);
            else renderChart();
        }
        schedule();
        $('#dashboard-options').on('change', 'input.widget-visibility', schedule);
    });

    if ($(window).width() < 500) {
        // Fix for small devices weekly payment statistics
        $('#payment-statistics').attr('height', '250');
    }

    fix_user_data_widget_tabs();
    $(window).on('resize', function() {
        $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').removeAttr('style');
        fix_user_data_widget_tabs();
    });
    // Request payment records only when the widget is visible.
    var canvas = document.getElementById('payment-statistics');
    if (canvas) {
        var observer = null;
        function schedulePayments() {
            if (!$(canvas).is(':visible')) return;
            if (observer) observer.observe(canvas);
            else loadPaymentChart(false);
        }
        if ('IntersectionObserver' in window) {
            observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting && $(canvas).is(':visible')) {
                        observer.unobserve(canvas);
                        loadPaymentChart(false);
                    }
                });
            }, {rootMargin: '120px'});
        }
        schedulePayments();
        $('#dashboard-options').on('change', 'input.widget-visibility', function() {
            if (!$(canvas).is(':visible')) {
                if (paymentRequest) {
                    ++paymentRequestVersion;
                    paymentRequest.abort();
                    paymentRequest = null;
                    paymentPendingKey = null;
                    $(canvas).attr('aria-busy', 'false');
                }
                return;
            }
            if (paymentChart) paymentChart.resize();
            schedulePayments();
        });
        $('#payments select[name="currency"]').on('change', function() { loadPaymentChart(true); });
        $('#payment-chart-retry').on('click', function() { loadPaymentChart(true); });
    }

});

function fix_user_data_widget_tabs() {
    if ((app.browser != 'firefox' &&
            isRTL == 'false' && is_mobile()) || (app.browser == 'firefox' &&
            isRTL == 'false' && is_mobile())) {
        $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').css('margin-bottom', '26px');
    }
}

var paymentChart = null;
var paymentRequest = null;
var paymentLoadedKey = null;
var paymentPendingKey = null;
var paymentRequestVersion = 0;
function loadPaymentChart(force) {
    var canvas = $('#payment-statistics');
    if (!canvas.length || !canvas.is(':visible')) return;
    var mode = $('#Payment-chart-name').data('active-chart') === 'monthly' ? 'monthly' : 'weekly';
    var currency = $('#payments select[name="currency"]').val() || 'undefined';
    var key = mode + ':' + currency;
    if (!force && key === paymentPendingKey) return;
    if (!force && key === paymentLoadedKey && !paymentRequest) return;
    var version = ++paymentRequestVersion;
    if (paymentRequest) paymentRequest.abort();
    paymentPendingKey = key;
    $('#payment-chart-status').removeClass('hide').text('Loading payment records…');
    $('#payment-chart-retry').addClass('hide');
    canvas.attr('aria-busy', 'true');
    paymentRequest = $.getJSON(admin_url + 'dashboard/' + mode + '_payments_statistics/' + encodeURIComponent(currency))
        .done(function(data) {
            if (version !== paymentRequestVersion) return;
            if (!data || !Array.isArray(data.labels) || !Array.isArray(data.datasets)) {
                $('#payment-chart-status').text('Unable to load payment records.');
                $('#payment-chart-retry').removeClass('hide');
                return;
            }
            if (paymentChart) paymentChart.destroy();
            paymentChart = new Chart(canvas, {
                type: 'bar', data: data,
                options: {responsive: true, scales: {yAxes: [{ticks: {beginAtZero: true}}]}}
            });
            paymentLoadedKey = key;
            $('#payment-chart-status').addClass('hide');
        })
        .fail(function(xhr, status) {
            if (version !== paymentRequestVersion || status === 'abort') return;
            $('#payment-chart-status').text('Unable to load payment records.');
            $('#payment-chart-retry').removeClass('hide');
        })
        .always(function() {
            if (version !== paymentRequestVersion) return;
            paymentPendingKey = null;
            paymentRequest = null;
            canvas.attr('aria-busy', 'false');
        });
}
function init_weekly_payment_statistics() {
    $('#Payment-chart-name').data('active-chart', 'weekly');
    loadPaymentChart(true);
}
function init_monthly_payment_statistics() {
    $('#Payment-chart-name').data('active-chart', 'monthly');
    loadPaymentChart(true);
}
function update_payment_statistics(el) {
    var type = $(el).data('type');
    if (type !== 'weekly' && type !== 'monthly') return;
    $('#Payment-chart-name').data('active-chart', type).text($(el).text());
    loadPaymentChart(false);
}

function update_tickets_report_table(el) {
    var $el = $(el);
    var type = $el.data('type')
    $('#tickets-report-mode-name').text($el.text())

    $('#tickets-report-table-wrapper').load(admin_url + 'dashboard/ticket_widget/' + type, function(data) {
        $('.table-ticket-reports').dataTable().fnDestroy()
        initDataTableInline('.table-ticket-reports')
    });
    return false
}
</script>
