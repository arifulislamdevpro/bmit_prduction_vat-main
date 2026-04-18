<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Userrole_model extends CI_Model {

	public function getUserrole()
    {
        $sql ="SELECT * FROM user_role";
        $query = $this->db->query($sql);
        return $query->result();

        // $this->db->select('*');
        // $this->db->from('permissions');
        // $query=$this->db->get();
        // return $query->result();
    }

    public function getAllpermission()
    {
        $sql ="SELECT * FROM permissions";
        $query = $this->db->query($sql);
        return $query->result();

        // $this->db->select('*');
        // $this->db->from('permissions');
        // $query=$this->db->get();
        // return $query->result();
    }

    function addRole($data)
    {
        // var_dump($data);
        // exit;

    	// $query="INSERT INTO `user_role`(`role_name`, `description`) VALUES (?,?)";

    	// if($this->db->query($query,$data))
    	// {
    	// 	return $this->db->insert_id();

        //     print_r($this->db->last_query());
        //     exit;
    	// }




        if($this->db->insert("user_role",$data)){
            // print_r($this->db->last_query());
            // exit;
            return $this->db->insert_id();
         }
        //  print_r($this->db->last_query());
        //  exit;
         return false;
    }

    public function addPermissionRole($permission)
    {
        $this->db->insert_batch('permission_role', $permission);
    }

    public function getParmition($id){
        $sql ="SELECT * FROM user_role WHERE id=$id";
        $query = $this->db->query($sql);
        return $query->result();
    }


    function isAdmin($id)
    {
        $sql1="SELECT role_name FROM  `user_role` WHERE id=$id";
        $query=$this->db->query($sql1);
        if( $query->num_rows() > 0 )
        {
            return $query->row()->role_name;
        } 
        return FALSE;
    }



    public function getRoles($id)
    {
    	$this->db->select('ur.id as userroll_id,ur.role_name as userrole_name,ur.description as ur_description,pr.permission_id as permission_id');
    	$this->db->from('user_role ur');
    	$this->db->join('permission_role pr','ur.id=pr.user_role_id');
    	$this->db->join('permissions p','p.id = pr.permission_id');
    	$this->db->where('ur.id',$id);
    	$query = $this->db->get();
    	return $query->result();
    }


    public function getEditpermission(){
        $query = $this->db->get('permissions');
    	return $query->result();
        
    }

    public function getPermissionRole($id)
    {
        $sqlp="SELECT * FROM  permission_role WHERE user_role_id=$id";
    	// $this->db->where('user_role_id',$id);
        $query = $this->db->query($sqlp);
    	return $query->result();
    }

    function updateRole($data)
    {
    	$query="UPDATE user_role SET role_name= ?,description=? WHERE id = ?";
    	if($this->db->query($query,$data))
    	{
    		return true;
    	}
    	return false;
    }

    function deletePermissionRole($id)
    {
    	$query="DELETE FROM permission_role WHERE user_role_id = ?";
    	if ($this->db->query($query,$id)) {
    		return true;
    	}
    	return false;
    }

    // public function deleteRoles($data)
    // {
    //     $sql="UPDATE user_role SET status= ? WHERE id =?";
    //     if($this->db->query($sql,$data)) {
    //         return true;
    //     }
    //     return FALSE;
    // }    

}