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
                                 <h4 class="text-dark">Generate Mushak 9.1</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form class="form-horizontal row-border" name="musok91" id="musok91" method="get" target="_blank" action="<?php echo base_url('ProductionReport/Production_Mushak_91'); ?>" >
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



               <div class="card">
                <div class="row">
                  <div class="col-md-12">
                     <table class="table">
                        <thead>
                              <tr>
                                 <th scope="col">Month</th>
                                 <th scope="col">Report Name</th>
                                 <th scope="col">Action</th>
                              </tr>
                        </thead>
                        <tbody>
                        <?php 
                           $month = 0;
                           if(!empty($showmonth)){
                           foreach ($showmonth as $row):?>
                                 <tr>

                                    <td><?php $month=$row->report_date; echo date('M-Y', strtotime($month)); ?></td>
                                    <td>Mushak 9.1</td>
                                    <td>
                                       <a href="<?php echo base_url()?>ProductionReport/Production_Mushak_91/musok91view?date=<?php echo $month; ?>" class="btn btn-primary" target="_blank">View</a>|
                                       <a href="<?php echo base_url()?>ProductionReport/Production_Mushak_91/allNotes?month=<?php echo $month; ?>" class="btn btn-primary" target="_blank">All Notes</a>|
                                       <a href="<?php echo base_url()?>ProductionReport/Production_Mushak_91/pdfdetails?month=<?php echo $month; ?>" class="btn btn-primary" target="_blank">PDF Download</a>
                                    </td>
                                 </tr>
                           <?php endforeach; }?>    
                        </tbody>
                     </table>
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
<script type="text/javascript"></script>