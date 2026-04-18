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
      <title>মূসক ৬.১</title>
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
         <form id="EditForm" action="<?php echo base_url();?>ProductionReport/Production_Mushak_61/mushak61_add" method="post"  width="100%">
            <div class="container" style="text-align: center; width: 100%;"> 

                 <div class="row " style=" display: flex; " >
                     <div class="col-4" style=" width: 20%;"> 
                        <img style="width: 100px; height: 100px; text-align:left; " class="img-fluid" src="<?php echo base_url();?>assets/files/assets/images/govt.png" alt="Theme-Logo" />
                     </div>  

                     <div class="col-4" style="text-align: center; width: 60%;"> 
                       <p>গনপ্রজাতন্ত্রী বাংলাদেশ সরকার</p>  
                       <p>জাতীয় রাজস্ব বোর্ড</p> 
                     </div>
                     <div class="col-4" style="text-align: center; width: 20%;"> 
                     </div>
                  </div>
            </div>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
               <tr  style="border: 1px solid #000;">
                  <td colspan="21">
                     <p style="text-align:right;margin-right:10px;"> <span style=""><sup>১</sup> [ মূসক ৬.১</span> </p>
                     <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $company[0]->company_name;?>
                        <input type="hidden" class="item_id" name="org_name" value="<?php echo $company[0]->company_name;?>" id="org_name">
                     </p>
                     <p style="text-align:center">ঠিকানা:<?=$company[0]->street;?>
                        <input type="hidden" class="item_id" name="org_address" value="<?php echo $company[0]->street;?>" id="org_address">
                     </p>
                     <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা :<?= $company[0]->tin;?>
                        <input type="hidden" class="item_id" name="org_tin" value="<?php echo $company[0]->tin;?>" id="org_tin">
                     </p>
                     <p style="text-align:center"><b>ক্রয় হিসাব পুস্তক</b> </p>
                     <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
                     <p style="text-align:center">[ বিধি ৪০(১) এর দফা (ক) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
                  </td>
               </tr>
               <tr  style="border: 1px solid #000;">
                  <td colspan="21">পণ্য:<?php echo $details->item_name; ?>
                     <input type="hidden" class="item_name" name="item_name" value="<?php echo $details->item_name; ?>" id="item_name"> 
                     <input type="hidden" class="item_id" name="item_id" value="<?php echo $details->id; ?>" id="item_id"> 
                  </td>
               </tr>
               <tr>
                  <td colspan="21" style="text-align:center;">পণ্য/সেবার উপকরণ ক্রয়</td>
               </tr>
               <tr>
                  <td rowspan="3" style="border: 1px solid #000;vertical-align: text-top; text-align:center;">ক্রমিক সংখ্যা</td>
                  <td rowspan="3" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মজুদ উপকরণের প্রারম্ভিক জের</td>
                  <td colspan="14" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রয়কৃত উপকরণ</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">উপকরণের প্রান্তিক জের</td>
                  <td rowspan="3" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মন্তব্য</td>
               </tr>
               <tr>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ <br>(একক)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">চালান পত্র/বিল অব এন্ট্রি নম্বর</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td colspan="3"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রেতা/সরবরাহকারী</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিবরণ</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ </td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সম্পূরক (শুল্ক যদি থাকে)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূসক</td>
                  <td colspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মোট উপকরণের পরিমাণ </td>
                  <td colspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য প্রস্তুত/প্রক্রিয়াকরণে উপকরণের ব্যাবহার</td>
                  <td rowspan="2"style="border: 1px solid #000;text-align:center;"> পরিমাণ <br> (একক)</td>
                  <td rowspan="2"style="border: 1px solid #000;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নাম</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ঠিকানা</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নিবন্ধন/তালিকাভুক্তি/জাতীয় পরিচয় পত্র নং</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ<br>(একক)</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমান<br>(একক)</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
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
                  <td style="border: 1px solid #000;text-align:center">(১৫)=(৩+১১)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৬)=(৪+১২)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৭)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৮)</td>
                  <td style="border: 1px solid #000;text-align:center">(১৯)</td>
                  <td style="border: 1px solid #000;text-align:center">(২০)</td>
                  <td style="border: 1px solid #000;text-align:center">(২১)</td>
               </tr>
               <?php                   
                     $sl =1;
                     

                     $previous_stock = 0;
                     $prev_price = 0;
                     $last_stock = 0;
                     $stock= 0;
                     $stock_price=0;
                     
                     $unit_name = $details->unit_name;
                  
                     $sum3 =0;
                     $sum4 =0;
                     $dt = 0;

                     $sum11 =0;
                     $sum12 =0;
                  
                     $sum15 =0;
                     $sum16 =0;
                     $sum13=0;
                     $sum14 = 0;
                     $sum17 =0;
                     $sum18 =0;
                     $sum19 =0;
                     $sum20 =0;
                  
                     $total_11 = 0;
                     $total_12 = 0;
                     $total_13 = 0;
                     $total_14 = 0;
                     $total_17 = 0;
                     $total_18 = 0;
                    
                     foreach($results AS $result){
                  
                        $supplier_name = '';
                        $supplier_address = '';
                        $supplier_tin = '';
                  
                        if(isset($result['supplier_id'])){
                         $supplier_data = $this->Common_model->getSupplierDetails($result['supplier_id']);
                             $supplier_name = $supplier_data->supplier_name;
                             $supplier_address = $supplier_data->s_address;
                             $supplier_tin = $supplier_data->s_bin_nid;
                        }       

                     if(isset($result['closing_quantity'])){
                        $previous_stock = $result['closing_quantity'];
                     } 

                      if(isset($result['closing_amount'])){
                         $prev_price = $result['closing_amount'];
                     } 
                  ?>
               <tr>
                   <!-- 1 -->
                  <td style="text-align:center;border: 1px solid #000;"> <?php echo $val = $sl++; echo '<input type="hidden" name="serial_no[]" value="'.$val.'">';?>
                  </td>
                  <!-- 2 -->
                  <td style="border: 1px solid #000;">
                     <?php  
                        if(isset($result['opening_date'])){ echo $result['opening_date']; echo '<input type="hidden" name="s_date[]" value="'.$result['opening_date'].'">';}
                        if(isset($result['vendor_invoice'])){ echo $result['p_date']; echo '<input type="hidden" name="s_date[]" value="'.$result['p_date'].'">';  }
                        if(isset($result['debit_note_no'])){ echo $result['p_date']; echo '<input type="hidden" name="s_date[]" value="'.$result['p_date'].'">'; }
                        if(isset($result['pro_invoice_id'])){ echo $result['p_date']; echo '<input type="hidden" name="s_date[]" value="'.$result['p_date'].'">'; }
                        else{ echo '<input type="hidden" name="s_date[]" value="">';}

                        ?>
                     <input type="hidden" name="in_date" value="<?php echo $date; ?>">
                  </td>
                  <!-- 3 -->
                  <!-- <td style="border: 1px solid #000;"><?php // $previous_stock= $result['closing_quantity']; echo $previous_stock. "(" . "$unit_name" .")";echo '<input type="hidden" name="stock_open_qty[]" value="'.$previous_stock. "(" . "$unit_name" .")".'">'; $sum3 = $previous_stock;?></td> -->
                 <td style="border: 1px solid #000;"><?php echo $previous_stock. "(" . "$unit_name" .")";echo '<input type="hidden" name="stock_open_qty[]" value="'.$previous_stock. "(" . "$unit_name" .")".'">'; $sum3 = $previous_stock;?></td>
                <!-- 4 -->

                  <td style="border: 1px solid #000;"><?php  echo $prev_price; $sum4 =$prev_price;echo '<input type="hidden" name="stock_amount[]" value="'.$prev_price.'">'; ?></td>
                  <!-- 5 -->
                  <td style="border: 1px solid #000;"><?php 
                     if(isset($result['vendor_invoice'])){ echo $result['vendor_invoice'];echo '<input type="hidden" name="p_pr_d_invoice[]" value="'.$result['vendor_invoice'].'">'; }
                     if(isset($result['pro_invoice_id'])){ echo $result['pro_invoice_id'];echo '<input type="hidden" name="p_pr_d_invoice[]" value="'.$result['pro_invoice_id'].'">'; }
                     if(isset($result['debit_note_no'])){ echo $result['debit_note_no'];echo '<input type="hidden" name="p_pr_d_invoice[]" value="'.$result['debit_note_no'].'">'; }
                     else{ echo '<input type="hidden" name="p_pr_d_invoice[]" value="">'; }
                     ?>
                  </td>
                     <!-- 6 -->
                  <td style="border: 1px solid #000;">
                     <?php if(isset($result['vendor_invoice'])){ echo $result['chalan_date'];echo '<input type="hidden" name="p_w_d_date[]" value="'.$result['chalan_date'].'">'; }
                     else{ echo '<input type="hidden" name="p_w_d_date[]" value="">';}
                        ?>
                  </td>
                  <!-- 7 -->
                  <td style="border: 1px solid #000;"><?php echo $supplier_name; echo '<input type="hidden" name="s_name[]" value="'.$supplier_name.'">'; ?></td>
                  <!-- 8 -->
                  <td style="border: 1px solid #000;"><?php echo $supplier_address; echo '<input type="hidden" name="s_address[]" value="'.$supplier_address.'">'; ?></td>
                  <!-- 9 -->
                  <td style="border: 1px solid #000;"><?php echo $supplier_tin; echo '<input type="hidden" name="s_nid_bin[]" value="'.$supplier_tin.'">';?></td>
                  <!-- 10 -->
                  <td style="border: 1px solid #000;">
                     <?php 
                      if(isset($result['pro_invoice_id'])){ echo $details->item_name;echo '<input type="hidden" name="p_desc[]" value="'.$details->item_name.'">'; }
                      else{ echo '<input type="hidden" name="p_desc[]" value="">';}                  
                     ?>
                  </td>
                  <!-- 11 -->
                  <td style="border: 1px solid #000;"><?php  if(isset($result['vendor_invoice'])){ echo $result['qty']. "(" . "$unit_name" .")"; $sum11 =$result['qty']; echo '<input type="hidden" name="p_qty[]" value="'.$result['qty']. "(" . "$unit_name" .")".'">'; }
                  else{ echo '<input type="hidden" name="p_qty[]" value="">';} ?></td>
                  <!-- 12 -->
                  <td style="border: 1px solid #000;"><?php   if(isset($result['vendor_invoice'])){echo $result['vatable_Value'] ;$sum12 =$result['vatable_Value']; echo '<input type="hidden" name="p_amount[]" value="'.$result['vatable_Value'].'">';}
                  else{ $sum12 = 0; echo '<input type="hidden" name="p_amount[]" value="">';} ?></td>
                  <!-- 13 -->
                  <td style="border: 1px solid #000;"><?php  if(isset($result['vendor_invoice'])){ $sum13 = $result['sd_amount']; echo number_format($result['sd_amount'], 2) ;  echo '<input type="hidden" name="p_sd[]" value="'.$result['sd_amount'].'">';}
                  else{ $sum13 = 0; echo '<input type="hidden" name="p_sd[]" value="">'; } ?></td>
                  <!-- 14 -->   
                  <td style="border: 1px solid #000;"><?php  if(isset($result['vendor_invoice'])){echo number_format($result['tax_amount'], 2) ; $sum14 = $result['tax_amount'];  echo '<input type="hidden" name="p_vat[]" value="'.$result['tax_amount'].'">';}
                  else{ $sum14= 0; echo '<input type="hidden" name="p_vat[]" value="">';} ?></td>
                  <!-- 15 -->  
                  <td style="border: 1px solid #000;"><?php  if(isset($result['vendor_invoice'])){ echo ($sum3+$sum11). "(" . "$unit_name" .")";echo '<input type="hidden" name="p_total_qty[]" value="'.($sum3+$sum11). "(" . "$unit_name" .")".'">'; $sum15 =$sum3+$sum11;}else{  $sum15=$sum3;echo '<input type="hidden" name="p_total_qty[]" value="">'; } ?></td>
                  <!-- 16 -->   
                  <td style="border: 1px solid #000;">
                     <?php  if(isset($result['vendor_invoice'])){  echo $sum4+$sum12;$sum16 =$sum4+$sum12; echo '<input type="hidden" name="p_total_amount[]" value="'.$sum16.'">';} 
                     else{ $sum16 = $sum4; echo '<input type="hidden" name="p_total_amount[]" value="">'; } ?>
                  </td>
                  <!-- 17 -->  
                  <td style="border: 1px solid #000;">
                     <?php    if(isset($result['pro_invoice_id'])){ $sum17 =$result['production_qty']; echo $result['production_qty']. "(" . "$unit_name" .")"; echo '<input type="hidden" name="pr_total_qty[]" value="">'; }//else{ echo $sum17;}?>
                     <?php    if(isset($result['debit_note_no'])){ $sum17 =$result['return_qty']; echo $result['return_qty']. "(" . "$unit_name" .")"; echo '<input type="hidden" name="pr_total_qty[]" value="">'; }
                     else{   echo '<input type="hidden" name="pr_total_qty[]" value="">'; }?>
                  </td>
                  <!-- 18 -->
                  <td style="border: 1px solid #000;">
                     <?php  if(isset($result['pro_invoice_id'])){ $sum18 = ($sum17*$result['material_rate']); echo $sum17*$result['material_rate']; echo '<input type="hidden" name="pr_total_amount[]" value="'.$sum17*$result['material_rate'].'">'; }  
                        elseif(isset($result['debit_note_no'])){ $sum18 =$result['return_amount']; echo $sum18; echo '<input type="hidden" name="pr_total_amount[]" value="'.$sum18.'">'; }
                        else{ echo '<input type="hidden" name="pr_total_amount[]" value="">';} ?>
                  </td>
                  <!-- 19 -->   
                  <td style="border: 1px solid #000;"><?php  if(isset($result['pro_invoice_id']) || isset($result['debit_note_no'])){$last_stock = (($sum15)-($sum17)); echo ($sum15)-($sum17). "(" . "$unit_name" .")";echo '<input type="hidden" name="stock_close_qty[]" value="'.(($sum15)-($sum17)). '(' . $unit_name .')">'; }
                  else{ $last_stock =$sum3+$sum11; echo $sum3+$sum11. "(" . "$unit_name" .")";echo '<input type="hidden" name="stock_close_qty[]" value="'.($sum3+$sum11). '(' . $unit_name .')">'; } ?></td>
                  <!-- 20 -->   
                  <td style="border: 1px solid #000;"><?php if(isset($result['pro_invoice_id']) || isset($result['debit_note_no']) ){ $stock_price = (($sum16)-($sum18));echo $stock_price;echo '<input type="hidden" name="stock_close_amount[]" value="'.$stock_price.'">'; }else{$stock_price =$sum4+$sum12; echo $sum4+$sum12;};echo '<input type="hidden" name="stock_close_amount[]" value="'.($sum4+$sum12).'">'; ?></td>
                  <!-- 21 -->   
                  <td style="border: 1px solid #000;"><?php echo '<input type="hidden" name="comments[]" value="">';?></td>
               </tr>
               <?php
                    if(isset($result['vendor_invoice'])){
                     $opening_date = $result['p_date'];
                    }        
                    if(isset($result['pro_invoice_id'])){
                     $opening_date = $result['p_date'];
                   }  

                   if(isset($result['vendor_invoice'])){
                      $previous_stock=($sum3+$sum11);
                    }
                     
                   if(isset($result['pro_invoice_id'])){
                     $previous_stock=($sum15-$sum17);
                  
                    }
                    if(isset($result['debit_note_no'])){
                     $previous_stock=($sum15-$sum17);
                    }
                    
                    if(isset($result['vendor_invoice'])){
                      $prev_price=($sum4+$sum12);
                   }
                    
                   if(isset($result['pro_invoice_id'])){
                      $prev_price=($sum16-$sum18);
                    }
                    if(isset($result['debit_note_no'])){
                     $prev_price=($sum16-$sum18);
                   }

                  $total_11 += $sum11;
                  $total_12 +=  $sum12;
                  $total_13 += $sum13;
                  $total_14 += $sum14;
                  $total_17 += $sum17;
                  $total_18 += $sum18;
                  
                  }    
                  ?>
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
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_11; ?>(<?= $unit_name ?>)</td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_12; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_13; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_14; ?></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_17; ?>(<?= $unit_name ?>)</td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_18; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $last_stock; ?>(<?= $unit_name ?>)<?php  echo '<input type="hidden" name="last_stock" value="'.$last_stock.'">'; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $stock_price; ?><?php  echo '<input type="hidden" name="last_amount" value="'.$stock_price.'">'; ?></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
               </tr>
            </table>
            <p><strong>বিশেষ দ্রষ্টব্য:</strong></p>
            <span style="display: block; text-align: left; margin-top: 10px;">১। অর্থনৈতিক কার্যক্রম সংশ্লিষ্ট সকল প্রকার ক্রয়ের তথ্য এই ফরমে অন্তর্ভুক্ত করিতে হইবে।</span>
            <span style="display: block; text-align: left; margin-top: 10px;">২। যে ক্ষেত্রে অনিবন্ধিত ব্যক্তির নিকট হইতে পণ্য ক্রয় করা হইবে সেই ক্ষেত্রে উক্ত ব্যক্তির পূর্ণাঙ্গ নাম, ঠিকানা ও জাতীয় পরিচয়পত্র নম্বর যথাযথভাবে সংশ্লিষ্ট কলাম [(৭), (৮) ও (৯)] এ আবশ্যিকভাবে
            উল্লেখ করিতে হইবে।</span>
            <span style="display: block; text-align: left; margin-top: 10px;">৩। উপকরণ ক্রয়ের স্বপক্ষে প্রামাণিক দলিল হিসাবে বিল অব এন্ট্রি বা চালানপত্রের কপি সংরক্ষণ করিতে হইবে।</span>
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
