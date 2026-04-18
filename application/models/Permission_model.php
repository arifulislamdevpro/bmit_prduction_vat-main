<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission_model extends CI_Model {

	public function getPermissions()
    {
        $sql ="SELECT * FROM permissions";
        $query = $this->db->query($sql);
        return $query->result();

        // $this->db->select('*');
        // $this->db->from('permissions');
        // $query=$this->db->get();
        // return $query->result();
    }

    public function getPermissionById($id)
    {

        // $sql = "SELECT * FROM permissions WHERE id = '$id'";
        // $query = $this->db->query($sql);
        // return $query->row(); 


        $this->db->select('*');
        $this->db->from('permissions');
        $this->db->where('id', $id);
         return $this->db->get()->row();
         
        // print_r($this->db->last_query());
        //       exit;
    }


    public function insert($permissions)
    {
    
     if($this->db->insert("permissions",$permissions)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }


   
   public function update($id,$permissions)
    {
    
        /*$sql="UPDATE `permissions` SET `name`= ?,`symbol`= ? WHERE id = ?";*/
        $this->db->where('id',$id);
        if($this->db->update("permissions",$permissions)){
            return TRUE;
        }
        return FALSE;
    }



//   public function delete($id,$permissions)
//   {
//     $this->db->where('id',$id);
//     $this->db->update('permissions',$permissions);
//   }


  // public function delete($permissions)
  // {
  //   $sql="UPDATE permissions set status = ? WHERE id = ? ";
  //   if($this->db->query($sql,$permissions)) {
  //     return true;
  //   }
  //   return FALSE;
  // }
  

}