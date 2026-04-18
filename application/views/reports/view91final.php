<!-- part 1 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// echo $final_date;
// exit();
// get part 1 data 
$company_json = $this->Report_model->getPart($final_date,1);
$company = json_decode($company_json->data);
?>
<!-- part 1 end-->

<!-- part 2 -->
<?php
// $date_array = explode("-", $date);
// $final_date = $date_array['1']."-".$date_array['0'];
// // get part 1 data 
// $company_json = $this->Report_model->getPart($final_date,2);
// $company = json_decode($company_json->data);
?>
<!-- part 2 end -->
<!-- part 3 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 2 data 
$sales_json = $this->Report_model->getPart($final_date,3);
$sales = json_decode($sales_json->data);
// echo "<pre>";
// var_dump($sales);
// esit();
// echo "</pre>";


?>

<!-- part 4 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 

$purchase_json = $this->Report_model->getPart($final_date,4);
$purchase = json_decode($purchase_json->data);
// echo "<pre>";
// var_dump($purchase);
// echo "</pre>";

?>
<!-- part 5 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$increase_json = $this->Report_model->getPart($final_date,5);
$increase = json_decode($increase_json->data);
// echo "<pre>";
// var_dump($increase);
// echo "</pre>";

?>

<!-- part 6 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$decrease_json = $this->Report_model->getPart($final_date,6);
$decrease = json_decode($decrease_json->data);

// echo "<pre>";
// var_dump($decrease);
// echo "</pre>";
?>
<!-- part 7 -->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$nettax_json = $this->Report_model->getPart($final_date,7);
$nettax = json_decode($nettax_json->data);

// echo "<pre>";
// var_dump($nettax);
// echo "</pre>";
?>
<!-- part 8-->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$adjustmentold_json = $this->Report_model->getPart($final_date,8);
$adjustmentold = json_decode($adjustmentold_json->data);

// echo "<pre>";
// var_dump($adjustmentold);
// echo "</pre>";
?>
<!-- part 9-->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$accountpay_json = $this->Report_model->getPart($final_date,9);
$accountpay = json_decode($accountpay_json->data);

// echo "<pre>";
// var_dump($accountpay);
// echo "</pre>";
?>
<!-- part 10-->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$closing_json = $this->Report_model->getPart($final_date,10);
$closing = json_decode($closing_json->data);

// echo "<pre>";
// var_dump($closing);
// echo "</pre>";
?>
<!-- part 11-->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$refund_json = $this->Report_model->getPart($final_date,11);
$refund = json_decode($refund_json->data);

// echo "<pre>";
// var_dump($refund);
// echo "</pre>";
?>
<!-- part 12-->
<?php
//$date = trim($this->input->get('month'));
$date_array = explode("-", $date);
$final_date = $date_array['1']."-".$date_array['0'];
// get part 4 data 
$declaration_json = $this->Report_model->getPart($final_date,12);
$declaration = json_decode($declaration_json->data);

