<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cpccode_model extends CI_Model {

	public function getCpccode()
    {
        $sql ="SELECT * FROM cpc_code";
        $query = $this->db->query($sql);
        return $query->result();

        
    }

    public function getCpccodeById($id)
    {

        $this->db->select('*');
        $this->db->from('cpc_code');
        $this->db->where('id', $id);
         return $this->db->get()->row();
    }


    public function insert($cpccode)
    {
    
     if($this->db->insert("cpc_code",$cpccode)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }
   public function insert_excel($data){
   
    if($this->db->insert_batch("cpc_code",$data)){

      return true;
    }
    return false;
   }

   
   public function update($id,$cpccodes)
    {
  
        $this->db->where('id',$id);
        if($this->db->update("cpc_code",$cpccodes)){
            return TRUE;
        }
        return FALSE;
    }


  
}