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
                                 <h4 class="text-dark">Purchase Report</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form class="form-horizontal row-border" method="GET" name="musok61" id="musok61" action="<?php echo base_url(); ?>ManagementReport/PurchaseReport" >
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Select Date :</label>
                                    <div class="col-sm-2">
                                       <input type="date" class="form-control form-control-info month1" name="month1" id="month1" value="<?php echo date("Y-m-t",strtotime("-2 month")); ?>">
                                       <span class="messages">
                                       </span>
                                    </div>
                                    <label class="col-form-label"> To </label>

                                    <div class="col-sm-2">
                                       <input type="date" class="form-control form-control-info month2" name="month2" id="month2" value="<?php echo date('Y-m-d'); ?>">
                                       <span class="messages">
                                       </span>
                                    </div>

                                    <div class="form-group mb-2 mr-2">
                                       <select class="form-control select2 supplier_id" name="supplier_id" id="supplier_id" required>
                                          <option value="all_s">
                                             All Supplier
                                          </option>
                                          <?php foreach($suppliers as $supplier) {?>
                                          <option value="<?php echo  $supplier->supplier_id; ?>">
                                             <?php echo $supplier->supplier_name; ?>
                                          </option>
                                          <?php } ?>
                                       </select>
                                    </div>

                                    <div class="form-group mb-2 mr-2">
                                       <select class="form-control select2 item_id" name="item_id" id="item_id" required>
                                          <option value="all">
                                                All Item
                                          </option>
                            
                                       </select>
                                    </div>

                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>

                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                     <table width="100%" id="purchase_table" style=" border:1px solid black;border-collapse: collapse;">
                     <thead>
                        <tr  style="border: 1px solid #000;">
                        <p width=" 20%" style="display:none; float: right; margin-right:10px;"id="org">Orginal Copy</p>
                        <th colspan="21">
                           <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $company[0]->company_name;?>
                           <input type="hidden" name="org_name" value="<?php echo $company[0]->company_name;?>" id="org_name"></p>
                           <p style="text-align:center">ঠিকানা:<?=$company[0]->street;?>
                           <input type="hidden"  name="org_address" value="<?php echo $company[0]->street;?>" id="org_address"></p>
                           <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা:<?= $company[0]->tin;?>
                           <input type="hidden"  name="org_tin" value="<?php echo $company[0]->tin;?>" id="org_tin"></p>
                           <p style="text-align:center"></p>
                           <p style="text-align:center"></p>
                        </th>
                        </tr>

                        <tr>
                        <th colspan="21" style="text-align:center;">পণ্য/সেবার ক্রয়</th>
                        </tr>
                        <tr>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রমিক সংখ্যা</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">চালান নম্বর</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্যের নাম</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ </th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">কর </th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রেতার নাম</th>
                           <th style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রেতার ঠিকানা</th>
                  
                        </tr>
                        </thead>

                        <tbody>
                           <!-- td ll be here  -->
                        </tbody>

                        <tr>
                           <td style="border: 1px solid #000;text-align:center">Total</td>
                           <td style="border: 1px solid #000;text-align:center"></td> 
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                           <td style="border: 1px solid #000;text-align:center"></td>
                        </tr>
                     </table>
                        
                     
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


         $(".supplier_id").on('change', function(){

            var suppl=$(".supplier_id").val();

            if(suppl == 'all_s'){
               var url1 = '<?php echo base_url('ManagementReport/itemsPurchase'); ?>';
            }
            else{
               var url1 = '<?php echo base_url('ManagementReport/getPurItembyId'); ?>/'+suppl;
            }

            $.ajax({

               url:url1,
               type:"GET",
               dataType:"JSON",
               success: function(IitemData){
                  var len = IitemData.length;

                     $("#item_id").empty();
                  // $("#purchase_table > tbody").empty();
                     $("#item_id").append("<option value="+'all'+">"+"All Items"+"</option>");
                     for( var i = 0; i<len; i++){
                        var itm_id = IitemData[i]['item_id'];
                        var name = IitemData[i]['item_name'];
                        $("#item_id").append("<option value="+itm_id+">"+name+"</option>");

                     }
               }
            });
            });


         $(".month1,.month2,.supplier_id,.item_id").on('change', function(){
            var mon1=$(".month1").val();
            var mon2=$(".month2").val();
            var supp=$(".supplier_id").val();
            var item=$(".item_id").val();


            if(item == 'all' && supp == 'all_s'){
               var url='<?php echo base_url('ManagementReport/PurchaseReportAll'); ?>/'+mon1+'/'+mon2;
            }
            else if(supp == 'all_s'){
               var url='<?php echo base_url('ManagementReport/PurchaseReportD'); ?>/'+mon1+'/'+mon2+'/'+item;
            }
             else if(item == 'all'){
               var url='<?php echo base_url('ManagementReport/PurchaseReportSupp'); ?>/'+mon1+'/'+mon2+'/'+supp;
            }
            else{
               var url='<?php echo base_url('ManagementReport/PurchaseReportSuppItem'); ?>/'+mon1+'/'+mon2+'/'+supp+'/'+item;
            }
            $.ajax({
                    url: url,
                    type: "GET",
                    dataType: "JSON",
                    success: function(data){
                     addRow(data);
                     //console.log(data);
      
                    }    
                });
         });
          
   });
 
   function addRow(data)
   {
      $("#purchase_table > tbody").empty();

      $.each(data, function(i, purchase) {
                var id   =purchase.purchase_id;

                var table='<tr>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty"  type="text"   value="'+purchase.purchase_id+'" autocomplete="off">' +
                     '</td>'+
                     '<td class="status" style="text-align:center; border: 1px solid blue; background-color: red;">'+ 
                         '<a href="<?php echo base_url();?>Invoice/p_invoice_details/ '+id+'"><input class="form-control qty" type="text" value="'+purchase.p_invoice_no+'" autocomplete="off"></a>' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.chalan_date+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.item_name+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.qty+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.t_amount+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.tax_amount+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.supplier_name+'" autocomplete="off">' +
                     '</td>'+
                     '<td style="text-align:center;border: 1px solid #000;">'+
                         '<input class="form-control qty" type="text"   value="'+purchase.s_address+'" autocomplete="off">' +
                     '</td>'+

                '<tr>';
                           
            $('#purchase_table').append(table);
      });

   }
   
  

   </script>
   <script src="<?php echo base_url('assets/files/autocomplite/jquery.auto-complete.js');?>"></script>