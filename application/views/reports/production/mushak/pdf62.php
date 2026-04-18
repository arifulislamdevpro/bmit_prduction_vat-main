
<?php
$getall = json_decode($savedata, false);

?>




<!DOCTYPE html>
<html lang="en">

   <head>

   <style>
        body{
            font-family: nikosh;
            font-size: 18px;
        }
    </style>

      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    
      <title>মূসক ৬.২</title>

<!-- <style>
   @font-face {
      font-family: 'SolaimanLipi', sans-serif;
      /* src: url('assets/fonts/kalpurush.ttf'); */
      /* src: url('assets/fonts/Prothoma.ttf'); */
      /* src: url('assets/fonts/SutonnyOMJ.ttf'); */
      src: url('assets/fonts/SolaimanLipi.ttf');
      /* src: <?php //echo base_url();?>('libraries/dompdf/vendor/dompdf/dompdf/lib/fonts/Nikosh.afm');         */
   }
   body{
      font-family: 'SolaimanLipi', sans-serif;
   }

</style> -->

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
         <div >
            <table width="100%"  style=" border:1px solid black;border-collapse: collapse;">
               <tr  style="border: 1px solid #000;">
                  <td colspan="21">
                     <p style="text-align:right;margin-right:10px"><sup>১</sup>[মূসক ৬.২</p>
                     <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $getall->company_name;?></p>
                     <p style="text-align:center">ঠিকানা:<?php echo $getall->address;?></p>
                     <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা:<?php echo $getall->tin;?></p>
                     <p style="text-align:center"></p>
                     <p style="text-align:center"></p>
                     <p style="text-align:center"><b>বিক্রয় হিসাব পুস্তক</b> </p>
                     <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
                     <p style="text-align:center">[ বিধি ৪০ এর উপ-বিধি (১) এর দফা (খ) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
                  </td>
               </tr>
               <tr  style="border: 1px solid #000;">
                  <td colspan="21">পণ্য:<?php echo $getall->item_name;?></td>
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
                  <td style="border: 1px solid #000;vertical-align: text-top; text-altext-align:center; align:center; text-align:center;">মূল্য(সকল প্রকার কর ব্যতীত)</td>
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
                    $getcount =$getall->serial_no;
                    for($i = 0; $i <  count($getcount); $i++) {
                ?>
               <tr>
                  <td style="text-align:center;border: 1px solid #000;"><?php echo $getall->serial_no[$i]; ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_date[$i])){ echo $getall->s_date[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_stock_open_qty[$i])){ echo $getall->s_stock_open_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_prev_price[$i])){ echo $getall->s_prev_price[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_pro_qty[$i])){ echo $getall->s_pro_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_total_amount[$i])){ echo $getall->s_total_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->total_qty[$i])){ echo $getall->total_qty[$i];} ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_total_price[$i])){ echo $getall->s_total_price[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->customer_name[$i])){ echo $getall->customer_name[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->customer_address[$i])){ echo $getall->customer_address[$i];} ?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->customer_tin[$i])){ echo $getall->customer_tin[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_sales_invoice[$i])){ echo $getall->s_sales_invoice[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->date[$i])){ echo $getall->date[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->item_name[$i])){ echo $getall->item_name; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_qty[$i])){ echo $getall->s_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->s_amount[$i])){ echo $getall->s_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->sd_amount[$i])){ echo $getall->sd_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->vat_amount[$i])){ echo $getall->vat_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->close_qty[$i])){ echo $getall->close_qty[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->closing_amount[$i])){ echo $getall->closing_amount[$i]; }?></td>
                  <td style="border: 1px solid #000;"><?php if(isset($getall->comments[$i])){ echo $getall->comments[$i]; }?></td>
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
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->total_sale_qty[$i])){  echo $getall->total_sale_qty; }?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_amount_with_vat[$i])){  echo $getall->s_amount_with_vat; }?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->total_sd[$i])){  echo $getall->total_sd; }?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->total_vat[$i])){  echo $getall->total_vat; }?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->last_stock[$i])){ echo $getall->last_stock;} ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->last_amount[$i])){ echo $getall->last_amount; }?></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
               </tr>
            </table>
         </div>
         <p><strong>বিশেষ দ্রষ্টব্য:</strong></p>
         <span style="display: block; text-align: left; margin-top: 10px;">
         * যেইক্ষেত্রে অনিবন্ধিত ব্যক্তির নিকট পণ্য বিক্রয় করা হইবে সেইক্ষেত্রে উক্ত ব্যক্তির পূর্ণাঙ্গ নাম,ঠিকানাও জাতীয় পরিচয়পত্র নম্বর যথাযথভাবে সংশ্লিষ্ট কলামে [(৯),(১০)ও(১১)] আবশ্যিকভাবে উল্লেখ করিতে
         হইবে।</span>
      </div>

    </body>
</html>