<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<center>
    <div class="tabs">
   
  <ul class="tabs-navs-bar">
    <li><a href="#tab-1" class="nav-bar"></a></li>
    <li><a href="#tab-2" class="nav-bar"></a></li>
    <li><a href="#tab-3" class="nav-bar"></a></li>
  </ul>
  
  <div class="tabs-stage">
    <div id="tab-1">
        <h4>Assigned Interviews</h4>
 <table class="table-section">
          <tr>
            <th class="thead-title" rowspan="1" colspan="1">Candidate Name</th>
            <th class="thead-title" rowspan="1" colspan="1">Date Of Interview</th>
            <th class="thead-title" rowspan="1" colspan="1">Time Of Interview</th>
            <th class="thead-title" rowspan="1" colspan="1">Assign from</th>
            <th class="thead-title" rowspan="1" colspan="1">Update Status</th>
            <th class="thead-title" rowspan="1" colspan="1">Edit Status / Delete</th>
          </tr>
          <?php
            foreach($this->hrm_model->fetch_candidates() as $row)  {?>
          <tr>
           
            <td class="thead-title thead-name" rowspan="1" colspan="1"><?php echo $row->candidatename;?></td>
            
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->dateofinterview;?></td>
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->timeofinterview;?></td>
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->from_name;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><a href="<?php echo admin_url().'hrm/updateprogress/'.$row->unique_id;?>" style="color:#ffffff; background:#566de2; padding:5px 10px;">Update Progress</a></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="<?php echo base_url().'hrm/edit/'.$row->tbl_id;?>"><i class="fa fa-edit"></i></a>
            <a href="<?php echo base_url().'hrm/rowdelete/'.$row->tbl_id;?>"><i class="fa fa-shopping-basket" style="color:#fe0000"></i></a></td>
          
          </tr>
        <?php }?>
        </table>
        </div>
</center>


<?php init_tail(); ?>