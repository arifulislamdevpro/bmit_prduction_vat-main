
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_sales extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_sales_model');
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Inventory_stock_model');
		
	}
	
	public function getChartSales(){
		$data = $this->Production_sales_model->getChartSales();
		//echo $data[0];
		//$values = implode(" ", $data);
		// echo '<pre>';
		// print_r($data[0]['Jan']);
		// var_dump($data[0]);
		// die;
    	echo json_encode($data[0]);
	}

	//Local Sales
    public function localSales()
	{
		$data['title'] 			= 'Local Sales';
		$data['sales']=$this->Production_sales_model->getSales();
		$this->load->view('production/sales/local/index',$data);
	}

	public function AddLocalsales()
	{
		$data['title'] 			= 'Local Sales Add';
		$data['customer']=$this->Common_model->getAllCustomers();
		$data['lastid']=$this->Production_sales_model->getLastSalesId();
		$data['items']=$this->Common_model->getAllItems();
		$this->load->view('production/sales/local/add',$data);
	}

	public function getSalesProductsNameLocal($term)
	{
		$data = $this->Production_sales_model->getSalesProductsNameLocal($term);
		echo json_encode($data);	
	}
    public function getSalesProductLocal($id)
    {
		
		$data['items']=$this->Production_sales_model->getSalesItemsByIdLocal($id);
		// echo "<pre>";
		echo json_encode($data);
    }

	function add_local_sales()
		{
			// echo "<pre>";
			// var_dump($_POST);
			// die();
			
			$last_invo=$this->Invoice_model->getLastInvoiceID();
			$sinv= "SO-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);
			$schallan= "SC-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);

			 $this->form_validation->set_rules('customer','Customer Name','required');
			// $this->form_validation->set_rules('sales_date','Sales Date','required');

			if($this->form_validation->run() == true)
			{
				$data['customer_id']=$this->input->post('customer');
				$data['date'] =$this->input->post('sales_date');
				$data['total_vat']=$this->input->post('vat_total');	
				$data['grand_total']=$this->input->post('grandTotal');	
				$data['total_sd']=$this->input->post('sd_total');	
				$data['total_discount']=$this->input->post('dis_total');	
				$data['notes']=$this->input->post('comments');
				$data['destination']=$this->input->post('destination');	 
				$data['vehicle_info']=$this->input->post('vehicle_info');		 
				$data['user_id']=$this->session->userdata("user_id");
				$data['sales_invoice']=$sinv;
				$data['s_challan']=$schallan;
				$data['sales_type']= '1';
				$data['trans_type']= 'corporate';
				$data['sales_category']= '1';
				
				$customer_details = $this->Common_model->getCustomerDetails($data['customer_id']);
				$data1 = json_decode($this->input->post('temptext'));
				$sales_id=$this->Production_sales_model->addSales($data);

				$logItem['log_date']=date("Y-m-d H:i:s"); 
				$logItem['user_id']=$this->session->userdata("user_id");
				$logItem['msg']='Add local sales, sales invoice no'.'-'.$sinv;
				
				$this->Log_model->tableInsert('log',$logItem);

				$salesItem=array();
			    $pitemstock=array();

                // echo '<pre>';
				// var_dump($data1);
				// die();


			if(isset($sales_id))
			{
				$i=0;
				foreach ($data1 as $val) {
					$item_id = $val->item_id;
					/***
					 * get last row exist based on item_id 
					 */
					$item_stock = $this->Inventory_stock_model->getStockLastRow($item_id);
					$prev_stock = 0;
					if(!empty($item_stock)){
						$current_stock = $item_stock->current_stock;
						$prev_stock = $current_stock;
					} 
							$pitemstock[$i] = array(
								'item_id' 		=> $item_id,
								'sales_id'	    => $sales_id,
								'prev_stock'	=> $prev_stock,
								'current_stock'	=> ($prev_stock - $val->qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'qty'			=> $val->qty,
								'action'		=> 'decrement',
								'user_id'       =>$this->session->userdata("user_id")

							);
							//discount_rate":discount_rate,"discount_amount":discount_amount
							$salesItem[$i]=array(
								'item_id' 			=> $val->item_id,
								'sales_id'		 	=> $sales_id,
								'trans_type'        => 'corporate',
								'qty'			 	=> $val->qty,
								'rate'				=> $val->rate,
								'vat_amount' 		=> $val->vat_amount,
								'sd_rate'		 	=> $val->sd_rate,
								'sprice_after_discount' => $val->sprice_after_discount,
								'sd_amount'		 	=> $val->sd_amount,
								't_amount' 			=> $val->t_amount,
								'vatable_value' 	=> $val->vatable_value,
								'vds'      			=> $val->vds,
								'amount' 			=> $val->amount_w_sd,
								'vat_type'			=> $val->vat_type,
								'vat_rate' 			=> $val->vat_r,
								'sales_date'		=>$this->input->post('sales_date'),
								'discount_rate'		=>$val->discount_rate,
								'discount_amount'	=>$val->discount_amount,
								'hscode_id'	        =>$val->hsid,

							);
							// echo '<pre>';
							// var_dump($salesItem);
							// die();
							$addInvoice=array(
								'invoice_no'   =>   $sinv, 
								'sales_id'     =>   $sales_id,
								'sales_amount' =>   $this->input->post('grandTotal'),
								'invoice_date' =>   date('Y-m-d'),
							);
							// echo '<pre>';
							// var_dump($addInvoice);
							// die();
						$i++;
				}

				$this->Inventory_stock_model->addStockItem($pitemstock);
				$this->Production_sales_model->addSalesItems($salesItem);
				$this->Production_sales_model->saveInvoice($addInvoice);
				
				redirect('Production_sales/localSales','refresh');
			}
		}
	}








	//Foreign Sails

    public function foreignSales()
	{
		$data['title'] 			= 'Foreign Sales';
		$data['sales']=$this->Production_sales_model->getFoSales();
		$this->load->view('production/sales/foreign/index',$data);
	}

	public function AddForeignsales()
	{
		$data['title'] 			= 'Foreign Sales Add';
		$data['customer']=$this->Common_model->getAllCustomers();
		$data['lastid']=$this->Production_sales_model->getLastSalesId();
		$data['items']=$this->Common_model->getAllItems();
		$data['country']=$this->Common_model->getAllCountries();
		$data['custom_house']=$this->Common_model->getAllcustoms();
		$data['cpccode']=$this->Common_model->getCpccode();
		$this->load->view('production/sales/foreign/add',$data);
	}
    
	public function getProductsNameForeignSales($term)
	{
		$data = $this->Production_sales_model->getProductsNameForeignSales($term);
		echo json_encode($data);	
	}

	public function getProductUseNameForeignSales($id)
    {
		
		$data['items']=$this->Production_sales_model->getItemsByIdForeign($id);
		// echo "<pre>";
		echo json_encode($data);
    }

	function add_foreign_sales()
	{
		// echo '<pre>';
		// var_dump($_POST);
		// exit();

		
		$last_invo=$this->Invoice_model->getLastInvoiceID();
		$sFchallan= "SFC-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);
		$sinv= "SO-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);

		$this->form_validation->set_rules('customer','Customer Name','required');
		$this->form_validation->set_rules('sales_date','Sales Date','required');

		if($this->form_validation->run() == true)
		{
			$data['customer_id']=$this->input->post('customer');
			$data['date'] =$this->input->post('sales_date');	
			//$data['total_tax']=$this->input->post('totalTax');	
			$data['grand_total']=$this->input->post('grandTotal');
			$data['total_discount']=$this->input->post('total_discount');	
			$data['notes']=$this->input->post('comments');	 		 
			$data['foreign_sales_type']=$this->input->post('foreign_sales_type');	 
			$data['lc_no']=$this->input->post('lc_no');	 
			$data['lc_date']=$this->input->post('lc_date');	 
			$data['custom_house']=$this->input->post('custom_house');	 
			$data['country']=$this->input->post('country');	 
			$data['destination']=$this->input->post('destination');	 
			$data['vehicle_info']=$this->input->post('vehicle_info');
			$data['boe_item_no']=$this->input->post('bin_no');
			$data['data_source']=$this->input->post('data_source');
			$data['cpc_code_id']=$this->input->post('cpc_code_id');
			$data['vehicle_type']=$this->input->post('vehicle_type'); 
			$data['boe_number']=$this->input->post('boe_number'); 
			$data['boe_date']=$this->input->post('boe_date'); 
			// $data['cpc_code_id']=$this->input->post('cpc_code'); 
			$data['sales_invoice']=$sinv;	 
			$data['s_challan']=$sFchallan;
			$data['user_id']=$this->session->userdata("user_id");
			$data['sales_type']= '1';
			$data['sales_category']= '2';
			$data['trans_type']= 'corporate';
			$data['foreign_sales_type']=$this->input->post('foreign_sales_type');//Direct//Indirect
			$customer_details = $this->Common_model->getCustomerDetails($data['customer_id']);
			$data1 = json_decode($this->input->post('temptext'));

			$sales_id=$this->Production_sales_model->addSales($data);

			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add Foreign Sales, sales invoice no'.'-'.$sinv;

			$this->Log_model->tableInsert('log',$logItem);



		// echo '<pre>';
		// var_dump($data);
		// exit();
		if(isset($sales_id))
		{
			$i=0;
			foreach ($data1 as $val) {
				$item_id = $val->item_id;
				/***
				 * get last row exist based on item_id 
				 */
				$item_stock = $this->Inventory_stock_model->getStockLastRow($item_id);
				$prev_stock = 0;
				if(!empty($item_stock)){
					$current_stock = $item_stock->current_stock;
					//$prev_stock = $current_stock;
				} 
						$pitemstock[$i] = array(
							'item_id' 		=> $item_id,
							'sales_id'	    => $sales_id,
							'prev_stock'	=> $prev_stock,
							'current_stock'	=> ($current_stock - $val->qty),
							'u_date'		=> date('Y-m-d H:i:s'),
							'qty'			=> $val->qty,
							'action'		=> 'decrement',
							'user_id'       =>$this->session->userdata("user_id")
						);

						$salesItem[$i]=array(
							'item_id' => $val->item_id,
							'sales_id' => $sales_id,
							'qty' => $val->qty,
							'rate' => $val->rate,
							'vds' =>0,
							'vat_amount' => $val->vat_amount,
							'sd_amount' => $val->sd_amount,
							't_amount' => $val->amount,
							'vatable_value' => $val->vatable_value,
							'amount' => $val->amount_w_sd,
							//'vat_type' => $val->vat_type,
							'sales_date'=>$this->input->post('sales_date'),
							'discount_rate'		=>$val->discount_rate,
							'discount_amount'	=>$val->discount_amount,
							'hscode_id' =>$val->hsid,
						);
						// echo '<pre>';
						// var_dump($salesItem);
						// die();
						$addInvoice=array(
							'invoice_no'   =>  $sinv, 
							'sales_id'     =>   $sales_id,
							'sales_amount' =>   $this->input->post('grandTotal'),
							'invoice_date' =>   date('Y-m-d'),
						);
						// echo '<pre>';
						// var_dump($addInvoice);
						// die();
					$i++;
			}

			$this->Inventory_stock_model->addStockItem($pitemstock);
			$this->Production_sales_model->addSalesItems($salesItem);
			$this->Production_sales_model->saveInvoice($addInvoice);
			// if($this->Sales_model->saveInvoice($addInvoice))
			// 	{
			// 		redirect('invoice/invoice_details/'.$sales_id);
			// 	}
			
			redirect('Production_sales/foreignSales','refresh');
		}
	}
}



}