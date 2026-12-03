<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
#wrapper.crm-clients{background:#f5f7fa;min-height:100vh}
.crm-clients .content{padding-top:24px}
.crm-clients .panel_s{border:1px solid #e0e6ed;border-radius:10px;box-shadow:0 2px 6px rgba(30,41,59,.035);background:#fff}
.crm-clients .panel_s>.panel-body{padding:22px}
.crm-clients .crm-client-summary{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px}
.crm-clients .crm-client-summary>div{position:relative;display:flex;flex-direction:column;align-items:flex-start;justify-content:center;gap:5px;padding:13px 14px;min-height:105px;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none;background:#fff;font-weight:400}
.crm-clients .crm-client-summary>div>.tw-font-semibold{font-size:24px;line-height:1.15;font-weight:600;letter-spacing:-.6px;color:#253142;font-variant-numeric:tabular-nums;margin:0}
.crm-clients .crm-client-summary>div>span:not(.tw-font-semibold){order:-1;font-size:11px;line-height:1.4;color:#64748b!important;white-space:normal;overflow:visible;font-weight:500}
.crm-clients .crm-client-mini-chart{width:100%;height:5px;background:#edf1f4;border-radius:2px;overflow:hidden;margin-top:7px}
.crm-clients .crm-client-mini-chart>i{display:block;height:100%;background:#8296a7;border-radius:2px}
.crm-clients .crm-client-summary>div:nth-child(2) .crm-client-mini-chart>i,.crm-clients .crm-client-summary>div:nth-child(4) .crm-client-mini-chart>i{background:#5b9b87}
@media(max-width:1200px){.crm-clients .crm-client-summary{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:600px){.crm-clients .crm-client-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
.crm-clients .crm-client-toolbar{background:#fff;border:1px solid #e0e6ed;border-radius:9px;padding:12px;flex-wrap:wrap;row-gap:8px}
.crm-clients .btn,#contact.crm-client-contact .btn{border-radius:6px;font-weight:600}
.crm-clients .btn-primary,#contact.crm-client-contact .btn-primary{background:#087f68;border-color:#087f68;color:#fff}
.crm-clients .btn-primary:hover,#contact.crm-client-contact .btn-primary:hover{background:#066653;border-color:#066653}
.crm-clients .table>thead>tr>th{background:#f1f5f9;color:#475569;font-size:12px;font-weight:650;border-bottom:1px solid #dce4eb;padding:12px 10px}
.crm-clients .table>tbody>tr>td{padding:13px 10px;vertical-align:middle;border-color:#edf0f4}
.crm-clients .table>tbody>tr:hover>td{background:#f5faf8}
.crm-clients .table .row-options{font-size:11px}
.crm-clients .dataTables_wrapper .dataTables_filter input{border:1px solid #dce4eb;border-radius:7px;padding:8px 12px}
.crm-clients .dataTables_wrapper .dt-buttons .btn{background:#fff;border-color:#dce4eb}
.crm-clients .customer-tabs{background:#fff;border:1px solid #e0e6ed;border-radius:9px;padding:8px}
.crm-clients .customer-tabs a{padding:11px 12px;border-radius:6px}
.crm-clients .customer-tabs a[aria-current="page"]{background:#e5f4ef;color:#087f68}
.crm-clients .customer-tabs a[aria-current="page"] i{color:#087f68}
.crm-clients .customer-profile-tabs>li>a{font-weight:600;padding:12px 15px}
.crm-clients .customer-profile-tabs>li.active>a{color:#087f68;border-bottom-color:#087f68}
.crm-clients .form-group,#contact.crm-client-contact .form-group{margin-bottom:18px}
.crm-clients .form-group label,#contact.crm-client-contact .form-group label{font-weight:600;color:#344256;font-size:12px;margin-bottom:7px}
.crm-clients .form-control,#contact.crm-client-contact .form-control,.crm-clients .bootstrap-select>.btn,#contact.crm-client-contact .bootstrap-select>.btn{border-color:#d6dfe7;border-radius:6px;box-shadow:none;min-height:39px}
.crm-clients .form-control:focus,#contact.crm-client-contact .form-control:focus{border-color:#087f68;box-shadow:0 0 0 2px #087f6820}
.crm-clients .client-form .crm-profile-fields{width:100%;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));column-gap:20px}
.crm-clients .client-form .crm-profile-fields>.row,.crm-clients .client-form .crm-profile-fields>hr,.crm-clients .client-form .crm-profile-fields>#company_exists_info,.crm-clients .client-form .crm-profile-fields>.form-group:has(textarea){grid-column:1/-1}
.crm-clients .client-form .crm-profile-fields>hr{width:100%}
.crm-clients .customer-profile-group-heading{font-size:18px;font-weight:700;color:#243140}
#contact.crm-client-contact .modal-content{border-radius:12px;border:1px solid #dce4eb}
#contact.crm-client-contact .modal-header,#contact.crm-client-contact .modal-footer{background:#f6f8fa;padding:18px 22px}
#contact.crm-client-contact .modal-body{padding:22px}
@media(min-width:992px){#contact.crm-client-contact .modal-dialog{width:760px}}
@media(max-width:767px){.crm-clients .panel_s>.panel-body{padding:14px}.crm-clients .client-form .crm-profile-fields{grid-template-columns:minmax(0,1fr)}}
.crm-clients .table-clients>thead>tr>th{padding:8px 7px;font-size:11px;white-space:nowrap}
.crm-clients .table-clients>tbody>tr>td{padding:5px 7px;font-size:12px;line-height:1.4;white-space:nowrap}
.crm-clients .table-clients .row-options{font-size:10px;line-height:1.3;margin-top:2px}
.crm-clients .table-clients .checkbox{margin:0}
.crm-clients .table-clients .customer-group-list{font-size:10px}
.crm-clients .table-clients .onoffswitch{margin-bottom:0}
.crm-clients .table-clients{width:100%!important}
.crm-clients .dataTables_wrapper .table-responsive{overflow-x:auto}
.crm-clients .crm-client-heading{display:flex;align-items:baseline;justify-content:space-between;gap:12px}
.crm-clients .crm-client-heading h4{font-size:23px;letter-spacing:-.5px;font-weight:650;color:#253142}
.crm-clients .crm-client-heading>a{font-size:12px;font-weight:500;color:#526477}
.crm-clients .crm-client-toolbar{border:0;background:transparent;padding:0;box-shadow:none}
.crm-clients .panel_s{box-shadow:none;border-radius:7px}
</style>
<div id="wrapper" class="crm-clients">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <?php if (staff_can('view', 'customers') || have_assigned_customers()) {
                    $where_summary = '';
                    if (staff_cant('view', 'customers')) {
                        $where_summary = ' AND userid IN (SELECT customer_id FROM ' . db_prefix() . 'customer_admins WHERE staff_id=' . get_staff_user_id() . ')';
                    } ?>
                <div class="tw-mb-4">
                    <div class="crm-client-heading tw-mb-3">
                        <h4 class="tw-my-0 tw-font-bold tw-text-xl">
                            <?= _l('clients'); ?>
                        </h4>
                        <a
                            href="<?= admin_url('clients/all_contacts'); ?>">
                            <?= _l('customer_contacts'); ?>
                            &rarr;
                        </a>
                    </div>

                    <div class="crm-client-summary">
                        <div
                            class="tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-flex tw-items-center tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'clients', ($where_summary != '' ? substr($where_summary, 5) : '')); ?>
                            </span>
                            <span
                                class="text-dark tw-truncate sm:tw-text-clip"><?= _l('customers_summary_total'); ?></span>
                        </div>
                        <div
                            class="tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-flex tw-items-center tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'clients', 'active=1' . $where_summary); ?></span>
                            <span
                                class="text-success tw-truncate sm:tw-text-clip"><?= _l('active_customers'); ?></span>
                        </div>
                        <div
                            class="tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-flex tw-items-center tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'clients', 'active=0' . $where_summary); ?></span>
                            <span
                                class="text-danger tw-truncate sm:tw-text-clip"><?= _l('inactive_active_customers'); ?></span>
                        </div>
                        <div
                            class="tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-flex tw-items-center tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'contacts', 'active=1' . $where_summary); ?>
                            </span>
                            <span
                                class="text-info tw-truncate sm:tw-text-clip"><?= _l('customers_summary_active'); ?></span>
                        </div>
                        <div
                            class="tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-flex tw-items-center tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'contacts', 'active=0' . $where_summary); ?>
                            </span>
                            <span
                                class="text-danger tw-truncate sm:tw-text-clip"><?= _l('customers_summary_inactive'); ?></span>
                        </div>
                        <div
                            class="tw-flex tw-items-center tw-font-medium tw-border-neutral-300/80 tw-shadow-sm tw-text-sm tw-border tw-border-solid tw-rounded-lg tw-px-4 tw-py-3 text-sm tw-flex-1 tw-bg-white">
                            <span class="tw-font-semibold tw-mr-1 rtl:tw-ml-1">
                                <?= total_rows(db_prefix() . 'contacts', 'last_login LIKE "' . date('Y-m-d') . '%"' . $where_summary); ?>
                            </span>
                            <span class="text-muted tw-truncate" data-toggle="tooltip"
                                data-title="<?= _l('customers_summary_logged_in_today'); ?>">
                                <?php
                                          $contactsTemplate = '';
                    if (count($contacts_logged_in_today) > 0) {
                        foreach ($contacts_logged_in_today as $contact) {
                            $url          = admin_url('clients/client/' . $contact['userid'] . '?contactid=' . $contact['id']);
                            $fullName     = e($contact['firstname'] . ' ' . $contact['lastname']);
                            $dateLoggedIn = e(_dt($contact['last_login']));
                            $html         = "<a href='{$url}' target='_blank'>{$fullName}</a><br /><small>{$dateLoggedIn}</small><br />";
                            $contactsTemplate .= html_escape('<p class="mbot5">' . $html . '</p>');
                        } ?>
                                <?php } ?>
                                <span<?php if ($contactsTemplate != '') { ?>
                                    class="pointer text-has-action"
                                    data-toggle="popover"
                                    data-title="<?= _l('customers_summary_logged_in_today'); ?>"
                                    data-html="true"
                                    data-content="<?= $contactsTemplate; ?>"
                                    data-placement="bottom"
                                    <?php } ?>>
                                    <?= _l('customers_summary_logged_in_today'); ?>
                            </span>
                            </span>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <div class="crm-client-toolbar tw-flex tw-justify-between tw-items-center tw-gap-x-6">
                    <div class="tw-flex tw-justify-between tw-items-center tw-gap-x-1">
                        <?php if (staff_can('create', 'customers')) { ?>
                        <a href="<?= admin_url('clients/client'); ?>"
                            class="btn btn-primary">
                            <i class="fa-regular fa-plus tw-mr-1"></i>
                            <?= _l('new_client'); ?>
                        </a>
                        <?php } ?>
                        <?php if (staff_can('create', 'customers')) { ?>
                        <a href="<?= admin_url('clients/import'); ?>"
                            class="hidden-xs btn btn-default">
                            <i class="fa-solid fa-upload tw-mr-1"></i>
                            <?= _l('import_customers'); ?>
                        </a>
                        <?php } ?>
                    </div>
                    <div id="vueApp" class="tw-inline">
                        <app-filters id="<?= $table->id(); ?>"
                            view="<?= $table->viewName(); ?>"
                            :saved-filters="<?= $table->filtersJs(); ?>"
                            :available-rules="<?= $table->rulesJs(); ?>">
                        </app-filters>
                    </div>
                </div>
                <div class="panel_s tw-mt-2">
                    <div class="panel-body">
                        <a href="#" data-toggle="modal" data-target="#customers_bulk_action"
                            class="bulk-actions-btn table-btn hide"
                            data-table=".table-clients"><?= _l('bulk_actions'); ?></a>
                        <div class="modal fade bulk_actions" id="customers_bulk_action" tabindex="-1" role="dialog">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                        <h4 class="modal-title">
                                            <?= _l('bulk_actions'); ?>
                                        </h4>
                                    </div>
                                    <div class="modal-body">
                                        <?php if (staff_can('delete', 'customers')) { ?>
                                        <div class="checkbox checkbox-danger">
                                            <input type="checkbox" name="mass_delete" id="mass_delete">
                                            <label
                                                for="mass_delete"><?= _l('mass_delete'); ?></label>
                                        </div>
                                        <hr class="mass_delete_separator" />
                                        <?php } ?>
                                        <div id="bulk_change">
                                            <?= render_select('move_to_groups_customers_bulk[]', $groups, ['id', 'name'], 'customer_groups', '', ['multiple' => true], [], '', '', false); ?>
                                            <p class="text-danger">
                                                <?= _l('bulk_action_customers_groups_warning'); ?>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-default"
                                            data-dismiss="modal"><?= _l('close'); ?></button>
                                        <a href="#" class="btn btn-primary"
                                            onclick="customers_bulk_action(this); return false;"><?= _l('confirm'); ?></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php
                         $table_data = [];
$_table_data                         = [
    '<span class="hide"> - </span><div class="checkbox mass_select_all_wrap"><input type="checkbox" id="mass_select_all" data-to-table="clients"><label></label></div>',
    [
        'name'     => _l('the_number_sign'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number'],
    ],
    [
        'name'     => _l('clients_list_company'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-company'],
    ],
    [
        'name'     => _l('contact_primary'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-primary-contact'],
    ],
    [
        'name'     => _l('company_primary_email'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-primary-contact-email'],
    ],
    [
        'name'     => _l('clients_list_phone'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-phone'],
    ],
    [
        'name'     => _l('customer_active'),
        'th_attrs' => ['class' => 'text-center toggleable', 'id' => 'th-active'],
    ],
    [
        'name'     => _l('customer_groups'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-groups'],
    ],
    [
        'name'     => _l('date_created'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-date-created'],
    ],
    [
        'name' => _l('clients_city'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-city'],
    ],
    [
        'name' => _l('clients_state'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-state'],
    ],
    [
        'name' => _l('clients_zip'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-zip'],
    ],
    [
        'name' => _l('client_website'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-website'],
    ],
];

foreach ($_table_data as $_t) {
    array_push($table_data, $_t);
}

$custom_fields = get_custom_fields('customers', ['show_on_table' => 1]);

foreach ($custom_fields as $field) {
    array_push($table_data, [
        'name'     => $field['name'],
        'th_attrs' => ['data-type' => $field['type'], 'data-custom-field' => 1],
    ]);
}
$table_data = hooks()->apply_filters('customers_table_columns', $table_data);
?>
                        <div class="panel-table-full">
                            <?php
           render_datatable($table_data, 'clients', ['number-index-2'], [
               'data-last-order-identifier' => 'customers-compact-v2',
               'data-default-order'         => get_table_last_order('customers-compact-v2'),
               'id'                         => 'clients',
           ]);
?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function() {
        var cards = $('.crm-client-summary').children('div');
        var counts = cards.map(function() {
            return Number($(this).children('.tw-font-semibold').text().trim().replace(/,/g, '')) || 0;
        }).get();
        var denominators = [counts[0], counts[0], counts[0], counts[3] + counts[4], counts[3] + counts[4], counts[3] + counts[4]];
        cards.each(function(i) {
            var ratio = denominators[i] > 0 ? Math.max(0, Math.min(100, counts[i] / denominators[i] * 100)) : 0;
            var chart = $('<div class="crm-client-mini-chart" role="img"></div>').attr('aria-label', ratio.toFixed(1) + '%').attr('title', ratio.toFixed(1) + '%');
            chart.append($('<i></i>').css('width', ratio + '%'));
            $(this).append(chart);
        });
        var tAPI = initDataTable('.table-clients', admin_url + 'clients/table', [0], [0], {},
            <?= hooks()->apply_filters('customers_table_default_order', json_encode([2, 'asc'])); ?>
        );
    });

    function customers_bulk_action(event) {
        var r = confirm(app.lang.confirm_action_prompt);
        if (r == false) {
            return false;
        } else {
            var mass_delete = $('#mass_delete').prop('checked');
            var ids = [];
            var data = {};
            if (mass_delete == false || typeof(mass_delete) == 'undefined') {
                data.groups = $('select[name="move_to_groups_customers_bulk[]"]').selectpicker('val');
                if (data.groups.length == 0) {
                    data.groups = 'remove_all';
                }
            } else {
                data.mass_delete = true;
            }
            var rows = $('.table-clients').find('tbody tr');
            $.each(rows, function() {
                var checkbox = $($(this).find('td').eq(0)).find('input');
                if (checkbox.prop('checked') == true) {
                    ids.push(checkbox.val());
                }
            });
            data.ids = ids;
            $(event).addClass('disabled');
            setTimeout(function() {
                $.post(admin_url + 'clients/bulk_action', data).done(function() {
                    window.location.reload();
                });
            }, 50);
        }
    }
</script>
</body>

</html>