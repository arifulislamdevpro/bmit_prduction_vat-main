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
                                 <h4 class="text-dark">Production Foreign Sales</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New Foreign Sales
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url();?>Production_sales/add_foreign_sales" method="POST" name="sales_foreign" id="sales_foreign">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Customer<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" id="customer" name="customer" required>
                                             <option value="">
                                                Select Customer
                                             </option>
                                                <?php foreach ($customer as $value) { 
                                                   echo "<option data-address='$value->c_address' value='$value->id'".set_select('customer',$value->id).">$value->customer_name</option>";
                                                }?> 
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Customer');?></span>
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
                                             <?php echo ('Entry Date');?>
                                             <span class="text-danger"> *</span>
                                          </label>
                                          <input class="form-control" type="date" name="sales_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Country<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" id="country" name="country" required>
                                             <option value="">
                                                Select Customer
                                             </option>
                                                <?php foreach ($country as $value) { 
                                                   echo "<option value='$value->id'".set_select('country',$value->id).">$value->country_name</option>";
                                                }?> 
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('country');?></span>
                                       </div>
                                    </div>
                                    
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          LC Number
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="lc_no" class="form-control" type="text" name="lc_no" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('LC Number');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>
                                          LC Date
                                          <span class="text-danger"> *</span></label>
                                          <input class="form-control" id="lc_date" type="date" name="lc_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>

                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          Bill Of Entry
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="boe_number" class="form-control" type="text" name="boe_number" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Bill Of Entry');?></span>
                                       </div>
                                    </div>

                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label>
                                          Bill Of Entry Date 
                                          <span class="text-danger"> *</span></label>
                                          <input class="form-control" id="boe_date" type="date" name="boe_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice">
                                          BOE Item NO 
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="bin_no" class="form-control" type="number" name="bin_no" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('BOE Item NO ');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Data Source<span class="text-danger">*</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" name="data_source">
                                             <option value="Boe Data">
                                                Boe Data
                                             </option>
                                             <option value="Manual Entry for Service">
                                                Manual Entry for Service
                                             </option>
                                             </option> 
                                             <option value="Manual Entry for BoE">
                                                Manual Entry for BoE
                                             </option>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error(' Boe Data');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          CPC Code
                                          <span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="-1" aria-hidden="true" name="cpc_code_id">
                                             <option value="">
                                                select CPC Code
                                             </option>
                                             <?php foreach ($cpccode as $value) { 
                                                   echo "<option value='$value->id'".set_select('cpc_code',$value->id).">$value->cpc_description</option>";
                                                }?> 
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error(' CPC Code');?></span>
                                       </div>
                                    </div>

                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Custom house
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <select class="form-control select2 custom_house" tabindex="" aria-hidden="true" name="custom_house"id="custom_house">
                                             <option value="">
                                                select custom house
                                             </option>
                                             <?php foreach ($custom_house as $value) { 
                                                   echo "<option data-house_code='$value->house_code' value='$value->id'".set_select('custom_house',$value->id).">$value->house_name</option>";
                                                }?> 
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('custom_house');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          House Code
                                          <span class="text-danger"> *</span></label>
                                          <input type="text" class="form-control" id="house_code_display" value="" disabled/>
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Vehicle Info
                                          <span class="text-danger"> *</span></label>
                                          <input type="text" class="form-control" id="vehicle_info" name="vehicle_info" value=""/>
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Vehicle Type
                                          <span class="text-danger"> *</span></label>
                                          <input type="text" class="form-control" id=" vehicle_type" name="vehicle_type" value="" />
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">
                                          Destination
                                          <span class="text-danger"> *</span></label>
                                          <input type="text" class="form-control" id="destination" name="destination" value="" />
                                          <p style="color:#990000;"></p>
                                       </div>
                                    </div>
                                 
                                    <div class="col-md-12">
                          <div class="form-group">
                              <label for="exampleInputEmail1"></label>
                              <label for="type_direct" style="padding-left:5px" >Direct Export</label>&nbsp;<input type="radio" name="foreign_sales_type" id="type_direct" value="Direct" checked="checked">&nbsp;
                                <label for="type_indirect" style="padding-left:5px">Deemed Export</label>&nbsp;<input type="radio" name="foreign_sales_type" id="type_indirect" value="Indirect">
                            </div>
                           </div>   
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="form-group">
                                          <label for="exampleInputEmail1">Add Items</label>
                                          <input id="product_name" class="form-control" type="text" name="product_name" placeholder="Enter product name" autocomplete="off">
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
                                                      <th width="15%" class="text-center">Item Name<?php echo $this->lang->line('lbl_addpurchase_description');?></th>
                                                      <th width="15%" class="text-center">Available Qty</th>
                                                      <th width="10%" class="text-center">Sales Quantity<?php echo $this->lang->line('lbl_addpurchase_quantity');?> </th>
                                                      <th width="5%" class="text-center">Rate (BDT)</th>
                                                      <th width="5%" class="text-center">Value</th>
                                                      <th width="5%" class="text-center">Discount Rate (%)</th>
                                                      <th width="5%" class="text-center">Discount Amount (BDT)</th>
                                                      <th width="5%" class="text-center"> SD (BDT)</th>
                                                      <th width="5%" class="text-center">Vatable Value (BDT)</th>
                                                      <th width="5%" class="text-center">VAT(%)</th>
                                                      <th width="5%" class="text-center">VAT(BDT)</th>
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
                                                      <input type="text" class="form-control" name="vat_total" id="vat_total">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total SD(BDT)
                                                     
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" class="form-control" name="sd_total" id="sd_total">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                   Total Discount(BDT)
                                                     
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" class="form-control" name="discount_total" id="discount_total">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      <?php echo $this->lang->line('lbl_addpurchase_grandtotal');?>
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


