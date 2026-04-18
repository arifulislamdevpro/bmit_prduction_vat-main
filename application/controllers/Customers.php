<?php
defined('BASEPATH') OR exit('No direct script access allowed');
	require 'vendor/autoload.php';
	use PhpOffice\PhpSpreadsheet;

class Customers extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Customer_model');
		
	}

    public function index(){
        $data['title'] = 'Customers';
        $data['data'] = $this->Customer_model->customerlierData();
        $this->load->view('customer/list',$data);
    }

    public function add(){
        $data['title'] = 'Customer Add';
        $data['country'] = $this->Common_model->getAllCountries();
        $this->load->view('customer/add',$data);
    }

    public function create(){    
        // echo '<pre>';
		// var_dump($_POST);
        // exit();

		$this->form_validation->set_rules('customer_name',"Customer Name",'required');
		// $this->form_validation->set_rules('email',"Email",'required');
		// $this->form_validation->set_rules('phone',"Phone",'required');
		// $this->form_validation->set_rules('countery_id','country','required');
		// // $this->form_validation->set_rules('customer_type','Customer','required');
		$this->form_validation->set_rules('c_address','Customer Adress','required');
		$this->form_validation->set_rules('shipping_address','Shipping Address','required');
		$this->form_validation->set_rules('shipping_countery_id','Shipping Country','required');
		//$this->form_validation->set_rules('c_bin_nid','Bin and Nid','required');
		// $this->form_validation->set_rules('c_tin','Tin','required');

        if($this->form_validation->run()==TRUE){
			$customer=array(
				'customer_name'			=>$this->input->post('customer_name'),
				'email'		      		=>$this->input->post('email'),
				'phone'		      		=>$this->input->post('phone'),
				'countery_id'	  		=>$this->input->post('countery_id'),
				'customer_type'	  		=>$this->input->post('customer_type'),
				'c_address'     		=>$this->input->post('c_address'),
				'shipping_address'		=>$this->input->post('shipping_address'),
				'shipping_countery_id'	=>$this->input->post('shipping_countery_id'),
				'c_bin_nid'	            =>$this->input->post('c_bin_nid'),
				'c_tin'	                =>$this->input->post('c_tin')
				
			);
			$logItem['log_date']=date("Y-m-d H:i:s"); 
            $logItem['user_id']=$this->session->userdata("userId");
            $logItem['msg']='Add Customer';
        }
        if (($this->form_validation->run() == true) && $this->Customer_model->insert($customer))
        {
           
            $this->session->set_flashdata('message', 'Customer Add successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Customers",'refresh');
        }     
        else
        {  
            $data['title'] = 'Customer Add';
			$data['country'] = $this->Common_model->getAllCountries();
            $this->load->view('customer/add', $data); 
            
            //redirect("currency/add",'refresh');
        }
	}


	public function edit($id){
        $data['title'] = 'Customer Edit';
		$data['country']  = $this->Common_model->getAllCountry();
		$data['scountry'] = $this->Customer_model->shippingCountry($id);
		$data['customerdata'] = $this->Customer_model->edit($id);
		$this->load->view('customer/edit',$data);
	}


	public function update()
	{
		// echo '<pre>';
		// var_dump($_POST);
		// die;
		$this->form_validation->set_rules('customer_name',"customer name",'required');
		// $this->form_validation->set_rules('email',"	Email",'required');
		// $this->form_validation->set_rules('phone',"Phone",'required');
		// $this->form_validation->set_rules('countery_id','country','required');
		// $this->form_validation->set_rules('customer_type','Customer','required');
		// $this->form_validation->set_rules('c_address','Customer Adress','required');
		// $this->form_validation->set_rules('shipping_address','Shipping Address','required');
		// $this->form_validation->set_rules('shipping_countery_id','Shipping Country','required');
		// $this->form_validation->set_rules('c_bin_nid','Bin and Nid','required');
		// $this->form_validation->set_rules('c_tin','Tin','required');
	  
	  if ($this->form_validation->run() == true)
	  {
		  $id = $this->input->post('customer_id');
		  $customer = array(
			'customer_name'			=>$this->input->post('customer_name'),
			'email'		      		=>$this->input->post('email'),
			'phone'		      		=>$this->input->post('phone'),
			'countery_id'	  		=>$this->input->post('countery_id'),
			'customer_type'	  		=>$this->input->post('customer_type'),
			'c_address'     		=>$this->input->post('c_address'),
			'shipping_address'		=>$this->input->post('shipping_address'),
			'shipping_countery_id'	=>$this->input->post('shipping_countery_id'),
			'c_bin_nid'	            =>$this->input->post('c_bin_nid'),
			'c_tin'	                =>$this->input->post('c_tin')
		  );
		  $logItem['log_date']=date("Y-m-d H:i:s"); 
		  $logItem['user_id']=$this->session->userdata("userId");
		  $logItem['msg']='Update Customer';

		}
        if (($this->form_validation->run() == true) && $this->Customer_model->update($id,$customer))
        {
           
            $this->session->set_flashdata('message', 'Customers Update successfully.');
            $this->Log_model->tableInsert('log',$logItem);
            redirect("Customers",'refresh');
        }     
        else
        {  
            echo "Fill-Up All the Field";
            // $this->edit($id);
        }
  }



//   public function delete($id)
//   {	
//       $customer=array(
//           'status'         => 1,
//           'id'            => $id
//           );

//           $logItem['log_date']    = date("Y-m-d H:i:s"); 
//           $logItem['user_id']     = $this->session->userdata("user_id");
//           $logItem['msg']         = 'Delete Customer'; 

//      if($this->Customer_model->delete($customer))
//      {
//        $this->session->set_flashdata('message', 'Customers Deleted successfully.');
//        $this->Log_model->tableInsert('log',$logItem);
//        redirect("Customers",'refresh');
//       }
//   }


public function excel_up(){
	$data['title'] = 'Customer Add';
	//$data['country'] = $this->Common_model->getAllCountries();
	$this->load->view('customer/excel',$data);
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
			$customer_name = $sheetdata[$i][0];
			$email = $sheetdata[$i][1];
			$phone = $sheetdata[$i][2];
			$countery_id = $sheetdata[$i][3];
			$customer_type = $sheetdata[$i][4];
			$c_address = $sheetdata[$i][5];
			$shipping_address = $sheetdata[$i][6];
			$shipping_countery_id = $sheetdata[$i][7];
			$c_bin_nid = $sheetdata[$i][8];
			$c_tin = $sheetdata[$i][9];

			$data[] = array(
				'customer_name'        => $customer_name,
				'email'                => $email,
				'phone'                => $phone,
				'countery_id'          => $countery_id,
				'customer_type'        => $customer_type,
				'c_address'            => $c_address,
				'shipping_address'     => $shipping_address,
				'shipping_countery_id' => $shipping_countery_id,
				'c_bin_nid'            => $c_bin_nid,
				'c_tin'                => $c_tin,
			);

		}

		$insert = $this->Customer_model->insert_excel($data);
		if($insert){
		$this->session->set_flashdata('message', 'Customers Update successfully.');
		redirect("Customers",'refresh');
		}     
		else
		{  
			$this->session->set_flashdata('message', 'Customers Update Failed.');
		   redirect("Customers/excel_up",'refresh');
		}
	 }else{
		redirect("Customers/excel_up",'refresh');
	 }

}




}