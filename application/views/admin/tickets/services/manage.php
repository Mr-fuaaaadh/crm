<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales crm-support">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="tw-mb-2">
                    <a href="#" onclick="new_service(); return false;" class="btn btn-primary">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?= _l('new_service'); ?>
                    </a>
                    <a href="<?= admin_url('tickets/import_services'); ?>" class="btn btn-default">
                        <i class="fa-solid fa-upload tw-mr-1"></i>
                        <?= _l('import_services'); ?>
                    </a>
                </div>

                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php render_datatable([
                            _l('id'),
                            _l('services_dt_name'),
                            _l('options'),
                        ], 'services'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $this->load->view('admin/tickets/services/service'); ?>
<?php init_tail(); ?>
<script>
    $(function() {
        initDataTable('.table-services', window.location.href, [2], [2], 'undefined', [1, 'asc']);
    });
</script>
</body>

</html>