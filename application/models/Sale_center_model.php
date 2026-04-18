<?php

class Sale_center_model extends CI_Model {


    public function getAll() {
        // $this->db->where('role_id', '3');
        return $this->db->get('sale_center')->result();
    }

    public function insert($data) {
        $this->db->insert('sale_center', $data);
        return $this->db->insert_id();
    }

    public function insert_excel($data){
     if($this->db->insert_batch("sale_center",$data)){
       return true;
     }
     return false;
    }


    public function getDataById($id) {
        $this->db->where('id', $id);
        return $this->db->get('sale_center')->row();
    }

    public function update($id,$data) {
        $this->db->where('id', $id);
        $this->db->update('sale_center', $data);
        return true;
    }

    public function delete($id) {
        $this->db->where('id', $id);
        $this->db->delete('sale_center');
        return true;
    }
    public function changeStatus($id) {
        $table=$this->getDataById($id);
             if($table[0]->status==0)
             {
                $this->update($id,array('status' => '1'));
                return "Activated";
             }else{
                $this->update($id,array('status' => '0'));
                return "Deactivated";
             }
    }

}