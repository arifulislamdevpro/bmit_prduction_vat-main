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
                                 <h4 class="text-dark">Customer</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Customer</h4> 
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="customerForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url('Customers/create'); ?>" id="customerForm">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="customer_name" id="customer_name" value="<?=set_value('customer_name'); ?>" placeholder="Customer Name" >
                                       <span class="messages text-danger">
                                       <?php echo form_error('customer_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Email :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="email" id="email" value="<?=set_value('email'); ?>" placeholder="Customer Email">
                                       <span class="messages text-danger">
                                       <?php echo form_error('email');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Phone :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info"  name="phone" id="phone" value="<?=set_value('phone'); ?>" placeholder="Customer Phone Number">
                                       <span class="messages text-danger">
                                       <?php echo form_error('phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label" for="customer_type">Customer Type</label>
                                    <div class="col-sm-4">
                                       <input type="radio" name="customer_type" checked="checked" class="customer_type" id="local_customer" value="1" /> 
                                       <label for="local_customer">Local</label>
                                       <input type="radio" name="customer_type" id="foreign_customer" class="customer_type" value="2" />
                                       <label for="foreign_customer"> Foreign</label>
                                    </div>
                                 </div>
                                <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Country :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control select2" id="countery_id"  name="countery_id" tabindex="5">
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
                                       <?php echo form_error('countery_id');?>
                                       </span>
                                    </div> 
                                    <label class="col-sm-1 col-form-label">Address :</label>
                                    <div class="col-sm-4">
                                       <textarea name="c_address" id="c_address" class="form-control form-control-info" cols="30" rows="2"></textarea>
                                       <span class="messages text-danger">
                                       <?php echo form_error('c_address');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> BIN/NID :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="c_bin_nid" id="c_bin_nid" class="form-control c_bin_nid" value="<?=set_value('c_bin_nid'); ?>" placeholder="BIN or NID">
                                       <p id="error" style="color:#990000;"></p>
                                       <span class="messages text-danger">
                                       <?php echo form_error('c_bin_nid');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">TIN :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="c_tin" id="c_tin" class="form-control" value="<?=set_value('c_tin'); ?>" placeholder="TIN Number">
                                       <span style="font-size:14px;">If Customer type is local then BIN/NID or TIN must be submitted.</span><br>
                                       <span style="font-size:14px;">If Customer type is Foreign then no need BIN/NID or TIN.</span>
                                       <span class="messages text-danger">
                                       <?php echo form_error('c_tin');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Shipping Country :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control select2" id="shipping_countery_id"  name="shipping_countery_id" tabindex="5">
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
                                       <?php echo form_error('shipping_countery_id');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Shipping Address :</label>
                                    <div class="col-sm-4">
                                       <textarea name="shipping_address" id="shipping_address" class="form-control " cols="30" rows="2"></textarea>
                                       <span class="messages text-danger">
                                       <?php echo form_error('shipping_address');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat add_customer" id="add" name="customerSubmit" value="Submit">
                                       <a href="<?php echo base_url();?>Customers/" class="btn btn-danger btn-flat">Cancel</a>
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
         var bin_nid = $(".c_bin_nid").val();
         var tin     = $("#c_tin").val();
         var c_type  = $('input[name="customer_type"]:checked').val();
         if(c_type == 1){
           var empt = document.forms["customerForm"]["c_bin_nid"].value;
           if (empt == "")
           {
             error.textContent = "Please enter a BIN/NID"                           
             return false;
           }
         }
         else{
           customerForm.submit();
         }
                   
       });
   });
   
   
</script>