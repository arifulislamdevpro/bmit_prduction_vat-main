<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

	function checkUser($username, $password) {
		$sql = "SELECT * FROM users WHERE user_name = '$username' AND password = '$password' AND status = 0";
		$query = $this->db->query($sql);
		return $query->row();
	}

	public function getUser()
    {
        $sql ="SELECT u.*, r.role_name FROM users AS u,user_role AS r WHERE u.role_id =r.id";
        $query = $this->db->query($sql);
        return $query->result(); 
    }

    public function getSalesCenters($id){
        $sql ="SELECT u.*, sc.sc_name FROM users AS u,sale_center AS sc WHERE u.sale_center_id =sc.id AND u.id = '$id'";
        $query = $this->db->query($sql);
        return $query->result(); 
    }
    public function getSalesCenter(){
        $sql ="SELECT * FROM sale_center";
        $query = $this->db->query($sql);
        return $query->result(); 
    }
    
	public function getUserinfo($id)
    {
        $sql ="SELECT * FROM users WHERE id=$id";
        $query = $this->db->query($sql);
        return $query->result(); 
    }

	public function getUserRole()
    {
        $sql ="SELECT * FROM user_role WHERE status='0'";
        $query = $this->db->query($sql);
        return $query->result(); 
    }
    function getUserPermission($id)
	{
        $sql ="SELECT p.display_name
        FROM permissions AS p, user_role AS ur, users AS u, permission_role AS pr 
            WHERE u.role_id = ur.id 
                AND ur.id = pr.user_role_id 
                AND p.id = pr.permission_id 
                AND u.id = '$id'";
        $query = $this->db->query($sql);
        return $query->result(); 
       
	}

	public function insert($users)
    {
    
     if($this->db->insert("users",$users)){
        // print_r($this->db->last_query());
        //       exit;
       return true;
     }
    //  print_r($this->db->last_query());
    //  exit;
     return false;
   }

   public function employUP($users,$userid)
   {
    
    return $this->db->where('id', $userid)
    ->update('users', $users); 

    // $sql="UPDATE `users` SET 
    // `user_name`= ? ,
    // `first_name`= ? ,
    // `last_name`= ? ,
    // `email`= ? ,
    // `user_phone`= ? ,
    // `user_nid`= ? ,
    // `nid_scan`= ? 
    // WHERE id = $id";

    // if($this->db->query($sql,$users)){
    //     // print_r($this->db->last_query());
    //     // exit;
    //     return true;
    // }
    // return false;
   }

   public function updateStatus($id,$status,$date,$reason){ 
    $sql = "UPDATE users SET status='$status',terminate_date='$date',terminate_reason='$reason' WHERE id='$id'";
    $query = $this->db->query($sql);
    }

    // public function logged_in()
	// {
	

	// 	return (bool) $this->session->userdata('identity');
	// }

    public function getourUser($user_id){
      
        $sql ="SELECT * FROM users WHERE id=$user_id";
        $query = $this->db->query($sql);
    
        return $query->result(); 
    }

    function updateUser($data)
    {
        $sql="UPDATE `users` SET 
        `email`= ? ,
        `first_name`= ? ,
        `last_name`= ? ,
        `user_phone`= ? ,
        `pro_img`= ? 
        WHERE id = ?";
    
        if($this->db->query($sql,$data)){
            return true;
        }
        return false;
    }
    
    // function getUser($id)
    // {
    //     $this->db->where('id',$id);
    //     $query = $this->db->get('users');
    //     return $query->row();
    // }

    public function getCurrPassword($userid){
        $query = $this->db->where(['id'=>$userid])
                          ->get('users');
          if($query->num_rows() > 0){
              return $query->row();
          } 
        
    }
      
    public function updatePassword($new_password, $userid){
        $data = array(
            'password'=> $new_password
            );
            return $this->db->where('id', $userid)
                            ->update('users', $data);
                        
    }


}