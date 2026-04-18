<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
      <title>মূসক -৬.৮</title>
   </head>
   <body>
      <style>
         sup {
         vertical-align: super;
         font-size: smaller;
         }
      </style>
      <div class="container">
         <div>
            <table width="100%" class="table1" style="text-align:center">
               <tr>
                  <td width="25%"></td>
                  <p style="text-align:center"> <img style="width: 100px; height: 100px;" class="img-fluid" src="<?php echo base_url();?>assets/files/assets/images/govt.png" alt="Theme-Logo" /></p>
                  <td width="50%">গনপ্রজাতন্ত্রী বাংলাদেশ সরকার</td>
                  <td width="25%"></td>
               </tr>
               <tr>
                  <td ></td>
                  <td>জাতীয় রাজস্ব বোর্ড</td>
                  <td></td>
               </tr>
               <tr>
                  <td></td>
                  <td></td>
                  <td>
                     <p style="border:1px solid black; width:150px">মূসক -৬.৮</p>
                  </td>
               </tr>
               <tr>
                  <td ></td>
                  <td><b>ডেবিট  নোট</b></td>
                  <td></td>
               </tr>
               <tr>
                  <td ></td>
                  <td>[বিধি ৪০ এর উপ-বিধি  (১) এর দফা (ছ) দ্রষ্টব্য]</td>
                  <td></td>
               </tr>
            </table>
         </div>
      </div>
      <br>
      <div width="50%" style="overflow:hidden; width:500px; float:right;">
         <table>
            <tr>
               <td></td>
               <td>ডেবিট নোট নম্বরঃ<?php echo $debitDetails[0]->debit_note_no; ?></td>
            </tr>
            <tr>
               <td style="width:200px"></td>
               <td>ইস্যুর তারিখঃ <?php echo $debitDetails[0]->DATEONLY; ?></td>
            </tr>
            <tr>
               <td></td>
               <td>ইস্যুর সময়ঃ<?php echo $debitDetails[0]->TIMEONLY; ?></td>
            </tr>
         </table>
      </div>
      <div width="50%" style=" float: left; width: 500px;">
         <table>
            <tr>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td></td>
               <td></td>
            </tr>
            <tr>
               <td>নিবন্ধিত ব্যক্তির নামঃ <?php echo $company[0]->company_name ?></td>
               <td></td>
            </tr>
            <tr>
               <td>নিবন্ধিত ব্যক্তির বিআইএনঃ <?php echo $company[0]->tin ?></td>
               <td></td>
            </tr>
            <tr>
               <td>নিবন্ধিত ব্যক্তির ঠিকানাঃ <?php echo $company[0]->street ?> . '-' . <?php echo $company[0]->zip_code ?></td>
               <td></td>
            </tr>
            <tr>
               <td>ক্রেতা/গ্রহীতার নামঃ <?= $debitDetails[0]->supplier_name ?></td>
               <td></td>
            </tr>
            <tr>
               <td>ক্রেতা/গ্রহীতার বিআইএনঃ <?php echo $debitDetails[0]->s_bin_nid ?></td>
               <td></td>
            </tr>
            <tr>
               <td>ঠিকানাঃ <?php echo $debitDetails[0]->s_address ?></td>
               <td></td>
            </tr>
            <tr>
               <td>মূল চালান ইস্যুর তারিখঃ <?php echo $debitDetails[0]->chalan_date ?> </td>
               <td></td>
            </tr>
            <tr>
               <td>যানবাহনের প্রকৃতি ও নম্বরঃ <?php echo $debitDetails[0]->vichle_info ?> </td>
               <td></td>
            </tr>
            <br>
         </table>
         <br>
         <br>
         <br>
         <br>
      </div>
      <div>
         <table width="100%" style="border: 1px solid black;
            border-collapse: collapse;">
            <tr>
               <th  rowspan="2"style="border: 1px solid black;text-align:center ;">ক্রমিক নং</th>
               <th  rowspan="2"style="border: 1px solid black;text-align:center ;">কর চালানপত্রের নম্বর ও তারিখ</th>
               <th  rowspan="2"style="border: 1px solid black;text-align:center ;">ডেবিট নোট ইস্যুর কারণ</th>
               <th colspan="4" style="border: 1px solid black;text-align:center ;">চালানপত্রের উল্লেখিত সরবরাহের</th>
               <th colspan="4"style="border: 1px solid black;text-align:center ;">বৃদ্ধিকারী সমন্বয়ের সহিত সংশ্লিষ্ট</th>
            </tr>
            <tr>
               <th style="border: 1px solid black;text-align:center ;">মূল্য<sup>১</sup></th>
               <th style="border: 1px solid black;text-align:center ;">পরিমাণ</th>
               <th style="border: 1px solid black;text-align:center ;">মূল্য সংযোজন করের পরিমাণ</th>
               <th style="border: 1px solid black;text-align:center ;">সম্পূরক শুল্কের পরিমাণ</th>
               <th style="border: 1px solid black;text-align:center ;">মূল্য<sup>১</sup></th>
               <th style="border: 1px solid black;text-align:center ;">পরিমাণ </th>
               <th style="border: 1px solid black;text-align:center ;">মূল্য সংযোজন করের পরিমাণ</th>
               <th style="border: 1px solid black;text-align:center ;">সমন্বয়যোগ্য সম্পূরক শুল্কের পরিমাণ</th>
            </tr>
            <tr>
               <td style="border: 1px solid black;text-align:center">(১)</td>
               <td style="border: 1px solid black;text-align:center">(২)</td>
               <td style="border: 1px solid black;text-align:center">(৩)</td>
               <td style="border: 1px solid black;text-align:center">(৪)</td>
               <td style="border: 1px solid black;text-align:center">(৫)</td>
               <td style="border: 1px solid black;text-align:center">(6)</td>
               <td style="border: 1px solid black;text-align:center">(৭)</td>
               <td style="border: 1px solid black;text-align:center">(৮)</td>
               <td style="border: 1px solid black;text-align:center">(৯)</td>
               <td style="border: 1px solid black;text-align:center">(১০)</td>
               <td style="border: 1px solid black;text-align:center">(১১)</td>
            </tr>
            <?php 
               $sl=1;
                  foreach($debitDetails as $value):      
               ?>
            <tr>
               <td style="border: 1px solid black;text-align:center"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->vendor_invoice.'('.$value->chalan_date.')' ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->note; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->p_amount; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->qty; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->p_vat; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->p_sd; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->return_amount; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->return_qty; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->return_vat; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->return_sd; ?></td>
            </tr>
            <?php endforeach; ?> 
         </table>
      </div>
      <div width="50%"  style="overflow:hidden; width:500px; float:right;">
         <table>
            <tr>
               <td ></td>
               <td>দায়িত্বপ্রাপ্ত ব্যক্তির নামঃ <?php echo $this->session->userdata('username'); ?></td>
            </tr>
            <tr>
               <td></td>
               <td>পদবি: <?php echo $this->session->userdata('designation'); ?></td>
            </tr>
            <tr>
               <td></td>
               <td>স্বাক্ষরঃ</td>
            </tr>
            <tr>
               <td></td>
               <td>সীলঃ</td>
            </tr>
            <tr>
               <td></td>
               <td></td>
            </tr>
         </table>
      </div>
      <div class="" style="float:left; margin-top: 80px;">
         <p><sup>১</sup>পণ্য/সেবার মূসক ও সম্পূরক শুল্ক সহ মূল্য । </p>
      </div>
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
   </body>
</html>