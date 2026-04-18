<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
	public function __construct(){
        parent::__construct();
        $logged_in = $this->session->userdata('logged_in');
        if($logged_in){
          redirect('Dashboard');
        }
  
        // load user model 
        $this->load->model('User_model');
      }
  
      public function index(){ 
        $data['title'] = 'Log In';    
        $this->load->view('login',$data);
      }


      public function login(){
        //   var_dump($_POST);
        //   exit;

        $this->form_validation->set_rules('username', 'Username', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required|md5');
        if($this->form_validation->run() == FALSE){
        //   var_dump($_POST);
        //   exit;
          $this->load->view('login');
        }else{
        //   var_dump($_POST);
        //   exit;
        
          $username   = $this->input->post('username', TRUE);
          $password   = $this->input->post('password', TRUE);
          $result     = $this->User_model->checkUser($username, $password);
          $id         =$result->id;
          $sale_center= $this->User_model->getSalesCenters($id);
          $permission = $this->User_model->getUserPermission($id);
          if(!empty($result)){
            $user['name']               = $result->first_name .' '.$result->last_name;
            $user['username']           = $result->user_name;
            $user['user_id']            = $result->id;
            $user['pro_img']            = $result->pro_img;
            $user['sale_center_id']     = $result->sale_center_id;
            
            $user['logged_in']  = TRUE;
            $this->session->set_userdata($user);
            $this->session->set_userdata($sale_center);
            $this->session->set_userdata("permission",$permission);
            redirect('Dashboard');
          }else{
            $this->session->set_flashdata("error", "username & password didn't match please try again");
            redirect('Auth');
          }
        }
      }

     

  }