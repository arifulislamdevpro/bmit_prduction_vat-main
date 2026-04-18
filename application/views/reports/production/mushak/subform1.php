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
      <title>ছক-ক</title>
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
         <form id="EditForm" action="<?php echo base_url();?>ProductionReport/Production_Subform_1/subform1_add" method="post">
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
                  <input type="hidden" name="item_id" value="<?php echo $item_id; ?>">
                  <input type="hidden" name="date" value="<?php echo $date; ?>">
                 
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
                  $t_qty=0;
                  $total_qty=0;
                  $tprice= 0;
                  $total_price= 0;
                  $tvat=0;
                  $total_vat=0;
                  foreach($Titems as $value):
                  ?>
                     <tr>
                        <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd. 000342146-0304 </td>
                        <td style="border: 1px solid black;text-align:center"> SQ Wire & Cable Co. Ltd. Kewdhala, Madonpur,Bandar, Narayangonj </td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $value->sc_name .' , '. $value->sc_address; echo '<input type="hidden" name="sales_center[]" value="'.$value->sc_name .' , '. $value->sc_address.'">'; ?>
                                                                              
                        </td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $value->sales_invoice; echo '<input type="hidden" name="sales_invoice[]" value="'.$value->sales_invoice.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $value->t_no; echo '<input type="hidden" name="t_no[]" value="'.$value->t_no.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $value->issue_date; echo '<input type="hidden" name="issue_date[]" value="'.$value->issue_date.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php echo $value->item_name; echo '<input type="hidden" name="item_name[]" value="'.$value->item_name.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php $t_qty=$value->qty; echo $value->qty; echo '<input type="hidden" name="qty[]" value="'.$value->qty.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php $tprice=$value->amount; echo $value->amount; echo '<input type="hidden" name="amount[]" value="'.$value->amount.'">'; ?></td>
                        <td style="border: 1px solid black;text-align:center"><?php $tvat=($value->amount*15)/100; echo ($value->amount*15)/100; echo '<input type="hidden" name="vat[]" value="'.$tvat.'">'; ?></td>
                     </tr>
                  <?php 
                $total_qty += $t_qty;
                $total_price += $tprice;
                $total_vat += $tvat;

               endforeach; ?>
               
               </tr>
             
               <tr>
                  <td style="border: 1px solid #000;text-align:center">Total</td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_qty; echo '<input type="hidden" name="total_qty" value="'.$total_qty.'">'; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_price; echo '<input type="hidden" name="total_price" value="'.$total_price.'">'; ?></td>
                  <td style="border: 1px solid #000;text-align:center"><?php echo $total_vat; echo '<input type="hidden" name="total_vat" value="'.$total_vat.'">'; ?></td>
              
               </tr>
            </table>
          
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
         function print4(){
          document.getElementById("prt").style.display = "none";
          window.print();
          }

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
