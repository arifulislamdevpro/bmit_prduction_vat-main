
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_67_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getProductionCreditDetails($id){
        $sql="SELECT t1.credit_note_no,t1.note,t1.vichle_info,DATE_FORMAT(t1.cn_issue_date, '%d-%m-%Y') DATEONLY, DATE_FORMAT(t1.cn_issue_date,'%H:%i:%s') TIMEONLY ,
        t2.*, t3.customer_name,t3.c_bin_nid,t3.c_address, t4.sales_invoice,t4.cdate 
        FROM credit_note AS t1 INNER JOIN credit_note_item AS t2 ON t1.id = t2.credit_note_id 
        INNER JOIN customers AS t3 ON t1.customer_id = t3.id 
        INNER JOIN sales AS t4 ON t1.sales_id = t4.id 
        WHERE t1.id='$id'";
       $query = $this->db->query($sql);
       return $query->result(); 
    }
}