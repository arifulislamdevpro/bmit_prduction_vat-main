<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>মূসক ৬.২</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div align="right">
       <form id="EditForm" action="<?php echo base_url();?>ProductionReport/Production_Mushak_62/mushak62_add" method="POST">
            <input type="button" name="server" value="Print" onClick="printData()" id="prt" >     
      </div>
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
      <table width="100%"  style=" border:1px solid black;border-collapse: collapse;">
      <tr  style="border: 1px solid #000;">
      <p width=" 20%" style="display:none; float: right; margin-right:10px;"id="org">Orginal Copy</p>
      <td colspan="21">
      <p style="text-align:right;margin-right:10px"><sup>১</sup>[মূসক ৬.২</p>
      <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $company[0]->company_name;?>
      <input type="hidden" class="item_id" name="org_name" value="<?php echo $company[0]->company_name;?>" id="org_name"></p>
      <p style="text-align:center">ঠিকানা:<?=$company[0]->street;?>
      <input type="hidden" class="item_id" name="org_address" value="<?php echo $company[0]->street;?>" id="org_address"></p>
      <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা:<?= $company[0]->tin;?>
      <input type="hidden" class="item_id" name="org_tin" value="<?php echo $company[0]->tin;?>" id="org_tin"></p>
      <p style="text-align:center"></p>
      <p style="text-align:center"></p>
      <p style="text-align:center"><b>বিক্রয় হিসাব পুস্তক</b> </p>
      <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
      <p style="text-align:center">[ বিধি ৪০ এর উপ-বিধি (১) এর দফা (খ) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
      </td>
      </tr>
      <tr  style="border: 1px solid #000;">
      <td colspan="21">পণ্য:<?php echo $details->item_name; ?>
      <input type="hidden" class="item_name" name="item_name" value="<?php echo $details->item_name; ?>" id="item_name"> 
      <input type="hidden" class="item_id" name="item_id" value="<?php echo $details->id; ?>" id="item_id">
      </td>
      </tr>
      <tr>
      <td colspan="21" style="text-align:center;">পণ্য/সেবার বিক্রয়</td>
      </tr>
      <tr>
      <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রমিক সংখ্যা</td>
      <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
      <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">উৎপাদিত পণ্য /সেবার প্রারম্ভিক জের</td>
      <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">উৎপাদন</td>
      <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মোট উৎপাদিত পণ্য /সেবা</td>
      <td colspan="3" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ক্রেতা/সরবরাহ গ্রহিতা</td>
      <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">চালান পত্রের বিবরন</td>
      <td colspan="5" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিক্রিত /সরবরাহকৃত পণ্যের বিবরন </td>
      <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্যের প্রান্তিক জের</td>
      <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মন্তব্য</td>
      </tr>
      <tr>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ (একক)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-altext-align:center;align:center;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ (একক)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ (একক)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নাম</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">ঠিকানা</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নিবন্ধন/তালিকাভুক্ত/জাতীয় পরিচয় পত্র নং</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">নম্বর</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">বিবরণ</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ </td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">করযোগ্য মূল্য </td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সম্পূরক (শুল্ক যদি থাকে)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূসক</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পরিমাণ (একক)</td>
      <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
      </tr>
      <tr>
      <td style="border: 1px solid #000;text-align:center">(১)</td>
      <td style="border: 1px solid #000;text-align:center">(২)</td>
      <td style="border: 1px solid #000;text-align:center">(৩)</td>
      <td style="border: 1px solid #000;text-align:center">(৪)</td>
      <td style="border: 1px solid #000;text-align:center">(৫)</td>
      <td style="border: 1px solid #000;text-align:center">(৬)</td>
      <td style="border: 1px solid #000;text-align:center">(৭)=(৩+৫)</td>
      <td style="border: 1px solid #000;text-align:center">(৮)=(৪+৬)</td>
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
      <td style="border: 1px solid #000;text-align:center">(১৯)=(৭-১৫)</td>
      <td style="border: 1px solid #000;text-align:center">(২০)=(৮-১৬)</td>
      <td style="border: 1px solid #000;text-align:center">(২১)</td>
      </tr>
      <?php 
         $sl = 1;
         $sales = $price->unit_price;
         $item_id = $details->id;
         
         // if(isset($results[0]['closing_quantity'])){
         //     $previous_stock = $results[0]['closing_quantity'];
         // }
         // else{
         //     $previous_stock = 0;
         // }
         
         
         // if(isset($results[0]['closing_amount'])){
         //     $prev_price =$results[0]['closing_amount'];
         // }
         // else{
         //     $prev_price = 0;
         // }
         
         
         $last_stock = 0;
         $last_amount = 0;
         $unit_name = $details->unit_name;
         
         $previous_stock = 0;
         $prev_price = 0;
         
         $sum_row_7 = 0;
         $sum_row_8 = 0;
         
         $sum5 = 0;
         $sum6 = 0;
         $sum15 = 0;
         $sum16 = 0;
         $sum17 = 0;
         $sum18 = 0;
         $sum20 = 0;
         
         $total_5 = 0;
         $total_6 = 0;
         $total_15 = 0;
         $total_16 = 0;
         $total_17 = 0;
         $total_18 = 0;
         
         foreach($results AS $result):
         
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
               $previous_stock = $result['closing_quantity'];
            } 

             if(isset($result['closing_amount'])){
                $prev_price = $result['closing_amount'];
            } 
         
         ?>
      <tr>
      <td style="border: 1px solid #000;text-align:center"><?php echo $val =$sl++; echo '<input type="hidden" name="serial_no[]" value="'.$val.'">'; ?></td>
      <td style="border: 1px solid #000;"><?php  echo $result['s_date']; echo '<input type="hidden" name="s_date[]" value="'.$result['s_date'].'">'; ?>
      <input type="hidden" name="in_date" value="<?php echo $date ?>">
      </td>
      <!--3-4  -->
      <td style="border: 1px solid #000;"><?php  echo $previous_stock. "(" . "$unit_name" .")";echo '<input type="hidden" name="s_stock_open_qty[]" value="'.$previous_stock. "(" . "$unit_name" .")".'">'; $row_3 = $previous_stock; ?></td>
      <td style="border: 1px solid #000;"><?php  echo $prev_price; echo '<input type="hidden" name="s_prev_price[]" value="'.$prev_price.'">'; $row_4 = $prev_price; ?></td>
      <!--5-6  -->
      <td style="border: 1px solid #000;">
      <?php if(isset($result['pro_qty'])){ $sum5 = $row_5 = $result['pro_qty']; echo $result['pro_qty']. "(" . "$unit_name" .")";echo '<input type="hidden" name="s_pro_qty[]" value="'.$result['pro_qty'].'">'; } 
         elseif(isset($result['return_qty'])){ $sum5 = $row_5 = $result['return_qty']; echo $result['return_qty']. "(" . "$unit_name" .")";echo '<input type="hidden" name="s_pro_qty[]" value="'.$result['return_qty'].'">'; }
         else{ $sum5 = $row_5 = 0; echo '<input type="hidden" name="s_pro_qty[]" value="">'; } ?>
      </td>
      <td style="border: 1px solid #000;">
      <?php $sum6 = $row_6=$row_5*($price->unit_price); if(isset($result['pro_qty'])){ echo $result['pro_qty']*($price->unit_price);  echo '<input type="hidden" name="s_total_amount[]" value="'.$result['pro_qty']*($price->unit_price).'">';} 
         elseif(isset($result['return_qty'])){ echo $result['return_qty']*($price->unit_price);  echo '<input type="hidden" name="s_total_amount[]" value="'.$result['return_qty']*($price->unit_price).'">';} 
         else{ $sum6 = $row_6 = 0; echo '<input type="hidden" name="s_total_amount[]" value="">'; } ?>
      </td>
      <!--7-8  -->
      <td style="border: 1px solid #000;"><?php if(isset($result['pro_qty']) ||isset($result['return_qty'])  ){ $row_7 = $row_3 + $row_5; echo $row_7. "(" . "$unit_name" .")";  echo '<input type="hidden" name="total_qty[]" value="'.$row_7.'">'; }
         else{ $row_7 = $row_3 + $row_5;   echo '<input type="hidden" name="total_qty[]" value="'.$row_7.'">'; } ?></td>
      <td style="border: 1px solid #000;"><?php if(isset($result['pro_qty']) ||isset($result['return_qty'])  ){ $row_8 = $row_4 + $row_6; echo $row_8;  echo '<input type="hidden" name="s_total_price[]" value="'.$row_8.'">'; }
      else{ $row_8 =$row_4 + $row_6; echo '<input type="hidden" name="s_total_price[]" value="">'; } ?></td>
      <!--9-10  -->
      <td style="border: 1px solid #000;"><?php if(isset($result['sales_center_name'])){ echo $result['sales_center_name']; echo '<input type="hidden" name="customer_name[]" value="'.$result['sales_center_name'].'">'; } else{
       echo $customer_name; echo '<input type="hidden" name="customer_name[]" value="'.$customer_name.'">';} ?></td>
      <td style="border: 1px solid #000;"><?php if(isset($result['sales_center_address'])){ echo $result['sales_center_address']; echo '<input type="hidden" name="customer_address[]" value="'.$result['sales_center_address'].'">'; }
       else{ echo $customer_address; echo '<input type="hidden" name="customer_address[]" value="'.$customer_address.'">';} ?></td>
      <!--11-12  -->
      <td style="border: 1px solid #000;"><?php echo $customer_tin; echo '<input type="hidden" name="customer_tin[]" value="'.$customer_tin.'">'; ?></td>
      <td style="border: 1px solid #000;">
      <?php if(isset($result['sales_invoice'])){ echo $result['sales_invoice'];  echo '<input type="hidden" name="s_sales_invoice[]" value="'.$result['sales_invoice'].'">';}
         elseif(isset($result['pro_invoice_id'])){ echo $result['pro_invoice_id']; echo '<input type="hidden" name="s_sales_invoice[]" value="'.$result['pro_invoice_id'].'">'; }
         elseif(isset($result['credit_note_no'])){ echo $result['credit_note_no']; echo '<input type="hidden" name="s_sales_invoice[]" value="'.$result['credit_note_no'].'">'; } 
         else {echo '<input type="hidden" name="s_sales_invoice[]" value="">';}?>
      </td>
      <!--13-14  -->
      <td style="border: 1px solid #000;">
      <?php if(isset($result['date'])){ echo $result['date'];echo '<input type="hidden" name="date[]" value="'.$result['date'].'">'; }
         elseif(isset($result['s_date'])){echo $result['s_date']; echo '<input type="hidden" name="date[]" value="'. $result['s_date'].'">'; } 
         else {echo '<input type="hidden" name="date[]" value="">';}?>
      </td>
      <td style="border: 1px solid #000;">
         <?php if(isset($result['sales_invoice'])){ echo $details->item_name; echo '<input type="hidden" name="item_name" value="'.$details->item_name.'">'; } ?>
      </td>
      <!--15-16  -->
      <td style="border: 1px solid #000;"><?php if(isset($result['sales_invoice'])){ $sum15 = $row_15 = $result['qty'];echo $result['qty']. "(" . "$unit_name" .")"; echo '<input type="hidden" name="s_qty[]" value="'.$result['qty']. "(" . "$unit_name" .")".'">'; }
         else{ $sum15 = $row_15 = 0;  echo '<input type="hidden" name="s_qty[]" value="" >'; } ?></td>
      <td style="border: 1px solid #000;"><?php if(isset($result['sales_invoice'])){$sum16 = $row_16 = $result['amount'];echo number_format($result['amount'], 2); echo '<input type="hidden" name="s_amount[]" value="'.number_format($result['amount'], 2).'">';  }
         else{$sum16 =$row_16 = 0;   echo '<input type="hidden" name="s_amount[]" value="">'; } ?></td>
      <!--17-18 -->
      <td style="border: 1px solid #000;"><?php if(isset($result['sd_amount'])){ $sum17 = $result['sd_amount']; echo number_format($result['sd_amount'], 2) ;    echo '<input type="hidden" name="sd_amount[]" value="'.number_format($result['sd_amount'], 2).'">';  }
      else{  $sum17 =0; echo '<input type="hidden" name="sd_amount[]" value="">';} ?></td>
      <td style="border: 1px solid #000;"><?php if(isset($result['vat_amount'])){ $sum18 = $result['vat_amount']; echo number_format($result['vat_amount'], 2) ;    echo '<input type="hidden" name="vat_amount[]" value="'.number_format($result['vat_amount'], 2).'">';  }
       else{ $sum18 =0;  echo '<input type="hidden" name="vat_amount[]" value="">';} ?></td>
      <!--19-20  -->
      <td style="border: 1px solid #000;">
      <?php if(isset($result['sales_invoice'])||isset($result['credit_note_no'])){ $sum19 =$row_7-$row_15; echo ($sum19). "(" . "$unit_name" .")"; echo '<input type="hidden" name="close_qty[]" value="'.$sum19. '(' . $unit_name .')">'; }
         else{ $sum19=$row_7; echo $row_7. "(" . "$unit_name" .")"; echo '<input type="hidden" name="close_qty[]" value="'.$row_7. '(' . $unit_name .')">'; } $last_stock =$row_7-$row_15; 
         ?>
      </td>
      <td style="border: 1px solid #000;">
      <?php if(isset($result['sales_invoice'])||isset($result['credit_note_no'])){ $sum20 =$row_8 -$row_16; echo ($sum20); echo '<input type="hidden" name="closing_amount[]" value="'.$sum20. '">'; }
         else{$sum20 = $row_8; echo $row_8; echo '<input type="hidden" name="closing_amount[]" value="'.$row_8.'">';}  $last_amount= $row_8 -$row_16; ?>
      </td>
      <td style="border: 1px solid #000;"><?php echo '<input type="hidden" name="comments[]" value="">';?></td>
      </tr>
      <?php
                

         $previous_stock = $last_stock;
         $prev_price  = $last_amount;
         $sl++;
         
          $total_5 += $sum5;
          $total_6 += $sum6;
          $total_15 += $sum15;
          $total_16 += $sum16;
          $total_17 += $sum17;
          $total_18 += $sum18;
              endforeach;    
         ?>
      <tr>
      <td style="border: 1px solid #000;text-align:center">Total</td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_5; ?>(<?= $unit_name ?>)</td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_6; ?></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_15; ?>(<?= $unit_name ?>)<?php  echo '<input type="hidden" name="total_sale_qty" value="'.$total_15."(" . "$unit_name" .")".'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_16; ?><?php  echo '<input type="hidden" name="s_amount_with_vat" value="'.$total_16.'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_17; ?><?php  echo '<input type="hidden" name="total_sd" value="'.$total_17.'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $total_18; ?><?php  echo '<input type="hidden" name="total_vat" value="'.$total_18.'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $last_stock ."(".$unit_name.")" ; ?><?php  echo '<input type="hidden" name="last_stock" value="'.$last_stock."(" . "$unit_name" .")".'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"><?php echo $sum20; ?><?php  echo '<input type="hidden" name="last_amount" value="'.$sum20.'">'; ?></td>
      <td style="border: 1px solid #000;text-align:center"></td>
      </tr>
      </table>
      </div>
      <p><strong>বিশেষ দ্রষ্টব্য:</strong></p>
      <span style="display: block; text-align: left; margin-top: 10px;">
      * যেইক্ষেত্রে অনিবন্ধিত ব্যক্তির নিকট পণ্য বিক্রয় করা হইবে সেইক্ষেত্রে উক্ত ব্যক্তির পূর্ণাঙ্গ নাম,ঠিকানাও জাতীয় পরিচয়পত্র নম্বর যথাযথভাবে সংশ্লিষ্ট কলামে [(৯),(১০)ও(১১)] আবশ্যিকভাবে উল্লেখ করিতে
      হইবে।</span>
      <br>
      <br>
      <?php if(isset($subm->item_id)){ echo 'রিপোর্ট সংরক্ষণ করা হয়েছে'; }
      else{ ?>
         <input type="submit" onclick="submitResult(event)" class="btn btn-success" value="submit">
         <?php }?>
      <br>
      <br>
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