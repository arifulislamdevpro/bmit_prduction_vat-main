
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_mushak_62_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getAllsalesItemss(){
         $sql="SELECT DISTINCT i.item_name,i.id AS item_id FROM sales AS s,sales_item AS si,items AS i 
         WHERE sales_type = 1 AND s.id=si.sales_id AND si.item_id=i.id";
          $query = $this->db->query($sql);
         return $query->result();
        }

    public function getItemDetails($id){
            $sql = "SELECT items.*, unit.unit_name AS unit_name FROM items, unit 
            WHERE items.unit_id = unit.id 
            AND items.id = '$id'";
            $query = $this->db->query($sql);
            return $query->row();
        }

        public function getsave62(){
            $sql="SELECT report_62_save.*, items.item_name FROM report_62_save, items
            WHERE items.id=report_62_save.item_id";
            $query = $this->db->query($sql);
            return $query->result();
      }


    public function getPreStock($id,$pdate){
    //     var_dump($pdate);
    //   exit;
            $sql = "SELECT closing_quantity ,closing_amount, created_at AS s_date, created_at AS cdate , item_id AS o_id
            FROM opening_62 
            WHERE DATE_FORMAT(opening_date,'%m-%Y') ='$pdate' 
            AND item_id= '$id' ORDER BY created_at DESC LIMIT 1";
           $query = $this->db->query($sql);
           return $query->result_array();
        }

    public function getAllItems($id, $s_date){
            $sql = "SELECT sales_item.qty, sales_item.vat_amount,
             sales_item.sd_amount, sales.date,sales.cdate,
              sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
              sales.sales_invoice, sales.customer_id 
            FROM items, sales_item, hs_code, sales 
            WHERE sales_item.item_id = '$id'
             AND items.id = sales_item.item_id 
             AND sales_item.sales_id = sales.id 
             AND sales.trans_type = 'corporate'
             AND sales_item.hscode_id=hs_code.id 
             AND DATE_FORMAT(sales_item.sales_date, '%m-%Y') = '$s_date'";
            $query = $this->db->query($sql);
            return $query->result_array();
        }

    public function getAllProductionItems($id, $s_date){

            $sql = "SELECT production.pro_invoice_id,production.cdate, production.pro_qty AS pro_qty, production.item_id AS i_id,
             production.prod_date AS s_date FROM production 
             WHERE DATE_FORMAT(production.prod_date, '%m-%Y') = '$s_date' 
             AND production.item_id = '$id'";
            $query = $this->db->query($sql);
            return $query->result_array();
        }


        public function getAllCredit($pdate){
            $sql = "SELECT credit_note.credit_note_no,
            credit_note.cn_issue_date AS s_date,
            credit_note.cn_issue_date AS cdate,
            credit_note_item.*,
            customers.customer_name,
            customers.c_address,
            customers.c_bin_nid,
            credit_note.customer_id,
            items.item_name,
            items.id AS item_id
            
            FROM credit_note_item, credit_note, customers, items
            WHERE  credit_note_item.credit_note_id=credit_note.id
            AND credit_note.customer_id=customers.id
            AND items.id= credit_note_item.item_id
            AND DATE_FORMAT(credit_note.cn_issue_date,'%m-%Y') ='$pdate'";
            $query = $this->db->query($sql);
            return $query->result_array();
        }


        public function getSalesCenter($id, $s_date){
                $sql = "SELECT sale_center.sc_name AS sales_center_name,
                sale_center.sc_address AS sales_center_address ,
                sales_item.sales_date AS s_date ,
                 sales.date,sales.cdate,sales_item.qty,sales_item.amount,sales.sales_invoice
                 FROM sale_center, sales, sales_item
                 WHERE sales.sale_center_id = sale_center.id
                 AND sales.id = sales_item.sales_id
                 AND sales.trans_type != 'sales_center' 
                 AND sales_item.item_id = '$id'
                 AND DATE_FORMAT(sales_item.sales_date, '%m-%Y') = '$s_date'" ;
                $query = $this->db->query($sql);
                return $query->result_array();
        }


        public function getFinishedItemUnitPrice($id){
            $sql = "SELECT sales_price AS unit_price FROM item_bom_table WHERE item_id = '$id'";
            $query = $this->db->query($sql);
            return $query->row();
        }


        
     public function saveReport($part_1_data){
      
        $info=$this->db->insert('report_62_save', $part_1_data);
         return $info;
         
      }
 
      public function saveClosingStock($opening_data){
        $goinfo=$this->db->insert('opening_62',$opening_data);
        return $goinfo;
      }


      public function get62($id){
        $sql="SELECT all_data FROM report_62_save
        WHERE id = $id";
        $query = $this->db->query($sql);
        return $query->row();
      }

      public function subcheck($id, $newdate){
     
        $date = explode("-","$newdate");
       
        $sql = "SELECT item_id FROM report_62_save 
        WHERE item_id = $id 
        AND DATE_FORMAT(report_date, '%m') = '$date[0]' AND DATE_FORMAT(report_date, '%Y') = '$date[1]' ";
        $query = $this->db->query($sql);
         // exit;
         return $query->row();
     }
}