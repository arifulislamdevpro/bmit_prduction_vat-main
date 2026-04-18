
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_bom extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Bom_model');
		
	}

    public function ProductionBom()
	{
		$data['item'] = $this->Production_Bom_model->getBomItem(); 
		$data['title'] 			= 'Production BOM';
		$this->load->view('bom/ProductionBom/index',$data);
	}


	public function AddProductionBom()
	{

		$data['unit']= $this->Common_model->getAllUnit();
		$data['allItem']= $this->Production_Bom_model->getAllProductionFinishGoods();
		$data['materials'] = $this->Common_model->getAllItems();
		$data['costing'] = $this->Common_model->getAllCostings();
		$data['hsCodes'] = $this->Common_model->getHsCode();

		$data['title'] 	= 'Add Production Bom';
		$this->load->view('bom/ProductionBom/add',$data);
	}


	public function getProductionFinishedProductName($term)
    {
    	$data = $this->Production_Bom_model->getProductionFinishedProductName($term);

		// $allid='';
		// foreach ($data as $ids){
		// 	$allid .=$ids->id.',';
		// }
		// $allid=substr($allid,0,-1);
		
    	// $data1 = $this->Production_Bom_model->getProductionOpeaningProductName($term,$allid);
		 
		//  $a1 = $data;
		//  $a2 = $data1;
		//  $alldata = array_merge($a1,$a2);
    	//echo json_encode($alldata);
    	 echo json_encode($data);
	}

	public function getRawProductionProductUseName($id)
    {

    	$data['items']=$this->Production_Bom_model->getRawProductionItemById($id);
		
		// $data1= $this->Production_Bom_model->OpeaningProductName($id);
		//  if(isset($data))
		//  	{
		//       $data2['items']=$data;
		// 	}
		//  	else{
		// 	$data2['items']=$data1;
		//  }
		 
		 echo json_encode($data);

	}

	public function getCost($term)
    {
    	$data = $this->Production_Bom_model->getCost($term);
    	echo json_encode($data);
	}
	public function getRawCostingName($id)
    {
    	$data['items']=$this->Production_Bom_model->getRawCostingName($id);
		echo json_encode($data);
	}


	public function production_updatestatus($id){
		$status=$this->input->get('status');
		if ($status== 0 || $status == 2) {
		   $status=1;
		 } 
		 elseif($status==1) {
		   $status=0;
		 }
	 $this->Production_Bom_model->updateStatus($id,$status); 
	 redirect('Production_bom/ProductionBom','refresh');
    }




	public function create(){
		// var_dump($_POST);
		// die;
		$this->form_validation->set_rules('itemname','Item Name','required');
		$this->form_validation->set_rules('sales_price','Sales Price','required');
		$this->form_validation->set_rules('product_code', 'Product Code', 'required');
		//$this->form_validation->set_rules('remarks','Remark','required');
		
		//$last_bom = $this->Bom_model->getLastPInvocieID();
		$last_bom = $this->Production_Bom_model->getLastBomID();
		$bom = "bom-".date('Ymd').'-'.sprintf('%04d',intval($last_bom)+1);
		
		//$this->form_validation->set_rules('profit', 'Profit', 'required');

		if($this->form_validation->run()==FALSE){
			//die("no");
			$this->AddProductionBom();
		}
		else
		{	
			$item=array(
				'item_sku'			=> $this->input->post('product_code'),
				'item_id'			=> $this->input->post('itemname'),
				'submission_date'	=> $this->input->post('submission_date'),
				'effective_date'	=> $this->input->post('effective_date'),
				'item_description'	=> $this->input->post('itemdesc'),
				'remarks'			=> $this->input->post('remarks'),
				'weight'			=> $this->input->post('weight'),
				'sales_price'		=> $this->input->post('sales_price'),
				'user_id'			=> $this->session->userdata("user_id"),
				'bom_no' 			=> $bom,
				'bom_type' 			=> '1',
				
			);
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']	=$this->session->userdata("user_id");

			$logItem['msg']='Add BOM,BOM no'.'-'.$bom;
			
			$this->Log_model->tableInsert('log',$logItem);

			$itemId = $this->Production_Bom_model->addItem($item);

			$bom_version['bom_id']=$itemId; 
			$bom_version['remarks']=$this->input->post('remarks'); 
			$bom_version['sales_price']=$this->input->post('sales_price');
			$this->Log_model->tableInsert('bom_version',$bom_version);

			if($itemId){
				/// add raw materials
				
				$material_ids        = 	$this->input->post('material_id');
				// var_dump($material_ids);
				// 		die();
				$material_qtys       = 	$this->input->post('material_qty');
				$material_wastage    = 	$this->input->post('material_wastage');
				$unit_add            = 	$this->input->post('unit_add');
				$added_raw_materials = 	$this->input->post('added_raw_materials');
				$material_price      = 	$this->input->post("material_price");
				$material_rate       = 	$this->input->post("material_rate");
				$wastage_qty         = $this->input->post("wastage_qty");
				$wastage_amount      = $this->input->post("wastage_amount");
				$total_amount        = 	$this->input->post("total_amount");
				
 
				for($i=0; $i < count($material_ids); $i++){
				
						$materials = array(
							'bom_id' 			=> $itemId,
							'material_id' 		=> $material_ids[$i],
							'material_wastage' 	=> (int) $material_wastage[$i],
							'unit_add' 			=> $unit_add[$i],
							'material_qty' 		=> (float)$material_qtys[$i],
							'material_price' 	=> (float) $material_price[$i],
							'user_id' 			=> $this->session->userdata("user_id"),
							'material_rate' 	=> (float)$material_rate[$i],
							'wastage_qty' 		=> (float)$wastage_qty[$i],
							'wastage_amount' 	=> $wastage_amount[$i],
							'total_amount' 		=> (float)$total_amount[$i],
						);		
					$this->Production_Bom_model->addItemRaw($materials);		
				}
				// var_dump($materials);
				// 		die();

				//insert id item_id
				$id_item = $this->input->post('itemname');

				/// add costing
				$costing_ids = $this->input->post('costing_id');
				$cost_amounts = $this->input->post('cost_amount');
				$added_costings = $this->input->post('added_costing');

				for($i=0; $i < count($costing_ids); $i++){
					
						$costings = array(
							'item_id' 			=> $id_item,
							'bom_id' 			=> $itemId,
							'costing_id' 		=> $costing_ids[$i],
							'cost_amount' 		=> $cost_amounts[$i],
							'user_id' 			=> $this->session->userdata("user_id")
						);
						
						$this->Production_Bom_model->addItemCosting($costings);
					
				}
				$this->session->set_flashdata('message', 'Product Added Successfully.');
				redirect("Production_bom/ProductionBom",'refresh:10;');
			}else{
				$this->AddProductionBom();
			}
			
		}
	}





    public function editProductionBom()
	{
		$data['title'] 			= 'Edit Production Bom';
		$this->load->view('bom/ProductionBom/edit',$data);
	}

	
}