
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_68 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
        $this->load->model('Production_mushak_68_model');
        $this->load->model('Settings_model');
	}

    public function musok68print($id){
        $data['title'] ='Mushak 6.8';
        $data['company']      = $this->Settings_model->getData();
        $data['debitDetails']=$this->Production_mushak_68_model->getdetails($id);
        $this->load->view('reports/production/mushak/mushak68',$data);
    }
}