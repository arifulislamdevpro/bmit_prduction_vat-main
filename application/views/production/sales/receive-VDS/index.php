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
                                 <h4 class="text-dark"> Receive VDS</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('Production_receive_vds/AddreceiveVds')?>">New VDS</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if($this->session->flashdata('message')){?>
                  <div class="col-12 alert alert-warning alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('message')?>
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <?php } ?>
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row align-items-end">
                              <div class="dt-responsive table-responsive">
                                 <table id="table-style-hover" class="table table-striped table-hover table-bordered nowrap">
                                    <thead>
                                       <tr>
                                          <th>Serial No</th>
                                          <th>Supplier Name</th>
                                          <th>VDS No</th>
                                          <th>Issue Date</th>
                                          <th>Invoice Amount</th>
                                          <th>Vat Amount</th>
                                          <th>VDS Amount</th>
                                          <th>Receive Amount</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($getRvds as $value) {?>
                                       <tr>
                                          <td><?php echo 1;?></td>
                                          <td><?php echo $value->supplier_name;?></td>
                                          <td><?php echo $value->vds_no;?></td>
                                          <td><?php echo $value->entry_date;?></td>
                                          <td><?php echo $value->total_amount;?></td>
                                          <td><?php echo $value->total_vat;?></td>
                                          <td><?php echo $value->total_vds;?></td>
                                          <td><?php echo $value->total_receive;?></td>
                                          <!-- <td><a target="_blank" href="<?php //echo base_url();?>Production_receive_vds/musok66print/<?php //echo $value->id;?>"><i class="fa fa-print">-Mushak-6.6</i></a></td> -->

                                       </tr>
                                       <?php } ?>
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
</div>
</div>
</div>
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>