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
                                 <h4 class="text-dark">SC Sales</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('SalesCenterPos/Add')?>">New Sales</a>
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
                                    <th>Invoice No</th>
                                    <th>Customer Name</th>
                                    <th>Total Price</th>
                                    <th>Invoice Data</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                               <?php foreach ($sales as $value) {?>
                                    <tr>
                                       <td><?php echo $value->invoice_no;?></td>
                                       <td>
                                          <?php echo $value->customer_name;?>
                                       </td>
                                       <td><?php echo $value->sales_amount;?></td>
                                       <td><?php echo $value->invoice_date;?></td>
                                       <td><a target="_blank" href="<?php echo base_url();?>SalesCenterPos/musok63print/<?php echo $value->sc_sales_id;?>"><i class="fa fa-print">-Mushak-6.3</i></a></td>
                                       
                                    </tr>
                               <?php  } ?>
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

  $('#table-style-hover').dataTable( {
      "aaSorting": [3,'desc'],
      "columnDefs": [
      { "orderable": false, "targets": 4 }
      ] 
      } );

</script>