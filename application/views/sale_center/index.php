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
                                 <h4 class="text-dark">Sale Center List</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat" style="margin-right: 5px;" href="<?php echo base_url('SalesCenter/excel_up')?>">Excel File Upload</a>
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('SalesCenter/add')?>">Add New Sale Center</a>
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
                                          <th>Sale Center Name</th>
                                          <th>Sale Center Email</th>
                                          <th>Sale Center Phone</th>
                                          <th>Sale Center Address</th>
                                          <th>Status</th>
                                          <th>Action</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                          $sl=1;
                                            foreach ($sale_centers as $sale_center): ?>
                                       <tr>
                                          <td><?php echo $sl++;?></td>
                                          <td><?php echo $sale_center->sc_name;?></td>
                                          <td><?php echo $sale_center->sc_email;?></td>
                                          <td><?php echo $sale_center->sc_phone;?></td>
                                          <td><?php echo $sale_center->sc_address;?></td>
                                          <td>
                                          <a onclick="successModal(<?=$sale_center->id;?>)">
                                             <?php if($sale_center->status=="0"){?>
                                             <span class="label label-warning">Inactive</span>
                                             <?php } else {?>
                                             <span class="label label-success">Active</span>
                                             <?php } ?>
                                          </a>
                                          </td>
                                          <td>
                                             <a title="Edit" href="<?php echo base_url('SalesCenter/edit/'.$sale_center->id)?>" class="btn btn-sm btn-primary ">Edit</a>
                                             <!-- <a title="Delete" href="// echo base_url('Customers/delete/'.$row->id)" class="btn btn-sm btn-danger text-white">Delete</td> -->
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
<script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
   
function successModal(id) {
   Swal.fire({
      title: 'Are you sure?',
      text: "You won't be able to revert this!",
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#fe9b71',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Yes, Confirm!'
      }).then((result) => {
      if (result.isConfirmed) {
         window.location = "SalesCenter/changeStatus/"+id
      }
   })
}


   window.setTimeout(function() {
       $(".alert").fadeTo(400, 0).slideUp(400, function(){
           $(this).remove(); 
       });
   }, 4000);

   $('#table-style-hover').dataTable( {
      "aaSorting": [],
      "columnDefs": [
      { "orderable": false, "targets": 6 }
      ] 
      } );
</script>