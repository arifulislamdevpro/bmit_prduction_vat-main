
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Production_Mushak_610 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_mushak610_model');
		$this->load->model('Settings_model');
	}

    public function musok610print(){

        $newdate=trim($this->input->get('month'));
        $date = date("m-Y", strtotime($newdate));




        $date_array = explode("-", $date);       
        $data['start_date'] = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']   = date('Y-m-t', strtotime($data['start_date']));
            // $value['start_date'] = $date_array['1']."-".$date_array['0']."-01";
            // $value['end_date']   = date('Y-m-t', strtotime($value['start_date']));
        
        $data['company']      = $this->Settings_model->getData();
        $data['purchase']     =$this->Production_mushak610_model->getPurchase610($data['start_date'], $data['end_date']);
        $data['sales']        =$this->Production_mushak610_model->getSales610($data['start_date'], $data['end_date']);
        $this->load->view('reports/production/mushak/mushak610', $data);
        
    }
}