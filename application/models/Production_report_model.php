<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Production_report_model extends CI_Model
{
		
  	public function __construct(){
        parent:: __construct();
    }



 public function getData()
  {
    return $this->db->get('company_settings')->result();
  }


  public function getAllPurchaseRaw(){
    $sql="SELECT DISTINCT i.item_name,i.id FROM purchase AS p,purchase_item AS pi,items AS i WHERE purchase_type = 1 AND p.id=pi.purchase_id AND pi.item_id=i.id";
    $query = $this->db->query($sql);
   return $query->result();
  }
  
  public function getItemDetails($id){
    $sql = "SELECT items.*, unit.unit_name AS unit_name FROM items, unit WHERE items.unit_id = unit.id AND items.id = '$id'";
    $query = $this->db->query($sql);
    return $query->row();
  }

  public function getAllRawMaterials($id, $pdate){
    
    

    $sql = "SELECT purchase_item.qty,purchase_item.vatable_Value, purchase_item.tax_amount,purchase_item.rate, purchase_item.sd_amount,purchase_item.cd_amount,purchase_item.rd_amount, purchase.chalan_date,purchase.purchase_type, purchase_item.accessAmount, purchase_item.entry_date AS p_date, purchase_item.p_date AS cdate, hs_code.description,  purchase.vendor_invoice, purchase.supplier_id 
            FROM items, purchase_item, hs_code, purchase 
            WHERE purchase_item.item_id = '$id' 
            AND items.id = purchase_item.item_id 
            AND purchase_item.purchase_id = purchase.id 
            AND purchase_item.hs_code=hs_code.id 
            AND DATE_FORMAT(purchase_item.p_date, '%m-%Y') = '$pdate'";
    $query = $this->db->query($sql);
    return $query->result_array();
  }


  public function getAllProductionMaterials($id, $pdate){
    //$sql = "SELECT production.pro_invoice_id, production_items.qty AS production_qty, production_items.production_date AS p_date, production_items.c_date AS cdate  FROM production_items, production WHERE production.id = production_items.production_id AND production_items.item_id = '$id' AND  DATE_FORMAT(production_items.c_date, '%m-%Y') = '$pdate'";
     $sql = "SELECT
            production.pro_invoice_id,
            production_items.qty AS production_qty,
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
            AND DATE_FORMAT(production_items.c_date, '%m-%Y') = '$pdate'";
    $query = $this->db->query($sql);
    return $query->result_array();
  }

  public function getAllDebit($id, $pdate){
    $sql = "SELECT debit_note.debit_note_no,debit_note.dn_issue_date AS p_date, debit_note.dn_issue_date AS cdate,
            debit_note_item.*,
            supplier.name,supplier.address,supplier.bin_nid, debit_note.supplier_id,
            item_raw_materials.material_rate
            FROM 
            debit_note_item,
            debit_note,
            supplier,
            item_raw_materials 
            WHERE debit_note.id = debit_note_item.debit_note_id
            AND debit_note_item.item_id='$id'
            AND item_raw_materials.material_id=debit_note_item.item_id
            AND debit_note.supplier_id=supplier.id
            AND DATE_FORMAT(debit_note.dn_issue_date,'%m-%Y') ='$pdate'";
        $query = $this->db->query($sql);
        return $query->result_array();
  }

  public function getItemUnitPrice($id, $pdate){
     $sql = "SELECT (SUM(vatable_Value) / SUM(qty)) AS unit_price FROM purchase_item WHERE item_id = '$id' AND DATE_FORMAT(purchase_date, '%m-%Y') = '$pdate'";
     $query = $this->db->query($sql);
     return $query->row();
  }


  public function getMonthDate(){
    $sql ="SELECT distinct report_date FROM report_91_save ORDER BY report_date DESC";
     $query = $this->db->query($sql);
     $num_rows = $query->num_rows();
        if($num_rows > 0){
            return $query->result();
        }else{
            return '';
        }
     // 
 }

 public function getAllPart($date){
  $sql = "SELECT * FROM report_91_save WHERE DATE_FORMAT(report_date, '%m-%Y') = '$date' ORDER BY part_no ASC";
  $query = $this->db->query($sql);
  return $query->result();
}


  }