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
                                 <h4 class="text-dark">Production Service Purchase</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Local Purchase
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url('Production_purchase/production_service_purchase_add');?>" method="POST" name="purchase" id="purchase_form">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Supplier<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" id="supplier" name="supplier" required>
                                             <option value="">
                                                Select Supplier 
                                             </option>
                                             <?php foreach ($supplier as $value) {
                                                echo "<option data-address='$value->s_address' value='$value->id'".set_select('supplier',$value->id).">$value->supplier_name</option>";
                                                }
                                                ?> 
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('supplier');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Supplier Address
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" id="address_display" value="" disabled/>
                                             <p style="color:#990000;"></p>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>
                                             <!-- Date -->
                                             <?php echo ('Entry Date');?>
                                             <span class="text-danger"> *</span>
                                          </label>
                                          <input class="form-control" type="date" name="entry_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vendor_invoice">
                                          Chalan Number
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="vendor_invoice" class="form-control" type="text" name="vendor_invoice" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('vendor_invoice');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>
                                          Chalan Date
                                          <span class="text-danger"> *</span></label>
                                          <input class="form-control chalanDate" id="" type="date" name="purchase_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>
                                          Fiscal Year
                                          <span class="text-danger"> *</span></label>
                                          <div class="form-group">
                                             <select class="form-control select2 calculation_year" tabindex="-1" aria-hidden="true" id="calculation_year" name="calculation_year">
                                                <option value=""><?php echo 'PLEASE SELECT' ;?></option>
                                                <?php  $yearcal = 0;
                                                   foreach ($calculatedyear as $value) 
                                                   {
                                                      $yearcal=$value->calculate_year;
                                                      $curr_year=date("Y");
                                                      $new_year=$curr_year+1;
                                                      $old_year=$curr_year-1;
                                                            if($yearcal== $curr_year){
                                                               echo "<option  value='$value->calculate_year'".set_select('calculation_year', $value->calculate_year).">
                                                                     $curr_year
                                                                     </option>";
                                                            }
                                                            elseif($yearcal==$new_year){
                                                               echo "<option  value='$value->calculate_year'".set_select('calculation_year', $value->calculate_year).">
                                                                      $new_year
                                                                     </option>";
                                                            }
                                                            elseif($yearcal==$old_year){
                                                               echo "<option  value='$value->calculate_year'".set_select('calculation_year', $value->calculate_year).">
                                                                      $old_year
                                                                     </option>";
                                                            }
                                                      }
                                                   ?>
                                             </select>
                                          </div>
                                          <span style="color:red;">*Please Select Fiscal Year</span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">Add Items</label>
                                          <input id="product_name" class="form-control product_name" type="text" name="product_name" placeholder="Enter Hs-Code or product name" style="" autocomplete="off">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="box-body no-padding">
                                          <div class="table-responsive">
                                             <!-- purchase_table -->
                                             <table class="table table-bordered purchase_table" id="purchase_table">
                                                <thead>
                                                   <tr class="tbl_header_color dynamicRows">
                                                      <th width="15%" class="text-center">Description</th>
                                                      <th width="10%" class="text-center">Quantity<?php echo $this->lang->line('lbl_addpurchase_quantity');?></th>
                                                      <th width="5%" class="text-center">Rate(BDT)</th>
                                                      <th width="5%" class="text-center">Value</th>
                                                      <th width="5%" class="text-center">SD%</th>
                                                      <th width="5%" class="text-center">SD(BDT)</th>
                                                      <th width="5%" class="text-center">Vatable Value(BDT)</th>
                                                      <th width="20%" class="text-center">VAT Type</th>
                                                      <th width="5%" class="text-center">VAT(%)</th>
                                                      <th width="5%" class="text-center">VAT(BDT) </th>
                                                      <th width="5%" class="text-center">VDS</th>
                                                      <th width="5%" class="text-center">Rebate</th>
                                                      <th width="5%" class="text-center">Total Amount</th>
                                                      <th width="5%" class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <!-- td ll be here  -->
                                                </tbody>
                                             </table>
                                             <!-- quotation_table -->
                                             <table class="table table-bordered quotation_table" id="quotation_table">
                                                <tr class="tableInfo" style="">
                                                   <td align="right" width="70%"><strong>
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total Vat(BDT)
                                                   </td>
                                                   <td align="left"><strong id="taxTotal"></strong>
                                                      <input type="hidden" name="taxTotal1" id="taxTotal1">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total SD(BDT)
                                                   </td>
                                                   <td align="left"><strong id="sdTotal"></strong>
                                                      <input type="hidden" name="sdTotal" id="sdTotal">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Grand Total(BDT)
                                                      <?php echo $this->lang->line('lbl_addpurchase_grandtotal');?>
                                                   </td>
                                                   <td align="left">
                                                      <input type="text" name="grandTotal" class="form-control" id="grandTotal" readonly size="2">
                                                      <p style="color:#990000;"></p>
                                                   </td>
                                                </tr>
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
                                          <input type="hidden" name="allpurchase" id="allpurchase">
                                       </div>
                                       <center>
                                          <input type="submit" name="purchaseSubmit" value="Submit" class="btn btn-info btn-flat purchaseSubmit" id="purchaseSubmit">
                                          <a href="" class="btn btn-default btn-flat">Cancel</a>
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
<script>
   $(document).ready(function(){
   
   $('#supplier').change(function(){
   
   var supplier_id = $(this).val();
   if(supplier_id){
               var address = $(this).find(':selected').data('address');
               $('#address_display').val(address);
               }
   })
   
   $('#purchase_form').on('keyup keypress keydown', function(e) {
   var keyCode = e.keyCode || e.which;
   if (keyCode === 13) {
     e.preventDefault();
     return false;
   }
   });
   
   
   $('#calculation_year').change(function(){
   calculation_year = $(this).val();
   if(calculation_year){
    var mapping = { };  
       $(function(){
            $('#product_name').autoComplete({
               minChars: 1,
               source: function(term, suggest){
                  term = term.toLowerCase();
                           var url="<?php echo base_url('Production_purchase/getRawServiceCodes') ?>/"+term+"/"+calculation_year;
                           $.ajax({
                              url: url,
                              type: "GET",
                              dataType: "json",
                              success: function(data){
                                 var suggestions = [];
                                 for(var i = 0; i < data.length; ++i){
                                 suggestions.push(data[i].name);
                                 mapping[data[i].name] = data[i].itemid;
                                 }
                                 suggest(suggestions);
                              }
                           });
                        },
                        onSelect: function(event, ui){
                        $.ajax({
                          
                           url:"<?php echo base_url('Production_purchase/getRawProductUseNameall') ?>/"+mapping[ui],
                           type:"GET",
                           dataType:"JSON",
                           success: function(data1){
                            console.log(data1);
                           filterData(data1);
                           $('#product_name').val('');
                           }
                        });
               }
            });
         });
   }
   })
   
   });
   
   $("#purchaseSubmit").on("click", function(){

      var ii=0;
      itemArray = new Array();
      var data="";
      
      $('.purchase_data').each(function(){
               var currentRow=$(this).closest("tr");
               var qty1=+currentRow.find('input[name^="qty1"]').val();
               var item_id=+currentRow.find('.item_id').val();
               var accessAmount=+currentRow.find('.price_change').val();
               var qty1=+currentRow.find('.qty1').val();
               var rate=+currentRow.find('.accessAmount').val();
               var tax_rate=+currentRow.find('.item_tax').val();
               var itemVatTk=+currentRow.find('.itemVatTk').val();
               var sd_amount=+currentRow.find('.sd_amount').val();
               var sd=+currentRow.find('.sd').val();
               var vat_type=+currentRow.find('.vat_type').val();
               var hs_code=+currentRow.find('.hs_code').val();
               var hs_code_id=+currentRow.find('.hs_code_id').val();
               var rebate_value=+currentRow.find('.rebate').val();
               var vds_value=+currentRow.find('.vds').val();
               var vat_value=+currentRow.find('.vatable_Value').val();
               var total_amount=+currentRow.find('.t_amount').val();
      
      var items={
         "item_id":item_id,
         "qty":qty1,
         "accessAmount":accessAmount,
         "rate":rate,
         "tax":tax_rate,
         "sd":sd,
         "sd_amount":sd_amount,
         "itemVatTk":itemVatTk,
         "hs_code":hs_code,
         "hs_code_id":hs_code_id,
         "vat_type":vat_type,
         "vds":vds_value,
         "rebate":rebate_value,
         "vatable_Value":vat_value,
         "t_amount":total_amount
         }
      
      itemArray[ii]=items;
      $('#allpurchase').val(JSON.stringify(itemArray));
      ii++;
      });

      $("input[name='allpurchase']").val(JSON.stringify(itemArray));
      
      $('form#purchase_form').submit();
   
   });
   
   function filterData(data1){
      var flag=0;
      $("table.purchase_table").find('input[name^="item_id"]').each(function () {
      if(data1['items'].id  == +$(this).val())
         {
         flag=1;
         alert("Oops Product Already In Purchase !!");
         }
      });
      
      if(flag == 0){
      addRow(data1);
      }
   }

   $('#purchase_table').on('click', '.delete', function(){
   var row_id = $(this).attr("id");
   $(this).closest('tr').remove();
   taxTotal();
   sdTotal();
   grandTotal(); 
   }
  
   );
   
   function taxTotal(){
      var taxTotal = 0;
      $("table.purchase_table").find('.itemVatTk').each(function () {
      taxTotal += +$(this).val();
      });
      $("#taxTotal").text(taxTotal.toFixed(2));
      $("#taxTotal1").val(taxTotal.toFixed(2));
   }

   function sdTotal(){
      var sdTotal = 0;
      $("table.purchase_table").find('.sd_amount').each(function () {
         sdTotal += +$(this).val();
      });
      $("#sdTotal").text(sdTotal.toFixed(2));
      $("#sdTotal").val(sdTotal.toFixed(2));
   }
   
   function grandTotal(){
      var Total = 0;
      $("table.purchase_table").find('.t_amount').each(function () {
         Total += +$(this).val();
      });
      $("#grandTotal").val(Total.toFixed(2));
   }
   
   function addRow(data1)
   {
      var id=data1['items'].id;
      var table='<tr>'+
                  '<td class="purchase_data">'+
                     '<input type="hidden" class="item_id" name="item_id[]" value="'+data1['items'].id+'" id="'+data1['items'].id+'">'+
                     '<input type="hidden" class="hs_code_id" name="hs_code_id[]" value="'+data1['items'].hs_code_id+'" id="hs_code_'+data1['items'].id+'">'+
                     '<input type="hidden" class="hs_code" name="hs_code[]" value="'+data1['items'].hs_code+'" id="hs_code'+data1['items'].id+'">'+
                     data1['items'].item_name+
                  '</td>'+
                  '<td>'+
                     '<input style="width:150px"type="number" name="qty1[]"  id="qty_'+id+'" value="0" onkeyup="getrate('+id+')" class="form-control get-data qty1" autocomplete="off" min="0">'+
                  '</td>'+
                  '<td >'+
                     '<input style="width:150px"type="number"  name="accessAmount[]" inputmode="decimal" id="accessAmount_'+id+'" class="accessAmount form-control get-data "onkeyup="getrate('+id+')" value="0"  autocomplete="off" min="0">'+
                  '</td>'+ 
                  '<td>'+
                     '<input style="width:150px"type="text" name="price_change[]"  id="price_change_'+id+'"  class="price_change form-control" autocomplete="off" readonly>'+
                  '</td>'+
                  '<td>'+
                     '<input style="width:50px"type="text" name="sd[]" id="sd_'+id+'" onkeyup="getrate('+id+')" class="sd" value="'+data1['items'].sd+'" autocomplete="off">'+
                  '</td>'+
                  '<td>'+
                     '<input style="width:100px"type="text" name="sd_amount[]" id="sd_amount_'+id+'" onkeyup="getrate('+id+')" class="sd_amount" autocomplete="off" >'+
                  '</td>'+
                  '<td>'+
                     '<input style="width:100px"type="text" name="vatable_Value[]" id="vatable_Value_'+id+'" onkeyup="getrate('+id+')" class="vatable_Value" autocomplete="off" readonly>'+
                  '</td>'+
                  '<td>'+
                     '<select style="width:150px" onchange="getrate('+id+')" name="vat_type[]" id="vat_type_'+id+'" class="vat_type">'+
                        '<option  value="1" data-vds = "0" data-category ="1" data-vat="15" selected>Standard Rate(15%)</option>'+
                        '<option  value="2" data-vds = "0" data-category ="2" data-vat="0">Zero Rate(0%)</option>'+
                        '<option  value="3" data-vds = "0" data-category ="2" data-vat="0">Exempted</option>'+
                        '<option  value="4" data-vds = "1" data-category ="1" data-vat="Specific">Specific</option>'+
                        '<option  value="5" data-vds = "1" data-category ="1" data-vat="others">Other Than Standard Rate </option>'+
                        '<option  value="7" data-vds = "1" data-category ="2" data-vat="unregistered">Unregistered Entities</option>'+
                        '<option  value="6" data-vds = "1" data-category ="2" data-vat="4">Turnover TAX</option>'+
                     '</select>'+
                  '</td>'+
                  '<td>'+
                     '<input style="width:100px"type="text" name="item_tax[]"  class="item_tax" value="'+data1['items'].vat+'" onchange="getrate('+id+')" id="item_tax_'+id+'" readonly>'+
                     '<select style="width:100px;display:none;" name="vat_cal_other[]" id="vat_cal_other_'+id+'" class="vat_cal_other">'+
                        '<option  value="" >Select Value</option>'+
                        '<option  value="2" >2</option>'+
                        '<option  value="2.4">2.4</option>'+
                        '<option  value="3">3</option>'+
                        '<option  value="5">5</option>'+
                        '<option  value="7.5">7.5</option>'+
                        '<option  value="10">10</option>'+  
                     '</select>'+
                  '</td>'+
                  '<td>'+  
                     '<input style="width:100px"type="text" name="item_tax_rs[]" onblur="getrate('+id+')" id="item_tax_rs_'+id+'" class="itemVatTk" readonly>'+
                  '</td>'+
                  '<td>'+
                     '<select style="width:150px" name="vds[]" id="vds_'+id+'" class="vds">'+
                        '<option value="1" >Yes</option>'+
                        '<option value="0" selected>No</option>'+
                     '</select>'+
                  '</td>'+
                  '<td>'+
                     '<select style="width:150px" name="rebate[]" id="rebate_'+id+'" class="rebate">'+
                        '<option value="1" selected>Yes</option>'+
                        '<option value="0">No</option>'+
                        '<option value="2">Zero/Exmptd/Turn/unreg</option>'+
                     '</select>'+
                  '</td>'+
                  '<td>'+  
                     '<input style="width:100px"type="text" name="t_amount[]" id="t_amount_'+id+'" class="t_amount" readonly >'+
                  '</td>'+
                  '<td>'+
                     '<button type="button" name="remove" class="btn btn-danger btn-xs delete" onclick="hello(this.value);" value="" id=""><span class="fa fa-remove"></span></button>'+
                  '</td>'+
               '<tr>';
   
   $('#purchase_table').append(table);

   if(data1['items'].vat == "5.00" || data1['items'].vat == "7.50"){
      $('#vat_type_'+id+' option[value=5]').attr('selected','selected');
      $('#vat_cal_other_'+id).show();
      $('#item_tax_'+id).hide();
      if(data1['items'].vat == "5.00" || data1['items'].vat == "5"){
         $('#vat_cal_other_'+id+' option[value=5]').attr('selected','selected');
      }
      if(data1['items'].vat == "7.5" || data1['items'].vat == "7.50"){
         $('#vat_cal_other_'+id+' option[value=7.5]').attr('selected','selected');
      }
   }
   
   if(data1['items'].vat == "15.00"){
      $('#vat_type_'+id+' option[value=1]').attr('selected','selected');
   }
   if(data1['items'].vat == "0.00"){
      $('#vat_type_'+id+' option[value=2]').attr('selected','selected');
   }
   taxTotal();
   sdTotal();
   grandTotal();
   
   }
   
   function getrate(id){
      var rate=$('#accessAmount_'+id).val();
      var qty=$('#qty_'+id).val();
      var sd_rate=$('#sd_'+id).val();
      var amount=parseFloat(rate)*qty;
      var sd_amount=parseFloat(amount)*sd_rate/100;
      var totalamount=Number(amount)+Number(sd_amount);
     if(qty==0){
     rate = amount;
     }
      $('#price_change_'+id).val(amount.toFixed(2));
      $('#vatable_Value_'+id).val((sd_amount+amount).toFixed(2));
      $('#subtotal_'+id).val(totalamount.toFixed(2));
      $('#sd_amount_'+id).val(sd_amount.toFixed(2));
     
      /////vat calculation////// 
   
   var vat = $('#vat_type_'+id).find(':selected').data('vat');
   var vat_value = $('#vat_type_'+id).find(':selected').val();
   
   if(vat == "Specific"){
   
       $('.vat-specific').text('Specific VAT');
       $('#item_tax_'+id).attr('readonly', false);
       $('#item_tax_'+id).val();
       $('#vat_cal_other_'+id).hide();
       $('#item_tax_'+id).show();
       $('#item_tax_rs_'+id).val();
   }
   
   else if(vat == "others"){
      $('#vat_cal_other_'+id).show();
      $('#item_tax_'+id).hide();
      $('#item_tax_rs_'+id).val();
      $('.vat-specific').text('VAT(%)');
      
   }
   
   else if(vat == "unregistered"){
   $('#item_tax_'+id).attr('readonly', false);
   var vatable_values = $('#vatable_Value_'+id).val();
         $('#item_tax_'+id).show();
         $('#vat_cal_other_'+id).hide();
         var unreg= $('#item_tax_'+id).val();
         var vat_amounts =(Number(vatable_values))*(Number(unreg)/100);
         var total_amount =(Number(vatable_values)+Number(vat_amounts));
         $('#item_tax_rs_'+id).val(Number(vat_amounts));
         $('#t_amount_'+id).val(Number(total_amount));      
   }
   else{
         $('.vat-specific').text('VAT(%)');
         var vatable_values = $('#vatable_Value_'+id).val();
         $('#item_tax_'+id).show();
         $('#vat_cal_other_'+id).hide();
         $('#item_tax_'+id).val(vat);
         var vat_amounts =(Number(vatable_values))*(Number(vat)/100);
         var total_amount =(Number(vatable_values)+Number(vat_amounts));
         $('#item_tax_rs_'+id).val(Number(vat_amounts));
         $('#t_amount_'+id).val(Number(total_amount));
   }
   
   $('#vat_type_'+id).on('keyup change click', function() {
      $('#rebate_'+id).val($(this) .find("option:selected").attr('data-category'));
      $('#vds_'+id).val($(this) .find("option:selected").attr('data-vds'));
   })
   
   
   $('#vat_cal_other_'+id).on('keyup change click', function() {
         var vat = $(this).find(':selected').val();
         var vatable_values = $('#vatable_Value_'+id).val();
         
         var vat_amounts =(Number(vatable_values))*(Number(vat)/100);
         var total_amount =(Number(vatable_values)+Number(vat_amounts));
            $('#item_tax_rs_'+id).val(Number(vat_amounts));
            $('#t_amount_'+id).val(Number(total_amount));
       var item_tax=$('#vat_cal_other_'+id).val();
      $('#item_tax_'+id).val(item_tax);
      taxTotal();
      sdTotal();
      grandTotal();
   
   })
   
   $('#item_tax_rs_'+id).on('keyup change click', function() {
      var vat_amounts = $(this).val();
      var vatable_values = $('#vatable_Value_'+id).val();
      var total_amount =(Number(vatable_values)+Number(vat_amounts));
      $('#t_amount_'+id).val(Number(total_amount));
   })
   
   $('#item_tax_'+id).on('keyup change click', function() {
      var vat_r = $(this).val();
      var qty = $('#qty_'+id).val();
      var vat_amo =(Number(vat_r)*Number(qty));
      $('#item_tax_rs_'+id).val(Number(vat_amo));
      var vatable_values = $('#vatable_Value_'+id).val();
      var total_amount =(Number(vatable_values)+Number(vat_amo));
      $('#t_amount_'+id).val(Number(total_amount));
         taxTotal();
         sdTotal();
         grandTotal();
   
   })
   
   if($("#vat_cal_other_"+id).is(":visible")){ 
      var vat = $("#vat_cal_other_"+id).find(':selected').val();
      var vatable_values = $('#vatable_Value_'+id).val();
      var vat_amounts =(Number(vatable_values))*(Number(vat)/100);
      var total_amount =(Number(vatable_values)+Number(vat_amounts));
         $('#item_tax_rs_'+id).val(Number(vat_amounts));
         $('#t_amount_'+id).val(Number(total_amount));
         var item_tax=$('#vat_cal_other_'+id).val();
         $('#item_tax_'+id).val(item_tax);
         taxTotal();
         sdTotal();
         grandTotal();
   }
         taxTotal();
         sdTotal();
         grandTotal();
   }
   
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>