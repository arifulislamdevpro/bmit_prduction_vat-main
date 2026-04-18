<!doctype html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
      <link rel="stylesheet" href="">
      <title>মূসক ৪.৩</title>
      <style>
         body{
         font-family:"Nikosh", Arial;
         }
      </style>
   </head>
   <body>
      <input type="hidden" name="item_id" id="item_id" value="">
      <br>
      <div>
         <div>
            <div align="right">
               <form>
                  <input type="button" name="print" class="btn btn-primary m-4" value="Print" onClick="print4()" id="prt" >
               </form>
            </div>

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
            <table width="100%" class="" style="">

               <tr style="padding:10px;">
                  <td width="25%"></td>
                  <td width="50%"></td>
                  <td width="25%"> <span style="border:1px solid black;padding:3px;float:right;margin-right:3%;">মূসক-৪.৩</span> </td>
               </tr>
               <tr>
                  <td ></td>
                  <td style="text-align:center"><b>উপকরন-উৎপাদন সহগ (Input-Output Coefficent) ঘোষণা</b></td>
                  <td></td>
               </tr>
               <tr>
                  <td ></td>
                  <td style="text-align:center">[ বিধি ২১ দ্রষ্টব্য ]</td>
                  <td></td>
               </tr>
            </table>
            <br>
            <br>      
            <div class=""  style="margin-left:1%">
               <table width="100%">
                  <tr>
                     <td colspan="12">প্রতিষ্ঠানের নামঃ <?= $company[0]->company_name; ?></td>
                  </tr>
                  <tr>
                     <td colspan="12">ঠিকানাঃ <?= $company[0]->street; ?></td>
                  </tr>
                  <tr>
                     <td colspan="12">বিনঃ <?= $company[0]->bin; ?></td>
                  </tr>
                  <tr>
                     <td colspan="12">দাখিলের তারিখঃ<?php echo $item[0]->submission_date; ?> </td>
                  </tr>
                  <tr>
                     <td colspan="12">ঘোষিত সহগ অনুযায়ী পণ্য তারিখঃ <?php echo $item[0]->effective_date; ?></td>
                  </tr>
                  <tr>
                     <td colspan="12">Declarion-No:<?php echo $item[0]->bom_no; ?></td>
                  </tr>
               </table>
            </div>
            <br>
            <div style="">
               <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                  <tr >
                     <td rowspan="2" style="border: 1px solid black;text-align:center;">ক্রমিক সংখ্যা</td>
                     <td rowspan="2" style="border: 1px solid black;text-align:center;">পণ্যের এইচ এস কোড</td>
                     <td rowspan="2" style="border: 1px solid black;text-align:center;">পণ্যের নাম ও বিবরণ</td>
                     <td rowspan="2" style="border: 1px solid black;text-align:center;">সরবরাহের একক</td>
                     <td colspan="5"style="border: 1px solid black;text-align:center;">একক পণ্য/কাঁচামালের এবং প্যাকিং সামগ্রীর বিবরণ, পরিমাণ ও ক্রয়মূল্য (উপকরণ ভিত্তিক অপচয়ের শতকরা হারসহ) </td>
                     <td colspan="2" style="border: 1px solid black;text-align:center;">মূল্য সংযোজনের বিবরণ</td>
                     <td rowspan="2" style="border: 1px solid black;text-align:center;">মন্তব্য</td>
                  </tr>
                  <tr class="header_2">
                     <td colspan="5" style="border: 1px solid black;">
                        <table width="100%" style="">
                           <tr class="header_4">
                              <td width="50%" style="border-right: 1px solid black;text-align:center;">বিবরণ</td>
                              <td width="10%" style="border-right: 1px solid black;text-align:center;">অপচয়সহ পরিমাণ</td>
                              <td width="20%" style="border-right: 1px solid black;text-align:center;">ক্রয় মূল্য</td>
                              <td width="10%" style="border-right: 1px solid black;text-align:center;">অপচয়ের পরিমাণ</td>
                              <td width="10%" style="text-align:center;">শতকরা হার</td>
                           </tr>
                        </table>
                     </td>
                     <td colspan="2" style="border: 1px solid black;"width="">
                        <table width="100%" style="text-align:center">
                           <tr>
                              <td  width="50%" style="border-right: 1px solid black;">মূল্য সংযোজনের খাত</td>
                              <td  width="50%" style="">মূল্য</td>
                           </tr>
                        </table>
                     </td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;text-align:center;" width="20">(১)</td>
                     <td style="border: 1px solid black;text-align:center;"width="100">(২)</td>
                     <td style="border: 1px solid black;text-align:center;"width="250">(৩)</td>
                     <td style="border: 1px solid black;text-align:center;"width="60">(৪)</td>
                     <td colspan="5"style="border: 1px solid black;" width="">
                        <table width="100%" style="text-align:center">
                           <tr>
                              <td width="50%" style="border-right: 1px solid black;">(৫)</td>
                              <td width="10%" style="border-right: 1px solid black;">(৬)</td>
                              <td width="20%" style="border-right: 1px solid black;">(৭)</td>
                              <td width="10%" style="border-right: 1px solid black;">(৮)</td>
                              <td width="10%" style="">(৯)</td>
                           </tr>
                        </table>
                     </td>
                     <td colspan="2" style="border: 1px solid black;">
                        <table width="100%" style="text-align:center">
                           <tr>
                              <td  width="50%" style="border-right: 1px solid black; text-align:center">(১০)</td>
                              <td  width="50%" style="text-align:center">(১১)</td>
                           </tr>
                        </table>
                     </td>
                     <td style="border: 1px solid black;text-align:center;">(১২)</td>
                  </tr>
                  <?php $no = 1; ?> 
                  <tr>
                     <td style="border: 1px solid black;text-align:center;"><?php echo $no++; ?></td>
                     <td style="border: 1px solid black;"><?php echo $item[0]->hs_code; ?></td>
                     <td style="border: 1px solid black;"><?php echo $item[0]->item_name; ?></td>
                     <td style="border: 1px solid black;"><?php echo $item[0]->abbr; ?></td>
                     <td colspan="5" style="border: 1px solid black;" width="200">
                        <table width="100%" style="text-align:center" class="inner-table">
                           <?php
                              $msum = 0;
                              $tot_qty = 0;
                              $tot_wastage=0;
                              $w_qty = 0;
                              
                              $mprice=0;
                                  foreach($materials as $material):
                                      
                                      $mprice = $material->total_amount;
                                       $msum = $msum + $mprice;
                                       $twastage= $material->material_qty * ($material->material_wastage/100);
                                      
                                       if($material->unit_add==1){
                                          $tot_qty = $tot_qty + (($material->material_qty) + ($material->wastage_qty));
                                          $w_qty = $w_qty+$twastage;
                                       }
                                      $total_qty=($material->material_qty)+($material->wastage_qty);
                                      
                              ?> 
                           <tr>
                              <td width="50%" style="border-right: 1px solid black;"><?= $material->rawmaterial_name."($material->unit_name)" ;?></td>
                              <td width="10%" style="border-right: 1px solid black;"><?= (($material->material_qty)+($material->wastage_qty)) ?></td>
                              <td width="20%" style="border-right: 1px solid black;"><?= $mprice ?></td>
                              <td width="10%" style="border-right: 1px solid black;"><?= $twastage ?></td>
                              <td width="10%" style=""><?= $material->material_wastage ?>%</td>
                           </tr>
                           <?php endforeach; ?>
                        </table>
                     </td>
                     <td colspan="2" style="border: 1px solid black;">
                        <table width="100%" class="inner-table-2" >
                           <?php  
                              $csum=0;
                                 foreach($costings as $costing): 
                                     $csum = $csum + $costing->cost_amount;
                               ?>
                           <tr>
                              <td width="50%" style="border-right: 1px solid black; text-align:left"><?= $costing->costing_name ?></td>
                              <td width="50%" style=" text-align:right"><?= $costing->cost_amount ?></td>
                           </tr>
                           <?php endforeach; ?>  
                        </table>
                     </td>
                     <td style="border: 1px solid black;"><?= $item[0]->remarks;?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">&nbsp;</td>
                     <td style="border: 1px solid black;">&nbsp;</td>
                     <td style="border: 1px solid black;">&nbsp;</td>
                     <td style="border: 1px solid black;">
                        &nbsp;
                     </td>
                     <td colspan="5"style="border: 1px solid black;" width="200">
                        <table width="100%" style="text-align:center">
                           <tr>
                              <td width="50%" style="border-right: 1px solid black;"></td>
                              <td width="10%" style="border-right: 1px solid black;"><?php echo number_format((float)$tot_qty, 2, '.', '');?></td>
                              <td width="20%" style="border-right: 1px solid black;"><?php echo number_format((float)$msum, 4, '.', '');?></td>
                              <td width="10%" style="border-right: 1px solid black;"><?= $w_qty ?></td>
                              <td width="10%" style=""></td>
                           </tr>
                        </table>
                     </td>
                     <td colspan="2" style="border: 1px solid black;">
                        <table width="100%" >
                           <tr>
                              <td width="50%" style="border-right: 1px solid black; text-align:left">&nbsp;</td>
                              <td width="50%" style=" text-align:right"><?php echo number_format((float)$csum , 4, '.', '');?></td>
                           </tr>
                        </table>
                     </td>
                     <td style="border: 1px solid black;"><?php echo number_format((float)$msum + $csum, 4, '.', ''); ?></td>
                  </tr>
               </table>
               <br>
            </div>
         </div>
      </div>
      </div>
      <div style="margin-left:50%">
         <table width="100%" >
            <tr>
               <td width="50%"></td>
               <td>প্রতিষ্ঠান কর্তৃপক্ষের দায়িত্বপ্রাপ্ত ব্যক্তির নাম:<?php echo $this->session->userdata('username'); ?></td>
            </tr>
            <tr>
               <td></td>
               <td>পদবীঃ<?php echo $this->session->userdata('designation'); ?></td>
            </tr>
            <tr>
               <td></td>
               <td>স্বাক্ষরঃ</td>
            </tr>
            <tr>
               <td></td>
               <td>সীলঃ</td>
            </tr>
         </table>
      </div>
      <br>
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
      <script>
          function print4(){
          document.getElementById("prt").style.display = "none";
          window.print();
          }
         
          $(document).ready(function(){
              var inheight = $('.inner-table').height();
              var rowCount = $('.inner-table-2 tr').length;
              var every_row_height = inheight / rowCount ; 
              $('.inner-table-2 tr').height(every_row_height);
              var inhead2height = $('.header_2').height();
              $('.header_4').height(inhead2height);
          });
          
      </script> 
   </body>
</html>