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
                                 <h4 class="text-dark">Permission</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Edit Permission</h4> 
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('Userrole/update')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Permission Name :</label>
                                 <div class="col-sm-4">
                                    <?php foreach($user_role as $value): ?>
                                    <input type="text" class="form-control" name="role_name" id="role_name" value="<?php echo $value->role_name;?>" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('role_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Display Name :</label>
                                 <div class="col-sm-4">
                                    <input type="text" class="form-control" name="description" id="description" value="<?php echo $value->description;?>" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('description');?>
                                    </span>
                                 </div>
                              </div>
                              <?php endforeach; ?>
                              <?php foreach ($roles as $rol) { ?>
                              <input type="hidden" name="role_id" value="<?php echo $rol->userroll_id;?>">
                              <?php }?>
                              <br>
                              <br>
                              <div class="row">
                                 <div class="col-md-12">
                                    <h3>
                                       Permissions
                                    </h3>
                                 </div>
                              </div>
                              <br>
                              <br>
                              <br>
                              <div class="row">
                                 <div class="col-sm-12 checkbox-color checkbox-primary">
                                    <input type="checkbox" name="test" id="test" value=""> <label for="test">Check All</label>
                                 </div>
                              </div>
                              <br>
                              <div class="row">
                                 <?php foreach ($permission as $parmition) {?>
                                 <div class="col-sm-3 checkbox-color checkbox-primary">
                                    <input type="checkbox" name="permission[]" id="<?php echo $parmition->id;?>" value="<?php echo $parmition->id;?>" <?php foreach ($roles as $r) {
                                       if($r->permission_id == $parmition->id){ echo 'checked="checked"';}}?>>&nbsp;&nbsp;&nbsp;
                                    <label for="<?php echo $parmition->id;?>"><?php echo $parmition->display_name;?></label>
                                 </div>
                                 <?php } ?>
                                 <span style="font-size:20px;"></span>
                                 <p style="color:#990000;"></p>
                              </div>
                              <div class="form-group row mt-5 align-content-center">
                                 <div class="col-sm-12">
                                    <button type="submit" name="rolesubmit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('Userrole');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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
<script type="text/javascript">
   $(document).ready(function(){
     $("input[name='rolesubmit']").click(function(e){
       var role=chkEmpty("role","role_name","Please Enter Role Name");
       var desc=chkEmpty("role","description","Please Enter Description");
       
       if((role + desc) < 1){
         role.submit();
         return true;
       }else{
         return false;
       }
     });
   
     $("#test").click(function(){
       $('input:checkbox').not(this).prop('checked', this.checked);
     });
   });
   
   
</script>