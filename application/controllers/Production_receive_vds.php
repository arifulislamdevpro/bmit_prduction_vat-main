<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_receive_vds extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_R_vds_model');
		$this->load->model('Common_model');
		
	}


    public function receiveVds()
	{
		$data['title'] 			= 'Credit Note';
        $data['getRvds'] = $this->Production_R_vds_model->getReceiveVds();
		$this->load->view('production/sales/receive-VDS/index',$data);
	}

	public function AddreceiveVds()
	{
		$data['title'] 			= 'Add Credit Note';
        $data['customer']=$this->Production_R_vds_model->getCustomerVds();
		$this->load->view('production/sales/receive-VDS/add',$data);
	}


    public function getSinvoiceItem($id){
		$data=$this->Production_R_vds_model->getCInvoiceItemByIdall($id);
		echo json_encode($data);

	}

    public function getSinvoiceDetails($id){
		$data=$this->Production_R_vds_model->getSInvoiceDetailsByVendor($id);
		echo json_encode($data);
	}

    public function add_R_Vds()
	{
		
		 $this->form_validation->set_rules('customer','customer Name','required');
		
		 if($this->form_validation->run()== true)
         {
			 $rvds=$this->input->post('vds_no');
			 $data['r_vds_type']=1;
		 	$data['customer_id']=$this->input->post('customer');
			$data['entry_date']=$this->input->post('entry_date');
			$data['total_amount']=$this->input->post('total_amount1');	
			$data['total_vat']=$this->input->post('total_vat1');
			$data['total_vds']=$this->input->post('total_vds1');
			$data['total_receive']=$this->input->post('total_receive1');
			$data['vds_no'] = $this->input->post('vds_no');
			$data['user_id']=$this->session->userdata("user_id");
			$data1 = json_decode($this->input->post('allvds'));
			
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add Receive VDS,VDS no-'.$rvds;
				// echo "<pre>";
				// var_dump($data1);
				// die();
			 $vds_id=$this->Production_R_vds_model->addRVds($data);
			 $this->Log_model->tableInsert('log',$logItem);
		 	//$this->Vds_model->addVds($data);
		 	$vdsItem=array();
		 	if(isset($vds_id))
			{
		 		$i=0;
		 		foreach ($data1 as $val) {		
					 $vdsItem[$i]=array(
								
								'vds_id'   		  => $vds_id,
								'invoice_no'      => $val->invoice_item,
								'inv_amount'      => $val->inv_amount,
								'vat_amount'      => $val->vat_amount,
								'vds_amount'      => $val->deducted_vat,
								'receive_amount'  => $val->payment_amount,
								'branch_name'     => $val->branch_name,
								'bank_name'       => $val->bank_name,
								'account_code'    => $val->account_code,
								'deposit_serial'  => $val->deposit_serial,
								'entry_date' 	  => $this->input->post('entry_date'),
								'diposit_date' 	  => $this->input->post('receive_date'),
								'customer_id'     => $this->input->post('customer'),
								'inv_date'       => $val->inv_date,
									
								
						);
		 				$i++;
				}
					
		 		$this->Production_R_vds_model->addRVdsItem($vdsItem);
		 		redirect('Production_receive_vds/receiveVds','refresh');
		 	}
		 }

	}

	public function musok66print($id){
        
		$data['company']      = $this->Production_R_vds_model->getData();
		$data['vds_info']     =$this->Production_R_vds_model->getVdsinfoById($id);
		$data['vds_result']   =$this->Production_R_vds_model->getVdsDetails($id); 

		$this->load->view('production/vds/receive_vds/mushak66',$data);
	}
	

}