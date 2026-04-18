<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_wip extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_wip_model');
		
	}

	//Production
	public function production()
	{
		$data['title'] 		= 'Production WIP';
		$data['productions']=$this->Production_wip_model->getProductionList();
		$this->load->view('production/production_wip/index', $data);
	}

	public function add_wip()
	{
		$data['title'] 			= 'Add WIP';
		$data['allItem']= $this->Production_wip_model->getAllItemWhichHaveBom();
		$this->load->view('production/production_wip/add', $data);
	}

	public function getRawProductUseName($id)
		{
			$data['items']=$this->Production_wip_model->getItemRawByBOMId($id);
			echo json_encode($data);
		}



	// public function getRawProductName($term)
	// {
	// 	$data = $this->Production_wip_model->getRawProductName($term);
	// 	echo json_encode($data);
	// }

	

	public function add(){
			// echo "<pre>";
			// var_dump();
			// die();
		
		$this->form_validation->set_rules('prod_date','Production Date','required');
		$last_invo = $this->Production_wip_model->getLastWPOID();
		$wpinv = "WPO-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
		if($this->form_validation->run()==FALSE){
			$this->add_wip();
		}
		else
		{	
			$prod_qty=$this->input->post('change_qty');

			$item=array(
				'prod_date'	 => $this->input->post('prod_date'),
				'item_id'	 => $this->input->post('itemname'),
				'entry_date' =>date('Y-m-d H:i:s'),
				'notes' =>$this->input->post('largeArea'),
				'pro_qty' =>$prod_qty,
				'pro_invoice_id' =>$wpinv,
				'user_id'=>$this->session->userdata("user_id")	
			);

			// echo "<pre>";
			// var_dump($prod_qty);
			// die();

			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add Production, production invoice no'.'-'.$wpinv;
			$data1 = json_decode($this->input->post('allproduction'));

			$pro_id=$this->Production_wip_model->addProduction($item);
			$this->Log_model->tableInsert('log',$logItem);
			// add finish goods in stock 
			/***
			 * get last row exist based on item_id 
			 */
			$item_stock = $this->Production_wip_model->getStockLastRow($item['item_id']);
			$prev_stock = 0;
			$item_type= $this->input->post('item_type');


			if(!empty($item_stock) && $item_type !='finish_goods'){
				$current_stock = $item_stock->current_stock;
				$prev_stock = $current_stock;
			}
			
			$pitemstock = array(
				'item_id' 		=> $item['item_id'],
				'production_id'	=> $pro_id,
				'prev_stock'	=> $prev_stock,
				'current_stock'	=> ($prev_stock + $prod_qty),
				'u_date'		=> date('Y-m-d H:i:s'),
				'qty'			=> $prod_qty,
				'action'		=> 'increment'
			);
			
			
			// echo "<pre>";
			// var_dump($pitemstock);
			// die();
			$this->Production_wip_model->addStockItemsingle($pitemstock);
			
			//insert data into production finish goods table
			$productionFinish = array(
				'item_id' 		=> $item['item_id'],
				'production_id'	=> $pro_id,
				'production_qty'	=> $prod_qty,
				'created_at'	=> date('Y-m-d H:i:s'),
			);
			$this->Production_wip_model->addProductionFinishgoods($productionFinish);


			$purchaseItem=array();
			if(isset($pro_id)){
				$i=0;
				foreach ($data1 as $val) {
					$materials[$i]=array(
						'item_id' 			 => $val->material_id,
						'qty'				 => $val->pro_qty,
						'production_id'      => $pro_id,
						'total_pro'          => $val->total_pro,
						'wst_qty'            => $val->wst_qty,
						'total_wst_qty'      => $val->total_wst_qty,
						'total_pro_qty'      => $val->total_pro_qty,

						'production_date'	 => $this->input->post('prod_date'),
					);

					$item_stock2 = $this->Production_wip_model->getStockLastRow($val->material_id);
					$prev_stock2 = 0;
					if(!empty($item_stock2)){
						$current_stock2 = $item_stock2->current_stock;
						$prev_stock2 = $current_stock2;
					} 

					$pitemstock2 = array(
						'item_id' 		=> $val->material_id,
						'production_id'	=> $pro_id,
						'prev_stock'	=> $prev_stock2,
						'current_stock'	=> ($prev_stock2 - $val->total_pro_qty),
						'u_date'		=> date('Y-m-d H:i:s'),
						'qty'			=> $val->total_pro_qty,
						'action'		=> 'decrement'
					);
					$this->Production_wip_model->addStockItemsingle($pitemstock2);


					//insert data into wastage management table
					$wastage_stock = $this->Production_wip_model->getWastageStockLastRow($val->material_id);
					$prev_stocks = 0;
					if(!empty($wastage_stock)){
						$current_stock = $wastage_stock->current_wastage_stock;
						$prev_stocks = $current_stock;
					} 
					$wastageItems[$i] = array(
						'item_id' 			 	=> $val->material_id, 
						'production_id'      	=> $pro_id,						
						'wst_qty'            	=> $val->wst_qty,
						'total_wst_qty'      	=> $val->total_wst_qty,	
						'prev_wastage_stock'	=> $prev_stocks,
						'current_wastage_stock'	=> ($prev_stocks + $val->total_wst_qty),					
						'production_date'	 	=> $this->input->post('prod_date'),
						'created_at'		 	=> date('Y-m-d H:i:s'),
					);
					

					
					$i++;	
				}


				$this->Production_wip_model->addproductionItem($materials);		
				$this->Production_wip_model->addWastageItem($wastageItems);	

			}
				$this->session->set_flashdata('success','Product Added Successfully.');
				redirect("Production_wip/production",'refresh');	
		}
	}


}