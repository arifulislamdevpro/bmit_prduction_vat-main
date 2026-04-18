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
                                 <h4 class="text-dark">Sales Center</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if($this->session->flashdata('error')){?>
                  <div class="col-12 alert alert-danger alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('error')?>
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <?php } ?>
                  
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Sales Center</h4> 
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="customerForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url('SalesCenter/create'); ?>" id="SaleCenterForm">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> User Name : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" id="sc_name" name="sc_name" value="<?=set_value('sc_name'); ?>" placeholder="Sales Center Name">
                                       <span class="messages text-danger">
                                       <?php echo form_error('sc_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label"> Email : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="email" class="form-control form-control-info" name="sc_email" id="sc_email" value="<?=set_value('sc_email'); ?>" placeholder="Sales Center Email" required>
                                       <span class="messages text-danger">
                                       <?php echo form_error('sc_email');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Phone : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info"  name="sc_phone" id="sc_phone" value="<?=set_value('sc_phone'); ?>" placeholder="Sales Center Phone Number" required>
                                       <span class="messages text-danger">
                                       <?php echo form_error('sc_phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label"> Address : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <textarea name="sc_address" id="sc_address" class="form-control form-control-info" cols="30" rows="2" required></textarea>
                                       <span class="messages text-danger">
                                       <?php echo form_error('sc_address');?>
                                       </span>
                                    </div>
                                 </div>
                                
                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat add_customer" id="add" name="customerSubmit" value="Submit">
                                       <a href="<?php echo base_url('SalesCenter');?>" class="btn btn-danger btn-flat">Cancel</a>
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