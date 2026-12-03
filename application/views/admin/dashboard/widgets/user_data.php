<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('user_widget'); ?>">
    <style>
.crm-workspace .workspace-heading{display:flex;align-items:center;gap:12px;padding:4px 0 18px}
.crm-workspace .workspace-symbol{display:grid;place-items:center;width:40px;height:40px;border-radius:10px;background:#e6f5ef;color:#087f68;font-size:18px;flex:none}
.crm-workspace .workspace-heading h3{margin:0;font-size:19px;font-weight:700;color:#243140}
.crm-workspace .horizontal-scrollable-tabs{margin:0;background:#f5f7fa;border:1px solid #e5eaf0;border-radius:8px;padding:5px}
.crm-workspace .nav-tabs.nav-tabs-horizontal{border:0}
.crm-workspace .nav-tabs.nav-tabs-horizontal>li>a{border:1px solid transparent!important;border-radius:6px!important;margin:0 3px 0 0;padding:10px 12px;color:#526174;font-size:12px;font-weight:600;white-space:nowrap}
.crm-workspace .nav-tabs.nav-tabs-horizontal>li>a:hover{background:#e9eef4;color:#243140}
.crm-workspace .nav-tabs.nav-tabs-horizontal>li.active>a{background:#fff!important;color:#087f68!important;border-color:#dbe6e2!important;box-shadow:0 1px 3px #142b4010}
.crm-workspace .nav-tabs .menu-icon{margin-inline-end:5px}
.crm-workspace .nav-tabs .badge{background:#e4f4ee;color:#087f68;font-size:10px}
.crm-workspace .tab-content{padding-top:16px}
.crm-workspace .tab-pane>a.full-width{display:inline-flex!important;align-items:center;gap:8px;width:auto!important;float:inline-end;padding:7px 12px;border:1px solid #dfe6eb;border-radius:6px;color:#087f68;background:#fff;font-size:12px;font-weight:600;margin-bottom:14px}
.crm-workspace .tab-pane>a.full-width:after{content:"›";font-size:17px;line-height:1}
.crm-workspace .tab-pane>a.full-width:hover{background:#edf8f4}
.crm-workspace .dataTables_wrapper{clear:both}
.crm-workspace .dataTables_wrapper .form-control{border-color:#dfe6eb;border-radius:6px;min-height:34px}
.crm-workspace .dataTables_wrapper .dt-buttons .btn{border-color:#dfe6eb;border-radius:6px;background:#fff}
.crm-workspace .table>thead>tr>th{background:#f6f8fa!important;color:#475569;font-size:11px;font-weight:700;white-space:normal}
.crm-workspace .table>tbody>tr>td{padding-top:12px;padding-bottom:12px;border-color:#edf0f3;vertical-align:middle}
.crm-workspace .table>tbody>tr:hover>td{background:#f7faf9}
.crm-workspace .table .label{border-radius:5px;font-weight:500}
.crm-workspace .activity-feed .feed-item{padding-bottom:18px}
.crm-workspace .activity-feed .feed-item .text{background:#f6f8fa;border:1px solid #e7edf1;border-radius:8px;padding:12px;overflow-wrap:anywhere}
.crm-workspace a:focus-visible,.crm-workspace button:focus-visible{outline:2px solid #087f68;outline-offset:2px}
@media(max-width:767px){.crm-workspace .workspace-heading h3{font-size:17px}.crm-workspace .nav-tabs.nav-tabs-horizontal>li>a{padding:8px 10px}}
</style>
    <div class="panel_s user-data crm-workspace">
        <div class="panel-body home-activity">
            <div class="widget-dragger"></div>
            <div class="workspace-heading"><span class="workspace-symbol" aria-hidden="true"><i class="fa fa-th-large"></i></span><h3><?= e(_l('user_widget')); ?></h3></div>
            <div class="horizontal-scrollable-tabs panel-full-width-tabs">
                <div class="scroller scroller-left arrow-left"><i class="fa fa-angle-left"></i></div>
                <div class="scroller scroller-right arrow-right"><i class="fa fa-angle-right"></i></div>
                <div class="horizontal-tabs">
                    <ul class="nav nav-tabs nav-tabs-horizontal" role="tablist">
                        <li role="presentation" class="active">
                            <a href="#home_tab_tasks" aria-controls="home_tab_tasks" role="tab" data-toggle="tab">
                                <i class="fa fa-tasks menu-icon"></i> <?php echo _l('home_my_tasks'); ?>
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#home_my_projects" onclick="init_table_staff_projects(true);"
                                aria-controls="home_my_projects" role="tab" data-toggle="tab">
                                <i class="fa-solid fa-chart-gantt menu-icon"></i> <?php echo _l('home_my_projects'); ?>
                            </a>
                        </li>
                        <li role="presentation">
                            <a href="#home_my_reminders"
                                onclick="initDataTable('.table-my-reminders', admin_url + 'misc/my_reminders', undefined, undefined,undefined,[2,'asc']);"
                                aria-controls="home_my_reminders" role="tab" data-toggle="tab">
                                <i class="fa-regular fa-clock menu-icon"></i> <?php echo _l('my_reminders'); ?>
                                <?php
                        $total_reminders = total_rows(
    db_prefix() . 'reminders',
    [
                           'isnotified' => 0,
                           'staff'      => get_staff_user_id(),
                        ]
);
                        if ($total_reminders > 0) {
                            echo '<span class="badge">' . $total_reminders . '</span>';
                        }
                        ?>
                            </a>
                        </li>
                        <?php if ((get_option('access_tickets_to_none_staff_members') == 1 && !is_staff_member()) || is_staff_member()) { ?>
                        <li role="presentation">
                            <a href="#home_tab_tickets" onclick="init_table_tickets(true);"
                                aria-controls="home_tab_tickets" role="tab" data-toggle="tab">
                                <i class="fa-regular fa-life-ring menu-icon"></i> <?php echo _l('home_tickets'); ?>
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (is_staff_member()) { ?>
                        <li role="presentation">
                            <a href="#home_announcements" onclick="init_table_announcements(true);"
                                aria-controls="home_announcements" role="tab" data-toggle="tab">
                                <i class="fa fa-bullhorn menu-icon"></i> <?php echo _l('home_announcements'); ?>
                                <?php if ($total_undismissed_announcements != 0) {
                            echo '<span class="badge">' . $total_undismissed_announcements . '</span>';
                        } ?>
                            </a>
                        </li>
                        <?php } ?>
                        <?php if (is_admin()) { ?>
                        <li role="presentation">
                            <a href="#home_tab_activity" aria-controls="home_tab_activity" role="tab" data-toggle="tab">
                                <i class="fa fa-window-maximize menu-icon"></i>
                                <?php echo _l('home_latest_activity'); ?>
                            </a>
                        </li>
                        <?php } ?>
                        <?php hooks()->do_action('after_user_data_widget_tabs'); ?>
                    </ul>
                </div>
            </div>
            <div class="tab-content tw-mt-5">
                <div role="tabpanel" class="tab-pane active" id="home_tab_tasks">
                    <a href="<?php echo admin_url('tasks/list_tasks'); ?>"
                        class="mbot20 inline-block full-width"><?php echo _l('home_widget_view_all'); ?></a>
                    <div class="clearfix"></div>
                    <div class="_hidden_inputs _filters _tasks_filters">
                        <?php echo form_hidden('my_tasks', true); ?>
                    </div>
                    <?php $this->load->view('admin/tasks/_table'); ?>
                </div>
                <?php if ((get_option('access_tickets_to_none_staff_members') == 1 && !is_staff_member()) || is_staff_member()) { ?>
                <div role="tabpanel" class="tab-pane" id="home_tab_tickets">
                    <a href="<?php echo admin_url('tickets'); ?>"
                        class="mbot20 inline-block full-width"><?php echo _l('home_widget_view_all'); ?></a>
                    <div class="clearfix"></div>
                    <div class="_filters _hidden_inputs hidden tickets_filters">
                        <?php
                           // On home only show on hold, open and in progress
                           echo form_hidden('ticket_status_1', true);
                           echo form_hidden('ticket_status_2', true);
                           echo form_hidden('ticket_status_4', true);
                           ?>
                    </div>
                    <?php echo AdminTicketsTableStructure(); ?>
                </div>
                <?php } ?>
                <div role="tabpanel" class="tab-pane" id="home_my_projects">
                    <a href="<?php echo admin_url('projects'); ?>"
                        class="mbot20 inline-block full-width"><?php echo _l('home_widget_view_all'); ?></a>
                    <div class="clearfix"></div>
                    <?php render_datatable([
                        _l('project_name'),
                        _l('project_start_date'),
                        _l('project_deadline'),
                        _l('project_status'),
                        ], 'staff-projects', [], [
                        'data-last-order-identifier' => 'my-projects',
                        'data-default-order'         => get_table_last_order('my-projects'),
                        ]);
                        ?>
                </div>
                <div role="tabpanel" class="tab-pane" id="home_my_reminders">
                    <a href="<?php echo admin_url('misc/reminders'); ?>" class="mbot20 inline-block full-width">
                        <?php echo _l('home_widget_view_all'); ?>
                    </a>
                    <?php render_datatable([
                        _l('reminder_related'),
                        _l('reminder_description'),
                        _l('reminder_date'),
                        ], 'my-reminders'); ?>
                </div>
                <?php if (is_staff_member()) { ?>
                <div role="tabpanel" class="tab-pane" id="home_announcements">
                    <?php if (is_admin()) { ?>
                    <a href="<?php echo admin_url('announcements'); ?>"
                        class="mbot20 inline-block full-width"><?php echo _l('home_widget_view_all'); ?></a>
                    <div class="clearfix"></div>
                    <?php } ?>
                    <?php render_datatable([_l('announcement_name'), _l('announcement_date_list')], 'announcements'); ?>
                </div>
                <?php } ?>
                <?php if (is_admin()) { ?>
                <div role="tabpanel" class="tab-pane" id="home_tab_activity">
                    <a href="<?php echo admin_url('utilities/activity_log'); ?>"
                        class="mbot20 inline-block full-width"><?php echo _l('home_widget_view_all'); ?></a>
                    <div class="clearfix"></div>
                    <div class="activity-feed">
                        <?php foreach ($activity_log as $log) { ?>
                        <div class="feed-item">
                            <div class="date">
                                <span class="text-has-action" data-toggle="tooltip"
                                    data-title="<?php echo e(_dt($log['date'])); ?>">
                                    <?php echo e(time_ago($log['date'])); ?>
                                </span>
                            </div>
                            <div class="text">
                                <?php echo e($log['staffid']); ?><br />
                                <?php echo e($log['description']); ?>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
                <?php } ?>
                <?php hooks()->do_action('after_user_data_widge_tabs_content'); ?>
            </div>
        </div>
    </div>
</div>