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
                                 <h4 class="text-dark">Wastage BOM</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           Wastage BOM Information
                        </div>
                        <div class="card-block">
                           <form action="<?php echo base_url('Wastage_bom/create')?>" method="post" >
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">SKU:</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control form-control-sm" name="product_code" id="product_code" placeholder="Product Code" required>
                                    <span class="messages">
                                    <?php echo form_error('product_code');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Submission date :</label>
                                 <div class="col-sm-6">
                                    <input class="form-control" type="date" name="submission_date" value="<?php echo date('Y-m-d'); ?>" autocomplete="off">
                                    <span class="messages">
                                    <?php echo form_error('Production Date');?>
                                    </span>
                                 </div>
                              </div>

                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Item Name :</label>
                                 <div class="col-sm-6">
                                    <select class="form-control select2 form-control-primary form-control-sm itemname" name="itemname" id="itemname" required>
                                       <option value="">
                                          Select Item
                                       </option>
                                       <?php foreach($allItem as $row) {?>
                                       <option value=" <?php echo  $row['id']; ?>" data-bomid="<?php echo $row['bom_id']; ?>" data-hscode="<?php echo $row['hs_code_name']; ?>" data-hscodeid="<?php echo $row['hs_code']; ?>" data-unitname="<?php echo $row['unit_name']?>" data-unitid="<?php echo $row['unit_id']; ?>" data-vat="<?php echo $row['vat']; ?>">
                                          <?php echo $row['item_name'].' ('.$row['calculate_year'] .')'; ?>
                                       </option>
                                       <?php } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Units (Units Of Measurement)</label>
                                 <div class="col-sm-6">  
                                    <input type="text" class="form-control" id="unit_display" value="" disabled/>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">HS-CODE :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control" id="hscode_display" value="" disabled/>        
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Remarks :</label>
                                 <div class="col-sm-6">
                                    <input type="text" class="form-control form-control-sm" name="remarks" id="remarks" placeholder="Remarks">
                                    <span class="messages">
                                    <?php echo form_error('Remarks');?>
                                    </span>
                                 </div>
                              </div>
                              <div class="form-group row">
                                 <label class="col-sm-2 col-form-label">Refference :</label>
                                 <div class="col-sm-6">
                                    <input type="hidden" class="form-control form-control-sm" name="sales_price" id="sales_price">
                                    <input type="text" class="form-control form-control-sm" name="reference" id="reference" placeholder="Refference">
                                    <span class="messages">
                                    <?php echo form_error('reference');?>
                                    </span>
                                 </div>
                              </div>
                              <div>
                                 <div class="col-md-12">
                                    <div class="box-body no-padding">
                                       <div class="table-responsive">
                                          <!-- purchase_table -->
                                          <table class="table table-bordered purchase_table rawmatTable" id="rawmatTable">
                                             <thead>
                                                <tr class="tbl_header_color dynamicRows">
                                                   <th width="15%" class="text-center">Name</th>
                                                   <th width="10%" class="text-center">Quantity</th>
                                                   <th width="10%" class="text-center">Unit Name</th>
                                                   <th width="15%" class="text-center">Rate</th>
                                                   <th width="5%" class="text-center">Total Amount</th>
                                                   <th width="5%" class="text-center">Action</th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <!-- td ll be here  -->
                                             </tbody>
                                             <tfoot>
                                                <tr style="padding-bottom:10px">
                                                   <th style="height:40px">Total</th>
                                                   <th></th>
                                                   <th></th>
                                                   <th></th>
                                                   <th><span id="t_amnt"></span></th>
                                                   <th></th>
                                             </tfoot>
                                          </table>
                                          <br>
                                          <br>
                                          <div style="width:400px; margin-bottom: 10px; ">
                                             <h4> Costing List</h4>
                                             <input type="text" class="form-control" name="addCosting" id="addCosting" >
                                          </div>
                                          <table class="table table-bordered purchase_table addCostingTable" id="addCostingTable">
                                             <thead>
                                                <tr class="tbl_header_color dynamicRows">
                                                   <th width="15%" class="text-center">Name </th>
                                                   <th width="20%" class="text-center">Amount </th>
                                                </tr>
                                             </thead>
                                             <tbody>
                                                <!-- td ll be here  -->
                                             </tbody>
                                          </table>
                                          <table class="table table-bordered quotation_table" id="quotation_table">
                                             <tr class="tbl_header_color dynamicRows">
                                                <th width="15%" class="text-center">Total</th>
                                                <th width="20%" class="text-center"><span id="cost_amnt"></span></th>
                                             </tr>
                                             <tr class="tbl_header_color dynamicRows">
                                                <th width="15%" class="text-center">Sales Price</th>
                                                <th width="20%" class="text-center"><span id="sales_amnt"></span></th>
                                             </tr>
                                          </table>
                                       </div>
                                       <br>
                                       <br>
                                    </div>
                                 </div>
                                 <div class="col-md-12">
                                    <div class="form-group">
                                       <input type="hidden" name="allpurchase" id="allpurchase">
                                    </div>
                                    <center>
                                       <input type="submit" name="productionBOMSubmit" value="Submit" class="btn btn-info btn-flat purchaseSubmit" id="purchaseSubmit">
                                       <a href="" class="btn btn-danger btn-flat">Cancel</a>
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
<?php $this->load->view('layouts/footer'); ?>

