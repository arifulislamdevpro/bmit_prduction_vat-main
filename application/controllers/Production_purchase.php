<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_purchase extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_purchase_model');
		$this->load->model('Opening_stock_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Supplier_model');
	}

	public function getChartPurchase(){
		$data = $this->Production_purchase_model->getChartPurchase();
		// echo '<pre>';
		// var_dump($data);
		// die;
    	echo json_encode($data);
	}

	public function index()
	{
		$data['title'] = 'Foreign Purchase';
		$data['purchase'] = $this->Production_purchase_model->getFPurchase();
		$this->load->view('production/purchase/foreign/index', $data);
	}


	public function getfRawHscodeImport($term,$calculation_year)
    {
		
    	$data = $this->Production_purchase_model->getfRawHscodeImport($term,$calculation_year);
    	echo json_encode($data);
	}


	public function getRawProductUseNameallforeign($id)
    {
		
    	$data['items']=$this->Production_purchase_model->getRawItemByIdallProductionforeign($id);
		echo json_encode($data);
    }


	public function foreignAdd()
	{	
        $data['title'] 			= 'Foreign Purchase Add';
        $data['supplier'] 		= $this->Common_model->getAllSupplier();
		$data['customs'] 		= $this->Common_model->getAllcustoms();
        $data['cpccode'] 		= $this->Common_model->getAllCpccode();
        $data['countries'] 		= $this->Common_model->getAllCountries();
		$data['calculatedyear']	= $this->Common_model->getcalculatedyear();
        $this->load->view('production/purchase/foreign/add', $data);
	}

	public function production_foreign_purchase_add()
	{
		// echo "<pre>";
		// var_dump($_POST);
		// die();
		
		$this->form_validation->set_rules('supplier','Supplier Name','required');
        $this->form_validation->set_rules('vendor_invoice','Bill of entry','required');
        $this->form_validation->set_rules('lc_no','LC Number','required');
        $this->form_validation->set_rules('purchase_date','Chalan Date','required');


		$last_invo = $this->Production_purchase_model->getLastPInvocieID();
		$pinv = "PO-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
        if($this->form_validation->run()== true)
        {
			
        	$data['supplier_id']			=$this->input->post('supplier');	
			$data['chalan_date'] 			= $this->input->post('purchase_date');	
			$data['purchase_type'] 			=1; //1=production
			$data['purchase_category'] 		=2; //2=foreign
			$data['entry_date'] 			= $this->input->post('entry_date');	
			$data['lc_date'] 				= $this->input->post('lc_date');	
			$data['lc_no'] 					= $this->input->post('lc_no');	
			$data['total_tax']				=$this->input->post('taxTotal1');	
			$data['grand_total']			=$this->input->post('grandTotal');	
			$data['vendor_invoice']			=$this->input->post('vendor_invoice');	
			$data['notes']					=$this->input->post('largeArea');	
			$data['user_id']				=$this->session->userdata("user_id");
			$data['data_source'] 			= $this->input->post('data_source');	
			$data['cpc_code_id'] 			= $this->input->post('cpc_code');
			$data['p_invoice_no'] 			= $pinv;
			$data['custom_house'] 			= $this->input->post('custom_house');
			$data['country_origin'] 		= $this->input->post('country_origin');
			$data['user_id']                =$this->session->userdata("user_id");

			$supplier_details 				= $this->Supplier_model->getSupplierDetails($data['supplier_id']);
			$data1 = json_decode($this->input->post('allpurchase'));

				// echo "<pre>";
				// var_dump($data);
				// die();

				$logItem['log_date']	=date("Y-m-d H:i:s"); 
				$logItem['user_id']		=$this->session->userdata("user_id");
				$logItem['msg']			='Foreign purchase invoice no'.'-'.$pinv;

				$this->Log_model->tableInsert('log',$logItem);

			$purchase_id=$this->Production_purchase_model->addPurchase($data);
			$purchaseItem=array();
			$pitemstock=array();
			// print_r($data1);
			// exit(1);
			if(isset($purchase_id))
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
								'purchase_id'	=> $purchase_id,
								'entry_rate'	=> $val->rate,
								'prev_stock'	=> $prev_stock,
								'current_stock'	=> ($prev_stock + $val->qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'qty'			=> $val->qty,
								'action'		=> 'increment',
								'user_id'       =>$this->session->userdata("user_id")

							);

							$purchaseItem[$i]=array(
								'item_id' 		=> $val->item_id,
								'purchase_id' 	=> $purchase_id,
								'qty' 			=> $val->qty,
								'boe_item_no' 	=> $val->boe_item_no,
								'rate' 			=> $val->rate,
								'tax_amount' 	=> $val->itemVatTk,
								'amount' 		=> $val->amount,
								'item_sd' 		=> $val->sd,
								'sd_amount' 	=> $val->sd_total,
								'item_tax' 		=> $val->tax,
								'accessAmount' 	=> $val->accessAmount,
								'rd_amount' 	=> $val->rd_total,
								'cd_amount' 	=> $val->cd_total,
								'ait_amount' 	=> $val->ait_total,
								'at_amount' 	=> $val->at_total,
								'vds' 			=> 0,
								'hs_code' 		=> $val->hs_code,
								'hs_code_id'    => $val->hs_code_id,
								't_amount'      => $val->t_amount,
								'vat_type' 		=> $val->vat_type,
								'rebate' 		=> $val->rebate,
								'purchase_date' => $this->input->post('purchase_date'),
								'entry_date' 	=> $this->input->post('entry_date'),
								'item_at' 		=> $val->at,
								'item_ait' 		=> $val->ait,
								'item_rd' 		=> $val->rd,
								'item_cd' 		=> $val->cd,
								'vatable_Value' => $val->vatable_Value
							);
						
						$i++;
				}

				$this->Inventory_stock_model->addStockItem($pitemstock);
				$this->Production_purchase_model->addPurchaseItem($purchaseItem);
				redirect('Production_purchase','refresh');
			
			}
		}
	}

