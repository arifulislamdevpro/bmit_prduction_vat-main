<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wastage_bom_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

	public function getBomWastage()
	{
	//   print_r($this->db->last_query());
    //   exit;
	   $sql = "SELECT ibt.*, un.abbr, i.item_name , i.hs_code
	   FROM wastage_bom_table AS ibt,  unit AS un,  items AS i
	   WHERE ibt.bom_type='1'
	   AND i.id = ibt.item_id
       AND i.unit_id=un.id";
	  $query = $this->db->query($sql);
	  return $query->result();	
	}
//t1.item_type!='finish_goods'

	public function getAllProductionFinishGoods(){
		$sql ="SELECT t1.*, t1.id AS bom_id, t2.unit_name, t3.hs_code AS hs_code_name, t3.vat
         FROM items AS t1, unit AS t2, hs_code AS t3,wastage_management
             WHERE wastage_management.item_id = t1.id 
			 	 AND t1.stock_status = 2
				 AND t1.item_type != 'finish_goods'
                 AND t3.hs_code = t1.hs_code
                 AND t1.unit_id = t2.id
                 GROUP BY t1.item_name";
        $query = $this->db->query($sql);
        return $query->result_array();
	}

	// public function getWastageFinishedProductName($term){   
	// 	    $sql="SELECT i.item_name,i.id 
	// 		FROM items AS i, wastage_management 
	// 		WHERE wastage_management.item_id = i.id 
	// 	    AND i.item_name LIKE '%$term%' 
	// 		AND i.item_type != 'finish_goods' 
	// 		AND i.status ='0' GROUP BY i.id";
	// 		$query = $this->db->query($sql);
	// 		return $query->result();
	//   }

	  public function getRawWastageItemById($id){  
		  $sql="SELECT i.*,unit.abbr
		  FROM items AS i,unit,hs_code,wastage_management
		  WHERE i.id='$id'
		  AND hs_code.id=i.hs_code_id 
		  AND unit.id=i.unit_id
		  AND wastage_management.item_id=i.id ORDER BY wastage_management.item_id LIMIT 1;";	
		//   print_r($this->db->last_query());
		// 	exit;	  
		  $query = $this->db->query($sql);
		  return $query->row();		   
	   }

	//    public function OpeaningProductName($id){
	// 	$sql = "SELECT i.*, unit.abbr, o.opening_rate AS unit_price FROM opening_61 AS o, items AS i , unit		
	// 	WHERE i.id = o.item_id
	// 	AND i.unit_id = unit.id
	// 	AND o.item_id = '$id'";		
	// 	$query = $this->db->query($sql);
	// 	return $query->row();
    //    }

	   public function getLastBomID(){
		   $sql1="SELECT id FROM  `wastage_bom_table` ORDER BY `id` DESC LIMIT 1";
		   $query=$this->db->query($sql1);
		   if( $query->num_rows() > 0 )
		   {
			   return $query->row()->id;
		   } 
		   return FALSE;
	   }

		public function getCost($term){
			$this->db->select('c.costing_name,c.id');
			$this->db->from('costing c');
			$this->db->like('c.costing_name', $term);
			$this->db->where('c.status',0);
			$query=$this->db->get();
			return $query->result();
		}

		public function getRawCostingName($id){
			$this->db->select('c.*');
			$this->db->from('costing c');
			$this->db->where('c.id',$id);
			$query=$this->db->get();
			return $query->row();
		}

		public function addItem($item){
		// $info=$this->db->insert('item_bom_table',$item);
		// print_r($this->db->last_query());
		// exit;
		if($this->db->insert('wastage_bom_table', $item)){
			return $this->db->insert_id();
		}
		return false;
		
		}

		public function addItemRaw($materials){
		// $info=$this->db->insert('item_raw_materials',$materials);
		// print_r($this->db->last_query());
		// exit;
		if($this->db->insert('item_raw_materials', $materials)){
			return true;
		}
		return false;
		}

		public function addItemCosting($item){
			// $info=$this->db->insert('item_costing',$item);
			// print_r($this->db->last_query());
			// exit;
		if($this->db->insert('item_costing',$item)){
			return true;
		}
			return false;
		}


		public function updateStatus($id,$status){
        // $this->db->where('id',$id);
        // $this->db->update('item_bom_table',$status);

        $sql = "UPDATE wastage_bom_table SET status='$status' WHERE id='$id'";
        $query = $this->db->query($sql);
        
   
    	}

}