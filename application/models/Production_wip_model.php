
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_wip_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}


	public function getProductionList(){
		$sql = "SELECT *,(SELECT SUM(qty) FROM production_items WHERE production_id = production.id) AS total_qty,
		(SELECT item_name FROM items WHERE item_id = items.id) AS item_name FROM production";
		$query = $this->db->query($sql);
		return $query->result();

	}

	public function getAllItemWhichHaveBom(){
		$sql ="SELECT items.*, item_bom_table.id AS bom_id 
		FROM items, item_bom_table 
		WHERE items.id = item_bom_table.item_id 
		AND item_bom_table.bom_type='1' 
		AND item_bom_table.status='1'
		ORDER BY item_bom_table.id DESC";
		$query = $this->db->query($sql);
		return $query->result_array();
	  }

	  public function getItemRawByBOMId($bom_id){
		$sql ="SELECT items.item_name,items.item_type,item_raw_materials.material_id, item_raw_materials.material_qty,item_raw_materials.wastage_qty,
		(SELECT current_stock FROM inventory_stock WHERE inventory_stock.item_id = item_raw_materials.material_id ORDER BY id DESC LIMIT 1) AS cstock 
		FROM items, item_raw_materials 
		WHERE items.id = item_raw_materials.material_id 
		AND item_raw_materials.bom_id = '$bom_id'
		AND items.item_type != 'service'   
		AND item_raw_materials.material_qty > 0";
		$query = $this->db->query($sql);
		return $query->result_array();
	  }

	  public function getLastWPOID(){
		$sql1="SELECT id FROM  `production` ORDER BY `id` DESC LIMIT 1";
		$query=$this->db->query($sql1);
		if( $query->num_rows() > 0 )
		{
		   return $query->row()->id;
	   }
	   return FALSE;
	 }

	public function addProduction($item){
		// $info=$this->db->insert('production',$item);
		// print_r($this->db->last_query());
		// exit;
		if($this->db->insert('production', $item)){
		  return $this->db->insert_id();
		}
		return false;
    }

  public function getStockLastRow($item_id){
	$sql = "SELECT * FROM inventory_stock WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
	$query = $this->db->query($sql);
	return $query->row();
}

public function addStockItemsingle($data){

	//     echo "<pre>";
	//     var_dump($data);
	//   die();
	//   $info=$this->db->insert('inventory_stock',$data);
	//   print_r($this->db->last_query());
	//   exit;
		$insert=$this->db->insert('inventory_stock', $data);
		return $insert; 
	}



public function addproductionItem($materials){
	// echo "<pre>";
	// var_dump($materials);
	// die();
	// $info=$this->db->insert_batch('production_items',$materials);
	// print_r($this->db->last_query());
	// exit;


	if($this->db->insert_batch('production_items', $materials)){
	  return $this->db->insert_id();
	}
	return false;
}





// 	public function getRawProductName($term){
// 		$this->db->select('i.name,i.id');
// 		$this->db->from('items i');
// 		$this->db->like('i.name', $term);
// 		$this->db->where('i.delete_status',0);
// 		$query=$this->db->get();
// 		return $query->result();
// 	  }



public function addProductionFinishgoods($productionFinish){
	$insert=$this->db->insert('production_finishgoods', $productionFinish);
	return $insert; 
}



//For westage

public function getWastageStockLastRow($item_id){
	$sql = "SELECT * FROM wastage_management WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
	$query = $this->db->query($sql);
	return $query->row();
}

public function addWastageItem($wastageItems){
	// do something SELECT u.id,u.user_name FROM users as u
	// $insert=$this->db->insert('wastage_management', $wastageItems);
	// return $insert;
	if($this->db->insert_batch('wastage_management', $wastageItems)){
		return $this->db->insert_id();
	}
	return false;
}


















}