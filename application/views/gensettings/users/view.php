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
                                 <h4 class="text-dark">Employee</h4>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row align-items-end">
                              <div class="dt-responsive table-responsive">
                                 <table class="table table-bordered table-striped">
                                    <tr>
                                       <th>NID Image</th>
                                       <th>User id</th>
                                       <th>Email</th>
                                       <th>phone</th>
                                       <th>NID</th>
                                       <th>Termination Date</th>
                                       <th>Termination Reason</th>
                                    </tr>
                                    <tr>
                                       <?php 
                                          $sl=1;
                                          foreach ($users as $users): ?>
                                       <td><img src="<?php echo base_url();?>assets/images/<?php if(isset($users->nid_scan)){echo $users->nid_scan;}?>" width="50" height="auto"></td>
                                       <td><?php echo $users->user_name;?></td>
                                       <td><?php echo $users->email;?></td>
                                       <td><?php echo $users->user_phone;?></td>
                                       <td><?php echo $users->user_nid;?></td>
                                       <td><?php echo $users->terminate_date;?></td>
                                       <td><?php echo $users->terminate_reason;?></td>
                                       <?php endforeach;?>
                                    </tr>
                                 </table>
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
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>