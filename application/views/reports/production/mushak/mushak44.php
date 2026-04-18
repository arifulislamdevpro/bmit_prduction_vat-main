<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css" integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk" crossorigin="anonymous">
      <title>মূসক -৪.৪</title>
   </head>
   <body>
         <div align="right">
            <form>
               <input type="button" name="print" class="btn btn-primary m-4" value="Print" onClick="print4()" id="prt" >
            </form>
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
            <table width="100%" class="table1" style="text-align:center">
               <tr>
                  <td ></td>
                  <td><b>ঢাকা।</b></td>
                  <td></td>
               </tr>
               <tr>
                  <td ></td>
                  <td></td>
                  <td></td>
               </tr>
               <tr>
                  <td ></td>
                  <td><b>অব্যবহৃত বা ব্যবহার অনুপযোগি উপকরণ নিস্পতির আবেদনপত্র</b></td>
                  <td></td>
               </tr>
               <tr>
                  <td ></td>
                  <td>[ বিধি ২৪ক এর উপ-বিধি (১) দ্রষ্টব্য ]</td>
                  <td></td>
               </tr>
            </table>
         </div>
         <br>
         <div style="float-left">
            <table width="100%" style="border: 1px solid black;">
               <tr style="">
                  <td width="50%"style="border: 1px solid black;text-align:left ;margin-left:10px;"><span style="margin-left:1%"> নিবন্ধিত ব্যক্তির/তালিকাভুক্ত নামঃ<?= $company[0]->company_name; ?></span></td>
                  <td width="50%"style="border: 1px solid black;text-align:left ;margin-left:10px;"><span style="margin-left:1%">বিআইএনঃ<?= $company[0]->tin; ?></span></td>
               </tr>
               <tr>
                  <td style="border: 1px solid black;text-align:left ;margin-left:10px;"><span style="margin-left:1%">ঠিকানাঃ<?= $company[0]->street; ?></span></td>
                  <?php
                     $sl=1;
                     foreach($unused as $value):
                     ?>  
                  <td style="border: 1px solid black;text-align:left ;margin-left:10px;"><span style="margin-left:1%">পণ্যের এইচ. এস. কোড:<?php echo  $value->hs_code; ?></span></td>
                  <?php endforeach; ?>
               </tr>
            </table>
            <br>
         </div>
      </div>
      <div>
         <table width="100%" style="border: 1px solid black; border-collapse: collapse;">
            <tr>
               <td style="border: 1px solid black;text-align:center ;">ক্রমিক সংখ্যা</td>
               <td style="border: 1px solid black;text-align:center ;">উপকরণের নাম</td>
               <td style="border: 1px solid black;text-align:center ;">ক্রয় চালানপত্রের ক্রমিক সংখ্যা</td>
               <td style="border: 1px solid black;text-align:center ;">ক্রয় পুস্তকের ক্রমিক সংখ্যা</td>
               <td style="border: 1px solid black;text-align:center ;">অব্যবহৃত বা ব্যবহার অনুপযোগি উপকরণের পরিমাণ</td>
               <td style="border: 1px solid black;text-align:center ;">মূল্য</td>
               <td style="border: 1px solid black;text-align:center ;">প্রদত্ত মূল্য সংযোজন কর</td>
               <td style="border: 1px solid black;text-align:center ;">প্রস্তাবিত মূল্য</td>
               <td style="border: 1px solid black;text-align:center ;">অনুপযোগিতার কারণ</td>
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
            </tr>
            <?php
               $sl=1;
               foreach($unused as $value):
               ?>
            <tr>
               <td style="border: 1px solid black;text-align:center"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->p_chalan; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->p_book_serial; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->unused_qty; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->unused_amount; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->unused_vat; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->proposed_amount; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $value->note_info; ?></td>
            </tr>
            <?php endforeach; ?>
         </table>
      </div>
      <br>
      <br>
      <div class="float:left;width:50%;overflow:hidden">
         <div>
            <p>আমি ঘোষণা করিতেছি যে, এই আবেদনপত্রে প্রদত্ত সকল তথ্য সত্য ও সঠিক।</p>
         </div>
         <table width="100%">
            <tr>
               <td>তারিখঃ<?php echo date('d/m/Y'); ?>
               <td>
               <td></td>
               <td></td>
               <td></td>
            </tr>
         </table>
      </div>
      <table width="100%">
         <tr>
            <td width="75%"></td>
            <td width="25%" style="text-decoration:overline">প্রতিষ্ঠানের দায়িত্বপ্রাপ্ত ব্যক্তির নামঃ<?php echo $this->session->userdata('username'); ?></td>
         </tr>
         <tr>
            <td></td>
            <td>পদবিঃ<?php echo $this->session->userdata('designation'); ?></td>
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
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js" integrity="sha384-OgVRvuATP1z7JjHLkuOU7Xw704+h835Lr+6QL9UvYjZE3Ipu6Tp75j7Bh/kR0JKI" crossorigin="anonymous"></script>
      <script>
         function print4(){
               document.getElementById("prt").style.display = "none";
               window.print();
               }
      </script>
   </body>
</html>