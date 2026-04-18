
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_65_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getSCTransferDetails($sc_transfer_id){
        $sql = "SELECT sct.*,sct.id AS sct_id, sale_center.*
    FROM
        sc_transfer AS sct, sale_center
    WHERE
        sct.id = '$sc_transfer_id' AND sct.sale_center_id = sale_center.id";
        $query = $this->db->query($sql);
        return $query->row();
    }
    public function getSCTransferItemList($sc_transfer_id){
            $sql = "SELECT
            sc_transfer_item.*,
            items.*,
            unit.*
        FROM
            sc_transfer_item,
            items,
            unit
        WHERE
            sc_transfer_item.sc_transfer_id = '$sc_transfer_id' AND items.id = sc_transfer_item.item_id AND items.unit_id = unit.id";
            $query = $this->db->query($sql);
            return $query->result();
    }

        
    public function getCustomerDetails($id){
        $query="SELECT * FROM customers as cu
       
         WHERE cu.id='$id'" ;
                 $result = $this->db->query($query);
                 return $result->row();

    }
}