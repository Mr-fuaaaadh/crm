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
<div id="wrapper" class="customer_profile crm-clients">
    <div class="content">
        <div class="md:tw-w-[calc(100%-theme(width.64)+theme(spacing.16))] [&_div:last-child]:tw-mb-6">
            <?php if (isset($client) && $client->registration_confirmed == 0 && is_admin()) { ?>
            <div class="alert alert-warning">
                <h4>
                    <?= _l('customer_requires_registration_confirmation'); ?>
                </h4>
                <a href="<?= admin_url('clients/confirm_registration/' . $client->userid); ?>"
                    class="alert-link">
                    <?= _l('confirm_registration'); ?>
                </a>
            </div>
            <?php } elseif (isset($client) && $client->active == 0 && $client->registration_confirmed == 1) { ?>
            <div class="alert alert-warning">
                <?= _l('customer_inactive_message'); ?>
                <br />
                <a href="<?= admin_url('clients/mark_as_active/' . $client->userid); ?>"
                    class="alert-link">
                    <?= _l('mark_as_active'); ?>
                </a>
            </div>
            <?php } ?>
            <?php if (isset($client) && (staff_cant('view', 'customers') && is_customer_admin($client->userid))) {?>
            <div class="alert alert-info">
                <?= e(_l('customer_admin_login_as_client_message', get_staff_full_name(get_staff_user_id()))); ?>
            </div>
            <?php } ?>
        </div>

        <?php if (isset($client) && $client->leadid != null) { ?>
        <small class="tw-block">
            <b><?= e(_l('customer_from_lead', _l('lead'))); ?></b>
            <a href="<?= admin_url('leads/index/' . $client->leadid); ?>"
                onclick="init_lead(<?= e($client->leadid); ?>); return false;">
                -
                <?= _l('view'); ?>
            </a>
        </small>
        <?php } ?>

        <div class="md:tw-max-w-64 tw-w-full">
            <?php if (isset($client)) { ?>
            <h4 class="tw-text-lg tw-font-bold tw-text-neutral-800 tw-mt-0">
                <div class="tw-space-x-3 tw-flex tw-items-center">
                    <span class="tw-truncate">
                        #<?= e($client->userid . ' ' . $title); ?>
                    </span>
                    <?php if (staff_can('delete', 'customers') || is_admin()) { ?>
                    <div class="btn-group">
                        <a href="#" class="dropdown-toggle btn-link" data-toggle="dropdown" aria-haspopup="true"
                            aria-expanded="false">
                            <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-right">
                            <?php if (is_admin()) { ?>
                            <li>
                                <a href="<?= admin_url('clients/login_as_client/' . $client->userid); ?>"
                                    target="_blank">
                                    <i class="fa-regular fa-share-from-square"></i>
                                    <?= _l('login_as_client'); ?>
                                </a>
                            </li>
                            <?php } ?>
                            <?php if (staff_can('delete', 'customers')) { ?>
                            <li>
                                <a href="<?= admin_url('clients/delete/' . $client->userid); ?>"
                                    class="text-danger delete-text _delete"><i class="fa fa-remove"></i>
                                    <?= _l('delete'); ?>
                                </a>
                            </li>
                            <?php } ?>
                        </ul>
                    </div>
                    <?php } ?>
                </div>
            </h4>
            <?php } ?>
        </div>

        <div class="md:tw-flex md:tw-gap-6">
            <?php if (isset($client)) { ?>
            <div class="md:tw-max-w-64 tw-w-full">
                <?php $this->load->view('admin/clients/tabs'); ?>
            </div>
            <?php } ?>
            <div
                class="tw-mt-12 md:tw-mt-0 tw-w-full <?= isset($client) ? 'tw-max-w-6xl' : 'tw-mx-auto tw-max-w-4xl'; ?>">

                <?php if (! isset($client)) {?>
                <h4 class="tw-mt-0 tw-font-bold tw-text-lg tw-text-neutral-700">
                    <?= $title ?>
                </h4>
                <?php } ?>

                <div class="panel_s">
                    <div class="panel-body">
                        <?php if (isset($client)) { ?>
                        <?= form_hidden('isedit'); ?>
                        <?= form_hidden('userid', $client->userid); ?>
                        <div class="clearfix"></div>
                        <?php } ?>
                        <div>
                            <div class="tab-content">
                                <?php $this->load->view((isset($tab) ? $tab['view'] : 'admin/clients/groups/profile')); ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($group == 'profile') { ?>
                    <div class="panel-footer text-right tw-space-x-1" id="profile-save-section">
                        <?php if (! isset($client)) { ?>
                        <button class="btn btn-default save-and-add-contact customer-form-submiter">
                            <?= _l('save_customer_and_add_contact'); ?>
                        </button>
                        <?php } ?>
                        <button class="btn btn-primary only-save customer-form-submiter">
                            <?= _l('submit'); ?>
                        </button>
                    </div>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>
</div>
<?php init_tail(); ?>
<?php if (isset($client)) { ?>
<script>
    $(function() {
        init_rel_tasks_table( <?= e($client->userid); ?> ,
            'customer');
    });
</script>
<?php } ?>
<?php $this->load->view('admin/clients/client_js'); ?>
</body>

</html>