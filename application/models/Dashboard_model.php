<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model {
    public function totalSales()
    {
        $sql ="SELECT SUM(`grand_total`) AS sales_total FROM `sales`";
        $query = $this->db->query($sql);
        return $query->row();        
    }

    public function totalPurchase()
    {
        $sql ="SELECT SUM(`grand_total`) AS purchase_total FROM `purchase`";
        $query = $this->db->query($sql);
        return $query->row();        
    }

    public function totalCustomers()
    {
        $sql ="SELECT COUNT(*) AS tc FROM `customers`";
        $query = $this->db->query($sql);
        return $query->row();        
    }
    public function totalSuppliers()
    {
        $sql ="SELECT COUNT(*) AS ts FROM `supplier` ";
        $query = $this->db->query($sql);
        return $query->row();        
    }
    
}