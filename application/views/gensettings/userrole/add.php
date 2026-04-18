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
                                 <h4 class="text-dark">User-Role</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Role</h4> 
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('Userrole/create')?>" method="post" id="role" name="userrole" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Role Name :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="role_name" id="role_name" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('role_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Description :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="description" id="description" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('description');?>
                                    </span>
                                 </div>
                              </div>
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
                                 <?php foreach ($permission as $value) {?>
                                 <div class="col-sm-3 checkbox-color checkbox-primary">
                                    <input type="checkbox" name="permission[]" id="<?php echo $value->id;?>" value="<?php echo $value->id;?>" class="">
                                    <label for="<?php echo $value->id;?>"><?php echo $value->display_name;?></label>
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
   
    $("#test").click(function(){
         $('input:checkbox').not(this).prop('checked', this.checked);
     });
   
     $("input[name='rolesubmit']").click(function(e){
         checked = $("input[type=checkbox]:checked").length;
         if (checked == 0)
         {
           var chk = 1;
           alert('Select at least one Permission');
         } 
         else
         {
           var chk = 0;
         }
         if((chk) < 1){
           userrole.submit();
           return true;
         }else{
           
           return false;
         }
     });   
   });
   
</script>