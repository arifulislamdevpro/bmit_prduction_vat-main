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
                        Invoice
                     </h1>
                     <hr>
                     <div class="col-md-12 " style=" border: 1px solid black;">
                        <div class="border-box" style="padding: 15px;">
                           <?php 
                              foreach ($supplier as $value1): ?>
                           <dl class="row">
                              <dt class="col-md-8">Supplier Name:   <?php echo $value1->supplier_name; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Date:<?php echo $value1-> delete_date; ?></dd>
                              <dt class="col-md-8">Supplier Phone: <?php echo $value1->phone; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Supplier Type:<?php echo $value1->supplier_type; ?></dd>
                              <dt class="col-md-8">Supplier Email: <?php echo $value1->email; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Supplier TIN:<?php echo $value1->s_tin; ?></dd>
                              <dt class="col-md-8">Supplier Address: <?php echo $value1->s_address; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Countery Name:<?php echo $value1->country_name; ?> </dd>
                              <?php
                                 endforeach;?>
                           </dl>
                        </div>
                     </div>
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
                                       HS-Code
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!--  Quantity -->
                                       Quantity
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Rate
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Value
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Sd Amount
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Vatable Amount
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Vat Amount
                                    </th>
                                    <th width="10%" class="text-center">
                                       <!-- Rate  -->
                                       Total Amount
                                    </th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $sl=1;
                                    foreach ($purchase_item as $value):
                                        ?>
                                 <tr>
                                    <td class="text-center"><?php echo $sl++;?></td>
                                    <td class="text-center"><?php if(isset($value->item_name)){echo $value->item_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->hs_name)){echo $value->hs_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->qty)){echo $value->qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->rate)){echo $value->rate;}?></td>
                                    <td class="text-center"><?php if(isset($value->accessAmount)){echo $value->accessAmount;}?></td>
                                    <td class="text-center"><?php if(isset($value->sd_amount)){echo $value->sd_amount;}?></td>
                                    <td class="text-center"><?php if(isset($value->vatable_Value)){echo $value->vatable_Value;}?></td>
                                    <td class="text-center"><?php if(isset($value->tax_amount)){echo $value->tax_amount;}?></td>
                                    <td class="text-center"><?php if(isset($value->t_amount)){echo $value->t_amount;}?></td>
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