<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cpccode extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Cpccode_model');
	}


	public function index()
	{
		$data['title'] = 'Cpc-Code';
		$data['cpccode'] = $this->Cpccode_model->getCpccode();
		$this->load->view('gensettings/cpccode/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'CPC Add';
        $this->load->view('gensettings/cpccode/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('cpc_description', 'Enter cpccode Name ', 'required');
       
        
       

        if ($this->form_validation->run() == true)
        {
            $cpccode = array(
                 'cpc_description' => $this->input->post('cpc_description'),
                 
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add cpccode';  
        }
        if (($this->form_validation->run() == true) && $this->Cpccode_model->insert($cpccode))
        {
           
            $this->session->set_flashdata('message', 'CPC Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Cpccode",'refresh');
        }     
        else
        {  
            $data['title'] = 'Cpc Add';
            $this->load->view('gensettings/cpccode/add', $data); 
            
            //redirect("cpccode/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'cpccode Edit';
		$data['cpccode'] = $this->Cpccode_model->getcpccodeById($id);
		$this->load->view('gensettings/cpccode/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('cpc_description', 'Enter cpccode Name ', 'required');
       
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('cpccode_id');

        $cpccodes = array(
                 'cpc_description' => $this->input->post('cpc_description'),
                 
                 
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update cpccode';  
    }

    if(($this->form_validation->run() == true) && $this->Cpccode_model->update($id,$cpccodes))
    {
        $this->session->set_flashdata('message', 'cpccodes Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("cpccode",'refresh');
    }   
    else
    {  
       $this->edit($id);
    }
	}



	public function delete($id)
	{	
        $cpccode=array(
            'status'         => 1,
            // 'delete_date'   => date("Y-m-d H:i:s"),
            'id'            => $id
            );

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Delete cpccode'; 

       if($this->Cpccode_model->delete($cpccode))
       {
         $this->session->set_flashdata('message', 'cpccode Deleted successfully.');
         $this->Log_model->tableInsert('log',$logItem);
         redirect("cpccode",'refresh');
        }
	}



    public function excel_up(){
        $data['title'] = 'Unit Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('gensettings/cpccode/excel',$data);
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
                $cpc_description  = $sheetdata[$i][0];
               
               
            
    
                $data[] = array(
                    'cpc_description'        => $cpc_description
                
                );
    
            }
    
            $insert = $this->Cpccode_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'CPC CODE Update successfully.');
            redirect("Cpccode",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'CPC CODE Update Failed.');
               redirect("Cpccode/excel_up",'refresh');
            }
         }else{
            redirect("Cpccode/excel_up",'refresh');
         }
    
    }











}
