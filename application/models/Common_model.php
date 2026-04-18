<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Common_model extends CI_Model {

	public function getAllCostings()
    {
        $sql ="SELECT * FROM costing";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllCountries()
    {
        $sql ="SELECT * FROM countries";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllCpccode()
    {
        $sql ="SELECT * FROM cpc_code";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllCurrency()
    {
        $sql ="SELECT * FROM currency";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllcustoms()
    {
        $sql ="SELECT * FROM custom_house";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllUnit()
    {
        $sql ="SELECT * FROM unit";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllSupplier()
    {
        $sql ="SELECT * FROM supplier";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllCustomers()
    {
        $sql ="SELECT * FROM customers";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getCpccode()
    {
        $sql ="SELECT * FROM cpc_code";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getAllCountry(){
        $sql="SELECT * FROM countries";
        $query=$this->db->query($sql);
        return $query->result();
    }
    
    function getcalculatedyear(){
        $sql="SELECT calculate_year FROM hs_code GROUP BY calculate_year ORDER BY calculate_year DESC LIMIT 2";
       // $sql="SELECT calculate_year FROM hs_code GROUP BY calculate_year";
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function getAllItems(){
		$query = $this->db->select('*')->from('items')->get();
		return $query->result();
	 }
     public function getHsCode(){
		$query = $this->db->select('*')->from('hs_code')->get();
		return $query->result();
	} 

    public function getSupplierDetails($id){
        $sql = "SELECT * FROM supplier WHERE id = '$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getCustomerDetails($id){
        $sql = "SELECT * FROM customers WHERE id = '$id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function mushakCopy($mushakS){


        $sql ="INSERT INTO mushak_copy SET mushak_62_status = ? ";
        if($this->db->query($sql,$mushakS)) {
            return true;

          }
          return FALSE;
        
    }

   




    //For Mushak 9.1
    public function getNote32Sales($date){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT t2.item_id, SUM(t2.qty) AS s_qty FROM sales_item AS t2 
        INNER JOIN sales as t1 ON t1.id = t2.sales_id WHERE (t1.sales_type =1) AND t1.cdate  BETWEEN '$start_date' AND '$end_date' GROUP BY t2.item_id";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getItemInfo($item_id){
        $sql = "SELECT * FROM `items` WHERE id = '$item_id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getItemFromBOM($item_id){
        $sql = "SELECT id FROM `item_bom_table` WHERE status = 1 AND item_id = '$item_id'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function getMaterialByBOM($bom_id){
        $sql = "SELECT material_id FROM `item_raw_materials` WHERE bom_id = '$bom_id'";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function getNote32Elements($date, $mid){
        $start_date=$date['start_date'];
        $end_date=$date['end_date'];
        $sql = "SELECT *, pr.qty p_qty,(sum(pr.tax_amount)/sum(pr.qty)) AS vat_r,
        (sum(pr.sd_amount)/sum(pr.qty)) AS sd_r FROM purchase_item AS pr, 
        item_raw_materials AS ir, items AS it 
        WHERE ir.material_id = pr.item_id 
        AND it.id = pr.item_id 
        AND pr.rebate = 0 
        AND pr.item_id = $mid 
        AND pr.entry_date  BETWEEN '$start_date' AND '$end_date'  GROUP BY  pr.item_id";
        $query = $this->db->query($sql);
        return $query->row();
    }


    //FOR REPORT "ছক-খ"
    public function getSalesCenterSales($scenter,$item_id,$date)
    {
        $sql = "SELECT sc_sales_item.*,sc_sales.*,sc_sales.id AS s_no,sale_center.*, items.item_name
        FROM sc_sales, sc_sales_item, items, sale_center
        WHERE sc_sales.sale_center_id= '$scenter'
        AND sc_sales_item.item_id= '$item_id'
        AND DATE_FORMAT(sc_sales.date, '%m-%Y') ='$date'
        AND sc_sales_item.item_id= items.id
        AND sale_center.id= sc_sales.sale_center_id
        AND sc_sales.id = sc_sales_item.sc_sales_id
        GROUP BY sc_sales_item.id"; 
       $query = $this->db->query($sql);
       return $query->result();
    }
}