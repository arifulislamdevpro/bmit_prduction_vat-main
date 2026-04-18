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
                                 <h4 class="text-dark">WIP Production</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add WIP Production
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url('Production_wip/add');?>" method="POST" name="production" id="production_form">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>Production Date
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <input class="form-control" type="date" name="prod_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Item Name<span class="text-danger"> *</span></label>
                                          <select class="form-control select2 itemname" tabindex="" aria-hidden="true" name="itemname" id="itemname" required>
                                             <option value="">
                                                Please Select 
                                             </option>
                                             <?php foreach($allItem as $row) {?>
                                             <option value="<?php echo  $row['id']; ?>" data-bomid="<?php echo $row['bom_id']; ?>">
                                                <?php echo $row['item_name']; ?>
                                             </option>
                                             <?php } ?>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('itemname');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          Production Quantity
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <input class="form-control" type="number" id="change_qty" name="change_qty" keyup="quantity_change()" min="0" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('change_qty');?></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="box-body no-padding">
                                          <div class="table-responsive">
                                             <!-- rawmatTable -->
                                             <table class="table table-bordered rawmatTable" id="rawmatTable">
                                                <thead>
                                                   <tr class="tbl_header_color dynamicRows">
                                                      <th width="15%" class="text-center">Name</th>
                                                      <th width="10%" class="text-center">Stock Quantity</th>
                                                      <th width="10%" class="text-center">Used Material</th>
                                                      <th width="10%" class="text-center">Material Quantity</th>
                                                      <th width="15%" class="text-center">Wastage Rate</th>
                                                      <th width="15%" class="text-center">Wastage Quantity</th>
                                                      <th width="15%" class="text-center">Total Quantity</th>
                                                      <th width="20%" class="text-center">Balance</th>
                                                      <th width="20%" class="text-center">Remark</th>
                                                      <th width="5%" class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <!-- td ll be here  -->
                                                </tbody>
                                             </table>
                                          </div>
                                          <br>
                                          <br>
                                       </div>
                                    </div>
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                             <!--  Note -->
                                             <b> Note</b>
                                             <?php echo $this->lang->line('lbl_addpurchase_note');?>
                                          </label>
                                          <textarea placeholder="" rows="3" class="form-control" name="largeArea" id="largeArea"></textarea>
                                          <input type="hidden" name="allproduction" id="allproduction">
                                       </div>
                                       <center>
                                          <input type="submit" id="productionSubmit" value="Submit" class="btn btn-info btn-flat purchaseSubmit" name="productionSubmit">
                                          <a href="<?php echo base_url();?>" class="btn btn-default btn-flat">Cancel</a>
                                       </center>
                                    </div>
                                 </div>
                              </form>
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
   $(function(){
   
     $('#itemname').change(function(){
               var id = $(this).find(':selected').data('bomid');
               //console.log(id);
               if(id){
                 $.ajax({
                   url:"<?php echo base_url('Production_wip/getRawProductUseName') ?>/"+id,
                   type:"GET",
                   dataType:"JSON",
                   success: function(data1){
                      addRow(data1);
                     $('#production').val('');
                   }
                 });
               } 
             });
   
   
       function addRow(data1)
         {
          $('#rawmatTable > tbody').empty();
           $.each(data1.items, function(i, item) {
            var toatl_qty=parseFloat(item.material_qty)+parseFloat(item.wastage_qty);
            // var toatl_qty=item.wastage_qty;
             var table='<tr>'+
             '<td class="production_data">'+
                             '<input type="hidden" name="material_id[]"class="material_id" value="'+item.material_id+'" id="'+item.material_id+'">'+
                             '<input type="hidden" name="item_type[]"class="item_type" value="'+item.item_type+'" id="'+item.item_type+'">'+
                              item.item_name+
                              
                         '</td>'+
                         '<td>'+
                             '<input type="text" name="avl_qty[]" id="avl_qty"  class="avl_qty" value="'+item.cstock+'" class="form-control get-data avl_qty" autocomplete="off" readonly required min="0">'+
                         '</td>'+
                         '<td>'+
                              '<input type="number" width="" name="pro_qty[]" id="pro_qty" value="'+item.material_qty+'"  class="form-control get-data pro_qty" autocomplete="off">'+
                         '</td>'+
                         '<td>'+
                              '<input type="number" width="" name="total_pro[]" id="total_pro"  class="total_pro" value="" class="form-control get-data total_pro" autocomplete="off" min="1" readonly >'+
                         '</td>'+
                         '<td>'+
                              '<input type="number" width="" name="wst_qty[]" id="wst_qty"  class="wst_qty" value="'+item.wastage_qty+'" class="form-control get-data wst_qty" autocomplete="off" min="0" readonly>'+
                         '</td>'+
                         '<td>'+
                              '<input type="number" width="" name="total_wst_qty[]" id="total_wst_qty"  class="total_wst_qty" value="" class="form-control get-data" autocomplete="off" min="0" readonly>'+
                         '</td>'+
                         '<td>'+
                              '<input type="number" width="" name="total_pro_qty[]" id="total_pro_qty"  class="total_pro_qty" value="'+toatl_qty+'" class="form-control get-data total_pro_qty" autocomplete="off" min="0"  readonly max="'+item.cstock+'">'+
                         '</td>'+
                         '<td>'+
                             '<input type="number" width="" name="balance[]" id="balance"  class="balance" value=""  class="form-control get-data balance" autocomplete="off" min="0" readonly>'+
                         '</td>'+
                         '<td>'+
   
                         '<input type="text" width=" style="display:none" name="remark[]" id="remark"  class="remark" value=""  class="form-control get-data remark" autocomplete="off" readonly>'+
                         '</td>'+
                         '<td>'+
                             '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="$(this).parent().parent().remove();" value="" id=""><span class="fa fa-remove"></span></button>'+
                         '</td>'+
                     '<tr>';
                 $('#rawmatTable').append(table);
           });

         }

         $("#productionSubmit").on("click", function(){
               var ii=0;
               itemArray = new Array();
               var data="";
               //var fg_qty=$('#fg_qty).val();
               $('.production_data').each(function(){
                 var currentRow=$(this).closest("tr");
                 var material_id=+currentRow.find('.material_id').val();
                 var pro_qty=+currentRow.find('.pro_qty').val();
                 var total_pro=+currentRow.find('.total_pro').val();
                 var wst_qty=+currentRow.find('.wst_qty').val();
                 var total_wst_qty=+currentRow.find('.total_wst_qty').val();
                 var total_pro_qty=+currentRow.find('.total_pro_qty').val();
                 var balance=+currentRow.find('.balance').val();
                 var avl_qty=+currentRow.find('.avl_qty').val();
                 var item_type=+currentRow.find('.item_type').val();

                 var items={"material_id":material_id,"pro_qty":pro_qty,"total_pro":total_pro,"wst_qty":wst_qty,"total_wst_qty":total_wst_qty,
                   "total_pro_qty":total_pro_qty,"balance":balance,"avl_qty":avl_qty,item_type:"item_type"}
                 itemArray[ii]=items;
                 $('#allproduction').val(JSON.stringify(itemArray));
                 ii++;
               });
               $("input[name='allproduction']").val(JSON.stringify(itemArray));
               $('form#production_form').submit();
             });
   
         $("#change_qty").keyup(function(){

             var chg_qty = $(this).val();
           $('input[type="number"].total_pro_qty').each(function () {
   
             
             //var cvalue = $(this).data('old');
             var index = $('input[type="number"].total_pro_qty').index(this);
             var stock = $('input[type="text"].avl_qty').eq(index).val();
             var item_qty = $('input[type="number"].pro_qty').eq(index).val();
   
             //Quantity Calculation 
             var quantity_total = item_qty * chg_qty;
             $('input[type="number"].total_pro').eq(index).val(quantity_total.toFixed(2));
   
             //Wastage Calculation
             var wst_qty = $('input[type="number"].wst_qty').eq(index).val();
             var wastage_total = wst_qty * chg_qty;
             $('input[type="number"].total_wst_qty').eq(index).val(wastage_total.toFixed(2));
   
   
                 // set condition here 
                 if(Number(stock) >= Number(quantity_total)){
                  
                  // hide error message
                   var total_balance = Number(stock) - Number(quantity_total);
                   $('input[type="number"].balance').eq(index).val(total_balance.toFixed(2));
                   $(this).val(quantity_total);
   
                   $('input[type="text"].remark').eq(index).val();
                  $('.remark').css("display", "none").css("color", "red");
                  $('#productionSubmit').show();
                 }else{
                 
                  $('#productionSubmit').hide();
           // show an error message 
                  var err_msg="Material Required";
                  $('input[type="text"].remark').eq(index).val(err_msg);
                  $('.remark').css("display", "block").css("color", "red");
                   
                 }
           });
          } );
   });
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>