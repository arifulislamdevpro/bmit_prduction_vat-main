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
                                 <h4 class="text-dark">Transfer To Sales Center</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('SalesCenterTransfer/Add')?>">New Transfer</a>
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
                                    <th>SL</th>
                                    <th>Transfer Date</th>
                                    <th>Sales Center Name</th>
                                    <th>Challan No</th>
                                    <!-- <th>Item Name</th> -->
                                    <th>Total Price</th>
                                    <th>Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                              
                               <?php $sl=1; foreach ($sale_center as $value) {?>
                                    <tr>
                                    <td><?php echo $sl++;?></td>
                                    <td><?php echo $value->issue_date;?></td>
                                    <td><?php echo $value->sc_name;?></td>
                                    <td><?php echo $value->s_challan;?></td>
                                    <!-- <td><?php //echo $value->item_name;?></td> -->
                                    <td><?php echo $value->grand_total;?></td>
                                    <td><a target="_blank" href="<?php echo base_url('ProductionReport/Production_Mushak_65/musok65print/');?><?php echo $value->id;?>"><i class="fa fa-print">-Mushak-6.5</i></a></td>
                                       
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
      "aaSorting": [1,'desc'],
      "columnDefs": [
      { "orderable": false, "targets": 5 }
      ] 
      } );
</script>