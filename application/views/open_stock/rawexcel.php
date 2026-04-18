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
                                 <h4 class="text-dark">Raw Materials Opening_stock</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Opening Stock</h4> 
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="ItemForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url('Opening_stock/excelUpload'); ?>"  enctype="multipart/form-data">
                                 <div class="form-group row">
                                    <div class="col-sm-4">
                                       <input type="file" class="custom-file-input form-control-sm" name="exl_file" id="exl_file" required>
                                       <label class="custom-file-label">Choose Excel/CSV File</label>
                                       <span class="messages text-danger">
                                       <?php echo form_error('exl_file');?>
                                       </span>
                                    </div>
                                    
                                    <div class="col-sm-2">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat add_Item" id="add" name="ItemSubmit" value="Submit">
                                       <a href="<?php echo base_url();?>Cpccode/" class="btn btn-danger btn-flat">Cancel</a>
                                    </center>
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
</div>    
<?php $this->load->view('layouts/footer'); ?>
