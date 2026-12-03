<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<center>
    
    
     <div class="tabs">
   
  <ul class="tabs-nav">
    <li><a href="#tab-1" class="nav-bar"></a></li>
    <li><a href="#tab-2" class="nav-bar"></a></li>
    <li><a href="#tab-3" class="nav-bar"></a></li>
  </ul>
  
  <div class="tabs-stage">
    <div id="tab-1">
        <table class="table-section">
          
  <tr>
   <th class="thead-title" rowspan="1" colspan="1">Job Post</th>
    <th class="thead-title" rowspan="1" colspan="1">short Description</th>
    <th class="thead-title" rowspan="1" colspan="1">Full Description</th>
    <th class="thead-title" rowspan="1" colspan="1">Action</th>
  </tr>
  <?php foreach ($editjob as $e): ?>
  <tr>
    <td class="thead-title" rowspan="1" colspan="1"><h6><?php echo $e->job_title; ?></h6></td>
    <td class="thead-title" rowspan="1" colspan="1"><?php echo $e->short_description; ?></td>
    <td class="thead-title" rowspan="1" colspan="1"><?php echo $e->long_description; ?></td>
    <?php

 ?>
<?php $admin_id= get_staff_user_id();?>
    <td class="thead-title" rowspan="1" colspan="1"><?php if(!empty(has_permission('hrm','','edit_post')) && $admin_id==1){?><a href="<?php echo admin_url(); ?>hrm/editbyid/<?php echo $e->open_id; ?>"><i class="fa fa-edit"></i></a><?php }?>

<?php if(!empty(has_permission('hrm','','delete_post')) && $admin_id==3){?><a href="<?php echo admin_url(); ?>hrm/deletebyid/<?php echo $e->open_id; ?>"><i class="fa fa-trash-o"></i></a><?php } ?></td>
  </tr>
      <?php endforeach; ?>
            
           
        </div>

</center>

<?php init_tail(); ?>