// echo "<pre>";
// var_dump($declaration);
// echo "</pre>";
?>
<!-- part 3 end -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>মূসক - ৯.১ </title>
</head>
<body>
<br>
        <div>
            <div>
                <h3 style="text-align:right;margin-right:10px">Mushak-9.1</h3>
                <p style="text-align:center">GOVERNMENT OF THE PEOPLE,S REPUBLIC BANGLADESH</p>
                <p style="text-align:center">NATIONAL BOARD OF REVENUE</p>
                <p style="text-align:center">DHAKA</p>
                <br>
                <p style="text-align:center">VALUE ADDED TAX RETURN FORM</p>
                <p style="text-align:center">[See rule 47(1)]</p>
                <p style="text-align:center">[Please read the instructions before filling up this form]</p>
                <div>
                <!-- start part 1 -->
                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="3"style="border: 1px solid black; text-align:center;">Part-1:TAXPAYER'S INFORMATION</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(1) BIN</td>
                            <td style="border: 1px solid black; text-align: center;">:</td>
                            <td style="border: 1px solid black;"><?php echo $company->tin; ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(2) Name of taxpayer</td>
                            <td style="border: 1px solid black; text-align: center;">:</td>
                            <td style="border: 1px solid black;"><?php echo $company->company_name; ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(3) Address of taxpayer</td>
                            <td style="border: 1px solid black; text-align: center;">:</td>
                            <td style="border: 1px solid black;"><?php echo $company->address; ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(4) Type of Ownership</td>
                            <td style="border: 1px solid black; text-align: center;">:</td>
                            <td style="border: 1px solid black;"><?php echo $company->business_nature; ?></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(5) Economic Activity</td>
                            <td style="border: 1px solid black; text-align: center;">:</td>
                            <td style="border: 1px solid black;"><?php echo $company->business_economics; ?></td>
                        </tr>
                    </table>
                    <br>
                    <br>
                    <br>
                    
                    <!-- end part 1 -->



                    <!--start part 2 -->
                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="6"style="border: 1px solid black; text-align:center;">PART-2:RETURN SUBMISSION DATA</td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(1)Tax Period	</td>
                            <td style="border: 1px solid black;text-align: center;">:</td>
                            <td colspan="12" style="border: 1px solid black;"></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(2) Type Of Return <br>[Please select your desired option]	</td>
                            <td style="border: 1px solid black;text-align: center;">:</td>
                            <td colspan="4" style="border: 1px solid black;">
                            <table width="100%"  ">
                                <tr>
                                    <td style="text-align: left;>A)Main/Original Return(Section-64) <input type="checkbox"value="no"></td>
                                    
                                </tr>
                                <tr>
                                    <td>A)Main/Original Return(Section-64) <input type="checkbox"value="no"></td>
                                    
                                </tr>
                                <tr>
                                    <td>B)Late Return(Section-65) <input type="checkbox"value="no"></td>
                                    
                                </tr>
                                <tr>
                                    <td>C)Amended Return(Section-66) <input type="checkbox"value="no"></td>
                                    
                                </tr>
                                <tr>
                                    <td>D)Full or Additional or Alternative(Section-67) <input type="checkbox"value="no"></td>
                                    
                                </tr>

                            </table>
                            
                            </td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(3) Any Activities in this Tax Period?<br>[If selected 'No' please fillonly the relevant Part ]</td>
                            <td style="border: 1px solid black;text-align: center;">:</td>
                            
                            <td style="border: 1px solid black;">Yes</td>
                            <td style="border: 1px solid black;"><input type="checkbox"value="yes"></td>
                            <td style="border: 1px solid black;">No</td>
                            <td style="border: 1px solid black;"><input type="checkbox"value="no"></td>
                                    
                                
                            
                            
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">(4) Date of Submision</td>
                            <td style="border: 1px solid black;text-align: center;">:</td>
                            
                            <td colspan="4" style="border: 1px solid black; "><?php echo date("m.d.Y");?></td>
                        </tr>
                    </table>
                    <br>
                    <br>
                    <br>

                    <!--end part 2 end -->

                    <!-- অংশ-৩: সরবরাহ প্রদান - প্রদেয় কর -->
<!--Part 3 start -->

