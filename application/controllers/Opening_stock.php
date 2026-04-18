
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Opening_stock extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Opening_stock_model');
		$this->load->model('Inventory_stock_model');
		$this->load->model('Supplier_model');
	}

         ///////  Production Opening Stock ///////
         public function opening_RM_stock(){
            $data['title']       = 'Opening R.M.';
            $data['items']		 =$this->Opening_stock_model->getPurchaseItem();
            $data['purchase']    =$this->Opening_stock_model->getAllOpening();
            $this->load->view('open_stock/index',$data);
        }
        
        public function openAdd()
        {
            $this->form_validation->set_rules('item','Item Name','required');
            if($this->form_validation->run()== true)
            {
                $closing_amount = $this->input->post('closing_amount');
                $closing_qty = $this->input->post('closing_quantity');
                $opening_rate = $this->input->post('opening_rate');
                $opening_date = $this->input->post('opening_date');
                $id = $this->input->post('item');
                $newdate = $this->input->post('opening_date');
                $final=date("Y-m-t",strtotime("-1 month".$newdate));
                $opening_item = array(
                    'item_id'            => $id,
                    'invoice_id'         => uniqid(),
                    'closing_amount'     => $closing_amount,
                    'opening_rate'     	 => $opening_rate,
                    'closing_quantity'   => $closing_qty,
                    'closing_date'       => $final,
                    'opening_date'       => $opening_date,
                    'created_at'         => date ($opening_date, '00:00:00')
                );
                $open_id = $this->Inventory_stock_model->openinsert($opening_item);
                    $pitemstock = array(
                        'item_id' 			=> $id,
                        'opening_stock_id'  => $open_id,
                        'entry_rate'        => $opening_rate,
                        'current_stock'		=> $closing_qty,
                        'u_date'			=> $opening_date,
                        'qty'				=> $closing_qty,
                        'action'			=> 'increment',
                        'user_id'           =>$this->session->userdata("user_id")
                    );
        
                $this->Inventory_stock_model->InStockItem($pitemstock);
        
        
              $status= 2;
              $this->Opening_stock_model->updateStatus($id,$status); 
        
            redirect('Opening_stock/opening_RM_stock', 'refresh:15');
            }
            else{
                $data['title']       = 'Opening R.M.';
                $data['items']		 =$this->Opening_stock_model->getPurchaseItem();
                $data['purchase']    =$this->Opening_stock_model->getAllOpening();
                $this->load->view('open_stock/index',$data);	
            }
                   
        }
        
        
        

        public function excel_up(){
            $data['title'] = 'Unit Add';
            //$data['country'] = $this->Common_model->getAllCountries();
            $this->load->view('open_stock/rawexcel',$data);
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
        
                $insert = $this->Opening_stock_model->insert_excel($data);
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
    
















           ///////  Sales Opening Stock ///////
        public function opening_FG_stock(){
            $data['title']       = 'Opening F.G.';
            $data['items']		    =$this->Opening_stock_model->getFGPurchaseItem();
            $data['purchase']    =$this->Opening_stock_model->getAllFGOpening();
            $this->load->view('open_stock/fg_index',$data);
        }
        
        public function openFGAdd()
        {
            
                        $closing_amount = $this->input->post('closing_amount');
                        $closing_qty = $this->input->post('closing_quantity');
                        $opening_rate = $this->input->post('opening_rate');
                        $opening_date = $this->input->post('opening_date');
                        $id = $this->input->post('item');
                        $newdate = $this->input->post('opening_date');
                        $final=date("Y-m-t",strtotime("-1 month".$newdate));
                        $opening_item = array(
                            'item_id'            => $id,
                            'closing_amount'     => $closing_amount,
                            'closing_quantity'   => $closing_qty,
                            'opening_rate'     	 => $opening_rate,
                            'closing_date'       => $final,
                            'opening_date'       => $opening_date,
                            'created_at'         => date ($opening_date, '00:00:00')
                        );
                        $open_id = $this->Inventory_stock_model->openSalesinsert($opening_item);
                            $pitemstock = array(
                                'item_id' 		=> $id,
                                'sales_opening_id' => $open_id,
                                'entry_rate'       => $opening_rate,
                                'current_stock'	=> $closing_qty,
                                'u_date'		=> $opening_date,
                                'qty'			=> $closing_qty,
                                'action'		=> 'increment',
                                'user_id'       =>$this->session->userdata("user_id")

                            );
        
                        $this->Inventory_stock_model->InStockItem($pitemstock);
        
        
                      $status= 2;
                      $this->Opening_stock_model->updateStatus($id,$status); 
        
            redirect('opening_stock/opening_FG_stock', 'refresh:15');
        }
        
        
}