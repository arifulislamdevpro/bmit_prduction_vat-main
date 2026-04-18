<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>Note-21</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-21)    
         <br>        
         <br>        
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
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
               if(!empty($purchaseRularExIdalL)){
               foreach($purchaseRularExIdalL as $row): 
                   if($row->hs_code == 'S04800'){
                       array_push($nonrebatableL, $row);
                       
                   }
               endforeach;
               }
               
               usort($nonrebatableL, function ($item1, $item2) {
                   return $item1->purchase_id <=> $item2->purchase_id;
               });
               
                              $vatable=0;
                              $sd_value=0;
                              $vat_value=0;
                              $sl=1;
                              foreach($nonrebatableL as $value):
                               
                               
                               $accessamount = $value->accessAmount + $value->cd_amount + $value->rd_amount; 
                               $sdamount = $value->sd_amount;
                               $taxamount = $value->tax_amount;
               
                               if($value->hs_code == 'S04800' && $value->rebate == 1){
                               
                                   $accessamount = (($accessamount*20)/100);
                                   $sdamount = (($sdamount*20)/100);
                                   $taxamount = (($taxamount*20)/100);
                                   
                               }
                               
               
                               $vatable += $accessamount;
                               $sd_value += $sdamount;
                               $vat_value += $taxamount;
               
               
                              
                              ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; //echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo  $accessamount; ?></td>
               <td style="border: 1px solid black;"><?php echo $sdamount; ?></td>
               <td style="border: 1px solid black;"> <?php echo $taxamount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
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