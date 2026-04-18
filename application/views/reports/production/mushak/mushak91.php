<?php 
// var_dump($data['environmentaldeposite']);
// die;
?>
<!--Part 3 start -->
<!-- note-1 -->
<?php 

   $salesZeroVatDerectAmount = 0;
   $salesZeroVatDerectSd = 0;
   $salesZeroVatDerectVat = 0;

       
   foreach($salesZeroVatDerectall as $value){
   
       $salesZeroVatDerectAmount += $value->vatable_value;
       $salesZeroVatDerectSd += $value->sd_amount;
       $salesZeroVatDerectVat += $value->vat_amount;
   
       
   }
   
   ?>
<!-- note-2 -->
<?php 
   $salesZeroVatInderectAmount = 0;
   $salesZeroVatInderectSd = 0;
   $salesZeroVatInderectVat = 0;
  
   foreach($salesZeroVatDerectallF as $value){
   
       $salesZeroVatInderectAmount += $value->vatable_value;
       $salesZeroVatInderectSd += $value->sd_amount;
       $salesZeroVatInderectVat += $value->vat_amount;
   
      
       } ?> 
<!-- note-3 -->
<?php
   $get_detactAllAmount=0;
   $get_detactAllSd=0;
   $get_detactAllVat=0;
  
   
   foreach($get_detactAll as $value){
   
       $get_detactAllAmount += $value->vatable_value;
       $get_detactAllSd += $value->sd_amount;
       $get_detactAllVat += $value->vat_amount;
   
       
   
       } ?>
<!-- note-4 -->
<?php
   $sales15VatAmount=0;
   $sales15VatSd=0;
   $sales15VatVat=0;
   
   
   foreach($get_detactAll15 as $value){
   
       $sales15VatAmount += $value->vatable_value;
       $sales15VatSd += $value->sd_amount;
       $sales15VatVat += $value->vat_amount;
   
       
   
       } ?>
<!-- note-5 -->
<?php
   $maxRetailsPriceAmount=0;
    $maxRetailsPriceSd=0;
   $maxRetailsPriceVat=0;
  
   
   foreach($get_detactAllmrp1 as $value){
   
       $maxRetailsPriceAmount += $value->vatable_value;
       $maxRetailsPriceSd += $value->sd_amount;
       $maxRetailsPriceVat += $value->vat_amount;
   
       
   
       } ?>
<!-- note-6 -->
<?php
   $speFixVaAmount=0;
   $speFixVatSd=0;
   $speFixVatVat=0;
   
   
   foreach($get_detactAllFixed as $value){
   
       $speFixVaAmount += $value->vatable_value;
       $speFixVatSd += $value->sd_amount;
       $speFixVatVat += $value->vat_amount;
   
       
   
       } ?>
<!-- note-7 -->
<?php
   $salesVatOtherAmount=0;
   $salesVatOtherSd=0;
   $salesVatOtherVat=0;
  
   
   foreach($get_detactAllWithoutFixed as $value){
   
       $salesVatOtherAmount += $value->vatable_value;
       $salesVatOtherSd += $value->sd_amount;
       $salesVatOtherVat += $value->vat_amount;
   
      
   
       }
   ?>
<!-- note-8 -->
<?php
   $salesVatRetailAmount=0;
   $salesVatRetailSd=0;
   $salesVatRetailVat=0;
   
   
   foreach($retail_wholesale_trade as $value){
   
       $salesVatRetailAmount += $value->vatable_value;
       $salesVatRetailSd += $value->sd_amount;
       $salesVatRetailVat += $value->vat_amount;
   
       
   
       }
   
       //$a_9 =$salesZeroVatDerectAmount + $salesZeroVatInderectAmount + $get_detactAllAmount + $sales15VatAmount+$speFixVaAmount+$salesVatOtherAmount;
       $a_9 =(
           ($salesZeroVatDerectAmount)+
           ($salesZeroVatInderectAmount)+
           ($get_detactAllAmount)+
           ($sales15VatAmount)+
           ($maxRetailsPriceAmount)+
           ($speFixVaAmount)+
           ($salesVatOtherAmount)+
           ($salesVatRetailAmount)
       );
   
       $b_9 =($maxRetailsPriceSd+$salesZeroVatDerectSd + $salesZeroVatInderectSd + $get_detactAllSd + $sales15VatSd+$speFixVatSd+$salesVatOtherSd+$salesVatRetailSd);
       $c_9 =($maxRetailsPriceVat+$salesZeroVatDerectVat + $salesZeroVatInderectVat + $get_detactAllVat + $sales15VatVat+$speFixVatVat+$salesVatOtherVat+$salesVatRetailVat); 
   
     
   
       ?>
<!--Part 3 end -->

<!--Part 4 start -->
<!-- note-10 -->
<?php
   $purVatZeroLAmount=0;
   $purVatZeroLSd=0;
   $purVatZeroLVat =0;
   
   foreach($purchaseZeroVatDerectallF as $value){
            $purVatZeroLAmount += $value->accessAmount + ($value->sd_amount + $value->cd_amount + $value->rd_amount);
            $purVatZeroLAmounts = $value->accessAmount + ($value->sd_amount + $value->cd_amount + $value->rd_amount);
            $purVatZeroLSd+= $value->sd_amount;
            $purVatZeroLVat += $value->tax_amount;
            } 
   ?>
<!-- note-11 -->
<?php
   $purVatZeroFAmount=0;
   $purVatZeroFSd=0;
   $purVatZeroFVat =0;
   
   foreach($purchaseZeroVatDerectall as $value){
            $purVatZeroFAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purVatZeroFAmounts = $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purVatZeroFSd += $value->sd_amount;
            $purVatZeroFVat += $value->tax_amount;
            } 
   ?>
<!-- note-12 -->
<?php
   $purVatZeroDedFAmount=0;
   $purVatDedZeroSd=0;
   $purVatDedZeroFVat=0;
   
   foreach($purchaseZeroVatDerectallDed as $value){
            $purVatZeroDedFAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purVatZeroDedFAmounts = $value->accessAmount +$value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purVatDedZeroSd += $value->sd_amount;
            $purVatDedZeroFVat += $value->tax_amount;
         } 
   ?>
