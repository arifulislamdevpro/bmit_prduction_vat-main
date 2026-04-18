<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit_model extends CI_Model {

	public function getUnits()
    {
        $sql ="SELECT * FROM unit";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getUnitById($id)
    {

        $this->db->select('*');
        $this->db->from('unit');
        $this->db->where('id', $id);
         return $this->db->get()->row();
         
     
    }


    public function insert($unit)
    {
    
     if($this->db->insert("unit",$unit)){

       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }

   public function insert_excel($data){
    if($this->db->insert_batch("unit",$data)){
      return true;
    }
    return false;
   }
   
   public function update($id,$unit)
    {

        $this->db->where('id',$id);
        if($this->db->update("unit",$unit)){
            return TRUE;
        }
        return FALSE;
    }





  // public function delete($unit)
  // {
  //   $sql="UPDATE unit set status = ? WHERE id = ? ";
  //   if($this->db->query($sql,$unit)) {
  //     return true;
  //   }
  //   return FALSE;
  // }
}