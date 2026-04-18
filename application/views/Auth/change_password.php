<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/nav'); ?>
<div class="pcoded-content">
   <div class="pcoded-inner-content">
      <div class="main-body">
         <div class="page-wrapper">
            <div class="page-body">
               <div class="row">
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row align-items-end">
                              <div class="col-8">
                                 <h4 class="text-dark">Change Password</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="card" style="padding-bottom: 100px;">
                        <div class="card-header">
                           <h4>Change Password</h4>
                        </div>
                        <div class="box-body no-padding" style="display: block;">
                           <ul class="nav nav-pills nav-stacked" style="margin: 15%;">
                              <?php foreach($user as $user): ?>
                              <?php
                                 if(isset($user->pro_img))
                                 {
                                 ?>
                              <img src="<?php echo base_url();?>assets/images/<?php echo $user->pro_img;?>" class="img-circle" class="img-responsive" height="50%" width="85%">
                              <?php
                                 }
                                 else{
                                 ?>
                              <img src="<?php echo base_url();?>assets/logo/user.png" class="img-circle" alt="User Image" class="img-responsive" height="80%" width="80%">  
                              <?php }?>
                           </ul>
                           <?php endforeach; ?>
                        </div>
                        <!-- /.box-body -->
                     </div>
                  </div>
                  <!-- /.col -->
                  <div class="col-md-9">
                     <div class="box-body box-info" style="margin-left: 90px;">
                        <div class="card-header" style="margin-bottom: 10px;">
                           <center>
                              <strong>
                                 <h3> Set New Password </h3>
                              </strong>
                           </center>
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        <form action="<?php echo base_url();?>Users/update" method="post" id="profileForm" class="form-horizontal" name="profileForm">
                           <input type="hidden" value="<?php echo $this->session->userdata('user_id');?>" name="id">
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="old">Old Password  <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="password" placeholder="Old Password" class="form-control" id="old" name="old" onblur='chkEmpty("profileForm","old","Please Enter Old Password");'>
                                 <span id="name" style="color: red"><?php echo form_error('old');?></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="new">New Password (at least 8 characters long): <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="password" placeholder="New Password" class="form-control" id="new" name="new"  onblur='chkEmpty("profileForm","new","Please Enter New Password");'>
                                 <span id="val_loc_code" style="color:red"><?php echo form_error('new');?></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="new_confirm"> Confirm Password <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="password" placeholder="Confirm Password" id="new_confirm" class="form-control" name="new_confirm"  onblur='chkEmpty("profileForm","new_confirm","Please Enter New Password");'>
                                 <span style="color: red"><?php echo form_error('new_confirm');?></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <!-- /.box-body -->
                           <div class="box-footer">
                              <center>
                                 <input class="btn btn-info btn-flat" type="submit" name="btnSubmit" value="Submit" id="btnSubmit">
                                 <a href="" class="btn btn-danger btn-flat">Cancel</a>
                              </center>
                           </div>
                           <!-- /.box-footer -->
                        </form>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>