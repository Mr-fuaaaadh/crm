<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales">
    <div class="content">
        <h4 class="tw-my-0 tw-font-bold tw-text-xl tw-mb-3"><?= _l('payments'); ?></h4>
        <div class="panel_s">
            <div class="panel-body">
                <div class="panel-table-full">
                    <?php $this->load->view('admin/payments/table_html'); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function() {
        initDataTable('.table-payments', admin_url + 'payments/table', undefined, undefined, 'undefined',
            <?= hooks()->apply_filters('payments_table_default_order', json_encode([0, 'desc'])); ?>
        );
    });
</script>
</body>

</html>