<?php
$getall = json_decode($savedata, false);
// echo '<pre>';
// print_r($getall);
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
                     <p style="text-align:right;margin-right:10px"><sup>১</sup>[মূসক ৬.২</p>
                     <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $getall->company_name;?></p>
                     <p style="text-align:center">ঠিকানা:<?php echo $getall->address;?></p>
                     <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা:<?php echo $getall->tin;?></p>
                     <p style="text-align:center"></p>
                     <p style="text-align:center"></p>
                     <p style="text-align:center"><b>ক্রয় হিসাব পুস্তক</b> </p>
                     <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
                     <p style="text-align:center">[ বিধি ৪০ এর উপ-বিধি (১) এর দফা (খ) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
                  </td>
               </tr>
                 
               
               <tr  style="border: 1px solid #000;">
                  <td colspan="21">পণ্য:<?php echo $getall->item_name; ?>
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
             
               <tr>
               <?php 
                    $getcount =$getall->serial_no;
                    for($i = 0; $i <  count($getcount); $i++) {
                ?>
               <tr>
                  <td style="text-align:center;border: 1px solid #000;"><?php echo $getall->serial_no[$i]; ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->submit_date[$i])){ echo $getall->submit_date[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->stock_open_qty[$i])){ echo $getall->stock_open_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->stock_amount[$i])){ echo $getall->stock_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_pr_d_invoice[$i])){ echo $getall->p_pr_d_invoice[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_w_d_date[$i])){ echo $getall->p_w_d_date[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_name[$i])){ echo $getall->s_name[$i];} ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_address[$i])){ echo $getall->s_address[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_nid_bin[$i])){ echo $getall->s_nid_bin[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_desc[$i])){ echo $getall->p_desc[$i];} ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_qty[$i])){ echo $getall->p_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_amount[$i])){ echo $getall->p_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_sd[$i])){ echo $getall->p_sd[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_vat[$i])){ echo $getall->p_vat[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_total_qty[$i])){ echo $getall->p_total_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->p_total_amount[$i])){ echo $getall->p_total_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->pr_total_amount[$i])){ echo $getall->pr_total_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->stock_close_qty[$i])){ echo $getall->stock_close_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->stock_close_amount[$i])){ echo $getall->stock_close_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->comments[$i])){ echo $getall->comments[$i]; }?></td>
                 
               </tr>
               <?php } ?>
               </tr>
        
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
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?><?php  echo '<input type="hidden" name="last_stock" value="">'; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php  ?><?php  echo '<input type="hidden" name="last_amount" value="">'; ?></td>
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
           
            
            <br>
            <br>
      </div>
      </div>
     
   </body>
</html>
