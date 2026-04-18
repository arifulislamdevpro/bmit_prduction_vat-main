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
                  <div class="content-wrapper">
                     <section class="content">
                        <div class="row">
                           <div class="col-md-12">
                              <div class="box box-default">
                                 <div class="box-body">
                                    <table  class="table table-bordered table-striped">
                                       <thead>
                                          <tr>
                                             <th>serial No</th>
                                             <th>invoice no</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <?php foreach ($getvds as $value) {?>
                                          <tr>
                                             <td><?php echo 1;?></td>
                                             <td><?php echo $value->invoice_no;?></td>
                                          </tr>
                                          <?php } ?>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                  </div>
                  </section>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
</div>
<?php $this->load->view('layouts/footer'); ?>