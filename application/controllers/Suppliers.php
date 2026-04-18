<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Suppliers extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Supplier_model');
		$this->load->model('Common_model');
	}

    public function index(){
        $data['title'] = 'Supplier';
        $data['data'] = $this->Supplier_model->supplierData();
        $this->load->view('supplier/list',$data);
    }

    public function add(){
        $data['title'] = 'Supplier Add';
        $data['country']  = $this->Common_model->getAllCountry();
        $this->load->view('supplier/add',$data);
    }

    public function create(){
        //   echo '<pre>';
		// var_dump($_POST);
        // exit();
        
        $this->form_validation->set_rules('supplier_name', 'Supplier Name ', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('phone', 'Phone', 'required');
        $this->form_validation->set_rules('s_address','required');
        $this->form_validation->set_rules('supplier_type', 'Country', 'required');
        $this->form_validation->set_rules('country_id', 'Country', 'required');
        //$this->form_validation->set_rules('s_tin', 'Country', 'required');
        //$this->form_validation->set_rules('s_bin_nid', 'Country', 'required');
     
        
        
        if ($this->form_validation->run() == true)
        {
            $supplier = array(
                'supplier_name'     =>$this->input->post('supplier_name'),
                'email'             =>$this->input->post('email'),
                'phone'             =>$this->input->post('phone'),
                's_address'         => $this->input->post('s_address'),
                'supplier_type'     => $this->input->post('supplier_type'),
                'country_id'        => $this->input->post('country_id'),
                's_tin'             => $this->input->post('s_tin'),
                's_bin_nid'         => $this->input->post('s_bin_nid'),
                'user_id'           => $this->session->userdata("userId") 
            );
            $logItem['log_date']=date("Y-m-d H:i:s"); 
            $logItem['user_id']=$this->session->userdata("userId");
            $logItem['msg']='Add Supplier';
        }
        if (($this->form_validation->run() == true) && $this->Supplier_model->insert($supplier))
        {
           
            $this->session->set_flashdata('message', 'Supplier Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);

            redirect("Suppliers",'refresh');
        }     
        else
        {  
            $data['title'] = 'Supplier Add';
			$data['country'] = $this->Common_model->getAllCountries();
            $this->load->view('supplier/add', $data); 

        }
	}


    public function edit($id)
	{
        $data['title'] = 'currency Edit';
		$data['country'] = $this->Common_model->getAllCountry();
		$data['supplierdata'] = $this->Supplier_model->edit($id);
		$this->load->view('supplier/edit', $data);
	}


   public function update(){
      
        
         $this->form_validation->set_rules('supplier_name', 'Name ', 'required');
    //     $this->form_validation->set_rules('email', 'Email', 'required');
    //     //$this->form_validation->set_rules('phone', '', 'required|is_unique[supplier.phone]');
    //     $this->form_validation->set_rules('s_address','Address','required');
    //    // $this->form_validation->set_rules('supplier_type','Type', 'required');
    //     $this->form_validation->set_rules('country_id', 'Country', 'required');
        //$this->form_validation->set_rules('s_tin', 'Country', 'required');
        // $this->form_validation->set_rules('s_bin_nid', 'Country', 'required');
     
        
        
        if ($this->form_validation->run() == true)
        {
            $id = $this->input->post('supplier_id');

            $supplier = array(
                'supplier_name'     =>$this->input->post('supplier_name'),
                'email'             =>$this->input->post('email'),
                'phone'             =>$this->input->post('phone'),
                's_address'         => $this->input->post('s_address'),
                'supplier_type'     => $this->input->post('supplier_type'),
                'country_id'        => $this->input->post('country_id'),
                's_tin'             => $this->input->post('s_tin'),
                's_bin_nid'         => $this->input->post('s_bin_nid'),
                'user_id'           => $this->session->userdata("userId") 
            );
            $logItem['log_date']=date("Y-m-d H:i:s"); 
            $logItem['user_id']=$this->session->userdata("userId");
            $logItem['msg']='Add Supplier';
        }
        if (($this->form_validation->run() == true) && $this->Supplier_model->update($id,$supplier))
        {
           
            $this->session->set_flashdata('message', 'Supplier Update successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Suppliers",'refresh');
        }     
        else
        {  
             echo "Update Not Successful";
            //$this->edit($id);
            redirect("Suppliers",'refresh');
        }
	}


    public function delete($id)
	{	
        $supplier=array(
            'status'         => 1,
            'id'            => $id
            );

            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Delete Suppliers'; 

       if($this->Supplier_model->delete($supplier))
       {
         $this->session->set_flashdata('message', 'Suppliers Deleted successfully.');
         $this->Log_model->tableInsert('log',$logItem);
         redirect("Suppliers",'refresh');
        }
	}


    public function excel_up(){
        $data['title'] = 'Supplier Add';
        //$data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('supplier/excel',$data);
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
                $supplier_name = $sheetdata[$i][0];
                $email = $sheetdata[$i][1];
                $phone = $sheetdata[$i][2];
                $country_id = $sheetdata[$i][3];
                $supplier_type = $sheetdata[$i][4];
                $s_address = $sheetdata[$i][5];
                $s_bin_nid = $sheetdata[$i][6];
                $s_tin = $sheetdata[$i][7];
    
                $data[] = array(
                    'supplier_name'        => $supplier_name,
                    'email'                => $email,
                    'phone'                => $phone,
                    'country_id'           => $country_id,
                    'supplier_type'        => $supplier_type,
                    's_address'            => $s_address,
                    's_bin_nid'            => $s_bin_nid,
                    's_tin'                => $s_tin,
                );
    
            }
    
            $insert = $this->Supplier_model->insert_excel($data);
            if($insert){
            $this->session->set_flashdata('message', 'Supplier Update successfully.');
            redirect("Suppliers",'refresh');
            }     
            else
            {  
                $this->session->set_flashdata('message', 'Supplier Update Failed.');
               redirect("Suppliers/excel_up",'refresh');
            }
         }else{
            redirect("Suppliers/excel_up",'refresh');
         }
    
    }
    








}