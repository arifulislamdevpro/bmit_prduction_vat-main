<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Vds_model extends CI_Model {

    public  function getSupplyVds() 
        {   
        $sql="SELECT sv.*,s.supplier_name
        FROM supply_vds AS sv,supplier AS s
        where  sv.supplier_id=s.id
        AND sv.vds_type= 1";
        
        $query = $this->db->query($sql);
            return $query->result();
        
        }
        public function getSupplier()
        {  
            $sql = "SELECT s.id,s.supplier_name FROM supplier AS s 
            WHERE id IN (SELECT supplier_id FROM purchase WHERE id IN (SELECT purchase_id FROM purchase_item WHERE vds = 1))";
            $query = $this->db->query($sql);
            return $query->result();
        }
        public function getPurchaseOrder(){
            $sql = "SELECT p.p_invoice_no FROM purchase AS p,supplier AS s WHERE s.id = p.supplier_id";
            $query = $this->db->query($sql);
            return $query->result();
        }

        public function getLastVInvocieID()
        {
            $sql="SELECT id FROM  `supply_vds` ORDER BY `id` DESC LIMIT 1";
            $query=$this->db->query($sql);
            if( $query->num_rows() > 0 )
            {
                return $query->row()->id;
            } 
            return FALSE;
        }

        public function addVds($data)
        {
            // $info=$this->db->insert('supply_vds', $data);
            // print_r($this->db->last_query());
            // exit;
           
          if($this->db->insert('supply_vds', $data))
          {
                // print_r($this->db->last_query());
                // exit;
              
              return $this->db->insert_id();    
          }
        //   print_r($this->db->last_query());
        //   exit;
          return false;
        }

        
    
        public function addVdsItem($dataSet)
        {
            // $info=$this->db->insert_batch('supply_vds_item', $dataSet);
            // print_r($this->db->last_query());
            // exit;
        
                // echo "<pre>";
                // print_r($dataSet);
                // exit();
        $this->db->insert_batch('supply_vds_item', $dataSet);
        //print_r($this->db->last_query());
        //exit();
        return TRUE;
        
        }
        function getInvoiceItemByIdall($id)
        {
        
            // $sql="SELECT p.vendor_invoice,s.name,i.vds
            // FROM purchase AS p,supplier AS s,purchase_item AS i
            // WHERE p.supplier_id = s.id AND p.id=i.purchase_id AND i.vds=1 AND s.id=$id
            // GROUP BY p.vendor_invoice
            // ";
            $sql="SELECT p.vendor_invoice,s.supplier_name,i.vds
            FROM purchase AS p,supplier AS s,purchase_item AS i
            WHERE p.supplier_id = s.id AND p.id=i.purchase_id AND i.vds=1 AND s.id=$id
            AND p.vendor_invoice not in (select invoice_no from supply_vds_item)
            GROUP BY p.vendor_invoice
            ";
            $query=$this->db->query($sql);
            return $query->result();
        }
        
    public function getInvoiceDetailsByVendor($id){
        // $sql = "SELECT pr.grand_total,pr.chalan_date, pr.total_tax, (
        //     SELECT SUM(tax_amount) AS tax_amount
        //     FROM purchase_item
        //     WHERE purchase_id = (
        //     SELECT id
        //     FROM purchase
        //     WHERE vendor_invoice = '$id' AND vds =1)) AS tax_amount
        //     FROM purchase AS pr WHERE pr.vendor_invoice = '$id'
        // ";
        $sql = "SELECT pr.grand_total,pr.chalan_date, pr.total_tax,
        (
         SELECT SUM(tax_amount) AS tax_amount
             FROM purchase_item
             WHERE purchase_id =
                 (
                     SELECT id
                     FROM purchase
                     WHERE vendor_invoice = '$id' AND vds =1
                     )
         ) AS tax_amount
            FROM purchase AS pr WHERE pr.vendor_invoice = '$id' 
            AND pr.vendor_invoice not in (select invoice_no from supply_vds_item)
        ";
        $query = $this->db->query($sql);
        return $query->row();

    }
    public function getData()
    {
      return $this->db->get('company_settings')->result();
    }

    public function getVdsinfoById($id) 
    {
        $sql="SELECT sv.vds_no,sv.entry_date  
        FROM supply_vds AS sv
       where  sv.id=$id";
       $query = $this->db->query($sql);
       return $query->result();
      
    }

    public function getVdsDetails($id) 
    {

        $sql="SELECT svi.*,sv.vds_no,s.supplier_name,s.s_bin_nid,s.s_address   
         FROM supply_vds_item AS svi,supply_vds AS sv,supplier AS s
        where svi.vds_id=sv.id AND svi.supplier_id=s.id AND sv.id=$id";
        $query = $this->db->query($sql);
        return $query->result(); 
    }


    public  function getSupplyVdsItem($id) 
    {   
       $sql="SELECT *
       FROM supply_vds_item 
       where  id=$id";
    
    $query = $this->db->query($sql);
        return $query->result();
      
    }
}