<!-- note-13 -->
<?php
   $purchaseZeroVatDerectallDedFAmount=0;
   $purchaseZeroVatDerectallDedFSd=0;
   $purchaseZeroVatDerectallDedFVat=0;
   
   foreach($purchaseZeroVatDerectallDedF as $value){
            $purchaseZeroVatDerectallDedFAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purchaseZeroVatDerectallDedFAmounts = $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purchaseZeroVatDerectallDedFSd += $value->sd_amount;
            $purchaseZeroVatDerectallDedFVat += $value->tax_amount;
         } 
   ?>
<!-- note-14 -->
<?php
   $data_purchaseRularLAmount=0;
   $data_purchaseRularLSd=0;
   $data_purchaseRularLVat=0;
   
   foreach($purchaseRularL as $value){	
            $data_purchaseRularLAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $data_purchaseRularLAmounts = $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $data_purchaseRularLSd += $value->sd_amount;
            $data_purchaseRularLVat += $value->tax_amount;
         }
   ?> 
<!-- note-15 -->
<?php
   $purchaseRularFAmount=0;
   $purchaseRularFSd=0;
   $purchaseRularFVat=0;
   
   foreach($purchaseRularF as $value){	
            $purchaseRularFAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purchaseRularFAmounts = $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purchaseRularFSd += $value->sd_amount;
            $purchaseRularFVat += $value->tax_amount;
         } 
   ?> 
<!-- note-16 -->
<?php
   $fvalue21 = 0;
   $purchaseRularExIdalLAmount=0;
   $purchaseRularExIdalLSd=0;
   $purchaseRularExIdalLVat=0;
   
   foreach($purchaseRularExIdalL as $value){
            $fvalue = $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $vatamount_16 = $value->tax_amount;
            $purchaseRularExIdalLAmount+= $fvalue;
            $purchaseRularExIdalLAmounts= $fvalue;
            $purchaseRularExIdalLSd += $value->sd_amount;
            $purchaseRularExIdalLVat += $vatamount_16;
         } 
   ?>
<!-- note-17 -->
<?php
   $purchaseRularExIdalFAmount=0;
   $purchaseRularExIdalFSd=0;
   $purchaseRularExIdalFVat=0;
   
   foreach($purchaseRularExIdalF as $value){
            $purchaseRularExIdalFAmount+= $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $purchaseRularExIdalFAmounts=$value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;;
            $purchaseRularExIdalFSd += $value->sd_amount;
            $purchaseRularExIdalFVat+= $value->tax_amount;
         }
   ?>  
<!-- note-18 -->
<?php
   $purchaseRularfiexedAmount=0;
   $purchaseRularfiexedSd=0;
   $purchaseRularfiexedVat=0;
   
   foreach($purchaseRularfiexed as $value){	
         $purchaseRularfiexedAmount+= $value->accessAmount +$value->sd_amount + $value->cd_amount + $value->rd_amount;
         $purchaseRularfiexedAmounts=$value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
         $purchaseRularfiexedSd += $value->sd_amount;
         $purchaseRularfiexedVat+= $value->tax_amount;
      } 
   ?>
<!-- note-19 -->
<?php
   $trunoverAllAmount=0;
   $trunoverAllSd=0;
   $trunoverAllVat=0;
   
   foreach($trunoverAll as $value){
            $trunoverAllAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $trunoverAllSd += $value->sd_amount;
            $trunoverAllVat += $value->tax_amount;
         } 
   ?>
<!-- note-20 -->
<?php
   $unigisterAllAmount=0;
   $unigisterAllSd=0;
   $unigisterAllVat =0;
   
   foreach($unigisterAll as $value){	
            $unigisterAllAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $unigisterAllAmounts =$value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $unigisterAllSd += $value->sd_amount;
            $unigisterAllVat += $value->tax_amount;
         }
   ?>
<!-- note-21 -->
<?php
   $nonrebatableLAllAmount=0;
   $nonrebatableLrAllSd=0;
   $nonrebatableLAllVat =0;
   
   foreach($nonrebatableL as $value){	
            $nonrebatableLAllAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount ;
            $nonrebatableLAllAmounts =$value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $nonrebatableLrAllSd += $value->sd_amount;
            $nonrebatableLAllVat += $value->tax_amount;
         } 
   ?>
<!-- note-22 -->
<?php
   $nonrebatableFAllAmount=0;
   $nonrebatableFAllSd=0;
   $nonrebatableFAllVat =0;
   
   foreach($nonrebatableF as $value){	
            $nonrebatableFAllAmount += $value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $nonrebatableFAllAmounts =$value->accessAmount + $value->sd_amount + $value->cd_amount + $value->rd_amount;
            $nonrebatableFAllSd += $value->sd_amount;
            $nonrebatableFAllVat += $value->tax_amount;
         }
   $a_23=$purVatZeroLAmount+ $purVatZeroFAmount + $purVatZeroDedFAmount + $purchaseZeroVatDerectallDedFAmount +$data_purchaseRularLAmount + $purchaseRularFAmount + $purchaseRularExIdalLAmount + $purchaseRularExIdalFAmount + $purchaseRularfiexedAmount + $trunoverAllAmount + $unigisterAllAmount+ $nonrebatableLAllAmount+ $fvalue21 + $nonrebatableFAllAmount ;
   $b_23=$purVatZeroLVat+ $purVatZeroFVat+ $purVatDedZeroFVat+$purchaseZeroVatDerectallDedFVat+ $data_purchaseRularLVat + $purchaseRularFVat + $purchaseRularExIdalLVat + $purchaseRularExIdalFVat+ $purchaseRularfiexedVat  + $unigisterAllVat;
   ?>
   <!-- note-24 -->
<?php //52
         $lastmonthvatclossingvat = 0;
         foreach($opening_balance_91_vat as $val){
              $lastmonthvatclossingvat = $val->opening_vat;
         }
        $note52 =$lastmonthvatclossingvat;

   
   
   //$note52 =$lastmonthvatclossingvat;
  // $note52 =0
   
   ?>	
