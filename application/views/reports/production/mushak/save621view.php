<?php

$allDetails = $savedata->all_data;
$getall = json_decode($allDetails);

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
         <form action="<?php echo base_url();?>ProductionReport/Production_Mushak_621/mushak621_add" method="post">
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
                     <p style="text-align:center">প্রতিষ্ঠানের নাম:<?php echo $getall->org_name;?></p>
                     <p style="text-align:center">ঠিকানা:<?=$getall->org_address;?></p>
                     <p style="text-align:center">করদাতার সনাক্তকরণ সংখ্যা :<?= $getall->org_tin;?></p>
                     <p style="text-align:center"><b>ক্রয়-বিক্রয় হিসাব</b> </p>
                     <p style="text-align:center">(পণ্য বা সেবা প্রক্রিয়াকরনে সম্পৃক্ত এমন নিবন্ধিত বা তালিকাভুক্ত ব্যক্তির জন্য প্রযোজ্য)</p>
                     <p style="text-align:center">[ বিধি ৪০(১) এর দফা (ক) এবং ৪১ এর দফা (ক) দ্রষ্টব্য ]</p>
                  </td>
               </tr>
               <tr  style="border: 1px solid #000;">
                  <td colspan="24">পণ্য:<?php echo $getall->item_nam; ?>
                   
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
                   $getcount =$getall->serial_no;
                   for($i = 0; $i <  count($getcount); $i++) {
                  ?>
               <tr>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $getall->serial_no[$i];?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->entry_date[$i])){echo $getall->entry_date[$i];} ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->item_name[$i])){echo $getall->item_name[$i];} ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->stock[$i])){echo $getall->stock[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->qty[$i])){echo $getall->qty[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->vatable_Value[$i])){echo $getall->vatable_Value[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->sub_total[$i])){echo $getall->sub_total[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_name[$i])){echo $getall->s_name[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_address[$i])){echo $getall->s_address[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_bin_nid[$i])){echo $getall->s_bin_nid[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->vendor_invoice[$i])){echo $getall->vendor_invoice[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->chalan_date[$i])){echo $getall->chalan_date[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_item_name[$i])){echo $getall->s_item_name[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_qty[$i])){echo $getall->s_qty[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->s_value[$i])){echo $getall->s_value[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->vat_amount[$i])){echo $getall->vat_amount[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->sd_amount[$i])){echo $getall->sd_amount[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->c_name[$i])){echo $getall->c_name[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->c_address[$i])){echo $getall->c_address[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->c_nid[$i])){echo $getall->c_nid[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->sales_invoice[$i])){echo $getall->sales_invoice[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->sl_date[$i])){echo $getall->sl_date[$i];}?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php if(isset($getall->last_stock[$i])){echo $getall->last_stock[$i];}?></td>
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
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
               </tr>
            </table>
            <p><strong>বিশেষ দ্রষ্টব্য:</strong></p>
            <span style="display: block; text-align: left; margin-top: 10px;">১। অর্থনৈতিক কার্যক্রম সংশ্লিষ্ট সকল প্রকার ক্রয়ের তথ্য এই ফরমে অন্তর্ভুক্ত করিতে হইবে।</span>
            <br>
            <br>
           
            <br>
            <br>
      </div>
      </form>
      </div>
   </body>
</html>