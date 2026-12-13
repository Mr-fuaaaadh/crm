<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="panel_s">
                    <div class="panel-body">
                        <h4 class="tw-mt-0 tw-font-bold"><?= _l('task_import'); ?></h4>
                        <p class="text-muted"><?= _l('task_import_help'); ?></p>
                        <?= form_open_multipart(admin_url('tasks/import_tasks'), ['id' => 'task-import-form']); ?>
                        <div class="form-group select-placeholder">
                            <label for="project_id" class="control-label"><?= _l('project'); ?></label>
                            <select name="project_id" id="project_id" class="ajax-search" data-width="100%"
                                data-live-search="true"
                                data-none-selected-text="<?= _l('dropdown_non_selected_tex'); ?>">
                                <?php if ($selected_project) { ?>
                                <option value="<?= e($selected_project->id); ?>" selected><?= e($selected_project->name); ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <button type="button" id="download-task-template" class="btn btn-default">
                                <i class="fa-solid fa-download tw-mr-1"></i><?= _l('task_import_download_template'); ?>
                            </button>
                        </div>
                        <?= render_input('file_csv', 'choose_csv_file', '', 'file', ['accept' => '.csv,text/csv']); ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-file-import tw-mr-1"></i><?= _l('task_import_upload'); ?>
                        </button>
                        <a href="<?= admin_url('tasks'); ?>" class="btn btn-default"><?= _l('cancel'); ?></a>
                        <?= form_close(); ?>
                        <hr>
                        <p class="text-muted tw-mb-0"><?= _l('task_import_columns_help'); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script src="<?= base_url('assets/plugins/jquery-validation/additional-methods.min.js'); ?>"></script>
<script>
$(function() {
    init_ajax_search('project', '#project_id');
    appValidateForm($('#task-import-form'), {
        project_id: 'required',
        file_csv: { required: true, extension: 'csv' }
    });
    $('#download-task-template').on('click', function() {
        var projectId = $('#project_id').val();
        if (!projectId) {
            alert_float('warning', <?= json_encode(_l('task_import_select_project')) ?>);
            return;
        }
        window.location.href = admin_url + 'tasks/import_template/' + encodeURIComponent(projectId);
    });
});
</script>
</body>
</html>
