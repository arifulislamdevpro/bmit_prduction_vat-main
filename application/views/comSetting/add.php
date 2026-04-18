<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
   ?>
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/nav'); ?>
<div class="pcoded-content">
   <div class="pcoded-inner-content">
      <div class="main-body">
         <div class="page-wrapper">
            <div class="page-body">
               <div class="row">
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row align-items-end">
                              <div class="col-8">
                                 <h4 class="text-dark">Company Settings</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           <h4> Company Details</h4>
                        </div>
                        <div class="card-block">
                           <div class="j-wrapper j-wrapper-640">
                              <form name="customerForm" class="form-horizontal row-border" method="POST" action="<?php echo base_url(); ?>CompanySettings/add_company"  id="customerForm" enctype="multipart/form-data">
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm " name="company_name" id="company_name" value="<?php if(isset($getdata[0]->company_name)){ echo $getdata[0]->company_name; }?>">
                                       <input type="hidden" class="form-control " name="customer_id" id="customer_id" value="<?php if(isset($getdata[0]->id)){ echo $getdata[0]->id; }?>">
                                       <span class="messages">
                                       <?php echo form_error('company_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Country :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control select2" id="country_id"  name="country_id" tabindex="5">
                                          <option value="">
                                             <!-- Select -->
                                          </option>
                                          <?php
                                             foreach ($country as  $key) {
                                             ?>
                                          <option value='<?php echo $key->id ?>'
                                             <?php 
                                                if(isset($getdata[0]->country_id)){
                                                  if($key->id == $getdata[0]->country_id){
                                                    echo "selected";
                                                  }
                                                } 
                                                ?>
                                             >
                                             <?php echo $key->country_name; ?>
                                          </option>
                                          <?php
                                             }
                                             ?>
                                       </select>
                                       <span class="messages">
                                       <?php echo form_error('country_id');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Site Short Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm " name="site_short_name" id="site_short_name" value="<?php if(isset($getdata[0]->site_short_name)){ echo $getdata[0]->site_short_name; }?>">
                                       <span class="messages">
                                       <?php echo form_error('site_short_name');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Address :</label>
                                    <div class="col-sm-4">
                                       <textarea name="street" id="street" class="form-control form-control-sm "><?php if(isset($getdata[0]->street)){ echo $getdata[0]->street; }?></textarea>
                                       <span class="messages">
                                       <?php echo form_error('street');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Email :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm " name="email" id="email" value="<?php if(isset($getdata[0]->email)){ echo $getdata[0]->email; }?>">
                                       <span class="messages">
                                       <?php echo form_error('email');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label" for="customer_type">TIN</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm " name="tin" id="tin" value="<?php if(isset($getdata[0]->tin)){ echo $getdata[0]->tin; }?>">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Mobile :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="phone" id="phone" value="<?php if(isset($getdata[0]->phone)){ echo $getdata[0]->phone; }?>">
                                       <span class="messages">
                                       <?php echo form_error('phone');?>
                                       </span>
                                    </div>
                                    <label class="col-sm-1 col-form-label">Login Page Logo :</label>
                                    <div class="col-sm-4">
                                       <div class="custom-file">
                                          <input type="file" class="custom-file-input form-control-sm" name="login_logo" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                                          <input type="hidden" class="form-control" name="login_image" id="login_image" value="<?php if(isset($getdata[0]->loginpage_image)){echo $getdata[0]->loginpage_image; }?>">
                                          <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                          <p>Recomeded size : 300*120</p>
                                          <?php if(!empty($getdata[0]->invoice_image) && file_exists(FCPATH . 'assets/images/'.$getdata[0]->invoice_image)){?>  
                                          <img src="<?= base_url('assets/images/'.$getdata[0]->loginpage_image) ?>" height="50" width="100">
                                          <?php }else{
                                             echo "<p style='color:#990000;'><strong>Please Upload Image</strong></p>";
                                             } ?>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Bank Name :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="bank_name" id="bank_name" value="<?php if(isset($getdata[0]->bank_name)){ echo $getdata[0]->bank_name; }?>">
                                    </div>
                                    <label class="col-sm-1 col-form-label"></label>
                                    <div class="col-sm-4">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> A/c No :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control "  name="ac_no" id="ac_no" value="<?php if(isset($getdata[0]->ac_no)){ echo $getdata[0]->ac_no; }?>">
                                    </div>
                                    <label class="col-sm-1 col-form-label">Invoice Logo :</label>
                                    <div class="col-sm-4">
                                       <div class="custom-file">
                                          <input type="file" class="custom-file-input" name="invoice_logo"  id="inputGroupFile01" aria-describedby="inputGroupFileAddon01">
                                          <input type="hidden" class="form-control" name="invoice_image" id="invoice_image" value="<?php if(isset($getdata[0]->invoice_image)){echo $getdata[0]->invoice_image; }?>">
                                          <label class="custom-file-label" for="inputGroupFile01">Choose file</label>
                                          <p>Recomeded size : 300*120</p>
                                          <?php if(!empty($getdata[0]->invoice_image) && file_exists(FCPATH . 'assets/images/'.$getdata[0]->invoice_image)){?>  
                                          <img src="<?php echo base_url();?>assets/images/<?php if(isset($getdata[0]->invoice_image)){echo $getdata[0]->invoice_image;}?>" height="50" width="100">
                                          <?php }else{
                                             echo "<p style='color:#990000;'><strong>Please Upload Image</strong></p>";
                                             } ?>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Branch :</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="ifs_code" id="ifs_code" value="<?php if(isset($getdata[0]->ifs_code)){ echo $getdata[0]->ifs_code; }?>">
                                    </div>
                                    <label class="col-sm-1 col-form-label"></label>
                                    <div class="col-sm-4">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label"> Default Currancy :</label>
                                    <div class="col-sm-4">
                                       <select class="form-control form-control-sm select2" id="default_currency"  name="default_currency" tabindex="5" placeholder="Select Currency">
                                          <option value="">
                                             <!-- Select -->
                                             Select Currency
                                          </option>
                                          <?php
                                             foreach ($currency as  $key) {
                                             ?>
                                          <option value='<?php echo $key->id ?>'
                                             <?php 
                                                if(isset($getdata[0]->default_currency)){
                                                  if($key->id == $getdata[0]->default_currency){
                                                    echo "selected";
                                                  }
                                                } 
                                                ?>
                                             >
                                             <?php echo $key->currency_name; ?>
                                          </option>
                                          <?php
                                             }
                                             ?>
                                       </select>
                                       <span class="messages">
                                       <?php echo form_error('default_currency');?>
                                       </span>
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">BIN:</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="bin" id="bin" value="<?php if(isset($getdata[0]->bin)){ echo $getdata[0]->bin; }?>">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Business Nature:</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="business_nature" id="business_nature" value="<?php if(isset($getdata[0]->business_nature)){ echo $getdata[0]->business_nature; }?>">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Business Economics:</label>
                                    <div class="col-sm-4">
                                       <input type="text" class="form-control form-control-sm "  name="business_economics" id="business_economics" value="<?php if(isset($getdata[0]->business_economics)){ echo $getdata[0]->business_economics; }?>">
                                    </div>
                                 </div>
                                 <div class="form-group row">
                                    <label class="col-sm-1 col-form-label">Company Vat Type:</label>
                                    <div class="col-sm-4">
                                       <select class="form-control form-control-sm" name="company_vat_type" id="company_vat_type">
                                          <option value="">Please Select Company Vat Type</option>
                                          <option value="deduct"
                                             <?php 
                                                if(isset($getdata[0]->company_vat_type)){ 
                                                  if($getdata[0]->company_vat_type == "deduct")
                                                  {
                                                    echo "selected";
                                                  }
                                                }
                                                ?>
                                             >Deducted</option>
                                          <option value="notdeduct"
                                             <?php 
                                                if(isset($getdata[0]->company_vat_type)){ 
                                                  if($getdata[0]->company_vat_type == "notdeduct")
                                                  {
                                                    echo "selected";
                                                  }
                                                }
                                                ?>
                                             >Not Deducted</option>
                                       </select>
                                    </div>
                                 </div>
                                 <hr>
                                 <div class="box box-default">
                                    <div class="box-body" style="padding-left: 350px;">
                                       <div class="row">
                                          <div class="col-md-8">
                                             <h3 style="text-align:center"><b>Authorised Person</b></h3>
                                             <br>
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label class="col-sm-2 col-form-label"> Name :</label>
                                          <div class="col-sm-6">
                                             <input type="text" class="form-control form-control-sm "  name="submission_persion" id="submission_persion" value="<?php if(isset($getdata[0]->submission_persion)){ echo $getdata[0]->submission_persion; }?>">
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label class="col-sm-2 col-form-label"> Designation :</label>
                                          <div class="col-sm-6">
                                             <input type="text" class="form-control form-control-sm "  name="designation_persion" id="designation_persion" value="<?php if(isset($getdata[0]->designation_persion)){ echo $getdata[0]->ifs_code; }?>">
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label class="col-sm-2 col-form-label"> Phone Number :</label>
                                          <div class="col-sm-6">
                                             <input type="text" class="form-control form-control-sm "  name="designation_phone" id="designation_phone" value="<?php if(isset($getdata[0]->designation_phone)){ echo $getdata[0]->designation_phone; }?>">
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label class="col-sm-2 col-form-label"> NID :</label>
                                          <div class="col-sm-6">
                                             <input type="text" class="form-control form-control-sm "  name="lawyer_nid" id="lawyer_nid" value="<?php if(isset($getdata[0]->lawyer_nid)){ echo $getdata[0]->lawyer_nid; }?>">
                                          </div>
                                       </div>
                                       <div class="form-group row">
                                          <label class="col-sm-2 col-form-label">  Email :</label>
                                          <div class="col-sm-6">
                                             <input type="text" class="form-control form-control-sm "  name="designation_email" id="designation_email" value="<?php if(isset($getdata[0]->designation_email)){ echo $getdata[0]->designation_email; }?>">
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="box-footer">
                                    <center>
                                       <input type="submit" class="btn btn-info btn-flat" id="btn" name="settingSubmit" value="Submit">
                                       <a href="<?php echo base_url();?>CompanySettings/" class="btn btn-danger btn-flat">Cancel</a>
                                    </center>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>
<script>
   // Add the following code if you want the name of the file appear on select
   $(".custom-file-input").on("change", function() {
     var fileName = $(this).val().split("\\").pop();
     $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
   });
</script>