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
     
            <?php foreach ($fetchprogress as $row) {?>
            <h4> Assigned From :- <?php echo $row->assignfrom;?></h4>
            <h5>Candidate Name:- <?php echo $row->candidate_name;	?></h5>
            
            <span class="thead-title">Thoratical Knowledge is <?php echo $row->theory_know;?> and </span>
               
            <span class="thead-title">Thoratical Knowledge is <?php echo $row->practi_know;?></span>
              <p><?php echo $row->overall_perform;?></div>
              </p>
              
         
          <?php }?>
           <a type="button" href="<?php echo admin_url('hrm/updatedprogress/'.$this->uri->segment(4));?>" target="_blank" style="color:#ffffff; position:relative;top:20px; tex-align:center;background:#566de2; padding:10px 10px;">
         Update overall Progress</a>
    </div>
    
<?php init_tail(); ?>