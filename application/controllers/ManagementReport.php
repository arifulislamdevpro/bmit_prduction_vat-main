

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ManagementReport extends CI_Controller {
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
		$this->load->model('Management_report_model');
		//$this->load->model('Production_sales_mushak63_model');
		
		
	}

//Purchase Report

    public function PurchaseReport(){
        $data['title'] 			= 'Purchase Report';
        $data['suppliers']= $this->Management_report_model->getAllPurchasesupplier();
        $data['company']      = $this->Settings_model->getData();

        $this->load->view('reports/management/purchasereport', $data);
    }

    public function itemsPurchase(){
        $data= $this->Management_report_model->getAllPurchaseItems();
        echo json_encode($data);
    }

    public function getPurItembyId($supp){
        $data= $this->Management_report_model->AllSuppPurchaseItems($supp);
        echo json_encode($data);
    }

    public function PurchaseReportAll($mon1,$mon2){

        $data = $this->Management_report_model->getAllPurItems1($mon1, $mon2);

        echo json_encode($data);

    }

    public function PurchaseReportSupp($mon1, $mon2, $supp){
        $data = $this->Management_report_model->getPurchaseSuppItems($mon1, $mon2, $supp);
        echo json_encode($data);
    }


    public function PurchaseReportD($mon1,$mon2,$item){

            $data = $this->Management_report_model->getPurchaseItems($mon1, $mon2, $item);

            echo json_encode($data);

    }

    public function PurchaseReportSuppItem($mon1, $mon2, $supp, $item){

        $data = $this->Management_report_model->getPurchaseSSuppSItems($mon1, $mon2, $supp, $item);
        echo json_encode($data);
    }




//Sales Report

    public function SalesReport(){
        $data['title'] 		  = 'Sales Report';
        $data['customers']    = $this->Management_report_model->getAllSalesCustomer();
        $data['company']      = $this->Settings_model->getData();
		$this->load->view('reports/management/salesreport',$data);
    }

    public function itemsSales(){
        $data= $this->Management_report_model->getAllSalesItems();
        echo json_encode($data);
    }

    public function getSalesItembyId($supp){
        $data= $this->Management_report_model->AllCustSalesItems($supp);
        echo json_encode($data);
    }

    public function SalesReportAll($mon1,$mon2){

        $data = $this->Management_report_model->getAllSalesItems1($mon1, $mon2);

        echo json_encode($data);

    }

    
    public function SalesReportD($mon1,$mon2,$item){

        $data = $this->Management_report_model->getSalesItems($mon1, $mon2, $item);

        echo json_encode($data);

    }

    public function SalesReportCust($mon1, $mon2, $cust){
        $data = $this->Management_report_model->getSalesCustItems($mon1, $mon2, $cust);
        echo json_encode($data);
    }

    
    public function SalesReportCustItem($mon1, $mon2, $cust, $item){

        $data = $this->Management_report_model->getSalesCustoItems($mon1, $mon2, $cust, $item);
        echo json_encode($data);
    }

}