<!--Part 3 end -->


                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    
                        <tr>
                            <td colspan="7"style="border: 1px solid black;"> Part-3: SUPPLY OUTPUT TAX</td>
                            
                        </tr>
                        <tr>
                            <td width="35%"colspan="2"style="border: 1px solid black;"> Nature of Supply</td>
                            <td  width="5%"style="border: 1px solid black;"> Note</td>
                            <td  width="10%"style="border: 1px solid black;"> Value (a)</td>
                            <td  width="10%"style="border: 1px solid black;"> SD(b)</td>
                            <td  width="10%"style="border: 1px solid black;"> VAT (c)</td>
                            <td  width="10%"style="border: 1px solid black;"></td>
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;"> Zero Rated Goods/Service</td>
                            <td style="border: 1px solid black;"> Direct Export</td>
                            <td style="border: 1px solid black;"> 1</td>
                            <td style="border: 1px solid black;"> <?php echo  $sales->note1->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo  $sales->note1->sd ?> </td>
                            <td style="border: 1px solid black;"><?php  echo  $sales->note1->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=1&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        
                        <tr>
                            <td style="border: 1px solid black;">Deemed Export</td>
                            <td style="border: 1px solid black;">2</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note2->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note2->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note2->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=2&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Exempted Goods/Service</td>
                            <td style="border: 1px solid black;"> 3</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note3->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note3->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note3->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=3&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Standard Rated Goods/Service</td>
                            <td style="border: 1px solid black;"> 4</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note4->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note4->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note4->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=4&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Goods Based on MRP</td>
                            <td style="border: 1px solid black;"> 5</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note5->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note5->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note5->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=5&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Goods/Service Based on Specific VAT</td>
                            <td style="border: 1px solid black;">6</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note6->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note6->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note6->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=6&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Goods/Service Other Than Standard Rate</td>
                            <td style="border: 1px solid black;"> 7</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->note7->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note7->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->note7->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=7&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        
                        <tr>
                            <td colspan="2" style="border: 1px solid black;">Retail/Wholesale/Trade Based Supply</td>
                            <td style="border: 1px solid black;"> 8</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=8&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>

                        


                        
                            <td colspan="2" style="border: 1px solid black;">Total Sales Value & Total Payble Taxes</td>
                            <td style="border: 1px solid black;">9</td>
                            <td style="border: 1px solid black;"> <?php echo $sales->totalsales->value; ?></td>
                            <td style="border: 1px solid black;"><?php  echo $sales->totalsales->sd; ?> </td>
                            <td style="border: 1px solid black;"><?php  echo $sales->totalsales->vat; ?></td>
                            <td style="border: 1px solid black;"></td>
                        </tr>
                    </table>
                    
                    <br>
                    <br>
                    <br>
                   
                     <!-- PART-4 -->
                     <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="6"style="border: 1px solid black;">Part-4: Purchase - INPUT TAX </td>
                            
                        </tr>
                        <tr>
                            <td width="20%" colspan="2"style="border: 1px solid black;"> Nature of Purchase</td>
                            <td width="5%" style="border: 1px solid black;"> Note</td>
                            <td width="15%" style="border: 1px solid black;"> Value(a)</td>
                            <td width="15%" style="border: 1px solid black;"> VAT (b)</td>
                            <td width="15%" style="border: 1px solid black;"> sub-form</td>
                            
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;">Zero Rated Goods/Service</td>
                            <td style="border: 1px solid black;"> Local Purchase</td>
                            <td style="border: 1px solid black;"> 10</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note10->value; ?></td>
                            <td style="border: 1px solid black;"><?php //echo $purchase->note10->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=10&month=<?php echo $date;?>">Sub-form</a></td>
                            
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">Import</td>
                            <td style="border: 1px solid black;"> 11</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note11->value; ?></td>
                            <td style="border: 1px solid black;"><?php //echo $purchase->note11->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=11&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;">Exempted Goods/Service</td>
                            <td style="border: 1px solid black;"> Local Purchase</td>
                            <td style="border: 1px solid black;"> 12</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note12->value; ?></td>
                            <td style="border: 1px solid black;"><?php //echo $purchase->note12->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=12&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;"> Import</td>
                            <td style="border: 1px solid black;"> 13</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note13->value; ?></td>
                            <td style="border: 1px solid black;"><?php //echo $purchase->note13->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=13&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;">Standard Rated Goods/Service</td>
                            <td style="border: 1px solid black;">Local Purchase</td>
                            <td style="border: 1px solid black;"> 14</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note14->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->note14->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank" href="<?php echo base_url();?>report/viewnote?note=14&month=<?php echo $date;?>" >Sub-form</a></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;"> Import</td>
                            <td style="border: 1px solid black;"> 15</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note15->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->note15->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=15&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;">Goods/Service Other Than Standard Rate </td>
                            <td style="border: 1px solid black;">Local Purchase</td>
                            <td style="border: 1px solid black;"> 16</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note16->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->note16->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=16&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;"> Import</td>
                            <td style="border: 1px solid black;"> 17</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note17->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->note17->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=17&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">Goods/Service Based on Specific Vat</td>
                            <td style="border: 1px solid black;">Local Purchase</td>
                            <td style="border: 1px solid black;"> 18</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note18->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->note18->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=18&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td rowspan="2"style="border: 1px solid black;">Goods/Service Not Admissible For Credit(Local Purchase)</td>
                            <td style="border: 1px solid black;"> From TurnoverTax Units</td>
                            <td style="border: 1px solid black;"> 19</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note19->value; ?></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=19&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>
                        <tr>
                            <td style="border: 1px solid black;">From Unregistered Entities</td>
                            <td style="border: 1px solid black;"> 20</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note20->value; ?></td>
                            <td style="border: 1px solid black;"><?php //echo $purchase->note20->vat; ?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=20&month=<?php echo $date;?>">Sub-form</a></td>

                        </tr>
                        <tr>
                            <td rowspan="2" style="border: 1px solid black; width:50%;">Goods/Service Not Admissible For  <br>Credit(Taxpayers Who Sell only Exempted/Specific <br> VAT And Goods/Service Other Than<br> Standard Rate/Credits Not Taken Within Stipulated time )</td>
                            <td style="border: 1px solid black;">Local Purchase</td>
                            <td style="border: 1px solid black;"> 21</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note21->value; ?></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=21&month=<?php echo $date;?>">Sub-form</a></td>
                            
                        </tr>                        
                        <tr>
                            <td style="border: 1px solid black;"> Import</td>
                            <td style="border: 1px solid black;"> 22</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->note22->value; ?></td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=22&month=<?php echo $date;?>">Sub-form</a></td>
                            
                        </tr>
                        <tr>
                        
                            <td colspan="2" style="border: 1px solid black; width:50%;">Total Input Tax Credit</td>
                           
                            <td style="border: 1px solid black;"> 23</td>
                            <td style="border: 1px solid black;"> <?php echo $purchase->totalpurchase->value; ?></td>
                            <td style="border: 1px solid black;"><?php echo $purchase->totalpurchase->vat; ?></td>
                            <td style="border: 1px solid black;"></td>
                            
                        </tr>
                    </table> 
                    <br>
                    <br>
                    <br>
                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="4"style="border: 1px solid black;">Part-5:INCREASING ADJUSTMENT (VAT)</td>
                            
                        </tr>                         
                        <tr>
                            <td style="border: 1px solid black;"> Adjustment Details</td>
                            <td style="border: 1px solid black;"> Note</td>
                            <td style="border: 1px solid black;"> Vat Amount</td>
                            <td style="border: 1px solid black;"></td>
                            
                        </tr>                          
                        <tr>
                        
                            <td style="border: 1px solid black;"> Due to VAT Deducted at Source by the Supply Receiver</td>
                            <td style="border: 1px solid black;"> 24</td>
                            <td style="border: 1px solid black;"><?php echo $increase->note24->vat ;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=24&month=<?php echo $date;?>">Sub-form</a></td>
                            
                        </tr> 
                                               
                        <tr>
                            <td style="border: 1px solid black;"> Payment Not Made Through Banking Chanel</td>
                            <td style="border: 1px solid black;"> 25</td>
                            <td style="border: 1px solid black;"><?php echo $increase->note25->vat;?></td>
                            <td style="border: 1px solid black;"></td>

                            
                        </tr> 
                                                
                        <tr>
                            <td style="border: 1px solid black;"> Issues of Debit Note</td>
                            <td style="border: 1px solid black;"> 26</td>
                            <td style="border: 1px solid black;"><?php echo $increase->note26->vat;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=26&month=<?php echo $date;?>">Table</a></td>
                            
                        </tr>                          
                        <tr>
                        <!-- note-27 -->
                        
                            <td style="border: 1px solid black;">Any Other Adjustment(please specify below)</td>
                            <td style="border: 1px solid black;"> 27</td>
                            <td style="border: 1px solid black;"><?php echo $increase->note27->vat;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=27&month=<?php echo $date;?>">Table</a></td>
                           
                        </tr>  
                        <?php
                        
                        
                        ?>                        
                        <tr>
                            <td style="border: 1px solid black;">Total Increasing Adjustment</td>
                            <td style="border: 1px solid black;"> 28</td>
                            <td style="border: 1px solid black;"><?php echo $increase->note28->vat;?></td>
                            <td style="border: 1px solid black;"></td>
                            
                        </tr>                      
                    </table>

                    <br>
                    <br>
                    <br>

                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    <tr>
                        <td colspan="4"style="border: 1px solid black;">Part-6:DECREASING ADJUSTMENTS(VAT)</td>
                        
                    </tr>                         
                    <tr>
                        <td style="border: 1px solid black;">Adjustment Details</td>
                        <td style="border: 1px solid black;"> Note</td>
                        <td style="border: 1px solid black;"> Vat Amount</td>
                        <td style="border: 1px solid black;"></td>
                        
                    </tr>
                    
                                            
                    <tr>
                        <td style="border: 1px solid black;"> Due To VAT Deducted at source from the supplies delivered</td>
                        <td style="border: 1px solid black;"> 29</td>
                        <td style="border: 1px solid black;"><?php echo $decrease->note29->vat;?></td>
                        <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=29&month=<?php echo $date;?>">Sub-form</a></td>
                       
                    </tr>                          
                    <tr>
                        <td style="border: 1px solid black;"> Advance Tax Paid At Import Stage </td>
                        <td style="border: 1px solid black;"> 30</td>
                        <td style="border: 1px solid black;"><?php echo $decrease->note30->vat;?></td>
                        <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=30&month=<?php echo $date;?>">Sub-form</a></td>
                        
                    </tr>  
                                          
                    <tr>
                        <td style="border: 1px solid black;">Issuance of credit note</td>
                        <td style="border: 1px solid black;">31</td>
                        <td style="border: 1px solid black;"><?php echo $decrease->note31->vat;?></td>
                        <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=31&month=<?php echo $date;?>">Table</a></td>
                            
                    </tr>                          
                    <tr>
                        <td style="border: 1px solid black;"> Any Other Adjustment(please specify below) <br>
                            Due to Export Reabate Not Taken

                        
                        </td>
                        <!-- note-32 -->
                                              
                        <td style="border: 1px solid black;">32 </td>
                        <td style="border: 1px solid black;"><?php echo $decrease->note32->vat;?></td>
                        <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=32&month=<?php echo $date;?>">Table</a></td>
                       
                    </tr> 
                                             
                    <tr>
                        <td style="border: 1px solid black;"> Total Decreasing Adjustment</td>
                        <td style="border: 1px solid black;">33</td>
                        <td style="border: 1px solid black;"><?php echo $decrease->note33->vat;?></td>
                        <td style="border: 1px solid black;"></td>
                        
                    </tr>                      
                </table>
                <br>
                    <br>
                    <br>

                <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    <tr>
                        <td colspan="3"style="border: 1px solid black;">PART-7: NET TAX CALCULATION</td>
                    </tr>                         
                    <tr>
                        <td style="border: 1px solid black;"> Items</td>
                        <td style="border: 1px solid black;"> Note</td>
                        <td style="border: 1px solid black;"> Amount</td>
                    </tr>                           
                    <tr>
                        <td style="border: 1px solid black; width: 60%;">Net Payble VAT for the TAX Period(section-45)[9c-23b+28-33]</td>
                        <td style="border: 1px solid black;">34</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note34->amount;?></td>
                    </tr>                           
                    <tr>
                        <td style="border: 1px solid black;">Net Payble VAT for the TAX Period After Adjustment With Closing Balance of Form 18.6[34-(52+56)]</td>
                        <td style="border: 1px solid black;"> 35</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note35->amount;?></td>
                     </tr>                            
                    <tr>
                        <td style="border: 1px solid black;">Net Payble Spplementary Duty for the TAX Period(Before Adjustment With Clossing Balance[(9b+38)-(39+40)])</td>
                        <td style="border: 1px solid black;">36</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note36->amount;?></td>
                     </tr>                            
                    <tr>
                        <td style="border: 1px solid black;">Net Payble Spplementary Duty for the TAX Period After Adjusted With Closing Balance and Balance of Form 18.6[36-(53+57)] </td>
                        <td style="border: 1px solid black;">37</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note37->amount;?></td>
                    </tr> 
                    <tr>
                        <td style="border: 1px solid black;">Supplementary Duty Against Debit Note</td>
                        <td style="border: 1px solid black;">38</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note38->amount;?></td>
                    </tr>  
                    <tr>
                        <td style="border: 1px solid black;">Supplementary Duty Against Credit Note</td>
                        <td style="border: 1px solid black;">39</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note39->amount;?></td>
                     </tr> 
                    <tr>
                        <td style="border: 1px solid black;">Supplementary Duty Paid On Inputs Against Exports</td>
                        <td style="border: 1px solid black;">40</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note40->amount;?></td>
                    </tr> 
                    <tr>
                        <td style="border: 1px solid black;">Interest on Overdue VAT(Based on note 35)</td>
                        <td style="border: 1px solid black;">41</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note41->amount;?></td>
                    </tr> 
                   <tr>
                        <td style="border: 1px solid black;">Interest on Overdue SD(Based on note 37)</td>
                        <td style="border: 1px solid black;">42</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note42->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black;">Fine/Penulty for Non -Submission of Return </td>
                        <td style="border: 1px solid black;">43</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note43->amount;?></td>
                    </tr> 
                    <tr>
                        <td style="border: 1px solid black;">Other Fine/Penulty/Interest</td>
                        <td style="border: 1px solid black;">44</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note44->amount;?></td>
                    </tr>    
                    <tr>
                        <td style="border: 1px solid black;">Payble Exise Duty</td>
                        <td style="border: 1px solid black;">45</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note45->amount;?></td>
                    </tr>  
                    <tr>
                        <td style="border: 1px solid black;">Payble Development Surcharge</td>
                        <td style="border: 1px solid black;">46</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note46->amount;?></td>
                    </tr>
                                         
                    <tr>
                        <td style="border: 1px solid black;">Payble ICT Development Surcharge</td>
                        <td style="border: 1px solid black;">47</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note47->amount;?></td>
                    </tr> 
                    <tr>
                        <td style="border: 1px solid black;">Payble Health Care Surcharge</td>
                        <td style="border: 1px solid black;">48</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note48->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black;">Payble Environmental Protection Surcharge</td>
                        <td style="border: 1px solid black;">49</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note49->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black;">Net payble VAT for treasury deposit[35+41+43+44]</td>
                        <td style="border: 1px solid black;">50</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note50->amount;?></td>
                    </tr>  
                    <tr>
                        <td style="border: 1px solid black;">Net payble SD for treasury deposit[37+42]</td>
                        <td style="border: 1px solid black;">51</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note51->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black;">Closing Balance of Last TAX Period(VAT)</td>
                        <td style="border: 1px solid black;">52</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note52->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black;">Closing Balance of Last TAX Period(SD)</td>
                        <td style="border: 1px solid black;">53</td>
                        <td style="border: 1px solid black;"><?php echo $nettax->note53->amount;?></td>
                    </tr>                      
                </table>
                <br>
                    <br>
                    <br>

                <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    <tr>
                        <td colspan="3"style="border: 1px solid black;">part-8: Adjustment for old account current balance </td>
                    </tr>                         
                    <tr>
                        <td style="border: 1px solid black;"> Items</td>
                        <td style="border: 1px solid black;"> Note</td>
                        <td style="border: 1px solid black;"> Amount</td>
                    </tr> 
                                             
                    <tr>
                        <td style="border: 1px solid black; width: 60%;"> Remaining Balance(VAT) from Mushak-18.6[Rule-118(5)]</td>
                        <td style="border: 1px solid black;">54</td>
                        <td style="border: 1px solid black;"><?php echo $adjustmentold->note54->amount;?></td>
                    </tr>
                    
                    <tr>
                        <td style="border: 1px solid black; width: 60%;"> Remaining Balance(SD) from Mushak-18.6[Rule-118(5)]</td>
                        <td style="border: 1px solid black;">55</td>
                        <td style="border: 1px solid black;"><?php echo $adjustmentold->note55->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; width: 60%;"> Decreasing Adjustment For Note 54(up to 10% of Note-34)</td>
                        <td style="border: 1px solid black;">56</td>
                        <td style="border: 1px solid black;"><?php echo $adjustmentold->note56->amount;?></td>
                    </tr>
                    <tr>
                        <td style="border: 1px solid black; width: 60%;"> Decreasing Adjustment For Note 55(up to 10% of Note-36)</td>
                        <td style="border: 1px solid black;">57</td>
                        <td style="border: 1px solid black;"><?php echo $adjustmentold->note57->amount;?></td>
                    </tr> 

                    </table>                
                    <br>
                    <br>
                    <br>
                    <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="4"style="border: 1px solid black;">Part-9: ACCOUNTS CODE WISE PAYMENT SCHEDULE (TREASURY DEPOSIT) </td>
                            <td rowspan="2"style="border: 1px solid black;"> </td>
                        </tr>                         
                        <tr>
                            <td style="border: 1px solid black; width: 40%;"> Items</td>
                            <td style="border: 1px solid black;">Note</td>
                            <td style="border: 1px solid black; width: 30%; ">Account Code</td>
                            <td style="border: 1px solid black;">Amount</td>
                        </tr> 

                                            
                        <tr>
                            <td style="border: 1px solid black;">VAT Deposit for the Current Tax Period</td>
                            <td style="border: 1px solid black;">58</td>
                            <td style="border: 1px solid black;"><?php //echo $vatdeposite[0]->t_account_code;?></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note58->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=58&month=<?php echo $date;?>">Sub-form</a></td>  
                        </tr> 
                                                  
                        <tr>
                            <td style="border: 1px solid black;">SD Deposit for the Current Tax Period</td>
                            <td style="border: 1px solid black;">59</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note59->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=59&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr> 
                                                  
                        <tr>
                            <td style="border: 1px solid black;"> Exise Duty</td>
                            <td style="border: 1px solid black;">60</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note60->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=60&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr> 
                                                
                        <tr>
                            <td style="border: 1px solid black;"> Developement Surcharge</td>
                            <td style="border: 1px solid black;">61</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note61->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=61&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr> 
                                                  
                        <tr>
                            <td style="border: 1px solid black;"> ICT Developement Surcharge </td>
                            <td style="border: 1px solid black;">62</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note62->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=62&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr> 
                                                
                        <tr>
                            <td style="border: 1px solid black;"> Health Care Surcharge </td>
                            <td style="border: 1px solid black;">63</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note63->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=63&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr> 
                                                    
                                                 
                        <tr>
                            <td style="border: 1px solid black;">Environmental Protection Surcharge</td>
                            <td style="border: 1px solid black;">64</td>
                            <td style="border: 1px solid black;"></td>
                            <td style="border: 1px solid black;"><?php echo $accountpay->note64->amount;?></td>
                            <td style="border: 1px solid black;"><a target="_blank"href="<?php echo base_url();?>report/viewnote?note=64&month=<?php echo $date;?>">Sub-form</a></td>
                        </tr>    
                </table>  
                <br>
                    <br>
                    <br>
                    <br>
                <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    <tr>
                        <td colspan="3"style="border: 1px solid black;">Part-10: CLOSING BALANCE </td>
                        
                    </tr>                         
                    <tr>
                        <td style="border: 1px solid black; width: 50%;"> ITEMS</td>
                        <td style="border: 1px solid black;"> Note</td>
                        <td style="border: 1px solid black; width: 20%;">Amount</td>
                        
                    </tr>                        
                    <tr>
                        <td style="border: 1px solid black;"> Clossing Balance(VAT)[58-(50+67)+The Refund Amount not Approved]</td>
                        <td style="border: 1px solid black;">65</td>
                        <td style="border: 1px solid black;"><?php echo $closing->note65->amount;?></td>
                        
                    </tr>                        
                    <tr>
                        <td style="border: 1px solid black;"> Clossing Balance(SD)[59-(51+68)+The Refund Amount not Approved]</td>
                        <td style="border: 1px solid black;"> 66</td>
                        <td style="border: 1px solid black;"><?php echo $closing->note66->amount;?></td>
                        
                    </tr>
                </table>  
                <br>
                    <br>
                    <br>
                    <br>
                <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                    <tr>
                        <td colspan="3"style="border: 1px solid black;">Part-11: Refund</td>
                        <td style="border: 1px solid black;"></td>
                    </tr>                         
                    <tr>
                        <td rowspan="3"style="border: 1px solid black; width: 20%;">I am Intersted to get refund of my Closing Balance</td>
                        <td style="border: 1px solid black; width: 50%;"> Items</td>
                        <td style="border: 1px solid black;"> Note</td>
                        
                        <td style="border: 1px solid black; width: 20%;">YES <input type="checkbox" value="yes">/NO <input type="checkbox"value="no"></td>
                        
                    </tr> 
                                           
                    <tr>
                        
                        <td style="border: 1px solid black;">Request Amount For Refund(VAT)</td>
                        <td style="border: 1px solid black;">67</td>
                        <td style="border: 1px solid black;"><?php echo $refund->note67->amount;?></td>
                        

                    </tr> 
                                             
                    <tr>
                        
                        <td style="border: 1px solid black;">Request Amount For Refund(SD)</td>
                        <td style="border: 1px solid black;">68</td>
                        <td style="border: 1px solid black;"><?php echo $refund->note68->amount;?></td>
                        
                    </tr>
                </table>
                <br>
                    <br>
                    <br>
                    <br>
                <table width="100%"  style="border: 1px solid black; border-collapse: collapse;">
                        <tr>
                            <td colspan="2"style="border: 1px solid black;">Part-12: DECLARATION </td>
                        </tr>                         
                        <tr>
                            <td colspan="2"style="border: 1px solid black;">I hereby declare that all information provided in this Return Form are complete,
                             true & accurate. In case of any untrue/incomplete statement,
                              I may be subjected to panel action under The Value Added Tax and Supplementary Duty Act,
                              2012 or any other applicable Act preventing at present.</td>
                        </tr>                                                
                        <tr>
                            <td style="border: 1px solid black;">Name : </td>
                            <td colspan="2"style="border: 1px solid black; width:70%;"><?php echo $declaration->name;?></td>
                        </tr>                                              
                        <tr>
                            <td style="border: 1px solid black;">Designation :</td>
                            <td style="border: 1px solid black; "><?php echo $declaration->designation;?></td>
                            
                        </tr>                                              
                                                                      
                        <tr>
                            <td style="border: 1px solid black;">Mobile no :</td>
                            <td style="border: 1px solid black; "><?php echo $declaration->mobile;?></td>
                        </tr> 
                        <tr>
                            <td style="border: 1px solid black;">National ID/Passport Number : </td>
                            <td style="border: 1px solid black; "><?php echo $declaration->national_id;?></td>
                        </tr>                                            
                        <tr>
                            <td style="border: 1px solid black;">Email : </td>
                            <td style="border: 1px solid black; "><?php echo $declaration->email;?></td>
                        </tr>                                                
                        <tr>
                            <td  style="border: 1px solid black;">Signature[Not required for electronic submission]</td>
                            <td style="border: 1px solid black; "></td>
                        </tr>                         
                    
                </table>
                    