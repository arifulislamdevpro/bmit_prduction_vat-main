<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_sales_creditnote_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

    public function getCreditInv()
    {
        $sql="SELECT * FROM credit_note WHERE credit_note_type='1'";
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function getLastVInvocieID()
    {
        $sql="SELECT id FROM  `credit_note` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;
    }

    function getInvoiceItemByIdall($id)
    {
    
        $sql="SELECT s.sales_invoice,s.id,c.customer_name
        FROM sales AS s,customers AS c
        WHERE  s.customer_id= c.id AND c.id='$id'";
        $query=$this->db->query($sql);
        return $query->result();
    }


    public function getAllSalseItemById($id) 
    {
        $sql="SELECT s.grand_total,i.item_name,si.* 
        FROM sales_item AS si ,sales AS s,items AS i
        WHERE s.id=si.sales_id AND i.id=si.item_id AND s.id=$id";
       $query = $this->db->query($sql);
       return $query->result();
      
    }


    public function addProductionCredit($data)
    {
      if($this->db->insert('credit_note', $data))
      {
            // print_r($this->db->last_query());
            // exit;
          return $this->db->insert_id();    
      }
      return false;
    }

    public function addProductionCreditItem($dataSet)
    {
       $this->db->insert_batch('credit_note_item', $dataSet);
       return TRUE;

    }
}