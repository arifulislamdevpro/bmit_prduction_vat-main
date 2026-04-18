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
               <div class="content-wrapper">
                  <!-- Content Header (Page header) -->
                  <section class="content-header">
                     <h1 style="text-align: center;">
                        Production Invoice
                     </h1>
                     <hr>
                  </section>
                  <section class="invoice">
                     <div class="row">
                        <div class="col-md-12 table-responsive">
                           <table class="table table-striped">
                              <thead>
                                 <tr>
                                    <th width="20%" class="text-center">
                                       <!-- Item Name -->
                                       Serial
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Item Name -->
                                       Item Name
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Item Name -->
                                       Item Quantity
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!--  Quantity -->
                                       Product Quantity
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Wastage Rate
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Total Wastage
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Total Product Quantity
                                    </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $sl=1;
                                    foreach ($production_item as $value):
                                        ?>
                                 <tr>
                                    <td class="text-center"><?php echo $sl++;?></td>
                                    <td class="text-center"><?php if(isset($value->item_name)){echo $value->item_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->qty)){echo $value->qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->total_pro)){echo $value->total_pro;}?></td>
                                    <td class="text-center"><?php if(isset($value->wst_qty)){echo $value->wst_qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->total_wst_qty)){echo $value->total_wst_qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->total_pro_qty)){echo $value->total_pro_qty;}?></td>
                                 </tr>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                        <!-- /.col -->
                     </div>
                  </section>
                  <!-- /.content -->
                  <div class="clearfix"></div>
               </div>
               <div class="control-sidebar-bg"></div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>