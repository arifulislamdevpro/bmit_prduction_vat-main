
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>মূসক- ৬.৫</title>
</head>
<body>
<br>
<br>
<br>
<div align="right">
         <button ><a id="prt" target="_blank" href="<?php echo base_url();?>ProductionReport/Production_Mushak_65/pdfdetails/<?php echo $sc_transfer->sct_id;?>">PDF COPY</a></button>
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
        <p width=" 20%" style="display:none; float: right; margin-right:10px;"id="org">Orginal Copy</p>
        <p style="text-align:right;margin-right:10px"><span style="border:1px solid black;padding:10px;"><b>মূসক-৬.৫</b></span> </p>
        <p style="text-align:center">কেন্দ্রীয় নিবন্ধিত  প্রতিষ্ঠানের  পণ্য  স্থানান্তর  চালানপত্র</p>
        <p style="text-align:center">[বিধি ৪০  উপ-বিধি এর (১) এর দফা  ( ঙ) দ্রষ্টব্য]</p>

    <table width="100%" class="table1" id = "table1" style="text-align:center">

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

            <tr>
                <td>নিবন্ধিত ব্যক্তির নাম </td>
                <td>: <?php echo $company[0]->company_name ?></td>
            </tr>
            <tr>
                <td>নিবন্ধিত ব্যক্তির বিআইএন  </td>
                <td>: <?php echo $company[0]->tin ?></td>
            </tr>
            <tr>
                <td>প্রেরণকারী শাখা /পণ্যাগারের নাম ও  ঠিকনা  </td>
                <td>: <?php echo $company[0]->street ?>.-. <?php echo $company[0]->zip_code ?></td>
            </tr>
            <tr>
                <td>গ্রহীতা শাখা /পণ্যাগার নাম ও ঠিকানা </td>
                <td>: <?=$sc_transfer->sc_address; ?></td>
            </tr>
            <tr>
                <td>যানবাহনের প্রকৃতি ও নম্বর</td>
                <td>:  <?=$sc_transfer->vehicle_info; ?></td>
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
                <td>চালানপত্রের নম্বর </td>
                <td>:  <?=$sc_transfer->s_challan; ?> </td>
            </tr>
            <tr>
                <td>ইস্যুর তারিখ</td>
                <td>: <?=$sc_transfer->issue_date; ?></td>
            </tr>
            <tr>
                <td>ইস্যুর সময় </td>
                <td>:  <?=$sc_transfer->issue_time; ?></td>
            </tr>

        </table>
    </div>
</div>
<div>
    <table width="100%" style="border: 1px solid black;
            border-collapse: collapse;">
        <tr>
            <th style="border: 1px solid black;">ক্রমিক </th>
            <th style="border: 1px solid black;">পণ্যের ( প্রযোজ্য ক্ষেত্রে সুনিদৃষ্ট ব্রান্ডনাম সহ) বর্ণনা </th>
            <th style="border: 1px solid black;">পরিমান</th>
            <th style="border: 1px solid black;"> মূল্য </th>
            <th style="border: 1px solid black;">মন্তব্য</th>

        </tr>

        <tr>
            <td style="border: 1px solid black;height:40px;  text-align:center">(১)</td>
            <td style="border: 1px solid black;  text-align:center">(২) </td>
            <td style="border: 1px solid black; text-align:center">(৩)</td>
            <td style="border: 1px solid black;text-align:center">(৪)</td>
            <td style="border: 1px solid black;text-align:center">(৫)</td>

        </tr>
        <?php 
               $sl = 1; 
               $vatable_value = 0;
               $total_vat = 0; 
               $total_amount = 0;  
               $total_sd=0;    
               foreach($sc_transfer_items AS $item) : ?>
        <tr>
               <td style="border: 1px solid black;height:40px"><?php echo $sl++ ?></td>
               <td style="border: 1px solid black;"><?php echo $item->item_name ?> </td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->qty; ?></td>
               <td style="border: 1px solid black;text-align:center"><?php echo $item->rate; ?></td>
               <td style="border: 1px solid black;text-align:center"><?=$sc_transfer->notes; ?></td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>
<h4>প্রতিষ্ঠান কর্তৃপক্ষের দায়িত্বপ্রাপ্ত বাক্তির নাম:</h4>
<h4>পদবি</h4>
<h4>স্বাক্ষর</h4>
<h4>সিল</h4>
<h4></h4>
</div>
<script>
          function print4(){
          document.getElementById("prt").style.display = "none";
          window.print();
          }
          
      </script> 
</body>
</html>