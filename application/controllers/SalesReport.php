

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesReport extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		 
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Settings_model');
		$this->load->model('Sales_report_model');
		//$this->load->model('Production_sales_mushak63_model');
		
		
	}

    public function index(){
        $data['title'] 			= 'Sales Report';
        $data['itemss']= $this->Sales_report_model->getAllsalesItemss();
        // $data['saveDetails']= $this->Sales_report_model->getsave62();
		$this->load->view('reports/management/salesreport',$data);
    }

    public function ReportPrint(){
        $data['title'] 			= 'Sales Report';
        $date1 = $this->input->GET('month1');
        $date2 = $this->input->GET('month2');
        $data['date']	= $this->input->get('month');
        $newdate1		=date("Y-m-d",strtotime($date1));
        $newdate2		=date("Y-m-d",strtotime($date2));
        $id = $this->input->GET('item_id');

        // all
        $data['company']      = $this->Settings_model->getData();
        if($id == 'all'){
            $lists1 = $this->Sales_report_model->getAllItems1($newdate1, $newdate2);
            $lists2 = $this->Sales_report_model->getSalesCenter1($newdate1,$newdate2);
		}
		else{
            $lists1 = $this->Sales_report_model->getAllItems($id,$newdate1, $newdate2);
            $lists2 = $this->Sales_report_model->getSalesCenter($id, $newdate1,$newdate2);
		}

        $result = array_merge($lists1,$lists2);
        usort($result, function($a, $b) {
            return new DateTime($a['cdate']) <=> new DateTime($b['cdate']);
         });
        //  echo"<pre>";
        //  var_dump($lists1);
        //  die;
        $data['results'] = $result;
    
        $data['price'] = $this->Sales_report_model->getFinishedItemUnitPrice($id);
        $this->load->view('reports/management/salesreportview', $data);
    }







}