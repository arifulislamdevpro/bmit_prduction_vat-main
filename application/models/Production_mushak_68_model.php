<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_mushak_68_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}
	
    public function getdetails($id){
        $sql="SELECT dbi.*,db.debit_note_no,db.note,db.vichle_info,
        DATE_FORMAT(db.dn_issue_date, '%d-%m-%Y') DATEONLY,
        DATE_FORMAT(db.dn_issue_date,'%H:%i:%s') TIMEONLY ,
        s.supplier_name,s.s_bin_nid,s.s_address,p.vendor_invoice,p.chalan_date   
        FROM debit_note_item AS dbi,debit_note AS db,supplier AS s,purchase AS p
        where dbi.debit_note_id=db.id AND db.supplier_id=s.id AND db.purchase_id=p.id AND db.debit_note_type=1 AND db.id=$id";
        $query = $this->db->query($sql);
        return $query->result(); 
    }
}