<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Currency_model extends CI_Model {

	public function getCurrency()
    {
        $sql ="SELECT * FROM currency";
        $query = $this->db->query($sql);
        return $query->result();

    }

    public function getCurrencyById($id)
    {

        $this->db->select('*');
        $this->db->from('currency');
        $this->db->where('id', $id);
         return $this->db->get()->row();
         
     
    }


    public function insert($currency)
    {
    
     if($this->db->insert("currency",$currency)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }


   
   public function update($id,$currency)
    {

        $this->db->where('id',$id);
        if($this->db->update("currency",$currency)){
            return TRUE;
        }
        return FALSE;
    }





  // public function delete($currency)
  // {
  //   $sql="UPDATE currency set status = ? WHERE id = ? ";
  //   if($this->db->query($sql,$currency)) {
  //     return true;
  //   }
  //   return FALSE;
  // }
}