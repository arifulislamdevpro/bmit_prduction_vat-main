<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Payble91 extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Payble91_model');
	}

	public function index()
	{
        $data['title']      = 'Payble 9.1';
		$data['pays']=$this->Production_Payble91_model->getPay();	
		$this->load->view('reports/production/payble/index',$data);
    }	
    
    public function add_payble(){
        $data['title']      = 'Payble 9.1 Add';
		$this->load->view('reports/production/payble/add',$data);
    }

    public function add()
	{
        // echo '<pre>';
        // print_r($_POST);
        // Exit();
		
		$this->form_validation->set_rules('pay_type',"pay type",'required');
		$this->form_validation->set_rules('pay_amount','pay amount','required');
		$this->form_validation->set_rules('pay_date','pay date','required');
		
		
		if($this->form_validation->run()==FALSE){
			
			$data['title']      = 'Payble 9.1 Add';
			$this->load->view('reports/production/payble/add',$data); 
		}
		else{
			$business_type=1;
			$payble=array(
                'pay_amount'=>$this->input->post('pay_amount'),
				'pay_date'	=>$this->input->post('pay_date'),
				'pay_type'	=>$this->input->post('pay_type'),
				'user_id'   => $this->session->userdata("user_id"),
				'business_type' =>$business_type	
			);
            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Payble 9.1';
			
			if($this->Production_Payble91_model->addPay($payble))
			{
				$this->session->set_flashdata('message', 'Item Add successfully.');
                $this->Log_model->tableInsert('log',$logItem);
				return redirect('ProductionReport/Production_Payble91','refresh');
			}
		}
	}
	
	
	}
