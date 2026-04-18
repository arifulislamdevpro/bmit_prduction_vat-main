<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Production_ReceivableVoucher extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_ReceivableVoucher_model');
	}

	public function index()
	{
        $data['title']      = 'Receivable Voucher';
		$data['receive']=$this->Production_ReceivableVoucher_model->getRvoucher();	
		$this->load->view('reports/production/receivable/index',$data);
    }	
    
    public function add_payble(){
        $data['title']      = 'Receivable Voucher Add';
		$this->load->view('reports/production/receivable/add',$data);
    }
    public function add()
	{
        // echo '<pre>';
        // print_r($_POST);
        // Exit();
		$this->form_validation->set_rules('receivable_desc',"receivable_desc",'required');
		$this->form_validation->set_rules('challan_no','challan no','required');
		$this->form_validation->set_rules('challan_date','challan date','required');
		$this->form_validation->set_rules('execute_date',"execute date",'required');
		$this->form_validation->set_rules('receivable_amount','receivable_amount','required');
		$this->form_validation->set_rules('vat_amount','vat amount','required');
		
		
		if($this->form_validation->run()==FALSE){
			
			$data['title']      = 'Receivable Voucher Add';
			$this->load->view('reports/production/receivable/add',$data); 
		}
		else{
			$business_type=1;
			$receivable=array(
                'receivable_desc'=>$this->input->post('receivable_desc'),
				'challan_no'	=>$this->input->post('challan_no'),
				'challan_date'	=>$this->input->post('challan_date'),
				'execute_date'	=>$this->input->post('execute_date'),
				'receivable_amount'	=>$this->input->post('receivable_amount'),
				'vat_amount'	=>$this->input->post('vat_amount'),
				'user_id'   => $this->session->userdata("user_id"),
				'business_type' =>$business_type	
			);
            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Receivable Voucher Add';
			
			if($this->Production_ReceivableVoucher_model->addReceive($receivable))
			{
				$this->session->set_flashdata('message', 'Item Add successfully.');
                $this->Log_model->tableInsert('log',$logItem);
				return redirect('ProductionReport/Production_ReceivableVoucher','refresh');
			}
		}
	}
	
	
	}
