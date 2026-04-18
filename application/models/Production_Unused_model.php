<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Production_Unused_model extends CI_Model
{
	public function __construct(){
        parent:: __construct();
    }

    public function getData(){
      $sql = "SELECT * FROM unused_data WHERE unused_type ='1'";
      $query = $this->db->query($sql);
      return $query->result();
    }
    
    function getChalanall()
    {
        $sql="SELECT p.* from purchase as p";
        $query=$this->db->query($sql);
        return $query->result();
    }

    function getInvoiceItemName($id)
    {
    
        $sql="SELECT p.*,i.item_name
        FROM purchase_item AS p,items AS i
        WHERE p.item_id=i.id AND p.purchase_id='$id'";
        $query=$this->db->query($sql);
        return $query->result();
    }
    public function getInvoiceItemData($itemId,$purId){
      $sql="SELECT p.*,i.item_name
      FROM purchase_item AS p,items AS i
      WHERE p.item_id=i.id AND p.item_id='$itemId' and p.purchase_id='$purId'";      
     $query=$this->db->query($sql);      
     return $query->result();
   }
   public function getInvoice61info($itemId, $purId){
        $sql="SELECT serial_no FROM sub_61_table  WHERE  item_id = '$itemId' AND p_pr_d_invoice = (SELECT vendor_invoice FROM purchase WHERE id = '$purId')";      
      $query=$this->db->query($sql);      
      return $query->result();
    }

    public function getLastDInvocieID()
    {
        $sql="SELECT id FROM  `unused_data` ORDER BY `id` DESC LIMIT 1";
        $query=$this->db->query($sql);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->id;
        } 
        return FALSE;
    }

    public function addUnused($unused)
        {
          if($this->db->insert('unused_data', $unused))
          {
              return $this->db->insert_id();    
          }
          return false;
        }


    
    public function addUnusedItem($dataSet)
    {
    $this->db->insert_batch('unused_item', $dataSet);
    return TRUE;
    
    }
 

    public function getMushakItem($id){
      $sql = "SELECT unused_data.*,unused_item.*,i.item_name,hs.hs_code FROM unused_data,unused_item,items AS i,hs_code as hs WHERE unused_data.id=unused_item.unused_id AND i.hs_code_id=hs.id AND unused_item.item_id=i.id AND unused_data.id = $id ";
        $query = $this->db->query($sql);
        return $query->result();
    }



 




}