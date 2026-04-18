
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Sales_Mushuk63 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_sales_mushak63_model');
		$this->load->model('Settings_model');

		
	}

    public function musok63print($sales_id){
        $data['title'] = "Mushak 6.3";
        
        $data['company'] = $this->Settings_model->getData();
       
        $data['sales'] = $this->Production_sales_mushak63_model->getSalesOrderDetails($sales_id);
        $data['sales_items'] = $this->Production_sales_mushak63_model->getSalesOrderItemList($sales_id);
        $this->load->view("reports/production/mushak/mushak63",$data);
    }

    public function pdfdetails($sales_id){
        //$sale_id = $this->input->get('id');

        $data['company'] = $this->Settings_model->getData();
        $data['sales'] = $this->Production_sales_mushak63_model->getSalesOrderDetails($sales_id);
        $data['sales_items'] = $this->Production_sales_mushak63_model->getSalesOrderItemList($sales_id);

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
        $html =$this->load->view('reports/production/mushak/mushak63',$data,TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(); // opens in browser
    }



}