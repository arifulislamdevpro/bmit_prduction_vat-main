
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesCenterReceived extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Sales_center_received_model');

		
	}

    public function index()
	{
		$data['title'] 	= 'Received To Sales Center';
		$id = $this->session->userdata("sale_center_id");

			// echo "<pre>";
			// var_dump($id);
			// die();
		if($id == NULL){
			$data['sc_transfer']	=$this->Sales_center_received_model->getAllSCTransfer();
		}
		else{
			$data['sc_transfer']	=$this->Sales_center_received_model->getSCTransfer($id);
		}
        
		$this->load->view('sale_center/sc_received/index',$data);
	}

	public function updateStatus($id){

		//  $status=$this->Sales_center_received_model->getStatus($id);
		//  if ($status->status == 0) {
		// 	 $status=1;
		//   }
		//   elseif($status->status == 1){
		// 	 $status=0;
		//   } 
	$this->Sales_center_received_model->updateTransferStatus($id); 
	$this->Sales_center_received_model->updateStockStatus($id); 
	 redirect('SalesCenterReceived/index','refresh');
    }
    

}