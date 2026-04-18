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
                                 <h4 class="text-dark">Costing</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Edit Costing
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('costings/update')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Costing Name :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="costing_name" id="costing_name" value="<?php echo $costing->costing_name;?>" placeholder="">
                                    <input type="hidden" name="costing_id" value="<?php echo $costing->id;?>">
                                    <span class="messages">
                                    <?php echo form_error('costing_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Costing type :</label>
                                 <div class="col-sm-10">
                                    <select name="costing_type" class="form-control form-control-primary">
                                       <option value="1" <?php echo($costing->costing_type== 1)?'selected':'' ?>>Direct Cost</option>
                                       <option value="2" <?php echo($costing->costing_type== 2)?'selected':'' ?>>Indirect Cost</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2">Status</label>
                                 <div class="col-sm-10">
                                    <div class="form-radio">
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="0"  <?php echo($costing->status== 0)?'checked="checked"':'' ?>>
                                          <i class="helper"></i>Active
                                          </label>
                                       </div>
                                       <div class="radio radiofill radio-primary radio-inline">
                                          <label>
                                          <input type="radio" name="status" value="1" <?php echo($costing->status== 1)?'checked="checked"':'' ?>>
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