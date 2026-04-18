<?php 
// echo "<pre>";
// var_dump($results);
// die;
$allDetails = $savedata->all_data;
$getall = json_decode($allDetails);
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>ছক-ক</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div>

         <form action="<?php echo base_url();?>ProductionReport/Production_Subform_1/subform1_add" method="post">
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
                     <P style="text-align:center;">"ছক-ক"</P>
                     <P style="text-align:center;">কেন্দ্রীয় ইউনিট হইতে বিক্রয় ইউনিটে স্থানান্তরিত পণ্য/সেবা বিবরণী </P>
                     <P style="text-align:center;">[ বিধি ৭ দ্রস্তব্য ] </P>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">

               <tr>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top; text-align:center;">কেন্দ্রীয় নিবন্ধিত ব্যাক্তির নাম ও বিআইএন</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য/সেবা প্রেরণকারী ইউনিটের নাম ও ঠিকানা</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য/সেবা গ্রহীতা ইউনিটের নাম ও ঠিকানা </td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">কেন্দ্রীয় ইউনিট হইতে ইস্যুকৃত পণ্য/সেবা  স্থানান্তন  চালানপত্র বইয়ের নম্বর ও ইস্যুর তারিখ</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য/সেবা  স্থানান্তন  চালানপত্র ফরম "মূসক-৬.৫"  নম্বর ও ইস্যুর তারিখ </td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;"> স্থানান্তরিত  পণ্য বা সেবার  বিবরণ (প্রযোজ্য  ক্ষেত্রে সুনির্দিষ্ট ব্র্যান্ড নামসহ)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">স্থানান্তরিত পণ্য বা সেবার  পরিমান (মিটার)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">স্থানান্তরিত পণ্য বা সেবার কর ব্যতীত মূল্য (টাকা)</td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">স্থানান্তরিত পণ্য বা সেবার ক্ষেত্রে প্রযোজ্য করের পরিমান (টাকা)</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">  নম্বর  </td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                
                 
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">(১)</td>
                  <td style="border: 1px solid #000;text-align:center">(২)</td>
                  <td style="border: 1px solid #000;text-align:center">(৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(৪)</td>
                  <td colspan="2" style="border: 1px solid #000;text-align:center">(৫)</td>
                  <td style="border: 1px solid #000;text-align:center">(৬)</td>
                  <td style="border: 1px solid #000;text-align:center">(৭)</td>
                  <td style="border: 1px solid #000;text-align:center">(৮)</td>
                  <td style="border: 1px solid #000;text-align:center">(৯)</td>
                 
               </tr>
              
               <tr>
               <?php 
                    $getcount =$getall->tin;
                    for($i = 0; $i <  count($getcount); $i++) {
                ?>
                     <tr>
                        <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd. 000342146-0304 </td>
                        <td style="border: 1px solid black;text-align:center"> SQ Wire & Cable Co. Ltd. Kewdhala, Madonpur,Bandar, Narayangonj </td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->sales_center[$i]; ?>
                                                                              
                        </td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->sales_invoice[$i];  ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->tin[$i];  ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->issue_date[$i];  ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->item_name[$i];  ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->qty[$i]; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->amount[$i]; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $getall->vat[$i];  ?></td>
                     </tr>
                  <?php 

                      } ?>
               
               </tr>
             
               <tr>
                  <td style="border: 1px solid #000;text-align:center">Total</td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $getall->total_qty;  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $getall->total_price;  ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $getall->total_vat; ?></td>
              
               </tr>
            </table>
          

            <br>
      </div>
      </form>
      </div>
   </body>
</html>
