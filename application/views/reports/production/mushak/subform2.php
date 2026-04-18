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
      <title>ছক-খ</title>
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
         <form id="EditForm" action="<?php echo base_url();?>ProductionReport/Production_subform_2/subform2_add" method="post">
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
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার পরিমান </td>
                  <td rowspan="2"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার কর ব্যতীত মূল্য</td>
                  <td colspan="4"style="border: 1px solid #000;vertical-align: text-top;text-align:center;">সরবরাহকৃত পণ্য বা সেবার ক্ষেত্রে প্রযোজ্য করের পরিমান</td>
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
                   
                   $t_qty=0;
                   $total_qty=0;
                   $tprice= 0;
                   $total_price= 0;
                   $tvat=0;
                   $total_vat=0;
                   $all_total =0;
                   $g_total = 0;   
                  foreach($Titems as $value):
                  ?>

              <input type="hidden" name="sc_id[]" value="<?php echo $value->sale_center_id; ?>" />

              <tr>
                 <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd.
                                                                          000342146-0304 
                 </td>
                 <td style="border: 1px solid black;text-align:center">SQ Wire & Cable Co. Ltd.
                                                                          Kewdhala, Madonpur,
                                                                          Bandar, Narayangonj.
                 </td>
                 <td style="border: 1px solid black;text-align:center"><?php echo $value->sc_name.' , '.$value->sc_address; echo '<input type="hidden" name="sales_center_'.$value->sale_center_id.'" value="'.$value->sc_name .' , '. $value->sc_address.'">'; ?>
                 </td>
                 <td colspan="10" style="border: 1px solid black;">
                     <table width="100%" style="border-collapse: collapse;">
                     
                     

                     <input type="hidden" name="item_id" value="<?php echo $value->item_id; ?>">
                     <input type="hidden" name="date" value="<?php echo $value->date; ?>">

                        <?php
                           $total_row = 0;
                           $no = 1; 
                           $sc_id=$value->sale_center_id;
                           $item_id=$value->item_id;
                           $odate=$value->date;
                           $newdate=date("m-Y",strtotime($odate));

                          $salesDetails= $this->Common_model->getSalesCenterSales($sc_id,$item_id,$newdate);
                          foreach($salesDetails as $val):
                           ?>
                           
                        <tr>
                           
                           <?php $n_row=$no;   ?>
                           <td width="10.5%" style="border: 1px solid black; text-align:center; "><?php echo $val->sales_invoice; echo '<input type="hidden" name="sales_invoice_'.$sc_id.'[]" value="'.$val->sales_invoice.'">'; ?></td>
                           <td width="3.5%" style="border: 1px solid black; text-align:center; "><?php echo $val->s_no; echo '<input type="hidden" name="s_no_'.$sc_id.'[]" value="'.$val->s_no.'">';?></td>
                           <td width="4.5%" style="border: 1px solid black; text-align:center; "><?php echo $val->sales_date; echo '<input type="hidden" name="sales_date_'.$sc_id.'[]" value="'.$val->sales_date.'">';?></td>
                           <td width="9.5%" style="border: 1px solid black; text-align:center; "><?php echo $val->item_name; echo '<input type="hidden" name="item_name_'.$sc_id.'[]" value="'.$val->item_name.'">';?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php $t_qty=$val->qty; echo $val->qty; echo '<input type="hidden" name="t_qty_'.$sc_id.'[]" value="'.$t_qty.'">';?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php $tprice=$val->amount; echo $val->amount; echo '<input type="hidden" name="tprice_'.$sc_id.'[]" value="'.$tprice.'">';?></td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php $tvat=($val->amount*15)/100; echo ($val->amount*15)/100; echo '<input type="hidden" name="tvat_'.$sc_id.'[]" value="'.$tvat.'">';?></td>
                           <td width="2.5%" style="border: 1px solid black; text-align:center; ">-</td>
                           <td width="2.5%" style="border: 1px solid black; text-align:center; ">-</td>
                           <td width="7%" style="border: 1px solid black; text-align:center; "><?php $all_total=$tprice+$tvat; echo $tprice+$tvat; echo '<input type="hidden" name="all_total_'.$sc_id.'[]" value="'.$all_total.'">';?></td>
                        </tr>
                        <?php 
                           $total_row += $n_row;
                           $total_qty += $t_qty;
                           $total_price += $tprice;
                           $total_vat += $tvat;
                           $g_total += $all_total;
                           endforeach; ?>
                    </table> 
                 </td>
                 <?php echo '<input type="hidden" name="n_row[]" value="'.$total_row.'">'; ?>
              </tr>
               <?php 
               endforeach;               
               ?>

             
               <tr>
                  <td style="border: 1px solid #000; text-align:center;">Total</td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td style="border: 1px solid #000; text-align:center;"></td>
                  <td width="8%" style="border: 1px solid #000; text-align:center;"><?php echo $total_qty; echo '<input type="hidden" name="total_qty" value="'.$total_qty.'">';?></td>
                  <td width="8%" style="border: 1px solid #000; text-align:center;"><?php echo $total_price; echo '<input type="hidden" name="total_price" value="'.$total_price.'">';?></td>
                  <td width="8%" style="border: 1px solid #000;text-align:center;"><?php echo $total_vat; echo '<input type="hidden" name="total_vat" value="'.$total_vat.'">';?></td>
                  <td width="1.5%" style="border: 1px solid #000;text-align:center;"></td>
                  <td width="1.5%" style="border: 1px solid #000;text-align:center;"></td>
                  <td width="8%" style="border: 1px solid #000;text-align:center;"><?php echo $g_total; echo '<input type="hidden" name="g_total" value="'.$g_total.'">';?></td>
              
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

         function print4(){
          document.getElementById("prt").style.display = "none";
          window.print();
          }
      </script>
   </body>
</html>
