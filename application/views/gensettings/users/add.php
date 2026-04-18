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
                                 <h4 class="text-dark">Employee</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           <h4>Add New User</h4>
                        </div>
                        <div class="card-block">

                       

                           <form action="<?php echo base_url('Users/create')?>" method="post" enctype="multipart/form-data">
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">First Name :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="first_name" id="first_name" value="<?php echo set_value('first_name'); ?>">
                                    <span class="messages text-danger">
                                    <?php echo form_error('first_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">Last Name :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="last_name" id="last_name" value="<?php echo set_value('last_name'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('last_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">Phone :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="user_phone" id="user_phone" value="<?php echo set_value('user_phone'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('user_phone');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">Email :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="email" id="email" value="<?php echo set_value('email'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('email');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">NID :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="user_nid" id="user_nid" value="<?php echo set_value('user_nid'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('user_nid');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">NID Image :</label>
                                 <div class="col-sm-6">
                                    <div class="custom-file">
                                       <input type="file" class="custom-file-input form-control" name="nid_scan" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                                       <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                    </div>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">User Name :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" name="user_name" id="user_name" value="<?php echo set_value('user_name'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('user_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">Password :</label>
                                 <div class="col-sm-6">
                                    <input type="password" class="form-control" name="password" id="password" value="<?php echo set_value('password'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('password');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">Profile Image :</label>
                                 <div class="col-sm-6">
                                    <div class="custom-file ">
                                       <input type="file" class="custom-file-input form-control-sm" name="pro_img" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                                       <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                    </div>
                                 </div>
                              </div>
                              <div class="form-group row" >
                                 <label class="col-sm-1">User Type</label>
                                 <div class="col-sm-6">
                                    <div class="form-radio">
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="user_type" id="user_type" value="corporate" checked="checked">
                                          <i class="helper"></i>Corporate
                                          </label>
                                       </div>
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="user_type" id="user_type" value="salescenter">
                                          <i class="helper"></i>Sales Center
                                          </label>
                                       </div>
                                    </div>
                                    <span class="messages"></span>
                                 </div>
                              </div>
                              <div class="form-group row" id="s_list">
                                 <label class="col-sm-1 col-form-label">Sales Center List :</label>
                                 <div class="col-sm-6">
                                    <select name="sales_c_id"  class="form-control form-control-default select2 col-sm-12">
                                       <?php foreach ($salescenter as $row): ?>
                                       <option value="<?php echo $row->id; ?>"> 
                                          <?php echo $row->sc_name; ?>
                                       </option>
                                       <?php endforeach;?>  
                                    </select>
                                 </div>
                              </div>

                              <div class="form-group row">
                                 <label class="col-sm-1 col-form-label">User Role :</label>
                                 <div class="col-sm-6">
                                    <select name="role_id" class="form-control form-control-default select2 col-sm-12">
                                       <?php foreach ($userrole as $row): ?>
                                       <option value="<?php echo $row->id; ?>"> 
                                          <?php echo $row->role_name; ?>
                                       </option>
                                       <?php endforeach;?>  
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-1">Status</label>
                                 <div class="col-sm-6">
                                    <div class="form-radio">
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="0" checked="checked">
                                          <i class="helper"></i>Active
                                          </label>
                                       </div>
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="1">
                                          <i class="helper"></i>Inactive
                                          </label>
                                       </div>
                                    </div>
                                    <span class="messages"></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2"></label>
                                 <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('Users');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
                                 </div>
                              </div>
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
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>
<script>
   // Add the following code if you want the name of the file appear on select
   $(".custom-file-input").on("change", function() {
   var fileName = $(this).val().split("\\").pop();
   $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
   });

   $('#s_list').attr('hidden',true);

   $("input[name=user_type]").change(function () {
      var center = $("input[name=user_type]:checked").val();
           if(center == "salescenter"){
             $('#s_list').attr('hidden',false);
           }
           else{$('#s_list').attr('hidden',true);}

    });


  
</script>