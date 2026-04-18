<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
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
                                 <h4 class="text-dark">HS-CODE</h4>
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
                                 <table id="tabler" class="table table-striped table-bordered tabler">
                                    <thead>
                                       <tr>
                                          <th>Serial</th>
                                          <th>HS-Code</th>
                                          <th width="45%">Descriptions</th>
                                          <th>CD</th>
                                          <th>SD</th>
                                          <th>VAT</th>
                                          <th>AT</th>
                                          <th>Year</th>
                                       </tr>
                                    </thead>
                                    <tbody>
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
<script>
   $(document).ready(function () {
      $('#tabler').DataTable({
          processing: true,
          serverSide: true,
          searching: true,
          ordering: true,
          order: [],
          ajax:{ 
             url:"<?php echo base_url('Hscode/hsdetails') ?>",
             type:"POST",
             dataType: "json",
            },
          columnDefs:[{
               targets:[0],
               orderable:false,
               }
   	 ],
          
      });
   });
</script>