<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Note-8</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-8)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Category</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;"> Value (a) </td>
               <td style="border: 1px solid black;">SD (b) </td>
               <td style="border: 1px solid black;">VAT (c) </td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               
               $sl=1;
               foreach($retail_wholesale_trade as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?>  </td>
               <td style="border: 1px solid black;">
                  <?php 
                     if($value->trade_category == '1'){
                         echo 'COMMERCIAL IMPORT(5%)';
                        
                     }
                     elseif($value->trade_category == '2'){
                     echo 'Petrolium/Lpg/Others(2%)';
                     
                     }
                     elseif($value->trade_category == '3'){
                         echo 'Super Shop(5%)';
                     
                     }
                     elseif($value->trade_category == '4'){
                         echo 'Medicine Related(2.4%)';
                        
                     }
                     elseif($value->trade_category == '5'){
                      echo 'Gas Supply & Distribution';
                     }
                     elseif($value->trade_category == null){
                      echo '';
                     
                     }    
                     ?>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->vat_amount; $vat_value += $value->vat_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php echo $vatable; ?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"></td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>