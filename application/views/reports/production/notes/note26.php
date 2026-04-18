<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>table-26</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-26)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Item Name</td>
               <td style="border: 1px solid black;">Purchsae Qty</td>
               <td style="border: 1px solid black;">Rate</td>
               <td style="border: 1px solid black;">Purchase Amount</td>
               <td style="border: 1px solid black;">Vat Rate</td>
               <td style="border: 1px solid black;">VAT Amount</td>
               <td style="border: 1px solid black;">SD Amount</td>
               <td style="border: 1px solid black;">Return QTY</td>
               <td style="border: 1px solid black;">Return Amount</td>
               <td style="border: 1px solid black;">Return VAT </td>
               <td style="border: 1px solid black;">Return SD</td>
            </tr>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
                $sl=1;
                
                 foreach($totalDebitVat as $value):
                    
                 ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->qty;?></td>
               <td style="border: 1px solid black;"><?php echo $value->rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->p_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->p_vat_rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->p_vat;?></td>
               <td style="border: 1px solid black;"><?php echo $value->p_sd;?></td>
               <td style="border: 1px solid black;"><?php echo $value->return_qty;?></td>
               <td style="border: 1px solid black;"><?php echo $value->return_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->return_vat;?></td>
               <td style="border: 1px solid black;"><?php echo $value->return_sd;?></td>
            </tr>
            <?php endforeach; ?> 
            <tr>
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php ?></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php ?></td>
            </tr>
            </tr> 
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>