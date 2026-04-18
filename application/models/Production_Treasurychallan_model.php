<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Production_Treasurychallan_model extends CI_Model{  
    function __construct()
    {
        parent::__construct();
    }
    public function getChalan(){   
        $sql ="SELECT * FROM treasurry_challan WHERE business_type = '1'";
        $query = $this->db->query($sql);
        return $query->result();
    } 
    public function addChallan($challan)
    {
        // $info=$this->db->insert('treasurry_challan',$challan);
        // print_r($this->db->last_query());
        // exit;
        if($this->db->insert("treasurry_challan",$challan)){
             return true;
        }
        return false;
        
    }
}
?>