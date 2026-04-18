<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier_model extends CI_Model {

    public  function supplierData()
    {
            $this->db->where('status','0');                  
            $data = $this->db->get('supplier');
            return $data->result();
    } 

    public function getSupplierDetails($id){
      $sql = "SELECT * FROM supplier WHERE id = '$id'";
      $query = $this->db->query($sql);
      return $query->row();
  }

  
    public function insert($supplier)
    {
    
     if($this->db->insert("supplier",$supplier)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
     return false;
   }

   public function insert_excel($data)
    {
    
     if($this->db->insert_batch("supplier",$data)){
        // print_r($this->db->last_query());
        // exit;
       return true;
     }
     return false;
    }


   public function edit($id){
    $edit="SELECT s.*,c.country_name ,c.id AS c_id FROM supplier AS s, countries AS c WHERE s.country_id=c.id AND s.id=$id";
    $equery=$this->db->query($edit);
    return $equery->row();
    }

    public function update($id,$supplier)
    {

        $this->db->where('id',$id);
        if($this->db->update("supplier",$supplier)){
          // print_r($this->db->last_query());
          //     exit;
            return TRUE;
        }
        return FALSE;
    }
    public function delete($supplier)
    {
      $sql="UPDATE supplier set status = ? WHERE id = ? ";
      if($this->db->query($sql,$supplier)) {
        return true;
      }
      return FALSE;
    }



}