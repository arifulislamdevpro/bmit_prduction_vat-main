<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>note-64</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-64)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Treasury Challan No</td>
               <td style="border: 1px solid black;">Bank</td>
               <td style="border: 1px solid black;">Branch</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">tax deposite Amount code</td>
               <td style="border: 1px solid black;">Amount</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($environmentaldeposite as $value):
               
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->t_challan_no;?></td>
               <td style="border: 1px solid black;"><?php echo $value->t_bank;?> </td>
               <td style="border: 1px solid black;"><?php echo $value->t_branch;?> </td>
               <td style="border: 1px solid black;"><?php echo $value->t_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->t_account_code?></td>
               <td style="border: 1px solid black;"><?php echo $value->t_amount;?></td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>