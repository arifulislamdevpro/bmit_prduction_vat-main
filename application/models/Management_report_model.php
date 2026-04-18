<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Management_report_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}


    
//Purchase Report
    public function getAllPurchaseItems(){
        $sql="SELECT DISTINCT i.item_name,i.id AS item_id FROM purchase AS p,purchase_item AS pi,items AS i 
        WHERE  p.id=pi.purchase_id AND pi.item_id=i.id";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getAllPurchasesupplier(){
        $sql="SELECT DISTINCT s.supplier_name,s.id AS supplier_id FROM purchase AS p, supplier AS s 
        WHERE  p.supplier_id = s.id";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function AllSuppPurchaseItems($supp){
        $sql="SELECT DISTINCT i.item_name,i.id AS item_id FROM purchase AS p,purchase_item AS pi, items AS i 
        WHERE  p.id=pi.purchase_id 
        AND i.id = pi.item_id
        AND p.supplier_id='$supp'";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getAllPurItems1($newdate1, $newdate2){
        $sql = "SELECT purchase_item.qty, purchase_item.tax_amount,
        purchase_item.sd_amount, purchase.chalan_date,purchase.lc_date,
        purchase_item.t_amount, purchase_item.purchase_date AS p_date, hs_code.description,
        purchase.p_invoice_no, purchase.supplier_id , items.item_name, purchase.id as purchase_id, supplier.supplier_name,supplier.s_address
        FROM items, purchase_item, hs_code, purchase , supplier
        WHERE items.id = purchase_item.item_id 
        AND purchase_item.purchase_id = purchase.id 
        AND purchase.supplier_id = supplier.id 
        AND purchase_item.hs_code_id=hs_code.id
        AND (DATE(purchase_item.purchase_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }


    public function getPurchaseSuppItems($newdate1, $newdate2, $supp){
        $sql = "SELECT purchase_item.qty, purchase_item.tax_amount,
        purchase_item.sd_amount, purchase.chalan_date,purchase.lc_date,
        purchase_item.t_amount, purchase_item.purchase_date AS p_date, hs_code.description,
        purchase.p_invoice_no, purchase.supplier_id , items.item_name, purchase.id as purchase_id, supplier.supplier_name,supplier.s_address
        FROM items, purchase_item, hs_code, purchase , supplier
        WHERE items.id = purchase_item.item_id 
        AND purchase_item.purchase_id = purchase.id 
        AND purchase.supplier_id = '$supp' 
        AND purchase.supplier_id = supplier.id 
        AND purchase_item.hs_code_id=hs_code.id
        AND (DATE(purchase_item.purchase_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }



    public function getPurchaseItems($newdate1, $newdate2, $item){
        $sql = "SELECT purchase_item.qty, purchase_item.tax_amount,
        purchase_item.sd_amount, purchase.chalan_date,purchase.lc_date,
        purchase_item.t_amount, purchase_item.purchase_date AS p_date, hs_code.description,
        purchase.p_invoice_no, purchase.supplier_id , items.item_name, purchase.id as purchase_id, supplier.supplier_name,supplier.s_address
        FROM items, purchase_item, hs_code, purchase , supplier
        WHERE purchase_item.item_id = '$item'
        AND items.id = purchase_item.item_id 
        AND purchase_item.purchase_id = purchase.id 
        AND purchase.supplier_id = supplier.id 
        AND purchase_item.hs_code_id=hs_code.id
        AND (DATE(purchase_item.purchase_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }


    public function getPurchaseSSuppSItems($newdate1, $newdate2, $supp, $item){
        $sql = "SELECT purchase_item.qty, purchase_item.tax_amount,
        purchase_item.sd_amount, purchase.chalan_date,purchase.lc_date,
        purchase_item.t_amount, purchase_item.purchase_date AS p_date, hs_code.description,
        purchase.p_invoice_no, purchase.supplier_id , items.item_name, purchase.id as purchase_id, supplier.supplier_name,supplier.s_address
        FROM items, purchase_item, hs_code, purchase , supplier
        WHERE purchase_item.item_id = '$item'
        AND items.id = purchase_item.item_id 
        AND purchase_item.purchase_id = purchase.id 
        AND purchase.supplier_id = '$supp' 
        AND purchase.supplier_id = supplier.id 
        AND purchase_item.hs_code_id=hs_code.id
        AND (DATE(purchase_item.purchase_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }







//Sales Report

    public function getAllSalesCustomer(){
        $sql="SELECT DISTINCT c.customer_name, c.id AS customer_id FROM sales AS s, customers AS c
        WHERE  s.customer_id = c.id";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getAllSalesItems(){
        $sql="SELECT DISTINCT i.item_name,i.id AS item_id FROM sales AS s, sales_item AS si, items AS i 
        WHERE  s.id=si.sales_id AND si.item_id=i.id";
        $query = $this->db->query($sql);
        return $query->result();
    }
    
    public function AllCustSalesItems($cust){
        $sql="SELECT DISTINCT i.item_name,i.id AS item_id FROM sales AS s,sales_item AS si, items AS i 
        WHERE  s.id=si.sales_id 
        AND i.id = si.item_id
        AND s.customer_id='$cust'";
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
    

    public function getAllSalesItems1($newdate1, $newdate2){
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

    
    public function getSalesItems($newdate1, $newdate2, $item){
        $sql = "SELECT sales_item.qty, sales_item.vat_amount,
         sales_item.sd_amount, sales.date,sales.cdate,
         sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
         sales.sales_invoice, sales.customer_id , items.item_name, sales.id as sales_id, customers.customer_name,customers.c_address
        FROM items, sales_item, hs_code, sales , customers
        WHERE sales_item.item_id = '$item'
        AND items.id = sales_item.item_id 
        AND sales_item.sales_id = sales.id 
        AND sales.customer_id = customers.id 
        AND sales.trans_type != 'sales_center' 
        AND sales_item.hscode_id=hs_code.id 
        AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }

    
    public function getSalesCustItems($newdate1, $newdate2, $cust, $item){
        $sql = "SELECT sales_item.qty, sales_item.vat_amount,
        sales_item.sd_amount, sales.date,sales.cdate,
         sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
         sales.sales_invoice, sales.customer_id , items.item_name, sales.id as sales_id, customers.customer_name,customers.c_address
       FROM items, sales_item, hs_code, sales , customers
       WHERE sales.customer_id = '$cust'
        AND sales_item.item_id = '$item' 
        AND items.id = sales_item.item_id 
        AND sales_item.sales_id = sales.id 
        AND sales.customer_id = customers.id 
        AND sales.trans_type != 'sales_center' 
        AND sales_item.hscode_id=hs_code.id 
        AND (DATE(sales_item.sales_date) BETWEEN '$newdate1' AND '$newdate2')";
       $query = $this->db->query($sql);
       return $query->result_array();
    }
    

    public function getSalesCustoItems($newdate1, $newdate2, $cust){
        $sql = "SELECT sales_item.qty, sales_item.vat_amount,
        sales_item.sd_amount, sales.date,sales.cdate,
         sales_item.amount, sales_item.sales_date AS s_date, hs_code.description,
         sales.sales_invoice, sales.customer_id , items.item_name, sales.id as sales_id, customers.customer_name,customers.c_address
       FROM items, sales_item, hs_code, sales , customers
       WHERE sales.customer_id = '$cust'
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


            public function getFinishedItemUnitPrice($id){
                $sql = "SELECT sales_price AS unit_price FROM item_bom_table WHERE item_id = '$id'";
                $query = $this->db->query($sql);
                return $query->row();
            }
    

	}