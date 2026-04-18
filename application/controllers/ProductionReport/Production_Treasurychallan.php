<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Treasurychallan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Treasurychallan_model');
	}

	public function index()
	{
        $data['title']      = 'Treasurry Challan';
		$data['challans']=$this->Production_Treasurychallan_model->getChalan();	
		$this->load->view('reports/production/treasurychallan/index',$data);
    }	
    
    public function add_challan(){
        $data['title']      = 'Treasurry Challan Add';
		$this->load->view('reports/production/treasurychallan/add',$data);
    }
	
    public function add()
	{
        // echo '<pre>';
        // print_r($_POST);
        // Exit();
		$this->form_validation->set_rules('t_challan_no',"Challan Number",'required');
		$this->form_validation->set_rules('t_account_code','Account Number','required');
		$this->form_validation->set_rules('t_amount','Amount','required');
		$this->form_validation->set_rules('t_date','Date','required');
		$this->form_validation->set_rules('t_type','Type','required');
		
		if($this->form_validation->run()==FALSE){
			$data['title']      = 'Treasurry Challan Add';
			$this->load->view('reports/production/treasurychallan/add',$data);
		}
		else{
			
			$challan=array(
                't_type'		=>$this->input->post('t_type'),
				't_challan_no'	=>$this->input->post('t_challan_no'),
				't_account_code'=>$this->input->post('t_account_code'),
                't_bank'		=>$this->input->post('bank_name'),
				't_branch'		=>$this->input->post('t_branch'),
				't_amount'		=>$this->input->post('t_amount'),
				't_date'		=>$this->input->post('t_date'),
				'execute_date'	=>$this->input->post('execute_date'),
				'user_id'       => $this->session->userdata("user_id"),
				'business_type' =>1	
			);
            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Tresurry challan in 9.1';
			
			if($this->Production_Treasurychallan_model->addChallan($challan))
			{
				$this->session->set_flashdata('message', 'Item Add successfully.');
                $this->Log_model->tableInsert('log',$logItem);
				return redirect('ProductionReport/Production_Treasurychallan','refresh');
			}
		}
	}
	
	
	}
