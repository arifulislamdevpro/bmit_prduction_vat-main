<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Permission_model');
	}


	public function index()
	{
		$data['title'] = 'Permission';
		$data['permissions'] = $this->Permission_model->getPermissions();
		$this->load->view('gensettings/permission/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'Permission Add';
        $this->load->view('gensettings/permission/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('permission_name', 'Enter Permission Name ', 'required');
        $this->form_validation->set_rules('display_name', 'Enter Display Name ', 'required');
        
       

        if ($this->form_validation->run() == true)
        {
            $permissions = array(
                 'permission_name' => $this->input->post('permission_name'),
                 'display_name'    => $this->input->post('display_name'),
                 'status'          => $this->input->post('status'),
                 'user_id'         => $this->session->userdata("user_id")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Permission';  
        }
        if (($this->form_validation->run() == true) && $this->Permission_model->insert($permissions))
        {
           
            $this->session->set_flashdata('message', 'Permission Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Permission",'refresh');
        }     
        else
        {  
            $data['title'] = 'Permission Add';
            $this->load->view('gensettings/permission/add', $data); 
            
            //redirect("permission/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'Permission Edit';
		$data['permission'] = $this->Permission_model->getPermissionById($id);
		$this->load->view('gensettings/permission/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('permission_name', 'Enter Permission Name ', 'required');
        $this->form_validation->set_rules('display_name', 'Enter Display Name ', 'required');
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('permission_id');

        $permissions = array(
                 'permission_name' => $this->input->post('permission_name'),
                 'display_name'    => $this->input->post('display_name'),
                 'status'          => $this->input->post('status'),
                 'user_id'         => $this->session->userdata("user_id"),
                 'updated_at'      => date("Y-m-d H:i:s")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update Permission';  
    }

    if(($this->form_validation->run() == true) && $this->Permission_model->update($id,$permissions))
    {
        $this->session->set_flashdata('message', 'permissions Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("Permission",'refresh');
    }   
    else
    {  
       $this->edit($id);
    }
	}



	// public function delete($id)
	// {	
    //     $permission=array(
    //         'status'         => 1,
    //         // 'delete_date'   => date("Y-m-d H:i:s"),
    //         'id'            => $id
    //         );

    //         $logItem['log_date']    = date("Y-m-d H:i:s"); 
    //         $logItem['user_id']     = $this->session->userdata("user_id");
    //         $logItem['msg']         = 'Delete Permission'; 

    //    if($this->Permission_model->delete($permission))
    //    {
    //      $this->session->set_flashdata('message', 'Permission Deleted successfully.');
    //      $this->Log_model->tableInsert('log',$logItem);
    //      redirect("Permission",'refresh');
    //     }
	// }
}
