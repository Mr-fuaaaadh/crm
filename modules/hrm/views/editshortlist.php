<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<center>
    <?php foreach ($short as $rows){?>
   
<div class="form-wrap">
    <?php echo form_open('hrm/editforms/' .$rows->tbl_id, array('autocomplete' => 'off'));?> 
     
    <h3>Edit Status</h3>
    
    <div class="edit-status">
            <select name="select-action" class="select-status">
                <option value="shortlist">Shortlist</option>
                <option value="selected">Selected</option>
            </select>
        <input type="submit" value="Update" class="update-btn">
    </div>
   
    
    <?php echo form_close(); ?>
</div>
<?php }?>
</center>
<?php init_tail(); ?>