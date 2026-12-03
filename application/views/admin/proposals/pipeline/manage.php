<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style>
#wrapper.crm-proposals{background:#f5f7fa;min-height:100vh}
.crm-proposals .content{padding-top:24px}
.crm-proposals .panel_s{background:#fff;border:1px solid #e0e5eb;border-radius:6px;box-shadow:none}
.crm-proposals .panel_s>.panel-body{padding:18px}
.crm-proposals .btn,.proposal-convert-modal .btn{border-radius:6px;font-weight:600}
.crm-proposals .btn-primary,.proposal-convert-modal .btn-primary{background:#087f68;border-color:#087f68;color:#fff}
.crm-proposals .btn-primary:hover,.proposal-convert-modal .btn-primary:hover{background:#066653;border-color:#066653}
.crm-proposals .table-proposals>thead>tr>th{background:#f1f5f9;color:#475569;font-size:11px;font-weight:600;padding:8px 7px;white-space:nowrap}
.crm-proposals .table-proposals>tbody>tr>td{padding:5px 7px;font-size:12px;line-height:1.4;vertical-align:middle;border-color:#edf0f4}
.crm-proposals .table-proposals>tbody>tr:hover>td{background:#f5faf8}
.crm-proposals .table-proposals .row-options{font-size:10px;line-height:1.3;margin-top:2px}
.crm-proposals .table-proposals .label{font-size:10px}
.crm-proposals .form-group,.proposal-convert-modal .form-group{margin-bottom:16px}
.crm-proposals .form-group label,.proposal-convert-modal .form-group label{font-size:12px;font-weight:600;color:#344256;margin-bottom:7px}
.crm-proposals .form-control,.crm-proposals .bootstrap-select>.btn,.proposal-convert-modal .form-control,.proposal-convert-modal .bootstrap-select>.btn{border-color:#d6dfe7;border-radius:6px;box-shadow:none;min-height:38px}
.crm-proposals .form-control:focus,.proposal-convert-modal .form-control:focus{border-color:#087f68;box-shadow:0 0 0 2px #087f6820}
.crm-proposals .input-group .form-control,.proposal-convert-modal .input-group .form-control{border-radius:4px 0 0 4px}
.crm-proposals .nav-tabs>li>a{font-weight:600}
.crm-proposals .nav-tabs>li.active>a{color:#087f68;border-bottom-color:#087f68}
.crm-proposals .crm-proposal-heading{font-size:23px;font-weight:650;letter-spacing:-.5px;color:#253142;margin:0 0 14px}
.crm-proposals .crm-proposal-summary{display:grid;grid-template-columns:repeat(auto-fit,minmax(135px,1fr));gap:12px;margin-bottom:16px}
.crm-proposals .crm-proposal-stat{background:#fff;border:1px solid #e0e5eb;border-radius:6px;padding:13px 14px;min-height:105px}
.crm-proposals .crm-proposal-stat-label{font-size:11px;color:#64748b;font-weight:500}
.crm-proposals .crm-proposal-stat-count{font-size:24px;font-weight:600;letter-spacing:-.6px;color:#253142;line-height:1.3;font-variant-numeric:tabular-nums;margin:5px 0}
.crm-proposals .crm-proposal-track{height:5px;background:#edf1f4;border-radius:2px;overflow:hidden;margin-top:8px}
.crm-proposals .crm-proposal-track>i{display:block;height:100%;background:#8296a7;border-radius:2px}
.crm-proposals .crm-proposal-stat[data-status="3"] .crm-proposal-track>i{background:#5b9b87}
.crm-proposals .crm-proposal-stat small{font-size:10px;color:#64748b}
.crm-proposals .crm-proposal-kanban-card{border-radius:6px;border:1px solid #e0e5eb;box-shadow:none}
.proposal-convert-modal .modal-content{border-radius:8px}
.proposal-convert-modal .modal-header,.proposal-convert-modal .modal-footer{background:#f6f8fa}
@media(max-width:767px){.crm-proposals .panel_s>.panel-body{padding:12px}.crm-proposals .crm-proposal-summary{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}}
</style>
<div id="wrapper" class="crm-proposals">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <?php
$crmProposalScope = staff_cant('view', 'proposals') ? get_proposals_sql_where_staff(get_staff_user_id()) : '';
$this->db->select('status, COUNT(*) AS total', false)->from(db_prefix() . 'proposals');
if ($crmProposalScope !== '') {
    $this->db->where($crmProposalScope, null, false);
}
$crmProposalCounts = [];
foreach ($this->db->group_by('status')->get()->result_array() as $crmProposalRow) {
    $crmProposalCounts[(int) $crmProposalRow['status']] = (int) $crmProposalRow['total'];
}
$crmProposalTotal = array_sum($crmProposalCounts);
?>
<h4 class="crm-proposal-heading"><?= _l('proposals'); ?></h4>
<div class="crm-proposal-summary">
    <?php foreach ($this->proposals_model->get_statuses() as $crmProposalStatus) {
        $crmProposalCount = $crmProposalCounts[$crmProposalStatus] ?? 0;
        $crmProposalRatio = $crmProposalTotal ? round(100 * $crmProposalCount / $crmProposalTotal, 1) : 0;
        ?>
        <div class="crm-proposal-stat" data-status="<?= e($crmProposalStatus); ?>">
            <div class="crm-proposal-stat-label"><?= e(format_proposal_status($crmProposalStatus, '', false)); ?></div>
            <div class="crm-proposal-stat-count"><?= e($crmProposalCount); ?></div>
            <small><?= e($crmProposalRatio); ?>%</small>
            <div class="crm-proposal-track" role="img" aria-label="<?= e($crmProposalRatio); ?>%"><i style="width:<?= e($crmProposalRatio); ?>%"></i></div>
        </div>
    <?php } ?>
</div>
                <div class="_buttons tw-mb-3 sm:tw-mb-5">
                    <div class="row">
                        <div class="col-md-8">
                            <?php if (staff_can('create', 'proposals')) { ?>
                            <a href="<?= admin_url('proposals/proposal'); ?>"
                                class="btn btn-primary pull-left new">
                                <i class="fa-regular fa-plus tw-mr-1"></i>
                                <?= _l('new_proposal'); ?>
                            </a>
                            <?php } ?>
                            <a href="<?= admin_url('proposals/pipeline/' . $switch_pipeline); ?>"
                                class="btn btn-default pull-left !tw-px-3 tw-ml-1" data-toggle="tooltip"
                                data-placement="top"
                                data-title="<?= _l('switch_to_list_view'); ?>">
                                <i class="fa-solid fa-table-list"></i>
                            </a>
                        </div>
                        <div class="col-md-4" data-toggle="tooltip" data-placement="top"
                            data-title="<?= _l('search_by_tags'); ?>">
                            <?= render_input('search', '', '', 'search', ['data-name' => 'search', 'onkeyup' => 'proposals_pipeline();', 'placeholder' => _l('search_proposals')], [], 'no-margin') ?>
                            <?= form_hidden('sort_type'); ?>
                            <?= form_hidden('sort', (get_option('default_proposals_pipeline_sort') != '' ? get_option('default_proposals_pipeline_sort_type') : '')); ?>
                        </div>
                    </div>
                </div>

                <div class="animated mtop5 fadeIn">
                    <?= form_hidden('proposalid', $proposalid); ?>
                    <div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="kanban-leads-sort">
                                    <span
                                        class="bold"><?= _l('proposals_pipeline_sort'); ?>:
                                    </span>
                                    <a href="#" onclick="proposal_pipeline_sort('datecreated'); return false"
                                        class="datecreated">
                                        <?php if (get_option('default_proposals_pipeline_sort') == 'datecreated') {
                                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_proposals_pipeline_sort_type')) . '"></i> ';
                                        } ?><?= _l('proposals_sort_datecreated'); ?>
                                    </a>
                                    |
                                    <a href="#" onclick="proposal_pipeline_sort('date'); return false" class="date">
                                        <?php if (get_option('default_proposals_pipeline_sort') == 'date') {
                                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_proposals_pipeline_sort_type')) . '"></i> ';
                                        } ?><?= _l('proposals_sort_proposal_date'); ?>
                                    </a>
                                    |
                                    <a href="#" onclick="proposal_pipeline_sort('pipeline_order');return false;"
                                        class="pipeline_order">
                                        <?php if (get_option('default_proposals_pipeline_sort') == 'pipeline_order') {
                                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_proposals_pipeline_sort_type')) . '"></i> ';
                                        } ?><?= _l('proposals_sort_pipeline'); ?>
                                    </a>
                                    |
                                    <a href="#" onclick="proposal_pipeline_sort('open_till');return false;"
                                        class="open_till">
                                        <?php if (get_option('default_proposals_pipeline_sort') == 'open_till') {
                                            echo '<i class="kanban-sort-icon fa fa-sort-amount-' . strtolower(get_option('default_proposals_pipeline_sort_type')) . '"></i> ';
                                        } ?><?= _l('proposals_sort_open_till'); ?>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div id="proposals-pipeline">
                                <div class="container-fluid">
                                    <div id="kan-ban"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="proposal">
</div>
<?php $this->load->view('admin/includes/modals/sales_attach_file'); ?>
<?php init_tail(); ?>
<div id="convert_helper"></div>
<script>
    $(function() {
        proposals_pipeline();
    });
</script>
</body>

</html>