<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_purchase_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

//start Server site

var $table ='purchase';
var $table1 ='supplier';
var $column_order=array('id','p_invoice_no','supplier_id');
var $select_column=array(null,'p_invoice_no','supplier_id');


function make_query(){
    $this->db->select($this->select_column);
    $this->db->from($this->table);
    // $this->get_all_data();
    if(isset($_POST['search']['value']))
    {
        $this->db->like("p_invoice_no",$_POST["search"]["value"]);
        $this->db->or_like("supplier_id",$_POST["search"]["value"]);
    }
    if(isset($_POST["order"])){
        $this->db->order_by($this->column_order[$_POST['order']['0']['column']],$_POST['order']['0']['dir']);

    }
    else{
        $this->db->order_by("id","DESC");
    }
}



  function make_datatables(){
    $this->make_query();  
    if($_POST["length"] != -1)  
    {  
         $this->db->limit($_POST['length'], $_POST['start']);  
    }  
    $query = $this->db->get();
    return $query->result();
}

function get_filtered_data(){
    $this->make_query();
    $query =$this->db->get();
    return $query->num_rows();
}

function get_all_data(){
  $this->db->select("*");
  $this->db->from($this->table);
  return $this->db->count_all_results();

  //   $this->db->select('p_invoice_no,supplier_name');
  //   $this->db->from('purchase');
  //   $this->db->join('supplier','supplier.id = purchase.supplier_id');
  //  // $this->db->where('supplier.id=purchase.supplier_id');                  
  //   $this->db->where('purchase_category','2');                  
  //   $query = $this->db->get();
  //   return $query->count_all_results();
}

