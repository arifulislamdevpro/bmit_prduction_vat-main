<?php 
// echo "<pre>";
// var_dump($results);
// die;
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>মূসক ৬.২.১</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div>
         <div align="right">
            <form>
               <input type="button" name="print" value="Print" onClick="print4()" id="prt" >
            </form>
         </div>
         <form id="EditForm" action="<?php echo base_url();?>ProductionReport/Production_Mushak_621/mushak621_add" method="post">
         <div class="container" style="text-align: center; width: 100%; display: inline-block;"> 

            <div class="row " style=" display: flex; justify-content: left; ">
               <div class="col-4" style=" width: 20%;"> 
                  <img style="width: 100px; height: 100px; text-align:left; " class="img-fluid" src="<?php echo base_url();?>assets/files/assets/images/govt.png" alt="Theme-Logo" />
               </div>  

               <div class="col-4" style="text-align: center; width: 60%;"> 
                  <p>গনপ্রজাতন্ত্রী বাংলাদেশ সরকার</p>  
                  <p>জাতীয় রাজস্ব বোর্ড</p> 
               </div>
            </div>
         </div>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
               <tr  style="border: 1px solid #000;">
                  <td colspan="24">
                     <p style="text-align:right;margin-right:10px;"> <span style=""><sup>১</sup> [ মূসক ৬.২.১</span> </p>
                     <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $company[0]->company_name;?></p>
                     <input type="hidden"  name="org_name" value="<?php echo $company[0]->company_name;?>" id="org_name">
                     <p style="text-align:center">ঠিকানা:<?=$company[0]->street;?></p>
                     <input type="hidden" name="org_address" value="<?=$company[0]->street;?>" id="org_address">
                     <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা :<?= $company[0]->tin;?></p>
                     <input type="hidden" name="org_tin" value="<?= $company[0]->tin;?>" id="org_tin">
                     <p style="text-align:center"><b>ক্রয়-বিক্রয় হিসাব</b> </p>
                     <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
                     <p style="text-align:center">[ বিধি ৪০(১) এর দফা (ক) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
                  </td>
               </tr>
               <tr  style="border: 1px solid #000;">
                  <td colspan="24">পণ্য:<?php echo $details->item_name; ?>
                     <input type="hidden" class="item_name" name="item_name" value="" id="item_name"> 
                     <input type="hidden" class="item_id" name="item_id" value="<?php echo $item_id; ?>" id="item_id"> 
                     <input type="hidden" name="month" value="<?php echo $month; ?>" >
                  </td>
               </tr>
               <tr>
                  <td colspan="24" style="text-align:center;">পণ্য/সেবার উপকরণ ক্রয়</td> 
               </tr>
               <tr>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top; text-align:center;">ক্রমিক সংখ্যা</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রয়যোগ্য পণ্যের প্রারম্ভিক জের</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রয়</td>
                  <td colspan="1" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মোট পণ্য</td>
                  <td colspan="3" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রেতার তথ্য</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রয় চালানপত্রের/বিল অব এন্ট্রির বিবরন</td>
                  <td colspan="5" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রিত/সরবরাহক্রিত পণ্যের বিবরন</td>
                  <td colspan="3" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রেতার তথ্য</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রয় চালানপত্রের বিবরন</td>
                  <td colspan="1" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্যের প্রান্তিক জের</td>
                  <td rowspan="1" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মন্তব্য</td>
               </tr>
               <tr>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিবরন</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নাম</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ঠিকানা</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নিবন্ধন/তালিকাভুক্ত/ জাতীয় পরিচয়পত্র নম্বর</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নম্বর</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিবরণ</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সম্পূরক (শুল্ক যদি থাকে)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূসক</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নাম</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ঠিকানা</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নিবন্ধন/তালিকাভুক্ত/ জাতীয় পরিচয়পত্র নম্বর</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নম্বর</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan=""style="border: 1px solid #000;vertical-align: text-top;text-align:center;"></td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">(১)</td>
                  <td style="border: 1px solid #000;text-align:center">(২)</td>
                  <td style="border: 1px solid #000;text-align:center">(৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(৪)</td>
                  <td style="border: 1px solid #000;text-align:center">(৫)</td>
                  <td style="border: 1px solid #000;text-align:center">(৬)</td>
                  <td style="border: 1px solid #000;text-align:center">(৭)</td>
                  <td style="border: 1px solid #000;text-align:center">(৮)</td>
                  <td style="border: 1px solid #000;text-align:center">(৯)</td>
                  <td style="border: 1px solid #000;text-align:center">(১০)</td>
                  <td style="border: 1px solid #000;text-align:center">(১১)</td>
                  <td style="border: 1px solid #000;text-align:center">(১২)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৪)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৫)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৬)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৭)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৮)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৯)</td>
                  <td style="border: 1px solid #000;text-align:center">(২০)</td>
                  <td style="border: 1px solid #000;text-align:center">(২১)</td>
                  <td style="border: 1px solid #000;text-align:center">(২২)</td>
                  <td style="border: 1px solid #000;text-align:center">(২৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(২৪)</td>
               </tr>
               <?php 
                  $sl =1;
                  $laststock = 0;
                  $total_stock = 0;
                  // print_r($results);
                  foreach($results AS $result){
                  
                  $sum4 = 0;
                  $sum5 = 0;
                  $sum7 = 0;
                  $sum14 = 0;
                  
                  
                  $supplier_name = '';
                  $supplier_address = '';
                  $supplier_tin = '';
                  
                  if(isset($result['supplier_id'])){
                  $supplier_data = $this->Common_model->getSupplierDetails($result['supplier_id']);
                  $supplier_name = $supplier_data->supplier_name;
                  $supplier_address = $supplier_data->s_address;
                  $supplier_tin = $supplier_data->s_bin_nid;
                  }
                  $customer_name = '';
                  $customer_address = '';
                  $customer_tin = '';
                  
                  if(isset($result['customer_id'])){
                  $customer_data = $this->Common_model->getCustomerDetails($result['customer_id']);
                  $customer_name = $customer_data->customer_name;
                  $customer_address = $customer_data->c_address;
                  $customer_tin = $customer_data->c_bin_nid;
                  }

                  if(isset($result['closing_quantity'])){
                     $laststock = $result['closing_quantity'];
                  } 

                  //  if(isset($result['closing_p_amount'])){
                  //     $prev_p_price = $result['closing_p_amount'];
                  // } 

                  ?>
               <tr>
                   <!-- 1 -->
                  <td style="border: 1px solid #000;text-align:center"><?php echo $val = $sl++; echo '<input type="hidden" name="serial_no[]" value="'.$sl++.'">';?></td>
                   <!-- 2 -->
                  <td style="border: 1px solid #000;text-align:center">
                  <?php if(isset($result['opening_date'])){ echo $result['opening_date']; echo '<input type="hidden" name="entry_date[]" value="'.$result['opening_date'].'">';}
                        else if(isset($result['vendor_invoice'])){ echo $result['entry_date']; echo '<input type="hidden" name="entry_date[]" value="'.$result['entry_date'].'">';}
                        else if(isset($result['closing_quantity'])){ echo $result['cdate']; echo '<input type="hidden" name="entry_date[]" value="'.$result['cdate'].'">';} 
                        else{echo '<input type="hidden" name="entry_date[]" value="">';}
                   ?></td>
                    <!-- 3 -->
                  <td style="border: 1px solid #000;text-align:center">
                  <?php if(isset($result['vendor_invoice'])) {echo $result['item_name']; echo '<input type="hidden" name="item_name[]" value="'.$result['item_name'].'">';} 
                        else if(isset($result['closing_quantity'])) {echo $result['item_name']; echo '<input type="hidden" name="item_name[]" value="'.$result['item_name'].'">';}  else{
                           echo '<input type="hidden" name="item_name[]" value="">';}
                  ?></td>
                   <!-- 4 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($laststock)) { echo $sum4 = $laststock; echo '<input type="hidden" name="stock[]" value="'.$laststock.'">';} else{
                     echo '<input type="hidden" name="stock[]" value="">';} ?></td>
                   <!-- 5 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['qty'].'('.$result['unit_name'].')'; $sum5=($result['qty']); $total_stock = $total_stock + $sum5; echo '<input type="hidden" name="qty[]" value="'.$result['qty'].'">'; }
                  else{ $total_stock = $laststock; echo '<input type="hidden" name="qty[]" value="">';} ?></td>
                   <!-- 6 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['vatable_Value']; echo '<input type="hidden" name="vatable_Value[]" value="'.$result['vatable_Value'].'">';} else{
                     echo '<input type="hidden" name="vatable_Value[]" value="">';}?>
                     <input type="hidden" name="rate" value="<?php if(isset($result['vendor_invoice'])) {echo $result['rate'];} ?>">
                     </td>
                   <!-- 7 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $sum7 = ($sum4+$sum5); echo '<input type="hidden" name="sub_total[]" value="'.$sum7.'">';} else{
                     echo '<input type="hidden" name="sub_total[]" value="">';}?></td>
                   <!-- 8 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['s_name']; echo '<input type="hidden" name="s_name[]" value="'.$result['s_name'].'">';} else{
                     echo '<input type="hidden" name="s_name[]" value="">';}?></td>
                   <!-- 9 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['s_address']; echo '<input type="hidden" name="s_address[]" value="'.$result['s_address'].'">';} else{
                     echo '<input type="hidden" name="s_address[]" value="">';}?></td>
                   <!-- 10 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['s_bin_nid']; echo '<input type="hidden" name="s_bin_nid[]" value="'.$result['s_bin_nid'].'">';} else{
                     echo '<input type="hidden" name="s_bin_nid[]" value="">';}?></td>
                   <!-- 11 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['vendor_invoice']; echo '<input type="hidden" name="vendor_invoice[]" value="'.$result['vendor_invoice'].'">';} else{
                     echo '<input type="hidden" name="vendor_invoice[]" value="">';}?></td>
                   <!-- 12 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['vendor_invoice'])) {echo $result['chalan_date']; echo '<input type="hidden" name="chalan_date[]" value="'.$result['chalan_date'].'">';} else{
                     echo '<input type="hidden" name="chalan_date[]" value="">';}?></td>
                   <!-- 13 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['s_item_name'];  echo '<input type="hidden" name="s_item_name[]" value="'.$result['s_item_name'].'">';} else{
                       echo '<input type="hidden" name="s_item_name[]" value="">';
                  }?></td>
                   <!-- 14 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['s_qty'])) {echo $result['s_qty']. '('.$result['u_name'].')'; $sum14=$result['s_qty']; echo '<input type="hidden" name="s_qty[]" value="'.$result['s_qty'].'">'; }else{
                     echo '<input type="hidden" name="s_qty[]" value="">';}?></td>
                   <!-- 15 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['s_value']; echo '<input type="hidden" name="s_value[]" value="'.$result['s_value'].'">'; } else{
                     echo '<input type="hidden" name="s_value[]" value="">';}?></td>
                   <!-- 16 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['vat_amount'];  echo '<input type="hidden" name="vat_amount[]" value="'.$result['vat_amount'].'">';} else{
                     echo '<input type="hidden" name="vat_amount[]" value="">';}?></td>
                   <!-- 17 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['sd_amount'];  echo '<input type="hidden" name="sd_amount[]" value="'.$result['sd_amount'].'">';} else{
                     echo '<input type="hidden" name="sd_amount[]" value="">';}?></td>
                   <!-- 18 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['c_name'];  echo '<input type="hidden" name="c_name[]" value="'.$result['c_name'].'">';} else{
                     echo '<input type="hidden" name="c_name[]" value="">';}?></td>
                   <!-- 19 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['c_address'];  echo '<input type="hidden" name="c_address[]" value="'.$result['c_address'].'">';} else{
                      echo '<input type="hidden" name="c_address[]" value="">';}?></td>
                   <!-- 20 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['c_nid'];  echo '<input type="hidden" name="c_nid[]" value="'.$result['c_nid'].'">';} else{
                     echo '<input type="hidden" name="c_nid[]" value="">';}?></td>
                   <!-- 21 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['sales_invoice'];  echo '<input type="hidden" name="sales_invoice[]" value="'.$result['sales_invoice'].'">';}else{
                      echo '<input type="hidden" name="sales_invoice[]" value="">';}?></td>
                   <!-- 22 -->
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($result['sales_invoice'])) {echo $result['sl_date'];  echo '<input type="hidden" name="sl_date[]" value="'.$result['sl_date'].'">';} else{
                     echo '<input type="hidden" name="sl_date[]" value="">';}?></td>
                   <!-- 23 -->
                  <td style="border: 1px solid #000;text-align:center">
                     <?php 
                     if(isset($result['closing_quantity'])) { echo $laststock; echo '<input type="hidden" name="last_stock[]" value="'.$laststock.'">';}
                     if(isset($result['vendor_invoice'])) { $laststock = $sum7; echo $laststock; echo '<input type="hidden" name="last_stock[]" value="'.$laststock.'">'; }
                     if(isset($result['sales_invoice'])) { echo $laststock = ($total_stock - $sum14); echo '<input type="hidden" name="last_stock[]" value="'.$laststock.'">'; }
                     ?>
                  </td>
                   <!-- 24 -->
                  <td style="border: 1px solid #000;text-align:center"><?php ?></td>
               </tr>
               <?php } ?>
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
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $laststock; echo '<input type="hidden" name="last_stock_qty" value="'.$laststock.'">';?></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
               </tr>
            </table>
            <p><strong>বিশেষ দ্রষ্টব্য:</strong></p>
            <span style="display: block; text-align: left; margin-top: 10px;">১। অর্থনৈতিক কার্যক্রম সংশ্লিষ্ট সকল প্রকার ক্রয়ের তথ্য এই ফরমে অন্তর্ভুক্ত করিতে হইবে।</span>
            <br>
            <br>
            <?php if(isset($subm->item_id)){ echo 'রিপোর্ট সংরক্ষণ করা হয়েছে'; }
            else{ ?>
               <input type="submit" onclick="submitResult(event)" class="btn btn-success" value="submit">
            <?php }?>
            <br>
            <br>
      </div>
      </form>
      </div>

      <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
      <script>
         var val = document.getElementById('prt').value;
         
         function printData(){
         document.getElementById("prt").style.display = "none";
         document.getElementById("org").style.display = "block";
         window.print();
         }
     


        function submitResult(e) {
               e.preventDefault();
               Swal.fire({
                  title: 'আপনি কি নিশ্চিত?',
                  text: "উক্ত মাসের জন্য রিপোর্ট সংরক্ষণ করতে চান!",
                  icon: 'warning',
                  showCancelButton: true,
                  confirmButtonColor: '#3085d6',
                  cancelButtonColor: '#d33',
                  confirmButtonText: 'Save It!'
               }).then((result) => {
                  if (result.isConfirmed) {
                        Swal.fire(
                           
                           'রিপোর্ট সংরক্ষণ করা হয়েছে.',
                           'সফল'
                        )
                        document.getElementById("EditForm").submit();
                  }
               })
            }
      </script> 
   </body>
</html>