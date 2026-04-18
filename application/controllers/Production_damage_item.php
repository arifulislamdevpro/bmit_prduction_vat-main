




<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_damage_item extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Trading_damage_item_model');
		$this->load->model('Common_model');
		$this->load->model('Settings_model');
		$this->load->model('Inventory_stock_model');
		
	}


    public function damageDisposal()
	{
		$data['title'] 			= 'Damage Disposal';
        $data['damage']= $this->Trading_damage_item_model->getProData();
		$this->load->view('tradings/sales/disposal/index',$data);
	}

    public function AddDamageDisposal()
	{
		$data['title'] 			= 'Add Damage Disposal';
        $data['items']=$this->Trading_damage_item_model->getRawItemByIdall();
		$this->load->view('tradings/sales/disposal/add',$data);
	}

    public function getRawProductUseNameall($id)
    {
    	$data['items']=$this->Trading_damage_item_model->getRawItemByIdalls($id);
		echo json_encode($data);
	}


    public function add_Damage()
	{
        $this->form_validation->set_rules('entry_date','Entry Date','required');
		$last_invo = $this->Trading_damage_item_model->getLastDInvocieID();
		$pinv = "DI-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
        if($this->form_validation->run()== true)
        {
        	$data['damage_invoice'] = $pinv;		
        	$data['damage_type'] = 1;		
			$data['entry_date'] = $this->input->post('entry_date');	
			$data['damage_date'] = $this->input->post('damage_date');	
			$data['entry_date'] = $this->input->post('item');	
			$data['note'] = $this->input->post('largeArea');	
			$data['user_id']=$this->session->userdata("user_id");	
			$data1 = json_decode($this->input->post('alldamage'));
			$damage_id=$this->Trading_damage_item_model->addDamage($data);

			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='local purchse';
			$this->Log_model->tableInsert('log',$logItem);

			$damageItem=array();
			$pitemstock=array();

			if(isset($damage_id))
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
								'damage_id' 	=> $damage_id,
								'prev_stock'	=> $prev_stock,
								'current_stock'	=> ($prev_stock - $val->damage_qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'qty'			=> $val->damage_qty,
								'action'		=> 'decrement'
							);

							$damageItem[$i]=array(
								'item_id' 		 =>$val->item_id,
								'damage_id'		 => $damage_id,
								'damage_qty' 	 =>$val->damage_qty,
								'real_price' 	 =>$val->real_price,
								'proposed_price' =>$val->proposed_price,
								'note' 			 =>$this->input->post('largeArea'),
								'entry_date' 	 =>$this->input->post('entry_date'),
								'proposed_amount'=>$val->proposed_amount,
		
							);
						
						$i++;
				}

				$this->Inventory_stock_model->addStockItem($pitemstock);
				$this->Trading_damage_item_model->addDamageItem($damageItem);
				redirect('Production_damage_item/damageDisposal','refresh');
			
			}
		}
	}
	public function musok45print($id){
		$data['item']         = $this->Trading_damage_item_model->getMushakItems($id);
		$data['unit']         = $this->Trading_damage_item_model->getUnitDetailss($id);
		$data['company']      = $this->Settings_model->getData();
		$data['damages']      = $this->Trading_damage_item_model->getMushakItem($id);
        $this->load->view('production/sales/disposal/mushak45',$data);
	}
	

}