<?php //53

$lastmonthsdclossingsd = 0;
foreach($opening_balance_91_sd as $val){
   $lastmonthsdclossingsd=$val->opening_sd; 
}
   $note53 =$lastmonthsdclossingsd;
   ?>
<?php 
   $note24=0;
       foreach($totalDeductedVatSupplyAll as $value){
           $note24 += $value->payment_amount;  
    }?>
<?php 
   $note25=0;
   foreach($notpaybank as $value){
   $note25 += $value->pay_amount;  
   }?> 
<?php 
   $note26=0;
   // var_dump($totalDebitVat);
   foreach($totalDebitVat as $value){
   $note26 += $value->return_vat; 
   //echo $value->total_d_vat; 
   }
   
   ?> 
<?php 
   $note27=0;
         
       foreach($total27note as $value){
           
               $note27 += $value->vat_amount;
           }                   
       
                           
      
   
       $note28=$note24+$note25+$note26+$note27;
   ?> 

<?php  
   $note29=0;
   $vatable =0;
   foreach($totalDeductedVatReceiveAll  as $value){
                                   
       $note29 += $value->receive_amount;
   }
   
   $note30=$totalAtPurchase->at_amount;
   ?>

<?php                        
   $note31=0;
       foreach($totalCreditVat as $value){
           $note31 += $value->total_c_vat;  
   }?> 

<?php //38
   $total_d_sd=0;
   foreach($totalDebitSd as $value){
       $total_d_sd += $value->total_d_sd;  
   }
   $note38= $total_d_sd;
   ?>  

<?php    //39                    
   $total_c_sd=0;
           foreach($totalCreditSd as $value){
               $total_c_sd += $value->total_c_sd;  
           }
   $note39 =$total_c_sd;
   ?> 

<?php 
   //40
   
           // $total_sd=0;
           // $vatable =0;
           // foreach($totalVatNonRebateTable as $value){
              
           //     if($value->s_qty*($value->wastage_qty+$value->material_qty) < $value->p_qty){
           //         $sd=(($value->sd_amount/$value->p_qty)*(($value->s_qty)*($value->wastage_qty+$value->material_qty)));
           //     }
           //     else{
           //         $sd=$value->p_qty*($value->sd_amount/$value->p_qty);
           //     }
           // $total_sd +=$sd;
           // }
            $note40 = 0;
           ?>                                 
<?php 
   $note32=0;
         
   foreach($total32note as $value){
       
           $note32 += $value->vat_amount;
       }   
   
   $note33 = $note29+$note30+$note31+$note32;
   $note34=($c_9 - $b_23) + ($note28 - $note33);

   
   //logic
   $note36= ($b_9 + $note38)-( $note39 + $note40);
   
   
        $remainingvat=0;
           foreach($remainingVat as $value){
               $remainingvat += $value->pay_amount;  
            }
   $note54 =$remainingvat;
    $note34_10p=($note34/100)*10;
    $note56=0;                  
   if($note54==0 || empty($note54)){
       $note56=0; 
   }
   elseif($note54>$note34_10p){
       $note56=$note34_10p;
   }
   else{
       $note56=$note54;
   }
   
   
   
   $remainingsd=0;
   foreach($remainingSd as $value){
       $remainingsd += $value->pay_amount;  
   }
   
   $note55 =$remainingsd;
   
    $note36_10p=($note36/100)*10;
    $note57=0;                  
   if($note55==0 || empty($note55)){
       $note57=0; 
   }
   elseif($note55>$note36_10p){
       $note57=$note36_10p;
   }
   else{
       $note57=$note55;
   }
   
   $note35= ($note34)-($note52 + $note56);
   
   // var_dump($note52);
   // exit;
   ?> 
