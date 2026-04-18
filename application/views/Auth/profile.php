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
                                 <h4 class="text-dark">Profile</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-md-3">
                     <div class="card" style="padding-bottom: 100px;">
                        <div class="card-header">
                           <h4> Profile</h4>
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
                           <hr>
                           <ul class="nav nav-pills nav-stacked" style="margin: 1%;">
                              <center>
                                 <a href="<?php echo base_url();?>Users/change_password" class="btn btn-info btn-flat">Change Password</a>
                              </center>
                           </ul>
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
                                 <h3> Profile Details </h3>
                              </strong>
                           </center>
                        </div>
                        <!-- /.box-header -->
                        <!-- form start -->
                        <form action="<?php echo base_url();?>Users/edit" method="post" id="profileForm" class="form-horizontal" name="profileForm" enctype="multipart/form-data">
                           <input type="hidden" value="<?php echo $this->session->userdata("user_id");?>" name="id">
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="fname">First Name <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="text" placeholder="First Name" class="form-control" id="fname" name="fname" value="<?php echo $user->first_name;?>" onblur='chkEmpty("profileForm","fname","Please Enter First Name");'>
                                 <span id="name" style="color: red"><?php echo form_error('fname');?></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="lname">Last Name <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="text" placeholder="Last Name" class="form-control" id="lname" name="lname" value="<?php echo $user->last_name;?>" onblur='chkEmpty("profileForm","lname","Please Enter Last Name");'>
                                 <span id="val_loc_code" style="color:red"><?php echo form_error('lname');?></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label class="col-sm-2 control-label require" for="email"> Email <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="text" placeholder="Email" id="email" class="form-control" name="email" value="<?php echo $user->email;?>">
                                 <span style="color: red"></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <div class="form-group row">
                              <label class="col-sm-2 control-label" for="user_phone">Phone <span class="text-danger"> *</span></label>
                              <div class="col-sm-6">
                                 <input type="text" placeholder="Phone" class="form-control" name="user_phone" value="<?php echo $user->user_phone;?>" id="user_phone" onblur='chkEmpty("profileForm","phone","Please Enter Phone Number");'>
                                 <span style="color: red"></span>
                                 <p style="color:#990000;"></p>
                              </div>
                           </div>
                           <?php endforeach ?>
                           <div class="form-group row">
                              <label class="col-md-2 control-label">
                                 Profile 
                              </label>
                              <div class="col-md-6">
                                 <div class="custom-file">
                                    <input type="file" class="custom-file-input" name="pro_img"  id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                                    <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                    <p class="help-block">Images only (image/*)</p>
                                 </div>
                              </div>
                           </div>
                           <!-- /.box-body -->
                           <div class="box-footer">
                              <center>
                                 <input class="btn btn-info btn-flat" type="submit" name="btnSubmit" value="Submit" id="btnSubmit">
                                 <a href="<?php echo base_url('Users/');?>" class="btn btn-danger btn-flat">Cancel</a>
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
<?php $this->load->view('layouts/footer'); ?>
<script>
   // Add the following code if you want the name of the file appear on select
   $(".custom-file-input").on("change", function() {
     var fileName = $(this).val().split("\\").pop();
     $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
   });
</script>