<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>

<div class="tabs">
   
  <ul class="tabs-nav">
    <li><a href="#tab-1" class="nav-bar">All</a></li>
    <li><a href="#tab-2" class="nav-bar">Shortlisted</a></li>
    <li><a href="#tab-3" class="nav-bar">Selected</a></li>
  </ul>
  
  <div class="tabs-stage">
    <div id="tab-1">
        <table class="table-section">
          <tr>
            <th class="thead-title" rowspan="1" colspan="1">Image</th>
            <th class="thead-title" rowspan="1" colspan="1">Name</th>
            <th class="thead-title" rowspan="1" colspan="1">Email</th>
            <th class="thead-title" rowspan="1" colspan="1">Phone</th>
            <th class="thead-title" rowspan="1" colspan="1">Resume</th> 
            <th class="thead-title" rowspan="1" colspan="1">Apply for</th>
            <th class="thead-title" rowspan="1" colspan="1">Linked-in Url</th>
            <th class="thead-title" rowspan="1" colspan="1">Status</th>
            <th class="thead-title" rowspan="1" colspan="1">Edit Status / Delete</th>
          </tr>
          <tr>
            <?php foreach ($finduser as $row) {?>
            <td class="thead-title" rowspan="1" colspan="1"><img src="<?php echo base_url().'assets/images/profimg/'.$row->pro_img;?>" width="50px" height="60px"></td>
            <td class="thead-title thead-name" rowspan="1" colspan="1"><a href="<?php base_url();?>fetchsingledata/<?php echo $row->tbl_id;?>"><?php echo $row->fname.' '.$row->lname;?></a></td>
            
            <td class="thead-title" rowspan="1" colspan="1"><a href="mailto:<?php echo $row->email;?>"><i class="fa fa-envelope" aria-hidden="true"></i>Send Mail</a></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="tel:<?php echo $row->phone;?>"><?php echo $row->phone;?></a></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="<?php echo base_url().'assets/images/resume'.$row->resume;?>" download>Download</a></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->position;?></td>
             <td class="thead-title" rowspan="1" colspan="1"><p class="address-wrap"><a href="<?php echo $row->linkedinurl;?>" class="break-link"><i class="fa fa-linkedin-square"></i></a></p></td>
             
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $row->action;?></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="<?php echo base_url().'hrm/edit/'.$row->tbl_id;?>"><i class="fa fa-edit"></i></a>
            <a href="<?php echo base_url().'hrm/rowdelete/'.$row->tbl_id;?>"><i class="fa fa-shopping-basket" style="color:#fe0000"></i></a></td>
          
          </tr>
          <?php }?>
        </table>
    </div>
    <div id="tab-2">
        <table class="table-section">
          <tr>
            <th class="thead-title" rowspan="1" colspan="1">Image</th>
            <th class="thead-title" rowspan="1" colspan="1">Name</th>
            <th class="thead-title" rowspan="1" colspan="1">Email</th>
            <th class="thead-title" rowspan="1" colspan="1">Phone</th>
            <th class="thead-title" rowspan="1" colspan="1">Create an Interview</th> 
            <th class="thead-title" rowspan="1" colspan="1">Status</th>
            <th class="thead-title" rowspan="1" colspan="1">Edit Status</th>
          </tr>
          <tr>
            <?php foreach ($shortlist as $rows) {?>
            <td class="thead-title" rowspan="1" colspan="1"><img src="<?php echo base_url().'assets/images/profimg/'.$rows->pro_img;?>" width="50px" height="60px"></td>
            <td class="thead-title thead-name" rowspan="1" colspan="1"><?php echo $rows->fname.' '.$rows->lname;?></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="mailto:<?php echo $rows->email;?>"><i class="fa fa-envelope" aria-hidden="true"></i>Send Mail</a></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="tel:<?php echo $rows->phone;?>"><?php echo $rows->phone;?></a></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="<?php echo base_url().'hrm/createinterview/'.$rows->tbl_id;?>">Schedule Interview</a></td>
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $rows->action;?></td>
            <td class="thead-title" rowspan="1" colspan="1">
            <a href="<?php echo admin_url().'hrm/rowdelete/'.$rows->tbl_id;?>"><i class="fa fa-shopping-basket" style="color:#fe0000"></i></a>
            </td>
          </tr>
          <?php }?>
        </table>
    </div>
    <div id="tab-3">
        <table class="table-section">
          <tr>
            <th class="thead-title" rowspan="1" colspan="1">Image</th>
            <th class="thead-title" rowspan="1" colspan="1">Name</th>
            <th class="thead-title" rowspan="1" colspan="1">Email</th>
            <th class="thead-title" rowspan="1" colspan="1">Apply for</th>
            <th class="thead-title" rowspan="1" colspan="1">Experience</th>
            <th class="thead-title" rowspan="1" colspan="1">Current Salary</th>
            <th class="thead-title" rowspan="1" colspan="1">Expected Salary</th>
            <th class="thead-title" rowspan="1" colspan="1">Status</th>
          </tr>
          <tr>
            <?php foreach ($selected as $r) {?>
            <td class="thead-title" rowspan="1" colspan="1"><img src="<?php echo base_url().'assets/images/profimg/'.$r->profile_img;?>" width="50px" height="60px"></td>
            <td class="thead-title thead-name" rowspan="1" colspan="1"><?php echo $r->candiname;?></td>
            <td class="thead-title" rowspan="1" colspan="1"><a href="mailto:<?php echo $r->email;?>"><i class="fa fa-envelope" aria-hidden="true"></i>Send Mail</a></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $r->position;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><?php echo $r->experience;?></td>
              <td class="thead-title" rowspan="1" colspan="1"><p class="current-salary-salary"><?php echo $r->current_salary;?></p></td>
             <td class="thead-title" rowspan="1" colspan="1"><p class="expected-salary"><?php echo $r->expect_salary;?></p></td>
            <td class="thead-title" rowspan="1" colspan="1"><?php echo $r->action;?></td>
            
          
          </tr>
          <?php }?>
        </table>
    </div>
    </div>
    </div>
    <?php init_tail(); ?>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script>
        jQuery(document).ready(function($) {
    $('.tabs-stage > div').hide(); 
    $('.tabs-stage > div:first').show();// Hide all tab content
    $('.tabs-nav li:first').addClass('tab-active'); // Set the first tab as active

    // Function to handle tab display
    function displayTab(tabId) {
        $('.tabs-nav li').removeClass('tab-active');
        $('a[href="#' + tabId + '"]').parent().addClass('tab-active');
        $('.tabs-stage > div').hide();
        $('#' + tabId).show();
    }

    // Change tab class and display content
    $('.tabs-nav a').on('click', function(event) {
        event.preventDefault();
        var tabId = $(this).attr('href').substring(1); // Get the tab ID
        displayTab(tabId);
    });

    // Check if the URL contains the hash for tab-2 and display it on page load
    var hash = window.location.hash;
    if (hash === '#tab-2') {
        displayTab('tab-2');
    }else if(hash === '#tab-3'){
        displayTab('tab-3');
    }
});
    </script>