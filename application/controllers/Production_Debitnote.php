<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Debitnote extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
        $this->load->model('Production_debitnote_model');
	}

    public function index()
    {
        
         $data['title']     = 'Debit Note';
        $data['dabitnotes']=$this->Production_debitnote_model->getDebitNote();
         $this->load->view('production/debitnote/index',$data);
    }


	public function getPinvoiceItemProduction($id){
		$data =$this->Production_debitnote_model->getInvoiceItemByIdallProduction($id);
		echo json_encode($data);
	}

    public function getPurItembyId($id){
		$data['items'] =$this->Production_debitnote_model->getAllPurchseItemById($id);
		echo json_encode($data);	
	}


    public function add_debitnote()
	{
		$data['title'] ="Add Debit Note";
		$data['supplier']=$this->Production_debitnote_model->getSupplier();
		$this->load->view('production/debitnote/add',$data);
	}




    public function insert_Debit_Note()
	{
				// echo "<pre>";
				// var_dump($_POST);
				// die();
		
		
		 $this->form_validation->set_rules('supplier','Supplier Name','required');

			$last_invo = $this->Production_debitnote_model->getLastVInvocieID();
			$dinv = "DBN-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);

		 if($this->form_validation->run()== true)
         {
			$entry_date = $this->input->post('entry_date');
			$m_entry_date = date(' H:i:s');
			$fdate = $entry_date.$m_entry_date;

			$data['debit_note_no'] = $dinv;
			$data['dn_issue_date']=$fdate;
			$data['debit_note_type']=1;
			$data['purchase_id']=$this->input->post('chalan_no');
			$data['supplier_id']=$this->input->post('supplier');
			$data['vichle_info']=$this->input->post('vichle_info');
			$data['total_d_amount']=$this->input->post('total_amount1');
			$data['total_d_vat']=$this->input->post('total_vat1');
			$data['total_d_sd']=$this->input->post('total_sd1');
			$data['note']=$this->input->post('largeArea');
			$data['user_id']=$this->session->userdata("user_id");
			
			$data1 = json_decode($this->input->post('alldebit'));
				// echo "<pre>";
				// var_dump($data1);
				// die();


			 $debit_id=$this->Production_debitnote_model->addDebit($data);
			 
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("userId");
			$logItem['msg']='Add Debit Note,Debit note no-'.$dinv;

			$this->Log_model->tableInsert('log',$logItem);
		 	
			$debitItem=array();
			$pitemstock=array();
		 	if(isset($debit_id))
			{
		 		$i=0;
		 		foreach ($data1 as $val) {	
					$item_id = $val->item_id;
					/***
					 * get last row exist based on item_id 
					 */
					$item_stock = $this->Production_debitnote_model->getStockLastRow($item_id);
					$prev_stock = 0;
					if(!empty($item_stock)){
						$current_stock = $item_stock->current_stock;
						$prev_stock = $current_stock;
					} 
							$pitemstock[$i] = array(
								'item_id' 		=> $item_id,
								'debitnote_id'	=> $debit_id,
								'prev_stock'	=> $prev_stock,
								'qty'			=> $val->return_qty,
								'current_stock'	=> ($prev_stock - $val->return_qty),
								'u_date'		=> date('Y-m-d H:i:s'),
								'action'		=> 'decrement'
							); 
							
					 $debitItem[$i]=array(
								'debit_note_id'   => $debit_id,
								'item_name'       => $val->item_name,
								'item_id' 		  => $item_id,
								'qty'      		  => $val->qty,
								'rate'            => $val->rate,
								'p_amount'        => $val->p_amount,
								'p_vat_rate'      => $val->p_vat_rate,
								'p_vat'           => $val->p_vat,
								'p_sd'            => $val->p_sd,
								'return_qty'      => $val->return_qty,
								'return_amount'   => $val->ret_amount,
								'return_vat'      => $val->ret_vat,
								'return_sd'       => $val->ret_sd,
								'entry_date' 	  => $fdate			
						);
		 				$i++;
				}
				$this->Production_debitnote_model->addStockItem($pitemstock);	
		 		$this->Production_debitnote_model->addDebitItem($debitItem);
		 		redirect('Production_Debitnote','refresh');
		 	}
		 }
	
		}

}








	

