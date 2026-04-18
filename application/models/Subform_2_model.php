
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subform_2_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getAllSsalesItem(){
        $sql = "SELECT items.id AS i_id, items.item_name
			    FROM sc_sales_item, items
			    WHERE sc_sales_item.item_id= items.id GROUP BY items.item_name"; 
			   $query = $this->db->query($sql);
			  return $query->result();
    }

	public function SaveItems(){
		$sql = "SELECT items.item_name, report_kha_save.id, report_kha_save.report_date
		FROM report_kha_save,items
		WHERE items.id= report_kha_save.item_id
		GROUP BY report_kha_save.item_id";
		$query = $this->db->query($sql);
		return $query->result();
    }
	
	public function getAllCenterSales($id,$newdate){
        $sql = "SELECT sc_sales.*,sale_center.*,sc_sales_item.item_id
				FROM sc_sales, sc_sales_item, items, sale_center
				WHERE sc_sales_item.item_id= '$id'
				AND sc_sales_item.item_id= items.id
				AND sale_center.id= sc_sales.sale_center_id
				AND sc_sales.id = sc_sales_item.sc_sales_id
				AND DATE_FORMAT(sc_sales_item.sales_date, '%m-%Y') = '$newdate'
				GROUP BY sale_center.sc_name"; 
			   $query = $this->db->query($sql);
			  return $query->result();
    }

	public function saveReport($allKaaData){
		$info=$this->db->insert('report_kha_save', $allKaaData);
        return $info;
	}

	public function getKha($id){
		$sql="SELECT all_data FROM report_kha_save
		WHERE id = $id";
		$query = $this->db->query($sql);
		return $query->row();
	  }
	  public function subcheck($id, $newdate){
     
        $date = explode("-","$newdate");
       
        $sql = "SELECT item_id FROM report_kha_save 
        WHERE item_id = $id 
        AND DATE_FORMAT(report_date, '%m') = '$date[0]' AND DATE_FORMAT(report_date, '%Y') = '$date[1]' ";
        $query = $this->db->query($sql);
         // exit;
         return $query->row();
     }

	}

    ?>