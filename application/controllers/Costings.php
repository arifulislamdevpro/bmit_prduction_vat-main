<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Costings extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
        $this->load->model('Costing_model');
	}


    public function index()
	{
		$data['title']      = 'General Setting || Costing';
		$data['costing']    = $this->Costing_model->getCostings();
		$this->load->view('gensettings/costing/index', $data);
	}


	public function add()
	{	
        $data['title'] = 'Costing Add';
        $this->load->view('gensettings/costing/add', $data);
	}


	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('costing_name', 'Costing Name ', 'required');
       
        if ($this->form_validation->run() == true)
        {
            $costing = array(
                 'costing_name'    => $this->input->post('costing_name'),
                 'costing_type'    => $this->input->post('costing_type'),
                 'status'          => $this->input->post('status'),
                 'user_id'         => $this->session->userdata("user_id")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add costing';  
        }
        if (($this->form_validation->run() == true) && $this->Costing_model->insert($costing))
        {
           
            $this->session->set_flashdata('message', 'Costing Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Costings",'refresh');
        }     
        else
        {  
            $data['title'] = 'costing Add';
            $this->load->view('gensettings/costing/add', $data); 
            
            //redirect("costing/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'costing Edit';
		$data['costing'] = $this->Costing_model->getcostingById($id);
		$this->load->view('gensettings/costing/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('costing_name', 'Enter costing Name ', 'required');
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('costing_id');

        $costing = array(
                 'costing_name' => $this->input->post('costing_name'),
                 'costing_type' => $this->input->post('costing_type'),
                 'status'       => $this->input->post('status'),
                 'user_id'      => $this->session->userdata("user_id"),
                 'updated_at'   => date("Y-m-d H:i:s")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update costing';  
    }

    if(($this->form_validation->run() == true) && $this->Costing_model->update($id,$costing))
    {
        $this->session->set_flashdata('message', 'costings Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("costings",'refresh');
    }   
    else
    {  
        
       $this->edit($id);
    }
	}



    public function excel_up(){
        $data['title'] = 'Costing Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('gensettings/costing/excel',$data);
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
                $costing_name = $sheetdata[$i][0];
                $costing_type = $sheetdata[$i][1];
                $status       = $sheetdata[$i][2];
                $user_id      = $sheetdata[$i][3];
            
    
                $data[] = array(
                    'costing_name'         => $costing_name,
                    'costing_type'         => $costing_type,
                    'status'               => $status,
                    'user_id'              => $user_id
                
                );
    
            }
    
            $insert = $this->Costing_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'Costing Update successfully.');
            redirect("Costings",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'Costing Update Failed.');
               redirect("Costings/excel_up",'refresh');
            }
         }else{
            redirect("Costings/excel_up",'refresh');
         }
   }
}