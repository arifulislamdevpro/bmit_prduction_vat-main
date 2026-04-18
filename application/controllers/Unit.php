<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Unit extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Unit_model');
	}


	public function index()
	{
		$data['title'] = 'unit';
		$data['unit'] = $this->Unit_model->getUnits();
		$this->load->view('gensettings/unit/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'unit Add';
        $this->load->view('gensettings/unit/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('unit_name', 'Enter unit Name ', 'required');
        $this->form_validation->set_rules('abbr', 'Enter Description ', 'required');
        
       

        if ($this->form_validation->run() == true)
        {
            $unit = array(
                 'unit_name' => $this->input->post('unit_name'),
                 'abbr'    => $this->input->post('abbr'),
                 'status'          => $this->input->post('status'),
                 'user_id'         => $this->session->userdata("user_id")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add unit';  
        }
        if (($this->form_validation->run() == true) && $this->Unit_model->insert($unit))
        {
           
            $this->session->set_flashdata('message', 'Unit Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("unit",'refresh');
        }     
        else
        {  
            $data['title'] = 'unit Add';
            $this->load->view('gensettings/unit/add', $data); 
            
            //redirect("unit/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'unit Edit';
		$data['unit'] = $this->Unit_model->getunitById($id);
		$this->load->view('gensettings/unit/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('unit_name', 'Enter unit Name ', 'required');
        $this->form_validation->set_rules('abbr', 'Enter Description ', 'required');
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('unit_id');

        $unit = array(
                 'unit_name' => $this->input->post('unit_name'),
                 'abbr'    => $this->input->post('abbr'),
                 'status'          => $this->input->post('status'),
                 'user_id'         => $this->session->userdata("user_id"),
                 'updated_at'      => date("Y-m-d H:i:s")
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update unit';  
    }

    if(($this->form_validation->run() == true) && $this->Unit_model->update($id,$unit))
    {
        $this->session->set_flashdata('message', 'Units Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("unit",'refresh');
    }   
    else
    {  
       $this->edit($id);
    }
	}



	// public function delete($id)
	// {	
    //     $unit=array(
    //         'status'         => 1,
    //         // 'delete_date'   => date("Y-m-d H:i:s"),
    //         'id'            => $id
    //         );

    //         $logItem['log_date']    = date("Y-m-d H:i:s"); 
    //         $logItem['user_id']     = $this->session->userdata("user_id");
    //         $logItem['msg']         = 'Delete unit'; 

    //    if($this->Unit_model->delete($unit))
    //    {
    //      $this->session->set_flashdata('message', 'Unit Deleted successfully.');
    //      $this->Log_model->tableInsert('log',$logItem);
    //      redirect("unit",'refresh');
    //     }
	// }


    public function excel_up(){
        $data['title'] = 'Unit Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('gensettings/unit/excel',$data);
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
                $unit_name      = $sheetdata[$i][0];
                $abbr           = $sheetdata[$i][1];
                $status         = $sheetdata[$i][2];
               
            
    
                $data[] = array(
                    'unit_name'        => $unit_name,
                    'abbr'             => $abbr,
                    'status'           => $status

                );
    
            }
    
            $insert = $this->Unit_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'Unit Update successfully.');
            redirect("Unit",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'Unit Update Failed.');
               redirect("Unit/excel_up",'refresh');
            }
         }else{
            redirect("Unit/excel_up",'refresh');
         }
    
    }














}
