<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales">
    <div class="content">
        <div class="row">
            <div class="col-md-12">
                <h4 class="tw-my-0 tw-font-bold tw-text-xl tw-mb-3"><?= _l('subscriptions'); ?></h4>
                <?php
                $crmSubscriptionStats = subscriptions_summary();
                $crmSubscriptionTotal = array_sum(array_column($crmSubscriptionStats, 'total'));
                ?>
                <div class="crm-subscription-summary">
                    <?php foreach ($crmSubscriptionStats as $summary) {
                        $ratio = $crmSubscriptionTotal > 0 ? round(100 * (int) $summary['total'] / $crmSubscriptionTotal, 1) : 0;
                        ?>
                        <div class="crm-subscription-stat" data-status="<?= e($summary['id']); ?>">
                            <div class="crm-subscription-stat-label"><?= _l('subscription_' . $summary['id']); ?></div>
                            <div class="crm-subscription-stat-count"><?= e($summary['total']); ?></div>
                            <small><?= e($ratio); ?>%</small>
                            <div class="crm-sales-track" aria-hidden="true"><i style="width:<?= e(max(0, min(100, $ratio))); ?>%"></i></div>
                        </div>
                    <?php } ?>
                </div>
                <div class="_buttons">
                    <?php if (staff_can('create', 'subscriptions')) { ?>
                    <a href="<?= admin_url('subscriptions/create'); ?>"
                        class="btn btn-primary pull-left display-block">
                        <i class="fa-regular fa-plus tw-mr-1"></i>
                        <?= _l('new_subscription'); ?>
                    </a>
                    <?php } ?>
                    <div id="vueApp" class="tw-inline pull-right tw-ml-0 sm:tw-ml-1.5 rtl:tw-mr-1.5 rtl:tw-ml-0">
                        <app-filters id="<?= $table->id(); ?>"
                            view="<?= $table->viewName(); ?>"
                            :saved-filters="<?= $table->filtersJs(); ?>"
                            :available-rules="<?= $table->rulesJs(); ?>">
                        </app-filters>
                    </div>
                </div>

                <div class="clearfix"></div>

                <div class="panel_s tw-mt-2 sm:tw-mt-4">
                    <div class="panel-body">
                        <div class="panel-table-full">
                            <?php hooks()->do_action('before_subscriptions_table'); ?>
                            <?php
                                $this->load->view('admin/subscriptions/table_html', [
                                    'url' => admin_url('subscriptions/table'),
                                ]);
?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
</body>

</html>