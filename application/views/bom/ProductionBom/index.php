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
                                 <h4 class="text-dark">Production BOM</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('Production_bom/AddProductionBom')?>">Add New Production BOM</a>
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
                                          <th>BOM-No</th>
                                          <th>HS-Code</th>
                                          <th>Name</th>
                                          <th>Unit</th>
                                          <th>Sales Price (৳)</th>
                                          <th>Status</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php foreach ($item as $row):?>
                                       <tr>
                                          <td><a target="_blank" href="<?php echo base_url();?>Invoice/ProductionBom/<?php echo $row->id;?>"><?php echo $row->bom_no;?></a></td>
                                          <td><?php echo $row->hs_code;?></td>
                                          <td><?php echo $row->item_name;?></td>
                                          <td><?php echo $row->abbr;?></td>
                                          <td><?php echo $row->sales_price;?></td>
                                          <td>
                                             <a href="<?php echo base_url()?>Production_bom/production_updatestatus/<?php echo $row->id;?>?status=<?php echo $row->status; ?>" class="<?php if($row->status==1){echo "btn btn-success";}else{ echo "btn btn-danger";}?>">
                                             <?php if($row->status==1){echo "Active";}else{echo "Inactive";}?>
                                             </a>
                                          </td>
                                          <td>
                                             <a target="_blank" href="<?php echo base_url();?>ProductionReport/Production_Mushak_43/ReportView43/<?php echo $row->id;?>"><i class="fa fa-print">-Mushak-4.3</i></a>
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