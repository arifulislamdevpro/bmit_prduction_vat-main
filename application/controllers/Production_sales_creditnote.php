<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_sales_creditnote extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_sales_creditnote_model');
		$this->load->model('Common_model');
		$this->load->model('Inventory_stock_model');
				
	}


    public function creditNote()
	{
		$data['title'] 			= 'Credit Note';
		$data['invoices'] = $this->Production_sales_creditnote_model->getCreditInv();
		$this->load->view('production/sales/credit-Note/index',$data);
	}

	public function AddcreditNote()
	{
		$data['title'] 			= 'Add Credit Note';
        $data['customer']=$this->Common_model->getAllCustomers();
		$this->load->view('production/sales/credit-Note/add',$data);
	}

	public function getPinvoiceItem($id){
		$data =$this->Production_sales_creditnote_model->getInvoiceItemByIdall($id);
		echo json_encode($data);

	}

    public function getPurItembyId($id)
	{
		$data['items'] =$this->Production_sales_creditnote_model->getAllSalseItemById($id);
		//$data =$this->Creditnote_model->getAllPurchseItemById($id);
		echo json_encode($data);
		
	}




	public function add_Credit_Note()
	{
				// echo "<pre>";
				// var_dump($_POST);
				// die();
		
		 $this->form_validation->set_rules('customer','Customer Name','required');

			$last_invo = $this->Production_sales_creditnote_model->getLastVInvocieID();
			$cinv = "CDN-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);

		 if($this->form_validation->run()== true)
         {

			$entry_date = $this->input->post('entry_date');
			$m_entry_date = date(' H:i:s');
			$fdate = $entry_date.$m_entry_date;

			$data['credit_note_no'] = $cinv;

			$data['cn_issue_date']=$fdate;
			$data['sales_id']=$this->input->post('chalan_no');
			$data['customer_id']=$this->input->post('customer');
			$data['vichle_info']=$this->input->post('vichle_info');
			$data['total_c_amount']=$this->input->post('total_amount1');
			$data['total_c_vat']=$this->input->post('total_vat1');
			$data['total_c_sd']=$this->input->post('total_sd1');
			$data['note']=$this->input->post('largeArea');
			$data['user_id']=$this->session->userdata("user_id");
			$data['credit_note_type']='1';
			
			$data1 = json_decode($this->input->post('allcredit'));
				// echo "<pre>";
				// var_dump($data1);
				// die();


			 $credit_id=$this->Production_sales_creditnote_model->addProductionCredit($data);
			 
		 	$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add Credit note,Credit note no-'.$cinv;

			$this->Log_model->tableInsert('log',$logItem);

		 	$creditItem=array();
		 	//$pitemstock=array();
		 	if(isset($credit_id))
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
								'creditnote_id'	=> $credit_id,
								'prev_stock'	=> $prev_stock,
								'qty'			=> $val->return_qty,
								'current_stock'	=> ($prev_stock + $val->return_qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'action'		=> 'increment'
							);	

							
							
					 $creditItem[$i]=array(
								
								'credit_note_id'   => $credit_id,
								'item_id'          => $item_id,
								'item_name'       => $val->item_name,
								'qty'      		  => $val->qty,
								'rate'            => $val->rate,
								's_amount'        => $val->p_amount,
								's_vat_rate'      => $val->p_vat_rate,
								's_vat'           => $val->p_vat,
								's_sd'            => $val->p_sd,
								'return_qty'      => $val->return_qty,
								'return_amount'   => $val->ret_amount,
								'return_vat'      => $val->ret_vat,
								'return_sd'       => $val->ret_sd,
								'entry_date' 	  => $fdate			
						);
						
		 				$i++;
				}

				
				$this->Inventory_stock_model->addStockItem($pitemstock);	
		 		$this->Production_sales_creditnote_model->addProductionCreditItem($creditItem);
		 		redirect('Production_sales_creditnote/creditNote','refresh');
		 	}
		 }
	
		}

   
}	