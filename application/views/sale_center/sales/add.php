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
                                 <h4 class="text-dark">Sales</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Local Sales
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url();?>SalesCenterPos/store" method="POST" name="purchaseLocal" id="purchaseLocal">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Customer<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" id="customer_id" name="customer" required>
                                             <option value="">
                                                Select Customer
                                             </option>
                                             <?php foreach ($customer as $value) { 
                                                echo "<option data-address='$value->c_address' value='$value->id'".set_select('customer',$value->id).">$value->customer_name</option>";
                                                }?>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('customer');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Customer Address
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
                                             <?php echo ('Sales Date');?>
                                             <span class="text-danger"> *</span>
                                          </label>
                                          <input class="form-control" type="date" name="sales_date" id="datetime" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          Vehicle Info
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="vehicle_info" class="form-control" type="text" name="vehicle_info" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error(' Vehicle Info');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          Destination
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="destination" class="form-control" type="text" name="destination" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Destination');?></span>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">Add Items</label>
                                          <input id="product_name" class="form-control product_name" type="text" name="product_name" placeholder="Enter product name" autocomplete="off">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="box-body no-padding">
                                          <div class="table-responsive">
                                             <!-- purchase_table -->
                                             <table class="table table-bordered sales_table" id="sales_table">
                                                <thead>
                                                   <tr class="tbl_header_color dynamicRows">
                                                      <th width="15%" class="text-center">Item Name</th>
                                                      <th width="10%" class="text-center">Available Qty</th>
                                                      <th width="5%" class="text-center">Sales Quantity</th>
                                                      <th width="5%" class="text-center">Rate (BDT)</th>
                                                      <th width="5%" class="text-center">Value</th>
                                                      <th width="5%" class="text-center">Discount Rate (%)</th>
                                                      <th width="5%" class="text-center">Discount Amount (BDT)</th>
                                                      <th width="20%" class="text-center">After Discount Amount (BDT)</th>
                                                      <th width="5%" class="text-center">SD(%)</th>
                                                      <th width="5%" class="text-center">SD (BDT)</th>
                                                      <th width="5%" class="text-center">Vatable Value</th>
                                                      <th width="5%" class="text-center">VAT Type</th>
                                                      <th width="5%" class="text-center"  id= "t_type">Trading Type</th>
                                                      <th width="5%" class="text-center">VAT%</th>
                                                      <th width="5%" class="text-center">VAT (BDT)</th>
                                                      <th width="5%" class="text-center">Vds</th>
                                                      <th width="5%" class="text-center">Total Amount	</th>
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
                                                   <td align="right"><strong>
                                                      Total Vat(BDT)
                                                   </td>
                                                   <td align="left"><strong id="taxTotal"></strong>
                                                      <input type="text" name="vat_total" id="vat_total" class="form-control"  size="3" readonly="" value="">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total SD(BDT)
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" name="sd_total" id="sd_total" class="form-control"  size="3" readonly="" value="">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Grand Discount(BDT)
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" name="dis_total" id="dis_total" class="form-control"  size="3" readonly="" value="">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Grand Total(BDT)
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
                                          <textarea placeholder="" rows="3" class="form-control" name="comments" id="largeArea1"></textarea>
                                          <input type="hidden" name="largeArea" id="largeArea">
                                          <input type="hidden" name="temptext" id="temptext">
                                       </div>
                                       <center>
                                          <input type="submit" name="salesSubmit" value="Submit" class="btn btn-info btn-flat salesSubmit" id="salesSubmit">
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
   let dtElem = document.getElementById('datetime');
   let minDate = new Date();
   let maxDate = new Date();
   maxDate.setDate(minDate.getDate() + 61);

   dtElem.min = formatDate(minDate);
   dtElem.max = formatDate(maxDate);

   function formatDate(date) {
      let dd = String(date.getDate()).padStart(2, '0');
      let mm = String(date.getMonth() - 1).padStart(2, '0');
      let yyyy = date.getFullYear();
      return `${yyyy}-${mm}-${dd}`;
   }
