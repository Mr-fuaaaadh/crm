<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
#wrapper.crm-clients{background:#f5f7fa;min-height:100vh}
.crm-clients .content{padding-top:24px}
.crm-clients .panel_s{border:1px solid #e0e6ed;border-radius:10px;box-shadow:0 2px 6px rgba(30,41,59,.035);background:#fff}
.crm-clients .panel_s>.panel-body{padding:22px}
.crm-clients .crm-client-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:12px}
.crm-clients .crm-client-summary>div{display:flex;flex-direction:column;align-items:flex-start;gap:8px;padding:16px;min-height:105px;border:1px solid #e0e6ed;border-radius:9px;box-shadow:none;border-top:3px solid #64748b}
.crm-clients .crm-client-summary>div:nth-child(2),.crm-clients .crm-client-summary>div:nth-child(4){border-top-color:#059669}
.crm-clients .crm-client-summary>div:nth-child(3),.crm-clients .crm-client-summary>div:nth-child(5){border-top-color:#dc7777}
.crm-clients .crm-client-summary>div:nth-child(6){border-top-color:#0284c7}
.crm-clients .crm-client-summary>div>.tw-font-semibold{font-size:27px;line-height:1.2;color:#243140}
.crm-clients .crm-client-summary>div>span{white-space:normal;overflow:visible}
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
</style>
<div id="wrapper" class="crm-clients">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel_s panel-table-full">
                    <div class="panel-body">
                        <?php if (isset($consent_purposes)) { ?>
                        <div class="row mbot15">
                            <div class="col-md-3 contacts-filter-column">
                                <div class="select-placeholder">
                                    <select name="custom_view"
                                        title="<?= _l('gdpr_consent'); ?>"
                                        id="custom_view" class="selectpicker" data-width="100%">
                                        <option value=""></option>
                                        <?php foreach ($consent_purposes as $purpose) { ?>
                                        <option
                                            value="consent_<?= e($purpose['id']); ?>">
                                            <?= e($purpose['name']); ?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <div class="clearfix"></div>
                        <?php
        $table_data = [_l('client_firstname'), _l('client_lastname')];
if (is_gdpr() && get_option('gdpr_enable_consent_for_contacts') == '1') {
    array_push($table_data, [
        'name'     => _l('gdpr_consent') . ' (' . _l('gdpr_short') . ')',
        'th_attrs' => ['id' => 'th-consent', 'class' => 'not-export'],
    ]);
}
$table_data = array_merge($table_data, [
    _l('client_email'),
    _l('clients_list_company'),
    _l('client_phonenumber'),
    _l('contact_position'),
    _l('clients_list_last_login'),
    ['name' => _l('contact_active'), 'th_attrs' => ['class' => 'text-center']],
]);
$custom_fields = get_custom_fields('contacts', ['show_on_table' => 1]);

foreach ($custom_fields as $field) {
    array_push($table_data, [
        'name'     => $field['name'],
        'th_attrs' => ['data-type' => $field['type'], 'data-custom-field' => 1],
    ]);
}
render_datatable($table_data, 'all-contacts');
?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<?php $this->load->view('admin/clients/client_js'); ?>
<div id="contact_data"></div>
<div id="consent_data"></div>
<script>
    $(function() {
        var optionsHeading = [];
        var allContactsServerParams = {
            "custom_view": "[name='custom_view']",
        }
        <?php if (is_gdpr() && get_option('gdpr_enable_consent_for_contacts') == '1') { ?>
        optionsHeading.push($('#th-consent').index());
        <?php } ?>
        _table_api = initDataTable('.table-all-contacts', window.location.href, optionsHeading, optionsHeading,
            allContactsServerParams, [0, 'asc']);
        if (_table_api) {
            <?php if (is_gdpr() && get_option('gdpr_enable_consent_for_contacts') == '1') { ?>
            _table_api.on('draw', function() {
                var tableData = $('.table-all-contacts').find('tbody tr');
                $.each(tableData, function() {
                    $(this).find('td:eq(2)').addClass('bg-neutral');
                });
            });
            $('select[name="custom_view"]').on('change', function() {
                _table_api.ajax.reload()
                    .columns.adjust()
                    .responsive.recalc();
            });
            <?php } ?>
        }
    });
</script>
</body>

</html>