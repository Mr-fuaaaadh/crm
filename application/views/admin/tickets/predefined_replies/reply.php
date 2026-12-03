<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<?php $this->load->view('admin/includes/crm_sales_style'); ?>
<div id="wrapper" class="crm-sales crm-support">
    <div class="content">
        <div class="crm-ticket-full">
            <div class="tw-flex tw-justify-between tw-items-center tw-mb-4">
                <h4 class="tw-my-0 tw-font-bold tw-text-lg tw-text-neutral-700">
                    <?= e($title); ?>
                </h4>
                <?php if (isset($predefined_reply)) { ?>
                <a href="<?= admin_url('tickets/predefined_reply'); ?>"
                    class="btn btn-primary">
                    <?= _l('new_predefined_reply'); ?>
                </a>
                <?php } ?>
            </div>
            <div class="panel_s">
                <div class="panel-body">
                    <?= form_open($this->uri->uri_string()); ?>
                    <?php $value = (isset($predefined_reply) ? $predefined_reply->name : ''); ?>
                    <?php $attrs = (isset($predefined_reply) ? [] : ['autofocus' => true]); ?>
                    <?= render_input('name', 'predefined_reply_add_edit_name', $value, 'text', $attrs); ?>
                    <?php $contents = '';
if (isset($predefined_reply)) {
    $contents = $predefined_reply->message;
} ?>
                    <?= render_textarea('message', '', $contents, [], [], '', 'tinymce'); ?>
                    <button type="submit"
                        class="btn btn-primary pull-right"><?= _l('submit'); ?></button>
                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
    $(function() {
        appValidateForm($('form'), {
            name: 'required'
        });
    });
</script>
</body>

</html>