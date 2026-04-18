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
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('Users/add')?>">Add New User</a>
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
                  <?php if($this->session->flashdata('error')){?>
                  <div class="col-12 alert alert-danger alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('error')?>
                     <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                     <span aria-hidden="true">&times;</span>
                     </button>
                  </div>
                  <?php } ?>
                  <div class="col-xl-12 col-md-12">
                     <div class="card update-card">
                        <div class="card-block">
                           <div class="row align-items-end">
                              <div class="dt-responsive table-responsive">
                                 <table id="table-style-hover" class="table table-striped table-hover table-bordered nowrap">
                                    <thead>
                                       <tr>
                                          <th style="width:5%">Serial</th>
                                          <th>User Name</th>
                                          <th>Email</th>
                                          <th>Role</th>
                                          <th style="width:5%">Action</th>
                                          <th style="width:10%">Termination Process</th>
                                          <th style="width:5%">Status</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php 
                                          $sl=1;
                                            foreach ($users as $row): ?>
                                       <tr>
                                          <td><?php echo $sl++;?></td>
                                          <td><?php echo $row->user_name;?></td>
                                          <td><?php echo $row->email;?></td>
                                          <td><?php echo $row->role_name;?></td>
                                          <td>
                                             <a title="View" href="<?php echo base_url('Users/view/'.$row->id)?>" class="btn btn-sm btn-primary ">View</a>
                                             || <a title="Edit" href="<?php echo base_url('Users/employEdit/'.$row->id)?>" class="btn btn-sm btn-info ">Edit</a>
                                          </td>
                                          <td>
                                             <a title="View" 
                                                href="<?php echo base_url('Users/view/'.$row->id)?>" 
                                                data-toggle="modal" data-target="#termination" data-id="<?php echo $row->id;?>" data-status="<?php echo $row->status;?>"
                                                class="btn btn-sm terminationB <?php if($row->status==0){echo "btn btn-sm btn-primary terminationB";}else{ echo "btn btn-sm btn-danger terminationB";}?>">
                                             <?php if($row->status==0){echo "Terminate";}else{echo "Rejoin";}?>
                                             </a>
                                          </td>
                                          <td>
                                             <?php if($row->status=="0"){?>
                                             <span class="label label-success">Active</span>
                                             <?php } else {?>
                                             <span class="label label-warning">Inactive</span>
                                             <?php } ?>
                                          </td>
                                       </tr>
                                       <?php endforeach;?>
                                    </tbody>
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
<!-- termination model start -->
<div class="modal fade" id="termination" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
   <div class="modal-dialog" role="document">
      <div class="modal-content">
         <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel"></h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
            </button>
         </div>
         <div class="modal-body">
            <form action="<?php echo base_url();?>Users/updatestatus" method="POST" name="term_reason" id="term_reason">
               <div class="form-group">
                  <label for="message-text" class="col-form-label">Message:</label>
                  <textarea class="form-control" name="reason" id="message-text" required></textarea>
               </div>
               <input type="hidden" name="termId" id="usersId" value="" />
               <input type="hidden" name="termStatus" id="usersStatus" value="" />
               <input type="submit" name="terminationSubmit" value="Submit" class="btn btn-info btn-flat purchaseSubmit" id="terminationSubmit">
            </form>
         </div>
      </div>
   </div>
</div>
<!-- termination model end -->     
<script>
   $(document).on("click", ".terminationB", function () {
     
      var userId = $(this).data('id');
      var userStatus = $(this).data('status');
    
     $(".modal-body #usersId").val(userId);
     $(".modal-body #usersStatus").val(userStatus);
   
        
   });
</script>
<script type="text/javascript">
   window.setTimeout(function() {
       $(".alert").fadeTo(400, 0).slideUp(400, function(){
           $(this).remove(); 
       });
   }, 4000);
</script>