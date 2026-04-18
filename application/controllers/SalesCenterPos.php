
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesCenterPos extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Sc_sales_model');
		$this->load->model('Common_model');
		$this->load->model('Invoice_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Settings_model');
		//$this->load->model('Production_sales_mushak63_model');
		
		
	}


	//Local Sales
    public function index()
	{
		$data['title'] 			= 'SC Sales';
		$id = $this->session->userdata("sale_center_id");

		if($id == NULL){
			$data['sales']=$this->Sc_sales_model->getAllSales();
		}
		else{
			$data['sales']=$this->Sc_sales_model->getSales($id);
		}


		$this->load->view('sale_center/sales/index',$data);
	}

	public function Add()
	{
		$data['title'] 			= 'SC Sales Add';
		$data['customer']=$this->Common_model->getAllCustomers();
		$data['lastid']=$this->Sc_sales_model->getLastSalesId();
		$data['items']=$this->Common_model->getAllItems();
		$this->load->view('sale_center/sales/add',$data);
	}

	public function getSalesProductsNameLocal($term)
	{
		$sal_center = $this->session->userdata("sale_center_id");
		$data = $this->Sc_sales_model->getSalsesCenReceiveItemName($term,$sal_center);
		echo json_encode($data);	
	}
    public function getSalesProductLocal($id)
    {
		$sal_center = $this->session->userdata("sale_center_id");
		$data['items']=$this->Sc_sales_model->getSalesItemsByIdLocal($id,$sal_center);
		// echo "<pre>";
		echo json_encode($data);
    }






	function store()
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
				$data['sale_center_id']=$this->session->userdata("sale_center_id");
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
				$data['sales_category']= '1';
				$data['trans_type']= 'sales_center';
				
				$customer_details = $this->Common_model->getCustomerDetails($data['customer_id']);
				$data1 = json_decode($this->input->post('temptext'));

                // Insert Data On SC_Sales Table
				$sc_sales_id=$this->Sc_sales_model->insertSCSales($data);

                // Insert Data On Sales Table
                // $data['sc_sales_id']=$this->db->insert_id();

				$logItem['log_date']=date("Y-m-d H:i:s"); 
				$logItem['user_id']=$this->session->userdata("user_id");
				$logItem['msg']='Add local sales, sales invoice no'.'-'.$sinv;
				
				$this->Log_model->tableInsert('log',$logItem);

				$sales_id=$this->Sc_sales_model->addSales($data);



				$salesItem=array();
			    $pitemstock=array();



			if(isset($sales_id))
			{
				$i=0;
				foreach ($data1 as $val) {
					$item_id = $val->item_id;
					$sal_center = $this->session->userdata("sale_center_id");

					/***
					 * get last row exist based on item_id 
					 */
					$item_stock = $this->Inventory_stock_model->getStockLastRowSC($item_id,$sal_center);
					$prev_stock = 0;
					if(!empty($item_stock)){
						$current_stock = $item_stock->current_stock;
						$prev_stock = $current_stock;
					} 
							$pitemstock[$i] = array(
								'item_id' 		=> $item_id,
								'sale_center_id'=>$this->session->userdata("sale_center_id"),
								'sales_id'	    => $sales_id,
								'prev_stock'	=> $prev_stock,
								'current_stock'	=> ($prev_stock - $val->qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'qty'			=> $val->qty,
								'action'		=> 'decrement',
								'user_id'       =>$this->session->userdata("user_id"),
								'status'        =>'1'

							);
					
							$salesItem[$i]=array(
								'item_id' 			=> $val->item_id,
								'sales_id'		 	=> $sales_id,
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
                            $SCsalesItem[$i]=array(
								'item_id' 			=> $val->item_id,
								'sc_sales_id'		=> $sc_sales_id,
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

	
							$addInvoice=array(
								'invoice_no'    =>   $sinv, 
								'sales_id'      =>   $sales_id,
                                'sc_sales_id'   =>   $sc_sales_id,
								'sales_amount'  =>   $this->input->post('grandTotal'),
								'invoice_date'  =>   date('Y-m-d'),
                                'user_id'       =>   $this->session->userdata("user_id")
							);

						$i++;
				}

				$this->Inventory_stock_model->addStockItemSC($pitemstock);

				$this->Sc_sales_model->addSalesItems($salesItem);
				$this->Sc_sales_model->insertSCSalesItems($SCsalesItem);
				$this->Sc_sales_model->saveInvoice($addInvoice);
				
				redirect('SalesCenterPos','refresh');
			}
		}
	}

    public function musok63print($sc_sales_id){
        $data['company'] = $this->Settings_model->getData();
        $data['sales'] = $this->Sc_sales_model->getSalesOrderDetails($sc_sales_id);
        $data['sales_items'] = $this->Sc_sales_model->getSalesOrderItemList($sc_sales_id);
        $this->load->view("sale_center/report/mushak63",$data);
    }
                                                                                         
}