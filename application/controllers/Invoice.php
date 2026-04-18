<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		
		$this->load->model('Invoice_model');
	}

    function p_invoice_details($id)
	{
		$data['title'] = 'Service Item Invoice';
		$data['purchase_item']=$this->Invoice_model->purchaseOrderDetails($id);
		$data['supplier']=$this->Invoice_model->supplierDetails($id);
		$this->load->view('invoice/itemlist',$data);
		
	}

	public function ProductionBom($id){
		$data['title'] = 'Production BOM Invoice';
		$data['bomdetails']=$this->Invoice_model->BOMinfo($id);
		$data['bomCostdetails']=$this->Invoice_model->BOMcostInfo($id);
		$this->load->view('invoice/bomInvoice',$data);
	}

	public function TradingBom($id){
		$data['title'] = 'Trading BOM Invoice';
		$data['bomdetails']=$this->Invoice_model->BOMinfo($id);
		$data['bomCostdetails']=$this->Invoice_model->BOMcostInfo($id);
		$this->load->view('invoice/TbomInvoice',$data);
	}
	

	function wip_invoice($id)
	{
		
		$data['title'] = 'WIP Item Invoice';
		$data['production_item']=$this->Invoice_model->production_items($id);
		$this->load->view('invoice/production_item',$data);
		
	}


	function s_invoice_details($id)
	{
		$data['title'] = 'Service Item Invoice';
		$data['sales_item']=$this->Invoice_model->SalesDetails($id);


		$salesCustom=$this->Invoice_model->SalesCustom($id);
		$c_id= $salesCustom->customer_id;
		$sc_id= $salesCustom->sale_center_id;

		// var_dump($salesCustom->sale_center_id);
		// die;
		if(isset($c_id)){
			$data['customer']=$this->Invoice_model->customerDetails($c_id);

		}else{
			$data['customer']=$this->Invoice_model->SalesCenterDetails($sc_id);
		}

		$this->load->view('invoice/salesDetails',$data);
		
	}
	
}