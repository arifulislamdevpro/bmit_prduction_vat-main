<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
            redirect('Auth');
        }
		$this->load->model('Dashboard_model');
	}
	public function index()
	{
		$data['title'] = 'Dashboard';
		$data['total_sales'] = $this->Dashboard_model->totalSales();
		$data['total_purchase'] = $this->Dashboard_model->totalPurchase();
		$data['total_customers'] = $this->Dashboard_model->totalCustomers();
		$data['total_suppliers'] = $this->Dashboard_model->totalSuppliers();
		$this->load->view('dashboard',$data);
	}
}