//End Server Side

  public function getChartPurchase(){
    $sql ="SELECT YEAR(entry_date) AS year, MONTHNAME(entry_date) AS month , COUNT(entry_date) AS count 
           FROM purchase WHERE entry_date >= NOW() - INTERVAL 6 MONTH GROUP BY MONTHNAME(entry_date) ORDER BY entry_date LIMIT 6";

    // $sql ="SELECT
    //       YEAR(entry_date) AS year,
    //       SUM(MONTH(entry_date) = 1) AS Jan ,
    //       SUM(MONTH(entry_date) = 2) AS Feb ,
    //       SUM(MONTH(entry_date) = 3) AS Mar ,
    //       SUM(MONTH(entry_date) = 4) AS Apr,
    //       SUM(MONTH(entry_date) = 5) AS May ,
    //       SUM(MONTH(entry_date) = 6) AS June,
    //       SUM(MONTH(entry_date) = 7) AS July,
    //       SUM(MONTH(entry_date) = 8) AS Aug,
    //       SUM(MONTH(entry_date) = 9) AS Sep ,
    //       SUM(MONTH(entry_date) = 10) AS Oct ,
    //       SUM(MONTH(entry_date) = 11) AS Nov ,
    //       SUM(MONTH(entry_date) = 12) AS Dece
    //       FROM purchase
    //       WHERE  entry_date >= NOW() - INTERVAL 6 MONTH 
    //       GROUP BY 1";

        $query = $this->db->query($sql);
        return $query->result();
  }


	public function getFPurchase()
    {
        $sql ="SELECT p.*, s.supplier_name 
        FROM purchase AS p, supplier AS s 
        WHERE p.purchase_type = '1' 
        AND p.purchase_category='2'
        AND s.id= p.supplier_id";
        $query = $this->db->query($sql);
        return $query->result();
    } 

    public function getLPurchase()
    {
        $sql ="SELECT p.*,s.supplier_name 
        FROM purchase AS p, supplier AS s 
        WHERE p.purchase_type = '1'
        AND p.purchase_category='1'
        AND s.id= p.supplier_id
        GROUP BY p.id";
        $query = $this->db->query($sql);
        return $query->result();
    } 
  
    public function getfRawHscodeImport($term,$calculation_year)
    {
        $sql="SELECT CONCAT(t1.item_name,'--(',t2.hs_code,')--(',t2.schedule,')--(',t2.calculate_year,')') AS name, t2.id AS hsid,t1.id
        FROM items AS t1
        INNER JOIN hs_code as t2
        ON t1.item_name LIKE '%$term%' OR t2.hs_code LIKE '%$term%', opening_61 as t3
        WHERE t1.hs_code_id = t2.id
        AND t1.hs_code = t2.hs_code
        AND t3.item_id = t1.id
        AND t2.schedule = 'cust_tarrif'
        AND t2.calculate_year=$calculation_year";
    
     $query=$this->db->query($sql);
      return $query->result();
    }


    public function getlRawHscodeImport($term,$calculation_year)
    {
        $sql="SELECT CONCAT(t1.item_name,'--(',t2.hs_code,')--(',t2.schedule,')--(',t2.calculate_year,')') AS name, t2.id AS hsid,t1.id
        FROM items AS t1
        INNER JOIN hs_code as t2
        ON t1.item_name LIKE '%$term%' OR t2.hs_code LIKE '%$term%' , opening_61 as t3
        WHERE t1.hs_code = t2.hs_code
        AND t3.item_id = t1.id
        AND t2.calculate_year=$calculation_year";
    
     $query=$this->db->query($sql);
      return $query->result();
    }


    function getRawItemByIdallProductionforeign($id)

    {
       
        $sql="SELECT i.*,u.abbr,hs.cd,hs.sd ,hs.vat ,hs.ait ,hs.rd ,hs.at ,hs.tti ,i.hs_code ,hs.description,hs.vat,hs.year_start,hs.year_end 
                FROM items AS i,hs_code AS hs, unit AS u 
                  WHERE i.unit_id=u.id  
                    AND hs.id=i.hs_code_id  
                    AND i.id='$id'";
        $query=$this->db->query($sql);
        return $query->row();
    }

  public function getLastPInvocieID()
  {
      $sql1="SELECT id FROM  `purchase` ORDER BY `id` DESC LIMIT 1";
      $query=$this->db->query($sql1);
      if( $query->num_rows() > 0 )
      {
          return $query->row()->id;
      } 
      return FALSE;
  }

  public function addPurchase($data)
  {

    if($this->db->insert('purchase', $data)){
        
        return $this->db->insert_id();
        // print_r($this->db->last_query());
        // exit;    
    }
    // print_r($this->db->last_query());
    // exit;
    return false;
  }

  public function addPurchaseItem($dataSet)
  {

  $insert=$this->db->insert_batch('purchase_item', $dataSet);
  // print_r($this->db->last_query());
  // exit();
  return $insert;

  }

  public function getLastTradingLocalPurchaseID()
  {
      $sql="SELECT id FROM purchase ORDER BY id DESC LIMIT 1";
      $query=$this->db->query($sql);
      if( $query->num_rows() > 0 )
      {
         return $query->row()->id;
     }
     return FALSE;
  }

  function getRawItemByIdallLocal($id){
    $sql="SELECT i.*,u.abbr,hs.cd,hs.sd,hs.vat,hs.id AS hsid,hs.ait,hs.rd,hs.at ,hs.tti,hs.description,hs.vat,hs.year_start,hs.year_end 
          FROM items AS i,hs_code AS hs, unit AS u 
          WHERE i.unit_id=u.id  
          AND hs.hs_code=i.hs_code
          AND hs.id=i.hs_code_id
          AND i.id= '$id'";
    $query=$this->db->query($sql);
    return $query->row();
  }
  function getServicePurchase()
  {
    $sql="SELECT p.*,s.supplier_name 
    FROM purchase AS p,  supplier AS s 
    WHERE p.purchase_type = '1' 
    AND p.purchase_category='3'
    AND s.id= p.supplier_id";
    $query=$this->db->query($sql);
    return $query->result();

 }

 public function getLastPurchaseID()
  {
      $sql1="SELECT id FROM  `purchase` ORDER BY `id` DESC LIMIT 1";
      $query=$this->db->query($sql1);
      if( $query->num_rows() > 0 )
      {
        return $query->row()->id;
    }
    return FALSE;
  }
  public function getRawServiceCodes($term,$calculation_year)
  {
      $sql="SELECT CONCAT(t1.item_name,'--(',t2.hs_code,')--(',t2.schedule,')--(',t2.year_end,')') AS name, t2.id AS hsid,t1.id AS itemid
      FROM items AS t1
      INNER JOIN hs_code as t2
      ON t1.item_name LIKE '%$term%' OR t2.hs_code LIKE '%$term%'
      WHERE t1.hs_code_id = t2.id
      AND t2.schedule = 'service'
      AND t2.calculate_year=$calculation_year";
     $query=$this->db->query($sql);
     return $query->result();    
      
  }
 function getRawItemByIdall($id)
{
    
   $sql="SELECT i.*,u.abbr,hs.sd,hs.vat,hs.id AS hsid,hs.description,hs.vat,hs.year_start,hs.year_end 
    FROM items AS i,hs_code AS hs, unit AS u 
    WHERE i.unit_id=u.id  
    AND hs.hs_code=i.hs_code
    AND i.id='$id'
    ";
     $query=$this->db->query($sql);
     return $query->row();
}
public function addPurchaseSItem($dataSet)
{
 
$insert=$this->db->insert_batch('purchase_item', $dataSet);

return TRUE;

}



  
}