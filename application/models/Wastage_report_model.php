<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wastage_report_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

  public function getSalesOrderDetails($sales_id){
    $sql = "SELECT sl.id,DATE_FORMAT(sl.cdate, '%d-%m-%Y') DATEONLY,
    DATE_FORMAT(sl.cdate,'%H:%i:%s') TIMEONLY ,sl.customer_id, sl.s_challan,sl.vehicle_info, inv.invoice_date  
    FROM wastage_sales AS sl, invoice AS inv WHERE inv.sales_id = sl.id 
    AND sl.id = '$sales_id'";
    $query = $this->db->query($sql);
    return $query->row();
}
public function getSalesOrderItemList($sales_id){
        $sql = "SELECT wastage_sales_item.*, items.*,unit.*FROM wastage_sales_item, items, unit 
        where wastage_sales_item.sales_id = '$sales_id' 
        AND items.id =wastage_sales_item.item_id 
        AND items.unit_id = unit.id";
        $query = $this->db->query($sql);
        return $query->result();
}

    
public function getCustomerDetails($id){
    $query="SELECT * FROM customers as cu
   
     WHERE cu.id='$id'" ;
             $result = $this->db->query($query);
             return $result->row();

}


      public function getMushak43Items($id){

        $sql = "SELECT ibt.*, irm.id AS irm_id,irm.bom_id,irm.material_id,irm.material_wastage,irm.unit_add,irm.material_qty,
        irm.material_price,irm.wastage_qty,irm.wastage_amount,irm.material_rate,irm.total_amount,irm.c_date,
        irm.u_date, i.`hs_code`,i.`item_name`, hc.`description`, u.`abbr` 
        FROM `item_bom_table` AS ibt INNER JOIN `items` AS i ON ibt.`item_id` = i.`id` 
        INNER JOIN `hs_code` AS hc ON i.`hs_code_id` = hc.`id` INNER JOIN `unit` AS u ON i.`unit_id` = u.`id` 
        INNER JOIN `item_raw_materials` AS irm ON (i.`id` = irm.`material_id` OR ibt.`id` = irm.`bom_id`)
        INNER JOIN `costing` AS c INNER JOIN `item_costing` AS ic ON c.`id` = ic.`costing_id`
        WHERE ibt.`id`= '$id' ORDER BY ibt.id LIMIT 1";
      
        $query = $this->db->query($sql);
        return $query->result();	

      }

      public function getItemRaws($id){
          $sql = "SELECT irm.*,u.abbr,u.unit_name,i.item_name AS rawmaterial_name 
          FROM item_bom_table AS ibt,unit AS u,items
          AS i,item_raw_materials AS irm WHERE 
          ibt.id=irm.bom_id AND irm.material_id=i.id 
          AND i.unit_id=u.id AND ibt.id = '$id'";
          
            $query = $this->db->query($sql);
            return $query->result();
        }
        public function getItemCostings($id){

          $sql = "SELECT `costing`.`costing_name`,`item_costing`.`cost_amount`
          FROM costing,item_costing,item_bom_table,items 
          WHERE item_costing.costing_id=costing.id 
          AND item_costing.bom_id =item_bom_table.id 
          AND item_bom_table.item_id=items.id 
          AND item_bom_table.id ='$id'";
          $query = $this->db->query($sql);
          return $query->result();
        }






}