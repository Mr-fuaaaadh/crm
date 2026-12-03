<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div id="wrapper">
    <div class="content-section">
        <div class="row">
           <center>
        <?php echo form_open('hrm/schedulenow/'.$fetchnow->tbl_id, array('autocomplete' => 'off')); ?>
         <div class="from-wrap">
            
            <input type="text" name="candidate_name" placeholder="Candidate Name" value="<?php echo $interview->fname.' '.$interview->lname;?>">
             
        
            <input type="text" name="dateofinterview" id="datepicker" placeholder="Date Of interview">
       
       
            <input type="text" class="timepicker" id="timepicker" name="time-of-interview">
            <input type="hidden" name="position" value="<?php echo $interview->position;?>">
            <input type="hidden" name="candidatemail" value="<?php echo $interview->email;?>">
            <select name="from-assign" class="select-interviewer" id="from-assign" >
                <option value="">Assigned From</option>
                <?php foreach ($fetch_interviewer as $rows){?>
                <option value="<?php echo $rows->staffid;?>"><?php echo $rows->firstname.' '.$rows->lastname;?></option>
                <?php }?>
            </select>
        <div>
            <select name="select-interviewer[]" class="select-interviewer" multiple size="6" id="staff-assign">
                <option value="">Select Interviewer</option>
                <?php foreach ($fetch_interviewer as $rows){?>
                <option value="<?php echo $rows->staffid;?>"><?php echo $rows->firstname.' '.$rows->lastname;?></option>
             <?php } ?>
            </select>
            </div>
            <input type="hidden" name="uniqid" value="<?php echo $interview->uniid;?>">
             <input type="hidden" name="chosen_name" id="chosen_name" value="">
           <input type="hidden" name="chose_name" id="chose_name" value="">
        </div>
        <button type="submit" class="submit-btn">Submit</button>
    <?php echo form_close(); ?> 
</center>
        </div>
    </div>
</div>

 <?php init_tail(); ?>
 <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
 <script>
document.addEventListener("DOMContentLoaded", function () {
  flatpickr("#datepicker", {
    dateFormat: "d-m-Y",
  });

  flatpickr("#timepicker", {
    enableTime: true,
    noCalendar: true,
    dateFormat: "h:i K",
    defaultDate: "06:00",
    minuteIncrement: 30,
  });
});
$(document).ready(function() {
        $('#from-assign').change(function() {
            var selectedName = $("#from-assign option:selected").text();
            $('#chosen_name').val(selectedName);
        });
        
    });

</script>
