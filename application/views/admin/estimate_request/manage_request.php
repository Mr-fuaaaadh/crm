<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales crm-estimate-request">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-mb-3 tw-font-bold tw-text-xl"><?= e($title); ?></h4>
                <?php
                $this->db->select('status, COUNT(*) AS total', false)->from(db_prefix() . 'estimate_requests');
                if (staff_cant('view', 'estimate_request')) {
                    $this->db->where('assigned', get_staff_user_id());
                }
                $crmRequestCounts = array_column($this->db->group_by('status')->get()->result_array(), 'total', 'status');
                $crmRequestTotal = array_sum($crmRequestCounts);
                ?>
                <div class="crm-request-summary">
                    <div class="crm-request-stat"><span><?= _l('total'); ?></span><strong><?= e($crmRequestTotal); ?></strong><div class="crm-sales-track"><i style="width:<?= $crmRequestTotal ? 100 : 0; ?>%"></i></div></div>
                    <?php foreach ($this->estimate_request_model->get_status() as $crmStatus) { $crmCount = (int) ($crmRequestCounts[$crmStatus['id']] ?? 0); ?>
                    <div class="crm-request-stat"><span><?= e($crmStatus['name']); ?></span><strong><?= e($crmCount); ?></strong><div class="crm-sales-track" aria-hidden="true"><i style="width:<?= e($crmRequestTotal ? 100 * $crmCount / $crmRequestTotal : 0); ?>%"></i></div></div>
                    <?php } ?>
                </div>
                <?php if (staff_can('create', 'estimate_request')) { ?>
                <div class="tw-mb-2">
                    <a href="<?= admin_url('estimate_request/form'); ?>"
                        class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?= _l('new_form'); ?>
                    </a>
                </div>
                <?php } ?>
                <div class="panel_s">
                    <div class="panel-body">
                        <div>
                            <?php
                     $table_data = [];
$_table_data                     = [
    [
        'name'     => _l('the_number_sign'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-number'],
    ],
    [
        'name'     => _l('estimate_request_dt_email'),
        'th_attrs' => ['class' => 'toggleable', 'id' => 'th-email'],
    ],
];
$_table_data[] = [
    'name'     => _l('tags'),
    'th_attrs' => ['class' => 'toggleable', 'id' => 'th-tags'],
];
$_table_data[] = [
    'name'     => _l('estimate_request_dt_assigned'),
    'th_attrs' => ['class' => 'toggleable', 'id' => 'th-assigned'],
];
$_table_data[] = [
    'name'     => _l('estimate_request_dt_status'),
    'th_attrs' => ['class' => 'toggleable', 'id' => 'th-status'],
];
$_table_data[] = [
    'name'     => _l('estimate_request_dt_datecreated'),
    'th_attrs' => ['class' => 'date-created toggleable', 'id' => 'th-date-created'],
];

$_table_data[] = ['name' => _l('form_name'), 'th_attrs' => ['class' => 'toggleable', 'id' => 'th-form-name']];
foreach ($_table_data as $_t) {
    array_push($table_data, $_t);
}
$table_data = hooks()->apply_filters('estimate_request_table_columns', $table_data);
?>
                            <div class="panel-table-full">
                                <?php
    render_datatable(
        $table_data,
        'estimates_request number-index-1',
        [],
        [
            'id' => 'table-estimate-request',
        ]
    );
?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php init_tail(); ?>
<script>
    initDataTable('#table-estimate-request', admin_url + 'estimate_request/table', undefined, undefined, 'undefined', [
        5,
        'desc'
    ]);

    function mark_estimate_request_as(status_id, request_id) {
        var data = {};
        data.status = status_id;
        data.requestid = request_id;
        $.post(admin_url + 'estimate_request/update_request_status', data).done(function(response) {
            $('table#table-estimate-request').DataTable().ajax.reload(null, false);
        });
    }
</script>
</body>

</html>