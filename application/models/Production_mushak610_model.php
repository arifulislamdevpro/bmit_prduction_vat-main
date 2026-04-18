
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_mushak610_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    function getPurchase610($start_date,$end_date)
    {
        
        $sql = "SELECT purchase.vendor_invoice, purchase.grand_total,purchase.entry_date,supplier.s_address,supplier.supplier_name,supplier.s_bin_nid 
        FROM purchase, supplier 
        WHERE purchase.supplier_id=supplier.id 
        AND purchase.grand_total > 200000 
        AND `entry_date` between '$start_date' 
        AND '$end_date'";
        $query = $this->db->query($sql);
        return $query->result();
    
    }
    function getSales610($start_date,$end_date)
    {
        $sql = "SELECT sales.sales_invoice, sales.grand_total,sales.date,
        customers.c_address,customers.customer_name,customers.c_bin_nid 
        FROM sales, customers WHERE sales.customer_id=customers.id 
        AND sales.grand_total > 200000 AND `date` between '$start_date' AND '$end_date'";
        
        $query = $this->db->query($sql);
        return $query->result();
    
    }
}