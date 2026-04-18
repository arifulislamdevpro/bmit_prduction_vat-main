
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_65 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Settings_model');
		$this->load->model('Production_Mushak_65_model');
				
	}

	public function musok65print($sc_transfer_id){
        //$data['title'] = "Mushak 6.3";
        $data['company'] = $this->Settings_model->getData();
        $data['sc_transfer'] = $this->Production_Mushak_65_model->getSCTransferDetails($sc_transfer_id);
        $data['sc_transfer_items'] = $this->Production_Mushak_65_model->getSCTransferItemList($sc_transfer_id);
        $this->load->view("reports/production/mushak/mushak65",$data);
    }

    public function pdfdetails($sales_id){
      //$sale_id = $this->input->get('id');

      $data['company'] = $this->Settings_model->getData();
      $data['sc_transfer'] = $this->Production_Mushak_65_model->getSCTransferDetails($sales_id);
      $data['sc_transfer_items'] = $this->Production_Mushak_65_model->getSCTransferItemList($sales_id);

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
      $html = $this->load->view("reports/production/mushak/mushak65",$data,TRUE);
      $mpdf->WriteHTML($html);
      $mpdf->Output(); // opens in browser
  }

}