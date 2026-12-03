<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content-section">
        <div class="row">
           <center>
               <?php foreach ($updates as $r)
                    {?>
            <?php echo form_open(admin_url('hrm/updatestoadmins/') . $r->uniqid, array('autocomplete' => 'off')); ?> 
                <div class="from-wrap">
                    <div class="from-wrap">
                        
                    <h4>Select the candidate as corus staff</h4>
                    
                         <input type="text" name="candidate-name" value="<?php echo $r->candiname;?>">
                        <input type="text" name="theory-iq" value="<?php echo $r->theory_iq;?>" style="width:30%;">
                        <input type="text" name="practical-iq" value="<?php echo $r->practical_iq;?>" style="width:30%;">
                        <div class="overall-performs">
                            <textarea name="overall-perform" cols="50" rows="7" style="margin-top:10px;" placeholder="Update overall performance after Interview"><?php echo $r->overall_perform;?></textarea>
                        </div>
                       <input type="hidden" name="assigned-ids" value="<?php echo $r->assigned_ids;?>">
                    <input type="text" name="email" value="<?php echo $r->email;?>">
                    <input type="text" name="position" value="<?php echo $r->position;?>">
                    <input type="text" name="experience" value="<?php echo $r->experience;?>">
                    <input type="text" name="current-salary" step="any" id="salary" placeholder="Current Salary " value="<?php echo $r->current_salary;?>">
                    <input type="text" name="expect-salary" step="any" id="salary" placeholder="Expected Salary " value="<?php echo $r->expect_salary;?>">
                    <input type="hidden" name="uniqid" value="<?php echo $r->uniid;?>">
                    <select name="select-the-candidate" class="select-interviewer">
                        <option value="shortlist">Shortlisted</option>
                        <option value="don't select">Don't select this candidate</option>
                        <option value="selected">Select this Candidate</option>
                    </select>
                    <button type="submit" name="submit" class="submit-btn">Submit the Data</button>
                    <?php form_close();?>
              <?php } ?>
             </center>
            </div>
        </div>
    </div>
</div>
    
<?php init_tail(); ?>