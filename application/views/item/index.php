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
                                 <h4 class="text-dark">Items</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat" style="margin-right: 5px;" href="<?php echo base_url('Item/excel_up')?>">Excel File Upload</a>
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('Item/add')?>">Add New Item</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if($this->session->flashdata('message')){?>
                  <div class="col-12 alert alert-success alert-dismissible fade show" role="alert">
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
                                          <th>Serial</th>
                                          <th>Item Name</th>
                                          <th style="width: 10%;">Description</th>
                                          <th>Fiscal Year</th>
                                          <th>HS-Code</th>
                                          <th>Item Type</th>
                                          <th>Unit Name</th>
                                          <th>Status</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php $sl=1; foreach ($item as $row): ?>
                                       <tr>
                                          <td><?php echo $sl++;?></td>
                                          <td><?php echo $row->item_name;?></td>
                                          <td style="width: 10%;"><?php echo $row->description;?></td>
                                          <td><?php echo $row->calculate_year;?></td>
                                          <td><?php echo $row->hs_code;?></td>
                                          <td><?php if($row->item_type=="finish_goods") {echo "Finish Goods";} else if($row->item_type=="service") {echo "Service";} else {echo "Raw Materials";}?></td>
                                          <td><?php echo $row->unit_name;?></td>
                                          <td>
                                             <?php if($row->status=="0"){?>
                                             <span class="label label-success">Active</span>
                                             <?php } else {?>
                                             <span class="label label-warning">Inactive</span>
                                             <?php } ?>
                                          </td>
                                       </tr>
                                       <?php endforeach;?>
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