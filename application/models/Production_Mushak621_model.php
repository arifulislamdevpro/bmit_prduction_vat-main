
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak621_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getAllPurchaseTrade($sales_center_id){
        $sql="SELECT DISTINCT i.item_name,i.id FROM sc_transfer_item AS sti, sc_transfer AS st, items AS i 
        WHERE st.sale_center_id = $sales_center_id
        AND st.id = sti.sc_transfer_id
        AND sti.item_id=i.id";
        $query = $this->db->query($sql);
        return $query->result();
       }

    public function getsave621($s_c_id){
        $sql="SELECT report_621_save.*, items.item_name FROM report_621_save, items
        WHERE items.id=report_621_save.item_id
        AND report_621_save.sales_center_id = $s_c_id";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getTradingItemDetails($id){
        $sql = "SELECT items.*, unit.unit_name 
        FROM items, unit 
        WHERE items.unit_id = unit.id 
        AND items.id = '$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function saveClosingStock($opening_data){
        $goinfo=$this->db->insert('opening_621',$opening_data);
        return $goinfo;
      }
 

    public function saveReport($part_1_data){
      
        $info=$this->db->insert('report_621_save', $part_1_data);
         return $info;
         
      }


      public function getPreStock($id,$sales_center_id,$pdate){
    
        $sql = "SELECT closing_quantity ,closing_amount, opening_date,items.item_name, created_at AS cdate 
        FROM opening_621 , items
        WHERE item_id= '$id' 
        AND items.id = opening_621.item_id
        AND sales_center_id= '$sales_center_id' 
        AND DATE_FORMAT(opening_date,'%m-%Y') ='$pdate' 
        ORDER BY created_at DESC LIMIT 1";
       $query = $this->db->query($sql);
       return $query->result_array();
     }

    public function SalesDetails($id, $p_date, $sales_center_id){
        $sql = "SELECT
        items.item_name AS s_item_name,
        unit.unit_name AS u_name,
        sc_sales_item.qty AS s_qty,
        sc_sales_item.vatable_value AS s_value,
        sc_sales_item.vat_amount,
        sc_sales_item.sd_amount,
        customers.customer_name AS c_name,
        customers.c_address,
        customers.c_bin_nid AS c_nid,
        sc_sales.sales_invoice,
        sc_sales.date AS sl_date,
        sc_sales.cdate,
        sc_sales_item.sales_date AS s_date
        FROM items,sc_sales_item,sc_sales,unit,customers 
        WHERE items.id = sc_sales_item.item_id 
        AND items.unit_id = unit.id 
        AND sc_sales_item.sc_sales_id = sc_sales.id
        AND sc_sales.customer_id = customers.id 
        AND sc_sales.sales_type = '1' 
        AND sc_sales.sale_center_id = '$sales_center_id' 
        AND DATE_FORMAT(sc_sales_item.sales_date, '%m-%Y') = '$p_date'
        AND sc_sales_item.item_id ='$id'";
       $query = $this->db->query($sql);
       return $query->result_array();
    }

    public function getItemUnitPrice($id, $pdate){
        // $sql = "SELECT (SUM(accessAmount) / SUM(qty)) AS unit_price FROM purchase_item WHERE item_id = '$id' AND DATE_FORMAT(purchase_date, '%m-%Y') = '$pdate'";
         //$sql = "SELECT (SUM(vatable_Value) / SUM(qty)) AS unit_price FROM purchase_item WHERE item_id = '$id' AND DATE_FORMAT(purchase_date, '%m-%Y') = '$pdate'";
         $sql = "SELECT (SUM(vatable_Value) / SUM(qty)) AS unit_price 
         FROM purchase_item 
         WHERE item_id = '$id' 
         AND DATE_FORMAT(purchase_date, '%m-%Y') = '$pdate'";
         $query = $this->db->query($sql);
         return $query->row();
     }

     public function getSalesStock($id, $pdate, $sales_center_id){
        $sql = "SELECT 
        items.item_name,
        unit.unit_name,
        unit.abbr,
        sc_transfer_item.qty,
        sc_transfer_item.rate,
        sc_transfer_item.amount AS vatable_Value,
        users.user_name AS s_name,
        users.first_name AS s_address,
        users.user_nid AS s_bin_nid,
        sc_transfer.sales_invoice AS vendor_invoice,
         sc_transfer.issue_date AS chalan_date,
         sc_transfer.issue_date AS entry_date,
        sc_transfer_item.issue_date AS p_date,
        sc_transfer_item.created_at AS cdate 
        FROM sc_transfer, sc_transfer_item ,items, unit, users
        WHERE item_id = '$id' 
        AND sc_transfer.user_id = users.id
        AND sc_transfer.id = sc_transfer_item.sc_transfer_id
        AND sc_transfer.sale_center_id = '$sales_center_id'
        AND items.id = sc_transfer_item.item_id
        AND items.unit_id = unit.id
        AND DATE_FORMAT(sc_transfer.issue_date, '%m-%Y') = '$pdate'";
        $query = $this->db->query($sql);
        return $query->result_array();
     }

     public function get621($id){
        $sql="SELECT all_data FROM report_621_save
        WHERE id = $id";
        $query = $this->db->query($sql);
        return $query->row();
      }


      public function subcheck($id, $sales_center_id, $newdate){
     
        $date = explode("-","$newdate");
       
        $sql = "SELECT item_id FROM report_621_save 
        WHERE item_id = '$id'
        AND sales_center_id = '$sales_center_id'
        AND DATE_FORMAT(report_date, '%m') = '$date[0]' AND DATE_FORMAT(report_date, '%Y') = '$date[1]' ";
        $query = $this->db->query($sql);
         // exit;
         return $query->row();
     }

    // public function getPreStock($id,$pdate){
    //     $sql = "SELECT closing_quantity AS closing_p_quantity, closing_amount AS closing_p_amount, opening_date, items.item_name, created_at AS cdate 
    //     FROM opening_621 , items
    //     WHERE DATE_FORMAT(opening_date,'%m-%Y') ='$pdate' 
    //     AND item_id= '$id'
    //     AND items.id = '$id'
    //     ORDER BY created_at DESC LIMIT 1";
    //    $query = $this->db->query($sql);
    //    return $query->result_array();
    //  }


    // public function getAllTradingRawMaterials($id, $pdate){ 
    //     $sql = "SELECT 
    //     items.item_name,
    //     unit.unit_name,
    //     unit.abbr,
    //     purchase_item.qty,
    //     purchase_item.vatable_Value,
    //     supplier.supplier_name AS s_name,
    //     supplier.s_address,
    //     supplier.s_bin_nid,
    //     purchase.supplier_id,
    //     purchase.vendor_invoice,
    //     purchase.chalan_date,
    //     purchase.entry_date,
    //     purchase_item.entry_date AS p_date,
    //     purchase_item.p_date AS cdate
    //     FROM items,purchase,purchase_item,supplier,unit
    //     WHERE purchase_item.purchase_id = purchase.id
    //     AND items.id = purchase_item.item_id
    //     AND items.unit_id = unit.id
    //     AND purchase.supplier_id = supplier.id
    //     AND DATE_FORMAT(purchase_item.purchase_date,'%m-%Y') = '$pdate'
    //     AND purchase.purchase_type=1
    //     AND purchase_item.item_id = '$id'";
    //     $query = $this->db->query($sql);    
    //     return $query->result_array();
    //     }



        //  public function SalesDetails1($id, $pdate){
        //     $sql = "SELECT * FROM sc_sales_item 
        //     items.item_name AS s_name,
        //     unit.unit_name AS u_name,
        //     sc_sales_item.qty AS s_qty,
        //     sc_sales_item.vatable_value AS s_value,
        //     sc_sales_item.vat_amount,
        //     sc_sales_item.sd_amount,
        //     customers.customer_name AS c_name,
        //     customers.c_address,
        //     customers.c_bin_nid AS c_nid,
        //     sc_sales.sales_invoice,
        //     sc_sales.date AS sl_date,
        //     sc_sales.cdate,
        //     sc_sales_item.sales_date AS s_date
        //     WHERE item_id = '$id' 
        //     AND DATE_FORMAT(sales_date, '%m-%Y') = '$pdate'";
        //     $query = $this->db->query($sql);
        //     return $query->result_array();
        //  }
}