<script type="text/javascript">
  $(document).ready(function()
  {
    $('#customer').change(function(){
            var customer = $(this).val();

            if(customer){
               var address = $(this).find(':selected').data('address');
               $('#address_display').val(address);
            }
        });
    $('#custom_house').change(function(){
            var house_id = $(this).val();
            if(house_id){
               var house_code = $(this).find(':selected').data('house_code');
               $('#house_code_display').val(house_code);

            }
        });

        var mapping = { };
         $(function(){
                  
                  $('#product_name').autoComplete({
                     minChars: 1,
                     source: function(term, suggest){
                        term = term.toLowerCase();
                        $.ajax({
                           url: "<?php echo base_url('Production_sales/getProductsNameForeignSales/') ?>/"+term,
                           type: "GET",
                           dataType: "json",
                           success: function(data){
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
                           url:"<?php echo base_url('Production_sales/getProductUseNameForeignSales/') ?>/"+mapping[ui],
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

    $("table.sales_table").on("keyup change",'input[name^="qty1"]', function (event) 
    {
          var currentRow=$(this).closest("tr");
          var ii=+currentRow.find('input[name^="id"]').val();
          var qty1=+currentRow.find('input[name^="qty1"]').val();
          var c_stock=+currentRow.find('input[name^="c_stock"]').val();
          var available_qty=+currentRow.find('input[name^="hidden_available_qty"]').val();
          var price=+currentRow.find('input[name^="price_change"]').val();
          var sd_rate=+currentRow.find('input[name^="sd_amount"]').val();
          var subtotal=+price * qty1;

          var sd_amount =+sd_rate;
          var vat_rate =+currentRow.find('input[name^="vat"]').val();
          var vat_amount =+ (subtotal +sd_amount)*vat_rate/100;
          currentRow.find('input[name^="subtotal"]').val(subtotal.toFixed(2));
          currentRow.find('input[name^="sd_amount"]').val(0);
          currentRow.find('input[name^="vat_amount"]').val(0);
          currentRow.find('input[name^="amount_w_sd"]').val(subtotal.toFixed(2));
          currentRow.find('input[name^="vatable_value"]').val(subtotal.toFixed(2));

          var qty = parseInt(qty1);
          var stock = parseInt(c_stock);

          if(qty>stock){

    $("#salesSubmit").hide();
   
      }
      else{
        $("#salesSubmit").show();
       
      }
           sdTotal();
           vatTotal();
           discountTotal();
           grandTotal(); 
    });
    $("table.sales_table").on("keyup change",'input[name^="discount_rate"]', function (event) 
    {
          var currentRow=$(this).closest("tr");
          var ii=+currentRow.find('input[name^="id"]').val();
          var qty1=+currentRow.find('input[name^="qty1"]').val();
          var c_stock=+currentRow.find('input[name^="c_stock"]').val();
          var available_qty=+currentRow.find('input[name^="hidden_available_qty"]').val();
          var price=+currentRow.find('input[name^="price_change"]').val();
          var sd_rate=+currentRow.find('input[name^="sd_amount"]').val();
          var subtotal=+price * qty1;
          
          var sd_amount =+sd_rate;
          var vat_rate =+currentRow.find('input[name^="vat"]').val();
          var vat_amount =+ (subtotal +sd_amount)*vat_rate/100;
          currentRow.find('input[name^="subtotal"]').val(subtotal.toFixed(2));
          currentRow.find('input[name^="sd_amount"]').val(0);
          currentRow.find('input[name^="vat_amount"]').val(0);
          currentRow.find('input[name^="amount_w_sd"]').val(subtotal.toFixed(2));
          currentRow.find('input[name^="vatable_value"]').val(subtotal.toFixed(2));
          var dis_rate=+currentRow.find('input[name^="discount_rate"]').val();
          var dis_amount=(subtotal*dis_rate)/100;
          console.log(dis_amount);
          currentRow.find('input[name^="discount_amount"]').val(dis_amount.toFixed(2));
          
          currentRow.find('input[name^="subtotal"]').val((subtotal.toFixed(2))-(dis_amount.toFixed(2)));
          var qty = parseInt(qty1);
          var stock = parseInt(c_stock);

          if(qty>stock){
    $("#salesSubmit").hide();
      }
      else{
        $("#salesSubmit").show();
       
      }
           sdTotal();
           vatTotal();
           discountTotal();
          grandTotal(); 
    });

        $('#sales_table').on('click', '.delete', function () {

          var row_id = $(this).attr("id");
          $(this).closest('tr').remove();

          var currentRow=$(this).closest("tr");
          var ii=+currentRow.find('input[name^="id"]').val();
          itemArray[ii]=null;
          $('#largeArea').val(JSON.stringify(itemArray));
          sdTotal();
           vatTotal();
           discountTotal();
          grandTotal(); 
        });

 

        $(document).on("click",".salesSubmit",function(){
          var ii=0;
          itemArray = new Array();
          var data="";
          $('.sales_data').each(function(){
              var currentRow=$(this).closest("tr");
              var qty1=+currentRow.find('input[name^="qty1"]').val();
              var item_id=+currentRow.find('input[name^="item_id"]').val();
              var rate=+currentRow.find('input[name^="price_change"]').val();
              var amount=+currentRow.find('input[name^="subtotal"]').val();
              var hsid=+currentRow.find('input[name^="hsid"]').val();

              var discount_rate=+currentRow.find('input[name^="discount_rate"]').val();
              var discount_amount=+currentRow.find('input[name^="discount_amount"]').val();

              var vatable_value=+currentRow.find('input[name^="vatable_value"]').val();
              var amount_w_sd=+currentRow.find('input[name^="amount_w_sd"]').val();
              var vat_amount=+currentRow.find('input[name^="vat_amount"]').val();
              var sd_amount=+currentRow.find('input[name^="sd_amount"]').val();
              
              var items={
              "item_id":item_id,
              "qty":qty1,
              "rate":rate,
              "amount":amount,
              "vatable_value":vatable_value,
              "amount_w_sd":amount_w_sd,
              "vat_amount":vat_amount,
              "sd_amount":sd_amount,
              "discount_amount":discount_amount,
              "discount_rate":discount_rate,
              "hsid":hsid,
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
    var vat = 0;
    var sd = 0;
    $("table.sales_table").find('input[name^="subtotal"]').each(function () {
      total += +$(this).val();
    });
    $("table.sales_table").find('input[name^="vat_amount"]').each(function () {
      vat += +$(this).val();
    });
    $("table.sales_table").find('input[name^="sd_amount"]').each(function () {
      sd += +$(this).val();
    });
    $("#grandTotal").val(total.toFixed(2));
  }
  function vatTotal()
  {
    var vat = 0;
    
    $("table.sales_table").find('input[name^="vat_amount"]').each(function () {
      vat += +$(this).val();
    });
   
    $("#vat_total").val(vat.toFixed(2));
  }
  function sdTotal()
  {
    var sd = 0;
    $("table.sales_table").find('input[name^="sd_amount"]').each(function () {
      sd += +$(this).val();
    });
   
    $("#sd_total").val(sd.toFixed(2));
  }
  function discountTotal()
  {
    var discount = 0;
    
    $("table.sales_table").find('input[name^="discount_amount"]').each(function () {
      discount += +$(this).val();
    });
   
    $("#discount_total").val(discount.toFixed(2));
  }
  function addRow(data1)
  {
      var tax_amount= (data1['items'].vat/115)*data1['items'].sales_price;
      var table='<tr>'+                                  
                '<td class="sales_data">'+
                  '<input width="250px" type="hidden" name="item_id" value="'+data1['items'].id+'" id="'+data1['items'].id+'"><input type="hidden"class="hsid" name="hsid" value="'+data1['items'].hsid+'" id="'+data1['items'].hsid+'">'+
                  data1['items'].item_name+
                '</td>'+

                '<td>'+
                '<input  type="number" name="c_stock" id="c_stock"  value="'+data1['items'].cstock+'" class="c_stock" autocomplete="off" readonly>'+
                
                '<td>'+
                  '<input width="" type="number" name="qty1" id="qty1" min="0" class="" autocomplete="off" step="any" max="">'+
                  
                '</td>'+
                '<td>'+
                  '<input  type="number" name="price_change" id="price_change"  value="'+data1['items'].sales_price+'" step="any" autocomplete="off">'+
                  '<input type="hidden" name="price" id="price" value="'+data1['items'].sales_price+'" class=" get-data price">'+
                '</td>'+

                '<td>'+
                  '<input width="250px" type="text" name="amount_w_sd" id="amount_w_sd" value="" class="amount_w_sd" autocomplete="off">'+  
                '</td>'+

                '<td>'+
                  '<input width="" type="number" name="discount_rate" id="discount_rate" min="0" class="" autocomplete="off" step="any" max="">'+
                '</td>'+

                '<td>'+
                  '<input width="250px" type="text" name="discount_amount"  id="discount_amount"   class="" autocomplete="off" readonly>'+
                '</td>'+
                '<td>'+
                  '<input width="250px" type="text" name="sd_amount"  id="sd_amount" value="0"  class="" autocomplete="off" readonly>'+
                '</td>'+

                '<td>'+
                  '<input width="250px" type="text" name="vatable_value" id="vatable_value"  class="" autocomplete="off">'+
                '</td>'+
                '<td>'+
                  '<input width="250px" type="text" width="250px" name="vat" id="vat" value="0" class="vat" autocomplete="off" readonly>'+
                '</td>'+

                '<td>'+
                  '<input width="250px" type="text" name="vat_amount" id="vat_amount"   class="" autocomplete="off" readonly>'+
                '</td>'+
                
                '<td>'+
                  '<input width="250px" type="text" name="subtotal" id="subtotal" class="form-control subtotal" value="'+data1['items'].sales_price * 0 +'" readonly>'+
                '</td>'+
                '<td>'+
                      '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="hello(this.value);" value="" id=""><span class="fa fa-remove"></span></button>'+ 
                '</td>'+
              '<tr>';
         
              $('#sales_table').append(table);
              sdTotal();
           vatTotal();
           discountTotal();
          grandTotal(); 
      }
      
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>
