
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Production_Subform_1 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Subform_1_model');
		$this->load->model('Settings_model');
	}

	public function subform1(){
		$data['title'] = 'ছক-ক';
        $data['transitem']= $this->Subform_1_model->Transferitems();
        $data['saveDetails']= $this->Subform_1_model->SaveItems();
        $this->load->view('reports/production/sub_1',$data);
    }



	public function subform1print(){
		// var_dump($_POST);
		// die;
		$data['title']  = 'ছক-ক';
        $item_id        = $this->input->get('i_id');
        $data['item_id']     = $this->input->get('i_id');
		$data['date']	= $this->input->get('month');
		$date 			= $this->input->get('month');
		$newdate		=date("m-Y",strtotime($date));
        $data['Titems']= $this->Subform_1_model->getAlltransfer($item_id);
        $data['subm']   = $this->Subform_1_model->subcheck($item_id, $newdate);
        $this->load->view('reports/production/mushak/subform1', $data);
    }



	
    public function subform1_add(){
        // echo '<pre>';
        // var_dump($_POST);
        // die;

        $item_id= $this->input->post('item_id'); 
        $newdate= $this->input->post('date'); 

        $value_end_date = date('Y-m-t'.$newdate);
        $value_start_date  = date('Y-m-01', strtotime('+1 month'. $newdate ));
        $value_created_at  = date('Y-m-01 00:00:00', strtotime('+1 month'. $newdate ));
        

        $user_id = $this->session->userdata('user_id');
        
        
        $company_arr = array(
            'sales_center'  => $this->input->post('sales_center'),
            'sales_invoice' => $this->input->post('sales_invoice'),
            'tin'           => $this->input->post('t_no'),
            'issue_date'	=> $this->input->post('issue_date'),
            'item_name'		=> $this->input->post('item_name'),
            'qty'	        => $this->input->post('qty'),
            'amount'	    => $this->input->post('amount'),
            'vat'	        => $this->input->post('vat'),
            'total_qty'		=> $this->input->post('total_qty'),
            'total_price'	=> $this->input->post('total_price'),
            'total_vat'		=> $this->input->post('total_vat')                      
        );

        
        $part_1_data = array(
            'item_id' =>  $item_id,
            'report_date' =>  $newdate,
            'all_data' => json_encode($company_arr),
            'user_id' => $user_id

        );
        $this->Subform_1_model->saveReport($part_1_data);
      
        redirect("ProductionReport/Production_Subform_1/subform1",'refresh');

    }


    public function subformKAAview(){
        $id = $this->input->get('id');
		$data['title'] = 'Month Report';
        $data['savedata'] = $this->Subform_1_model->getKaa($id);
        $this->load->view('reports/production/mushak/saveKAAview',$data);
    }

    public function pdfdetails(){
        $id = $this->input->get('id');
        $data['savedata'] = $this->Subform_1_model->getKaa($id);
        //$data['savedata'] = $jdata->all_data;
        // $jdata->all_data->free();
        //$data['savedata'] = $jdata_obj;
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
        $html =$this->load->view('reports/production/mushak/saveKAAview',$data,TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(); // opens in browser
    }


}


