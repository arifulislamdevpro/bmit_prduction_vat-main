<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class SalesCenter extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Sale_center_model');
        $this->load->library('session');
    }

    public function index() {
        $data['title'] 		= 'Sales Center'; 
        $data['sale_centers'] = $this->Sale_center_model->getAll();
        $this->load->view('sale_center/index', $data);
    }

    public function add() {
        $data['title'] 		= 'Add New Sales Center';
        $this->load->view('sale_center/add',  $data);
    }

    public function create() {
        $this->form_validation->set_rules('sc_name',"Sale Center Name", 'required');
        $this->form_validation->set_rules('sc_email',"Sale Center Email", 'required');
        $this->form_validation->set_rules('sc_phone',"Sale Center Phone", 'required');
        $this->form_validation->set_rules('sc_address',"Sale Center Address", 'required');


        if ($this->form_validation->run() == true)
        {
            $info= $this->input->post();
            $data=[
                'sc_name'           =>$info['sc_name'],
                'sc_email'          =>$info['sc_email'],
                'sc_phone'          =>$info['sc_phone'],
                'sc_address'        =>$info['sc_address'],
                // 'role_id'         =>'3',
                'user_id'           =>$this->session->userdata("user_id"),
                'status'            =>'1'
               
            ];
            $this->Sale_center_model->insert($data);
            $this->session->set_flashdata('message', 'Sale Center added Successfully');

            $data['title'] 		= 'Sales Center'; 
            $data['sale_centers'] = $this->Sale_center_model->getAll();
            $this->load->view('sale_center/index', $data);
        }
        else{
            $this->session->set_flashdata('error', 'Sale Center added Failed');
            $data['title'] 		= 'Add New Sales Center';
            $this->load->view('sale_center/add',  $data);
        }
    }

    public function edit($sc_id) {
        $data['title'] 		= 'Edit Sales Center'; 
        $data['sale_center_id'] = $sc_id;
        $data['sale_center'] = $this->Sale_center_model->getDataById($sc_id);
        $this->load->view('sale_center/edit', $data);
    }

    public function update() {
        $this->form_validation->set_rules('sc_name',"Sale Center Name", 'required');
        $this->form_validation->set_rules('sc_email',"Sale Center Email", 'required');
        $this->form_validation->set_rules('sc_phone',"Sale Center Phone", 'required');
        $this->form_validation->set_rules('sc_address',"Sale Center Address", 'required');
        
        if ($this->form_validation->run() == true)
        {
            $info= $this->input->post();
            $data=[
                'sc_name'       =>$info['sc_name'],
                'sc_email'           =>$info['sc_email'],
                'sc_phone'      =>$info['sc_phone'],
                'sc_address'        =>$info['sc_address'],
                'user_id'         =>$this->session->userdata("user_id"),
              
            ];
            $sale_center_id = $this->input->post('sc_id');
            $this->Sale_center_model->update($sale_center_id,$data);
            $this->session->set_flashdata('message', 'Sale Center Updated Successfully');


            $data['title'] 		= 'Sales Center'; 
            $data['sale_centers'] = $this->Sale_center_model->getAll();
            $this->load->view('sale_center/index', $data); 
        }         
        else{
            $this->session->set_flashdata('error', 'Sale Center Updated Failed');

            $data['title'] 		= 'Sales Center'; 
            $data['sale_centers'] = $this->Sale_center_model->getAll();
            $this->load->view('sale_center/index', $data); 
        }
    }

    public function changeStatus($sc_id) {
        $edit = $this->Sale_center_model->changeStatus($sc_id);
        $this->session->set_flashdata('success', 'Sale Center '.$edit.' Successfully');
        redirect('SalesCenter');
    }



    public function excel_up(){
        $data['title'] = 'Sales Center Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('sale_center/excel',$data);
    }
    
    public function excelUpload(){
    
        $upload_file = $_FILES['exl_file']['name'];
        $extension = pathinfo($upload_file, PATHINFO_EXTENSION);
    
        if($extension =='csv'){
            $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();
        }else if($extension=='xls'){
            $reader= new \PhpOffice\PhpSpreadsheet\Reader\Xls();
        }else 
        {
            $reader= new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
        }
    
        $spereadsheet =$reader->load($_FILES['exl_file']['tmp_name']);
    
        $sheetdata = $spereadsheet->getActiveSheet()->toArray();
        $sheetcount = count($sheetdata);
    
        if($sheetcount > 0){
            $data = array();
    
            for($i= 1; $i < $sheetcount; $i++){
                $sc_name            = $sheetdata[$i][0];
                $sc_email           = $sheetdata[$i][1];
                $sc_phone           = $sheetdata[$i][2];
                $sc_address         = $sheetdata[$i][3];
                $status             = '1';
                $user_id            = $this->session->userdata("user_id");
               
            
    
                $data[] = array(
                    'sc_name'            => $sc_name,
                    'sc_email'           => $sc_email,
                    'sc_phone'           => $sc_phone,
                    'sc_address'         => $sc_address,
                    'status'             => $status,
                    'user_id'            => $user_id
                );
    
            }
    
            $insert = $this->Sale_center_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'Sales Center Update successfully.');
            redirect("SalesCenter",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'Sales Center Update Failed.');
               redirect("SalesCenter/excel_up",'refresh');
            }
         }else{
            redirect("SalesCenter/excel_up",'refresh');
         }

    }




}