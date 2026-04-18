<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesCenterReport extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Sales_center_received_model');

		
	}


public function index(){
    $data['title'] 	= 'All Reports';
       
    $this->load->view('reports/production/621index',$data);
}
}