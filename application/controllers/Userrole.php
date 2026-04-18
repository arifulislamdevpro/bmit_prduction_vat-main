<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Userrole extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Userrole_model');
	}


	public function index()
	{
		$data['title'] = 'User Role';
		$data['userrole'] = $this->Userrole_model->getUserrole();
		$this->load->view('gensettings/userrole/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'User Role Add';
		$data['permission'] = $this->Userrole_model->getAllpermission();
		$this->load->view('gensettings/userrole/add', $data);
	}




	public function create()
	{
        $this->form_validation->set_rules('role_name','Role Name','required');
		$this->form_validation->set_rules('description','Description','required');

		$permission = $this->input->post('permission');	


		if($this->form_validation->run() == true)
		{
            // echo "ok";
            // exit;
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Add role';

			
			$data['role_name']=$this->input->post('role_name');
			$data['description']=$this->input->post('description');

			$role_id = $this->Userrole_model->addRole($data);
			

			

			$permission_role=array();
			if(isset($role_id)){
				$i=0;
				
				foreach ($permission as $value) {
					$permission_role[$i]=array(
						'permission_id' => $value,
						'user_role_id'       => $role_id
					);
					$i++;
				}			
			}
			else
			{
				$this->session->set_flashdata('error', 'Failed to add new group.');
	        	redirect("Userrole",'refresh');
			}

			$this->Userrole_model->addPermissionRole($permission_role);
			$this->Log_model->tableInsert('log',$logItem);
			redirect('Userrole','referesh');
		}
        echo "false";
        exit;
	}



	public function edit($id)
	{
		$name = $this->Userrole_model->isAdmin($id);
		
		if(isset($name))
		{
			if($name == "admin")
			{
				redirect("Userrole","refresh");
			}
		}
        $data['title'] = 'User Role Edit';
		$data['roles']=$this->Userrole_model->getRoles($id);
		$data['user_role']=$this->Userrole_model->getParmition($id);
		$data['permission'] = $this->Userrole_model->getEditpermission();
		$this->load->view('gensettings/userrole/edit', $data);
	}



	public function update()
	{
		// var_dump($_POST);
		// die;

        $id=$this->input->post('role_id');
		$this->form_validation->set_rules('role_name','Role Name','required');
		$this->form_validation->set_rules('description','Description','required');

		$permission = $this->input->post('permission');	
		$database_id = "";
		$form_id = "";

		$data= $this->Userrole_model->getPermissionRole($id);
		// print_r($data);
		// exit();

		foreach ($data as $value) {
			$database_id .= $value->permission_id.',';
		}
		foreach ($permission as $value) {
			$form_id.= $value.',';
		}

		if($this->form_validation->run() == true)
		{
			$logItem['log_date']=date("Y-m-d H:i:s"); 
			$logItem['user_id']=$this->session->userdata("user_id");
			$logItem['msg']='Edit role';

			$user_data['name']=$this->input->post('role_name');
			$user_data['description']=$this->input->post('description');
			$user_data['id']=$id;

			if($this->Userrole_model->updateRole($user_data))
			{
				if($form_id == $database_id){
					redirect('Userrole','referesh');	
				}
				else{
					$permission_role=array();
					if(isset($id)){
						$i=0;
						
						foreach ($permission as $value) {
							$permission_role[$i]=array(
								'permission_id' => $value,
								'user_role_id'  => $id
							);
							$i++;
						}			
					}
					if($this->Userrole_model->deletePermissionRole($id))
					{
						$this->Userrole_model->addPermissionRole($permission_role);
						$this->Log_model->tableInsert('log',$logItem);	
						redirect('Userrole','referesh');
					}
				}	
			}
		}
	}



	// public function delete($id)
	// {	
		
	// 	$data=array(
	// 		'status' => 1,
	// 		'id' => $id
	// 	);
	// 		$logItem['log_date']=date("Y-m-d H:i:s"); 
	// 		$logItem['user_id']=$this->session->userdata("userId");
	// 		$logItem['msg']='delete role';

	// 	if($this->Userrole_model->deleteRoles($data))
	// 	{
	// 		if($this->Userrole_model->deletePermissionRole($id)){
	// 			$this->Log_model->tableInsert('log',$logItem);	
	// 			$this->session->set_flashdata('success', 'Roles Deleted successfully.');
	//             redirect("Userrole",'refresh');
    //     	}
	// 	}
	// 	else{
	// 		$this->session->set_flashdata('error', 'Failed to Deleted Roles.');
	//         redirect("Userrole",'refresh');
	// 	}
	// }


}
