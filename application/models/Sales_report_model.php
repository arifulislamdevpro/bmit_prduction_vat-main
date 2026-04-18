<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sales_report_model extends CI_Model {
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


        public function getAllItems($id,$newdate1, $newdate2){
                $sql = "SELECT sales_item.qty, sales_item.vat_amount,
                 sales_item.sd_amount, sales.date,sales.cdate,
                  sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
                  sales.sales_invoice, sales.customer_id , items.item_name, sales.id as sales_id, customers.customer_name,customers.c_address
                FROM items, sales_item, hs_code, sales , customers
                WHERE sales_item.item_id = '$id'
                 AND items.id = sales_item.item_id 
                 AND sales_item.sales_id = sales.id 
                 AND sales.customer_id = customers.id 
                 AND sales.trans_type != 'sales_center' 
                 AND sales_item.hscode_id=hs_code.id 
                 AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')";
                $query = $this->db->query($sql);
                return $query->result_array();
            }

            public function getSalesCenter($id, $newdate1, $newdate2){
                $sql = "SELECT sale_center.sc_name AS sales_center_name,
                sale_center.sc_address AS sales_center_address ,
                sales_item.sales_date AS s_date ,
                 sales.date,sales.cdate,sales_item.qty,sales_item.amount,sales.sales_invoice,items.item_name,sales.id as sales_id
                 FROM sale_center, sales, sales_item,items
                 WHERE sales.sale_center_id = sale_center.id
                 AND sales.id = sales_item.sales_id
                 AND sales.trans_type != 'sales_center' 
                 AND sales_item.item_id = '$id'
                 AND items.id = sales_item.item_id 
                 AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')" ;
                $query = $this->db->query($sql);
                return $query->result_array();
        }



        public function getAllItems1($newdate1, $newdate2){
            $sql = "SELECT sales_item.qty, sales_item.vat_amount,
             sales_item.sd_amount, sales.date,sales.cdate,
              sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
              sales.sales_invoice, sales.customer_id , items.item_name,sales.id as sales_id, customers.customer_name,customers.c_address
            FROM items, sales_item, hs_code, sales , customers
            WHERE  items.id = sales_item.item_id 
             AND sales_item.sales_id = sales.id 
             AND sales.customer_id = customers.id 
             AND sales.trans_type != 'sales_center' 
             AND sales_item.hscode_id=hs_code.id 
             AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')";
            $query = $this->db->query($sql);
            return $query->result_array();
        }


        public function getSalesCenter1($newdate1, $newdate2){
            $sql = "SELECT sale_center.sc_name AS sales_center_name,
            sale_center.sc_address AS sales_center_address ,
            sales_item.sales_date AS s_date ,
             sales.date,sales.cdate,sales_item.qty,sales_item.amount,sales.sales_invoice,items.item_name,sales.id as sales_id
             FROM sale_center, sales, sales_item,items
             WHERE sales.sale_center_id = sale_center.id
             AND sales.id = sales_item.sales_id
             AND items.id = sales_item.item_id 
             AND sales.trans_type != 'sales_center'
             AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')" ;
            $query = $this->db->query($sql);
            return $query->result_array();
    }


            public function getFinishedItemUnitPrice($id){
                $sql = "SELECT sales_price AS unit_price FROM item_bom_table WHERE item_id = '$id'";
                $query = $this->db->query($sql);
                return $query->row();
            }
    

	}