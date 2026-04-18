<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Production_ReceivableVoucher_model extends CI_Model{  
    function __construct()
    {
        parent::__construct();
    }
    public function getRvoucher(){   
        $sql ="SELECT * FROM receivable_voucher WHERE business_type = '1'";
        $query = $this->db->query($sql);
        return $query->result();
    }    
    public function addReceive($receivable)
    {
        // var_dump($payble);
        // exit;
        // $info=$this->db->insert('treasurry_challan',$challan);
        // print_r($this->db->last_query());
        // exit;
        if($this->db->insert("receivable_voucher",$receivable)){
             return true;
        }
        return false;
        
    }
}
?>