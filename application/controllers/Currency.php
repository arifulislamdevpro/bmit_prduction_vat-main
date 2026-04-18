<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Currency extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Currency_model');
	}


	public function index()
	{
		$data['title'] = 'Currency';
		$data['currency'] = $this->Currency_model->getCurrency();
		$this->load->view('gensettings/currency/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'currency Add';
        $this->load->view('gensettings/currency/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('currency_name', 'Enter currency Name ', 'required');
        $this->form_validation->set_rules('symbol', 'Enter Symbol ', 'required');
        
       

        if ($this->form_validation->run() == true)
        {
            $currency = array(
                 'currency_name' => $this->input->post('currency_name'),
                 'symbol'        => $this->input->post('symbol'),
                 'status'        => $this->input->post('status'),
                 'user_id'       => $this->session->userdata("user_id")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add currency';  
        }
        if (($this->form_validation->run() == true) && $this->Currency_model->insert($currency))
        {
           
            $this->session->set_flashdata('message', 'currency Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("currency",'refresh');
        }     
        else
        {  
            $data['title'] = 'currency Add';
            $this->load->view('gensettings/currency/add', $data); 
            
            //redirect("currency/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'currency Edit';
		$data['currency'] = $this->Currency_model->getCurrencyById($id);
		$this->load->view('gensettings/currency/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('currency_name', 'Enter currency Name ', 'required');
        $this->form_validation->set_rules('symbol', 'Enter Symbol', 'required');
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('currency_id');

        $currency = array(
                 'currency_name' => $this->input->post('currency_name'),
                 'symbol'        => $this->input->post('symbol'),
                 'status'        => $this->input->post('status'),
                 'user_id'       => $this->session->userdata("user_id"),
                 'updated_at'    => date("Y-m-d H:i:s")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update currency';  
    }

    if(($this->form_validation->run() == true) && $this->Currency_model->update($id,$currency))
    {
        $this->session->set_flashdata('message', 'currencys Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("currency",'refresh');
    }   
    else
    {  
       $this->edit($id);
    }
	}



	// public function delete($id)
	// {	
    //     $currency=array(
    //         'status'         => 1,
    //         // 'delete_date'   => date("Y-m-d H:i:s"),
    //         'id'            => $id
    //         );

    //         $logItem['log_date']    = date("Y-m-d H:i:s"); 
    //         $logItem['user_id']     = $this->session->userdata("user_id");
    //         $logItem['msg']         = 'Delete currency'; 

    //    if($this->Currency_model->delete($currency))
    //    {
    //      $this->session->set_flashdata('message', 'currency Deleted successfully.');
    //      $this->Log_model->tableInsert('log',$logItem);
    //      redirect("currency",'refresh');
    //     }
	// }
}
