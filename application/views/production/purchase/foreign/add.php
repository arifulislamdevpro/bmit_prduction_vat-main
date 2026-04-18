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
                                 <h4 class="text-dark">Production Foreign Purchase</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Foreign Purchase
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url();?>Production_purchase/production_foreign_purchase_add" method="POST" name="purchase" id="purchase_form">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="supplier">Supplier<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" id="supplier" value="" name="supplier" required>
                                             <option value="">
                                                Select Supplier 
                                             </option>
                                             <?php foreach ($supplier as $value) {
                                                echo "<option data-address='$value->s_address' value='$value->id'".set_select('supplier',$value->id).">$value->supplier_name</option>";
                                                }
                                                ?>
                                          </select>
                                          <p id="error" style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('supplier');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="address_display">Supplier Address<span class="text-danger">*</span></label>
                                          <div class="form-group">
                                             <input type="text" class="form-control" id="address_display" value="" disabled/>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>Entry Date<span class="text-danger">*</span></label>
                                          <input class="form-control" type="date" name="entry_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vendor_invoice">Bill Of Entry<span class="text-danger">*</span></label>
                                          <input id="vender_invoice" class="form-control" type="text" id="vendor_invoice" name="vendor_invoice" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('vendor_invoice');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label  for="purchase_date">Bill Of Entry Date<span class="text-danger">*</span></label>
                                          <input class="form-control chalanDate" id="purchase_date" type="date" name="purchase_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          LC Number
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="" class="form-control" type="text" id="lc_no" name="lc_no" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('lc_no');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label> LC Date<span class="text-danger"> *</span></label>
                                          <input class="form-control" id="" type="date" name="lc_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">
                                          Custom house
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" name="custom_house"id="custom_house">
                                             <option value="">Select custom house</option>
                                             <?php foreach ($customs as $value) {
                                                echo "<option data-house_code='$value->house_code' value='$value->id'".set_select('custom_house',$value->id).">$value->house_name</option>";
                                                  }
                                                ?>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('custom_house');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="house_code_display">House Code<span class="text-danger">*</span></label>
                                          <input type="text" class="form-control" id="house_code_display" value="" disabled/>
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">
                                          Country of Origin
                                          <span class="text-danger">*</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" name="country_origin">
                                             <option value="">
                                                select Country
                                             </option>
                                             <?php foreach ($countries as $row): ?>
                                             <option value="<?php echo $row->id; ?>"> 
                                                <?php echo $row->country_name;?>
                                             </option>
                                             <?php endforeach;?>  
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('countries');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Data Source<span class="text-danger">*</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" name="data_source">
                                             <option value="Boe Data">Boe Data</option>
                                             <option value="Manual Entry for Service"> Manual Entry for Service</option>
                                             <option value="Manual Entry for BoE"> Manual Entry for BoE</option>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('countries');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          CPC Code
                                          <span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" name="cpc_code">
                                             <option value="">
                                                Select CPC Code
                                             </option>
                                             <?php foreach ($cpccode as $row):?>
                                             <option value="<?php echo $row->id;?>"><?php echo $row->cpc_description;?></option>
                                             <?php endforeach;?>  
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('countries');?></span>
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
                                                <?php  $yearcal = 0;foreach ($calculatedyear as $value) {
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
                                          <input id="product_name" class="form-control" type="text" name="product_name" placeholder="Enter Hs-Code or product name" style="" autocomplete="off">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="box-body no-padding">
                                          <div class="table-responsive">
                                             <table class="table table-bordered purchase_table" id="purchase_table">
                                                <thead>
                                                   <tr class="">
                                                      <th class="text-center">Description</th>
                                                      <th class="text-center">BOE Item No</th>
                                                      <th class="text-center">Quantity</th>
                                                      <th class="text-center">Assessable Value</th>
                                                      <th class="text-center">Rate (BDT)</th>
                                                      <th class="text-center">CD Percent</th>
                                                      <th class="text-center">CD (BDT)</th>
                                                      <th class="text-center">RD Percent</th>
                                                      <th class="text-center">RD (BDT)</th>
                                                      <th class="text-center">SD Percent</th>
                                                      <th class="text-center">SD (BDT)</th>
                                                      <th class="text-center">Base Value of VAT(BDT)</th>
                                                      <th class="text-center">VAT Type</th>
                                                      <th class="text-center">VAT Percent</th>
                                                      <th class="text-center">VAT (BDT)</th>
                                                      <th class="text-center">AIT Percent</th>
                                                      <th class="text-center">AIT (BDT)</th>
                                                      <th class="text-center">AT Percent</th>
                                                      <th class="text-center">AT (BDT)</th>
                                                      <th class="text-center">Rebate</th>
                                                      <th class="text-center">Total Amount</th>
                                                      <th class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <!-- td ll be here  -->
                                                </tbody>
                                             </table>
                                             <!-- quotation_table -->
                                             <table class="table table-bordered quotation_table" id="quotation_table">
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>Total Vat(BDT)</strong></td>
                                                   <td align="left"><strong id="taxTotal"></strong><input type="hidden" name="taxTotal1" id="taxTotal1"></td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>Total SD(BDT)</strong></td>
                                                   <td align="left"><strong id="sdtotal"></strong><input type="hidden" name="sdtotal1" id="sdtotal1"></td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>Total At(BDT)</strong></td>
                                                   <td align="left"><strong id="atTotal"></strong><input type="hidden" name="atTotal1" id="atTotal1"></td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>grandtotal(BDT)</strong></td>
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
                                          <label for="">
                                          Note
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
<script type="text/javascript">
   //For Form Validation
   $('form[id="purchase_form"]').validate({
   rules: {
      
      vendor_invoice: 'required'
   },
   messages: {
     
      vendor_invoice: '<p class="text-danger">Provide a chalan number</p>'
   },
   submitHandler: function(form) {
      form.submit();
   }
   });
   
   $("#purchaseSubmit").click(function(){
    var empt = document.forms["purchase_form"]["supplier"].value;
    if (empt == "")
    {
      error.textContent = "Please Select One"                           
      return false;
    }
   else{
     purchase_form.submit();
   }      
   });
   
   $(document).ready(function(){
   
      $('#custom_house').change(function(){
                  var house_id = $(this).val();
                  if(house_id){
                     var house_code = $(this).find(':selected').data('house_code');
                     $('#house_code_display').val(house_code);
                  }    
            })
   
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
         //alert(calculation_year);
         if(calculation_year){
            //alert(calculation_year);
         var mapping = { };  
            $(function(){
                  $('#product_name').autoComplete({
                     minChars: 1,
                     source: function(term, suggest){
                        term = term.toLowerCase();
                        //console.log(term);  
                                 var url="<?php echo base_url('Production_purchase/getfRawHscodeImport') ?>/"+term+"/"+calculation_year;
                                 $.ajax({
                                    url: url,
                                    type: "GET",
                                    dataType: "json",
                                    success: function(data){
                                       //console.log(data);
                                       var suggestions = [];
                                       for(var i = 0; i < data.length; ++i){
                                       suggestions.push(data[i].name);
                                       //mapping[data[i].name] = data[i].hsid;
                                       mapping[data[i].name] = data[i].id;
                                       }
                                       suggest(suggestions);
                                    }
                                 });
                              },
                              onSelect: function(event, ui){
                              
                              $.ajax({
                                 url:"<?php echo base_url('Production_purchase/getRawProductUseNameallforeign') ?>/"+mapping[ui],
                                 type:"GET",
                                 dataType:"JSON",
                                 success: function(data1){
                               console.log(data1);
                                 filterData(data1);
                                 //addRow(data1);
                                 $('#product_name').val('');
                                 }
                              });
                     }
                  });
               });
         }
      })
   
   });

   $('#purchase_table').on('click', '.delete', function () {
     var row_id = $(this).attr("id");
     $(this).closest('tr').remove();
     total();
     taxTotal();
     grandTotal();
     totalDiscount();
   });
   
   $("#purchaseSubmit").on("click", function(){
         
         var ii=0;
          itemArray = new Array();
          var data=""; 
          $('.purchase_data').each(function(){
             
                var currentRow  =$(this).closest("tr");
                var qty1        =+currentRow.find('input[name^="qty1"]').val();
                var boe_item_no =+currentRow.find('input[name^="boe_item_no"]').val();
                var item_id      =+currentRow.find('.item_id').val();
                var accessAmount =+currentRow.find('.accessAmount').val();
                var qty1         =+currentRow.find('.qty1').val();
                var rate         =+currentRow.find('.price_change').val();
                var tax_rate     =+currentRow.find('.item_tax').val();
                var itemVatTk    =+currentRow.find('.itemVatTk').val();
                var sd           =+currentRow.find('.sd').val();
                var sd_total     =+currentRow.find('.sd_total').val();
                var vat_type     =+currentRow.find('.vat_type').val();
                var rebate_value =+currentRow.find('.rebate').val();
                var vatable_Value=+currentRow.find('.vatable_Value').val();
                var t_amount     =+currentRow.find('.t_amount').val();
                var hs_code_id   =+currentRow.find('.hs_code_id').val();
                var hs_code      =+currentRow.find('.hs_code').val();
                var cd_total     =+currentRow.find('.cd_total').val();
                var cd           =+currentRow.find('.cd').val();
                var ait_total    =+currentRow.find('.ait_total').val();
                var ait          =+currentRow.find('.ait').val();
                var at_total     =+currentRow.find('.at_total ').val();
                var at           =+currentRow.find('.at ').val();
                var rd_total     =+currentRow.find('.rd_total').val();
                var rd           =+currentRow.find('.rd').val();
                var amount=+currentRow.find('input[name^="subtotal"]').val();
                var items={
                   "item_id":item_id,
                   "hs_code":hs_code,
                   "hs_code_id":hs_code_id,
                   "qty":qty1,
                   "boe_item_no":boe_item_no,
                   "vatable_Value":vatable_Value,
                   "accessAmount":accessAmount,
                   "rate":rate,
                   "tax":tax_rate,
                   "itemVatTk":itemVatTk,
                   "cd_total":cd_total,
                   "cd":cd,"ait_total":ait_total,
                   "ait":ait,"at_total":at_total,
                   "at":at,"rd_total":rd_total,
                   "rd":rd,"amount":amount,
                   "sd":sd,"sd_total":sd_total,
                   "vat_type":vat_type,
                   "rebate":rebate_value,
                   "t_amount":t_amount,
                   }

                itemArray[ii]=items;
                $('#allpurchase').val(JSON.stringify(itemArray));
                ii++;
          });
             $("input[name='allpurchase']").val(JSON.stringify(itemArray));
             
             $('form#purchase_form').submit();
     });
   
   
   function filterData(data1)
      {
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

   $('#purchase_table').on('click', '.delete', function () {
   var row_id = $(this).attr("id");
   $(this).closest('tr').remove();
   });
   
   function total()
   {
         var total = 0;
         $("table.purchase_table").find('.accessAmount').each(function () {
            total += +$(this).val();
      });
      $("#subTotal").text(total.toFixed(2));
   }
   function grandTotal()
      {
         var Total = 0;
         $("table.purchase_table").find('.t_amount').each(function () {
            Total += +$(this).val();
         });
            $("#grandTotal").val(Total.toFixed(2));
      }
   
   function taxTotal()
   {
      var taxTotal = 0;
      $("table.purchase_table").find('.itemVatTk').each(function () {
         taxTotal += +$(this).val();
      });
      $("#taxTotal").text(taxTotal.toFixed(2));
      $("#taxTotal1").val(taxTotal.toFixed(2));
      
      var vatTotal = 0;
      $("table.purchase_table").find('.tti_total').each(function () {
         vatTotal += +$(this).val();
      });
      $("#vatTotal").text(vatTotal.toFixed(2));
      
      var atTotal = 0;
      $("table.purchase_table").find('.at_total').each(function () {
         atTotal += +$(this).val();
         
      });
      $("#atTotal").text(atTotal.toFixed(2));

      var sdtotal = 0;
      $("table.purchase_table").find('.sd_total').each(function () {
         sdtotal += +$(this).val();
      });
      $("#sdtotal").text(sdtotal.toFixed(2));

   }
   function addRow(data1)
   {

      var id=data1['items'].id;
      
      var table='<tr>'+
                     '<td class="purchase_data">'+
                        '<input type="hidden" class="item_id" name="item_id[]" value="'+data1['items'].id+'" id="'+data1['items'].id+'">'+
                        '<input type="hidden" class="hs_code_id" name="hs_code_id[]" value="'+data1['items'].hs_code_id+'" id="hs_code_'+data1['items'].id+'">'+
                        '<input type="hidden" class="hs_code" name="hs_code[]" value="'+data1['items'].hs_code+'" id="hs_code_'+data1['items'].id+'">'+
                        data1['items'].item_name+
                     '</td>'+
                     '<td>'+
                        '<input style="width:100px"type="number" name="boe_item_no[]" id="boe_item_name_'+id+'" class="form-control " autocomplete="off">'+
                     '</td>'+ 
                     '<td>'+
                        '<input style="width:100px"type="number" name="qty1[]" id="qty_'+id+'" value="0" onkeyup="getrate('+id+')" class="form-control get-data qty1" autocomplete="off" min="0">'+
                     '</td>'+ 
                     '<td >'+
                        '<input style="width:150px"type="number" name="accessAmount[]" inputmode="decimal" id="accessAmount_'+id+'" onkeyup="getrate('+id+')" value="0" class="accessAmount form-control get-data " autocomplete="off" min="0">'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:100px"type="text" name="price_change[]" readonly id="price_change_'+id+'"  class="price_change form-control" autocomplete="off">'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:70px"type="text" name="cd[]" readonly id="cd_'+id+'" value="'+data1['items'].cd+'"  class="form-control cd " autocomplete="off" readonly>'+
                     '</td>'+ 
                     '<td >'+
                        '<input style="width:100px"type="text" name="cdtotal[]" readonly id="cd_total_'+id+'"  class="form-control cd_total " autocomplete="off" readonly>'+
                     '</td>'+ 
                     '<td>'+
                        '<input style="width:70px"type="text" name="rd[]" readonly id="rd_'+id+'" value="'+data1['items'].rd+'"  class="form-control rd " autocomplete="off"readonly>'+
                     '</td>'+ 
                     '<td>'+
                        '<input style="width:100px"type="text" name="rdtotal[]" readonly id="rd_total_'+id+'"  class="form-control rd_total" autocomplete="off"readonly>'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:70px"type="text" name="sd[]" id="sd_'+id+'" onkeyup="getrate('+id+')" class="form-control sd" value="'+data1['items'].sd+'" autocomplete="off"readonly>'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:100px"type="text" name="sdtotal[]" readonly id="sd_total_'+id+'"  class="form-control sd_total" autocomplete="off"readonly>'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:100px"type="text" name="vatable_Valuel[]" readonly id="vatable_Value_'+id+'"  class="form-control vatable_Value" autocomplete="off" readonly>'+
                     '</td>'+
                     '<td>'+
                        '<select style="width:100px" onchange="getrate('+id+')"  name="vat_type[]" id="vat_type_'+id+'" class="form-control vat_type">'+   
                           '<option data-category ="1" value="1" selected>Standard Rate(15%)</option>'+
                           '<option data-category ="2" value="2">Zero Rate</option>'+
                           '<option data-category ="2" value="3">Exempted</option>'+
                           '<option data-category ="1" value="5">Others</option>'+
                        '</select>'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:70px"type="text" name="item_tax[]" class="form-control item_tax" value="'+data1['items'].vat+'" id="item_tax_'+id+'" readonly>'+
                     '</td>'+
                     '<td>'+  
                        '<input style="width:100px"type="text" name="item_tax_rs[]" id="item_tax_rs_'+id+'" class="form-control itemVatTk" readonly >'+
                     '</td>'+
                     '<td>'+
                        '<input style="width:70px"type="text" name="ait[]" readonly id="ait_'+id+'"  value="'+data1['items'].ait+'" class="form-control ait" autocomplete="off">'+
                     '</td>'+ 
                     '<td>'+
                        '<input style="width:100px"type="text" name="aitTotal[]" readonly id="ait_total_'+id+'"  class="form-control ait_total" autocomplete="off">'+
                     '</td>'+
                     '<td>'+
                        // '<input style="width:70px"type="text" name="at[]" onkeyup="getrate('+id+')" id="at_'+id+'" value="'+data1['items'].at+'"  class="form-control at" autocomplete="off">'+
                        '<select style="width:100px" onchange="getrate('+id+')"  name="at[]" id="at_'+id+'" class="form-control vat_type">'+   
                           '<option data-category ="1" value="'+data1['items'].at+'" selected> '+data1['items'].at+'</option>'+
                           '<option data-category ="2" value="0">0</option>'+
                           '<option data-category ="3" value="3">3</option>'+
                        '</select>'+
                        '</td>'+ 
                     '<td>'+
                        '<input style="width:100px"type="text" name="atTotal[]" readonly id="at_total_'+id+'"  class="form-control at_total" autocomplete="off">'+
                     '</td>'+ 
                     '<td>'+
                        '<select style="width:150px" name="rebate[]" id="rebate_'+id+'" class="form-control rebate">'+
                           '<option value="1" selected>Yes</option>'+
                           '<option value="0">No</option>'+
                           '<option value="2">Zero/Exempted</option>'+
                        '</select>'+
                     '</td>'+
                     '<td>'+  
                        '<input style="width:100px"type="text" name="t_amount[]" id="t_amount_'+id+'" class="form-control t_amount" readonly >'+
                     '</td>'+
                     '<td>'+
                        '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="hello(this.value);" value="" id=""><span class="fa fa-remove"></span></button>'+
                     '</td>'+
                  '<tr>';
      $('#purchase_table').append(table);
      total();
      taxTotal();
      grandTotal();
   }
   function getrate(id){
   var amount=$('#accessAmount_'+id).val();
   var qty=$('#qty_'+id).val();
   
   var cd=$('#cd_'+id).val();
   var rd=$('#rd_'+id).val();
   var sd=$('#sd_'+id).val();
   var vat=$('#item_tax_'+id).val();
   var ait=$('#ait_'+id).val();
   var at=$('#at_'+id).val();
   var rate=parseFloat(amount)/qty;
   if(qty==0){
   rate = amount;
   }
   
   $('#vat_type_'+id).on('keyup change click', function() {
   $('#rebate_'+id).val($(this) .find("option:selected").attr('data-category'));
   })
   
   var tti=$('#tti_'+id).val();
   
   var cdTk=Number(amount)*(Number(cd)/100);
   var rdTk=Number(amount)*(Number(rd)/100);
   var sdTK=(Number(amount) + Number(cdTk) + Number(rdTk))*(Number(sd)/100);
   var vatPirce=(Number(amount)+Number(cdTk)+Number(rdTk)+Number(sdTK))*(Number(vat)/100);
   var aitTk=Number(amount)*(Number(ait)/100);
   var atTk=(Number(amount)+Number(cdTk)+Number(rdTk)+Number(sdTK))*(Number(at)/100);

   $('#cd_total_'+id).val(cdTk.toFixed(2));
   $('#ait_total_'+id).val(aitTk.toFixed(2));
   $('#at_total_'+id).val(atTk.toFixed(2));
   $('#rd_total_'+id).val(rdTk.toFixed(2));
   $('#sd_total_'+id).val(sdTK);
   $('#t_amount_'+id).val((Number(amount)+Number(cdTk)+Number(rdTk)+Number(sdTK) +Number(vatPirce)+Number(aitTk)+Number(atTk)).toFixed(2));
   var totalamount=Number(amount)+Number(cdTk)+Number(rdTk)+Number(sdTK)+Number(vatPirce)+Number(atTk)+Number(aitTk);
   $('#price_change_'+id).val(rate.toFixed(2));
   $('#subtotal_'+id).val(totalamount.toFixed(2));
   $('#item_tax_rs_'+id).val(vatPirce.toFixed(2));
   
   //vatabale adition add
   var vatable_Value=((Number(amount)+Number(cdTk)+Number(rdTk)+Number(sdTK)).toFixed(2));
   //vatabale adition add
   $('#vatable_Value_'+id).val(vatable_Value);
   total();
   taxTotal();
   grandTotal();     
   }
   
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>