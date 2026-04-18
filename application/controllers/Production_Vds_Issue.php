<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Vds_Issue extends CI_Controller {
    
        public function __construct()
        {
            parent::__construct();
            $logged_in = $this->session->userdata('logged_in');
            if(!$logged_in){
              redirect('Auth');
            }
            $this->load->model('Production_purchase_model');
            $this->load->model('Inventory_stock_model');
            $this->load->model('Supplier_model');
            $this->load->model('Production_Vds_model');
        }
    
    
        public function index()
        {
            $data['title']   = 'VDS';
            $data['getvds']  = $this->Production_Vds_model->getSupplyVds();
            $this->load->view('production/vds/issue_vds/index', $data);
        }
    
        public function vdsAdd()
            {
                $data['title']      = 'Add VDS';
                $data['supplier']   =$this->Production_Vds_model->getSupplier();
                $data['invoice']    = $this->Production_Vds_model->getPurchaseOrder();
                $this->load->view('production/vds/issue_vds/add', $data);
            }
    
            public function add_Vds()
            {
                        // echo "<pre>";
                        // print_r($_POST);
                        // die();
                
                $this->form_validation->set_rules('supplier','Supplier Name','required');
                $last_invo = $this->Production_Vds_model->getLastVInvocieID();
                $vinv = "vds-".date('Ymd').'-'.sprintf('%04d',intval($last_invo)+1);
                 if($this->form_validation->run()== true)
                 {
                    $data['supplier_id']    =$this->input->post('supplier');
                    $data['entry_date']     =$this->input->post('entry_date');
                    $data['total_amount']   =$this->input->post('total_amount1');	
                    $data['total_vat']      =$this->input->post('total_vat1');
                    $data['total_vds']      =$this->input->post('total_vds1');
                    $data['total_payment']  =$this->input->post('total_payment1');
                    //$data['user_id']=>$this->session->userdata("user_Id");
                     $data['vds_no']        = $vinv;
                     $data['vds_type']        = 1;
                     $data1 = json_decode($this->input->post('allvds'));
                        // echo "<pre>";
                        // var_dump($data1);
                        // die();
                     $vds_id    =$this->Production_Vds_model->addVds($data);
                     $logItem['log_date']=date("Y-m-d H:i:s"); 
                     $logItem['user_id']=$this->session->userdata("user_id");
                     $logItem['msg']='Add Supply VDS,VDS no-'.$vinv;
        
                    $this->Log_model->tableInsert('log',$logItem);
        
                     
                     $vdsItem=array();
                     if(isset($vds_id))
                    {
                         $i=0;
                         foreach ($data1 as $val){
                             $vdsItem[$i]=array(
                                        
                                        'vds_id'   		  => $vds_id,
                                        'invoice_no'      => $val->invoice_item,
                                        'inv_amount'      => $val->inv_amount,
                                        'vat_amount'      => $val->vat_amount,
                                        'vds_amount'      => $val->deducted_vat,
                                        'payment_amount'  => $val->payment_amount,
                                        'branch_name'     => $val->branch_name,
                                        'bank_name'       => $val->bank_name,
                                        'account_code'    => $val->account_code,
                                        'deposit_serial'  => $val->deposit_serial,
                                        'entry_date' 	  => $this->input->post('entry_date'),
                                        'supplier_id'     => $this->input->post('supplier'),
                                        'inv_date'        => $val->inv_date,
                                        'diposit_date'    => $val->diposit_date,		
                                        
                                );
                             } $i++;
                        
                            
                         $this->Production_Vds_model->addVdsItem($vdsItem);
                         //redirect('Vds','refresh');
                         redirect('Production_Vds_Issue/index');
                         
                     }
                 }
            
                }

                public function musok66print($id){
        
		
                    $data['company']      = $this->Production_Vds_model->getData();
                    $data['vds_info']  =$this->Production_Vds_model->getVdsinfoById($id);
                    $data['vds_result']=$this->Production_Vds_model->getVdsDetails($id); 
            
                    $this->load->view('production/vds/issue_vds/mushak66',$data);
                }
    
                public function getPinvoiceItem($id){
                    $data=$this->Production_Vds_model->getInvoiceItemByIdall($id);
                    echo json_encode($data);
            
                }
                public function getPinvoiceDetails($id){
                    $data=$this->Production_Vds_model->getInvoiceDetailsByVendor($id);
                    echo json_encode($data);
                }

                public function vdstable($id){
	                $data['title']      = 'VDS Table';

                    $data['getvds'] = $this->Production_Vds_model->getSupplyVdsItem($id);
                    $this->load->view('production/vds/issue_vds/vdstable',$data);
                }
    
    }
    





	

