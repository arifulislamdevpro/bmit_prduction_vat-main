<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Production_Payble91_model extends CI_Model{  
    function __construct()
    {
        parent::__construct();
    }
    public function getPay(){   
        $sql ="SELECT * FROM payble_mushak WHERE business_type = '1'";
        $query = $this->db->query($sql);
        return $query->result();
    }  
    public function addPay($payble)
    {
        // var_dump($payble);
        // exit;
        // $info=$this->db->insert('treasurry_challan',$challan);
        // print_r($this->db->last_query());
        // exit;
        if($this->db->insert("payble_mushak",$payble)){
             return true;
        }
        return false;
        
    }
}
?>