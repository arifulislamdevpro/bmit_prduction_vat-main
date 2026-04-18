
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_sales_mushak63_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getSalesOrderDetails($sales_id){
        $sql = "SELECT sl.id,DATE_FORMAT(sl.cdate, '%d-%m-%Y') DATEONLY,
        DATE_FORMAT(sl.cdate,'%H:%i:%s') TIMEONLY ,sl.customer_id, sl.s_challan,sl.vehicle_info, inv.invoice_date  
        FROM sales AS sl, invoice AS inv WHERE inv.sales_id = sl.id 
        AND sl.id = '$sales_id'";
        $query = $this->db->query($sql);
        return $query->row();
    }
    public function getSalesOrderItemList($sales_id){
            $sql = "SELECT sales_item.*, items.*,unit.*FROM sales_item, items, unit 
            where sales_item.sales_id = '$sales_id' 
            AND items.id =sales_item.item_id 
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

}