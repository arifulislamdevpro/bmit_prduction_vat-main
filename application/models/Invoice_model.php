<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Invoice_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

  public function getLastInvoiceID()
  {
      $sql1="SELECT id FROM  `invoice` ORDER BY `id` DESC LIMIT 1";
      $query=$this->db->query($sql1);
      if( $query->num_rows() > 0 )
      {
          return $query->row()->id;
      } 
      return FALSE;
  }



    function purchaseOrderDetails($id)
    {   
       
        $sql="SELECT p.id as pur_id,  p.*,pi.*, i.item_name, hs.hs_code as hs_name, s.supplier_name, s.email, s.phone, s.s_address FROM  items AS i, purchase_item AS pi,
        purchase AS p, hs_code AS hs, supplier AS s WHERE p.id=pi.purchase_id AND pi.item_id=i.id AND pi.hs_code_id = hs.id AND s.id = p.supplier_id AND p.id ='$id'";   
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function supplierDetails($id){
      $sql="SELECT s.*, s.supplier_name, s.email, s.phone, s.s_address, c.country_name FROM
      purchase AS p,  supplier AS s, countries AS c WHERE s.id = p.supplier_id AND c.id= s.country_id AND p.id ='$id'";   
      $query=$this->db->query($sql);
      return $query->result();
    }

    public function BOMinfo($id){
      $sql="SELECT ibt.id as pur_id,  ibt.*,irm.*, i.item_name
      FROM  items AS i, item_raw_materials AS irm,
      item_bom_table AS ibt 
      WHERE ibt.id = irm.bom_id
      AND irm.material_id = i.id
      AND ibt.id ='$id'
      GROUP BY i.item_name";   
      $query=$this->db->query($sql);
      return $query->result();

    }

    public function BOMcostInfo($id){
      $sql = "SELECT c.costing_name, ic.cost_amount FROM item_bom_table AS ibt, item_costing AS ic, costing AS c
      WHERE ibt.id = ic.bom_id
      AND c.id= ic.costing_id
      AND ibt.id='$id'";
      $query=$this->db->query($sql);
      return $query->result();
    }
   

    public function production_items($id){
      
      $sql = "SELECT pi.*,i.item_name FROM production_items AS pi,items AS i 
      WHERE pi.item_id = i.id 
      AND production_id=$id";
      $query=$this->db->query($sql);
      return $query->result();
    }




    function SalesDetails($id)
    {   
       
        $sql="SELECT s.id as sales_id,  s.*,si.*, i.item_name, hs.hs_code as hs_name
        FROM  items AS i, sales_item AS si, sales AS s, hs_code AS hs
        WHERE s.id=si.sales_id 
        AND si.item_id=i.id 
        AND si.hscode_id = hs.id 
        AND s.id ='$id'";   
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function SalesCustom($id){
      $sql="SELECT s.* FROM sales AS s WHERE s.id ='$id'";   
      $query=$this->db->query($sql);
      return $query->row();
    }

    public function customerDetails($id){
      $sql="SELECT cu.customer_name, cu.email, cu.phone, cu.c_address,cu.c_bin_nid,cu.c_tin,cu.customer_type, c.country_name
      FROM customers AS cu, countries AS c 
      WHERE c.id= cu.countery_id 
      AND cu.id ='$id'";   
      $query=$this->db->query($sql);
      return $query->row();
    }

    public function SalesCenterDetails($id){
      $sql="SELECT  sale_center.sc_name AS customer_name, sale_center.sc_email AS email, sale_center.sc_phone AS phone, sale_center.sc_address AS c_address
      FROM sale_center 
      WHERE sale_center.id = '$id'";   
      $query=$this->db->query($sql);
      return $query->row();
    }


}