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
                                 <h4 class="text-dark">Supplier</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Supplier</h4>
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="supplierForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url('Suppliers/create'); ?>" id="supplierForm">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="supplier_name" id="supplier_name" value="<?=set_value('supplier_name'); ?>" placeholder="Supplier Name">
                                       <span class="messages text-danger">
                                       <?php echo form_error('supplier_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Email :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="email" id="email" value="<?=set_value('email'); ?>" placeholder="Supplier Email">
                                       <span class="messages text-danger">
                                       <?php echo form_error('email');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Phone :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info"  name="phone" id="phone" value="<?=set_value('phone'); ?>" placeholder="Supplier Phone Number">
                                       <span class="messages text-danger">
                                       <?php echo form_error('phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label" for="supplier_type">Supplier Type</label>
                                    <div class="col-sm-4">
                                       <input type="radio" name="supplier_type" class="supplier_type" checked="checked" id="local_supplier" value="1" > 
                                       <label for="local_supplier">Local</label>
                                       <input type="radio" name="supplier_type" class="supplier_type" id="foreign_supplier" value="2">
                                       <label for="foreign_supplier"> Foreign</label>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Country :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control select2" id="country_id"  name="country_id" tabindex="5">
                                          <option value="">
                                             Select Country
                                          </option>
                                          <?php 
                                             if(isset($country)){
                                               foreach ($country as $value) {?>
                                          <option value="<?php echo $value->id;?>"><?php echo $value->country_name;?></option>
                                          <?php }} ?>
                                       </select>
                                       <span class="messages text-danger">
                                       <?php echo form_error('country_id');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Address :</label>
                                    <div class="col-sm-4">
                                       <textarea name="s_address" id="s_address" class="form-control form-control-info" cols="30" rows="2"></textarea>
                                       <span class="messages">
                                       <?php echo form_error('s_address');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> BIN/NID :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="s_bin_nid" id="s_bin_nid" class="form-control" value="<?=set_value('s_bin_nid'); ?>" placeholder="BIN or NID">
                                       <p id="error" style="color:#990000;"></p>
                                       <span class="messages text-danger">
                                       <?php echo form_error('s_bin_nid');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">TIN :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="s_tin" id="s_tin" class="form-control " placeholder="TIN Number">
                                       <span style="font-size:14px;">If supplier type is local then BIN/NID or TIN must be submitted.</span><br>
                                       <span style="font-size:14px;">If supplier type is Foreign then no need BIN/NID or TIN.</span>
                                       <span class="messages">
                                       <?php echo form_error('s_tin');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat" id="add" name="SupplierSubmit" value="Submit">
                                       <a href="<?php echo base_url();?>Suppliers/" class="btn btn-danger btn-flat">Cancel</a>
                                    </center>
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
</div>
<?php $this->load->view('layouts/footer'); ?>
<script type="text/javascript">
   $(document).ready(function() {
       $("#add").click(function(){
      
         var s_type  = $('input[name="supplier_type"]:checked').val();
         if(s_type == 1){
           var empt = document.forms["supplierForm"]["s_bin_nid"].value;
           if (empt == "")
           {
             error.textContent = "Please enter a BIN/NID"                           
             return false;
           }
         }
         else{
           supplierForm.submit();
         }
                   
       });
   });
   
   
</script>