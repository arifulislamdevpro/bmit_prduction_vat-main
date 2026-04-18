<!DOCTYPE html>
<html lang="en">
   <!-- Mirrored from demo.dashboardpack.com/adminty-html/default/auth-normal-sign-in.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 20 Mar 2022 10:16:06 GMT -->
   <!-- Added by HTTrack -->
   <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
   <!-- /Added by HTTrack -->
   <head>
      <title><?php echo $title;?></title>
      <!--[if lt IE 10]>

      <![endif]-->
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      <meta name="description" content="#">
      <meta name="keywords" content="Admin , Responsive, Landing, Bootstrap, App, Template, Mobile, iOS, Android, apple, creative app">
      <meta name="author" content="#">
      <link rel="icon" href="assets/files/assets/images/favicon.ico" type="image/x-icon">
      <link href="../../../fonts.googleapis.com/css3b0a.css?family=Open+Sans:400,600,800" rel="stylesheet">
      <link rel="stylesheet" type="text/css" href="assets/files/bower_components/bootstrap/dist/css/bootstrap.min.css">
      <link rel="stylesheet" type="text/css" href="assets/files/assets/icon/themify-icons/themify-icons.css">
      <link rel="stylesheet" type="text/css" href="assets/files/assets/icon/icofont/css/icofont.css">
      <link rel="stylesheet" type="text/css" href="assets/files/assets/css/style.css">
   </head>
   <body class="fix-menu">
      <div class="theme-loader">
         <div class="ball-scale">
            <div class='contain'>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
               <div class="ring">
                  <div class="frame"></div>
               </div>
            </div>
         </div>
      </div>
      <section class="login-block">
         <div class="container">
            <div class="row">
               <div class="col-sm-12">
                  <form class="md-float-material form-material" action="<?php echo base_url('Auth/login'); ?>" method="POST">
                     <div class="text-center">
                        <img src="<?php echo base_url(); ?>assets/files/assets/images/logo-01.png" width="300px" height="auto" alt="logo.png">
                     </div>
                     <div class="auth-box card">
                        <div class="card-block">
                           <div class="row m-b-20">
                              <div class="col-md-12">
                                 <h3 class="text-center">Sign In</h3>
                              </div>
                           </div>
                           <?php
                              if($this->session->flashdata('error')){
                              	echo '<div class="alert alert-danger" role="alert">'.$this->session->flashdata('error').'</div>';
                              	} 
                              ?>
                           <div class="form-group form-primary">
                              <input type="text" name="username" class="form-control"  placeholder="" required>
                              <span class="form-bar"></span>
                           </div>
                           <div class="form-group form-primary">
                              <input type="password" name="password" class="form-control"  placeholder="Password" required>
                              <span class="form-bar"></span>
                           </div>
                           <div class="row m-t-30">
                              <div class="col-md-12">
                                 <input type="submit" class="btn btn-primary btn-md btn-block waves-effect waves-light text-center m-b-20" value="LOG IN">
                              </div>
                           </div>
                           <hr />
                           <div class="row">
                              <div class="col-md-10">
                                 <p class="text-inverse text-left m-b-0"></p>
                              </div>
                              <div class="col-md-2">
                              </div>
                           </div>
                        </div>
                     </div>
                  </form>
               </div>
            </div>
         </div>
      </section>
      <script type="text/javascript" src="assets/files/bower_components/jquery/dist/jquery.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/jquery-ui/jquery-ui.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/popper.js/dist/umd/popper.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/jquery-slimscroll/jquery.slimscroll.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/modernizr/modernizr.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/modernizr/feature-detects/css-scrollbars.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/i18next/i18next.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/i18next-xhr-backend/i18nextXHRBackend.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/i18next-browser-languagedetector/i18nextBrowserLanguageDetector.min.js"></script>
      <script type="text/javascript" src="assets/files/bower_components/jquery-i18next/jquery-i18next.min.js"></script>
      <script type="text/javascript" src="assets/files/assets/js/common-pages.js"></script>
   </body>
</html>