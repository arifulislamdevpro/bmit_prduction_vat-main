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
                           <h4 class="text-dark">Raw Materials Opening Stock</h4>
                           </div>

                           <div class="col-4 text-right">
                           <a class="btn btn-success btn-sm btn-flat" style="margin-right: 5px;" href="<?php echo base_url('Opening_stock/excel_up')?>">Excel File Upload</a>
                           </div>
                        </div>
                      </div>
                     </div>
                </div>
                  <div class="col-xl-12 col-md-12">
                  
                           <div class="j-wrapper j-wrapper-640">
                              <div class="card update-card">   
                                 <div class="card-block">
                              <form action="<?php echo base_url();?>Opening_stock/openAdd" method="POST">
                                 <div class="row">
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label class="text-dark">Items
                                          <select class="form-control select2"  id="item" value="" name="item" required >
                                        <option value=""> Select Item </option>
                                        <?php foreach ($items as $value) {
                                            echo "<option value='$value->id'".set_select('item',$value->id).">$value->item_name</option>";
                                            } ?>
                                        </select>
                                        <p id="error" style="color:#990000;"></p>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="" class="text-dark">Opening Quantity<span class="text-danger"> *</span></label>
                                          <input class= "form-control" id="closing_quantity" onkeyup="getrate()" name="closing_quantity" type="number" value="0" required step="any">
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('itemname');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="" class="text-dark">Rate<span class="text-danger"> *</span></label>
                                          <input class= "form-control" id="opening_rate" onkeyup="getrate()" name="opening_rate" type="number" value="0" required step="any">
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('opening_rate');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice" class="text-dark">
                                          Opening Amount
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <input class= "form-control" id="closing_amount" name="closing_amount" type="text" value="0" >
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('closing_amount');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                          <label for="vender_invoice" class="text-dark">
                                          Opening Date
                                          <span class="text-danger"> *</span>
                                          </label>
                                          <input class= "form-control" name="opening_date" type="date" value="<?php echo date('Y-m-01');?>">
                                          <p style="color:#990000;"></p>
                                          <span style="color:#990000"><?php echo form_error('change_qty');?></span>
                                       </div>
                                    </div>
                                    <div class="col-md-2">
                                       <div class="form-group">
                                       <label for="vender_invoice" class="text-white">. </label>
                                          <input class= "form-control btn-info" type="submit" value="Submit">
                                       </div>
                                    </div>
                                 </div>
                                 
                              </form>

                           </div>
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
                                 <table id="table-style-hover" class="table table-striped table-hover table-bordered nowrap">
                                    <thead>
                                       <tr>
                                          <th>Serial</th>
                                          <th>Item ID</th>
                                          <th>Item Name</th>
                                          <th>Opening Quantity</th>
                                          <th>Opening Rate</th>
                                          <th>Opening Amount</th>
                                          <th>Opening Date</th>
                                       </tr>
                                    </thead>
                                    <tbody>
                                       <?php $sl=1; foreach ($purchase as $row): ?>
                                       <tr>
                                          <td><?php echo $sl++;?></td>
                                          <td><?php echo $row-> item_id;?></td>
                                          <td><?php echo $row-> item_name;?></td>
                                          <td><?php echo $row->closing_quantity;?></td>
                                          <td><?php echo $row->opening_rate;?></td>
                                          <td><?php echo $row->closing_amount;?></td>
                                          <td><?php echo $row->opening_date;?></td>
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
<script>
   
      function getrate(){
      var rate=$('#closing_quantity').val();
      var qty=$('#opening_rate').val();
      var amount=parseFloat(rate)*qty;
      $('#closing_amount').val(amount.toFixed(2));
    }
  
</script>