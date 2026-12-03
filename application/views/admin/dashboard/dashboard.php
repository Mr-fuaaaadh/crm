<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/todos/crm_todo_style'); ?>
<style>
#wrapper.crm-dashboard{background:#f5f7fa}
.crm-dashboard .content{padding-top:24px}
.crm-dashboard .crm-dashboard-heading{margin:0 0 18px;padding-inline-end:170px}
.crm-dashboard .crm-dashboard-heading h1{font-size:24px;font-weight:600;letter-spacing:-.5px;color:#253142;margin:0 0 5px}
.crm-dashboard .crm-dashboard-heading p{font-size:13px;color:#64748b;margin:0}
.crm-dashboard .widget .panel_s{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;margin-bottom:16px}
.crm-dashboard .widget .panel_s>.panel-body{padding:18px}
.crm-dashboard .widget h4{font-size:15px;font-weight:600;color:#253142}
.crm-dashboard .widget .panel-heading{background:#fff;border-color:#e0e5eb;font-weight:600}
.crm-dashboard .widget .btn{border-radius:5px;box-shadow:none}
.crm-dashboard .widget .btn-primary{background:#087f68;border-color:#087f68}
.crm-dashboard .widget .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;padding:9px 10px;white-space:nowrap}
.crm-dashboard .widget .table>tbody>tr>td{font-size:12px;padding:7px 10px;vertical-align:middle;border-color:#e8ecf0}
.crm-dashboard .widget .table>tbody>tr:hover>td{background:#f8fafb}
.crm-dashboard .widget .table .row-options{font-size:10px}
.crm-dashboard .widget .progress-bar-mini{height:5px;border-radius:2px;background:#edf1f4;box-shadow:none}
.crm-dashboard .widget .progress-bar{box-shadow:none}
.crm-dashboard .finance-summary .home-summary{display:flex;flex-wrap:wrap;gap:12px;margin:0}
.crm-dashboard .finance-summary .home-summary>div{float:none;width:auto;flex:1 1 240px;min-width:0;padding:15px;border:1px solid #e0e5eb;border-radius:6px}
.crm-dashboard .finance-summary .home-summary>div>.row{display:grid;grid-template-columns:minmax(0,1fr) minmax(75px,42%);align-items:center;gap:9px 8px;margin:0}
.crm-dashboard .finance-summary .home-summary>div>.row>div{float:none;width:auto;padding:0;min-width:0}
.crm-dashboard .finance-summary .home-summary>div>.row>div:first-child{grid-column:1/-1}
.crm-dashboard .finance-summary .home-summary p{margin:0 0 10px;font-size:14px;color:#253142}
.crm-dashboard .finance-summary .text-stats-wrapper a{margin:0;font-size:12px}
.crm-dashboard .finance-summary .text-stats-wrapper ._total{font-size:14px;font-variant-numeric:tabular-nums}
.crm-dashboard .finance-summary .progress-finance-status{font-size:10px;margin:0}
.crm-dashboard .finance-summary .home-summary .clearfix{display:none}
.crm-dashboard .finance-summary hr{margin:18px 0}
.crm-dashboard .user-data .nav-tabs>li>a{font-size:12px;font-weight:500;padding:10px 12px}
.crm-dashboard .user-data .nav-tabs>li.active>a{color:#087f68;border-bottom-color:#087f68;font-weight:600}
.crm-dashboard .user-data .tab-content{margin-top:16px}
.crm-dashboard .user-data .tab-pane>a.full-width{font-size:12px;color:#087f68;margin-bottom:12px}
.crm-dashboard .widget .activity-feed .feed-item{border-color:#e0e5eb}
.crm-dashboard .widget .activity-feed .date{font-size:11px;color:#64748b}
.crm-dashboard .widget .activity-feed .text{font-size:12px;color:#344256}
.crm-dashboard .widget .fc-event{border-radius:4px;font-size:11px}
.crm-dashboard .widget .fc-toolbar h2{font-size:18px}
.crm-dashboard .widget .fc-button{box-shadow:none;text-shadow:none}
.crm-dashboard .widget .form-control,.crm-dashboard .widget .bootstrap-select>.btn{border-radius:5px;border-color:#d6dfe7}
@media(max-width:767px){.crm-dashboard .crm-dashboard-heading{padding-inline-end:0;margin-top:30px}.crm-dashboard .widget .panel_s>.panel-body{padding:12px}.crm-dashboard .finance-summary .home-summary>div{flex-basis:100%}}
.crm-dashboard .crm-kpi-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:12px;margin:0 0 16px}
.crm-dashboard .crm-kpi-grid>div{width:auto;float:none;padding:0;margin:0}
.crm-dashboard .crm-kpis .top_stats_wrapper{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:16px;box-shadow:none;min-height:114px}
.crm-dashboard .crm-kpi-content{display:flex;flex-direction:column;gap:10px}
.crm-dashboard .crm-kpi-content>div{display:flex;align-items:center;gap:8px;white-space:normal}
.crm-dashboard .crm-kpi-content svg{width:16px;height:16px;margin:0;color:#64748b}
.crm-dashboard .crm-kpi-label{font-size:12px;white-space:normal;color:#475569}
.crm-dashboard .crm-kpi-value{font-size:26px;font-weight:600;font-variant-numeric:tabular-nums;line-height:1.2;color:#253142}
.crm-dashboard .crm-kpi-value small{font-size:13px;font-weight:400;color:#64748b}
.crm-dashboard .crm-kpi-track{margin:12px 0 0}
.crm-dashboard .crm-quick-actions{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:18px}
.crm-dashboard .crm-quick-actions .btn{background:white;color:#344256;border:1px solid #dce3ea;border-radius:5px;font-size:12px;padding:7px 12px}
.crm-dashboard .crm-quick-actions .btn:hover{background:#eaf3ef;color:#087f68}
.crm-dashboard #payment-chart-status{font-size:12px;padding:8px 0;margin:0}
@media(max-width:600px){.crm-dashboard .crm-kpi-grid{grid-template-columns:repeat(2,minmax(0,1fr))}.crm-dashboard .crm-kpis .top_stats_wrapper{padding:12px}.crm-dashboard .crm-kpi-value{font-size:21px}}
.crm-dashboard .crm-kpi-grid:before,.crm-dashboard .crm-kpi-grid:after,.crm-dashboard .finance-summary .home-summary:before,.crm-dashboard .finance-summary .home-summary:after,.crm-dashboard .finance-summary .home-summary>div>.row:before,.crm-dashboard .finance-summary .home-summary>div>.row:after{display:none;content:none}
</style>
<div id="wrapper" class="crm-dashboard">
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
        <div class="crm-dashboard-heading"><h1><?= e($title); ?></h1><p><?= e(get_staff_full_name()); ?> · <?= e(_d(date('Y-m-d'))); ?></p></div>
        <div class="crm-quick-actions" aria-label="<?= e(_l('quick_create')); ?>">
            <?php foreach ($this->app->get_quick_actions_links() as $action) {
                if (isset($action['permission']) && staff_cant('create', $action['permission'])) { continue; }
                if (!empty($action['custom_url']) || !empty($action['href_attributes']) || empty($action['url']) || empty($action['name'])) { continue; }
                ?>
                <a class="btn btn-default" href="<?= e(admin_url($action['url'])); ?>"><i class="fa fa-plus" aria-hidden="true"></i> <?= e($action['name']); ?></a>
            <?php } ?>
        </div>
        <div class="row">
            <?php $this->load->view('admin/includes/alerts'); ?>

            <?php hooks()->do_action('before_start_render_dashboard_content'); ?>

            <div class="clearfix"></div>

            <div class="col-md-12" data-container="top-12">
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