////////////////////////////////foreign END///////////////////////////////////////////////////////////





////////////////////////////////Local START///////////////////////////////////////////////////////////

	public function production_local_purchase()
	{
		$data['title'] 		= 'Local Purchase';
		$data['purchase'] 	= $this->Production_purchase_model->getLPurchase();
		//$data['purchase'] 	= $this->Production_purchase_model->get_all_data();
		$this->load->view('production/purchase/local/index', $data);
	}
	
	//Server Side Start
	public function LPdetails(){
		$alldata = $this->Production_purchase_model->make_datatables();
		
    	$data=array();
		 $no =$_POST['start'];
		foreach($alldata as $result){
			$row = array();
			$row[] = ++$no;
			$row[] = $result->p_invoice_no;
			$row[] = $result->supplier_id;
			$data[] = $row;
		}
		$output = array(
			// "draw" =>intval($_POST["draw"]),
			"recordsTotal" =>$this->Production_purchase_model->get_all_data(),
			"recordsFiltered" =>$this->Production_purchase_model->get_filtered_data(),
			"data" =>$data,
		);
		
		echo json_encode($output);
		//$this->output->set_content_type('application/json')->set_output(json_encode($output));
	}
	//Server Side End


	public function getfRawHscodeLocal($term,$calculation_year)
    {
    	$data = $this->Production_purchase_model->getlRawHscodeImport($term,$calculation_year);
    	echo json_encode($data);
	}


	public function getRawProductUseNameallLocal($id)
    {
    	$data['items']=$this->Production_purchase_model->getRawItemByIdallLocal($id);
		echo json_encode($data);
    }


	public function localAdd()
	{
		$data['title'] 			= 'local Purchase Add';
		$data['lastid']			= $this->Production_purchase_model->getLastTradingLocalPurchaseID();
        $data['supplier'] 		= $this->Common_model->getAllSupplier();
		$data['calculatedyear']	= $this->Common_model->getcalculatedyear();
        $this->load->view('production/purchase/local/add', $data);
	}
	

    public function production_local_purchase_add()
	{
		// echo "<pre>";
		// var_dump($_POST);
		// die();
		$this->form_validation->set_rules('supplier','Supplier Name','required');
		//$this->form_validation->set_rules('vendor_invoice','Chalan No','required|is_unique[purchase.vendor_invoice]');
		$this->form_validation->set_rules('purchase_date','Chalan Date','required');

		$last_invo = $this->Production_purchase_model->getLastPInvocieID();
		$pinv = "PO-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);

        if($this->form_validation->run()== TRUE)
        {
        	$data['supplier_id']		=$this->input->post('supplier');	
			$data['chalan_date'] 		= $this->input->post('purchase_date');	
			$data['purchase_type'] 		=1; //1=production
			$data['purchase_category'] 	=1; //1=local	
			$data['entry_date'] 		=$this->input->post('entry_date');	
			$data['total_tax']			=$this->input->post('taxTotal1');	
			$data['grand_total']		=$this->input->post('grandTotal');	
			$data['vendor_invoice']		=$this->input->post('vendor_invoice');	
			$data['notes']				=$this->input->post('largeArea');	
			$data['user_id']			=$this->session->userdata("user_id");
			$data['p_invoice_no'] 		=$pinv;
			$supplier_details 			= $this->Supplier_model->getSupplierDetails($data['supplier_id']);
			
			$data1 = json_decode($this->input->post('allpurchase'));

			$logItem['log_date']	=date("Y-m-d H:i:s"); 
			$logItem['user_id']		=$this->session->userdata("user_id");
			$logItem['msg']			='local purchse invoice no'.'-'.$pinv;
			$this->Log_model->tableInsert('log',$logItem);

			$purchase_id=$this->Production_purchase_model->addPurchase($data);

			// var_dump($purchase_id);
			// exit;

			$purchaseItem=array();
			$pitemstock=array();

			if(isset($purchase_id))
			{

				$i=0;
				foreach ($data1 as $val) {
					$item_id = $val->item_id;
					/***
					 * get last row exist based on item_id 
					 */
					$open_stock = $this->Opening_stock_model->getOpenStock($item_id);
					$item_stock = $this->Inventory_stock_model->getStockLastRow($item_id);
					// var_dump($item_stock);
			        // exit;
					$prev_stock = $open_stock->closing_quantity;
					if(!empty($item_stock)){
						$current_stock 	= $item_stock->current_stock;
						$prev_stock 	= $current_stock;
					} 
							$pitemstock[$i] = array(
								'item_id' 		=> $item_id,
								'purchase_id'	=> $purchase_id,
								'entry_rate'	=> $val->rate,
								'prev_stock'	=> $prev_stock,
								'current_stock'	=> ($prev_stock + $val->qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'qty'			=> $val->qty,
								'action'		=> 'increment',
								'user_id'       =>$this->session->userdata("user_id")
							);

							$purchaseItem[$i]=array(
								'item_id'       => $val->item_id,
								'purchase_id'   => $purchase_id,
								'qty'           => $val->qty,
								'rate'          => $val->rate,
								'tax_amount'    => $val->itemVatTk,
								'item_sd'       => $val->sd,
								'sd_amount'     => $val->sd_amount,
								'item_tax'      => $val->tax,
								'accessAmount'  => $val->accessAmount,
								'hs_code'       => $val->hs_code,
								'hs_code_id'    => $val->hs_code_id,
								'vat_type'      => $val->vat_type,
								'purchase_date' => $this->input->post('purchase_date'),
								'entry_date' 	=> $this->input->post('entry_date'),
								'vds'      		=> $val->vds,
								'rebate'      	=> $val->rebate,
								'vatable_Value' => $val->vatable_Value,
								't_amount'      => $val->t_amount,
	
							);
						$i++;
				}
				// var_dump($pitemstock);
			    // exit;

				$this->Inventory_stock_model->addStockItem($pitemstock);
				

				$this->Production_purchase_model->addPurchaseItem($purchaseItem);
				redirect('Production_purchase/production_local_purchase','refresh');
			}
			
		}
		else{
			
			redirect('Production_purchase/localAdd');
			
		}
	}


////////////////////////////////Local END///////////////////////////////////////////////////////////

////////////////////////////////Service start///////////////////////////////////////////////////////////
public function service()
{
	$data['title']       = 'Service Purchase';
	$data['purchase']    =$this->Production_purchase_model->getServicePurchase();
	$this->load->view('production/purchase/service/index',$data);
}


public function serviceAdd()
{
	$data['title']          = 'Service Purchase Add';
	$data['supplier']		=$this->Common_model->getAllSupplier();
	$data['lastid']			=$this->Production_purchase_model->getLastPurchaseID();
	$data['calculatedyear'] =$this->Common_model->getcalculatedyear();
	$this->load->view('production/purchase/service/add',$data);
}
public function getRawServiceCodes($term,$calculation_year)
{
	$data = $this->Production_purchase_model->getRawServiceCodes($term , $calculation_year);
	echo json_encode($data);
}
public function getRawProductUseNameall($id)
{
	$data['items']=$this->Production_purchase_model->getRawItemByIdall($id);
	echo json_encode($data);
}
public function production_service_purchase_add()
{

	 $this->form_validation->set_rules('supplier','Supplier Name','required');
	// // $this->form_validation->set_rules('vendor_invoice','Chalan No','required|is_unique[purchase.vendor_invoice]');
	// $this->form_validation->set_rules('vendor_invoice','Chalan No','required');
	// $this->form_validation->set_rules('purchase_date','Chalan Date','required');
	$last_invo = $this->Production_purchase_model->getLastPInvocieID();
	$pinv = "SER-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
	if($this->form_validation->run()== true)
	{
		$data['supplier_id']			=$this->input->post('supplier');
		$data['chalan_date'] 			= $this->input->post('purchase_date');
		$data['purchase_type'] 			=1; //1=Production
		$data['purchase_category'] 		=3; //3=service
		$data['entry_date'] 			=$this->input->post('entry_date');
		$data['total_tax']				=$this->input->post('taxTotal1');
		$data['grand_total']			=$this->input->post('grandTotal');
		$data['vendor_invoice']			=$this->input->post('vendor_invoice');
		$data['notes']					=$this->input->post('largeArea');
		$data['user_id']				=$this->session->userdata("user_id");
		$data['p_invoice_no'] 			= $pinv;
		$data['user_id']				=$this->session->userdata("user_id");
		$supplier_details 				=$this->Common_model->getSupplierDetails($data['supplier_id']);
		$data1 							= json_decode($this->input->post('allpurchase'));
		// var_dump($data1);
		// die();
		$purchase_id					=$this->Production_purchase_model->addPurchase($data);
		$logItem['log_date']			=date("Y-m-d H:i:s");
		$logItem['user_id']				=$this->session->userdata("userId");
		$logItem['msg']					='Add service purchase';
		$this->Log_model->tableInsert('log',$logItem);
		$purchaseItem=array();
		if(isset($purchase_id))
		{
			$i=0;
			foreach ($data1 as $val){
				$item_id = $val->item_id;
						$purchaseItem[$i]=array(
							'item_id'       => $item_id,
							'purchase_id'   => $purchase_id,
							'qty'           => $val->qty,
							'rate'          => $val->rate,
							'tax_amount'    => $val->itemVatTk,
							'item_sd'       => $val->sd,
							'sd_amount'     => $val->sd_amount,
							'item_tax'      => $val->tax,
							'accessAmount'  => $val->accessAmount,
							// 'service_code'  => $val->hs_code,
							'hs_code'       => $val->hs_code,
							'hs_code_id'    => $val->hs_code_id,
							'vat_type'      => $val->vat_type,
							'purchase_date' => $this->input->post('purchase_date'),
							'entry_date'    => $this->input->post('entry_date'),
							'vds'           => $val->vds,
							'rebate'        => $val->rebate,
							'vatable_Value' => $val->vatable_Value,
							't_amount'      => $val->t_amount,
						);
					$i++;
					}
			// var_dump($purchaseItem);
			// die();
			$this->Production_purchase_model->addPurchaseSItem($purchaseItem);
			redirect('Production_purchase/service','refresh');
		}
	}
	else{
		echo 'Data not inserted.';	
		redirect('Production_purchase/serviceAdd');
		
		
	}
}




}







	

