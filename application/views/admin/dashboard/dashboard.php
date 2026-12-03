<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
#wrapper.crm-dashboard-shell {background:#eef2f8;min-height:100vh}
#wrapper.crm-dashboard-shell .content {padding-top:28px}
.crm-dashboard-shell .crm-hero {margin:0 0 24px;padding:25px 28px;border-radius:18px;background:linear-gradient(115deg,#142849,#244c83);color:#fff;display:flex;align-items:center;justify-content:space-between;gap:16px}
.crm-dashboard-shell .crm-hero h1 {font-size:28px;font-weight:700;margin:5px 0;color:#fff}
.crm-dashboard-shell .crm-hero p {margin:0;color:#dce7f7}
.crm-dashboard-shell .crm-hero small {color:#b9cdec;letter-spacing:1.5px;font-weight:600}
.crm-dashboard-shell .crm-hero-date {white-space:nowrap;color:#fff;font-size:14px}
.crm-dashboard-shell .crm-dashboard-grid {display:grid;grid-template-columns:repeat(12,minmax(0,1fr));gap:18px;align-items:start;margin:0}
.crm-dashboard-shell .crm-dashboard-grid:before,.crm-dashboard-shell .crm-dashboard-grid:after {display:none}
.crm-dashboard-shell .crm-dashboard-grid > [data-container] {float:none;width:auto;min-width:0;padding:0;margin:0;grid-column:span 12}
.crm-dashboard-shell .crm-dashboard-grid > [data-container="middle-left-6"],.crm-dashboard-shell .crm-dashboard-grid > [data-container="middle-right-6"] {grid-column:span 6}
.crm-dashboard-shell .crm-dashboard-grid > [data-container="left-8"] {grid-column:span 8}
.crm-dashboard-shell .crm-dashboard-grid > [data-container="right-4"],.crm-dashboard-shell .crm-dashboard-grid > [data-container^="bottom-"] {grid-column:span 4}
.crm-dashboard-shell .crm-dashboard-grid > .clearfix {display:none}
.crm-dashboard-shell .crm-dashboard-grid > :not([data-container]):not(.clearfix) {grid-column:1/-1;min-width:0}
.crm-dashboard-shell .widget {min-width:0}
.crm-dashboard-shell .widget .panel_s {background:#fff;border:1px solid #dfe7f1;border-radius:16px;box-shadow:0 4px 16px rgba(26,46,78,.06);margin-bottom:18px}
.crm-dashboard-shell .widget .panel_s > .panel-body {padding:18px;border-radius:16px}
.crm-dashboard-shell .widget .panel_s > .panel-heading {background:#fff;border-bottom:1px solid #e8eef6;border-radius:16px 16px 0 0;padding:15px 18px;font-weight:600}
.crm-dashboard-shell .widget .top_stats_wrapper {background:#fff;border:1px solid #dfe7f1;border-radius:16px;padding:18px;min-height:132px;box-shadow:0 4px 16px rgba(26,46,78,.06);margin-bottom:12px}
.crm-dashboard-shell .top_stats_wrapper > .tw-flex {display:flex;flex-direction:column;align-items:flex-start;gap:10px}
.crm-dashboard-shell .top_stats_wrapper .tw-truncate {white-space:normal;overflow:visible;text-overflow:clip;font-size:13px;line-height:1.4}
.crm-dashboard-shell .top_stats_wrapper > .tw-flex > .tw-font-semibold {font-size:25px;color:#18365c;font-weight:700}
.crm-dashboard-shell .top_stats_wrapper svg {flex-shrink:0;color:#3269b5}
.crm-dashboard-shell .widget .progress {height:7px;border-radius:8px;background:#e9eff7;box-shadow:none}
.crm-dashboard-shell .widget .progress-bar {border-radius:8px;box-shadow:none}
.crm-dashboard-shell .finance-summary .home-summary > div > .row {margin:0;padding:12px;background:#f7f9fc;border:1px solid #e6edf6;border-radius:12px}
.crm-dashboard-shell .finance-summary .text-stats-wrapper a {margin-bottom:3px}
.crm-dashboard-shell .finance-summary .progress-finance-status {margin-bottom:9px;font-size:11px}
.crm-dashboard-shell .widget .table > thead > tr > th {background:#f2f6fb;color:#475569;font-size:12px;font-weight:600;border-bottom:1px solid #e2e8f0}
.crm-dashboard-shell .widget .table > tbody > tr > td {border-color:#edf2f7;vertical-align:middle}
.crm-dashboard-shell .widget .btn,.crm-dashboard-shell .widget .form-control {border-radius:8px}
.crm-dashboard-shell .widget canvas {max-width:100%}
@media(max-width:1199px){.crm-dashboard-shell .crm-dashboard-grid > [data-container^="bottom-"] {grid-column:span 6}}
@media(max-width:991px){.crm-dashboard-shell .crm-dashboard-grid > [data-container] {grid-column:1/-1!important}.crm-dashboard-shell .crm-hero {flex-wrap:wrap}}
@media(max-width:767px){.crm-dashboard-shell .crm-hero {padding:18px}.crm-dashboard-shell .crm-hero h1 {font-size:23px}.crm-dashboard-shell .widget .panel_s > .panel-body {padding:12px}}

/* Compact ERP-inspired dashboard; no widget IDs or persistence changes. */
#wrapper.crm-dashboard-shell {background:#f6f8fa}
#wrapper.crm-dashboard-shell .content {padding-top:20px}
.crm-dashboard-shell .crm-hero {background:transparent;color:#243140;border-radius:0;padding:8px 0;margin:0 0 18px}
.crm-dashboard-shell .crm-hero h1 {color:#243140;font-size:24px;margin:0;font-weight:700}
.crm-dashboard-shell .crm-hero-date {color:#52606d;background:#fff;border:1px solid #e3e7eb;border-radius:6px;padding:8px 12px}
.crm-dashboard-shell .crm-dashboard-grid {gap:14px}
.crm-dashboard-shell .widget .panel_s,.crm-dashboard-shell .widget .top_stats_wrapper {border:1px solid #e4e8ec;border-radius:7px;box-shadow:none;margin-bottom:14px}
.crm-dashboard-shell .widget .panel_s > .panel-body {padding:16px;border-radius:7px}
.crm-dashboard-shell .widget .panel_s > .panel-heading {border-radius:7px 7px 0 0;padding:14px 16px;color:#243140}
.crm-dashboard-shell .widget h4 {font-weight:650;color:#243140}
.crm-dashboard-shell .widget .top_stats_wrapper {position:relative;min-height:108px;padding:14px 16px;--kpi:#087f68;--kpi-bg:#e6f5ef}
.crm-dashboard-shell .quick-stats-invoices .top_stats_wrapper {--kpi:#d65c13;--kpi-bg:#fff0e5}
.crm-dashboard-shell .quick-stats-projects .top_stats_wrapper {--kpi:#1687b5;--kpi-bg:#e8f5fb}
.crm-dashboard-shell .quick-stats-tasks .top_stats_wrapper {--kpi:#773ca3;--kpi-bg:#f3eafa}
.crm-dashboard-shell .top_stats_wrapper > .tw-flex {gap:4px;padding-inline-end:44px;margin-top:0}
.crm-dashboard-shell .top_stats_wrapper svg {position:absolute;inset-inline-end:14px;top:14px;width:36px;height:36px;padding:8px;border-radius:7px;background:var(--kpi-bg);color:var(--kpi);margin:0}
.crm-dashboard-shell .top_stats_wrapper > .tw-flex > .tw-font-semibold {font-size:25px;color:#243140}
.crm-dashboard-shell .top_stats_wrapper .progress {margin-top:12px;height:5px}
.crm-dashboard-shell .finance-summary .home-summary > div > .row {background:#fff;border:1px solid #edf0f2;border-radius:6px}
.crm-dashboard-shell .widget .table > thead > tr > th {background:#fff;color:#344250}
.crm-dashboard-shell .widget .table > tbody > tr > td {padding-top:10px;padding-bottom:10px}
.crm-dashboard-shell .widget .btn,.crm-dashboard-shell .widget .form-control {border-radius:5px}
.crm-dashboard-shell .widget .panel-body:has(#projects_status_stats),.crm-dashboard-shell .widget .panel-body:has(#leads_status_stats) {min-width:0}
.crm-dashboard-shell #projects_status_stats,.crm-dashboard-shell #leads_status_stats {max-height:260px}
.crm-dashboard-shell #tickets-awaiting-reply-by-status,.crm-dashboard-shell #tickets-awaiting-reply-by-department {max-height:220px}
.crm-dashboard-shell #payment-statistics {max-height:320px}
</style>
<div id="wrapper" class="crm-dashboard-shell">
    <div class="screen-options-area"></div>
    <div class="screen-options-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="tw-w-5 tw-h-5 ltr:tw-mr-1 rtl:tw-ml-1">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>

        <?= _l('dashboard_options'); ?>
    </div>
    <div class="content">
        <header class="crm-hero"><div><h1><?= e(_l('dashboard_string')); ?></h1></div><div class="crm-hero-date"><i class="fa fa-calendar" aria-hidden="true"></i> <?= e(_d(date('Y-m-d'))); ?></div></header>
        <div class="row crm-dashboard-grid">
            <?php $this->load->view('admin/includes/alerts'); ?>

            <?php hooks()->do_action('before_start_render_dashboard_content'); ?>

            <div class="clearfix"></div>

            <div class="col-md-12 mtop20" data-container="top-12">
                <?php render_dashboard_widgets('top-12'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard_top_container'); ?>

            <div class="col-md-6" data-container="middle-left-6">
                <?php render_dashboard_widgets('middle-left-6'); ?>
            </div>
            <div class="col-md-6" data-container="middle-right-6">
                <?php render_dashboard_widgets('middle-right-6'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard_half_container'); ?>

            <div class="col-md-8" data-container="left-8">
                <?php render_dashboard_widgets('left-8'); ?>
            </div>
            <div class="col-md-4" data-container="right-4">
                <?php render_dashboard_widgets('right-4'); ?>
            </div>

            <div class="clearfix"></div>

            <div class="col-md-4" data-container="bottom-left-4">
                <?php render_dashboard_widgets('bottom-left-4'); ?>
            </div>
            <div class="col-md-4" data-container="bottom-middle-4">
                <?php render_dashboard_widgets('bottom-middle-4'); ?>
            </div>
            <div class="col-md-4" data-container="bottom-right-4">
                <?php render_dashboard_widgets('bottom-right-4'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard'); ?>
        </div>
    </div>
</div>
<script>
    app.calendarIDs = '<?= json_encode($google_ids_calendars); ?>';
</script>
<?php init_tail(); ?>
<?php $this->load->view('admin/utilities/calendar_template'); ?>
<?php $this->load->view('admin/dashboard/dashboard_js'); ?>
</body>

</html>