</script>
<script>
   $('#customer_id').on('keyup change click', function(){
        var customer_id = $(this).val();

        if(customer_id){
         
           var address = $(this).find(':selected').data('address');
           $('#address_display').val(address);
        }
   
    });

   
     $(document).ready(function()
     {
   
        var mapping = { };
        $(function(){
                 
                 $('#product_name').autoComplete({
                 
                    minChars: 1,
                    source: function(term, suggest){
                       term = term.toLowerCase();
                       
                       $.ajax({
                          url: "<?php echo base_url('SalesCenterPos/getSalesProductsNameLocal/') ?>/"+term,
                          type: "GET",
                          dataType: "json",
                          
                          success: function(data){
                             console.log(data);
                             var suggestions = [];
                             for(var i = 0; i < data.length; ++i) {
                                suggestions.push(data[i].name);
                                mapping[data[i].name] = data[i].id;
                             }
                             suggest(suggestions);
                             }
                       });
                    },
                    onSelect: function(event, ui) {
                       $.ajax({
                    
                          url:"<?php echo base_url('SalesCenterPos/getSalesProductLocal/') ?>/"+mapping[ui],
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
   
           var ii=0;
              itemArray = new Array();

                 $('#sales_table').on('click', '.delete', function () {
                    var row_id = $(this).attr("id");
                    $(this).closest('tr').remove();
   
                    var currentRow=$(this).closest("tr");
                    var ii=+currentRow.find('input[name^="id"]').val();
                    itemArray[ii]=null;
                    $('#largeArea').val(JSON.stringify(itemArray));
                    sdTotal()
                    vatTotal()
                    grandTotal();
                 });
   
                 $(document).on("click", ".salesSubmit",function(){
                    // e.preventDefault();
                    var ii=0;
                    itemArray = new Array();
                    var data="";
                    $('.sales_data').each(function(){
                       var currentRow=$(this).closest("tr");
                       var qty1=+currentRow.find('input[name^="qty1"]').val();
                       var item_id=+currentRow.find('input[name^="item_id"]').val();
                       var hsid=+currentRow.find('input[name^="hsid"]').val();
                       var rate=+currentRow.find('input[name^="price_change"]').val();
                       var amount_w_sd=+currentRow.find('input[name^="amount_w_sd"]').val();
   
                       var discount_rate=+currentRow.find('input[name^="dis_rate"]').val();
                       var discount_amount=+currentRow.find('input[name^="dis_amount"]').val();
   
                       var sd_rate=+currentRow.find('input[name^="sd"]').val();
                       var sd_amount=+currentRow.find('input[name^="sd_amount"]').val();
                       var vatable_value=+currentRow.find('input[name^="vatable_value"]').val();
                       var sprice_after_discount=+currentRow.find('input[name^="sprice_after_discount"]').val();
                       var vat_type=+currentRow.find('.vat_type').val();
   
                       if(vat_type == 5){
                          var vat_r=+currentRow.find('select[name^="vat_cal_others"]').val();
                       }else{
                          var vat_r=+currentRow.find('input[name^="vat_r"]').val();
                       }

                       var vat_amount=+currentRow.find('input[name^="vat_amount"]').val();
                       var t_amount=+currentRow.find('input[name^="subtotal"]').val();
                       var vds_value=+currentRow.find('.vds').val();
                       
                       var items={
                          "item_id":item_id,
                          "qty":qty1,
                          "rate":rate,
                          "vatable_value":vatable_value,
                          "hsid":hsid,
                          "sprice_after_discount":sprice_after_discount,
                          "amount_w_sd":amount_w_sd,
                          "t_amount":t_amount,
                          "vat_amount":vat_amount,
                          "sd_amount":sd_amount,
                          "sd_rate":sd_rate,
                          "vds":vds_value,
                          "vat_type":vat_type,
                          "vat_r":vat_r,
                          "discount_rate":discount_rate,
                          "discount_amount":discount_amount
                       }
                       itemArray[ii]=items;
   
                       $('#largeArea').val(JSON.stringify(itemArray));
                       ii++;
   
                    });
                    $("input[name='temptext']").val(JSON.stringify(itemArray));
                    $("input[name='temptext1']").val(data);
   
                    });
   
     });
   
   
     function filterData(data1)
        {
              var flag=0;
              $("table.sales_table").find('input[name^="item_id"]').each(function () {
                    if(data1['items'].id  == +$(this).val())
                    {
                    flag=1;
                    alert("Oops Product Already In Sales !!");
                    }   
              });
              if(flag == 0){
                 
                    addRow(data1);        
              }
        }  

           function grandTotal()
           {
              var total = 0;
              $("table.sales_table").find('input[name^="subtotal"]').each(function () {
                 total += +$(this).val();
              });

               $("#grandTotal").val(total.toFixed(2));
           }
   
           function vatTotal()
           {
              
              var total_vat = 0;
              $("table.sales_table").find('input[name^="vat_amount"]').each(function () {
                 total_vat += +$(this).val();
              });
              $("#vat_total").val(total_vat.toFixed(2));
             
           }
   
           function sdTotal()
           {
              var sd_total = 0;
              
              $("table.sales_table").find('input[name^="sd_amount"]').each(function () {
                 sd_total += +$(this).val();
              });
              
              $("#sd_total").val(sd_total.toFixed(2));
           }
   
           function disTotal()
           {
              var dis_total = 0;
              
              $("table.sales_table").find('input[name^="dis_amount"]').each(function () {
                 dis_total += +$(this).val();
              
              });
              
              $("#dis_total").val(dis_total.toFixed(2));
           }

     function addRow(data1)
    {

        var id=data1['items'].id;

        var table='<tr>'+                                  
                 '<td class="sales_data">'+
                    '<input type="hidden" name="item_id" value="'+data1['items'].id+'" id="'+data1['items'].id+'"><input type="hidden"class="hsid" name="hsid" value="'+data1['items'].hsid+'" id="'+data1['items'].hsid+'">'+
                    data1['items'].item_name+
                 '</td>'+
   
                 '<td>'+
                 '<input  type="number" name="c_stock" id="c_stock_'+id+'"  value="'+data1['items'].cstock+'" class="c_stock" autocomplete="off" readonly>'+
                 '</td>'+
   
                 '<td>'+
                    '<input width="" type="number" name="qty1" id="qty1_'+id+'" onkeyup="getrate('+id+')" min="1" class="" autocomplete="off" max="'+data1['items'].cstock+'" required>'+
                    
                 '</td>'+
                 
                 '<td>'+
                    '<input  type="number" name="price_change" id="price_change_'+id+'"  value="'+data1['items'].sales_price+'" class="" autocomplete="off">'+
                    '<input type="hidden" name="price" id="price" value="'+data1['items'].sales_price+'" class=" get-data price">'+
                 '</td>'+
                 
                 '<td>'+
                    '<input width="" type="text" name="amount_w_sd"onkeyup="getrate('+id+')" id="amount_w_sd_'+id+'" value="" class="amount_w_sd" autocomplete="off">'+  
                 '</td>'+
                 '<td>'+
                    '<input width="250px" type="number" name="dis_rate" onkeyup="getrate('+id+')" id="dis_rate_'+id+'"  class="" autocomplete="off">'+
                 
                 '</td>'+
                 '<td>'+
                    '<input width="250px" type="text" name="dis_amount" onkeyup="getrate('+id+')" id="dis_amount_'+id+'"  class="" autocomplete="off">'+
                 
                 '</td>'+
                 '<td>'+
                 
                 '<input type="text" name="sprice_after_discount"onkeyup="getrate('+id+')" value="" id="sprice_after_discount_'+id+'">'+
                 
                 '</td>'+
                 '<td>'+
                    '<input width="250px"type="text" name="sd" id="sd_'+id+'"onkeyup="getrate('+id+')"  value="'+data1['items'].sd+'" class="" autocomplete="off">'+
                    
                 '</td>'+
   
                 '<td>'+
                    '<input width="250px" type="text" name="sd_amount" onkeyup="getrate('+id+')" id="sd_amount_'+id+'"  class="" autocomplete="off">'+
                 
                 '</td>'+
                 
                 
   
                 '<td>'+
                    '<input width="250px" type="text" name="vatable_value" onkeyup="getrate('+id+')" id="vatable_value_'+id+'"  class="" autocomplete="off">'+
                    
                 '</td>'+
   
   
                 '<td width="">'+
   
                    '<select style="width:250px" name="vat_type"  id="vat_type_'+id+'" onchange="getrate('+id+')" class="vat_type">'+
                           '<option  value="0" data-vat="0" selected>please select</option>'+                         
                          '<option  value="1" data-vat="15" >Standard Rate(15%)</option>'+
                          '<option  value="3" data-vat="0">Exempted</option>'+
                          '<option  value="4" data-vat="specific">Specific</option>'+
                          '<option  value="5" data-vat="7.5">Other Than Standard Rate </option>'+
                          '<option  value="6" data-vat="15" data-vat-mrp="15">MRP</option>'+
                          '<option  value="7"  data-vat-retail="0" data-vat="retail">Retail/Whole Sale/Trade Base</option>'+
                    '</select>'+
                 '</td>'+
   
                 '<td width="">'+
                    '<select style="width:250px" name="trade_category"  id="trade_category_'+id+'" onchange="getrate('+id+')" class="trade_category" disabled>'+                         
                          '<option  value="0" data-trade="0" selected>please select</option>'+
                          '<option  value="1" data-trade="5">COMMERCIAL IMPORT(5%)</option>'+
                          '<option  value="2" data-trade="2">Petrolium/Lpg/Others(2%)</option>'+
                          '<option  value="3" data-trade="5">Super Shop(5%)</option>'+
                          '<option  value="4" data-trade="2.4">Medicine Related(2.4%)</option>'+
                          '<option  value="5" data-trade="2.4">Gas Supply & Distribution(2.4%)</option>'+
                    '</select>'+
                 '</td>'+
                 
                 '<td>'+
                    '<input type="text" width="250px" name="vat_r" value="'+data1['items'].vat+'" id="vat_'+id+'" onkeyup="getrate('+id+')" class="vat" autocomplete="off">'+
                 '</td>'+
   
                 '<td>'+
                    '<input width="250px" type="text" name="vat_amount" id="vat_amount_'+id+'" onblur="getrate('+id+')"  class="" autocomplete="off">'+
                    
                 '</td>'+
                 '<td>'+
                    '<select style="width:150px" name="vds[]" id="vds_'+id+'" class="vds">'+
     
                    '<option value="1" >Yes</option>'+
                    '<option value="0" selected>No</option>'+
                    
                    '</select>'+
                 '</td>'+
                 
                 '<td>'+
                    '<input width="250px" type="text" name="subtotal" id="subtotal_'+id+'" class=" subtotal" value="'+data1['items'].sales_price * 0 +'" readonly>'+
                    
                 '</td>'+
                 '<td>'+
                       '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="hello(this.value);" value="" id=""><span class="fa fa-remove"></span></button>'+ 
                 '</td>'+
              '<tr>';
           
              $('#sales_table').append(table);
              sdTotal();
              vatTotal();
              disTotal();
              grandTotal();
        }
   
   
     function getrate(id){
            
      var s_qty = $('#qty1_'+id).val();
        var c_stock=$('#c_stock_'+id).val();
        var qty = parseInt(s_qty);
        var stock = parseInt(c_stock);
     /////quantity check
           if(qty > stock){
              $("#salesSubmit").hide();
           }
           else{
                 $("#salesSubmit").show();
                 
                 }     
     /////value
        var s_rate=$('#price_change_'+id).val();
        var to_amount = s_qty*s_rate;
        $('#amount_w_sd_'+id).val(to_amount.toFixed(2));


   
     /////with discount Value
        var amount_w_sd=$('#amount_w_sd_'+id).val();
        var dis_rate=$('#dis_rate_'+id).val();
        var dis_amount=(amount_w_sd*dis_rate)/100;
        $('#dis_amount_'+id).val(dis_amount.toFixed(2));
        var price_out_vat =(amount_w_sd-dis_amount);
        $('#sprice_after_discount_'+id).val(price_out_vat.toFixed(2));
        var aft_dis_value =$('#sprice_after_discount_'+id).val();

      ////sd
        var sd_rate=$('#sd_'+id).val();
        var sd_amount=Number((sd_rate*aft_dis_value)/100);
        $('#sd_amount_'+id).val(sd_amount.toFixed(2));
        var vatable_value= parseFloat(aft_dis_value)+parseFloat(sd_amount);
        $('#vatable_value_'+id).val(vatable_value);
        $('#subtotal_'+id).val(vatable_value);
   
           vatTotal();
           sdTotal();
           disTotal();
           grandTotal();
   
     $('#dis_rate_'+id).on('keyup change', function(){ 
           var amount_w_sd=$('#amount_w_sd_'+id).val();
           var dis_rate=$('#dis_rate_'+id).val();
           var dis_amount=Number((amount_w_sd*dis_rate)/100);
           $('#dis_amount_'+id).val(dis_amount.toFixed(2));
           var price_out_vat =(amount_w_sd-dis_amount);
           $('#sprice_after_discount_'+id).val(price_out_vat.toFixed(2));
           var after_dis_value = $('#sprice_after_discount_'+id).val();
           var sd_amount=$('#sd_amount_'+id).val();
           var vatable_final=(after_dis_value+sd_amount);
           $('#vatable_value_'+id).val(vatable_final.toFixed(2));
           $('#subtotal_'+id).val(vatable_final);
   
           vatTotal();
           sdTotal();
           disTotal();
           grandTotal();
        })
   
        $('#vat_type_'+id).on('keyup change click', function(){
           var vat_rate = $('#vat_type_'+id).find(':selected').data('vat');
   
                 if(vat_rate == "15"){
                 $('#vds_'+id).val(0);
               //   $('#t_type').attr('hidden',true);
                 $('#trade_category_'+id).attr('hidden',true);

                 $('#vat_'+id).attr('disabled',true);
                 $('#vat_'+id).val(vat_rate);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_rate)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
                 
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
                 else if(vat_rate == "0"){
                 $('#vds_'+id).val(0);
               //   $('#t_type').attr('hidden',true);
                 $('#trade_category_'+id).attr('hidden',true);
                 $('#vat_'+id).attr('disabled',true);
                 $('#vat_'+id).val(vat_rate);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_rate)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
   
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
   
                 }
                 else if(vat_rate == "specific"){
                 $('#vds_'+id).val(1);
               //   $('#t_type').attr('hidden',true);
                 $('#trade_category_'+id).attr('hidden',true);
                 $('#vat_'+id).attr('disabled',false);
                    var qtyspec=$('#qty1_'+id).val();
                    var vat_ratespec=$('#vat_'+id).val();
                    var specific= (qtyspec*vat_ratespec);
                    
                    $('#vat_amount_'+id).val(specific);
                    var vatable_amount = $('#vatable_value_'+id).val();
                    var vat_amount = specific;
                    var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
                 else if(vat_rate == "7.5"){
                 $('#vds_'+id).val(1);
               //   $('#t_type').attr('hidden',true);
                 $('#trade_category_'+id).attr('hidden',true);
                 $('#vat_'+id).attr('disabled',true);
                 $('#vat_'+id).val(vat_rate);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_rate)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
   
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
                 else if(vat_rate == "retail"){
                 $('#trade_category_'+id).attr('hidden',false).attr('disabled',false);
               //   $('#t_type').attr('hidden',false);
                 }   
   
              vatTotal();
              sdTotal();
              disTotal();
              grandTotal();
        });

        $('#vat_'+id).on('keyup change click', function(){
        $('#vds_'+id).val(1);
        var qtyspec=$('#qty1_'+id).val();
        var vat_ratespec=$('#vat_'+id).val();
        var specific= (qtyspec*vat_ratespec);
                    
        $('#vat_amount_'+id).val(specific);
              vatTotal();
              sdTotal();
              disTotal();
              grandTotal();
        })
   
        $('#trade_category_'+id).on('keyup change click', function(){
        var vat_trade = $('#trade_category_'+id).find(':selected').data('trade');

        if(vat_trade == "5"){
           $('#vds_'+id).val(1);
                 $('#vat_'+id).val(vat_trade);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_trade)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
                 if(vat_trade == "2"){
                 $('#vds_'+id).val(1);
                 $('#vat_'+id).val(vat_trade);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_trade)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
   
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
   
                 if(vat_trade == "2.4"){
                    $('#vds_'+id).val(1);
                 $('#vat_'+id).val(vat_trade);
                 var vatable_amount = $('#vatable_value_'+id).val();
                 var vat_amount=(vatable_amount*vat_trade)/100;
                 $('#vat_amount_'+id).val(vat_amount.toFixed(2));
   
                 var total_amount = parseFloat(vat_amount)+parseFloat(vatable_amount);
              
              $('#subtotal_'+id).val(total_amount.toFixed(2));
                 }
                 vatTotal();
              sdTotal();
              disTotal();
              grandTotal();
        })
   }
   
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>