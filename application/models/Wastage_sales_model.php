
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wastage_sales_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}
	public function getSales(){   
        $sql = "SELECT s.*, inv.*, c.* FROM wastage_sales AS s , invoice AS inv, customers AS c WHERE s.id = inv.sales_id 
		AND c.id = s.customer_id GROUP BY s.sales_invoice"; 
        $query = $this->db->query($sql);
        return $query->result(); 
    }   

	public function getLastSalesId()
    {
        $sql1="SELECT id FROM  `wastage_sales` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql1);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;                                                                                           
    }

	public function getSalesProductsNameWastage($term){
		$sql ="SELECT i.item_name AS name, i.id, wmt.item_id AS wid
		FROM wastage_management AS wmt, wastage_bom_table AS wbt
		INNER JOIN items as i
		ON i.item_name LIKE '%$term%'
	    Where  i.id =wmt.item_id
        AND i.item_type != 'finish_goods'
        AND i.stock_status = 2
        AND wbt.item_id = wmt.item_id
        AND wbt.status = 1
		GROUP BY i.id";
        $query=$this->db->query($sql);
        return $query->result();
    }

	public function getSalesItemsByIdWastage($id){    
        $sql="SELECT 
		items.id,
		items.item_name,
		wastage_bom_table.item_id,
		wastage_bom_table.item_sku,
		wastage_bom_table.sales_price,
		hs.id AS hsid,hs.hs_code,hs.sd,hs.cd,hs.sd ,hs.vat ,hs.ait ,hs.rd ,hs.at ,hs.tti,
		( SELECT current_wastage_stock FROM wastage_management WHERE wastage_management.item_id = items.id ORDER BY id DESC LIMIT 1) AS cstock 
		FROM 
		items,
		wastage_bom_table,
		hs_code as hs
		WHERE items.id = wastage_bom_table.item_id AND items.hs_code=hs.hs_code AND wastage_bom_table.status='1' AND items.id ='$id' ORDER BY wastage_bom_table.id DESC LIMIT 1";
        
        $query=$this->db->query($sql);
        return $query->row();
        }



	public function addSales($data)
		{
	//    $info=$this->db->insert('sales',$data);
	    // print_r($this->db->last_query());
	    // exit;
		$this->db->insert('wastage_sales', $data);
		//    print_r($this->db->last_query());
		//    exit();
			return $this->db->insert_id();    
		} 

	public function addSalesItems($salesItem)
		{
			
			$insert=$this->db->insert_batch('wastage_sales_item', $salesItem);
			// print_r($this->db->last_query());
			// exit();
			return $insert;   
		}

	public function saveInvoice($data)
		{
			 $sql="INSERT INTO `invoice`(`invoice_no`, `sales_id`, `sales_amount`, `invoice_date`) VALUES (?,?,?,?)";
			// print_r($this->db->last_query());
			// exit();
			if($this->db->query($sql,$data)){
				return true;
			}
			return false;
		}




		




}

