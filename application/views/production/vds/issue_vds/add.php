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
                                 <h4 class="text-dark">Issue VDS</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add New VDS
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url();?>Production_Vds_Issue/add_Vds" method="POST" name="vds_form" id="vds_form">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Supplier<span class="text-danger"> *</span></label>
                                          <select class="form-control select2 supplier" tabindex="" aria-hidden="true" id="supplier" name="supplier" required>
                                             <option value="">
                                                Select Supplier 
                                             </option>
                                             <?php foreach ($supplier as $value) {
                                                echo "<option value='$value->id'".set_select('supplier',$value->id).">$value->supplier_name</option>";
                                                }
                                                ?>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('supplier');?></span>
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
                                 </div>
                                 <div class="row">
                                    <div class="col-md-12">
                                       <div class="box-body no-padding">
                                          <div class="table-responsive">
                                             <!-- item_table -->
                                             <table class="table table-bordered item_table" id="item_table">
                                                <thead>
                                                   <tr class="tbl_header_color dynamicRows">
                                                      <th width="15%" class="text-center">Invoice No</th>
                                                      <th width="10%" class="text-center">Challan Date</th>
                                                      <th width="18%" class="text-center">Amount</th>
                                                      <th width="15%" class="text-center">Vat Amount</th>
                                                      <th width="15%" class="text-center">Deducted Vat</th>
                                                      <th width="15%" class="text-center">Payment Amount</th>
                                                      <th width="5%" class="text-center">Payment Date</th>
                                                      <th width="20%" class="text-center">Account Code</th>
                                                      <th width="5%" class="text-center">Bank Challan serial</th>
                                                      <th width="5%" class="text-center">Bank Name</th>
                                                      <th width="5%" class="text-center">Branch Name</th>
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
                                                      Total Amount(BDT)
                                                   </td>
                                                   <td align="left"><strong id="taxTotal"></strong>
                                                      <input type="text" class="form-control" name="total_amount1" id="total_amount1">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total Vat(BDT)
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" class="form-control" name="total_vat1" id="total_vat1">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total VDS(BDT)
                                                   </td>
                                                   <td align="left"><strong id="atTotal"></strong>
                                                      <input type="text" class="form-control" name="total_vds1" id="total_vds1">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right"><strong>
                                                      Total Payment(BDT)
                                                   </td>
                                                   <td align="left">
                                                      <input type="text" name="total_payment1" class="form-control" id="total_payment1" readonly size="2">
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
                                          <input type="hidden" name="allvds" id="allvds">
                                          <input type="hidden" name="p_inv" id="p_inv">
                                          <input type="hidden" name="s_inv" id="s_inv">                                       
                                       </div>
                                       <center>
                                          <input type="submit" name="vdsSubmit" value="Submit" class="btn btn-info btn-flat vdsSubmit" id="vdsSubmit">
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
   $(document).ready(function(){
    
    $(document).on('change', '.supplier', function(){
      var id=$(".supplier").val();
      $.get('<?php echo base_url('Production_Vds_Issue/getPinvoiceItem'); ?>/'+id, function(data1, status){
        
      let dst = JSON.parse(data1);
        addRow(dst);
   
      })
      
    })
    
    $(document).on('change', '.invoice_item', function(e) {
      var index = $('.invoice_item').index(this);
   
      var s_inv = $('#s_inv').val();
      var c_val = $(this).val();
      if(_.isEmpty(s_inv)){
         if(!_.isEmpty(c_val)){
            s_inv =c_val;
         }
      }else{
         if(!_.isEmpty(c_val)){
            s_inv = s_inv+','+c_val;
         }
      }
      $('#s_inv').val(s_inv)
      var id=$(".supplier").val();
      $.get('<?php echo base_url('Production_Vds_Issue/getPinvoiceItem'); ?>/'+id, function(data1, status){
         let s_inv_arr = s_inv.split(',');
         s_inv_arr = _.uniq(s_inv_arr);
         let dst = JSON.parse(data1);
         let data = _.filter(dst, function(row){
           let valid = _.includes(s_inv_arr, row.vendor_invoice);
           return !valid;
         })
         if(!_.isEmpty(data)){
            addRow(data);
         }
         
      });
   
      // second ajax call for get details about vendor invoice
       $.get('<?php echo base_url('Production_Vds_Issue/getPinvoiceDetails'); ?>/'+c_val, function(data1, status){
            // nearest class input box set value 
            var dst = JSON.parse(data1);
            $('.inv_amount:eq('+index+')').val(dst.grand_total);
            $('.deducted_vat:eq('+index+')').val(dst.tax_amount).trigger("change");
            $('.deducted_vat').trigger("change");
            
            $('.vat_amount:eq('+index+')').val(dst.total_tax);
            $('.inv_date:eq('+index+')').val(dst.chalan_date);

         totalVds();
         totalVat();
         totalAmount();
       });

   });
   
   
   $("#vdsSubmit").on("click", function(e){
      e.preventDefault();
      var ii=0;
      vdsArray = new Array();
      
      var validates = true;
   
      $('.vds_data').each(function(){
         var currentRow=$(this).closest("tr");
         var invoice_item =  currentRow.find('.invoice_item').val();     
       
         var inv_date = currentRow.find('.inv_date').val();
         var bank_name = currentRow.find('.bank_name').val(); 
         var branch_name = currentRow.find('.branch_name').val(); 
         var account_code = currentRow.find('.account_code').val();
         var deposit_serial = currentRow.find('.deposit_serial').val();
         var inv_amount = currentRow.find('.inv_amount').val();
         var vat_amount = currentRow.find('.vat_amount').val();
         var deducted_vat = currentRow.find('.deducted_vat').val();
         var diposit_date = currentRow.find('.deposite').val();
         var payment_amount = currentRow.find('.payment_amount').val();
         
         var vdsItem={
            "invoice_item":invoice_item,
            "inv_date":inv_date,
            "branch_name":branch_name,
            "bank_name":bank_name,
            "account_code":account_code,
            "deposit_serial":deposit_serial,
            "inv_amount":inv_amount,
            "vat_amount":vat_amount,
            "deducted_vat":deducted_vat,
            "diposit_date":diposit_date,
            "payment_amount":payment_amount
         }
         
        if(invoice_item == '' || inv_date == '' || bank_name == '' || branch_name == '' || account_code == '' || 
        deposit_serial == '' || inv_amount == '' || vat_amount == '' || deducted_vat == '' ||
        diposit_date == '' || payment_amount == ''){
         validates = false;
        } 
        
         vdsArray[ii]=vdsItem;
         $('#allvds').val(JSON.stringify(vdsArray));
         ii++;
        
      });
      
     
      $("input[name='allvds']").val(JSON.stringify(vdsArray));
      
      if(validates){
         $('form#vds_form').submit();
      }else{
         alert('Please check all input');
      }
      //
      });
   
      $(document).on('change', '.invoice_item', function(e) {
   
         e.preventDefault();
      var i=0;
      itemArray = new Array();
      $('.vds_data').each(function(){
         var currentRow=$(this).closest("tr");
        
        
         var inv_amount =  currentRow.find('.inv_amount').val();
         itemArray[i]=inv_amount;
         i++;
         })
         })
   
   function totalAmount()
      {
         
         var total_amount = 0;
      $(".inv_amount").each(function () {
         total_amount += +$(this).val();
      });
      $("#total_amount").text(total_amount.toFixed(2));
      $("#total_amount1").val(total_amount.toFixed(2));
      }
   
      function totalVds()
      {
      var total_vds = 0;
      $('.deducted_vat').each(function () {
        
         total_vds +=  + $(this).val();
      });
   
      $("#total_vds").text(total_vds.toFixed(2));
      $("#total_vds1").val(total_vds.toFixed(2));
      }
   
      function totalVat()
      {
      var total_vat = 0;
      $(".vat_amount").each(function () {
         total_vat += +$(this).val();
      });
      $("#total_vat").text(total_vat.toFixed(2));
      $("#total_vat1").val(total_vat.toFixed(2));
      }
   
      $(document).on('change', '.payment_amount', function(e) {
         var payment_amount = $(this).val();
         var deducted_amount = $(this).parent().siblings().find('.deducted_vat').val();
         if(payment_amount > deducted_amount){
         }
        
            var total_payment = 0;
      $(".payment_amount").each(function () {
         total_payment += +$(this).val();
      });
      $("#total_payment").text(total_payment.toFixed(2));
      $("#total_payment1").val(total_payment.toFixed(2));
   
    })
   
   $(document).on('click', '.delete', function(){ 
     $(this).closest('tr').remove();
    });
   
    $(document).on('keyup', '.payment_amount', function(e) {
       var payment= $(this).val();
       var deducted = $(this).parent().siblings().find('.deducted_vat').val();
      console.log(payment);
      console.log(deducted);
       if(payment>deducted){
           $("#vdsSubmit").hide();
         }
         else{
           $("#vdsSubmit").show();
         }
    })
   
       function addRow(dst){
  
      var options = '<option value="">Select Unit</option>';
         var invoiceArr = [];
         
         _.forEach(dst, function(row) {
           
            invoiceArr.push(row.vendor_invoice);
            options = options + '<option value="'+row.vendor_invoice+'">'+row.vendor_invoice+'</option>';
           
         });
        
         var invoiceArrComa = invoiceArr.join(", ");
        
         $('#p_inv').val(invoiceArrComa);
      
      var table='<tr>'+
    
      '<td class="vds_data">'+
         '<select width="20px" name="invoice_item[]" class="form-control  invoice_item" required>'+options+'</select>'+
      '</td>'+
      '<td>'+
         '<input class="form-control inv_date" id="" type="text" name="inv_date"  value="" required autocomplete="off">'+
      '</td>'+
   
      '<td>'+
         '<input type="text" name="inv_amount[]" class="form-control inv_amount" readonly required/>'+
      '</td>'+
      '<td>'+
         '<input type="text" name="vat_amount[]" class="form-control vat_amount" readonly required/>'+
      '</td>'+
   
      '<td>'+
         '<input type="text" name="deducted_vat[]" class="form-control deducted_vat" readonly required />'+
      '</td>'+
   
      '<td>'+
         '<input type="number" name="payment_amount[]" class="form-control payment_amount" required />'+
      '</td>'+
   
      '<td>'+
         '<input class="form-control deposite" id="deposite" type="text" name="diposit_date[]" required value="<?php echo date('Y-m-d'); ?>" autocomplete="off">'+
      '</td>'+
      '<td>'+
         '<input type="text" name="account_code[]" class="form-control account_code " required />'+
      '</td>'+
      '<td>'+
         '<input type="text" name="deposit_serial[]" class="form-control deposit_serial "required />'+
      '</td>'+
   
      '<td>'+
         '<select style="width:150px" name="bank_name[]" class="bank_name" required>'+
            '<option value="Sonali Bank Limited"  selected>Sonali Bank Limited</option>'+
            '<option value="Bangladesh Krishi Bank" >Bangladesh Krishi Bank</option>'+
            '<option value="Dutch-Bangla Bank" >Dutch-Bangla Bank</option>'+
            '<option value="Pubali Bank Limited" >Pubali Bank Limited</option>'+
            '<option value="National Bank Limited" >National Bank Limited</option>'+
            '<option value="City Bank">City Bank</option>'+
          
         '</select>'+
      '</td>'+
      '<td>'+
         '<input type="text" name="branch_name[]" class="form-control branch_name" required="required" />'+
      '</td>'+
      '<td>'+
      '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="hello(this.value);" value="" id=""><span class="fa fa-remove"></span></button>'+
      '</td>'+
      '<tr>';
      $('#item_table').append(table);
          
             }
         $(document).on("click",".deposite",function(){        
                    
                    $(this).datepicker({ 
                           autoclose: true,
                           todayHighlight: true,
                           format: 'yyyy-mm-dd'
                                                 
                   }).datepicker("show");
                });
    });

    $("input").prop('required',true);

   
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>