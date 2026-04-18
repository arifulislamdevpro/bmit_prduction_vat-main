<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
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
                                 <h4 class="text-dark">Production Debit Note</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add Debit Note
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url('Production_Debitnote/insert_Debit_Note');?>" method="POST" name="debitNote" id="debit_note">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Supplier<span class="text-danger"> *</span></label>
                                          <select class="form-control supplier select2" tabindex="" aria-hidden="true" id="supplier" name="supplier" required>
                                             <option value="">
                                                Select Supplier 
                                             </option>
                                             <?php foreach ($supplier as $value){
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
                                          <label for="">Chalan No<span class="text-danger"> *</span></label>
                                          <select class="form-control select2" tabindex="" aria-hidden="true" id="chalan_no" name="chalan_no" required>
                                             <option value="">
                                                Please Select 
                                             </option>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Chalan No');?></span>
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
                                          <label for="vender_invoice">
                                          Vehicle Info
                                          <span class="text-danger"> *</span></label>
                                          </label>
                                          <input id="vichle_info" class="form-control" type="text" name="vichle_info" required>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('vichle_info');?></span>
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
                                                      <th width="15%" class="text-center">Item name</th>
                                                      <th width="10%" class="text-center">Quantity</th>
                                                      <th width="5%" class="text-center">Rate(BDT)</th>
                                                      <th width="5%" class="text-center">Amount</th>
                                                      <th width="5%" class="text-center">Vat Rate</th>
                                                      <th width="5%" class="text-center">VAT)</th>
                                                      <th width="5%" class="text-center">SD</th>
                                                      <th width="10%" class="text-center">Return Qty</th>
                                                      <th width="5%" class="text-center">Return Amount</th>
                                                      <th width="5%" class="text-center">Return Vat</th>
                                                      <th width="5%" class="text-center">Return SD</th>
                                                      <th width="5%" class="text-center">Action</th>
                                                   </tr>
                                                </thead>
                                                <tbody>
                                                   <!-- td ll be here  -->
                                                </tbody>
                                             </table>
                                             <!-- quotation_table -->
                                             <table class="table table-bordered quotation_table" id="quotation_table">
                                                <tr class="tableInfo">
                                                   <td align="right" width="70%">
                                                      <strong>Total Amount(BDT)</strong>
                                                   </td>
                                                   <td align="left">
                                                      <strong id="total_amount"></strong>
                                                      <input type="hidden" name="total_amount1" id="total_amount1">
                                                   </td>
                                                </tr>
                                                <tr class="tableInfo" style="">
                                                   <td align="right">
                                                      <strong>
                                                      Total Vat
                                                      (<?php echo "BDT";?>)
                                                      </strong>
                                                   </td>
                                                   <td align="left">
                                                      <strong id="total_vat"></strong>
                                                      <input type="hidden" name="total_vat1" id="total_vat1">
                                                   </td>
                                                <tr class="tableInfo" style="">
                                                   <td align="right">
                                                      <strong>
                                                         <!-- Grand Total  -->
                                                         Total SD
                                                         (<?php echo "BDT";?>)
                                                      </strong>
                                                   </td>
                                                   <td align="left">
                                                      <strong id="total_sd"></strong>
                                                      <input type="hidden" name="total_sd1" id="total_sd1">
                                                   </td>
                                                </tr>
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
                                          <input type="hidden" name="alldebit" id="alldebit">
                                       </div>
                                       <center>
                                          <input type="submit" name="debitSubmit" value="Submit" class="btn btn-info btn-flat debitSubmit" id="debitSubmit">
                                          <a href="<?php echo base_url();?>" class="btn btn-danger btn-flat">Cancel</a>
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
        $(".supplier").change(function(){ 
            var sup_id=$(".supplier").val();
            //alert(sup_id);
            $.ajax({
                    url:'<?php echo base_url('Production_Debitnote/getPinvoiceItemProduction'); ?>/'+sup_id,
                    type: 'post',
                    dataType:"JSON",
                    success: function(data1){
                       //console.log(data1);
                        var len = data1.length;
                   
                    $("#chalan_no").empty();
                    $("#purchase_table > tbody").empty();
                    $("#chalan_no").append("<option value="+"Please Select"+">"+"Please Select"+"</option>");
                    for( var i = 0; i<len; i++){
                        var inv_id = data1[i]['id'];
                        var name = data1[i]['vendor_invoice'];
                        $("#chalan_no").append("<option value="+inv_id+">"+name+"</option>");
                        var val= $('#chalan_no').val();
                    }
                    }    
                });
            });
   
            $("#chalan_no").change(function(){  
              var pur_id= $(this).val();
                $.ajax({
                 url:'<?php echo base_url('Production_Debitnote/getPurItembyId'); ?>/'+pur_id,
                 type:"GET",
                 dataType:"JSON",
                 success: function(data){
                    addRow(data);
                }
              });
            });
   });
   
   $("#debitSubmit").on("click", function(e){
   e.preventDefault();
   var i=0;
   debitArray = new Array();
   $('.debit_note_data').each(function(){
      var currentRow=$(this).closest("tr");
     // console.log(currentRow)
     
      var item_name =  currentRow.find('.item_name').val();
      var item_id =  currentRow.find('.item_id').val();
      var qty =  currentRow.find('.qty').val();
      var rate =  currentRow.find('.rate').val();
      var p_amount =  currentRow.find('.p_amount').val();
      var p_vat_rate =  currentRow.find('.p_vat_rate').val();
      var p_vat =  currentRow.find('.p_vat').val();
      var p_sd =  currentRow.find('.p_sd').val();
      var return_qty =  currentRow.find('.return_qty').val();
      var ret_amount =  currentRow.find('.ret_amount').val();
      var ret_vat =  currentRow.find('.ret_vat').val();
      var ret_sd =  currentRow.find('.ret_sd').val();

      var debitItem={
          "item_name":item_name,
          "item_id":item_id,
          "qty":qty,
          "rate":rate,
          "p_amount":p_amount,
          "p_vat_rate":p_vat_rate,
          "p_vat":p_vat,
          "p_sd":p_sd,
          "return_qty":return_qty,
          "ret_amount":ret_amount,
          "ret_vat":ret_vat,
          "ret_sd":ret_sd
          
          }
      debitArray[i]=debitItem;
      $('#alldebit').val(JSON.stringify(debitArray));
      i++;
     
   });
   //console.log(debitArray);
   $('form#debit_note').submit();
   });

   $(document).on('click', '.delete', function(){ 
   $(this).closest('tr').remove();
   });
   
   $(document).on('keyup', '.return_qty', function(e) {
    var qty= $(this).parent().siblings().find('.qty').val();
    var amount = $(this).parent().siblings().find('.p_amount').val();
    var ret_qty = $(this).val();
    //var rate = $(this).parent().siblings().find('.rate').val();
    var rate = (amount/qty);
    if(ret_qty>parseInt(qty)){
        $("#debitSubmit").hide();
      }
      else{
        $("#debitSubmit").show();
      }
    var total = ret_qty * rate;
    var vat = $(this).parent().siblings().find('.p_vat').val();
    var vat_rate= (vat /qty);
        $(this).parent().siblings().find('.ret_amount').val(total);
    var ret_amount =$(this).parent().siblings().find('.ret_amount').val();
    //var vat_rate=$(this).parent().siblings().find('.p_vat_rate').val();
    var total_vat=(vat_rate*ret_qty);
        $(this).parent().siblings().find('.ret_vat').val(total_vat);
    var sd= $(this).parent().siblings().find('.p_sd').val();
   
   
    var total_sd=(sd/qty)*ret_qty;
        $(this).parent().siblings().find('.ret_sd').val(total_sd);
    console.log(ret_amount);
   
    var total_ret_payment =0;
    $(".ret_amount").each(function () {
      total_ret_payment += +$(this).val();
   });
   $("#total_amount").text(total_ret_payment.toFixed(2));
   $("#total_amount1").val(total_ret_payment.toFixed(2));
   
   var total_ret_vat =0;
    $(".ret_vat").each(function (){
        total_ret_vat += +$(this).val();
   });
   $("#total_vat").text(total_ret_vat.toFixed(2));
   $("#total_vat1").val(total_ret_vat.toFixed(2));
   
   var total_ret_sd =0;
    $(".ret_sd").each(function () {
        total_ret_sd += +$(this).val();
   });
   $("#total_sd").text(total_ret_sd.toFixed(2));
   $("#total_sd1").val(total_ret_sd.toFixed(2));
   
   })
   
   function addRow(data)
   {
        $.each(data.items, function(i, item) {
            var id=item.item_id;
            var table='<tr>'+
   '<td class="debit_note_data">'+
      '<input class="form-control item_name" id="item_name_'+id+'" type="text" name="item_name[]"  value="'+item.item_name+'" autocomplete="off">'+
      '<input class="form-control item_id" id="item_id_'+id+'" type="hidden" name="item_id[]"  value="'+id+'" autocomplete="off">'+
   '</td>'+
   '<td>'+
      '<input class="form-control qty" id="qty_'+id+'" type="text" name="qty[]"  value="'+item.qty+'" autocomplete="off">'+
   '</td>'+
   '<td>'+
      '<input class="form-control rate" id="rate_'+id+'" type="text" name="rate[]"  value="'+item.rate+'" autocomplete="off">'+
   '</td>'+
   '<td>'+
      '<input class="form-control p_amount" id="p_amount_'+id+'" type="text" name="p_amount[]"  value="'+item.accessAmount+'" autocomplete="off">'+
   '</td>'+
   '<td>'+
      '<input class="form-control p_vat_rate" id="p_vat_rate_'+id+'" type="text" name="p_vat_rate[]"  value="'+item.item_tax+'" autocomplete="off">'+
   '</td>'+
   '<td>'+
      '<input class="form-control p_vat" id="p_vat_'+id+'" type="text" name="p_vat[]"  value="'+item.tax_amount+'" autocomplete="off">'+
   '</td>'+
   
   '<td>'+
      '<input class="form-control p_sd" id="p_sd_'+id+'" type="text" name="p_sd[]"  value="'+item.sd_amount+'" autocomplete="off">'+
   '</td>'+
   
   '<td>'+
      '<input class="form-control return_qty" id="return_qty_'+id+'" type="number" name="return_qty[]"  value="" autocomplete="off">'+
   '</td>'+
   
   '<td>'+
      '<input class="form-control ret_amount" id="ret_amount_'+id+'" type="number" name="ret_amount[]" onkeyup="getrate('+id+')" value="" autocomplete="off">'+
   '</td>'+
   
   '<td>'+
      '<input class="form-control ret_vat" id="ret_vat_'+id+'" type="text" name="ret_vat[]" onkeyup="getrate('+id+')"  value="" autocomplete="off">'+
   '</td>'+
   
   '<td>'+
      '<input class="form-control ret_sd" id="ret_sd_'+id+'" type="text" name="ret_sd[]"  value="" autocomplete="off">'+
   '</td>'+
   '<td>'+
   '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="" value="" id=""><span class="fa fa-remove"></span></button>'+
   '</td>'+
   '<tr>';
   $('#purchase_table').append(table);
        });
      
   }
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>