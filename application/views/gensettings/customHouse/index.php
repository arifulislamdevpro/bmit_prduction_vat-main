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
                                 <h4 class="text-dark">Custom House</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat" style="margin-right: 5px;" href="<?php echo base_url('CustomHouse/excel_up')?>">Excel File Upload</a>
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('CustomHouse/add')?>">Add New Custom-House</a>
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
                  <?php if($this->session->flashdata('error')){?>
                  <div class="col-12 alert alert-danger alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('error')?>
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
                                          <th>Custom House Name</th>
                                          <th>Custom House Code</th>
                                          <th>Custom House Address</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                          $sl=1;
                                            foreach ($house as $row): ?>
                                       <tr>
                                          <td><?php echo $sl++;?></td>
                                          <td><?php echo $row->house_name;?></td>
                                          <td><?php echo $row->house_code;?></td>
                                          <td><?php echo $row->address;?></td>
                                          <td>
                                             <a title="Edit" href="<?php echo base_url('CustomHouse/edit/'.$row->id)?>" class="btn btn-sm btn-primary ">Edit</a> 
                                             <!-- ||
                                                <a title="Delete" href="<?php //echo base_url('CustomHouse/delete/'.$row->id)?>" class="btn btn-sm btn-danger text-white">Delete</td>  -->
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
<script type="text/javascript">
   window.setTimeout(function() {
       $(".alert").fadeTo(400, 0).slideUp(400, function(){
           $(this).remove(); 
       });
   }, 4000);
</script>