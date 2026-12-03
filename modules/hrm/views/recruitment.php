<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content-section">
        <div class="row">
            <center>
            <?php echo form_open_multipart('hrm/addopening',array('autocomplete' => 'off','enctype' => 'multipart/form-data')); ?>
            <div class="col-md-wrap">
                <input type="text" class="job-designation" name="job-opening-title" placeholder="Job Opening for">
                <?php echo form_error('job-opening-title', '<div class="alert-error alert-danger">', '</div>'); ?>
            </div>
            <div class="col-md-wrap">
                <textarea name="short-description" class="job-description" placeholder="Short Description"></textarea>
                <?php echo form_error('short-description', '<div class="alert-error alert-danger">', '</div>'); ?>
            </div>
            
            <div class="image-upload col-md-wrap">
                <input type="file" id="imageInput" name="full-description" required>
        
            </div>

            <div class="col-md-wrap">
                 <button type="submit">Add New Opening</button>
            </div>
            <?php echo form_close(); ?>
            <div class="job-opening-view">
                <a href="https://crm.corusinfo.com/Auth/fetchopenings" target="_blank"><i class="fa fa-eye"></i>view</a>
            </div><br>
            <div class="job-opening-view">
                <a href="<?php echo admin_url();?>hrm/editopening/" target="_blank" style="position:relative; top:10px;"><i class="fa fa-edit"></i>Edit Openings</a></div>
                
             
            </center>
            
        </div>
    </div>
</div>

<?php init_tail(); ?>

