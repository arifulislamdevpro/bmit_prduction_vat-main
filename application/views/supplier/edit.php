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
                           Supplier Details
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="supplierForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url(); ?>Suppliers/update" id="supplierForm">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="supplier_name" id="supplier_name" value="<?php echo $supplierdata->supplier_name; ?>">
                                       <input type="hidden" class="form-control form-control-info" name="supplier_id" id="supplier_id" value="<?php echo $supplierdata->id; ?>">
                                       <span class="messages">
                                       <?php echo form_error('supplier_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Email :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info" name="email" id="email" value="<?php echo $supplierdata->email; ?>">
                                       <span class="messages">
                                       <?php echo form_error('email');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Phone :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-info"  name="phone" id="phone" value="<?php echo $supplierdata->phone; ?>">
                                       <span class="messages">
                                       <?php echo form_error('phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label" for="supplier_type">Supplier Type</label>
                                    <div class="col-sm-4">
                                       <input type="hidden" id="supplier_hidden_type" name="supplier_hidden_type" value="0">
                                       <input type="radio" name="supplier_type" checked="checked" id="local_supplier" value="1" <?php if($supplierdata->supplier_type=="1"){ echo "checked";}?>> 
                                       <label for="local_supplier">Local</label>
                                       <input type="radio" name="supplier_type" id="foreign_supplier" value="2"<?php if($supplierdata->supplier_type=="2"){ echo "checked";}?>>
                                       <label for="foreign_supplier"> Foreign</label>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Country :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control select2" id="country_id"  name="country_id" tabindex="5" >
                                          <option value="<?php echo $supplierdata->c_id; ?>">
                                             <?php echo $supplierdata->country_name; ?>
                                          </option>
                                          <?php 
                                             if(isset($country)){
                                               foreach ($country as $value) {?>
                                          <option value="<?php echo $value->id;?>"><?php echo $value->country_name; ?></option>
                                          <?php }} ?>
                                       </select>
                                       <span class="messages">
                                       <?php echo form_error('country_id');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Supplier Address :</label>
                                    <div class="col-sm-4">
                                       <textarea name="s_address" id="s_address" class="form-control form-control-info"><?php echo $supplierdata->s_address; ?></textarea>
                                       <span class="messages">
                                       <?php echo form_error('s_address');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> BIN/NID :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="s_bin_nid" id="s_bin_nid" class="form-control "value="<?php echo $supplierdata->s_bin_nid; ?>">
                                       <span class="messages">
                                       <?php echo form_error('s_bin_nid');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">TIN :</label>
                                    <div class="col-sm-4">
                                       <input type="text" name="s_tin" id="s_tin" class="form-control " value="<?php echo $supplierdata->s_tin; ?>">
                                       <span style="font-size:14px;">If supplier type is local then BIN/NID or TIN must be submitted.</span><br>
                                       <span style="font-size:14px;">If supplier type is Foreign then no need BIN/NID or TIN.</span>
                                       <span class="messages">
                                       <?php echo form_error('s_tin');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat" id="btn" name="supplierSubmit" value="Submit">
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