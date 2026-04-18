
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Opening_stock_model extends CI_Model {

    public function getPurchaseItem(){
        $sql="SELECT * FROM  items 
        WHERE stock_status = 1
        AND item_type ='raw_materials'
        GROUP BY `id`";
        $query=$this->db->query($sql);
        return $query->result();
    }
    
    public function getAllOpening(){
        $sql="SELECT od.*, i.item_name FROM opening_61 AS od, items AS i
        WHERE i.id = od.item_id
        AND i.stock_status = '2'
        GROUP BY od.id";
        $query=$this->db->query($sql);
        return $query->result();
    }
    
    
    public function getOpenStock($item_id){
      $sql = "SELECT * FROM opening_61 WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
      $query = $this->db->query($sql);
      return $query->row();
    }
    
    public function updateStatus($id,$status){
    
      $sql = "UPDATE items SET stock_status='$status' WHERE id='$id'";
      $query = $this->db->query($sql);
      
    }

		//Sales Opening Stock
	public function getFGPurchaseItem(){
		$sql="SELECT * FROM  items 
		WHERE stock_status = 1
		AND item_type ='finish_goods'
		GROUP BY `id`";
		$query=$this->db->query($sql);
		return $query->result();
	}
	public function getAllFGOpening(){
		$sql="SELECT od.*, i.item_name FROM opening_62 AS od, items AS i
		WHERE i.id = od.item_id
		AND i.stock_status = '2'
		GROUP BY od.id";
		$query=$this->db->query($sql);
		return $query->result();
	}
	
	
	public function getFGOpenStock($item_id){
	  $sql = "SELECT * FROM opening_62 WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
	  $query = $this->db->query($sql);
	  return $query->row();
	}
	

}