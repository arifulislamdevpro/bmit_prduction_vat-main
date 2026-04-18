<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Item extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Item_model');
	}


	public function index()
	{
		$data['title']  = 'Item';
		$data['item']   = $this->Item_model->getItems();
		$this->load->view('item/index', $data);
	}




	public function add()
	{	
        $data['title']      = 'Item Add';
        $data['hscodes']    = $this->Item_model->getItemHscode();
        $data['unit']       = $this->Item_model->getUnit();
        //var_dump($data['unit']);
        $this->load->view('item/add', $data);
	}




	public function create()
	{
        // var_dump($_POST);
        // exit;
       
        $this->form_validation->set_rules('item_name',"Item Name", 'required');
		$this->form_validation->set_rules('unit_id','Unit', 'required');
        $this->form_validation->set_rules('hs_code','HS Code', 'required');
        
        $hsid   = $this->input->post('hs_code');
		$hscode = $this->Item_model->itemHscodeByid($hsid);

        if ($this->form_validation->run() == true)
        {
            $item = array(
                'item_name'		=>$this->input->post('item_name'),
				'unit_id'	    =>$this->input->post('unit_id'),
				'hs_code_id'    =>$hsid,
                'stock_status'  =>1,
				'hs_code'	    => $hscode->hs_code,
				'calculate_year'=> $hscode->calculate_year,
				'hskeycode'     => $hscode->keycode,
				'item_type'	    =>$this->input->post('item_type'),
                'user_id'       => $this->session->userdata("user_id")
            ); 
          
            $logItem['log_date']    = date("Y-m-d H:i:s"); 
            $logItem['user_id']     = $this->session->userdata("user_id");
            $logItem['msg']         = 'Add Item'; 

            if (($this->form_validation->run() == true) && $this->Item_model->insert($item))
            {
            
                $this->session->set_flashdata('message', 'Item Add successfully.');
                $this->Log_model->tableInsert('log',$logItem);
                redirect("Item",'refresh');
            }     
            else
            {  
                $data['title'] = 'Item Add';
                $data['hscodes'] = $this->Item_model->getItemHscode();
                $data['unit'] = $this->Item_model->getUnit();
                $this->load->view('item/add', $data); 
                
                //redirect("Item/add",'refresh');
            } 
        }
        else{
                $data['title'] = 'Item Add';
                $data['hscodes'] = $this->Item_model->getItemHscode();
                $data['unit'] = $this->Item_model->getUnit();
                $this->load->view('item/add', $data); 
        }
       
	}

    public function ItemRStock(){
        $data['title'] = 'Raw Material Stock';
		$data['item'] = $this->Item_model->getRItems();
		$this->load->view('item/stock', $data);
    }

    public function ItemFStock(){
        $data['title'] = 'Finish Good Stock';
		$data['item'] = $this->Item_model->getFItems();
		$this->load->view('item/stock', $data);
    }

    public function Stock($id){
        $data['title'] = 'Finish Good Stock';
		$data['item'] = $this->Item_model->getItemStock($id);
		$this->load->view('item/stockdetails', $data);
    }



    
public function excel_up(){
	$data['title'] = 'Item Add';
	//$data['country'] = $this->Common_model->getAllCountries();
	$this->load->view('item/excel',$data);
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
			$item_name      = $sheetdata[$i][0];
			$item_type      = $sheetdata[$i][1];
			$hs_code        = $sheetdata[$i][2];
			$hs_code_id     = $sheetdata[$i][3];
			$calculate_year = $sheetdata[$i][4];
			$hskeycode      = $sheetdata[$i][5];
			$unit_id        = $sheetdata[$i][6];
			$stock_status   = $sheetdata[$i][7];
			$status         = $sheetdata[$i][8];
		

			$data[] = array(
				'item_name'        => $item_name,
				'item_type'        => $item_type,
				'hs_code'          => $hs_code,
				'hs_code_id'       => $hs_code_id,
				'calculate_year'   => $calculate_year,
				'hskeycode'        => $hskeycode,
				'unit_id'          => $unit_id,
				'stock_status'     => $stock_status,
				'status'           => $status
			
			);

		}

		$insert = $this->Item_model->insert_excel($data);
		if($insert){
		$this->session->set_flashdata('message', 'Item Update successfully.');
		redirect("Item",'refresh');
		}     
		else
		{  
			$this->session->set_flashdata('message', 'Item Update Failed.');
		   redirect("Item/excel_up",'refresh');
		}
	 }else{
		redirect("Item/excel_up",'refresh');
	 }

}
}
