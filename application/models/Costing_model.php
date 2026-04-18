<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Costing_model extends CI_Model {

	public function getCostings()
    {
        $sql ="SELECT * FROM costing";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getCostingById($id)
    {

        $this->db->select('*');
        $this->db->from('costing');
        $this->db->where('id', $id);
         return $this->db->get()->row();
         
     
    }


    public function insert($costing)
    {
    
     if($this->db->insert("costing",$costing)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }

   public function insert_excel($data)
   {
   
    if($this->db->insert_batch("costing",$data)){
       // print_r($this->db->last_query());
       // exit;
      return true;
    }
    return false;
   }
   
   public function update($id,$costing)
    {

        $this->db->where('id',$id);
        if($this->db->update("costing",$costing)){
            return TRUE;
        }
        return FALSE;
    }

  // public function delete($costing)
  // {
  //   $sql="UPDATE costing set status = ? WHERE id = ? ";
  //   if($this->db->query($sql,$costing)) {
  //     return true;
  //   }
  //   return FALSE;
  // }
}