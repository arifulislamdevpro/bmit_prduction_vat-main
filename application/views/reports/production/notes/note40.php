<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>table-40</title>
   </head>
   <body>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-40)    
         <br>        
         <br>        
         <br>        
         <?php 
            $total_vat = 0;
            $total_sd = 0;
             $sl=1;
             
             $note_32_sales_item = $this->Common_model->getNote32Sales($date);
             
             if(!empty($note_32_sales_item)){
                 foreach($note_32_sales_item AS $goods){
                     
                     $item_info = $this->Common_model->getItemInfo($goods->item_id);
            
                     $bom_ids =  $this->Common_model->getItemFromBOM($goods->item_id);
            
                     $material_ids = $this->Common_model->getMaterialByBOM($bom_ids->id);
                    
                    
                        
            
                     ?>
         <table width=""  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Sales Item name</td>
               <td style="border: 1px solid black;">Item Quantity</td>
            </tr>
            <tr>
               <td style="border: 1px solid black;"><?php echo $item_info->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $goods->s_qty; ?></td>
            </tr>
         </table>
         <br>
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Material Name</td>
               <td style="border: 1px solid black;">Mat qty @ item</td>
               <td style="border: 1px solid black;">Total Qty</td>
               <td style="border: 1px solid black;">Mat Rate</td>
               <td style="border: 1px solid black;">Total Amount</td>
               <td style="border: 1px solid black;">Vat per mat</td>
               <td style="border: 1px solid black;">Total Vat</td>
               <td style="border: 1px solid black;">Sd per Mat</td>
               <td style="border: 1px solid black;">Total Sd</td>
            </tr>
            <?php 
               foreach($material_ids AS $mid_single){
               
               // note 32 elements 
               $value = $this->Common_model->getNote32Elements($date, $mid_single->material_id);
               
               if(!empty($value)){
               
               
                                                
                                                   if($goods->s_qty*($value->wastage_qty+$value->material_qty) < $value->p_qty){
                                                       $vatable=($goods->s_qty*($value->wastage_qty+$value->material_qty))*($value->material_rate);
                                                   }
                                                   else{
                                                       $vatable=$value->p_qty*$value->material_rate;
                                                   }
                                                   if($goods->s_qty*($value->wastage_qty+$value->material_qty) < $value->p_qty){
                                                       $sd=(($value->sd_amount/$value->p_qty)*(($goods->s_qty)*($value->wastage_qty+$value->material_qty)));
                                                   }
                                                   else{
                                                       $sd=$value->p_qty*($value->sd_amount/$value->p_qty);
                                                   }
                                                ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo ($value->wastage_qty+$value->material_qty);?></td>
               <td style="border: 1px solid black;"><?php echo $goods->s_qty*($value->wastage_qty+$value->material_qty);?></td>
               <td style="border: 1px solid black;"><?php echo $value->material_rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->material_rate*($goods->s_qty*($value->wastage_qty+$value->material_qty));?></td>
               <td style="border: 1px solid black;"><?php echo $value->vat_r;?></td>
               <td style="border: 1px solid black;"><?php echo ($value->vat_r)*($goods->s_qty*($value->wastage_qty+$value->material_qty)); $total_vat +=($value->vat_r)*($goods->s_qty*($value->wastage_qty+$value->material_qty));  ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_r; ?></td>
               <td style="border: 1px solid black;"><?php echo ($value->sd_r)*($goods->s_qty*($value->wastage_qty+$value->material_qty)); $total_sd +=($value->sd_r)*($goods->s_qty*($value->wastage_qty+$value->material_qty));?></td>
            </tr>
            <?php } } ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php echo number_format($total_vat,2);?></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"><?php echo number_format($total_sd,2);?></td>
            </tr>
            </tr> 
         </table>
         <?php 
            }
            }
            
            ?>
         <br>
         <br>
         <br>
      </div>
   </body>
</html>