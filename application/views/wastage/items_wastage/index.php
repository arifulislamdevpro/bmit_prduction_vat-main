<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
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
                                            <h4 class="text-dark">Items Wastage</h4>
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
                            <div class="card">
                                <div class="card-block">
                                    <div class="j-wrapper j-wrapper-640">

                                        <div class="form-group row">
                                            <label class="col-sm-1 col-form-label"> Select Date :</label>
                                            <div class="col-sm-2">
                                                <input type="date" class="form-control form-control-info datepicker1" name="datepicker1" id="datepicker1" value="<?php echo date('Y-m-d'); ?>">
                                                <span class="messages">
                                                </span>
                                            </div>
                                            <label class="col-form-label"> To </label>

                                            <div class="col-sm-2">
                                                <input type="date" class="form-control form-control-info datepicker2" name="datepicker2" id="datepicker2" value="<?php echo date('Y-m-d'); ?>">
                                                <span class="messages">
                                                </span>
                                            </div>
                                            <div class="form-group mb-2 mr-2 " >
                                                <select class="form-control select2 search" name="search" id="search"
                                                    required>
                                                    <option value="all_i">
                                                        All Items
                                                    </option>
                                                    <?php foreach($allItem as $raw) {?>
                                                    <option value="<?php echo  $raw->id; ?>">
                                                        <?php echo $raw->item_name; ?>
                                                    </option>
                                                    <?php } ?>
                                                </select>
                                            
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
                                        <table id="myTable" class="table table-striped table-bordered myTable">
                                            <thead>
                                                <tr>
                                                    <th>Serial</th>
                                                    <th>Item Name</th>                                                    
                                                    <th>Production Date</th>
                                                    <th>Wastage Quantity</th>                                                    
                                                    <th>Total Wastage Quantity</th>
                                                    <th>Wastage Stock</th>
                                                </tr>
                                            </thead>
                                            <tbody>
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
<script type="text/javascript">
var table;

$(document).ready(function() {

    //datatables

    table = $('#myTable').DataTable({

        "processing": true, //Feature control the processing indicator.
        "serverSide": true, //Feature control DataTables' server-side processing mode.
        "searching": true,
        "ordering": true,
        "order": [], //Initial no order.

        // Load data for the table's content from an Ajax source
        "ajax": {
            "url": "<?php echo base_url('WastageManagement/ItemWastage')?>",
            "type": "POST",
            "data": function(data) {
                data.from = $('#datepicker1').val();
                data.to = $('#datepicker2').val();
                data.item_id = $('#search').val();
                console.log(data)
            }
        },

        //Set column definition initialisation properties.
        "columnDefs": [{
            "targets": [0], //first column / numbering column
            "orderable": false, //set not orderable
        }, ],

    });

    $('#search').on('change', function() { //button filter event click
        table.ajax.reload(); //just reload table
    });

});
</script>
