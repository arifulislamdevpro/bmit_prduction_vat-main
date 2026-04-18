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
                                 <h4 class="text-dark">Custom House</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Custom House</h4> 
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('CustomHouse/create')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Custom House Name :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="house_name" id="house_name" value="<?=set_value('house_name'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('house_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Custom House Code :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="house_code" id="house_code" value="<?=set_value('house_code'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('house_code');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Custom House Address :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="address" id="address" value="<?=set_value('address'); ?>" placeholder="">
                                    <span class="messages text-danger">
                                    <?php echo form_error('address');?>
                                    </span>
                                 </div>
                              </div>
                              <!-- <div class="form-group row">
                                 <label class="col-sm-2 col-form-label"> Date :</label>
                                 <div class="col-sm-6">
                                    <input class="form-control" type="date" name="delete_date" value="<?php //echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="messages text-danger">
                                    <?php //echo form_error('delete_date');?>
                                    </span>
                                 </div>
                              </div> -->
                              <div class="form-group row">
                                 <label class="col-sm-2">Status</label>
                                 <div class="col-sm-10">
                                    <div class="form-radio">
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="delete_status" value="0" checked="checked">
                                          <i class="helper"></i>Active
                                          </label>
                                       </div>
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="delete_status" value="1">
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
                                    <a href="<?php echo base_url('CustomHouse');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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