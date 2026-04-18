<?php
   defined('BASEPATH') OR exit('No direct script access allowed');
   ?>
<?php $this->load->view('layouts/header'); ?>
<?php $this->load->view('layouts/nav'); ?>

<?php 
   $permission = $this->session->userdata('permission');
   
      $userRole = array();
      foreach ($permission as $value) {
        array_push($userRole, $value->display_name);
      }
      $this->session->set_userdata("userRole",$userRole);
      $user_session = $this->session->userdata('userRole');
   // echo "<pre>";
   // print_r($user_session);
   // echo "</pre>";
?>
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
                                 <h4 class="text-dark">Generate Mushak</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if($this->session->flashdata('message')){?>
                  <div class="col-12 alert alert-success alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('message')?>
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <?php } ?>
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row">
                              
                            <!-- <?php //if(isset($user_session)){
                            //if(in_array("mushak43",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php //echo base_url();?>ProductionReport/GenerateMushak/musok43">
                                 Generate Mushak-4.3</a>
                              </div>
                           <?php //}} ?> -->

                           <?php if(isset($user_session)){
                            if(in_array("mushak61",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/Production_Mushak_61/musok61/">
                                 Generate Mushak-6.1</a>
                              </div>
                              <?php }} ?>

                           <?php if(isset($user_session)){
                            if(in_array("mushak62",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/Production_Mushak_62/musok62/">
                                 Generate Mushak-6.2</a>
                              </div>
                           <?php }} ?>
                           
                           <!-- <?php //if(isset($user_session)){
                            //if(in_array("mushak63",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php //echo base_url();?>ProductionReport/GenerateMushak/musok63/">
                                 Generate Mushak-6.3</a>
                              </div>
                           <?php //}} ?> -->
                           <?php if(isset($user_session)){
                            if(in_array("mushak610",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/GenerateMushak/musok610/">
                                 Generate-6.10</a>
                              </div>
                              <?php }} ?>


                              <?php if(isset($user_session)){
                            if(in_array("mushak610",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/Production_Subform_1/subform1/">
                                 Sub-Form-ক</a>
                              </div>
                              <?php }} ?>

                              <?php if(isset($user_session)){
                            if(in_array("mushak610",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-success btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/Production_subform_2/subform2/">
                                 Sub-Form-খ</a>
                              </div>
                              <?php }} ?>


                              <?php if(isset($user_session)){
                            if(in_array("mushak91",$user_session)){?>
                              <div class="form-group col-lg-3 col-md-12">
                                 <a type="button" class="btn btn-info btn-block p-t-15 p-b-15" href="<?php echo base_url();?>ProductionReport/GenerateMushak/musok91/">
                                 Generate Mushak-9.1</a>
                              </div>
                              <?php }} ?>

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
<script type="text/javascript">
   window.setTimeout(function() {
       $(".alert").fadeTo(400, 0).slideUp(400, function(){
           $(this).remove(); 
       });
   }, 4000);
</script>