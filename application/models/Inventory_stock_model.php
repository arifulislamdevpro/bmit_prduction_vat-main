<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_stock_model extends CI_Model{


    public function getStockLastRow($item_id){
        $sql = "SELECT * FROM inventory_stock WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getStockLastRowSC($item_id,$sal_center){
        $sql = "SELECT * FROM sc_inventory_stock WHERE item_id = '$item_id' AND sale_center_id = '$sal_center' ORDER BY id DESC LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row();
    }
    
	public function addStockItem($data){

        //   $info=$this->db->insert_batch('inventory_stock',$data);
        //   print_r($this->db->last_query());
        //   exit;

       $insert=$this->db->insert_batch('inventory_stock', $data);
        return $insert; 
    }
    public function addStockItemSC($data){

       $insert=$this->db->insert_batch('sc_inventory_stock', $data);
        return $insert; 
    }

    public function openinsert($opening_item){
        $this->db->insert('opening_61', $opening_item);
        return $this->db->insert_id();
    }
        
	public function InStockItem($data){

       $insert=$this->db->insert('inventory_stock', $data);
        return TRUE; 
    }


    public function openSalesinsert($opening_item){
        $this->db->insert('opening_62', $opening_item);
        return $this->db->insert_id();
    }
   
}