<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>মূসক ৬.১০</title>
   </head>
   <body>
      <br>
      <br>
      <br>
      <div>
      <div align="right">
         <form>
            <input type="button" name="print" class="btn btn-primary m-4" value="Print" onClick="print4()" id="prt" >
         </form>
      </div>
      <div>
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
            <p style="text-align:right;margin-right:10px"><span style="border:1px solid black;padding:10px;">মূসক-৬.১০</span> </p>
            <p style="text-align:center"><b>২ (দুই) লক্ষ টাকার অধিক মুল্যমানের ক্রয়-বিক্রয় চালানপত্রের তথ্য</b></p>
            <p style="text-align:center">[বিধি ৪২ এর উপ-বিখি (১) দ্রষ্টব্য]</p>
            <br>
            <br>
            <p style="">নিবন্ধিত/তালিকাভুক্ত ব্যক্তির নাম :<?php echo $company[0]->company_name; ?></p>
            <p style="">বিআইএন :<?= $company[0]->tin; ?></p>
            <p><b>অংশ-ক : ক্রয় হিসাব তথ্য</b></p>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
               <tr>
                  <td rowspan="2"style="border: 1px solid #000;text-align:center">ক্রমিক নং</td>
                  <td colspan="6"style="border: 1px solid #000;text-align:center">ক্রয়</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">চালান পত্র নং</td>
                  <td style="border: 1px solid #000;text-align:center">ইস্যুর তারিখ </td>
                  <td style="border: 1px solid #000;text-align:center">মূল্য</td>
                  <td style="border: 1px solid #000;text-align:center">বিক্রেতার নাম</td>
                  <td style="border: 1px solid #000;text-align:center">বিক্রেতার ঠিকানা</td>
                  <td style="border: 1px solid #000;text-align:center">বিক্রেতার বি এই এন/জাতীয় পরিচয়পত্র  নং*</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">(১)</td>
                  <td style="border: 1px solid #000;text-align:center">(২)</td>
                  <td style="border: 1px solid #000;text-align:center">(৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(৪)</td>
                  <td style="border: 1px solid #000;text-align:center">(৫)</td>
                  <td style="border: 1px solid #000;text-align:center">(৬)</td>
                  <td style="border: 1px solid #000;text-align:center">(৭)</td>
               </tr>
               <?php 
                  $sl=1;
                  //$purchase = $this->$this->Commons->getPurchase610($start_date,$end_date);
                  foreach ($purchase as $value) {
                     $entrydate = $value->entry_date;
                  
                  
                  ?>
               <tr>
                  <td style="border: 1px solid #000;"><?php echo $sl++;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->vendor_invoice;?></td>
                  <td style="border: 1px solid #000;"><?php echo  $value->entry_date;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->grand_total;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->supplier_name;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->s_address;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->s_bin_nid;?></td>
               </tr>
               <?php } ?>
            </table>
            <br>
            <p><b>অংশ-খ : বিক্রয় হিসাব তথ্য</b></p>
            <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
               <tr>
                  <td rowspan="2"style="border: 1px solid #000;text-align:center">ক্রমিক নং</td>
                  <td colspan="6"style="border: 1px solid #000;text-align:center">বিক্রয় </td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">চালান পত্র নং</td>
                  <td style="border: 1px solid #000;text-align:center">ইস্যুর তারিখ </td>
                  <td style="border: 1px solid #000;text-align:center">মূল্য</td>
                  <td style="border: 1px solid #000;text-align:center">ক্রেতার নাম</td>
                  <td style="border: 1px solid #000;text-align:center">ক্রেতার ঠিকানা</td>
                  <td style="border: 1px solid #000;text-align:center">ক্রেতার বি এই এন/জাতীয় পরিচয়পত্র  নং*</td>
               </tr>
               <tr>
                  <td style="border: 1px solid #000;text-align:center">(১)</td>
                  <td style="border: 1px solid #000;text-align:center">(২)</td>
                  <td style="border: 1px solid #000;text-align:center">(৩)</td>
                  <td style="border: 1px solid #000;text-align:center">(৪)</td>
                  <td style="border: 1px solid #000;text-align:center">(৫)</td>
                  <td style="border: 1px solid #000;text-align:center">(৬)</td>
                  <td style="border: 1px solid #000;text-align:center">(৭)</td>
               </tr>
               <?php 
                  $sl=1;
                  foreach ($sales as $value) {
                  
                  
                  ?>
               <tr>
                  <td style="border: 1px solid #000;"><?php echo $sl++;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->sales_invoice;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->date;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->grand_total;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->customer_name;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->c_address;?></td>
                  <td style="border: 1px solid #000;"><?php echo $value->bin_nid;?></td>
               </tr>
               <?php } ?>
            </table>
            <br>
            <table>
               <tr>
                  <td style="font-size:14px;"><b>দায়িত্বপ্রাপ্ত ব্যক্তির স্বাক্ষর:</b></td>
               </tr>
               <tr>
                  <td style="font-size:14px;"><b>নাম:</b><?php echo $this->session->userdata('username'); ?></td>
               </tr>
               <tr>
                  <td style="font-size:14px;"><b>তারিখঃ</b><?php echo date('d/m/Y'); ?></td>
               </tr>
            </table>
            <p style="font-size:13px; font-weight: bold;">* যেইক্ষেত্রে অনিবন্ধিত ব্যক্তির নিকট হইতে পণ্য/সেবা ক্রয় করা হইবে বা অনিবন্ধিত ব্যক্তির নিকট পণ্য/সেবা বিক্রয় করা হইবে, সেইক্ষেত্রে উক্ত ব্যক্তির
               পূর্ণাঙ্গ নাম, ঠিকানা ও জাতীয় পরিচয়পত্র নম্বর যথাযথভাবে সংশ্লিষ্ট কলামে [(৭), (৮) ও (৯)] আবশ্যিকভাবে উল্লেখ করিতে হইবে।
            </p>
         </div>
      </div>
      <script>
         function print4(){
               document.getElementById("prt").style.display = "none";
               window.print();
               }
      </script>
   </body>
</html>