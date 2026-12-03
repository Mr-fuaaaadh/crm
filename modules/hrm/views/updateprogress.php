<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content-section">
        <div class="row">
           <center>
               <?php foreach($update_progress as $row) {?>
        <?php echo form_open(admin_url('hrm/updateprogressnow/'), array('autocomplete' => 'off')); ?>
         <div class="from-wrap">
            
            <input type="text" name="candidate_name" placeholder="Candidate Name" value="<?php echo $row->candidatename;?>">
             
            <p style="text-decoration:underline;text-underline-offset: 8px; margin-top:10px; color:#566de2;text-decoration-color: #566de2;font-size:18px;">Theoratical Knowledge:</p>
             <input type="radio" id="good" name="theoratical-knowledge" value="Good">
            <label>Good</label><br>
             <input type="radio" id="avarage" name="theoratical-knowledge" value="Avarage">
             <label>Avarage</label><br>
            <input type="radio" id="below-avarage" name="theoratical-knowledge" value="Below Avarage">
            <label>Below Avarage</label>
           <p style="text-decoration:underline;text-underline-offset: 8px; margin-top:10px; color:#566de2;text-decoration-color: #566de2; font-size:18px;">Practical Knowledge:</p>
             <input type="radio" id="good" name="practical-knowledge" value="Good">
            <label>Good</label><br>
             <input type="radio" id="avarage" name="practical-knowledge" value="Avarage">
             <label>Avarage</label><br>
            <input type="radio" id="below-avarage" name="practical-knowledge" value="Below Avarage">
            <label>Below Avarage</label>
            <input type="hidden" name="candidate-id" value="<?php echo $row->unique_id;?>">
            <input type="hidden" name="to-send-notification" value="<?php echo $row->from_id;?>">
        </div>
        
        <div class="assignfrom">
            
            <select name="assign-from" class="select-interviewer" id="assigned-from">
                    <option value="">Assign from</option>
                    <?php foreach ($staff_name as $staff) { ?>
                    <option value="<?php echo $staff->staffid?>"><?php echo $staff->firstname.' '.$staff->lastname;?></option>
                  <?php }?>
                </select>
        </div>
        <input type="hidden" name="chosen_names" value="" id="chosen_names">
        <div class="describe-overall-performance">
        <textarea name="overall-performance" placeholder="Tell us about him/her overall performance" cols="50" rows="9" ></textarea></div>
        <button type="submit" class="submit-btn">Submit</button>
    <?php echo form_close(); ?> 
    <?php } ?>
</center>
        </div>
    </div>
</div>
<?php init_tail(); ?>
<script>
$(document).ready(function() {
        $('#assigned-from').change(function() {
            var selectedName = $("#assigned-from option:selected").text();
            $('#chosen_names').val(selectedName);
        });
        
    });
</script>