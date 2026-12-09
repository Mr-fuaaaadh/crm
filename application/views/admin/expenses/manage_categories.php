<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2">
                    <a href="#" onclick="new_category(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?= _l('new_expense_category'); ?>
                    </a>
                    <a href="<?= admin_url('expenses/import_categories'); ?>" class="btn btn-default">
                        <i class="fa-solid fa-upload tw-mr-1"></i>
                        <?= _l('import_expense_categories'); ?>
                    </a>
                </div>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php render_datatable([_l('id'), _l('name'), _l('dt_expense_description'), _l('options')], 'expenses-categories'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/expenses/expense_category'); ?>
<?php init_tail(); ?>
<script>
    $(function() {
        initDataTable('.table-expenses-categories', window.location.href, [3], [3], 'undefined', [1, 'asc']);
    });
</script>
</body>

</html>