<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="crm-task-summary">
    <?php $crmTaskStats = tasks_summary_data(($rel_id ?? null), ($rel_type ?? null)); $crmTaskTotal = array_sum(array_column($crmTaskStats, "total_tasks")); ?>
    <?php foreach ($crmTaskStats as $summary) { ?>
    <button type="button"
        @click="extra.tasksRules = <?= app\services\utilities\Js::from($tasks_table->findRule('status')->setValue([$summary['status_id']])); ?>"
        class="crm-task-stat">
        <span class="crm-task-stat-label"><?= e($summary['name']); ?></span>
        <span class="crm-task-stat-count"><?= e($summary['total_tasks']); ?></span>
        <span class="tw-text-sm tw-text-neutral-800 tw-block">
            <span
                class="tw-text-neutral-500"><?= _l('home_my_tasks'); ?>:</span>
            <?= e($summary['total_my_tasks']); ?>
        </span>
        <div class="crm-sales-track" aria-hidden="true"><i style="width:<?= e($crmTaskTotal > 0 ? min(100, 100 * $summary['total_tasks'] / $crmTaskTotal) : 0); ?>%"></i></div>
    </button>
    <?php } ?>
</div>