<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('User_model');
	}


	public function index()
	{
		$data['title'] = 'Users';
		$data['users'] = $this->User_model->getUser();
		$this->load->view('gensettings/users/index', $data);
	}



	public function add()
	{	
        $data['title']      = 'Permission Add';
        $data['userrole']   = $this->User_model->getUserRole();
        $data['salescenter']   = $this->User_model->getSalesCenter();
        $this->load->view('gensettings/users/add', $data);
	}

	public function view($id)
	{
		$data['title'] = 'User Details';
		$data['users'] = $this->User_model->getUserinfo($id);
        // $user_id=$data['users']->id;
        // $data['user_log']=$this->User_model->getUserLog($user_id);
		$this->load->view('gensettings/users/view', $data);
	}

    public function employEdit($id)
	{
		$data['title']    = 'Edit Info';
		$data['useredit'] = $this->User_model->getUserinfo($id);
        $data['userrole'] = $this->User_model->getUserRole();
		$this->load->view('gensettings/users/edit', $data);
	}
	
	public function do_upload($image)
	{

        if(!empty($image)){
        
            $type = explode('.',$_FILES["nid_scan"]["name"]);
            $type = $type[count($type)-1];
            $name = uniqid(rand()).'.'.$type;
            $url = './assets/images/'.$name;//uniqid(rand()).'.'.$type;

                if(in_array($type,array("jpg","jpeg","gif","png"))){
                    
                    if(is_uploaded_file($_FILES["nid_scan"]["tmp_name"])){
                        
                        if(move_uploaded_file($_FILES["nid_scan"]["tmp_name"],$url)){

                            return $name;
                        }
                    }    
                }
                return  "";        
        }
    }

	public function do_upload1($image)
	{
        if(!empty($image)){
            $type = explode('.',$_FILES["pro_img"]["name"]);
            $type = $type[count($type)-1];
            $name = uniqid(rand()).'.'.$type;
            $url = './assets/images/'.$name;//uniqid(rand()).'.'.$type;
                if(in_array($type,array("jpg","jpeg","gif","png"))){
                     if(is_uploaded_file($_FILES["pro_img"]["tmp_name"])){ 
                        if(move_uploaded_file($_FILES["pro_img"]["tmp_name"],$url)){
                            return $name;
                        }
                    }    
                }
                return  "";        
        }
    }

	


	
    public function create()
	{
		$this->form_validation->set_rules('first_name', 'Enter First Name ', 'required');
		$this->form_validation->set_rules('last_name', 'Enter Last Name ', 'required');
		$this->form_validation->set_rules('user_name', 'Enter User Name ', 'required|is_unique[users.user_name]');
		$this->form_validation->set_rules('email', 'Enter Email ', 'required|is_unique[users.email]');
		$this->form_validation->set_rules('user_nid', 'Enter Nid', 'required|is_unique[users.user_nid]');
		$this->form_validation->set_rules('user_phone', 'Enter Phone ', 'required|is_unique[users.user_phone]');
		$this->form_validation->set_rules('role_id', 'Enter Role ', 'required');
		$this->form_validation->set_rules('password', 'Enter Password ', 'required');
		$this->form_validation->set_rules('status', 'Enter Permission Name ', 'required');
	

		if ($this->form_validation->run() == true)
        {
			if(isset($_FILES['nid_scan']['name'])){
				$image = $_FILES['nid_scan']['name'];
				$nid_image=$this->do_upload($image);
			}
	
			if(isset($_FILES['pro_img']['name'])){
				$image = $_FILES['pro_img']['name'];
				$pro_image=$this->do_upload1($image);
			}

            $users = array(
                 'user_type'  => $this->input->post('user_type'),
                 'sale_center_id' => $this->input->post('sales_c_id'),
                 'first_name' => $this->input->post('first_name'),
                 'last_name'  => $this->input->post('last_name'),
                 'user_name'  => $this->input->post('user_name'),
                 'email'      => $this->input->post('email'),
                 'user_nid'   => $this->input->post('user_nid'),
                 'nid_scan'   => $nid_image,
                 'pro_img'    => $pro_image,
                 'user_phone' => $this->input->post('user_phone'),
                 'role_id'    => $this->input->post('role_id'),
                 'password'   => md5($this->input->post('password')),
                 'status'     => $this->input->post('status'),
                 'user_id'    => $this->session->userdata("user_id")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Users';  
        }

        if (($this->form_validation->run() == true) && $this->User_model->insert($users))
        {
           
            $this->session->set_flashdata('message', 'Users Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Users",'refresh');
        }     
        else
        {  
            $data['title']      = 'User Add';
            $data['userrole']   = $this->User_model->getUserRole();
            $this->load->view('gensettings/users/add', $data);
            
           //redirect("users/add",'refresh');
          // $this->load->view('users/add');
        }

	}

	public function updatestatus(){
			 $status=$this->input->post('termStatus');
			 $id=$this->input->post('termId');
			 $date=date('Y-m-d H:i:s');

			 if ($status==0) {
				$status=1;
				$reason=$this->input->post('reason');
				$date=date('Y-m-d H:i:s');

			  } 
			  elseif($status==1) {
				$status=0;
				$reason=$this->input->post('reason');
				$date=date('Y-m-d H:i:s');
			  }

			// var_dump($status);
			// die();

		  $this->User_model->updateStatus($id,$status,$date,$reason); 
          redirect('Users','refresh');
	}


    public function profile($user_id)
        {
            $data['title'] = 'Users';
            $data['user'] = $this->User_model->getourUser($user_id );
            $this->load->view('Auth/profile',$data);
        }


    public function edit()
        {
               
            $user_id = $this->input->post('id');
           
            if(!empty($_FILES['pro_img']['name']))
            {
                $image = $_FILES['pro_img']['name'];
                $temp=$this->input->post('temp');
    
                if(!empty($temp)){
                    unlink('assets/images/'.$temp);
                }
                
                $path=$this->do_upload1($image);
                //unlink($base);
            }
    
            if(empty($_FILES['pro_img']['name']))
            {
                $path=$this->input->post('temp');
            }
    
            $this->form_validation->set_rules('fname','First Name','required');
            $this->form_validation->set_rules('lname','Last Name','required');
            //$this->form_validation->set_rules('email','Email','required');
            $this->form_validation->set_rules('user_phone','Phone','required');
    
            if($this->form_validation->run()== true)
            {
                $data['email']=$this->input->post('email');	
                $data['first_name']=$this->input->post('fname');	
                $data['last_name']=$this->input->post('lname');	
                $data['user_phone']=$this->input->post('user_phone');	
                $data['pro_img']=$path;		
                $data['id']=$user_id;
    
                if($this->User_model->updateUser($data))
                {	
                    $data = $this->User_model->getourUser($user_id);
                    $data1=array(
                        'first_name'=>$data->first_name,
                        'last_name' =>$data->last_name,
                        'created_on'=>$data->created_on,
                        'pro_img'   =>$data->pro_img,
                        'user_phone'=>$data->user_phone,
                        'email'     =>$data->email
                    );
                    $this->session->set_userdata($data1);
                    redirect('Users/profile/'.$user_id,'refresh');
                }
            }
            else
            {
                $this->profile($user_id);
            }
        }




        public function change_password(){
      
                $data['title'] = 'Change Password';
                $user_id= $this->session->userdata("user_id");

                    // render
                    $data['user'] = $this->User_model->getourUser($user_id );

                    $this->load->view('Auth/change_password',$data);
        }

        public function logout(){ 
            $this->session->sess_destroy();
             redirect('Auth');
          }



        public function update(){
            $this->form_validation->set_rules('old', 'Current Password', 'required|alpha_numeric|min_length[6]|max_length[20]');
            $this->form_validation->set_rules('new', 'New Password', 'required|alpha_numeric|min_length[6]|max_length[20]');
            $this->form_validation->set_rules('new_confirm', 'Confirm Password', 'required|alpha_numeric|min_length[6]|max_length[20]');
        
            if($this->form_validation->run()){
                $cur_password   = md5($this->input->post('old'));
                $new_password   = md5($this->input->post('new'));
                $conf_password  = md5($this->input->post('new_confirm'));
                

                $userid = $this->session->userdata("user_id");
                $passwd = $this->User_model->getCurrPassword($userid);
                // var_dump('password');
                // die;
                if($passwd->password ==$cur_password ){
                    if($new_password ==$conf_password ){
                        if($this->User_model->updatePassword($new_password, $userid)){
                            $this->logout();
                            
                          
                            echo 'Password updated successfully';
                            
                        }
                        else{
                            echo 'Failed to update password';
                        }
                    }
                    else{
                        echo 'New password & Confirm password is not matching';
                    }
                }
                else{
                    echo'Sorry! Current password is not matching';
        
            }
        }
        else{
            echo validation_errors();
        }
    }    


    
    public function employeManageUP()
	{	
        // echo'<pre>';
        // var_dump($_POST);
        // exit;

        $userid = $this->input->post('id');

		$this->form_validation->set_rules('first_name', 'Enter Firstn Name ', 'required');
		$this->form_validation->set_rules('last_name', 'Enter Last Name ', 'required');
		$this->form_validation->set_rules('user_name', 'Enter User Name ', 'required');
		$this->form_validation->set_rules('email', 'Enter Email ', 'required');
		$this->form_validation->set_rules('user_nid', 'Enter Nid', 'required');
		$this->form_validation->set_rules('user_phone', 'Enter Phone ', 'required');
		$this->form_validation->set_rules('role_id', 'Enter Role ', 'required');
	

		if ($this->form_validation->run() == true)
        {
			if(isset($_FILES['nid_scan']['name'])){
				$image = $_FILES['nid_scan']['name'];
				$nid_image=$this->do_upload($image);
			}
	
		
            $users = array(
                 'first_name' => $this->input->post('first_name'),
                 'last_name'  => $this->input->post('last_name'),
                 'user_name'  => $this->input->post('user_name'),
                 'email'      => $this->input->post('email'),
                 'user_nid'   => $this->input->post('user_nid'),
                 'nid_scan'   => $nid_image,
                 'user_phone' => $this->input->post('user_phone'),
                 'id'         => $userid,
                 'role_id'    =>$this->input->post('role_id')
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Users';  



        }

        
        if (($this->form_validation->run() == true) && $this->User_model->employUP($users,$userid))
        {
           
            $this->session->set_flashdata('message', 'Users Update successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Users/",'refresh');
        }     
        else
        {  
            $data['title'] = 'User Add';
            //$this->load->view('gensettings/users/add', $data); 
            $this->session->set_flashdata('error', 'Update not successful.');
            redirect("Users/",'refresh');
        }

	}

}
