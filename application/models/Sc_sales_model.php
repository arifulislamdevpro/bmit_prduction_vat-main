
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sc_sales_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

	public function getAllSales(){
		$sql = "SELECT scs.*, inv.*, c.*
		FROM sc_sales AS scs, invoice AS inv, customers AS c
			WHERE scs.id = inv.sc_sales_id AND c.id = scs.customer_id AND scs.sales_type = '1' AND scs.sales_category = '1'"; 
			$query = $this->db->query($sql);
			return $query->result();
	}
	public function getSales($id){   
        $sql = "SELECT scs.*, inv.*, c.*
                    FROM sc_sales AS scs, invoice AS inv, customers AS c
                        WHERE scs.id = inv.sc_sales_id 
						AND c.id = scs.customer_id 
						AND scs.sales_type = '1'
						AND scs.sales_category = '1'
						AND scs.sale_center_id = $id
						GROUP BY scs.id"; 
        $query = $this->db->query($sql);
        return $query->result();
    }   

	public function getLastSalesId()
    {
        $sql1="SELECT id FROM  `sc_sales` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql1);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;                                                                                           
    }

	public function getSalesProductsNameLocal($term,$sal_center)
    {

		// $sql ="SELECT CONCAT(i.item_name,'(', hs.hs_code ,')' '(', hs.schedule ,')') AS name,i.id, ibt.id AS bom_id
		// FROM item_bom_table AS ibt,hs_code AS hs
		// INNER JOIN items as i
		// ON i.item_name LIKE '%$term%' OR hs.hs_code LIKE '%$term%'
	    // Where i.id = ibt.item_id
		// -- AND ibt.bom_type = 1
		// AND ibt.status = 1
		// AND i.hs_code_id =hs.id";


		$sql ="SELECT CONCAT(i.item_name,'(', hs.hs_code ,')' '(', hs.schedule ,')') AS name,i.id, ibt.id AS bom_id
		FROM item_bom_table AS ibt,hs_code AS hs, sc_inventory_stock AS sis
		INNER JOIN items as i
		ON i.item_name LIKE '%$term%' OR i.hs_code LIKE '%$term%'
	    Where i.hskeycode =hs.keycode
        AND i.item_type = 'finish_goods'
		AND sis.item_id = i.id
		AND sis.sale_center_id = '$sal_center'
        AND i.stock_status = 2
		GROUP BY i.id";
        $query=$this->db->query($sql);
        return $query->result();

    }

	public function getSalsesCenReceiveItemName($term,$sal_center)
    {
		$sql ="SELECT CONCAT(i.item_name,'(', hs.hs_code ,')' '(', hs.schedule ,')') AS name,i.id, ibt.id AS bom_id
		FROM item_bom_table AS ibt,hs_code AS hs, sc_inventory_stock AS sis, sc_transfer AS st
		INNER JOIN items as i
		ON i.item_name LIKE '%$term%' OR i.hs_code LIKE '%$term%'
	    Where i.hskeycode =hs.keycode
        AND i.item_type = 'finish_goods'
		AND sis.item_id = i.id
		AND sis.sale_center_id = '$sal_center'
        AND sis.sale_center_id = st.sale_center_id
        AND i.stock_status = 2
        AND st.status= 1
		GROUP BY i.id";
        $query=$this->db->query($sql);
        return $query->result();
	}

	public function getSalesItemsByIdLocal($id,$sal_center){
    
        $sql="  SELECT 
		items.id,
		items.item_name,
		item_bom_table.item_id,
		item_bom_table.item_sku,
		item_bom_table.sales_price,
		hs.id AS hsid,hs.hs_code,hs.sd,hs.cd,hs.sd ,hs.vat ,hs.ait ,hs.rd ,hs.at ,hs.tti,
		( SELECT current_stock FROM sc_inventory_stock WHERE sc_inventory_stock.item_id = items.id
		AND sc_inventory_stock.sale_center_id =$sal_center  AND sc_inventory_stock.status= '1' ORDER BY id DESC LIMIT 1) AS cstock 
		FROM 
		items,
		item_bom_table,
		hs_code as hs
		WHERE items.id = item_bom_table.item_id 
		AND items.hs_code=hs.hs_code AND items.id ='$id'";
        
        $query=$this->db->query($sql);
        return $query->row();
        }



	public function addSales($data)
		{
	//    $info=$this->db->insert('sales',$data);
	    // print_r($this->db->last_query());
	    // exit;
		$this->db->insert('sales', $data);
		//    print_r($this->db->last_query());
		//    exit();
			return $this->db->insert_id();    
		} 

	public function addSalesItems($salesItem)
		{
			
			$insert=$this->db->insert_batch('sales_item', $salesItem);
			// print_r($this->db->last_query());
			// exit();
			return $insert;   
		}

	public function saveInvoice($data)
		{
            $this->db->insert('invoice', $data);
			// print_r($this->db->last_query());
			// exit();
            return $this->db->insert_id();
		}
        
    // Insert SC_Sales Table
    public function insertSCSales($data)
		{
		    $this->db->insert('sc_sales', $data);
			return $this->db->insert_id();    
		}
    // Insert SC_Sales_Item Table 
	public function insertSCSalesItems($salesItem)
		{		
			$insert=$this->db->insert_batch('sc_sales_item', $salesItem);
			return $insert;   
		}





////////////////////6.3 report///////////////////////

        public function getSalesOrderDetails($sc_sales_id){
            $sql = "SELECT sl.id,DATE_FORMAT(sl.cdate, '%d-%m-%Y') DATEONLY,
            DATE_FORMAT(sl.cdate,'%H:%i:%s') TIMEONLY ,sl.customer_id, sl.s_challan, inv.invoice_date  
            FROM sc_sales AS sl, invoice AS inv WHERE inv.sc_sales_id = sl.id 
            AND sl.id = '$sc_sales_id'";
            $query = $this->db->query($sql);
            return $query->row();
        }
        public function getSalesOrderItemList($sc_sales_id){
                $sql = "SELECT sc_sales_item.*, items.*, unit.* FROM sc_sales_item, items, unit 
                where sc_sales_item.sc_sales_id = '$sc_sales_id' 
                AND items.id =sc_sales_item.item_id 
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