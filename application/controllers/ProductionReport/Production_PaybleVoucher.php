<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Production_PaybleVoucher extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_PaybleVoucher_model');
	}

	public function index()
	{
        $data['title']      = 'Payble Voucher';
		$data['pays']=$this->Production_PaybleVoucher_model->getPay();	
		$this->load->view('reports/production/payblevoucher/index',$data);
    }	
    
    public function add_payble(){
        $data['title']      = 'Payble Voucher Add';
		$this->load->view('reports/production/paybleVoucher/add',$data);
    }

    public function add()
	{
        // echo '<pre>';
        // print_r($_POST);
        // Exit();
		$this->form_validation->set_rules('payble_desc',"payble desc",'required');
		$this->form_validation->set_rules('challan_no','challan no','required');
		$this->form_validation->set_rules('challan_date','challan date','required');
		$this->form_validation->set_rules('execute_date',"execute date",'required');
		$this->form_validation->set_rules('payble_amount','payble amount','required');
		$this->form_validation->set_rules('vat_amount','vat amount','required');
		
		
		if($this->form_validation->run()==FALSE){
			
			$data['title']      = 'Payble Voucher Add';
			$this->load->view('reports/production/paybleVoucher/add',$data); 
		}
		else{
			$business_type=1;
			$payble=array(
                'payble_desc'	=>$this->input->post('payble_desc'),
				'challan_no'	=>$this->input->post('challan_no'),
				'challan_date'	=>$this->input->post('challan_date'),
				'execute_date'	=>$this->input->post('execute_date'),
				'payble_amount'	=>$this->input->post('payble_amount'),
				'vat_amount'	=>$this->input->post('vat_amount'),
				'user_id'   	=>$this->session->userdata("user_id"),
				'business_type' =>$business_type
			);
            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Payble Voucher Add';
			
			if($this->Production_PaybleVoucher_model->addPay($payble))
			{
				$this->session->set_flashdata('message', 'Item Add successfully.');
                $this->Log_model->tableInsert('log',$logItem);
				return redirect('ProductionReport/Production_PaybleVoucher','refresh');
			}
		}
	}
	
	
	}
