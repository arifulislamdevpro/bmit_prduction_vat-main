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
                                 <h4 class="text-dark">Damage Disposal</h4>
                              </div>
                              <div class="col-4 text-right">
                                 <a class="btn btn-success btn-sm btn-flat pull-right" href="<?php echo base_url('Production_purchase/disposalAdd')?>">Add Damage Disposal</a>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if($this->session->flashdata('message')){?>
                  <div class="col-12 alert alert-warning alert-dismissible fade show" role="alert">
                     <?php echo $this->session->flashdata('message')?>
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
                                          <th>Damage Disposal Invoice</th>
                                          <th>Issue date</th>
                                          <th>Total amount</th>
                                          <th>Total vat</th>
                                          <th>Total sd</th>
                                          <th>Musak</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <tr>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                          <td></td>
                                       </tr>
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