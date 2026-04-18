
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_center_received_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}
	public function getAllSCTransfer(){   
        $sql = "SELECT sct.*, sc.id AS sale_center_id, sc.sc_name
               FROM sc_transfer AS sct, sale_center AS sc
              WHERE sc.id = sct.sale_center_id order by sct.id DESC"; 
        $query = $this->db->query($sql);

        return $query->result();
    }
    public function getSCTransfer($id){   
        $sql = "SELECT sct.*, sc.id as sale_center_id, sc.sc_name
				FROM sc_transfer AS sct, sale_center AS sc
				WHERE sc.id = sct.sale_center_id 
                AND sct.sale_center_id = $id order by sct.id DESC"; 
                $query = $this->db->query($sql);
        return $query->result();
    }
	public function getStatus($id){
		$sql = "SELECT `status` FROM `sc_transfer` WHERE id='$id'";
        $query = $this->db->query($sql);
        return $query->row();

    }   
	public function updateTransferStatus($id){
        $sql = "UPDATE sc_transfer SET status='1' WHERE id='$id'";
        return $this->db->query($sql);
    } 
	
	public function updateStockStatus($id){
        $sql = "UPDATE sc_inventory_stock SET `sc_inventory_stock`.`status`= '1' WHERE `sc_transfer_id`='$id'";
		$this->db->query($sql);
    }  

}