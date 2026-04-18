<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CustomHouse_model extends CI_Model {

	public function getChouse()
    {
        $sql ="SELECT * FROM custom_house";
        $query = $this->db->query($sql);
        return $query->result();

        
    }


    public function insert($chouse)
    {
    
     if($this->db->insert("custom_house", $chouse)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }
   
   public function insert_excel($data){

    if($this->db->insert_batch("custom_house",$data)){

      return true;
    }
    return false;
   }


   public function getChouseById($id)
    {

        $this->db->select('*');
        $this->db->from('custom_house');
        $this->db->where('id', $id);
         return $this->db->get()->row();
    }
   
   public function update($id,$chouse)
    {
  
        $this->db->where('id',$id);
        if($this->db->update("custom_house",$chouse)){
            return TRUE;
        }
        return FALSE;
    }

    // public function delete($chouse)
    // {
    //     // var_dump($unit);
    //     // exit;
    //     echo $sql="UPDATE custom_house set delete_status = ? WHERE id = ? ";
    //     if($this->db->query($sql,$chouse)) {
    //     return true;
    //     }
    //     return FALSE;
    // }
  
}