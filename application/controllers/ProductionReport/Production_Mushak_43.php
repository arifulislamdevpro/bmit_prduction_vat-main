
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_43 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_mushak43_model');
		$this->load->model('Settings_model');
		
	}



public function ReportView43($id){
       
          
        $data['item']         = $this->Production_mushak43_model->getMushak43Items($id);
      //  $data['unit']         = $this->Bom_model->getUnitDetailss($id);
        $data['materials']    = $this->Production_mushak43_model->getItemRaws($id);
        $data['costings']     = $this->Production_mushak43_model->getItemCostings($id);
        $data['company']      = $this->Settings_model->getData();
      //  var_dump($data['item']);
      //  die();
    $this->load->view('reports/production/mushak/mushak43', $data);
 }

}