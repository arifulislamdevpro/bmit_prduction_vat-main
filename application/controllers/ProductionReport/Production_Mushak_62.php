<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_62 extends CI_Controller {
	public function __construct()
    {
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_mushak_62_model');
		$this->load->model('Settings_model');
	}

	public function musok62(){
		$data['title'] = 'Mushak 6.2';
        $data['itemss']= $this->Production_mushak_62_model->getAllsalesItemss();
        $data['saveDetails']= $this->Production_mushak_62_model->getsave62();
		$this->load->view('reports/production/62', $data);
	}

    public function musok62print(){

        $date = $this->input->GET('month');
        $data['date']	= $this->input->get('month');
        $newdate		=date("m-Y",strtotime($date));
        $id = $this->input->GET('item_id');
        $data['company']      = $this->Settings_model->getData();
        
        $data['details'] = $this->Production_mushak_62_model->getItemDetails($id);
        $data['item_id'] = $id;

        $lists1 = $this->Production_mushak_62_model->getPreStock($id,$newdate);
        $lists2 = $this->Production_mushak_62_model->getAllItems($id, $newdate);
        
        $lists3 = $this->Production_mushak_62_model->getAllProductionItems($id, $newdate);
        $lists4 = $this->Production_mushak_62_model->getAllCredit($newdate);
        $lists5 = $this->Production_mushak_62_model->getSalesCenter($id, $newdate);
        
        $result = array_merge($lists1,$lists2,$lists3,$lists4,$lists5);
        usort($result, function($a, $b) {
            return new DateTime($a['cdate']) <=> new DateTime($b['cdate']);
         });
        //  echo"<pre>";
        //  var_dump($result);
        //  die;
        $data['results'] = $result;
        $data['price'] = $this->Production_mushak_62_model->getFinishedItemUnitPrice($id);
        $data['subm']   = $this->Production_mushak_62_model->subcheck($id, $newdate);

        $this->load->view('reports/production/mushak/mushak62', $data);
    }




    public function mushak62_add(){
        // echo "<pre>";
        // var_dump($_POST);
        // die;
        $newdate= $this->input->post('in_date'); 
        $value_end_date = $newdate;
        $value_start_date  = date('Y-m-01', strtotime('1 month', strtotime ( $newdate )));
        $value_created_at  = date('Y-m-01 00:00:00', strtotime('1 month', strtotime ( $newdate )));
        
        $date = $this->input->post('in_date');
        $item_id = $this->input->post('item_id');
        $stock =$this->input->post('last_stock');
        $closing_amount =$this->input->post('last_amount');


        // $last_quantity =end($stock);
        // $last_amount =end($closing_amount);
        $last_quantity =$stock;
        $last_amount =$closing_amount;

        $opening_data = array(
            'item_id' => $item_id,
            'closing_amount' => $last_amount,
            'closing_quantity' => $last_quantity,
            'closing_date' => $value_end_date,
            'opening_date' => $value_start_date,
            'created_at' => $value_created_at,

        );

        $this->Production_mushak_62_model->saveClosingStock($opening_data);


        $user_id = $this->session->userdata('user_id');
      

        $company_arr = array(
            'company_name'       => $this->input->post('org_name'),
            'address'            => $this->input->post('org_address'),
            'tin'                => $this->input->post('org_tin'),
            'item_name'          => $this->input->post('item_name'),
            'item_id'            => $this->input->post('item_id'),
            'serial_no'          => $this->input->post('serial_no'),
            's_date'             => $this->input->post('s_date'),
            'in_date'            => $this->input->post('in_date'),
            's_stock_open_qty'   => $this->input->post('s_stock_open_qty'),
            's_prev_price'       => $this->input->post('s_prev_price'),
            's_pro_qty'          => $this->input->post('s_pro_qty'),
            's_total_amount'     => $this->input->post('s_total_amount'),
            'total_qty'          => $this->input->post('total_qty'),
            's_total_price'      => $this->input->post('s_total_price'),
            'customer_name'      => $this->input->post('customer_name'),
            'customer_address'   => $this->input->post('customer_address'),
            'customer_tin'       => $this->input->post('customer_tin'),
            's_sales_invoice'    => $this->input->post('s_sales_invoice'),
            'date'               => $this->input->post('date'),
            'vat_amount'         => $this->input->post('vat_amount'),
            's_qty'              => $this->input->post('s_qty'),
            's_amount'           => $this->input->post('s_amount'),
            'sd_amount'          => $this->input->post('sd_amount'),
            'close_qty'          => $this->input->post('close_qty'),
            'closing_amount'     => $this->input->post('closing_amount'),
            'comments'          => $this->input->post('comments'),

            'total_sale_qty'    => $this->input->post('total_sale_qty'),                        
            's_amount_with_vat' => $this->input->post('s_amount_with_vat'),                        
            'total_sd'          => $this->input->post('total_sd'),                        
            'total_vat'         => $this->input->post('total_vat'), 
            'last_stock'         => $this->input->post('last_stock'),                        
            'last_amount'        => $this->input->post('last_amount'),   
        );

        // echo '<pre>';
        // var_dump($company_arr);
        // die;

        $part_1_data = array(
            'item_id' => $item_id,
            'report_date' =>  $date,
            'all_data' => json_encode($company_arr),
            'user_id' => $user_id

        );
        $this->Production_mushak_62_model->saveReport($part_1_data);
        redirect("ProductionReport/Production_Mushak_62/musok62",'refresh');
    }

    public function musok62view(){
        $id = $this->input->get('id');
		$data['title'] = 'Month Report';
        $data['savedata'] = $this->Production_mushak_62_model->get62($id);
        $this->load->view('reports/production/mushak/save62view',$data);
    }


    public function pdfdetails(){
        $item_id = $this->input->get('id');
        $jdata = $this->Production_mushak_62_model->get62($item_id);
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
        $html =$this->load->view('reports/production/mushak/pdf62',$data,TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(); // opens in browser
    }


}

