
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_center_transfer_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}
    public function getAllSaleCenter()
    {
        $sql ="SELECT * FROM sale_center";
        $query = $this->db->query($sql);
        return $query->result();

    }
	public function getSaleCenter($id){   
        $sql = "SELECT sct.*, u.id as sale_center_id, u.sc_name
				FROM sc_transfer AS sct, sale_center AS u
				WHERE u.id = sct.sale_center_id
				AND sct.sale_center_id = $id"; 
        $query = $this->db->query($sql);
        return $query->result();
    }   

	public function getAlSaleCenter(){
		$sql = "SELECT sct.*, u.id as sale_center_id, u.sc_name
		FROM sc_transfer AS sct, sale_center AS u
		WHERE u.id = sct.sale_center_id"; 
		$query = $this->db->query($sql);
		return $query->result();
	}
//With Item Name 
// public function getSaleCenter($id){   
// 	$sql = "SELECT sct.*, u.id as sale_center_id, u.sc_name, items.item_name
// 			FROM sc_transfer AS sct, sale_center AS u, sc_transfer_item AS sti, items
// 			WHERE u.id = sct.sale_center_id
// 			AND sct.id = sti.sc_transfer_id
// 			AND sti.item_id = items.id
// 			AND sct.sale_center_id = $id"; 
// 	$query = $this->db->query($sql);
// 	return $query->result();
// }   

	public function getLastSalesId()
    {
        $sql1="SELECT id FROM  `sales` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql1);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;                                                                                           
    }

	public function getSalesProductsNameLocal($term)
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
		FROM item_bom_table AS ibt,hs_code AS hs
		INNER JOIN items as i
		ON i.item_name LIKE '%$term%' OR hs.hs_code LIKE '%$term%'
	    Where i.hskeycode =hs.keycode
        AND ibt.item_id =i.id
        AND i.item_type = 'finish_goods'
		AND ibt.status = '1'
        AND i.stock_status = 2
		GROUP BY i.id";
        $query=$this->db->query($sql);
        return $query->result();

    }

	public function getSalesItemsByIdLocal($id){
    
        $sql="  SELECT 
		items.id,
		items.item_name,
		item_bom_table.item_id,
		item_bom_table.item_sku,
		item_bom_table.sales_price,
		hs.id AS hsid,hs.hs_code,hs.sd,hs.cd,hs.sd ,hs.vat ,hs.ait ,hs.rd ,hs.at ,hs.tti,
		( SELECT current_stock FROM inventory_stock WHERE inventory_stock.item_id = items.id ORDER BY id DESC LIMIT 1) AS cstock 
		FROM 
		items,
		item_bom_table,
		hs_code as hs
		WHERE items.id = item_bom_table.item_id AND items.hs_code=hs.hs_code AND items.id ='$id'";
        
        $query=$this->db->query($sql);
        return $query->row();
        }



	public function addTransSales($data)
		{
	//    $info=$this->db->insert('sales',$data);
	    // print_r($this->db->last_query());
	    // exit;
		$this->db->insert('sc_transfer', $data);
		//    print_r($this->db->last_query());
		//    exit();
			return $this->db->insert_id();    
		} 

	public function transferItem($salesItem)
		{
			
			$insert=$this->db->insert_batch('sc_transfer_item', $salesItem);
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

		public function getLastChallanID()
		{
			$sql1="SELECT id FROM  `sc_transfer` ORDER BY `id` DESC LIMIT 1";
			$query=$this->db->query($sql1);
			if( $query->num_rows() > 0 )
			{
				return $query->row()->id;
			} 
			return FALSE;
		}

		public function salestable($salestable){

			$insert=$this->db->insert_batch('sales', $salestable);
			return $this->db->insert_id();   
		}

		public function saleItems($saleItems){

			$insert=$this->db->insert_batch('sales_item', $saleItems);
			return $insert;   
		}

}