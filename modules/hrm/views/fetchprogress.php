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
        <table class="table-section">
          <tr>
            <th class="thead-title" rowspan="1" colspan="1">Candidate Name</th>
            <th class="thead-title" rowspan="1" colspan="1">theoretical Knowledge</th>
            <th class="thead-title" rowspan="1" colspan="1">Practical Knowledge</th>
             <th class="thead-title" rowspan="1" colspan="1">Overall Performance</th>
            <th class="thead-title" rowspan="1" colspan="1">Assigned From</th>
          </tr>
          <tr>
            <?php foreach ($fetchprogress as $row) {?>
            
            <td class="thead-title thead-name" rowspan="1" colspan="1"><?php echo $row->candidate_name;	?></td>
            
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->theory_know;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->practi_know;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->overall_perform;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->assignfrom;?></td>
          </tr>
         
          <?php }?>
        </table>
        <a type="button" href="<?php echo admin_url('hrm/updatedprogress/'.$this->uri->segment(4));?>" style="color:#ffffff; position:relative;top:20px; tex-align:center;background:#566de2; padding:10px 10px;">
         Update overall Progress</a>
    </div>
    
<?php init_tail(); ?>