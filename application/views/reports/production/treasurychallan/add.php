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
                                 <h4 class="text-dark">Treasury Challan</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Treasury Challan
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('ProductionReport/Production_Treasurychallan/add')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Type</label>
                                 <div class="col-sm-10">
                                    <select class="form-control" tabindex="" id="t_type" name="t_type" required>
                                       <option value="58">Vat Deposite</option>
                                       <option value="59">Sd Deposite</option>
                                       <option value="60">Excise Duty</option>
                                       <option value="61">Development Surchatge</option>
                                       <option value="62">ICT Development Surchatge</option>
                                       <option value="63">Health Care Surchatge</option>
                                       <option value="64">Environmental Protecktion Surchatge</option>
                                    </select>
                                    <?php echo form_error('t_type');?>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Chalan No :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="t_challan_no" id="t_challan_no" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('t_challan_no');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Account Code :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="t_account_code" id="t_account_code" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('t_account_code');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Bank Name :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="bank_name" id="bank_name" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('bank_name');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Branch Name:</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="t_branch" id="t_branch" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('t_branch');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Amount :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="t_amount" id="t_amount" placeholder="">
                                    <span class="messages">
                                    <?php echo form_error('t_amount');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Chalan Date:</label>
                                 <div class="col-sm-10">
                                    <input class="form-control" type="date" name="t_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="messages">
                                    <?php echo form_error('t_date');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Execution Date :</label>
                                 <div class="col-sm-10">
                                    <input class="form-control" type="date" name="execute_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="messages">
                                    <?php echo form_error('execute_date');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2"></label>
                                 <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('ProductionReport/Production_Treasurychallan');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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