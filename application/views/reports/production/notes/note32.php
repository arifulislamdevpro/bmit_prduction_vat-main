<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Note-32</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-32)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Challan No.</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">Value</td>
               <td style="border: 1px solid black;">Vat</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
            <?php $total_value =0;$sl=1; foreach($total32note as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->challan_no; ?></td>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->challan_date; ?></td>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->receivable_amount; ?></td>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->vat_amount; ?></td>
               </td>
               <td style="border: 1px solid black;"> </td>
            </tr>
            <?php  endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>