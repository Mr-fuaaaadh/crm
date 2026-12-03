<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<!-- Student Profile -->
<center>
    <?php foreach($singledatas as $row){?>
<div class="student-profile py-4">
  <div class="container">
    <div class="row">
        
      <div class="col-lg-4">
        <div class="card shadow-sm">
          <div class="card-header bg-transparent text-center">
            <img class="profile_img" src="<?php echo base_url();?>assets/images/profimg/<?php echo $row->pro_img;?>" alt="">
            <h3><?php echo $row->fname.' '. $row->lname;?></h3>
          </div>
          <div class="card-body">
            <p class="mb-0"><strong class="pr-1">
                <a href="<?php echo $row->	linkedinurl;?>" style="color:#ffffff"><i class="fa fa-linkedin"></i></strong></a>
            <a href="tel:<?php echo $row->phone;?>"><strong class="pr-1"><i class="fa fa-phone"></i></strong></a>
            <a href="mailto:<?php echo $row->email;?>"><strong class="pr-1"><i class="fa fa-envelope" aria-hidden="true"></i></strong></a>
            </p>
          </div>
        </div>
      </div>
      <div class="col-lg-8">
        <div class="card shadow-sm">
          <div class="card-header bg-transparent border-0">
            <h3 class="mb-0"><i class="far fa-clone pr-1"></i>General Information</h3>
          </div>
          <div class="card-body pt-0">
            <table class="table table-bordereds">
                
              <tr>
                <th width="30%">Age</th>
                <td width="2%">:</td>
                <?php
                $current_date = date('d-m-Y');
                    $birthdate = new DateTime($row->dob);
                    $today = new DateTime();
                    $age = $today->diff($birthdate)->y;?>
                <td><?php echo $age.' Yrs ' ;?></td>
              </tr>
              <tr>
                <th width="30%">Date Of Birth	</th>
                <td width="2%">:</td>
                <td><?php echo $row->dob;?></td>
              </tr>
              <tr>
                <th width="30%">Gender</th>
                <td width="2%">:</td>
                <td><?php echo $row->gender;?></td>
              </tr>
              <tr>
                <th width="30%">Phone Number</th>
                <td width="2%">:</td>
                <td><a href="tel:<?php echo $row->phone;?>"><?php echo $row->phone;?></a></td>
              </tr>
              <tr>
                <th width="30%">Email</th>
                <td width="2%">:</td>
                <td><a href="mailto:<?php echo $row->email;?>"><?php echo $row->email;?></a></td>
              </tr>
              <tr>
                <th width="30%">Experience</th>
                <td width="2%">:</td>
                <td><?php echo $row->experience;?></td>
              </tr>
              <tr>
                <th width="30%">Current Salary</th>
                <td width="2%">:</td>
                <td><?php echo $row->salary;?></td>
              </tr>
              <tr>
                <th width="30%">Applying Position</th>
                <td width="2%">:</td>
                <td><?php echo $row->position;?></td>
              </tr>
              <tr>
                <th width="30%">Hometown</th>
                <td width="2%">:</td>
                <td><?php echo $row->hometown;?></td>
              </tr>
              <tr>
                <th width="30%">Address</th>
                <td width="2%">:</td>
                <td><?php echo $row->address;?></td>
              </tr>
             
              <tr>
                <th width="30%">Ready to relocate</th>
                <td width="2%">:</td>
                <td><?php echo $row->relocate;?></td>
              </tr>
              
            </table>
          </div>
        </div>
      </div>
     
    </div>

  </div>
</div>
     <?php }?>
</center>
<?php init_tail(); ?>