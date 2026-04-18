<?php 
   $this->load->view('layout/header');
   $user_session = $this->session->userdata('userRole');
   ?>
<div class="content-wrapper">
   <section class="content-header">
      <h1>
         Invoice
      </h1>
   </section>
   <section class="invoice">
      <div class="row">
         <div class="col-xs-12 table-responsive">
            <h1>Material</h1>
            <table class="table table-bordered table-striped">
               <thead>
                  <tr>
                     <th>
                        Material Name
                     </th>
                     <th>
                        Material Rate
                     </th>
                     <th>
                        Material Quantity
                     </th>
                     <th>
                        Wastage Rate
                     </th>
                     <th>
                        Material Wastage
                     </th>
                     <th>
                        Total Material
                     </th>
                     <th>
                        Total price
                     </th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                     $msum = 0;
                     $t_qty = 0;
                     $w_qty = 0;
                     $mprice=0;
                         foreach($materials as $material): 
                             $mprice = $material->total_amount;
                              $msum = $msum + $mprice;
                              if($material->unit_add==1){
                                 $t_qty =$t_qty + (($material->material_qty)+($material->wastage_qty));
                              }
                        $total_qty=($material->material_qty)+($material->wastage_qty);
                        $twastage= $material->material_qty * ($material->material_wastage/100);
                        $w_qty = $w_qty+$twastage;
                     ?> 
                  <tr>
                     <td style=""><?= $material->name."($material->unit_name)" ;?></td>
                     <td  style=""><?= $material->material_rate ?></td>
                     <td  style=""><?=($material->material_qty)?></td>
                     <td  style=""><?=($material->material_wastage)?></td>
                     <td  style=""><?=($material->wastage_qty) ?></td>
                     <td  style=""><?=($material->wastage_qty)+($material->material_qty) ?></td>
                     <td  style=""><?=$msum ?></td>
                  </tr>
                  <?php endforeach; ?>
               </tbody>
            </table>
            <h1>Costing</h1>
            <table class="table table-bordered table-striped">
               <thead>
                  <tr>
                     <th>
                        Costing Name
                     </th>
                     <th>
                        Cost Amount
                     </th>
                  </tr>
               </thead>
               <tbody>
                  <?php
                    $csum=0;
                    foreach($costings as $costing): 
                    $csum = $csum + $costing->cost_amount;
                  ?>
                  <tr>
                     <td><?= $costing->costing_name ?></td>
                     <td><?= $costing->cost_amount ?></td>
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
<?php 
   $this->load->view('layout/footer');
?>