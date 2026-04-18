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
   <h4 class="text-dark">Unused Disposal</h4>
</div>
<div class="col-4 text-right">
   <a class="btn btn-primary btn-flat pull-right" href="<?php echo base_url()?>Production_Unused/UnusedAdd">
      <i class="fa fa-user-plus"></i> 
      <!-- New Invoice -->
      Add Unused
   </a>
   </h4>
</div>
<div class="col-xl-12 col-md-12">
<div class="card update-card">
   <div class="card-block">
      <div class="row align-items-end">
         <div class="dt-responsive table-responsive">
            <table id="table-style-hover" class="table table-striped table-hover table-bordered nowrap">
               <thead>
                  <tr>
                     <th>Invoice Number</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php foreach ($unused as $value) {?>
                  <tr>
                     <td><?php echo $value->unused_invoice;?></td>
                     <td><a target="_blank" href="<?php echo base_url();?>Production_Unused/musok44print/<?php echo $value->id;?>"><i class="fa fa-print"> Mushak-4.4</i></a></td>
                  </tr>
                  <?php  } ?>  
               </tbody>
            </table>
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