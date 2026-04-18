<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
//   echo $customerdata->customer_name;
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
                                 <h4 class="text-dark">Sale Center Edit</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Edit Sale Center
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="customerForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url(); ?>SalesCenter/update" id="SaleCenterForm">
                                
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Name : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="text" value="<?php echo $sale_center->sc_name ?>" id="sc_name" name="sc_name"  class="form-control form-control-info" required>
                                       <input type="hidden" class="form-control form-control-info" name="sc_id" id="sc_id" value="<?php echo $sale_center->id; ?>">
                                       <span class="messages">
                                       <?php echo form_error('sc_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Email : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="email" value="<?php echo $sale_center->sc_email ?>" id="sc_email" name="sc_email" class="form-control form-control-info" required>
                                       <span class="messages">
                                       <?php echo form_error('sc_email');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Phone : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <input type="text" value="<?php echo $sale_center->sc_phone ?>" id="sc_phone" name="sc_phone" class="form-control form-control-info" >
                                       <span class="messages">
                                       <?php echo form_error('sc_phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Address : <span class="text-danger">*</span></label>
                                    <div class="col-sm-4">
                                       <textarea name="sc_address" id="sc_address" class="form-control form-control-info" required><?php echo $sale_center->sc_address; ?></textarea>
                                       <span class="messages">
                                       <?php echo form_error('sc_address');?>
                                       </span>
                                    </div>
                                 </div>

                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat" id="btn" name="customerSubmit" value="Submit">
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