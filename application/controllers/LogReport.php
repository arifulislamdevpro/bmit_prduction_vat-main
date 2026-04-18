<?php

use Mpdf\Tag\Input;

defined('BASEPATH') OR exit('No direct script access allowed');

class LogReport extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Log_model');
	}


	public function index()
	{
		$data['title']  = 'Log Report';
		$data['users'] = $this->Log_model->get_list_users(); 
		$this->load->view('reports/management/logreports',$data);
	}

	public function logdetails(){
		
        $date1 = $this->input->post('from');
        $date2 = $this->input->post('to');
        $user_id = $this->input->post('user_id');
        $alldata = $this->Log_model->get_datatables($date1,$date2,$user_id); 

        $data=array();
		$no =$_POST['start'];
		foreach($alldata as $result){
			$row = array();
			$row[] = ++$no;
			$row[] = $result->user_name;
			$row[] = $result->msg;
			$row[] = $result->log_date;
			$data[] = $row;
		}
        
        $output = array(
            "draw" => $this->input->post('draw'),
            "recordsTotal" => $this->Log_model->count_all(),
            "recordsFiltered" => $this->Log_model->count_filtered($date1,$date2,$user_id),
            "data" => $data,
        );
        //output to json format
        echo json_encode($output);
		
	}

	
}