<!doctype html>
<html lang="en">
   <head>
      <!-- Required meta tags -->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <!-- Bootstrap CSS -->
      <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">
      <title>Mushak 9.1</title>
      <style>
         .mushak91{
         border-style: solid;
         padding: 3px; 
         }
      </style>
   </head>
   <body>
      <div class=""><?php $mydate=$date; ?>
      <!-- <button class="btn btn-info" style="float:right; margin-top:10px"><a href="<?php //echo base_url()?>ProductionReport/Production_Mushak_91/pdfdetails?month=<?php //echo $date; ?>" >PDF DOWNLOAD</a></button> -->
         <div style="text-align: center; width: 100%; margin-top: 30px;"> 

            <div class="row " style=" display: flex; " >
               <div class="col-md-3"> 
                  <img style="width: 100px; height: 100px; text-align:left; " class="img-fluid" src="<?php echo base_url();?>assets/files/assets/images/govt.png" alt="Theme-Logo" />
               </div>  

               <div class="col-md-6" style="text-align: center; "> 

                  <p><b> GOVERNMENT OF THE PEOPLE,S REPUBLIC BANGLADESH </b></p>  
                  <p><b>NATIONAL BOARD OF REVENUE</b></p> 
                  <p><b>DHAKA</b></p> 
                  <p><b>VALUE ADDED TAX RETURN FORM</b></p> 
                  <p><b>[See rule 47(1)]</b></p> 
                  <p><b>[Please read the instructions before filling up this form]</b></p> 
               </div>
               <div class="col-md-3" style="text-align: center;"> 
                 <h5 class="m-0 " style="text-align:center;"><span class="mushak91">Mushak-9.1</span></h5>
               </div>
            </div>
         </div>

      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mb-3">
               <table class="table table-bordered">
               <tr>
                  <td bgcolor="#7f8fa6"style="border: 1px solid black;text-align:center;"colspan="3"><b>Part-1:TAXPAYER'S INFORMATION</b></td>
               </tr>
               <tr>
                  <td style="width:36%;border:1px solid black;" >(1) BIN</td>
                  <td style="width: 1%;border:1px solid black;">:</td>
                  <td style="border:1px solid black;"><?php echo $company->tin; ?></td>
               </tr>
               <tr>
                  <td style="border: 1px solid black;">(2) Name of taxpayer</td>
                  <td style="border: 1px solid black;">:</td>
                  <td style="border: 1px solid black;"><?php echo $company->company_name; ?></td>
               </tr>
               <tr>
                  <td style="border: 1px solid black;">(3) Address of taxpayer</td>
                  <td style="border: 1px solid black;">:</td>
                  <td style="border: 1px solid black;"><?php echo $company->street; ?></td>
               </tr>
               <tr>
                  <td style="border: 1px solid black;">(4) Type of Ownership</td>
                  <td style="border: 1px solid black;">:</td>
                  <td style="border: 1px solid black;"><?php echo $company->business_nature; ?></td>
               </tr>
               <tr>
                  <td style="border: 1px solid black;">(5) Economic Activity</td>
                  <td style="border: 1px solid black;">:</td>
                  <td style="border: 1px solid black;"><?php echo $company->business_economics; ?></td>
               </tr>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="6"style="border:1px solid black; text-align:center;"><b>PART-2:RETURN SUBMISSION DATA<b></td>
                  </tr>
                  <tr>
                     <td width="36%" style="border: 1px solid black;">(1)Tax Period	</td>
                     <td style="border: 1px solid black;text-align: center;width: 1%;">:</td>
                     <td colspan="12" style="border: 1px solid black;">
                        <?php $mydate=$date;
                           $newdate =date("d-m-Y", strtotime($mydate));
                           
                           
                           
                           echo date("F",strtotime($newdate)).'-'.date("Y",strtotime($newdate));
                           
                           ?>
                     </td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">(2) Type Of Return <br>[Please select your desired option]	</td>
                     <td style="border: 1px solid black;text-align: center;">:</td>
                     <td colspan="4" style="border: 1px solid black;">
                        <table width="100%">
                           <tr>
                              <td style="text-align: left;">
                                 A)Main/Original Return(Section-64) <input type="checkbox" name="mor" value="no">
                              </td>
                           </tr>

                           <tr>
                              <td>B)Late Return(Section-65) <input type="checkbox"  name="" value="no"></td>
                           </tr>
                           <tr>
                              <td>C)Amended Return(Section-66) <input type="checkbox" name="" value="no"></td>
                           </tr>
                           <tr>
                              <td>D)Full or Additional or Alternative(Section-67) <input type="checkbox" name="" value="no"></td>
                           </tr>
                        </table>
                     </td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">(3) Any Activities in this Tax Period?<br>[If selected 'No' please fillonly the relevant Part ]</td>
                     <td style="border: 1px solid black;text-align: center;">:</td>
                     <td style="border: 1px solid black;">Yes</td>
                     <td style="border: 1px solid black;"><input type="checkbox"  name="" value="yes"></td>
                     <td style="border: 1px solid black;">No</td>
                     <td style="border: 1px solid black;"><input type="checkbox"  name="" value="no"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">(4) Date of Submision</td>
                     <td style="border: 1px solid black;text-align: center;">:</td>
                     <td colspan="4" style="border: 1px solid black; ">
                        <?php
                           $final=date("d-m-Y",strtotime("+1 month".$date));
                           echo $final;
                           ?>
                     </td>
                  </tr>
               </table>
            </div>
         </div>
      </div>

      <!-- Part-3 start -->

      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td  bgcolor="#7f8fa6"class="thead-light"colspan="7"style="border: 1px solid black;"><b> Part-3: SUPPLY OUTPUT TAX<b></td>
                  </tr>
                  <tr>
                     <td width="23.5%"colspan="2"style="border: 1px solid black;"> Nature of Supply</td>
                     <td  width="1%"style="border: 1px solid black;"> Note</td>
                     <td  width="10%"style="border: 1px solid black;"> Value (a)</td>
                     <td  width="10%"style="border: 1px solid black;"> SD(b)</td>
                     <td  width="10%"style="border: 1px solid black;"> VAT (c)</td>
                     <td  width="10%"style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;"> Zero Rated Goods/Service</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;"> Direct Export</td>
                     <td style="border: 1px solid black;"> 1</td>
                     <td style="border: 1px solid black;"> <?php echo $salesZeroVatDerectAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo  $salesZeroVatDerectSd; ?> </td>
                     <td style="border: 1px solid black;"><?php echo $salesZeroVatDerectVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note1?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Deemed Export</td>
                     <td style="border: 1px solid black;">2</td>
                     <td style="border: 1px solid black;"> <?php echo $salesZeroVatInderectAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo $salesZeroVatInderectSd; ?> </td>
                     <td style="border: 1px solid black;"><?php echo $salesZeroVatInderectVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note2?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Exempted Goods/Service</td>
                     <td style="border: 1px solid black;"> 3</td>
                     <td style="border: 1px solid black;"> <?php echo $get_detactAllAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo $get_detactAllSd; ?></td>
                     <td style="border: 1px solid black;"> <?php echo $get_detactAllVat ; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note3?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Standard Rated Goods/Service</td>
                     <td style="border: 1px solid black;"> 4</td>
                     <td style="border: 1px solid black;"> <?php echo $sales15VatAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo  $sales15VatSd; ?> </td>
                     <td style="border: 1px solid black;"><?php echo $sales15VatVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note4?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Goods Based on MRP</td>
                     <td style="border: 1px solid black;"> 5</td>
                     <td style="border: 1px solid black;"> <?php echo $maxRetailsPriceAmount; ?></td>
                     <td style="border: 1px solid black;"> <?php  echo $maxRetailsPriceSd; ?></td>
                     <td style="border: 1px solid black;"><?php echo $maxRetailsPriceVat; ?> </td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note5?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Goods/Service Based on Specific VAT</td>
                     <td style="border: 1px solid black;">6</td>
                     <td style="border: 1px solid black;"> <?php echo $speFixVaAmount; ?></td>
                     <td style="border: 1px solid black;"> <?php echo $speFixVatSd; ?></td>
                     <td style="border: 1px solid black;"><?php echo $speFixVatVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note6?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Goods/Service Other Than Standard Rate</td>
                     <td style="border: 1px solid black;"> 7</td>
                     <td style="border: 1px solid black;"> <?php echo $salesVatOtherAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo  $salesVatOtherSd; ?></td>
                     <td style="border: 1px solid black;"><?php echo $salesVatOtherVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note7?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Retail/Wholesale/Trade Based Supply</td>
                     <td style="border: 1px solid black;"> 8</td>
                     <td style="border: 1px solid black;"> <?php echo $salesVatRetailAmount; ?></td>
                     <td style="border: 1px solid black;"><?php echo  $salesVatRetailSd; ?></td>
                     <td style="border: 1px solid black;"><?php echo $salesVatRetailVat; ?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note8?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <td colspan="2" style="border: 1px solid black;">Total Sales Value & Total Payble Taxes</td>
                  <td style="border: 1px solid black;">9</td>
                  <td style="border: 1px solid black;"> <?php echo $a_9;?></td>
                  <td style="border: 1px solid black;"> <?php echo $b_9;?></td>
                  <td style="border: 1px solid black;"> <?php echo $c_9;?></td>
                  <td style="border: 1px solid black;"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
        <!-- Part-3 END -->

        <!-- Part-4 start -->
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="6"style="border: 1px solid black;"><b>Part-4: Purchase - INPUT TAX <b></td>
                  </tr>
                  <tr>
                     <td width="35%"colspan="2" style="border: 1px solid black;"> Nature of Purchase</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td  width="23%"style="border: 1px solid black;">Value(a)</td>
                     <td  width="23%"style="border: 1px solid black;">VAT (b)</td>
                     <td  width=""style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;">Zero Rated Goods/Service</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Local Purchase</td>
                     <td style="border: 1px solid black;">10</td>
                     <td style="border: 1px solid black;"><?php echo $purVatZeroLAmount;?> </td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;">
                        <a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note10?month=<?php echo $date;?>">Sub-form</a>
                     </td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Import</td>
                     <td style="border: 1px solid black;">11</td>
                     <td style="border: 1px solid black;"><?php echo $purVatZeroFAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note11?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;">Exempted Goods/Service</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;"> Local Purchase</td>
                     <td style="border: 1px solid black;">12</td>
                     <td style="border: 1px solid black;"><?php echo $purVatZeroDedFAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note12?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Import</td>
                     <td style="border: 1px solid black;">13</td>
                     <td style="border: 1px solid black;"><?php echo $purchaseZeroVatDerectallDedFAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note13?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;">Standard Rated Goods/Service</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Local Purchase</td>
                     <td style="border: 1px solid black;">14</td>
                     <td style="border: 1px solid black;"><?php echo $data_purchaseRularLAmount;?></td>
                     <td style="border: 1px solid black;"><?php echo $data_purchaseRularLVat;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank" href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note14?month=<?php echo $date;?>" >Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;"> Import</td>
                     <td style="border: 1px solid black;">15</td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularFAmount;?></td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularFVat;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note15?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;">Goods/Service Other Than Standard Rate </td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Local Purchase</td>
                     <td style="border: 1px solid black;">16</td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularExIdalLAmount;?></td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularExIdalLVat;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note16?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;"> Import</td>
                     <td style="border: 1px solid black;">17</td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularExIdalFAmount;?></td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularExIdalFVat;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note17?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Goods/Service Based on Specific Vat</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Local Purchase</td>
                     <td style="border: 1px solid black;">18</td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularfiexedAmount;?></td>
                     <td style="border: 1px solid black;"><?php echo $purchaseRularfiexedVat;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note18?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td rowspan="2"style="border: 1px solid black;">Goods/Service Not Admissible For Credit(Local Purchase)</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;"> From TurnoverTax Units</td>
                     <td style="border: 1px solid black;">19</td>
                     <td style="border: 1px solid black;"><?php echo $trunoverAllAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note19?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">From Unregistered Entities</td>
                     <td style="border: 1px solid black;">20</td>
                     <td style="border: 1px solid black;"><?php echo $unigisterAllAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note20?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td rowspan="2" style="border: 1px solid black; ">Goods/Service Not Admissible For  <br>Credit(Taxpayers Who Sell only Exempted/Specific <br> VAT And Goods/Service Other Than<br> Standard Rate/Credits Not Taken Within Stipulated time )</td>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Local Purchase</td>
                     <td style="border: 1px solid black;">21</td>
                     <td style="border: 1px solid black;"><?php echo $nonrebatableLAllAmount+$fvalue21;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note21?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Import</td>
                     <td style="border: 1px solid black;">22</td>
                     <td style="border: 1px solid black;"><?php echo $nonrebatableFAllAmount;?></td>
                     <td style="border: 1px solid black;"></td>
                     <td style="border: 1px solid black;">
                        <a class="btn btn-info"target="_blank" href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note22?month=<?php echo $date;?>">Sub-form</a>
                     </td>
                  </tr>
                  <tr>
                     <td colspan="2" style="border: 1px solid black;">Total Input Tax Credit</td>
                     <td style="border: 1px solid black;">23</td>
                     <td style="border: 1px solid black;"><?php echo $a_23;?></td>
                     <td style="border: 1px solid black;"><?php echo $b_23;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
        <!-- Part-4 END -->

        <!-- Part-5 start -->
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="4"style="border: 1px solid black;"><b>Part-5:INCREASING ADJUSTMENT (VAT)<b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;"> Adjustment Details</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td  width="46%"style="border: 1px solid black;"> Vat Amount</td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Due to VAT Deducted at Source by the Supply Receiver</td>
                     <td style="border: 1px solid black;"> 24</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note24,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note24?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Payment Not Made Through Banking Chanel</td>
                     <td style="border: 1px solid black;"> 25</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note25,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Issues of Debit Note</td>
                     <td style="border: 1px solid black;"> 26</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note26,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note26?month=<?php echo $date;?>">Table</a></td>
                  </tr>
                  <tr>
                     <!-- note-27 -->
                     <td style="border: 1px solid black;">Any Other Adjustment(please specify below)</td>
                     <td style="border: 1px solid black;"> 27</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note27, 2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note27?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php
                     ?>                        
                  <tr>
                     <td style="border: 1px solid black;">Total Increasing Adjustment</td>
                     <td style="border: 1px solid black;"> 28</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note28, 2);?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
        <!-- Part-5 END -->

        <!-- Part-6 start -->
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="4"style="border: 1px solid black;"><b>Part-6:DECREASING ADJUSTMENTS(VAT)<b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;">Adjustment Details</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td width="46%"style="border: 1px solid black;"> Vat Amount</td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Due To VAT Deducted at source from the supplies delivered</td>
                     <td style="border: 1px solid black;"> 29</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note29,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note29?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Advance Tax Paid At Import Stage </td>
                     <td style="border: 1px solid black;"> 30</td>
                     <td style="border: 1px solid black;"><?php  echo $note30;?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note30?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Issuance of credit note</td>
                     <td style="border: 1px solid black;">31</td>
                     <td style="border: 1px solid black;"><?php  echo number_format($note31,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note31?month=<?php echo $date;?>">Table</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Any Other Adjustment(please specify below) <br>
                        Due to Export Reabate Not Taken
                     </td>
                     <!-- note-32 -->
                     <td style="border: 1px solid black;">32 </td>
                     <td style="border: 1px solid black;"><?php echo number_format($note32,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note32?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Total Decreasing Adjustment</td>
                     <td style="border: 1px solid black;">33</td>
                     <td style="border: 1px solid black;"><?php echo $note33;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="4"style="border: 1px solid black;"><b>Part-7: NET TAX CALCULATION<b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;"> Items</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td width="46%"style="border: 1px solid black;"> Amount</td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net Payble VAT for the TAX Period(section-45)[9c-23b+28-33]</td>
                     <td style="border: 1px solid black;">34</td>
                     <td style="border: 1px solid black;"><?php echo $note34;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net Payble VAT for the TAX Period After Adjustment With Closing Balance of Form 18.6[34-(52+56)]</td>
                     <td style="border: 1px solid black;"> 35</td>
                     <td style="border: 1px solid black;"><?php  echo $note35;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net Payble Spplementary Duty for the TAX Period(Before Adjustment With Clossing Balance[(9b+38)-(39+40)])</td>
                     <td style="border: 1px solid black;">36</td>
                     <td style="border: 1px solid black;"><?php  echo $note36;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net Payble Spplementary Duty for the TAX Period After Adjusted With Closing Balance and Balance of Form 18.6[36-(53+57)] </td>
                     <td style="border: 1px solid black;">37</td>
                     <td style="border: 1px solid black;"><?php $note37= ($note36) - ( $note53 +  $note56); echo $note37;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Supplementary Duty Against Debit Note</td>
                     <td style="border: 1px solid black;">38</td>
                     <td style="border: 1px solid black;"><?php  echo number_format($note38,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note38?month=<?php echo $date;?>">Table</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Supplementary Duty Against Credit Note</td>
                     <td style="border: 1px solid black;">39</td>
                     <td style="border: 1px solid black;"><?php  echo number_format($note39,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note39?month=<?php echo $date;?>">Table</a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Supplementary Duty Paid On Inputs Against Exports</td>
                     <td style="border: 1px solid black;">40</td>
                     <td style="border: 1px solid black;"><?php  //echo number_format($note40,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note40?month=<?php echo $date;?>">Table</a></td>
                  </tr>
                  <?php 
                     $vat_interest=0;
                     foreach($vatinterest as $value){
                         $vat_interest += $value->pay_amount;  
                     }
                     $note41 =$vat_interest;
                     ?>                         
                  <tr>
                     <td style="border: 1px solid black;">Interest on Overdue VAT(Based on note 35)</td>
                     <td style="border: 1px solid black;">41</td>
                     <td style="border: 1px solid black;"><?php  echo number_format($note41,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php 
                     $sd_interest=0;
                     foreach($sdinterest as $value){
                         $sd_interest += $value->pay_amount;  
                     }
                     $note42 =$sd_interest;
                     ?>                         
                  <tr>
                     <td style="border: 1px solid black;">Interest on Overdue SD(Based on note 37)</td>
                     <td style="border: 1px solid black;">42</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note42,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php 
                     $non_submission=0;
                     foreach($nonsubmissionPenalty as $value){
                         $non_submission += $value->pay_amount;  
                     }
                     $note43 =$non_submission;
                     ?>                         
                  <tr>                           
                  <tr>
                     <td style="border: 1px solid black;">Fine/Penulty for Non -Submission of Return </td>
                     <td style="border: 1px solid black;">43</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note43,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php 
                     $other_penalty=0;
                     foreach($otherPenalty as $value){
                         $other_penalty += $value->pay_amount;  
                     }
                     $note44 =$other_penalty; 
                     ?>                         
                  <tr>                          
                  <tr>
                     <td style="border: 1px solid black;">Other Fine/Penulty/Interest</td>
                     <td style="border: 1px solid black;">44</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note44,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php                        
                     $exisepayble=0;
                         foreach($paybleExise as $value){
                             $exisepayble += $value->pay_amount;;  
                     }
                     $note45=$exisepayble;
                     ?>                        
                  <tr>
                     <td style="border: 1px solid black;">Payble Exise Duty</td>
                     <td style="border: 1px solid black;">45</td>
                     <td style="border: 1px solid black;"><?php  echo number_format($note45,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php                        
                     $developmentpayble=0;
                          foreach($paybleDevelopment as $value){
                              $developmentpayble += $value->pay_amount;;  
                      }
                      $note46=$developmentpayble;
                      ?>                             
                  <tr>
                     <td style="border: 1px solid black;">Payble Development Surcharge</td>
                     <td style="border: 1px solid black;">46</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note46,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php                        
                     $ictpayble=0;
                         foreach($paybleIct as $value){
                             $ictpayble += $value->pay_amount;;  
                     }
                     $note47=$ictpayble;
                     ?>                               
                  <tr>
                     <td style="border: 1px solid black;">Payble ICT Development Surcharge</td>
                     <td style="border: 1px solid black;">47</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note47,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php                        
                     $healthpayble=0;
                         foreach($paybleHealth as $value){
                             $healthpayble += $value->pay_amount;;  
                     }
                     $note48=$healthpayble;
                     ?>                                
                  <tr>
                     <td style="border: 1px solid black;">Payble Health Care Surcharge</td>
                     <td style="border: 1px solid black;">48</td>
                     <td style="border: 1px solid black;"><?php echo number_format($note48,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <?php                        
                     $environmentalpayble=0;
                         foreach($paybleEnvironment as $value){
                             $environmentalpayble += $value->pay_amount;;  
                     }
                     $note49=$environmentalpayble;
                     ?>                               
                  <tr>
                     <td style="border: 1px solid black;">Payble Environmental Protection Surcharge</td>
                     <td style="border: 1px solid black;">49</td>
                     <td style="border: 1px solid black;"><?php echo number_format( $note49,2);?></td>
                     <td style="border: 1px solid black;"><a href="#"></a></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net payble VAT for treasury deposit[35+41+43+44]</td>
                     <td style="border: 1px solid black;">50</td>
                     <td style="border: 1px solid black;"><?php $note50=$note35+$note41+$note43+$note44; echo $note50;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Net payble SD for treasury deposit[37+42]</td>
                     <td style="border: 1px solid black;">51</td>
                     <td style="border: 1px solid black;"><?php $note51 = $note37+$note42; echo $note51;?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Closing Balance of Last TAX Period(VAT)</td>
                     <td style="border: 1px solid black;">52</td>
                     <td style="border: 1px solid black;"><?php echo $note52; //$note52= $opening_balance_91->opening_vat; ?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Closing Balance of Last TAX Period(SD)</td>
                     <td style="border: 1px solid black;">53</td>
                     <td style="border: 1px solid black;"><?php  echo $note53;//$$note53= $opening_balance_91->opening_sd; ?></td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="3"style="border: 1px solid black;"><b>Part-8: Adjustment for old account current balance <b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;"> Items</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td style="border: 1px solid black;"> Amount</td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Remaining Balance(VAT) from Mushak-18.6[Rule-118(5)]</td>
                     <td style="border: 1px solid black;">54</td>
                     <td style="border: 1px solid black;"><?php echo $note54;?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Remaining Balance(SD) from Mushak-18.6[Rule-118(5)]</td>
                     <td style="border: 1px solid black;">55</td>
                     <td style="border: 1px solid black;"><?php echo $note55;?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Decreasing Adjustment For Note 54(up to 10% of Note-34)</td>
                     <td style="border: 1px solid black;">56</td>
                     <td style="border: 1px solid black;"><?php  echo $note56;?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Decreasing Adjustment For Note 55(up to 10% of Note-36)</td>
                     <td style="border: 1px solid black;">57</td>
                     <td style="border: 1px solid black;"><?php echo $note57;?></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="5"style="border: 1px solid black;"><b>Part-9: ACCOUNTS CODE WISE PAYMENT SCHEDULE (TREASURY DEPOSIT) <b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black; "> Items</td>
                     <td width="1%" style="border: 1px solid black;">Note</td>
                     <td width="23%"style="border: 1px solid black;  ">Account Code</td>
                     <td width="23%"style="border: 1px solid black;">Amount</td>
                     <td style="border: 1px solid black;"></td>
                  </tr>
                  <?php                        
                     $deposite_vat=0;
                     if(!empty($vatdeposite)) {
                         foreach($vatdeposite as $value){
                             $deposite_vat += $value->t_amount;  
                     }
                     }
                     $note58=$deposite_vat;
                     ?>                     
                  <tr>
                     <td style="border: 1px solid black;">VAT Deposit for the Current Tax Period</td>
                     <td style="border: 1px solid black;">58</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($vatdeposite)) {echo $vatdeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format( $note58,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note58?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $deposite_sd=0;
                     if(!empty($sddeposite)) {
                         foreach($sddeposite as $value){
                             $deposite_sd += $value->t_amount;  
                     }
                     }
                     $note59=$deposite_sd;
                     ?>                            
                  <tr>
                     <td style="border: 1px solid black;">SD Deposit for the Current Tax Period</td>
                     <td style="border: 1px solid black;">59</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($sddeposite )) {echo $sddeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note59,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note59?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $exise=0;
                     if(!empty($exisedeposite)){
                         foreach($exisedeposite as $value){
                             $exise += $value->t_amount;  
                     }
                     }
                     $note60=$exise;
                     ?>                            
                  <tr>
                     <td style="border: 1px solid black;"> Exise Duty</td>
                     <td style="border: 1px solid black;">60</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($exisedeposite)) {echo $exisedeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note60,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note60?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $development=0;
                     if(!empty($developmentdeposite)){
                         foreach($developmentdeposite as $value){
                             $development += $value->t_amount;  
                     }
                     }
                     $note61=$development;
                     ?>                            
                  <tr>
                     <td style="border: 1px solid black;"> Developement Surcharge</td>
                     <td style="border: 1px solid black;">61</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($developmentdeposite)) {echo $developmentdeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note61,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note61?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $ict=0;
                     if(!empty($ictdeposite)){
                         foreach($ictdeposite as $value){
                             $ict += $value->t_amount;  
                     }
                     }
                     $note62=$ict;
                     ?>                            
                  <tr>
                     <td style="border: 1px solid black;"> ICT Developement Surcharge </td>
                     <td style="border: 1px solid black;">62</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($ictdeposite)) {echo $ictdeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note62,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note62?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $health=0;
                     if(!empty($healthdeposite)){
                         foreach($healthdeposite as $value){
                             $health += $value->t_amount;  
                     }
                     }
                     $note63=$health;
                     ?>                              
                  <tr>
                     <td style="border: 1px solid black;"> Health Care Surcharge </td>
                     <td style="border: 1px solid black;">63</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($healthdeposite)) {echo $healthdeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note63,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note63?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
                  <?php                        
                     $environmental=0;
                     if(!empty($environmentaldeposite)){
                         foreach($environmentaldeposite as $value){
                             $environmental += $value->t_amount;  
                     }
                     }
                     $note63=$environmental;
                     ?>                              
                  <tr>
                     <td style="border: 1px solid black;">Environmental Protection Surcharge</td>
                     <td style="border: 1px solid black;">64</td>
                     <td style="border: 1px solid black;"><?php  if(!empty($environmentaldeposite)) {echo $environmentaldeposite[0]->t_account_code;}?></td>
                     <td style="border: 1px solid black;"><?php echo number_format($note63,2);?></td>
                     <td style="border: 1px solid black;"><a class="btn btn-info"target="_blank"href="<?php echo base_url();?>ProductionReport/Production_Mushak_91/note64?month=<?php echo $date;?>">Sub-form</a></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="3"style="border: 1px solid black;"><b>Part-10: CLOSING BALANCE <b></td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;  "> ITEMS</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td style="border: 1px solid black;  ">Amount</td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Clossing Balance(VAT)[58-(50+67)+The Refund Amount not Approved]</td>
                     <td style="border: 1px solid black;">65</td>
                     <td style="border: 1px solid black;"><?php   $note65=($note58-$note50); echo $note65;?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;"> Clossing Balance(SD)[59-(51+68)+The Refund Amount not Approved]</td>
                     <td style="border: 1px solid black;"> 66</td>
                     <td style="border: 1px solid black;"> <?php  $note66=($note59-$note51);  echo $note66;?></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="4"style="border: 1px solid black;"><b>Part-11: REFUND<b></td>
                  </tr>
                  <tr>
                     <td width="35%" rowspan="3"style="border: 1px solid black;  ">I am Intersted to get refund of my Closing Balance</td>
                     <td style="border: 1px solid black;  "> Items</td>
                     <td width="1%" style="border: 1px solid black;"> Note</td>
                     <td style="border: 1px solid black;  ">YES <input type="radio"class="refund" id="refundyes" name="refund" value="yes" checked>/NO <input id="refundno"name="refund"class="refund" type="radio"value="no" ></td>
                  </tr>
                  <?php                        
                     $requestrefundvat=0;
                         foreach($requestrefundVat as $value){
                             $requestrefundvat += $value->t_amount;  
                     }
                     $note67=$requestrefundvat;
                     ?>                         
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Request Amount For Refund(VAT)</td>
                     <td style="border: 1px solid black;">67</td>
                     <!-- <td style="border: 1px solid black;"><?php //echo $note67;?></td> -->
                     <td style="border: 1px solid black;"><input type="number" id="note67" name="note67"></td>
                  </tr>
                  <?php                        
                     $requestrefundsd=0;
                         foreach($requestrefundSd as $value){
                             $requestrefundsd += $value->t_amount;  
                     }
                     $note68=$requestrefundsd;
                     ?>                         
                  <tr>
                     <td bgcolor="#dfe6e9"style="border: 1px solid black;">Request Amount For Refund(SD)</td>
                     <td style="border: 1px solid black;">68</td>
                     <!-- <td style="border: 1px solid black;"><?php //echo $note68;?></td> -->
                     <td style="border: 1px solid black;"><input type="number" id="note68" name="note68"></td>
                  </tr>
               </table>
            </div>
         </div>
      </div>
      <div class="container-fluid">
         <div class="row">
            <div class="col-sm mt-3 mb-3">
               <table class="table table-bordered">
                  <tr>
                     <td bgcolor="#7f8fa6"colspan="2"style="border: 1px solid black;"><b>Part-12: DECLARATION<b> </td>
                  </tr>
                  <tr>
                     <td colspan="2"style="border: 1px solid black;">I hereby declare that all information provided in this Return Form are complete,
                        true & accurate. In case of any untrue/incomplete statement,
                        I may be subjected to panel action under The Value Added Tax and Supplementary Duty Act,
                        2012 or any other applicable Act preventing at present.
                     </td>
                  </tr>
                  <tr>
                     <td width="35%" style="border: 1px solid black;">Name : </td>
                     <td colspan="2"style="border: 1px solid black; "><?php echo $this->session->userdata('username'); ?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Designation :</td>
                     <td style="border: 1px solid black; "><?php echo $this->session->userdata('designation'); ?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Mobile no :</td>
                     <td style="border: 1px solid black; "><?php echo $this->session->userdata('phone'); ?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">National ID/Passport Number : </td>
                     <td style="border: 1px solid black; "><?php echo $this->session->userdata('nid'); ?></td>
                  </tr>
                  <tr>
                     <td style="border: 1px solid black;">Email : </td>
                     <td style="border: 1px solid black; "><?php echo $this->session->userdata('email'); ?></td>
                  </tr>
                  <tr>
                     <td  style="border: 1px solid black;">Signature[Not required for electronic submission]</td>
                     <td style="border: 1px solid black; "></td>
                  </tr>
               </table>

               <form action="<?php echo base_url('ProductionReport/Production_Mushak_91/musok91save'); ?>" method="POST">
                  <input type="hidden" value="<?php echo $note65;?>" name="closingvat">
                  <input type="hidden" value="<?php echo $note66;?>" name="closingsd">
                  <input type="text" value="<?php echo $date;?>" name="date">
                  <input type="submit" value="Submit closing">
               </form>
            
            </div>
         </div>
      </div>
      <!-- Optional JavaScript -->
      <!-- jQuery first, then Popper.js, then Bootstrap JS -->
      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
      <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script>
      <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js" integrity="sha384-B4gt1jrGC7Jh4AgTPSdUtOBvfO8shuf57BaghqFfPlYxofvL8/KUEfYiJOMMV+rV" crossorigin="anonymous"></script>
      <script>
         $(document).ready(function(){
             $('.refund').change(function(){
             var value = $(this).val();
             if(value=='no'){
                
                 $('#note67').attr('disabled','disabled');
                 $('#note68').attr('disabled','disabled');
             }
             else{
                 $('#note67').removeAttr('disabled');
                 $('#note68').removeAttr('disabled');
             }
             });
         });
         
         
      </script>
   </body>
</html>