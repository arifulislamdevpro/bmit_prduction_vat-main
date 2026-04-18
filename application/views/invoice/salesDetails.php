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
                          
                           <dl class="row">
                              <dt class="col-md-8">Customer Name:   <?php echo $customer->customer_name; ?></dt>
                              <dt class="col-md-8">Customer Phone: <?php echo $customer->phone; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Customer Type:<?php if(isset($customer->customer_type)){ echo $customer->customer_type;} ?></dd>
                              <dt class="col-md-8">Customer Email: <?php echo $customer->email; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Customer TIN:<?php if(isset($customer->c_tin)){echo $customer->c_tin;} ?></dd>
                              <dt class="col-md-8">Customer Address: <?php echo $customer->c_address; ?></dt>
                              <dd class="col-md-4" style="text-align:right;">Countery Name:<?php if(isset($customer->country_name)){echo $customer->country_name;} ?> </dd>
                             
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
                                    foreach ($sales_item as $value):
                                        ?>
                                 <tr>
                                    <td class="text-center"><?php echo $sl++;?></td>
                                    <td class="text-center"><?php if(isset($value->item_name)){echo $value->item_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->hs_name)){echo $value->hs_name;}?></td>
                                    <td class="text-center"><?php if(isset($value->qty)){echo $value->qty;}?></td>
                                    <td class="text-center"><?php if(isset($value->rate)){echo $value->rate;}?></td>
                                    <td class="text-center"><?php if(isset($value->amount)){echo $value->amount;}?></td>
                                    <td class="text-center"><?php if(isset($value->sd_amount)){echo $value->sd_amount;}?></td>
                                    <td class="text-center"><?php if(isset($value->vatable_value)){echo $value->vatable_value;}?></td>
                                    <td class="text-center"><?php if(isset($value->vat_amount)){echo $value->vat_amount;}?></td>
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