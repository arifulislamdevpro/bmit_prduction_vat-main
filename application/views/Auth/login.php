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
                                 <h4 class="text-dark">Profile</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card">
                        <div class="card-header">
                           <h4> Profile</h4>
                        </div>
                        <div class="container-fluid " style="background-color:#fd7e14;">
                           <div class=" no-padding login-box">
                              <div class="row no-margin w-100 bklmj">
                                 <div class="col-lg-6 col-md-6 log-det">
                                    <div class="login-logo">
                                       <center><img src="<?php echo base_url('assets/logo/bmit_logo_1.png');?>" height="80"></center>
                                    </div>
                                    <!-- /.login-logo -->
                                    <h2>Login</h2>
                                    <?php echo form_open("auth/login");?>
                                    <div class="text-box-cont">
                                       <div class="input-group mb-3">
                                          <?php echo form_input($identity,'','class="form-control" placeholder="Username" aria-describedby="basic-addon1"');?>
                                       </div>
                                       <div class="input-group mb-3">
                                          <?php echo form_input($password,'','class="form-control" placeholder="Password"aria-describedby="basic-addon1"');?>   
                                       </div>
                                       <div class="right-bkij mb-3">
                                          <?php echo form_submit('submit', lang('login_submit_btn'),'class="btn btn-success btn-round"');?>   
                                       </div>
                                    </div>
                                    <?php echo form_close();?>
                                 </div>
                                 <div class="col-lg-6 col-md-6 box-de">
                                    <div class="ditk-inf">
                                       <h2>we create we solve</h2>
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