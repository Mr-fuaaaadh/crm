<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<style>
.crm-hrm .crm-hrm-toolbar{display:flex;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:16px}
.crm-hrm .crm-hrm-toolbar .bootstrap-select{min-width:180px}
.crm-hrm .table-table_staff>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;font-weight:600;padding:9px 10px;white-space:nowrap}
.crm-hrm .table-table_staff>tbody>tr>td{height:40px;padding:7px 10px;font-size:12px;vertical-align:middle!important;border-color:#e8ecf0}
.crm-hrm .table-table_staff>:is(thead,tbody)>tr>:is(th,td):first-child{padding-inline-start:18px!important}
.crm-hrm .table-table_staff>:is(thead,tbody)>tr>:is(th,td):last-child{padding-inline-end:18px!important}
.crm-hrm .table-table_staff .staff-profile-image-small{width:28px;height:28px;object-fit:cover;border-radius:50%;margin-inline-end:5px}
.crm-hrm .table-table_staff .row-options{display:none;font-size:10px;line-height:1.3;margin-top:3px}
.crm-hrm .table-table_staff tr:hover .row-options,.crm-hrm .table-table_staff tr:focus-within .row-options{display:block;visibility:visible;opacity:1}
.crm-hrm .table-table_staff td:nth-child(3){min-width:155px}
.crm-hrm .table-table_staff td:nth-child(4){overflow-wrap:anywhere}
.crm-hrm .staff-form #small-table>.panel_s>.panel-body{padding:24px}
.crm-hrm .staff-form .nav-tabs{margin-bottom:24px;display:flex;flex-wrap:wrap;gap:4px}
.crm-hrm .staff-form #tab_staff_profile>.row{margin-bottom:8px}
.crm-hrm .staff-form #tab_staff_profile label{font-size:12px;font-weight:600;color:#344256}
.crm-hrm .staff-form .staff-profile-image-thumb{width:80px;height:80px;object-fit:cover;border-radius:50%}
.crm-hrm .staff-form #tab_staff_profile input[type=file]{height:auto}
@media(hover:none){.crm-hrm .table-table_staff .row-options{display:block}}
@media(max-width:767px){.crm-hrm .staff-form #small-table>.panel_s>.panel-body{padding:14px}.crm-hrm .crm-hrm-toolbar .bootstrap-select{min-width:0}}
</style>
<div id="wrapper" class="crm-sales crm-hrm">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-mt-0 tw-mb-3 tw-font-bold tw-text-xl"><?= e($title); ?></h4>
                <div class="panel_s">
                    <div class="panel-body">
                        <?php if (is_admin()) { ?>
                        <div class="crm-hrm-toolbar">
                            <a href="<?php echo admin_url('hrm/member'); ?>" class="btn btn-primary"><?php echo _l('new_staff'); ?></a>

                            <div class="crm-hrm-filter">
                                <select name="staff_role[]" class="selectpicker" multiple="true" id="staff_role" data-width="100%" data-none-selected-text="<?php echo _l('filter_by_role'); ?>"> 
                                     <?php 
                                    foreach ($staff_role as $value) { ?>
                                      <option value="<?php echo htmlspecialchars($value['roleid']); ?>"><?php echo htmlspecialchars($value['name']); ?></option>  
                                   <?php } ?>              
                                </select>
                            </div>
                            <div class="col-md-3 pull-left">
                                <select name="status_work[]" class="selectpicker" multiple="true" id="status_work" data-width="100%" data-none-selected-text="<?php echo _l('fillter_by_status'); ?>"> 
                                                   
                                    <option value=""><?php echo _l('working'); ?></option>
                                    <option value="<?php echo 'maternity_leave'; ?>"><?php echo _l('maternity_leave'); ?></option>
                                    <option value="<?php echo 'inactivity'; ?>"><?php echo _l('inactivity'); ?></option>
                                </select>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="clearfix"></div>
                        <?php
                        $table_data = array(
                            _l('staff_id'),
                            _l('hr_code'),
                            _l('staff_dt_name'),
                            _l('staff_dt_email'),
                            _l('birthday'),
                            _l('sex'),
                            _l('role'),
                            _l('staff_dt_last_Login'),
                            _l('staff_dt_active'),
                            _l('status_work'),                            
                            );
                        $custom_fields = get_custom_fields('staff',array('show_on_table'=>1));
                        foreach($custom_fields as $field){
                            array_push($table_data,$field['name']);
                        }
                        render_datatable($table_data,'table_staff');
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="delete_staff" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <?php echo form_open(admin_url('hrm/delete_staff',array('delete_staff_form'))); ?>
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title"><?php echo _l('delete_staff'); ?></h4>
            </div>
            <div class="modal-body">
                <div class="delete_id">
                    <?php echo form_hidden('id'); ?>
                </div>
                <p><?php echo _l('delete_staff_info'); ?></p>
                <?php
                echo render_select('transfer_data_to',$staff_members,array('staffid',array('firstname','lastname')),'staff_member',get_staff_user_id(),array(),array(),'','',false);
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal"><?php echo _l('close'); ?></button>
                <button type="submit" class="btn btn-danger _delete"><?php echo _l('confirm'); ?></button>
            </div>
        </div><!-- /.modal-content -->
        <?php echo form_close(); ?>
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->
<?php init_tail(); ?>
<script>
$(function(){
//combotree
    var tree_dep = $('#hrm_derpartment_tree').comboTree({
              source : <?php echo ''.$dep_tree; ?>
            });
    
//combotree end
     var StaffServerParams = {
        "status_work": "[name='status_work[]']",
        "hrm_deparment": "input[name='hrm_deparment']",
        "staff_role": "[name='staff_role[]']",
    };
    table_staff = $('table.table-table_staff');
    initDataTable(table_staff,admin_url + 'hrm/table', '','', StaffServerParams);
    
    $.each(StaffServerParams, function() {
            $('#status_work').on('change', function() {
                table_staff.DataTable().ajax.reload()
                    .columns.adjust()
                    .responsive.recalc();
            });
        });
    //combotree department
     $('#hrm_derpartment_tree').on('change', function() {
                $('#hrm_deparment').val(tree_dep.getSelectedItemsId());
                table_staff.DataTable().ajax.reload()
                    .columns.adjust()
                    .responsive.recalc();
            });
    //staff role
    $.each(StaffServerParams, function() {
            $('#staff_role').on('change', function() {
                table_staff.DataTable().ajax.reload()
                    .columns.adjust()
                    .responsive.recalc();
            });
        });
})
</script>
</body>
</html>
