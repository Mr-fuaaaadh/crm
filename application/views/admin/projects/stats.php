<?php
$_where = '';
if (staff_cant('view', 'projects')) {
    $_where = 'id IN (SELECT project_id FROM ' . db_prefix() . 'project_members WHERE staff_id=' . get_staff_user_id() . ')';
}
?>
<div class="_filters _hidden_inputs crm-project-stats">
    <?php $crmProjectTotal = total_rows(db_prefix() . 'projects', $_where); ?>
    <?php foreach ($statuses as $status) { ?>
    <?php $where = ($_where == '' ? '' : $_where . ' AND ') . 'status = ' . $status['id']; ?>
    <a href="#"
        class="crm-project-stat"
        @click.prevent="extra.projectsRules = <?= app\services\utilities\Js::from($table->findRule('status')->setValue([(int) $status['id']])); ?>">
        <?php $crmProjectCount = total_rows(db_prefix() . 'projects', $where); ?>
        <span class="crm-project-stat-label"><?= e($status['name']); ?></span>
        <span class="crm-project-stat-count"><?= e($crmProjectCount); ?></span>
        <div class="crm-sales-track" aria-hidden="true"><i style="width:<?= e($crmProjectTotal > 0 ? min(100, 100 * $crmProjectCount / $crmProjectTotal) : 0); ?>%"></i></div>
    </a>
    <?php } ?>
</div>