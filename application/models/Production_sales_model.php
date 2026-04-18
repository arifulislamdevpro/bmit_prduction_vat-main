
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_sales_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

	//For dashboard sales
	public function getChartSales(){
		 $sql ="SELECT MONTHNAME(date) AS month , COUNT(date) AS count FROM sales WHERE date >= NOW() - INTERVAL 1 YEAR GROUP BY MONTHNAME(date) ORDER BY date";
			$sql = "SELECT 
			year,
			SUM(IF(month = 'Jan', total, 0)) AS 'Jan',
			SUM(IF(month = 'Feb', total, 0)) AS 'Feb',
			SUM(IF(month = 'Mar', total, 0)) AS 'Mar',
			SUM(IF(month = 'Apr', total, 0)) AS 'Apr',
			SUM(IF(month = 'May', total, 0)) AS 'May',
			SUM(IF(month = 'Jun', total, 0)) AS 'Jun',
			SUM(IF(month = 'Jul', total, 0)) AS 'Jul',
			SUM(IF(month = 'Aug', total, 0)) AS 'Aug',
			SUM(IF(month = 'Sep', total, 0)) AS 'Sep',
			SUM(IF(month = 'Oct', total, 0)) AS 'Oct',
			SUM(IF(month = 'Nov', total, 0)) AS 'Nov',
			SUM(IF(month = 'Dec', total, 0)) AS 'Dec'
		FROM
			(SELECT 
				MIN(DATE_FORMAT(date, '%b')) AS month,
				DATE_FORMAT(date, '%Y') AS year,
					count(*) AS total
			FROM sales
			WHERE DATE_FORMAT(date, '%Y')=DATE_FORMAT(NOW(), '%Y')
			GROUP BY YEAR(date) , MONTH(date)
			ORDER BY YEAR(date) , MONTH(date)) AS sale";

		// $sql = "SELECT
		// 		YEAR(date) AS year,
		// 		SUM(MONTH(date) = 1) AS Jan ,
		// 		SUM(MONTH(date) = 2) AS Feb ,
		// 		SUM(MONTH(date) = 3) AS Mar ,
		// 		SUM(MONTH(date) = 4) AS Apr,
		// 		SUM(MONTH(date) = 5) AS May ,
		// 		SUM(MONTH(date) = 6) AS June ,
		// 		SUM(MONTH(date) = 7) AS July ,
		// 		SUM(MONTH(date) = 8) AS Aug,
		// 		SUM(MONTH(date) = 9) AS Sep ,
		// 		SUM(MONTH(date) = 10) AS Oct ,
		// 		SUM(MONTH(date) = 11) AS Nov ,
		// 		SUM(MONTH(date) = 12) AS Dece
		// 		FROM sales
		// 		WHERE  date >= NOW() - INTERVAL 6 MONTH 
		// 		GROUP BY 1";

			$query = $this->db->query($sql);
			return $query->result_array();
	  }


	public function getSales(){   
        $sql = "SELECT sl.*, inv.*, c.* FROM sales AS sl , invoice AS inv, customers AS c 
		WHERE sl.id = inv.sales_id 
		AND c.id = sl.customer_id 
		AND sl.trans_type = 'corporate'
		AND sl.sales_type='1' 
		AND sl.sales_category = '1'"; 
        $query = $this->db->query($sql);
        return $query->result();
    }   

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

		$sql ="SELECT CONCAT(i.item_name,'(', hs.hs_code ,')' '(', hs.schedule ,')') AS name,i.id, ibt.id AS bom_id
		FROM item_bom_table AS ibt,hs_code AS hs
		INNER JOIN items as i
		ON i.item_name LIKE '%$term%' OR hs.hs_code LIKE '%$term%'
	    Where i.hskeycode =hs.keycode
        AND i.item_type = 'finish_goods'
        AND i.stock_status = 2
		AND ibt.item_id= i.id
		AND ibt.status = '1'
		GROUP BY i.id
		";
        $query=$this->db->query($sql);
        return $query->result();

    }

	public function getSalesItemsByIdLocal($id){
    
        $sql="SELECT 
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
		WHERE items.id = item_bom_table.item_id 
		AND items.hs_code=hs.hs_code 
		AND items.id ='$id'	
		AND item_bom_table.status = '1'
        ORDER BY item_bom_table.id DESC LIMIT 1";
        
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
			 $sql="INSERT INTO `invoice`(`invoice_no`, `sales_id`, `sales_amount`, `invoice_date`) VALUES (?,?,?,?)";
			// print_r($this->db->last_query());
			// exit();
			if($this->db->query($sql,$data)){
				return true;
			}
			return false;
		}




		//Foreign Sales

		public function getFoSales(){   
			$sql = "SELECT sl.*, inv.*, c.* FROM sales AS sl , invoice AS inv, customers AS c 
			WHERE sl.id = inv.sales_id AND c.id = sl.customer_id AND sl.sales_type='1' AND sl.sales_category = '2'"; 
			$query = $this->db->query($sql);
			return $query->result();
		}   

		public function getProductsNameForeignSales($term)
        {
		$sql ="SELECT CONCAT(i.item_name,'(', hs.hs_code ,')' '(', hs.schedule ,')') AS name,i.id, ibt.id AS bomid
				FROM item_bom_table AS ibt,hs_code AS hs
				INNER JOIN items as i
				ON i.item_name LIKE '%1%' OR hs.hs_code LIKE '%1%'
				Where i.id = ibt.item_id
				AND i.item_type = 'finish_goods'
				AND i.stock_status = 2
				AND ibt.status = '1'
				AND ibt.bom_type = '1'
				AND i.hskeycode =hs.keycode
				GROUP BY i.id
				";
        $query=$this->db->query($sql);
        return $query->result();

        // $this->db->distinct();
        // $this->db->select ("CONCAT(i.item_name,'(', hs_code.hs_code ,')''(', hs_code.schedule ,')' '(', item_bom_table.item_description,')') AS name,i.id,item_bom_table.id AS bomid");
        // $this->db->from('items i');
        // $this->db->like('hs_code.hs_code',$term);
        // $this->db->or_like('i.item_name',$term);
        // $this->db->join('hs_code','hs_code.hs_code=i.hs_code');
        // $this->db->join('item_bom_table','i.id = item_bom_table.item_id');
        // $this->db->where('hs_code.schedule','cust_tarrif');
        // $this->db->where('item_bom_table.status','2');
        // $this->db->where('item_bom_table.bom_type','1');
        // $query=$this->db->get();
        // // print_r($this->db->last_query());
        // // exit;
        // return $query->result();
        
       }
	public function getItemsByIdForeign($id){
    
        $sql="SELECT 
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
                WHERE items.id = item_bom_table.item_id 
				AND items.hs_code=hs.hs_code 
				AND item_bom_table.bom_type='1' 
				AND items.id ='$id'
				AND item_bom_table.status = '1'
                ORDER BY item_bom_table.id DESC LIMIT 1";
            
        $query=$this->db->query($sql);
        return $query->row();
        }




}