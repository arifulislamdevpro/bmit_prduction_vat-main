<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item_model extends CI_Model{

	public function getItems()
    {
        $sql ="SELECT i.*,u.unit_name,hs.description,hs.calculate_year 
        FROM items AS i,unit AS u,hs_code AS hs 
        WHERE i.unit_id = u.id
        AND i.hs_code_id = hs.id";
        $query = $this->db->query($sql);
        return $query->result();
    }
    public function itemHscodeByid($hsid){
        $sql = "SELECT hs_code, calculate_year,keycode FROM hs_code WHERE hs_code.id = '$hsid'";
        $query = $this->db->query($sql);
        return $query->row();
      }

    public function getItemHscode(){
        $sql = "SELECT hs_code, id,description,calculate_year, schedule FROM hs_code WHERE hs_code.schedule = 'cust_tarrif' OR hs_code.schedule = 'service'";
        $query = $this->db->query($sql);
        return $query->result();
      }

    public function getUnit(){
          $this->db->select('*');
          $this->db->from('unit');
          $query=$this->db->get();
          return $query->result();
        }

    public function getItemsById($id)
    {

        $this->db->select('*');
        $this->db->from('items');
        $this->db->where('id', $id);
        return $this->db->get()->row();
         
        // print_r($this->db->last_query());
        // exit;
    }


    public function insert($item)
    {
    
     if($this->db->insert("items",$item)){
        // print_r($this->db->last_query());
        // exit;
        $insert_id = $this->db->insert_id();
       return $insert_id;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }


   public function insert_excel($data)
   {
   
    if($this->db->insert_batch("items",$data)){
       // print_r($this->db->last_query());
       // exit;
      return true;
    }
    return false;
   }

   public function getRItems(){
    $sql ="SELECT i.*,u.unit_name,hs.description,hs.calculate_year 
    FROM items AS i,unit AS u,hs_code AS hs 
    WHERE i.unit_id = u.id
    AND i.item_type = 'raw_materials'
    AND i.hs_code_id = hs.id";
    $query = $this->db->query($sql);
    return $query->result();
   }

   public function getFItems(){
    $sql ="SELECT i.*,u.unit_name,hs.description,hs.calculate_year 
    FROM items AS i,unit AS u,hs_code AS hs 
    WHERE i.unit_id = u.id
    AND i.item_type = 'finish_goods'
    AND i.hs_code_id = hs.id";
    $query = $this->db->query($sql);
    return $query->result();
  }

  public function getItemStock($id){
    $sql = "SELECT i.item_name,i.hs_code, isc.current_stock FROM inventory_stock AS isc, items AS i
    WHERE isc.item_id= '$id'
    AND i.id = isc.item_id
    ORDER BY isc.id DESC LIMIT 1";
    $query = $this->db->query($sql);
    return $query->row();
  }

  public function getItemOStock($id){
    $sql = "SELECT i.item_name,i.hs_code, oc.closing_amount, oc.closing_quantity, oc.opening_rate FROM opeaning_61 AS oc, items AS i
    WHERE oc.item_id= '$id'
    AND i.id = isc.item_id
    ORDER BY oc.id ASC LIMIT 1";
    $query = $this->db->query($sql);
    return $query->row();
  }

}