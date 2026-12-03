<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales crm-utilities">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-mb-3 tw-font-bold tw-text-xl"><?= _l('announcements'); ?></h4>
                <?php if (is_admin()) { ?>
                <a href="<?php echo admin_url('announcements/announcement'); ?>"
                    class="btn btn-primary tw-mb-2">
                    <i class="fa-regular fa-plus tw-mr-1"></i>
                    <?php echo _l('new_announcement'); ?>
                </a>
                
                <?php } ?>
                <div class="panel_s">
                    <div class="panel-body panel-table-full">
                        <?php render_datatable([_l('name'), _l('announcement_date_list')], 'announcements'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php init_tail(); ?>
    </body>

    </html>