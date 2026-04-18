
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesCenterTransfer extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Sales_center_transfer_model');
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Settings_model');
		$this->load->model('Sc_sales_model');
		$this->load->model('Production_sales_model');
		
	}


	//Local Sales
    public function index()
	{
		$data['title'] 	= 'Transfer To Sales Center';
		$id = $this->session->userdata("user_id");

		if($id ==1){
			$data['sale_center']	=$this->Sales_center_transfer_model->getAlSaleCenter();
		}
		else{
			$data['sale_center']	=$this->Sales_center_transfer_model->getSaleCenter($id);
		}
		$this->load->view('sale_center/sc_transfer/index',$data);
	}

	public function Add()
	{
		$data['title'] 			= 'New Transfer';
		$data['sale_centers']	=$this->Sales_center_transfer_model->getAllSaleCenter();
		$data['lastid']			=$this->Sales_center_transfer_model->getLastSalesId();
		$data['items']			=$this->Common_model->getAllItems();
		$this->load->view('sale_center/sc_transfer/add',$data);
	}

	public function getSalesProductsNameLocal($term)
	{
		$data = $this->Sales_center_transfer_model->getSalesProductsNameLocal($term);
		echo json_encode($data);	
	}
    public function getSalesProductLocal($id)
    {
		$data['items']=$this->Sales_center_transfer_model->getSalesItemsByIdLocal($id);
		// echo "<pre>";
		echo json_encode($data);
    }

	function store()
		{
			// echo "<pre>";
			// var_dump($_POST);
			// die();
			
			$last_invo	=$this->Invoice_model->getLastInvoiceID();
			$last_Challan	=$this->Sales_center_transfer_model->getLastChallanID();
			$sinv		= "SO-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);
			$schallan	= "SC-".date('Ymd')."-".sprintf('%04d',intval($last_Challan)+1);

			 $this->form_validation->set_rules('sale_center_id','Sale Center','required');
			// $this->form_validation->set_rules('sales_date','Sales Date','required');
			
			if($this->form_validation->run() == true)
			{
				$data['sale_center_id']	=$this->input->post('sale_center_id');
				$data['issue_date'] 	=$this->input->post('issue_date');	
				$data['issue_time'] 	=$this->input->post('issue_time');	
				$data['grand_total']	=$this->input->post('grandTotal');		
				$data['notes']			=$this->input->post('comments'); 
				$data['vehicle_info']	=$this->input->post('vehicle_info');		 
				$data['user_id']		=$this->session->userdata("user_id");
				$data['sales_invoice']	=$sinv;
				$data['s_challan']		=$schallan;


				//$customer_details 	= $this->Common_model->getSalesCenterDetails($data['sc_sales_id']);
				$data1 				= json_decode($this->input->post('temptext'));
				$sc_transfer_id		=$this->Sales_center_transfer_model->addTransSales($data);

			
				$logItem['log_date'] =date("Y-m-d H:i:s"); 
				$logItem['user_id']	 =$this->session->userdata("user_id");
				$logItem['msg']		 ='Add local sales, sales invoice no'.'-'.$sinv;
				
				$this->Log_model->tableInsert('log',$logItem);

				$salesItem=array();
			    $pitemstock=array();
				$salestable= array();
				$saleItems= array();



			if(isset($sc_transfer_id))
			{
				$i=0;
				foreach ($data1 as $val) {
					$item_id = $val->item_id;

					// Insert Into Sale Transfer Item (sc_transfer_item) in table 
					$transferItem[$i]=array(
						'sc_transfer_id' => $sc_transfer_id,
						'item_id' 		 => $val->item_id,
						'hs_code_id'	 => $val->hs_code_id,
						'rate'			 => $val->rate,
						'qty'			 => $val->qty,
						'amount' 		 => $val->amount,
						'issue_date'	 => $this->input->post('issue_date')
					);

					$salestable[$i]=array(
						'sale_center_id'    => $this->input->post('sale_center_id'),
						'trans_type'		=>'transfer',
						'sales_transfer_id' => $sc_transfer_id,
						's_challan' 		=> $schallan,
						'sales_invoice' 	=> $sinv,
						'grand_total' 		=> $val->amount,
						'date'	            => $this->input->post('issue_date')
					);
					$sales_id= $this->Sales_center_transfer_model->salestable($salestable);


					$saleItems[$i]=array(
						'item_id' 			=> $val->item_id,
						'trans_type'		=>'transfer',
						'sales_id'		 	=> $sales_id,
						'hscode_id'	        => $val->hs_code_id,
						'qty'			 	=> $val->qty,
						'rate'				=> $val->rate,
						'amount' 		    => $val->amount,
						'sales_date'		=> $this->input->post('issue_date')
					

					);

					/***
					 * get last row exist based on item_id 
					 */
					$item_stock = $this->Inventory_stock_model->getStockLastRow($item_id);
					$prev_stock = 0;
					if(!empty($item_stock)){
						$current_stock = $item_stock->current_stock;
						$prev_stock = $current_stock;
					}
							// Insert or update Inventroy_stock table
							$pitemstock[$i] = array(
								'item_id' 			=> $item_id,
								'sc_transfer_id'	=> $sc_transfer_id,
								'prev_stock'		=> $prev_stock,
								'current_stock'		=> ($prev_stock - $val->qty),
								'u_date'			=> date('Y-m-d H:i:s'),
								'qty'				=> $val->qty,
								'action'			=> 'decrement',
								'user_id'       	=>$this->session->userdata("user_id")
							);
							// Insert or update SC_Inventroy_stock table
							$sal_center = $this->input->post('sale_center_id');
							$prev_stock_sc = $this->Inventory_stock_model->getStockLastRowSC($item_id,$sal_center);

							if(isset($prev_stock_sc->current_stock)){
								$current_stock_sc = $prev_stock_sc->current_stock;

							}
							else{
								$current_stock_sc = '0';

							}


							if($prev_stock_sc){
								$itemStockSC[$i] = array(
									'item_id' 			=> $item_id,
									'sale_center_id' 	=> $val->sale_center_id,
									'sc_transfer_id'	=> $sc_transfer_id,
									'prev_stock'		=> $current_stock_sc,
									'current_stock'		=> ($current_stock_sc + $val->qty),
									'u_date'			=> date('Y-m-d H:i:s'),
									'qty'				=> $val->qty,
									'action'			=> 'increment',
									'user_id'       	=>$this->session->userdata("user_id")
								);
							} else {
								$itemStockSC[$i] = array(
									'item_id' 			=> $item_id,
									'sale_center_id' 	=> $val->sale_center_id,
									'sc_transfer_id'	=> $sc_transfer_id,
									'prev_stock'		=> 0,
									'current_stock'		=> $val->qty,
									'u_date'			=> date('Y-m-d H:i:s'),
									'qty'				=> $val->qty,
									'status'            => 0,
									'action'			=> 'increment',
									'user_id'       	=>$this->session->userdata("user_id")
								);
							}


						$i++;
				}

				$this->Inventory_stock_model->addStockItem($pitemstock);
				$this->Inventory_stock_model->addStockItemSC($itemStockSC);
				$this->Sales_center_transfer_model->transferItem($transferItem);
			
				$this->Sales_center_transfer_model->saleItems($saleItems);
				redirect('SalesCenterTransfer/index','refresh');
			}
		}
	}




}