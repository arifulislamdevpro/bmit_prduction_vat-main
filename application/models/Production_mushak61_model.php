<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_mushak61_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getAllPurchaseRaw(){
       
        // $sql="SELECT DISTINCT i.item_name,i.id AS item_id 
        // FROM purchase AS p,purchase_item AS pi,items AS i
        //   WHERE p.id=pi.purchase_id AND pi.item_id=i.id";

        $sql = "SELECT i.item_name,i.id AS item_id FROM items AS i 
        WHERE i.item_type = 'raw_materials'
        AND i.stock_status = 2";
        $query = $this->db->query($sql);
       return $query->result();
    }

    public function getsave61(){
          $sql="SELECT report_61_save.*, items.item_name FROM report_61_save, items
          WHERE items.id=report_61_save.item_id";
          $query = $this->db->query($sql);
          return $query->result();
    }

    public function get61($id){
      $sql="SELECT all_data FROM report_61_save
      WHERE id = $id";
      $query = $this->db->query($sql);
      return $query->row();
    }
    
    public function getItemDetails($id){
     
        // var_dump($id);
        // die;
        
       $sql = "SELECT items.*, unit.unit_name FROM items, unit WHERE items.unit_id = unit.id AND items.id = $id";
        $query = $this->db->query($sql);
        // exit;
        return $query->row();
    }

    public function getPreStock($id,$pdate){
    
      $sql = "SELECT closing_quantity ,closing_amount, opening_date, created_at AS cdate 
      FROM opening_61 
      WHERE DATE_FORMAT(opening_date,'%m-%Y') ='$pdate' 
      AND item_id= '$id' ORDER BY created_at DESC LIMIT 1";
     $query = $this->db->query($sql);
     return $query->result_array();
   }


    public function getAllRawMaterials($id, $pdate){
      $sql = "SELECT pi.qty,pi.vatable_Value, 
                pi.tax_amount,pi.rate, pi.sd_amount,
                pi.cd_amount,pi.rd_amount, 
                p.chalan_date,p.purchase_type, 
                pi.accessAmount, pi.entry_date AS p_date,
                 pi.p_date AS cdate, hs_code.description,  p.vendor_invoice, p.supplier_id
                FROM items, purchase_item AS pi, hs_code, purchase AS p
                WHERE pi.item_id = '$id'
                AND items.id = pi.item_id
                AND pi.purchase_id = p.id
                AND pi.hs_code_id=hs_code.id
                AND DATE_FORMAT(pi.p_date, '%m-%Y') = '$pdate'";
        $query = $this->db->query($sql);
     
        return $query->result_array();
    }

      public function getAllProductionMaterials($id, $pdate){
         $sql = "SELECT
                production.pro_invoice_id,
                production_items.total_pro_qty AS production_qty,
                production_items.production_date AS p_date,
                production_items.c_date AS cdate,
                item_raw_materials.material_rate
                FROM
                production_items,
                production,
                item_raw_materials
                WHERE production.id = production_items.production_id
                AND item_raw_materials.material_id=production_items.item_id
                AND production_items.item_id = '$id'
                AND DATE_FORMAT(production_items.c_date, '%m-%Y') = '$pdate'
                GROUP BY production.pro_invoice_id
                ";
        $query = $this->db->query($sql);
        return $query->result_array();
    }

    public function getAllDebit($id, $pdate){
        $sql = "SELECT debit_note.debit_note_no,debit_note.dn_issue_date AS p_date, debit_note.dn_issue_date AS cdate,
                debit_note_item.*,
                supplier.supplier_name,supplier.s_address,supplier.s_bin_nid, debit_note.supplier_id
                FROM
                debit_note_item,
                debit_note,
                supplier
                WHERE debit_note.id = debit_note_item.debit_note_id
                AND debit_note_item.item_id='$id'
                AND debit_note.supplier_id=supplier.id
                AND DATE_FORMAT(debit_note.dn_issue_date,'%m-%Y') ='$pdate'
                GROUP BY debit_note.debit_note_no
                ";
            $query = $this->db->query($sql);
            return $query->result_array();
    }



    public function getItemUnitPrice($id, $pdate){
        
         $sql = "SELECT (SUM(vatable_Value) / SUM(qty)) AS unit_price FROM purchase_item 
         WHERE item_id = '$id' AND DATE_FORMAT(purchase_date, '%m-%Y') = '$pdate'";
         $query = $this->db->query($sql);
         return $query->row();
     }



     public function saveReport($part_1_data){
      
       $info=$this->db->insert('report_61_save', $part_1_data);
        return $info;
        
     }

     public function saveClosingStock($opening_data){
       $goinfo=$this->db->insert('opening_61',$opening_data);
       return $goinfo;
     }


     public function subcheck($id, $newdate){
     
      $date = explode("-","$newdate");
     
      $sql = "SELECT item_id FROM report_61_save 
      WHERE item_id = $id 
      AND DATE_FORMAT(report_date, '%m') = '$date[0]' AND DATE_FORMAT(report_date, '%Y') = '$date[1]' ";
      $query = $this->db->query($sql);
       // exit;
       return $query->row();
   }
}