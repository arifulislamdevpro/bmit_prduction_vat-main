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
                                 <h4 class="text-dark">Item</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                          <h4>Add New Item</h4> 
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('item/create')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Item Name <span style="color: red;">*</span> :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control form-control-sm" name="item_name" id="item_name" placeholder="" required>
                                    <span class="messages text-danger">
                                    <?php echo form_error('item_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Unit Name <span style="color: red;">*</span> :</label>
                                 <div class="col-sm-6">
                                    <select class="form-control form-control-primary form-control-sm" name="unit_id" id="unit_id">
                                       <?php foreach($unit as $value):?>
                                       <option value="<?php echo $value->id; ?>"><?php echo $value->unit_name;?></option>
                                       <?php endforeach; ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">HS-CODE <span style="color: red;">*</span> :</label>
                                 <div class="col-sm-6">
                                    <select class="form-control form-control-sm select2 form-control-sm" name="hs_code" id="hs_code" required>
                                       <option value="">Please Select</option>
                                       <?php foreach($hscodes as $value):?>
                                       <option value="<?php echo $value->id; ?>"><?php echo $value->hs_code; ?>(<?php echo $value->description?>)(<?php echo $value->calculate_year?>)(<?php echo $value->schedule?>)
                                       </option>
                                       <?php endforeach; ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Item Type <span style="color: red;">*</span> :</label>
                                 <div class="col-sm-6">
                                    <select class="form-control form-control-primary form-control-sm" name="item_type" id="item_type">
                                       <option value="raw_materials">Raw Materials</option>
                                       <option value="finish_goods">Finish Goods</option>
                                       <option value="service">Service</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2">Status</label>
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
                                 <div class="col-sm-6">
                                    <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('item');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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