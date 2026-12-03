<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<center>
    <div id="wrapper">
        <div class="content-section">
            <div class="row">
              <?php foreach ($editjobid as $ed):?>
                <?php echo form_open_multipart('hrm/updateopenings/'.$ed->open_id,array('autocomplete' => 'off','enctype' => 'multipart/form-data')); ?>
                
                <div class="col-md-wrap">
                    <input type="text" class="job-designation" name="job-opening-title" placeholder="Job Opening for" value="<?php echo $ed->job_title;?>">
                </div>
                <div class="col-md-wrap">
                    <textarea name="short-description" class="job-description" placeholder="Short Description"><?php echo $ed->short_description;?></textarea>
                </div>
                
                <div class="image-upload col-md-wrap">
                    <input type="file" id="imageInput" name="full-description" >
                    <p>Existing file: <?php echo $ed->long_description;?></p>
                </div>
    
                <div class="col-md-wrap">
                     <button type="submit">Update</button>
                </div>
            <?php endforeach;?>
            </div>
        </div>
    </div>
</center>
<?php init_tail(); ?>