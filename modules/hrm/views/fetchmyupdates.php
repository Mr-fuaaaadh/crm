<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<div class="tabs">
   
   <ul class="tabs-navs-bar">
    <li><a href="#tab-1" class="nav-bar"></a></li>
    <li><a href="#tab-2" class="nav-bar"></a></li>
    <li><a href="#tab-3" class="nav-bar"></a></li>
  </ul>
   <div class="tabs-stage">
    <div id="tab-1">
        <?php foreach($fetchupdates as $row){?>
      <h3><?php echo $row->assignfrom;?></h3>  
      <h6>Candidate Name : <?php echo $row->candidate_name;?></h6>  
        <span>Theoratical Knowledge is <?php echo $row->theory_know;?> and</span>
        <span>Practical Knowledge is <?php echo $row->practi_know;?></span>
        <p><?php echo $row->overall_perform;?></p>
        <?php }?>
    </div>
    
<?php init_tail(); ?>