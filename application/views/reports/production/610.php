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
                                 <h4 class="text-dark">Genarate Mushak 6.10</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form class="form-horizontal row-border" method="GET" name="musok61"target="_blank" id="musok61" action="<?php echo base_url(); ?>ProductionReport/Production_Mushak_610/musok610print" >
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Select Month :</label>
                                    <div class="col-sm-3">
                                       <input type="date" class="form-control form-control-info" name="month" id="month" placeholder="Customer Name" value="<?php echo date('Y-m-d'); ?>">
                                       <span class="messages">
                                       <?php echo form_error('month');?>
                                       </span>
                                    </div>
                                    <button type="submit" class="btn btn-primary mb-2">Generate</button>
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