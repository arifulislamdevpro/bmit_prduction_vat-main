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
                                 <h4 class="text-dark">Unused Disposal</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Add Unused Disposal
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form action="<?php echo base_url();?>Production_Unused/add_Unused" method="POST" name="damage_item" id="damage_item">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                       <input type="hidden" name="chalan" id="chalan">

                                          <label for="">Chalan No<span class="text-danger"> *</span></label>
                                          <select class="form-control select2 chalan_no" tabindex="" aria-hidden="true" id="chalan_no" name="chalan_no" required>
                                             <option value="">
                                             Please Select  
                                             </option>
                                             <?php 
                                       
                                            foreach ($chalan as $value) {
                                                echo "<option value='$value->id'".set_select('chalan',$value->id).">$value->vendor_invoice</option>";
                                                }
                                            ?>
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Chalan No');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="">Item Name<span class="text-danger"> *</span></label>
                                          <select class="form-control select2 items" tabindex="-1" aria-hidden="true" name="items" id="items" required>
                                                <option>please select</option>
                                            
                                          </select>
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('Item Name');?></span>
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
                                             <!-- purchase_table -->
                                             <table class="table table-bordered item_table" id="item_table">
                                                <thead>
                                                   <tr class="tbl_header_color dynamicRows">
                                                      <th width="15%" class="text-center">Book No</th>
                                                      <th width="10%" class="text-center">Quantity</th>                                                     
                                                      <th width="5%" class="text-center">Rate(BDT)</th>
                                                      <th width="5%" class="text-center">Unused Qty</th>
                                                      <th width="5%" class="text-center">Unused Price</th>
                                                      <th width="5%" class="text-center">VAT Rate</th>
                                                      <th width="5%" class="text-center">Unused Vat</th>
                                                      <th width="20%" class="text-center">Proposal Sales Price</th>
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
                                          <input type="hidden" name="alldamage" id="alldamage">
                                       </div>
                                       <center>
                                          <input type="submit" name="damageSubmit" value="Submit" class="btn btn-info btn-flat damageSubmit" id="damageSubmit">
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
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/lodash@4.17.15/lodash.min.js"></script>
<script>
 $(".chalan_no").change(function() { 
       $var = jQuery("#chalan_no option:selected").text();               
       $("#chalan").val($var);
       }); 

    function calculate(){
    var rate=$('#real_price').val();
    var unused=$('#unused_qty').val();
    var vat_rate=$('#vat_rate').val();
   
    var price=parseFloat(rate)*unused;
    var vat =(price*vat_rate)/100;
    $('#unused_amount').val(price.toFixed(2));
    $('#unused_vat').val(vat.toFixed(2));
   
}


$(document).ready(function(){
        $(".chalan_no").change(function(){
        var pur_id=$(".chalan_no").val();
        $.ajax({
                url:'<?php echo base_url('Production_Unused/getPinvoiceItem'); ?>/'+ pur_id,
                type: 'GET',
                dataType:"JSON",
                success: function(data){
                    
                    var len = data.length;

                for( var i = 0; i<len; i++){
                    var item_id = data[i]['item_id'];
                    var item_name = data[i]['item_name'];
                    $("#items").append("<option value="+item_id+">"+item_name+"</option>");
                    var val= $('#items').val();
                    
                }
                }
                
            });
        });
        $("#items").change(function(){ 
            var item_id= $(this).val();
            
            var pur_id=$(".chalan_no").val();
                $.ajax({  
                    url:'<?php echo base_url('Production_Unused/getPurItembyId'); ?>/' + item_id + '/' + pur_id,  
                    type:"GET",
                    dataType:"JSON",
                    success: function(data1){
                        console.log(data1)
                        addRow(data1); 
                    }
                });                
        });




        $("#damageSubmit").on("click", function(){
        var ii=0;
        itemArray = new Array();
        var data="";
        
        $('.damage_data').each(function(){
        var currentRow=$(this).closest("tr");
        var item_id=+currentRow.find('.item_id').val();	
        var real_price=+currentRow.find('.real_price').val();						
        var unused_qty=+currentRow.find('.unused_qty').val();																					
        var unused_amount=+currentRow.find('.unused_amount').val();							
        var book_serial=+currentRow.find('.book_serial').val();							
        var unused_vat=+currentRow.find('.unused_vat').val();							
        var proposed_amount=+currentRow.find('.proposed_amount').val();							
                                    
                                    
                                    
        var items={"item_id":item_id,"unused_qty":unused_qty,"real_price":real_price,"unused_amount":unused_amount,"proposed_amount":proposed_amount,"book_serial":book_serial,"unused_vat":unused_vat,}
        itemArray[ii]=items;
        $('#alldamage').val(JSON.stringify(itemArray));
        ii++;
        });
        $("input[name='alldamage']").val(JSON.stringify(itemArray));
        $('form#damage_item').submit();
        });
            $(document).on('click', '.delete', function(){ 
                $(this).closest('tr').remove();
            });
            
        
        
        function addRow(data)
        {
            console.log(data);
        
            var data1 = data.item;
            // var data2 =data.dst61;
                var table='<tr>'+
                                    
                                    '<td class="damage_data">'+
                                        // '<input class="form-control item_id" id="item_id" type="hidden" name="chalan"  value="'+ch+'" autocomplete="off">'+
                                        '<input class="form-control item_id" id="item_id" type="hidden" name="item_id"  value="'+data1[0].item_id+'" autocomplete="off">'+
                                        '<input class="form-control book_serial" id="book_serial" type="text" name="book_serial"  value="'+data1[0].BOE_item_no+'" autocomplete="off">'+
                                    '</td>'+
                                    '<td>'+
                                        
                                        '<input class="form-control qty" id="stock" type="qty" name="qty"  value="'+data1[0].qty+'" autocomplete="off">'+
                                    '</td>'+
                                    '<td>'+
                                        '<input class="form-control real_price" id="real_price" type="text" onkeyup="calculate()" name="real_price"  value="'+data1[0].rate+'" autocomplete="off">'+
                                        
                                    '</td>'+
                                    '<td>'+
                                        '<input class="form-control unused_qty" id="unused_qty" type="text" onkeyup="calculate()" name="unused_qty"  value="" autocomplete="off">'+
                                        
                                    '</td>'+
                                    
                                    '<td>'+
                                        '<input class="form-control unused_amount" id="unused_amount" onkeyup="calculate()" type="text" name="unused_amount"  value="" autocomplete="off">'+
                                        
                                    '</td>'+
                                    '<td>'+
                                        '<input class="form-control vat_rate" id="vat_rate" type="text" onkeyup="calculate()" name="vat_rate"  value="'+data1[0].item_tax+'" autocomplete="off">'+
                                        
                                    '</td>'+
                                    '<td>'+
                                        '<input class="form-control unused_vat" id="unused_vat" type="text" onkeyup="calculate()" name="unused_vat"  value="" autocomplete="off">'+
                                        
                                    '</td>'+
                                    
                                    '<td>'+
                                        '<input class="form-control proposed_amount" id="proposed_amount" onkeyup="calculate()" type="text" name="proposed_amount"  value="" autocomplete="off">'+
                                        
                                    '</td>'+
                                    '<td>'+
                                    '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="" value="" id=""><span class="fa fa-remove"></span></button>'+
                                    '</td>'+
                            '<tr>';
                    $('#item_table').append(table);  
        }


        });

</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>



