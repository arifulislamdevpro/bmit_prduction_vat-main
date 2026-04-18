
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_621 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Mushak621_model');
		$this->load->model('Settings_model');
	}


    public function musok621(){
		$data['title'] = 'Generate Mushak 6.2.1';
        $sales_center_id = $this->session->userdata("sale_center_id");
		$data['ritems'] = $this->Production_Mushak621_model->getAllPurchaseTrade($sales_center_id);
		$data['saveDetails'] = $this->Production_Mushak621_model->getsave621($sales_center_id);
		$this->load->view('reports/production/621', $data);
	}

    public function musok621print(){
        // var_dump($_GET);
        // die;
        $data['title'] = 'Mushak 6.2.1';
        $id = $this->input->get('item_id');
        $newdate=trim($this->input->get('month'));
        $date = date("m-Y", strtotime($newdate));
        $data['month'] = $newdate;
        $date_array = explode("-", $date);
        $data['start_date'] = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']   = date('Y-m-t', strtotime($data['start_date']));
        $data['company']      = $this->Settings_model->getData();
        // get all raw_materials 
        // get item details
        $data['item_id'] = $id; 

        $data['details'] = $this->Production_Mushak621_model->getTradingItemDetails($id);
        $sales_center_id = $this->session->userdata("sale_center_id");

        //$lists1 = $this->Production_Mushak621_model->getAllTradingRawMaterials($id, $date);
        //$lists2 = $this->Production_Mushak621_model->getAllTradingsItems($id, $date);
        $lists2 = $this->Production_Mushak621_model->getPreStock($id, $sales_center_id, $date);
        $lists3 = $this->Production_Mushak621_model->getSalesStock($id, $date, $sales_center_id);
        $lists4 = $this->Production_Mushak621_model->SalesDetails($id, $date, $sales_center_id);
        
        $result = array_merge($lists2, $lists3, $lists4);
        // echo '<pre>';
        // var_dump($result);
        // die;

        usort($result, function($a, $b) {
            return new DateTime($a['cdate']) <=> new DateTime($b['cdate']);
        });
        $data['results'] = $result;
        $data['price'] = $this->Production_Mushak621_model->getItemUnitPrice($id, $date);
        $data['subm']   = $this->Production_Mushak621_model->subcheck($id, $sales_center_id, $date);

        $this->load->view('reports/production/mushak/mushak621', $data);
		
    }

    public function mushak621_add()
	{
        $item_id= $this->input->post('item_id');
        $date = $this->input->post('month');
        $user_id = $this->session->userdata('user_id');
        $sales_center_id = $this->session->userdata("sale_center_id");

        $value_end_date = date('Y-m-t', strtotime($date));
        $value_start_date  = date('Y-m-01', strtotime('+1 month'. $date ));
        $value_created_at  = date('Y-m-01 00:00:00', strtotime('+1 month'. $date ));
        // var_dump($value_start_date);
        // die;
       $company_arr = array(
               
           /// get all sub item post value
           'org_name' => $this->input->post('org_name'),
           'org_address' => $this->input->post('org_address'),
           'org_tin' => $this->input->post('org_tin'),
           'item_nam' => $this->input->post('item_nam'),
           'item_name' => $this->input->post('item_name'),
           'item_id' => $this->input->post('item_id'),
           'serial_no' => $this->input->post('serial_no'),
           'entry_date' => $this->input->post('entry_date'),
           'stock' => $this->input->post('stock'),
           'qty' => $this->input->post('qty'),
           'last_stock' => $this->input->post('last_stock'),
           'vatable_Value' => $this->input->post('vatable_Value'),
           'sub_total' => $this->input->post('sub_total'),
           's_item_name' => $this->input->post('s_item_name'),
           's_name' => $this->input->post('s_name'),
           's_address' => $this->input->post('s_address'),
           's_bin_nid' => $this->input->post('s_bin_nid'),
           'vendor_invoice' => $this->input->post('vendor_invoice'),
           'chalan_date' => $this->input->post('chalan_date'),
           's_qty' => $this->input->post('s_qty'),
           's_value' => $this->input->post('s_value'),
           'vat_amount' => $this->input->post('vat_amount'),
           'sd_amount' => $this->input->post('sd_amount'),
           'c_name' => $this->input->post('c_name'),
           'c_address' => $this->input->post('c_address'),
           'c_nid' => $this->input->post('c_nid'),
           'sales_invoice' => $this->input->post('sales_invoice'),
           'sl_date' => $this->input->post('sl_date'),
          
       );
                           

           $user_id = $this->session->userdata('user_id');
           $save_data = array(
               'item_id'         => $item_id,
               'sales_center_id' => $sales_center_id,
               'report_date'     =>  $date,
               'all_data'        => json_encode($company_arr),
               'user_id'         => $user_id
           );
            $this->Production_Mushak621_model->saveReport($save_data);

            $opening_rate =      $this->input->post('rate');
            $last_stock_qty =    $this->input->post('last_stock_qty');

            $opening_data = array(
                'item_id'           => $item_id,
                'sales_center_id'   => $sales_center_id,
                'opening_rate'      => $opening_rate,
                'closing_amount'    => ($opening_rate * $last_stock_qty),
                'closing_quantity'  => $last_stock_qty,
                'closing_date'      => $value_end_date,
                'opening_date'      => $value_start_date,
                'created_at'        => $value_created_at,
            );
    
            $this->Production_Mushak621_model->saveClosingStock($opening_data);
            // die;
			redirect('ProductionReport/Production_Mushak_621/musok621','refresh');
     }


            public function musok621view(){
                $id = $this->input->get('id');
                $data['title'] = 'Month Report';
                $data['savedata'] = $this->Production_Mushak621_model->get621($id);
                $this->load->view('reports/production/mushak/save621view',$data);
            }
        
        
            public function pdfdetails(){
                $id = $this->input->get('id');
                $newdate=trim($this->input->get('date'));
                $date = date("m-Y", strtotime($newdate));
        
                $data['company']      = $this->Settings_model->getData();
                $data['details'] = $this->Production_Mushak621_model->getTradingItemDetails($id);
                $lists1 = $this->Production_Mushak621_model->getAllTradingRawMaterials($id, $date);
                $lists2 = $this->Production_Mushak621_model->getAllTradingsItems($id, $date);
                $lists3 = $this->Production_Mushak621_model->getPreStock($id, $date);
                
                $result = array_merge($lists1, $lists2, $lists3);
                usort($result, function($a, $b) {
                    return new DateTime($a['cdate']) <=> new DateTime($b['cdate']);
                });
                $data['results'] = $result;
                $data['price'] = $this->Production_Mushak621_model->getItemUnitPrice($id, $date);
                
        
        
        
                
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
                $html =$this->load->view('reports/production/mushak/mushak621',$data,TRUE);
                $mpdf->WriteHTML($html);
                $mpdf->Output(); // opens in browser
            }
        
	
}