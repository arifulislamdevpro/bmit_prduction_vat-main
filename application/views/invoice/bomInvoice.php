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
                     <h1>
                        Production BOM Invoice
                     </h1>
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
                                       Material Name
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Item Name -->
                                       Material Rate
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!--  Quantity -->
                                       Material Quantity
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Material Wastage
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Total Material
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Total price
                                    </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $sl=1;
                                        foreach ($bomdetails as $value): 
                                        ?>
                                 <tr>
                                    <td class="text-center"><?php echo $sl++;?></td>
                                    <td class="text-center"><?php if(isset($value->item_name)){echo $value->item_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->material_rate)){echo $value->material_rate;}?></td>
                                    <td class="text-center"><?php if(isset($value->material_qty)){echo $value->material_qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->material_wastage)){echo $value->material_wastage;}?></td>
                                    <td class="text-center"><?php if(isset($value->material_qty)){echo $value->material_qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->total_amount)){echo $value->total_amount;}?></td>
                                 </tr>
                                 <?php endforeach; ?>
                              </tbody>
                           </table>
                        </div>
                        <!-- /.col -->
                     </div>
                  </section>
                  <section class="content-header">
                     <h2>
                        BOM Costing
                     </h2>
                  </section>
                  <section class="Invoice">
                     <table class="table table-striped">
                        <thead>
                           <tr>
                              <th width="10%" class="text-center">
                                 <!-- Rate  -->
                                 Costing Name
                              </th>
                              <th width="10%" class="text-center">
                                 <!-- Rate  -->
                                 Cost Amount
                              </th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php 
                              foreach ($bomCostdetails as $value): 
                              ?>
                           <tr>
                              <td class="text-center"><?php if(isset($value->costing_name)){echo $value->costing_name;} ?></td>
                              <td class="text-center"><?php if(isset($value->cost_amount)){echo $value->cost_amount;} ?></td>
                           </tr>
                           <?php endforeach; ?>
                        </tbody>
                     </table>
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