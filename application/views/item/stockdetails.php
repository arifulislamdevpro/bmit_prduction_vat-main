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
                                   
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php 
                                    $sl=1;
                                 
                                 ?>
                                 <tr>
                                    <td class="text-center"><?php echo $sl++;?></td>
                                    <td class="text-center"><?php if(isset($item->item_name)){echo $item->item_name;}?></td>
                                    <td class="text-center"><?php if(isset($item->hs_code)){echo $item->hs_code;}?></td>
                                    <td class="text-center"><?php if(isset($item->current_stock)){echo $item->current_stock;}?></td>
                                    <td class="text-center"><?php if(isset($value->rate)){echo $value->rate;}?></td>
                                   
                                 </tr>
                                
                              </tbody>
                           </table>
                        </div>
                        <!-- /.col -->
                     </div>
                  </section>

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