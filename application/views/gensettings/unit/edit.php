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
                                 <h4 class="text-dark">Unit</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Edit Unit
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('unit/update')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Unit Name :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="unit_name" id="unit_name" value="<?php echo $unit->unit_name;?>" placeholder="">
                                    <input type="hidden" name="unit_id" value="<?php echo $unit->id;?>">
                                    <span class="messages">
                                    <?php echo form_error('unit_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Abbr :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="abbr" id="abbr" value="<?php echo $unit->abbr;?>" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('abbr');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2">Status</label>
                                 <div class="col-sm-10">
                                    <div class="form-radio">
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="0"  <?php echo($unit->status== 0)?'checked="checked"':'' ?>>
                                          <i class="helper"></i>Active
                                          </label>
                                       </div>
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="1" <?php echo($unit->status== 1)?'checked="checked"':'' ?>>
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
                                    <a href="<?php echo base_url('unit');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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