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
                                 <h4 class="text-dark">Generate Mushak 6.2.1</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form class="form-horizontal row-border"  target="_blank"action="<?php echo base_url(); ?>ProductionReport/Production_Mushak_621/musok621print" method="GET" name="musok61" id="musok61" target="_blank">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Select Month :</label>
                                    <div class="col-sm-3">
                                       <input type="date" class="form-control form-control-info" name="month" id="monthpicker" required  autocomplete="off" value="<?php echo date('Y-m-d'); ?>">
                                       <span class="messages">
                                       <?php echo form_error('Select Month');?>
                                       </span>
                                    </div>
                                    <div class="form-group mb-2 mr-2">
                                       <select class="form-control select2" name="item_id" id="item_id" required>
                                          <option value="">
                                             please select
                                          </option>
                                          <?php foreach($ritems as $item) {?>
                                          <option value="<?php echo  $item->id; ?>">
                                             <?php echo $item->item_name; ?>
                                          </option>
                                          <?php } ?>
                                       </select>
                                    </div>
                                    <button type="submit" class="btn btn-primary mb-2">Generate</button>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>


                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                           <table class="table">
                              <thead>
                                    <tr>
                                       <th scope="col">Month</th>
                                       <th scope="col">Item Name</th>
                                       <th scope="col">Action</th>
                                    </tr>
                              </thead>
                              <tbody>
                              <?php 
                                 $month = 0;
                                 foreach ($saveDetails as $row):?>
                                       <tr>
                                          <td><?php $month=$row->report_date; echo date('M-Y', strtotime($month)); ?></td>
                                          <td><?php echo $row->item_name; ?></td>
                                          <td>
                                             <a href="<?php echo base_url()?>ProductionReport/Production_Mushak_621/musok621view?id=<?php echo $row->id; ?>" class="btn btn-primary" target="_blank">View</a>|
                                             <a href="<?php echo base_url()?>ProductionReport/Production_Mushak_621/pdfdetails?id=<?php echo $row->id; ?>" class="btn btn-primary" target="_blank">Download PDF</a>
                                          </td>
                                       </tr>
                                 <?php endforeach; ?>  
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
<?php $this->load->view('layouts/footer'); ?>