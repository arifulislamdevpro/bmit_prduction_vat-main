<?php 
$allDetails = $savedata->all_data;
$getall = json_decode($allDetails);
?>
<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>ছক-খ</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div>
      
         <form action="<?php echo base_url();?>ProductionReport/Production_subform_2/subform_add" method="post">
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

                     <P style="text-align:center;">"ছক-খ"</P>
                     <P style="text-align:center;">কেন্দ্রীয় ইউনিট হইতে বিক্রয় ইউনিটে স্থানান্তরিত পণ্য/সেবা বিবরণী </P>
                     <P style="text-align:center;">[ বিধি ৭ দ্রস্তব্য ] </P>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">

               <tr>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top; text-align:center;">কেন্দ্রীয় নিবন্ধিত ব্যাক্তির নাম ও বিআইএন</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য/সেবা প্রেরণকারী কেন্দ্রীয় ইউনিটের নাম ও ঠিকানা</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">পণ্য/সেবা গ্রহীতা ইউনিটের নাম ও ঠিকানা </td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">কেন্দ্রীয় ইউনিট হইতে ইস্যুকৃত পণ্য/সেবা  স্থানান্তন  চালানপত্র বইয়ের নম্বর ও ইস্যুর তারিখ</td>
                  <td colspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">কর চালানপত্র ফরম "মূসক-৬.৩"  নম্বর ও ইস্যুর তারিখ </td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার  বিবরণ (প্রযোজ্য  ক্ষেত্রে সুনির্দিষ্ট ব্র্যান্ড নামসহ)</td>
                  <td rowspan="2" style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার পরিমান </td>
                  <td rowspan="2" style="border: 1px solid #000; vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার কর ব্যতীত মূল্য</td>
                  <td colspan="4" style="border: 1px solid #000; vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার ক্ষেত্রে প্রযোজ্য করের পরিমান</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">  নম্বর  </td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">তারিখ</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মূসক</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">এসডি</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সুনির্দিষ্ট কর</td>
                  <td style="border: 1px solid #000;vertical-align: text-top;text-align:center;">মোট</td>
                 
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
                  <td style="border: 1px solid #000;text-align:center">(১০)</td>
                  <td style="border: 1px solid #000;text-align:center">(১১)</td>
                  <td style="border: 1px solid #000;text-align:center">(১২)</td>
               </tr>
              
               <?php 
                    $allPre = 0;
                    $allnext = 0;
                    $getcount =$getall->salescenters;
                    foreach($getcount AS $salesc) {
                ?>

              <tr>
                 <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd.
                                                                          000342146-0304 
                 </td>
                 <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd.
                                                                          Kewdhala, Madonpur,
                                                                          Bandar, Narayangonj.
                 </td>
                 <td style="border: 1px solid black;text-align:center"><?php echo $salesc->name; ?>
                                                                       
                 </td>
                 <td colspan="10" style="border: 1px solid black;">
                     <table width="100%" style="border-collapse: collapse;">
                    
                  <?php 
                  $datas = $salesc->line_itmes;
                  array_multisort(array_column($datas, 's_no'), SORT_ASC,  $datas);      //array sorting for order maintain
                  foreach( $datas AS $line){
                  ?>
                        <tr>
                           <td width="10.5%" style="border: 1px solid black; text-align:center; "><?php echo $line->sales_invoice; ?></td>
                           <td width="3.5%" style="border: 1px solid black; text-align:center; "><?php echo $line->s_no; ?></td>
                           <td width="4.5%" style="border: 1px solid black; text-align:center; "><?php echo $line->sales_date; ?></td>
                           <td width="9.5%" style="border: 1px solid black; text-align:center; "><?php echo $line->item_name; ?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php  echo $line->t_qty; ?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php  echo $line->tprice; ?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php  echo $line->tvat; ?></td>
                           <td width="2.5%" style="border: 1px solid black; text-align:center; ">-</td>
                           <td width="2.5%" style="border: 1px solid black; text-align:center; ">-</td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php echo $line->all_total; ?></td>
                        </tr>
                        <?php 
                        } ?>
                    </table> 


                 </td>
                
              </tr>
               <?php 
             }               
               ?>

             
               <tr>
                  <td style="border: 1px solid #000; text-align:center;">Total</td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td width="8%" style="border: 1px solid #000; text-align:center;"><?php echo $getall->total_qty; ?></td>
                  <td width="8%" style="border: 1px solid #000; text-align:center;"><?php echo $getall->total_price; ?></td>
                  <td width="8%" style="border: 1px solid #000;text-align:center;"><?php echo $getall->total_vat; ?></td>
                  <td width="1.5%" style="border: 1px solid #000;text-align:center;"></td>
                  <td width="1.5%" style="border: 1px solid #000;text-align:center;"></td>
                  <td width="8%" style="border: 1px solid #000;text-align:center;"><?php echo $getall->g_total; ?></td>
              
               </tr>
            </table>
          
            <br>
            <br>
            <br>
      </div>
      </form>
      </div>
      <script>
          function print4(){
          document.getElementById("prt").style.display = "none";
          window.print();
          }
          
      </script> 
   </body>
</html>
