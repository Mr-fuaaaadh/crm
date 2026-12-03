
<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div id="wrapper">
    <div class="content-section">
        <div class="row">
           <center>
               <?php foreach ($updatetoadmin as $r)
                    {?>
            <?php echo form_open(admin_url().'hrm/updatestoadmin/'.$r->uniqid, array('autocomplete' => 'off')); ?>
                <div class="from-wrap">
                    <h4>Update The Data to Admin</h4>
                         <input type="text" name="candidate-name" value="<?php echo $r->candidate_name;?>">
                        <input type="text" name="theory-iq" value="Theoratical Knowledge is <?php echo $r->theory_know;?>" style="width:30%;">
                        <input type="text" name="practical-iq" value="Practical Knowledge is <?php echo $r->practi_know;?>" style="width:30%;">
                        <div class="overall-performs">
                            <textarea name="overall-perform" cols="50" rows="7" style="margin-top:10px;" placeholder="Update overall performance after Interview"></textarea>
                        </div>
                       <input type="hidden" name="assigned-ids" value="<?php echo $r->assigned_id;?>">
               
                <?php foreach ($personalinfo as $row){?>
                    <input type="text" name="email" value="<?php echo $row->email;?>">
                    <input type="text" name="position" value="<?php echo $row->position;?>">
                    <input type="text" name="experience" value="<?php echo $row->experience;?>">
                    <input type="number" name="current-salary" step="any" id="salary" placeholder="Current Salary">
                    <input type="number" name="expect-salary" step="any" id="salary" placeholder="Expected Salary ">
                    <input type="hidden" name="profile-img" value="<?php echo $row->	pro_img;?>">
                    <input type="hidden" name="uniqid" value="<?php echo $row->uniid;?>">
                    <input type="hidden" name="dob" value="<?php echo $row->dob;?>">
                    <input type="hidden" name="hometown" value="<?php echo $row->hometown;?>">
                    <input type="hidden" name="address" value="<?php echo $row->address;?>">
                    <input type="hidden" name="gender" value="<?php echo $row->gender;?>">
                    <input type="hidden" name="phone" value="<?php echo $row->phone;?>">
                    <input type="hidden" name="action" value="<?php echo $row->action;?>">
                <?php }?>
                <select name="send-to-admin" class="select-interviewer">
                    <option value="">Select To Admin</option>
                    <?php foreach($selectstaff as $s){?>
                    <option value="<?php echo $s->staffid;?>"><?php echo $s->firstname.' '.$s->lastname;?></option>
                    <?php } ?>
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