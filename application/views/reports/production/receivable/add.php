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
                                 <h4 class="text-dark">Receivable Voucher</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Receivable Voucher
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('ProductionReport/Production_ReceivableVoucher/add')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Receivable Description:</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="receivable_desc" id="receivable_desc" placeholder="">
                                    <span class="text-danger"><?php echo form_error('receivable_desc');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Challan No :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="challan_no" id="challan_no" placeholder="">
                                    <span class="text-danger"><?php echo form_error('challan_no');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Challan Date:</label>
                                 <div class="col-sm-10">
                                    <input class="form-control" type="date" name="challan_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="text-danger"><?php echo form_error('challan_date');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Execution Date:</label>
                                 <div class="col-sm-10">
                                    <input class="form-control" type="date" name="execute_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="text-danger"><?php echo form_error('execute_date');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Amount :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="receivable_amount" id="receivable_amount" placeholder="">
                                    <span class="text-danger"><?php echo form_error('receivable_amount');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Vat Amount:</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="vat_amount" id="vat_amount" placeholder="">
                                    <span class="text-danger"><?php echo form_error('vat_amount');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2"></label>
                                 <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('ProductionReport/Production_ReceivableVoucher');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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