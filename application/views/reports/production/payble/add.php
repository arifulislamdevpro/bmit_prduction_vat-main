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
                                 <h4 class="text-dark">Payble 9.1</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Payble 9.1
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('ProductionReport/Production_Payble91/add')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Type</label>
                                 <div class="col-sm-10">
                                    <select class="form-control" tabindex="" id="pay_type" name="pay_type" required>
                                       <option value="25">Payment not Payment Through bank(25)</option>
                                       <option value="41">interest on Overdue Vat(41)</option>
                                       <option value="42">interest on Overdue Sd(42)</option>
                                       <option value="43">Fine/penelty/interset(43)</option>
                                       <option value="44">Others Fine/penelty/interset(44)</option>
                                       <option value="45">Payble Exise Duty(45)</option>
                                       <option value="46">Payble Development Surcharge(46)</option>
                                       <option value="47">Payble ICT Development Surcharge(47)</option>
                                       <option value="48">Payble Health Care Surcharge(48)</option>
                                       <option value="49">Payble Environmental Protection Surcharge(49)</option>
                                       <option value="52">last month closing VAT(52)</option>
                                       <option value="53">last month closing SD(53)</option>
                                       <option value="55">Remaining Balance SD(55)</option>
                                       <option value="54">Remaining Balance VAT(54)</option>
                                    </select>
                                    <span class="text-danger"><?php echo form_error('pay_type');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Amount :</label>
                                 <div class="col-sm-10">
                                    <input type="text" class="form-control" name="pay_amount" id="pay_amount" placeholder="">
                                    <span class="text-danger"><?php echo form_error('pay_amount');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label"> Date:</label>
                                 <div class="col-sm-10">
                                    <input class="form-control" type="date" name="pay_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="text-danger"><?php echo form_error('pay_date');?></span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2"></label>
                                 <div class="col-sm-10">
                                    <button type="submit" class="btn btn-primary m-b-0">Submit</button>
                                    <a href="<?php echo base_url('ProductionReport/Production_Payble91');?>"class="btn btn-danger m-b-0 text-white">Cancel</a>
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