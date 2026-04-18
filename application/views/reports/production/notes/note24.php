<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>table-24</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-24)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Supplier's BIN</td>
               <td style="border: 1px solid black;">Supplier's Name</td>
               <td style="border: 1px solid black;">Supplier's Address</td>
               <td style="border: 1px solid black;">Value</td>
               <td style="border: 1px solid black;">Deducted VAT</td>
               <td style="border: 1px solid black;">Invoice NO/Challan/Bill No</td>
               <td style="border: 1px solid black;">Invoice NO/Challan/Bill Date</td>
               <td style="border: 1px solid black;">VAT Deduction at Source, Certificate Number</td>
               <td style="border: 1px solid black;">VAT Deduction at Source, Certificate Date</td>
               <td style="border: 1px solid black;">TAX Deposite Account Code</td>
               <td style="border: 1px solid black;">TAX deposite serial number of Book transfer</td>
               <td style="border: 1px solid black;">TAX deposite Date</td>
               <td style="border: 1px solid black;">notes</td>
            </tr>
            <?php 
               $sl=1;
               
                foreach($totalDeductedVatSupply as $value):
                  
                ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_bin_nid; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->supplier_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_address;  ?></td>
               <td style="border: 1px solid black;"><?php echo $value->inv_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vds_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->invoice_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->inv_date; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vds_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->entry_date; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->account_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->deposit_serial; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->diposit_date; ?></td>
               <td style="border: 1px solid black;"></td>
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
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
            </tr>
            </tr> 
         </table>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>