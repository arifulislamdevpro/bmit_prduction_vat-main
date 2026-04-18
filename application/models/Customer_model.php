<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer_model extends CI_Model {

    public  function customerlierData()
    {
            $this->db->where('status','0');                  
            $data = $this->db->get('customers');
            return $data->result();
    } 



    public function insert($customer)
    {
    
     if($this->db->insert("customers",$customer)){
        // print_r($this->db->last_query());
        // exit;
       return true;
     }
     return false;
    }


    public function insert_excel($data)
    {
    
     if($this->db->insert_batch("customers",$data)){
        // print_r($this->db->last_query());
        // exit;
       return true;
     }
     return false;
    }



    public function edit($id){
      $edit="SELECT c.*,co.country_name , co.id AS c_id FROM customers AS c, countries AS co WHERE c.countery_id=co.id AND c.id='$id' ";
      $query = $this->db->query($edit);
      return $query->row();

    }

    public function shippingCountry($id){
      $edit=" SELECT country_name AS s_country_name , customers.shipping_countery_id AS c_id FROM countries,customers WHERE countries.id=customers.shipping_countery_id AND customers.id=$id";
      $equery=$this->db->query($edit);
      return $equery->row();
    }

    public function update($id,$customer)
    {
        $this->db->where('id',$id);
        if($this->db->update("customers",$customer)){

          // echo '<pre>';
          // print_r($this->db->last_query());
          //exit;

            return TRUE;
        }
        return FALSE;
    }
    public function delete($customer)
    {
      $sql="UPDATE customers set status = ? WHERE id = ? ";
      if($this->db->query($sql,$customer)) {
        return true;
      }
      return FALSE;
    }



}