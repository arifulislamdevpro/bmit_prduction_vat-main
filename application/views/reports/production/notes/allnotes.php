<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta http-equiv="X-UA-Compatible" content="ie=edge">
      <title>All Notes</title>
      <style type="text/css" media="print">
        @page

        thead
        {
            display: table-header-group;
        }
        tfoot
        {
            display: table-footer-group;
        }

        table{
            page-break-before:always;

         }

         div{ 
            page-break-inside:avoid;

          }

    </style>
    <style type="text/css" media="screen">
        thead
        {
            display: block;
        }
        tfoot
        {
            display: block;
        }

      

    </style>
   </head>
   <body>
        <div style="text-align: center;"><h2> All Notes</h2></div>

        <?php if($salesZeroVatDerectall==!NULL){ ?>

      <div>
         <br>
         <br> 
         Sub-form:(For Note-1)    
         <br>        
        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
          <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
          </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($salesZeroVatDerectall as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_number;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_item_no;?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description;?></td>
               <td style="border: 1px solid black;"><?php echo $value->description;?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->vat_amount; $vat_value += $value->vat_amount; ?> </td>
               <td style="border: 1px solid black;">00</td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;">00</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </table>
         <br>
         <br>
         
      </div>
      <?php  } ?>

      <?php if($salesZeroVatDerectallF==!NULL){ ?>

      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-2)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5" >
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($salesZeroVatDerectallF as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_number;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->boe_item_no;?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description;?></td>
               <td style="border: 1px solid black;"><?php echo $value->description;?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->vat_amount; $vat_value += $value->vat_amount; ?> </td>
               <td style="border: 1px solid black;">00</td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;">00</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>


      <?php if($get_detactAll==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-3)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
          </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($get_detactAll as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?>  </td>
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
      <?php  } ?>

      <?php if($get_detactAll15==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-4)    
         <br>                
         <table width="100%" repeat_header="1" style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
            <thead>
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
            </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0; $sd_value=0; $vat_value=0; $sl=1;
               foreach($get_detactAll15 as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?>  </td>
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
      <?php  } ?>

      <?php if($get_detactAllmrp1==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-5)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($get_detactAllmrp1 as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?>  </td>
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
      <?php  } ?>

      <?php if($get_detactAllFixed==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-6)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Unit of mesure(a)</td>
               <td style="border: 1px solid black;">Quantity(b)</td>
               <td style="border: 1px solid black;">Actual Sales/Purchase Value (c) </td>
               <td style="border: 1px solid black;">SD (d) </td>
               <td style="border: 1px solid black;">VAT (e) </td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($get_detactAllFixed as $value):
    
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->abbr; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->qty; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->vatable_value; $vatable += $value->vatable_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vat_amount; $vat_value += $value->vat_amount; ?></td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"> </td>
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
      <?php  } ?>

      <?php if($get_detactAllWithoutFixed==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-7)    
         <br>        
       
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($get_detactAllWithoutFixed as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?>  </td>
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
      <?php  } ?>

      <?php if($retail_wholesale_trade==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-8)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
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
      <?php  } ?>

      <?php if($purchaseZeroVatDerectallF==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-10)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
          </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($purchaseZeroVatDerectallF as $value):
               
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->description;  ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?> </td>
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
      <?php  } ?>

      <?php if($purchaseZeroVatDerectall==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-11)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               
               foreach($purchaseZeroVatDerectall as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->purchase_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->BOE_item_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount + $value->cd_amount + $value->rd_amount; $vatable += $value->accessAmount + $value->cd_amount + $value->rd_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $at_value += $value->at_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?>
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $at_value; ?></td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
            </tr> 
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($purchaseZeroVatDerectallDed==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-12)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($purchaseZeroVatDerectallDed as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?> </td>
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
      <?php  } ?>

      <?php if($purchaseZeroVatDerectallDedF==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-13)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
            </thead>
            <!-- foreach_data  -->
            <?php 
               $assessable=0;
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($purchaseZeroVatDerectallDedF as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->purchase_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->BOE_item_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $assessable += $value->accessAmount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount + $value->cd_amount + $value->rd_amount; $vatable += $value->accessAmount + $value->cd_amount + $value->rd_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $at_value += $value->at_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $assessable?></td>
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $at_value; ?></td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>  
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($purchaseRularL==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-14)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($purchaseRularL as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?> </td>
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
      <?php  } ?>

      <?php if($purchaseRularF==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-15)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($purchaseRularF as $value):
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->purchase_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->BOE_item_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount + $value->cd_amount + $value->rd_amount; $vatable += $value->accessAmount + $value->cd_amount + $value->rd_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $at_value += $value->at_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $at_value; ?></td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($purchaseRularExIdalL==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-16)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($purchaseRularExIdalL as $value): 
               
                $accessamount = $value->accessAmount; 
                $sdamount = $value->sd_amount;
                $taxamount = $value->tax_amount;
                if($value->hs_code == 'S04800'){
                
                   
                    $accessamount = (($accessamount*80)/100);
                    $sdamount = (($sdamount*80)/100);
                    $taxamount = (($taxamount*80)/100);
                    
                }
                
               
                $vatable += $accessamount;
                $sd_value += $sdamount;
                $vat_value += $taxamount;
               
               
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $accessamount; ?></td>
               <td style="border: 1px solid black;"><?php echo $sdamount; ?></td>
               <td style="border: 1px solid black;"> <?php echo  $taxamount; ?> </td>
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
      <?php  } ?>

      <?php if($purchaseRularExIdalF==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-17)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Data Source</td>
               <td style="border: 1px solid black;">BOE NO</td>
               <td style="border: 1px solid black;">BOE Date</td>
               <td style="border: 1px solid black;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black;">BOE/item No</td>
               <td style="border: 1px solid black;">CPC Code</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Assessable Value</td>
               <td style="border: 1px solid black;">Base Value of VAT</td>
               <td style="border: 1px solid black;">SD</td>
               <td style="border: 1px solid black;">VAT</td>
               <td style="border: 1px solid black;">AT</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($purchaseRularExIdalF as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->purchase_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->BOE_item_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount + $value->cd_amount + $value->rd_amount; $vatable += $value->accessAmount + $value->cd_amount + $value->rd_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $at_value += $value->at_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $at_value; ?></td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($purchaseRularfiexed==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-18)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black;">Goods/Service Code </td>
               <td style="border: 1px solid black;">Goods/Service Name </td>
               <td style="border: 1px solid black;">Unit of mesure(a)</td>
               <td style="border: 1px solid black;">Quantity(b)</td>
               <td style="border: 1px solid black;">Actual Sales/Purchase Value (c) </td>
               <td style="border: 1px solid black;">SD (d) </td>
               <td style="border: 1px solid black;">VAT (e) </td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($purchaseRularfiexed as $value):
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"> <?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->abbr; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->qty; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
            <tr>
               <td style="border: 1px solid black;">Total</td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"></td>
               <td style="border: 1px solid black;"> </td>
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
      <?php  } ?>

      <?php if($trunoverAll==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-19)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php 
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($trunoverAll as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;  ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?> </td>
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
      <?php  } ?>

      <?php if($unigisterAll==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-20)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $sl=1;
               foreach($unigisterAll as $value):?>
            <tr>
               <td style="border: 1px solid black;"> <?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;  ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; $vatable += $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"> <?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?> </td>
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
      <?php  } ?>

      <?php if($nonrebatableL==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-21)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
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
         </thead>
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
      <?php  } ?>

      <?php if($nonrebatableF==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-22)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black; text-align:center;">Serial No.</td>
               <td style="border: 1px solid black; text-align:center;">Data Source</td>
               <td style="border: 1px solid black; text-align:center;">BOE NO</td>
               <td style="border: 1px solid black; text-align:center;">BOE Date</td>
               <td style="border: 1px solid black; text-align:center;">BOE Office code(custom house/station code)</td>
               <td style="border: 1px solid black; text-align:center;">BOE/item No</td>
               <td style="border: 1px solid black; text-align:center;">CPC Code</td>
               <td style="border: 1px solid black; text-align:center;">Goods/Service Commercial Description </td>
               <td style="border: 1px solid black; text-align:center;">Goods/Service Code </td>
               <td style="border: 1px solid black; text-align:center;">Goods/Service Name </td>
               <td style="border: 1px solid black; text-align:center;">Assessable Value</td>
               <td style="border: 1px solid black; text-align:center;">Base Value of VAT</td>
               <td style="border: 1px solid black; text-align:center;">SD</td>
               <td style="border: 1px solid black; text-align:center;">VAT</td>
               <td style="border: 1px solid black; text-align:center;">AT</td>
               <td style="border: 1px solid black; text-align:center;">Notes </td>
            </tr>
         </thead>
            <!-- foreach_data  -->
            <?php
               $vatable=0;
               $sd_value=0;
               $vat_value=0;
               $at_value=0;
               $sl=1;
               foreach($nonrebatableF as $value):?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?> </td>
               <td style="border: 1px solid black;"><?php echo $value->data_source;?></td>
               <td style="border: 1px solid black;"><?php echo $value->vendor_invoice;?></td>
               <td style="border: 1px solid black;"><?php echo $value->purchase_date;?></td>
               <td style="border: 1px solid black;"><?php echo $value->house_code;?></td>
               <td style="border: 1px solid black;"><?php echo $value->BOE_item_no; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->cpc_description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->description; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->hs_code; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->accessAmount + $value->cd_amount + $value->rd_amount + $value->sd_amount; $vatable += $value->accessAmount + $value->cd_amount + $value->rd_amount + $value->sd_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->sd_amount; $sd_value += $value->sd_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->tax_amount; $vat_value += $value->tax_amount; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->at_amount; $at_value += $value->at_amount; ?> </td>
               <td style="border: 1px solid black;"></td>
            </tr>
            <?php endforeach; ?> 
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
               <td style="border: 1px solid black;"><?php echo $vatable;?></td>
               <td style="border: 1px solid black;"><?php echo $sd_value;?></td>
               <td style="border: 1px solid black;"><?php echo $vat_value; ?></td>
               <td style="border: 1px solid black;"><?php echo $at_value; ?></td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($totalDeductedVatSupplyAll==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-24)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black; text-align: center;">Serial No.</td>
               <td style="border: 1px solid black; text-align: center;">Supplier's BIN</td> 
               <td style="border: 1px solid black; text-align: center;">Supplier's Name</td>
               <td style="border: 1px solid black; text-align: center;">Supplier's Address</td>
               <td style="border: 1px solid black; text-align: center;">Value</td>
               <td style="border: 1px solid black; text-align: center;">Deducted VAT</td>
               <td style="border: 1px solid black; text-align: center;">Invoice NO/Challan/Bill No</td>
               <td style="border: 1px solid black; text-align: center;">Invoice NO/Challan/Bill Date</td>
               <td style="border: 1px solid black; text-align: center;">VAT Deduction at Source, Certificate Number</td>
               <td style="border: 1px solid black; text-align: center;">VAT Deduction at Source, Certificate Date</td>
               <td style="border: 1px solid black; text-align: center;">TAX Deposite Account Code</td>
               <td style="border: 1px solid black; text-align: center;">TAX deposite serial number of Book transfer</td>
               <td style="border: 1px solid black; text-align: center;">TAX deposite Date</td>
               <td style="border: 1px solid black; text-align: center;">Notes</td>
            </tr>
         </thead>
            <?php 
               $sl=1;
               
                foreach($totalDeductedVatSupplyAll as $value):
                  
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
         </table>
         <br>
         <br>
         <br>
      </div>
      <?php  } ?>

      <?php if($totalDebitVat==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-26)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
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
      <?php  } ?>

      <?php if($total27note==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-27)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Challan No.</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">Value</td>
               <td style="border: 1px solid black;">Vat</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </thead>
            <?php $total_value =0;$sl=1 ;
            foreach($total27note as $value): ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->challan_no; ?></td>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->challan_date; ?></td>
               </td>
               <td style="border: 1px solid black;"><?php echo $value->payble_amount; ?></td>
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
      <?php  } ?>

      <?php if($totalDeductedVatReceiveAll==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-29)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Buyer's BIN</td>
               <td style="border: 1px solid black;">Buyer's Name</td>
               <td style="border: 1px solid black;">Buyer's Address</td>
               <td style="border: 1px solid black;">Value</td>
               <td style="border: 1px solid black;">Deducted VAT</td>
               <td style="border: 1px solid black;">Invoice NO/Challan/Bill No</td>
               <td style="border: 1px solid black;">Invoice NO/Challan/Bill Date</td>
               <td style="border: 1px solid black;">VAT Deduction at Source, Certificate Number</td>
               <td style="border: 1px solid black;">VAT Deduction at Source, Certificate Date</td>
               <td style="border: 1px solid black;">TAX Deposite Account Code</td>
               <td style="border: 1px solid black;">TAX deposite serial nomber of Book transfer</td>
               <td style="border: 1px solid black;">TAX deposite Date</td>
               <td style="border: 1px solid black;">notes</td>
            </tr>
         </thead>
            <?php 
               $sl=1;
                foreach($totalDeductedVatReceiveAll as $value):   
               ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->bin_nid; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->name; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->c_address;  ?></td>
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
      <?php  } ?>

      <?php if($totalAtPurchase==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-30)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Bill of entry No</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">Custom House/Customs station</td>
               <td style="border: 1px solid black;">AT Amount</td>
               <td style="border: 1px solid black;">Notes </td>
            </tr>
         </thead>
            <?php $total_value =0; $sl=1; foreach($totalAtPurchase as $value):?>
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
      <?php  } ?>

      <?php if($totalCreditVat==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-31)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;" cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Item Name</td>
               <td style="border: 1px solid black;">Sales Qty</td>
               <td style="border: 1px solid black;">Rate</td>
               <td style="border: 1px solid black;">Sales Amount</td>
               <td style="border: 1px solid black;">Vat Rate</td>
               <td style="border: 1px solid black;">VAT Amount</td>
               <td style="border: 1px solid black;">SD Amount</td>
               <td style="border: 1px solid black;">Return QTY</td>
               <td style="border: 1px solid black;">Return Amount</td>
               <td style="border: 1px solid black;">Return VAT </td>
               <td style="border: 1px solid black;">Return SD</td>
            </tr>
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
                $sl=1;
                
                 foreach($totalCreditVat as $value):
                    
                 ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->qty;?></td>
               <td style="border: 1px solid black;"><?php echo $value->rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_vat_rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_vat;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_sd;?></td>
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
      <?php  } ?>

      <?php if($total32note==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-32)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Challan No.</td>
               <td style="border: 1px solid black;">Date</td>
               <td style="border: 1px solid black;">Value</td>
               <td style="border: 1px solid black;">Vat</td>
               <td style="border: 1px solid black;">Notes</td>
            </tr>
         </thead>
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
      <?php  } ?>

      <?php if($totalDebitSd==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-38)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
                $sl=1;
                
                 foreach($totalDebitSd as $value):
                    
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
      <?php  } ?>

      <?php if($totalCreditSd==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Table for:(For Note-39)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
            <tr>
               <td style="border: 1px solid black;">Serial No.</td>
               <td style="border: 1px solid black;">Item Name</td>
               <td style="border: 1px solid black;">Sales Qty</td>
               <td style="border: 1px solid black;">Rate</td>
               <td style="border: 1px solid black;">Sales Amount</td>
               <td style="border: 1px solid black;">Vat Rate</td>
               <td style="border: 1px solid black;">VAT Amount</td>
               <td style="border: 1px solid black;">SD Amount</td>
               <td style="border: 1px solid black;">Return QTY</td>
               <td style="border: 1px solid black;">Return Amount</td>
               <td style="border: 1px solid black;">Return VAT </td>
               <td style="border: 1px solid black;">Return SD</td>
            </tr>
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
                $sl=1;
                
                 foreach($totalCreditSd as $value):
                    
                 ?>
            <tr>
               <td style="border: 1px solid black;"><?php echo $sl++; ?></td>
               <td style="border: 1px solid black;"><?php echo $value->item_name;?></td>
               <td style="border: 1px solid black;"><?php echo $value->qty;?></td>
               <td style="border: 1px solid black;"><?php echo $value->rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_amount;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_vat_rate;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_vat;?></td>
               <td style="border: 1px solid black;"><?php echo $value->s_sd;?></td>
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
      <?php  } ?>

      <?php if($note_32_sales_item==!NULL){ ?>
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
             
             //$note_32_sales_item = $this->Trading_Mushak91_model->getNote32Sales($date);
             
             if(!empty($note_32_sales_item)){
                 foreach($note_32_sales_item AS $goods){
                     
                     $item_info = $this->Trading_Mushak91_model->getItemInfo($goods->item_id);
            
                     $bom_ids =  $this->Trading_Mushak91_model->getItemFromBOM($goods->item_id);
            
                     $material_ids = $this->Trading_Mushak91_model->getMaterialByBOM($bom_ids->id);
                        
            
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
         <thead>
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
         </thead>
            <?php 
               foreach($material_ids AS $mid_single){
               
               // note 32 elements 
               $value = $this->Trading_Mushak91_model->getNote32Elements($date, $mid_single->material_id);
               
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
      <?php  } ?>

      <?php if($vatdeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-58)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $sl=1;
               
                foreach($vatdeposite as $value):
               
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
      <?php  } ?>

      <?php if($sddeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-59)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($sddeposite as $value):
               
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
      <?php  } ?>

      <?php if($exisedeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-60)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($exisedeposite as $value):
               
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
      <?php  } ?>

      <?php if($developmentdeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-61)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($developmentdeposite as $value):
               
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
      <?php  } ?>

      <?php if($ictdeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-62)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($ictdeposite as $value):
               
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
      <?php  } ?>

      <?php if($healthdeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-63)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
            <?php 
               $total_vat = 0;
               $total_sd = 0;
               $sl=1;
               
                foreach($healthdeposite as $value):
               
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
      <?php  } ?>

      <?php if($environmentaldeposite==!NULL){ ?>
      <div>
         <br>        
         <br>        
         <br>
         Sub-form:(For Note-64)    
      
         <br>        
         <table width="100%"  style="border: 1px solid black; border-collapse: collapse;"cellpadding="5">
         <thead>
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
         </thead>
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
   <?php  } ?>





   </body>
</html>