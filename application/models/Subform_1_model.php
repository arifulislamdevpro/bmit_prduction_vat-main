
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Subform_1_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

	public function TransferSalesCenter(){
		$sql = "SELECT  sale_center.id AS sc_id, sale_center.sc_name 
		        FROM sale_center, sc_transfer 
				WHERE sale_center.id= sc_transfer.sale_center_id 
				GROUP BY sale_center.sc_name";
				$query = $this->db->query($sql);
				return $query->result();
	}

	public function Transferitems(){
		$sql = "SELECT items.item_name, items.id
		        FROM items,sc_transfer_item
				WHERE sc_transfer_item.item_id = items.id
				GROUP BY items.item_name";
				$query = $this->db->query($sql);
				return $query->result();
	}

	public function SaveItems(){
		$sql = "SELECT items.item_name, report_kaa_save.id, report_kaa_save.report_date
		FROM report_kaa_save,items
		WHERE items.id= report_kaa_save.item_id
		GROUP BY report_kaa_save.item_id";
		$query = $this->db->query($sql);
		return $query->result();
	}

    public function getAlltransfer($item_id){
        $sql = "SELECT sc_transfer.*,sc_transfer.id AS t_no,sc_transfer_item.*, items.item_name, sale_center.sc_name, sale_center.sc_address
		FROM sc_transfer_item, sc_transfer, items,sale_center
		WHERE sc_transfer.id= sc_transfer_item.sc_transfer_id 
		AND items.id = sc_transfer_item.item_id 
		AND sc_transfer.sale_center_id = sale_center.id
		AND sc_transfer_item.item_id  = '$item_id'
		GROUP BY sc_transfer.s_challan"; 
		$query = $this->db->query($sql);
		return $query->result();
    }

	public function saveReport($allKaaData){
		$info=$this->db->insert('report_kaa_save', $allKaaData);
        return $info;
	}

	public function getKaa($id){
		$sql="SELECT all_data FROM report_kaa_save
		WHERE id = $id";
		$query = $this->db->query($sql);
		return $query->row();
	  }
	  
	  public function subcheck($id, $newdate){
     
        $date = explode("-","$newdate");
       
        $sql = "SELECT item_id FROM report_kaa_save 
        WHERE item_id = $id 
        AND DATE_FORMAT(report_date, '%m') = '$date[0]' AND DATE_FORMAT(report_date, '%Y') = '$date[1]' ";
        $query = $this->db->query($sql);
         // exit;
         return $query->row();
     }

	}

    ?>