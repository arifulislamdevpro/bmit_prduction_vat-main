<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Unused extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Unused_model');
		$this->load->model('Settings_model');
	
	}


	public function index()
	{
		$data['title'] = 'Unused Disposal';
		$data['unused']= $this->Production_Unused_model->getData();
		$this->load->view('production/unused_disposal/index',$data);
		
		
	}

	public function UnusedAdd(){
        $data['title'] = 'Add Unused Disposal';
		$data['chalan']=$this->Production_Unused_model->getChalanall();
		$this->load->view('production/unused_disposal/add',$data);
    }

	public function getPinvoiceItem($id){
		$data =$this->Production_Unused_model->getInvoiceItemName($id);
		echo json_encode($data);

    }

	public function getPurItembyId($itemId,$purId)
	{
		// $itemId = $this->input->post('itemId');
		// $purId = $this->input->post('purId');
		$data1['item']= $this->Production_Unused_model->getInvoiceItemData($itemId,$purId);
		//$data1['dst61']=$this->Production_Unused_model->getInvoice61info($itemId,$purId);
		echo json_encode($data1);
		
	}


	

	public function add_Unused()
	{
		// echo "<pre>";
		// var_dump($_POST);
		// die();
		
        $this->form_validation->set_rules('entry_date','Entry Date','required');
		$last_invo = $this->Production_Unused_model->getLastDInvocieID();
		$pinv = "UI-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
        if($this->form_validation->run()== true)
        {
        	$data['unused_invoice'] = $pinv;		
			$data['entry_date'] = $this->input->post('entry_date');	
			$data['unused_type'] = 1;	
			//$data['p_book_serial'] = $this->input->post('book_serial');		
			$data['note'] = $this->input->post('largeArea');
			$data['user_id']=$this->session->userdata("user_id");
			
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add unused item';


			$data1 = json_decode($this->input->post('alldamage'));

				// echo "<pre>";
				// var_dump($data1);
				// die();
			$unused_id=$this->Production_Unused_model->addUnused($data);
			$this->Log_model->tableInsert('log',$logItem);
			$unusedItem=array();
			$pitemstock=array();

			if(isset($unused_id))
			{
				$i=0;
				foreach ($data1 as $val) {
					$item_id = $val->item_id;
					/***
					 * get last row exist based on item_id 
					 */
					// $item_stock = $this->Stock_model->getStockLastRow($item_id);
					// $prev_stock = 0;
					// if(!empty($item_stock)){
					// 	$current_stock = $item_stock->current_stock;
					// 	$prev_stock = $current_stock;
					// } 
							// $pitemstock[$i] = array(
							// 	'item_id' 		=> $item_id,
							// 	'unused_id' 	=> $unused_id,
							// 	'prev_stock'	=> $prev_stock,
							// 	'current_stock'	=> ($prev_stock - $val->unused_qty),
							// 	'u_date'		=> date('Y-m-d H:i:s'),
							// 	'qty'			=> $val->unused_qty,
							// 	'action'		=> 'decrement'
							// );

							$unusedItem[$i]=array(
								'unused_id'		 =>$unused_id,
								'item_id' 		 =>$this->input->post('items'),
								'p_chalan' 		 =>$this->input->post('chalan'),
								//'p_book_serial'  =>$this->input->post('book_serial'),
								'p_book_serial'  =>$val->book_serial,
								'unused_qty' 	 =>$val->unused_qty,
								'rate' 	         =>$val->real_price,
								'unused_amount'  =>$val->unused_amount,
								'unused_vat'     =>$val->unused_vat,
								'proposed_amount'=>$val->proposed_amount,
								'note_info' 	 =>$this->input->post('largeArea'),
								'entry_date' 	 =>$this->input->post('entry_date')
		
							);
					// echo '<pre>';
					// var_dump($unusedItem);
					// die();
												
						$i++;
				}

				//$this->Stock_model->addStockItem($pitemstock);
				$this->Production_Unused_model->addUnusedItem($unusedItem);
				redirect('Production_Unused','refresh');
			
			}
		}
	}


	public function musok44print($id){
		
        $data['title'] = 'Unused Disposal';
		$data['company']      = $this->Settings_model->getData();
		$data['unused']      = $this->Production_Unused_model->getMushakItem($id);
        $this->load->view('reports/production/mushak/mushak44',$data);
	}


}