<script type="text/javascript">
   $(function(){
      $('#itemname').change(function(){
            var item_id = $(this).val();
            if(item_id){
               var hs_code_name = $(this).find(':selected').data('hscode');
               $('#hscode_display').val(hs_code_name);

               var unit_name = $(this).find(':selected').data('unitname');
               $('#unit_display').val(unit_name);
            }
      });

         $('#itemname').change(function(){
               var id = $(this).find(':selected').data('bomid');
               console.log(id);
               if(id){
                 $.ajax({
                   url:"<?php echo base_url('Wastage_bom/getRawWastageProductUseName') ?>/"+id,
                   type:"GET",
                   dataType:"JSON",
                   success: function(data1){
                     //  addRow(data1);
                      filterData1(data1);
                      console.log(data1);
                     $('#product_name').val('');
                     // $('#addrawmat').val('');
                   }
                 });
               } 
         });

         function addRow(data1){ 
            var id=data1['items'].id;        
            

            var table='<tr>'+
                        '<td class="purchase_data">'+
                            '<input type="hidden" name="material_id[]" value="'+data1['items'].id+'" id="material_id">'+
                            '<input type="text" name="material_name[]" value="'+data1['items'].item_name+'" id="material_name" disabled>'+
                        '</td>'+
                        '<td>'+
                             '<input type="text"  name="material_qty[]" id="qty1_'+id+'" onkeyup="getrate('+id+')"  value="1" class="form-control get-data qty1" autocomplete="off" min="0"  >'+
                        '</td>'+
                        '<td>'+
                             '<input type="text"  name="unit_name[]" id="unit_name_'+id+'" value="'+data1['items'].abbr+'"  class="form-control get-data qty12" autocomplete="off" readonly >'+
                        '</td>'+
                     
                        '<td>'+
                             '<input type="text"  name="material_rate[]" id="material_rate_'+id+'" onkeyup="getrate('+id+')" value="" class="form-control get-data" autocomplete="off" >'+
                        '</td>'+                        
                        '<td>'+                       
                              '<input type="text" name="total_amount[]" id="total_amount_'+id+'"  class="form-control total_amount get-data" autocomplete="off" readonly >'+
                        '</td>'+
                        '<td>'+
                            '<button type="button" name="remove" class="btn btn-danger btn-xs remove_inventory delete" onclick="" value="" id=""><span class="fa fa-remove"></span></button>'+
                        '</td>'+
                    '<tr>';
                $('#rawmatTable').append(table);  
                amountTotal();
               //  rawmatTotal();
                sales_price();
                costingTotal();                  
                
         }
            function filterData1(data1){
               var flag=0;
               $("table.purchase_table").find('input[name^="material_name"]').each(function () {
               if(data1['items'].item_name  == +$(this).val()){
                  flag=1;
                  alert("Oops aitems Already Add in the list !!");
               }
               });
               if(flag == 0){
               addRow(data1);
               }
            }
         // =====================table end =================


            var mapping = { };
               $('#addCosting').autoComplete({
                     minChars: 1,
                     source: function(term, suggest){
                        term = term.toLowerCase();
                           
                           $.ajax({
                              url: "<?php echo base_url('Wastage_bom/getCost') ?>/"+term,
                              type: "GET",
                              dataType: "json",
                              success: function(data){
                                 var suggestions = [];
                                 for(var i = 0; i < data.length; ++i) {
                                    suggestions.push(data[i].costing_name);
                                    mapping[data[i].costing_name] = data[i].id;
                                 }
                                 suggest(suggestions);
                              }
                        });
                        },
                        onSelect: function(event, ui) {
                           $.ajax({
                           url:"<?php echo base_url('Wastage_bom/getRawCostingName') ?>/"+mapping[ui],
                           type:"GET",
                           dataType:"JSON",
                           success: function(data1){
                           filterData2(data1);
                           $('#addCosting').val('');  
                        }
                  });
                     }
               });
               function addRow2(data1){
                  var id=data1['items'].id;
                     var table='<tr>'+
                     '<td class="purchase_data">'+
                     '<input type="hidden" name="costing_id[]" value="'+data1['items'].id+'" id="'+data1['items'].id+'">'+
                     data1['items'].costing_name+
                     '</td>'+
                        '<td>'+
                        '<input type="text"  name="cost_amount[]"onkeyup="costingTotal();" id="cost_amount_'+id+'"   value="0" class="form-control get-data cost_amount" autocomplete="off" min="0">'+
                        '</td>'+
                        
                        '<td>'+
                        '<button type="button" name="remove" class="btn btn-danger btn-xs delete" " value="" id=""><span class="fa fa-remove"></span></button>'+
                        '</td>'+
                        '<tr>';
                        $('#addCostingTable').append(table);
                        amountTotal();
                        // rawmatTotal();
                      
                        sales_price();
                        costingTotal();
                  }
            function filterData2(data1){
               var flag=0;
               $("table.purchase_table").find('input[name^="costing_id"]').each(function () {
               if(data1['items'].id == +$(this).val())
               {
               flag=1;
               alert("Oops Costing Already Add in the list !!");
               }
               });
               if(flag == 0){
               addRow2(data1);
               }
            }       
   });

   //Calculation
   function getrate(id){
        var qty=$('#qty1_'+id).val();
        var rate=$('#material_rate_'+id).val();
        var unit_name=$('#unit_name_'+id).val();
      //   console.log(qty);
      //   debugger;
      //   if(unit_name !='service'){
            var amount=rate*qty;
            $('#material_price_'+id).val(amount.toFixed(2)); 

            var total_amount = parseFloat(amount);

            
            $('#total_amount_'+id).val(amount.toFixed(2));

            
            amountTotal();
            sales_price(); 
      //   }else{
      //       var s_amount = $('#material_price_'+id).val();
      //       $('#total_amount_'+id).val(s_amount.toFixed(2));
      //       amountTotal();
      //       sales_price();     
      //   }

   }


   function costingTotal(){
    var total_costing=0;
    $('table.addCostingTable').find('.cost_amount').each(function (){ 
        total_costing += +$(this).val();
    });
    $("#cost_amnt").text(total_costing);
    sales_price();
    }
    
    function amountTotal()
   {
   var total_amount=0;
   $('table.rawmatTable').find('.total_amount').each(function (){  
    total_amount += +$(this).val();
   });
   $("#t_amnt").text(parseFloat(total_amount).toFixed(4));
   }

   

   
   function sales_price(){
    var r_total = $("#t_amnt").text();
    var c_total = $("#cost_amnt").text();
    var sales_total = (parseFloat(r_total) + parseFloat(c_total)).toFixed(4);
    $("#sales_price").val(sales_total);
    $("#sales_amnt").text(sales_total);
   }    
   
   $('#rawmatTable').on('click', '.delete', function () {

   $(this).closest('tr').remove();
        amountTotal();
      //   rawmatTotal();
        // wastageTotal();
        quantity(id);
        sales_price();
        costingTotal()
   });

   $('#addCostingTable').on('click', '.delete', function () {  
   $(this).closest('tr').remove();
        amountTotal();
      //   rawmatTotal();
        // wastageTotal();
        quantity(id);
        sales_price();
        costingTotal()
   });
         
</script>
<script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>
