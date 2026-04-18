
<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Production_R_vds_model extends CI_Model
{
		
  	public function __construct(){
        parent:: __construct();
    }

    public  function getReceiveVds() 
    {   
       $sql="SELECT rv.*,s.supplier_name
       FROM receive_vds AS rv,supplier AS s
       where  rv.customer_id=s.id
       AND r_vds_type = 1";
        $query = $this->db->query($sql);
        return $query->result();
      
    }

    public function getCustomerVds()
    {
        $sql = "SELECT c.id,c.customer_name FROM customers AS c WHERE id IN 
        (SELECT customer_id FROM sales WHERE id IN 
        (SELECT sales_id FROM sales_item WHERE vds = 1))";
        $query = $this->db->query($sql);
        return $query->result();
    }


    function getCInvoiceItemByIdall($id)
    {
        $sql="SELECT s.sales_invoice,c.customer_name
        FROM sales AS s,customers AS c,sales_item AS si
        WHERE s.customer_id = c.id AND s.id=si.sales_id  AND si.vds=1  AND c.id=$id
        AND s.sales_invoice not in (select invoice_no from receive_vds_item)
        GROUP BY s.sales_invoice";
        $query=$this->db->query($sql);
        return $query->result();
    }


    public function getSInvoiceDetailsByVendor($id)
    {
        $sql = "SELECT sr.grand_total,sr.date AS ch_date, sr.total_vat,
             (SELECT SUM(vat_amount) AS vat_amount FROM sales_item
             WHERE sales_id =(SELECT id FROM sales WHERE sales_invoice = '$id' AND vds =1)) 
             AS vat_amount FROM sales AS sr WHERE sr.sales_invoice = '$id' 
             AND sr.sales_invoice not in (select invoice_no from receive_vds_item)";
        $query = $this->db->query($sql);
        return $query->row();

    }



    public function addRVds($data)
    { 
          if($this->db->insert('receive_vds', $data))
          {
              return $this->db->insert_id();    
          }
          return false;
    }

    public function addRVdsItem($dataSet)
    {

        $this->db->insert_batch('receive_vds_item', $dataSet);
        return TRUE;
        
    }

}
