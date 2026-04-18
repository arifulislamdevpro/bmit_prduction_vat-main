
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class WastageManagement extends CI_Controller {
    public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		 
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Settings_model');
		$this->load->model('Wastage_Management_model');
		//$this->load->model('Production_sales_mushak63_model');
		
		
	}

    public function index(){
		$data['allItem'] = $this->Wastage_Management_model->getAllItemWhichHaveWst(); 
		$data['title'] 			= 'Item Wastage';
		$this->load->view('wastage/items_wastage/index',$data);
	}

	public function ItemWastage(){		
        $date1 = $this->input->post('from');
        $date2 = $this->input->post('to');
        $item_id = $this->input->post('item_id');
        $alldata = $this->Wastage_Management_model->get_datatables($date1,$date2,$item_id);
		
		
            // echo "<pre>";
            // var_dump($alldata);
            // die();

        $data=array();
		$no =$_POST['start'];
		foreach($alldata as $result){			
			$row = array();
			$row[] = ++$no;
			$row[] = $result->item_name;
			$row[] = $result->production_date;
			$row[] = $result->wst_qty;
			$row[] = $result->total_wst_qty;
			$row[] = $result->current_wastage_stock;
			$data[] = $row;
		}
        
        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->Wastage_Management_model->count_all(),
            "recordsFiltered" => $this->Wastage_Management_model->count_filtered($date1,$date2,$item_id),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
		
	}

	
	
}