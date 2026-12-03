<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<center>
    <?php foreach ($finduser as $row){?>
   
<div class="form-wrap">
    <?php echo form_open('hrm/editform/' .$row->tbl_id, array('autocomplete' => 'off'));?> 
     
    <h3>Edit Status</h3>
    
    <div class="edit-status">
            <select name="select-status" class="select-status">
                <option value="hold">Hold</option>
                <option value="Doesn't Match">Doesn't Match</option>
                <option value="shortlist">Shortlist</option>
            </select>
            <input type="hidden" name="candidatemail" value="<?php echo $row->email;?>">
             <input type="hidden" name="candidatename" value="<?php echo $row->fname.' '.$row->lname;?>">
             <input type="hidden" name="candidateposition" value="<?php echo $row->position;?>">
        <input type="submit" value="Update" class="update-btn">
    </div>
   
    
    <?php echo form_close(); ?>
</div>
<?php }?>
</center>
<?php init_tail(); ?>