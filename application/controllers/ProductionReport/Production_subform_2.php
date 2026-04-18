
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Production_subform_2 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Subform_2_model');
		$this->load->model('Settings_model');
	}

	public function subform2(){
		$data['title'] = 'ছক-খ';
        $data['ritems']= $this->Subform_2_model->getAllSsalesItem();
		$data['saveDetails']= $this->Subform_2_model->SaveItems();
        $this->load->view('reports/production/sub_2',$data);
    }



	public function subform2print(){
		// var_dump($_POST);
		// die;
		$data['title'] = 'ছক-খ';
        $id = $this->input->get('item_id');
        $data['item_id'] = $id;
		$data['date']	= $this->input->get('month');
		$date 			= $this->input->get('month');
		$data['month']  =date("m-Y",strtotime($date));
		$newdate		=date("m-Y",strtotime($date));
        $data['Titems'] = $this->Subform_2_model->getAllCenterSales($id,$newdate);
        $data['subm']   = $this->Subform_2_model->subcheck($id, $newdate);

        $this->load->view('reports/production/mushak/subform2', $data);
    }


	
    public function subform2_add(){
        // echo '<pre>';
        // var_dump($_POST);
        // die;

        $item_id= $this->input->post('item_id'); 
        $newdate= $this->input->post('date'); 

        $value_end_date = date('Y-m-t'.$newdate);
        $value_start_date  = date('Y-m-01', strtotime('+1 month'. $newdate ));
        $value_created_at  = date('Y-m-01 00:00:00', strtotime('+1 month'. $newdate ));
        

        $user_id = $this->session->userdata('user_id');


        $sc_id_array = $this->input->post('sc_id');

        $lines = array(
            'total_qty' => $this->input->post('total_qty'),
            'total_price' => $this->input->post('total_price'),
            'total_vat' => $this->input->post('total_vat'),
            'g_total' => $this->input->post('g_total'),
            'salescenters' => ''
        );
        foreach($sc_id_array AS $key => $value): 

            $s_no           = $this->input->post('s_no_'.$value);
            $sales_invoice  = $this->input->post('sales_invoice_'.$value);
            $sales_date	    = $this->input->post('sales_date_'.$value);
            $item_name		= $this->input->post('item_name_'.$value);
            $t_qty	        = $this->input->post('t_qty_'.$value);
            $tprice	        = $this->input->post('tprice_'.$value);
            $tvat	        = $this->input->post('tvat_'.$value);
            $all_total		= $this->input->post('all_total_'.$value);
           
            $items = array();
            for($i=0; $i<count($s_no); $i++):
                $items[] = array(
                    'sales_invoice' => $sales_invoice[$i],
                    's_no'          => $s_no[$i],
                    'sales_date'	=> $sales_date[$i],
                    'item_name'		=> $item_name[$i],
                    't_qty'	        => $t_qty[$i],
                    'tprice'	    => $tprice[$i],
                    'tvat'	        => $tvat[$i],
                    'all_total'		=> $all_total[$i],
                );
            endfor;

            $sales_center[] = array(
                'name' => $this->input->post('sales_center_'.$value),
                'line_itmes' => $items
            );

        endforeach;
        
        $lines['salescenters'] = $sales_center;

        $part_1_data = array(
            'item_id' =>  $item_id,
            'report_date' =>  $newdate,
            'all_data' => json_encode($lines),
            'user_id' => $user_id

        );

        // var_dump($sales_center);
        // echo json_encode($lines);
        
        $this->Subform_2_model->saveReport($part_1_data);
        redirect("ProductionReport/Production_subform_2/subform2",'refresh');

    }


    public function subformKHAview(){
        $id = $this->input->get('id');
		$data['title'] = 'Month Report';
        $data['savedata'] = $this->Subform_2_model->getKha($id);
        $this->load->view('reports/production/mushak/saveKHAview',$data);
    }


	public function pdfdetails(){
        $id = $this->input->get('id');
        $data['savedata'] = $this->Subform_2_model->getKha($id);
        //$jdata_obj = $jdata->all_data;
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
        $html =$this->load->view('reports/production/mushak/saveKHAview',$data,TRUE);
        $mpdf->WriteHTML($html);
        $mpdf->Output(); // opens in browser
    }


}


