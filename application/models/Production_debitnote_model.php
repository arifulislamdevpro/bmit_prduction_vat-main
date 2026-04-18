<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_debitnote_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}

	public function getDebitNote()
    {
        $sql="SELECT * FROM debit_note WHERE debit_note_type = '1'";
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function getSupplier()
    {
        $this->db->select('id,supplier_name');
        $query=$this->db->get('supplier');
        return $query->result();
    }

    function getInvoiceItemByIdallProduction($id)
    {
    
        $sql="SELECT p.vendor_invoice,p.id,s.supplier_name
        FROM purchase AS p,supplier AS s
        WHERE  p.supplier_id= s.id AND purchase_type ='1' AND s.id='$id'";
        $query=$this->db->query($sql);
        return $query->result();
    }

    public function getAllPurchseItemById($id) 
    {
        $sql="SELECT p.grand_total,i.item_name,pi.* 
        FROM purchase_item AS pi ,purchase AS p,items AS i
        WHERE p.id=pi.purchase_id AND i.id=pi.item_id AND p.id=$id";
       $query = $this->db->query($sql);
       return $query->result();
    }

    public function getLastVInvocieID()
    {
        $sql="SELECT id FROM  `debit_note` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;
    }

    public function addDebit($data)
    {
        // $info=$this->db->insert('debit_note', $data);
        // print_r($this->db->last_query());
        // exit;
       
      if($this->db->insert('debit_note', $data))
      {
            // print_r($this->db->last_query());
            // exit;
          
          return $this->db->insert_id();    
      }
    //   print_r($this->db->last_query());
    //   exit;
      return false;
    }

    public function getStockLastRow($item_id){
        $sql = "SELECT * FROM inventory_stock WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row();
    }

    public function addStockItem($data){

        $insert=$this->db->insert_batch('inventory_stock', $data);
        return $insert; 
    }
    
    public function addDebitItem($dataSet){
    $info=$this->db->insert_batch('debit_note_item', $dataSet);
    // print_r($this->db->last_query());
    // exit;

        // echo "<pre>";
        // print_r($dataSet);
        // exit();
    //$this->db->insert_batch('debit_note_item', $dataSet);
    //print_r($this->db->last_query());
    //exit();
    return TRUE;

    }
    

}