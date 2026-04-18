
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_67 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Settings_model');
		$this->load->model('Production_Mushak_67_model');
				
	}

    public function musok67print($id){
        $data['title'] = 'Mushak 6.7';
        $data['company'] = $this->Settings_model->getData();
        $data['credit_result'] =$this->Production_Mushak_67_model->getProductionCreditDetails($id); 
        $this->load->view('reports/production/mushak/mushak67',$data);
    }

}