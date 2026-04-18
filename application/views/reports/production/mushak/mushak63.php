<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>মূসক- ৬.৩</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div align="right">
         <!-- <form method="GET">
            <input type="button" name="server" value="Print" onClick="printData()" id="prt" >
         </form> -->
         <button><a target="_blank" href="<?php echo base_url();?>ProductionReport/Production_Sales_Mushuk63/pdfdetails/<?php echo $sales->id;?>">PDF COPY</a></button>
      </div>
      <div>

      <div style="text-align: center; width: 100%;"> 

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
      
         <table width="100%" class="table1" id = "table1" style="text-align:center">
            <tr>
               <p width=" 20%" style="display:none; float: right; margin-right:10px;"id="org">Orginal Copy</p>
            </tr>
            <tr>
               <td></td>
               <td></td>
               <td>
                  <p style="border:1px solid black; width:150px">মূসক- ৬.৩</p>
               </td>
            </tr>
            <tr>
               <td ></td>
               <td>কর চালান পত্র</td>
               <td></td>
            </tr>
            <tr>
               <td ></td>
               <td>[বিধি ৪০  উপ-বিধি এর (১) এর দফা (গ) ও  দফা (চ) দ্রষ্টব্য]</td>
               <td></td>
            </tr>
            <tr>
               <td ></td>
               <td>&nbsp;</td>
               <td></td>
            </tr>
            <tr>
               <td></td>
               <td>&nbsp;</td>
               <td></td>
            </tr>
            <tr>
               <td ></td>
               <td>নিবন্ধিত বাক্তির নাম:-<?php echo $company[0]->company_name ?></td>
               <td></td>
            </tr>
            <tr>
               <td ></td>
               <td>নিবন্ধিত বাক্তির বিআইএন:-<?php echo $company[0]->tin ?></td>
               <td></td>
            </tr>
            <tr>
               <td ></td>
               <td>চালানপত্র ইস্যুর ঠিকানা:- <?php echo $company[0]->street ?>.-. <?php echo $company[0]->zip_code ?></td>
               <td></td>
            </tr>
         </table>
      </div>
      <div>
         <br>
         <br>
         <div style="float:left;width:50%;">
            <table>
               <tr>
                  <td></td>
                  <td></td>
               </tr>
               <tr>
                  <td></td>
                  <td></td>
               </tr>
               <?php 
                  $customer = $this->Production_sales_mushak63_model->getCustomerDetails($sales->customer_id); 
                  ?>
               <tr>
                  <td>ক্রেতার নাম</td>
                  <td>: <?php echo $customer->customer_name; ?></td>
               </tr>
               <tr>
                  <td>ক্রেতার বিআইএন </td>
                  <td>: <?php echo $customer->c_bin_nid; ?></td>
               </tr>
               <tr>
                  <td>পন্নের গন্তব্বস্থল</td>
                  <td>: <?php echo $customer->c_address;?></td>
               </tr>
               <tr>
                  <td>যানবাহনের প্রকৃতি ও নম্বর</td>
                  <td>: <?php echo $sales->vehicle_info; ?></td>
               </tr>
               <tr>
                  <td></td>
                  <td></td>
               </tr>
               <tr>
                  <td></td>
                  <td></td>
               </tr>
            </table>
         </div>
         <br>
         <br>
         <div style="overflow:hidden; float: right; text-align:left">
            <table>
               <tr>
                  <td>চালানপত্র নম্বর</td>
                  <td>: <?php echo $sales->s_challan; ?> </td>
               </tr>
               <tr>
                  <td>ইস্যুর তারিখ</td>
                  <td>: <?php echo $sales->DATEONLY;?></td>
               </tr>
               <tr>
                  <td>ইস্যুর সময়</td>
                  <td>:<?php echo $sales->TIMEONLY;?></td>
               </tr>
            </table>
         </div>
      </div>
      <div>
         <table width="100%" style="border: 1px solid black;
            border-collapse: collapse;">
            <tr>
               <th style="border: 1px solid black;">ক্রমিক সংখ্যা</th>
               <th style="border: 1px solid black;">পন্ন বা সেবার বর্ণনা( প্রযোজ্য ক্ষেত্রে ব্র্যান্ড নামসহ)</th>
               <th style="border: 1px solid black;">সরবরাহের একক</th>
               <th style="border: 1px solid black;">পরিমান</th>
               <th style="border: 1px solid black;">একক মূল্য (টাকায়)</th>
               <th style="border: 1px solid black;">মোটমূল্য (টাকায়)</th>
               <th style="border: 1px solid black;">সম্পূরক শুল্কের পরিমান (টাকায়)</th>
               <th style="border: 1px solid black;">মূল্য সংযজন করের হার/ সুনিদ্রিসট  কর</th>
               <th style="border: 1px solid black;">মূল্য সংযজন কর এর পরিমান(টাকায়)</th>
               <th style="border: 1px solid black;">সকল প্রকার শুল্ক ও করসহ মূল্য</th>
            </tr>
            <?php 
               $sl = 1; 
               $vatable_value = 0;
               $total_vat = 0; 
               $total_amount = 0;  
               $total_sd=0;   
               
               // print_r($sales_items);
               // die;
               
               foreach($sales_items AS $item) : ?>
            <tr>
               <td style="border: 1px solid black;height:40px"><?php echo $sl++ ?></td>
               <td style="border: 1px solid black;"><?php echo $item->item_name; ?> </td>
               <td style="border: 1px solid black; text-align:center"><?php echo $item->unit_name; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->qty; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->rate; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->vatable_value; $vatable_value +=$item->vatable_value; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->sd_amount;$total_sd+=$item->sd_amount;?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->vat_rate; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->vat_amount;$total_vat+=$item->vat_amount; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->t_amount;$total_amount+=$item->t_amount; ?> </td>
            </tr>
            <?php 
               endforeach; ?>
            <tr>
               <td colspan="5" align="right">সর্বমোট</td>
               <td style="border: 1px solid black;text-align:center"><?php echo $vatable_value ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $total_sd?></td>
               <td style="border: 1px solid black;text-align:center"></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $total_vat ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $total_amount ?></td>
            </tr>
         </table>
      </div>
      <h4>প্রতিষ্ঠান করতিপক্ষের দায়িত্বপ্রাপ্ত বাক্তির নাম:<?php echo $this->session->userdata('username'); ?></h4>
      <h4>পদবি</h4>
      <h4>স্বাক্ষর</h4>
      <h4>সিল</h4>
      <h4>*উৎসে কর্তনযোগ্য  সরবরাহের ক্ষেত্রে ফর্মটি সমন্নিত কর চালানপত্র ও উৎসে কর সনদপত্র হিসাবে বিবেচিত হইবে এবং  উৎসে কর্তনযোগ্য সরবরাহের ক্ষেত্রে প্রযোজ্য হইবে</h4>
      </div>
      <script>
         var v1=0;
         function printData() {
             document.getElementById("prt").style.display = "none";
             document.getElementById("org").style.display = "block";
         if (v1==0) {
         window.print();
         }
         else {
         window.print();
         $('#org').text('Duplicate');
         }
         v1++;
         }

      </script>
   </body>
</html>