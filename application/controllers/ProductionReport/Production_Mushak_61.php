
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Production_Mushak_61 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_mushak61_model');
		$this->load->model('Settings_model');
	}

	public function musok61(){
		$data['title'] = 'Mushak 6.1';
        $data['ritems']= $this->Production_mushak61_model->getAllPurchaseRaw();
        $data['saveDetails']= $this->Production_mushak61_model->getsave61();
        $this->load->view('reports/production/61',$data);
    }



	public function musok61print(){
		// var_dump($_POST);
		// die;
		$data['title'] = 'Mushak 6.1';
        $id = $this->input->get('item_id');
		$data['date']	= $this->input->get('month');
		$date 			= $this->input->get('month');
		$newdate		=date("m-Y",strtotime($date));

        $data['company']      = $this->Settings_model->getData();
        // get all raw_materials
        // get item details
        $data['details'] = $this->Production_mushak61_model->getItemDetails($id);
        $data['item_id'] = $id;
        $lists1 = $this->Production_mushak61_model->getPreStock($id,$newdate);
        $lists2 = $this->Production_mushak61_model->getAllRawMaterials($id, $newdate);
        $lists3 = $this->Production_mushak61_model->getAllProductionMaterials($id, $newdate);
        $lists4 = $this->Production_mushak61_model->getAllDebit($id, $newdate);
        $result = array_merge($lists1, $lists2,$lists3,$lists4 );
        // echo "<pre>";
        // var_dump($result);
        usort($result, function($a, $b) {
            return new DateTime($a['cdate']) <=> new DateTime($b['cdate']);
        });
        $data['results'] = $result;
        $data['price'] = $this->Production_mushak61_model->getItemUnitPrice($id, $newdate);
        $data['subm']   = $this->Production_mushak61_model->subcheck($id, $newdate);

        $this->load->view('reports/production/mushak/mushak61', $data);
    }



	
    public function mushak61_add(){
die;
        $newdate= $this->input->post('in_date'); 
        $date = explode("-","$newdate");


        $value_end_date = date('Y-m-t'.$newdate);
        $value_start_date  = date('Y-m-01', strtotime('+1 month'. $newdate ));
        $value_created_at  = date('Y-m-01 00:00:00', strtotime('+1 month'. $newdate ));
        
        
        //$date = $this->input->post('in_date');
        $item_id = $this->input->post('item_id');
        $stock =$this->input->post('last_stock');
        $closing_amount =$this->input->post('last_amount');


        $user_id = $this->session->userdata('user_id');
        
        
        $company_arr = array(
            'company_name'       => $this->input->post('org_name'),
            'address'            => $this->input->post('org_address'),
            'tin'                => $this->input->post('org_tin'),
      
            'item_name'			=> $this->input->post('item_name'),
            'item_id'			=> $this->input->post('item_id'),

            'serial_no'	        => $this->input->post('serial_no'),
  
            'submit_date'	    => $this->input->post('s_date'),

            'stock_open_qty'	=> $this->input->post('stock_open_qty'),

            'stock_amount'		=> $this->input->post('stock_amount'),

            'p_pr_d_invoice'	=> $this->input->post('p_pr_d_invoice'),
 
            'p_w_d_date'		=> $this->input->post('p_w_d_date'),
 
            
            's_name'		    => $this->input->post('s_name'),

            's_address'		    => $this->input->post('s_address'),

            's_nid_bin'		    => $this->input->post('s_nid_bin'),

            'p_desc'		    => $this->input->post('p_desc'),

            'p_qty'		        => $this->input->post('p_qty'),

            'p_amount'		    => $this->input->post('p_amount'),
 
            'p_sd'		        => $this->input->post('p_sd'),

            'p_vat'		        => $this->input->post('p_vat'),

            'p_total_qty'		=> $this->input->post('p_total_qty'),

            'p_total_amount'	=> $this->input->post('p_total_amount'),

            'pr_total_amount'	=> $this->input->post('pr_total_amount'),

            'stock_close_qty'   => $this->input->post('stock_close_qty'),

            'stock_close_amount'=> $this->input->post('stock_close_amount'),

            'comments'          => $this->input->post('comments'),
            'pr_total_qty'      => $this->input->post('pr_total_qty'),                        
            'last_stock'        => $this->input->post('last_stock'),                        
            'last_amount'       => $this->input->post('last_amount'),                        
                       
        );

        
        $part_1_data = array(
            'item_id' => $item_id,
            'report_date' =>  $newdate,
            'all_data' => json_encode($company_arr),
            'user_id' => $user_id

        );
        $this->Production_mushak61_model->saveReport($part_1_data);


        //$item_id = $this->input->post('item_id');
        $stock =$this->input->post('stock_close_qty');
        $closing_amount =$this->input->post('stock_close_amount');


        $last_quantity =end($stock);
        $last_amount =end($closing_amount);

    
        $opening_data = array(
            'item_id' => $item_id,
            'closing_amount' => $last_amount,
            'closing_quantity' => $last_quantity,
            'closing_date' => $value_end_date,
            'opening_date' => $value_start_date,
            'created_at' => $value_created_at,
        );

        $this->Production_mushak61_model->saveClosingStock($opening_data);
      
        redirect("ProductionReport/Production_Mushak_61/musok61",'refresh');

    }


    public function musok61view(){
        $id = $this->input->get('id');
		$data['title'] = 'Month Report';
        $data['savedata'] = $this->Production_mushak61_model->get61($id);
        $this->load->view('reports/production/mushak/save61view',$data);
    }

    public function pdfdetails(){
        $item_id = $this->input->get('id');
        $jdata = $this->Production_mushak61_model->get61($item_id);
        $jdata_obj = $jdata->all_data;
        // $jdata->all_data->free();
        $data['savedata'] = $jdata_obj;
        // require_once __DIR__ . '/vendor/autoload.php';
        $defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        $defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        $mpdf =  new \Mpdf\Mpdf([   'fontDir' => array_merge($fontDirs, [
            __DIR__ . '/fonts',]),
            'fontdata' => $fontData + [ // lowercase letters only in font key
                'nikosh' => [
                    'R' => 'Nikosh.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75
                ]
            ],
            'default_font' => 'nikosh',
            'mode' => 'utf-8',
            'format' => 'A4-L',
            'orientation' => 'L'
        ]);
        $html =$this->load->view('reports/production/mushak/pdf61',$data,TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(); // opens in browser
    }
    

}


