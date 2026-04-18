
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wastage_sales extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Wastage_sales_model');
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Wastage_Management_model');
		
	}


	//Wastage Sales

	public function SaleWastage(){
		$data['title'] 			= 'Wastage Sales';
		$data['wastagesales']=$this->Wastage_sales_model->getSales();
		$this->load->view('wastage/sales_wastage/index',$data);
	}

    public function AddSaleWastage()
	{
        $data['title'] 			= 'Wastage Sales Add';
		$data['customer']=$this->Common_model->getAllCustomers();
		$data['lastid']=$this->Wastage_sales_model->getLastSalesId();
		$data['items']=$this->Common_model->getAllItems();
		$this->load->view('wastage/sales_wastage/add',$data);
	}

	// public function AddLocalsales()
	// {
	// 	$data['title'] 			= 'Local Sales Add';
	// 	$data['customer']=$this->Common_model->getAllCustomers();
	// 	$data['lastid']=$this->Production_sales_model->getLastSalesId();
	// 	$data['items']=$this->Common_model->getAllItems();
	// 	$this->load->view('production/sales/local/add',$data);
	// }

	public function getSalesProductsNameWastage($term)
	{
		$data = $this->Wastage_sales_model->getSalesProductsNameWastage($term);
        // echo "<pre>";
		// 	var_dump($data);
		// 	die();
		echo json_encode($data);	
	}
    public function getSalesProductWastage($id)
    {
		
		$data['items']=$this->Wastage_sales_model->getSalesItemsByIdWastage($id);
		 // echo "<pre>";
		// 	var_dump($data);
		// 	die();
		echo json_encode($data);
    }

	function add_wastage_sales()
		{
			// echo "<pre>";
			// var_dump($_POST);
			// die();
			
			$last_invo=$this->Invoice_model->getLastInvoiceID();
			$sinv= "WO-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);
			$schallan= "WC-".date('Ymd')."-".sprintf('%04d',intval($last_invo)+1);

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
				$sales_id=$this->Wastage_sales_model->addSales($data);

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
					$wastage_stock = $this->Wastage_Management_model->getStockLastRow($item_id);
					// echo '<pre>';
					// var_dump($wastage_stock);
					// die();
					$prev_stock = 0;
					if(!empty($wastage_stock)){
						$current_stock = $wastage_stock->current_wastage_stock;
						$prev_stock = $current_stock;
					} 
							$pitemstock[$i] = array(
								'item_id' 				=> $item_id,
								'sales_id'	    		=> $sales_id,
								'prev_wastage_stock'	=> $prev_stock,
								'current_wastage_stock'	=> ($prev_stock - $val->qty),
								'created_at'			=> date('Y-m-d H:i:s'),
								'wst_qty'				=> $val->qty,
								'action'				=> 'decrement',
								// 'user_id'       		=>$this->session->userdata("user_id")

							);
							//discount_rate":discount_rate,"discount_amount":discount_amount
							$salesItem[$i]=array(
								'item_id' 				=> $val->item_id,
								'sales_id'		 		=> $sales_id,
								'trans_type'        	=> 'corporate',
								'qty'			 		=> $val->qty,
								'rate'					=> $val->rate,
								'vat_amount' 			=> $val->vat_amount,
								'sd_rate'		 		=> $val->sd_rate,
								'sprice_after_discount' => $val->sprice_after_discount,
								'sd_amount'		 		=> $val->sd_amount,
								't_amount' 				=> $val->t_amount,
								'vatable_value' 		=> $val->vatable_value,
								'vds'      				=> $val->vds,
								'amount' 				=> $val->amount_w_sd,
								'vat_type'				=> $val->vat_type,
								'vat_rate' 				=> $val->vat_r,
								'sales_date'			=>$this->input->post('sales_date'),
								'discount_rate'			=>$val->discount_rate,
								'discount_amount'		=>$val->discount_amount,
								'hscode_id'	        	=>$val->hsid,

							);
							// echo '<pre>';
							// var_dump($salesItem);
							// die();
							$addInvoice=array(
								'invoice_no'   =>   $sinv, 
								'wes_sale_id'  =>   $sales_id,
								'sales_amount' =>   $this->input->post('grandTotal'),
								'invoice_date' =>   date('Y-m-d'),
							);
							// echo '<pre>';
							// var_dump($addInvoice);
							// die();
						$i++;
				}

				$this->Wastage_Management_model->addStockItem($pitemstock);
				$this->Wastage_sales_model->addSalesItems($salesItem);
				$this->Wastage_sales_model->saveInvoice($addInvoice);
				
				redirect('Wastage_sales/SaleWastage','refresh');
			}
		}
	}

}