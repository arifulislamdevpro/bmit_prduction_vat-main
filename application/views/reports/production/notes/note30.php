<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Note-30</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-30)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Bill of entry No</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">Custom House/Customs station</td>
               <td style="border: 1px solid black;">AT Amount</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
            <?php $total_value =0; foreach($totalAtPurchaseNote as $value):$sl=1;?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->chalan_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $total_value +=$value->at_amount;?></td>
               <td style="border: 1px solid black;"> </td>
            </tr>
            <?php  endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php echo $total_value;?></td>
               <td style="border: 1px solid black;"></td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>