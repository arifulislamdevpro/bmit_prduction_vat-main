<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CustomHouse extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('CustomHouse_model');
	}


	public function index()
	{
		$data['title'] = 'Custom-House';
		$data['house'] = $this->CustomHouse_model->getChouse();
		$this->load->view('gensettings/customHouse/index', $data);
	}




	public function add()
	{	
        $data['title'] = 'Custom-House Add';
        $this->load->view('gensettings/customHouse/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;

        $this->form_validation->set_rules('house_name', 'Custom House Name ', 'required');
        $this->form_validation->set_rules('house_code', 'Custom House Code ', 'required');
        $this->form_validation->set_rules('address', 'Custom House Address ', 'required');
       
        
       

        if ($this->form_validation->run() == true)
        {
            $chouse = array(
                 'house_name'     => $this->input->post('house_name'),
                 'house_code'     => $this->input->post('house_code'),
                 'address'        => $this->input->post('address'),
                //  'delete_status'  => $this->input->post('delete_status'),
                //  'delete_date'    => $this->input->post('delete_date'),
                 'user_id'        => $this->session->userdata("user_id"),
                 
            ); 

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Custom-House';  
        }
        if (($this->form_validation->run() == true) && $this->CustomHouse_model->insert($chouse))
        {
           
            $this->session->set_flashdata('message', 'Custom-House Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("CustomHouse",'refresh');
        }     
        else
        {  
            $data['title'] = 'Cpc Add';
            $this->load->view('gensettings/customHouse/add', $data); 
            
            //redirect("cpccode/add",'refresh');
        }
	}



	public function edit($id)
	{
        $data['title'] = 'Custom-House Edit';
		$data['custhouse'] = $this->CustomHouse_model->getChouseById($id);
		$this->load->view('gensettings/customHouse/edit', $data);
	}



	public function update()
	{
        $this->form_validation->set_rules('house_name', 'Enter Custom-House Name ', 'required');
        $this->form_validation->set_rules('house_code', 'Enter Custom-House ode ', 'required');
        $this->form_validation->set_rules('address', 'Enter Custom-House Address ', 'required');
       
    
    if ($this->form_validation->run() == true)
    {
       $id = $this->input->post('cpccode_id');

       $chouse = array(
        'house_name'     => $this->input->post('house_name'),
        'house_code'     => $this->input->post('house_code'),
        'address'        => $this->input->post('address'),
        'delete_status'  => $this->input->post('delete_status'),
        'delete_date'    => $this->input->post('delete_date'),
        'user_id'        => $this->session->userdata("user_id"),
        
   );

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Update Custom-House';  
    }

    if(($this->form_validation->run() == true) && $this->CustomHouse_model->update($id, $chouse))
    {
        $this->session->set_flashdata('message', 'Custom House Update successfully.');
        $this->Log_model->tableInsert('log',$logItem);
        redirect("CustomHouse",'refresh');
    }   
    else
    {  
       $this->edit($id);
    }
	}

    // public function delete($id)
	// {	
    //     $chouse=array(
    //         'delete_status' => 1,
    //         // 'delete_date'   => date("Y-m-d H:i:s"),
    //         'id'            => $id
    //         );

    //         $logItem['log_date']    = date("Y-m-d H:i:s"); 
    //         $logItem['user_id']     = $this->session->userdata("user_id");
    //         $logItem['msg']         = 'Delete Custom House'; 

    //    if($this->CustomHouse_model->delete($chouse))
    //    {
    //      $this->session->set_flashdata('message', 'Custom House Deleted successfully.');
    //      $this->Log_model->tableInsert('log',$logItem);
    //      redirect("CustomHouse",'refresh');
    //     }
	// }

	

    public function excel_up(){
        $data['title'] = 'Custom House Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('gensettings/customHouse/excel',$data);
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
                $house_name      = $sheetdata[$i][0];
                $house_code      = $sheetdata[$i][1];
                $address         = $sheetdata[$i][2];
               
            
    
                $data[] = array(
                    'house_name'        => $house_name,
                    'house_code'        => $house_code,
                    'address'           => $address
                );
    
            }
    
            $insert = $this->CustomHouse_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'Custom House Update successfully.');
            redirect("CustomHouse",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'Custom House Update Failed.');
               redirect("CustomHouse/excel_up",'refresh');
            }
         }else{
            redirect("CustomHouse/excel_up",'refresh');
         }
    
    }








}
