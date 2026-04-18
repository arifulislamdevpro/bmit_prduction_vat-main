
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class GenerateMushak extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_report_model');
	}

	public function index(){
		$data['title'] = 'Generate Mushak';
		//$data['purchase'] = $this->Purchase_model->getFPurchase();
		$this->load->view('reports/production/index', $data);
	}


    public function musok43(){
		$data['title'] = 'Generate Mushak';
		//$data['purchase'] = $this->Purchase_model->getFPurchase();
		$this->load->view('reports/production/43', $data);
	}







    public function musok63(){
		$data['title'] = 'Mushak 6.3';
		//$data['purchase'] = $this->Purchase_model->getFPurchase();
		$this->load->view('reports/production/63', $data);
	}

    public function musok610(){
		$data['title'] = 'Mushak 6.10';
		//$data['purchase'] = $this->Purchase_model->getFPurchase();
		$this->load->view('reports/production/610', $data);
	}

    public function musok91(){
		$data['title'] = 'Mushak 9.1';
		$data['showmonth'] = $this->Production_report_model->getMonthDate();
		$this->load->view('reports/production/91', $data);
	}



    public function downloadxml(){

        $newdate=trim($this->input->get('month'));
        $date = date("m-Y", strtotime($newdate));
        $date_array = explode("-", $date);    
        $final_date = $date_array['1']."-".$date_array['0'];
        $xml = new SimpleXMLElement('<xml/>');
        $parts = $this->Production_report_model->getAllPart($final_date);
        foreach($parts AS $part){
            $data = json_decode($part->data);
            $part_no = 'part_'.$part->part_no;
            $part = $xml->addChild($part_no);
            foreach($data AS $key => $value){
                if(is_object($value)){
                    $keys = $part->addChild($key);
                    foreach($value AS $k => $v){
                        $keys->addChild($k, $v);
                    }
                }else{
                   $part->addChild($key, $value);
                }
            }
        }
        Header('Content-type: text/xml');
        print($xml->asXML());
    }



//Print Mushak


	public function musok91print(){

		$this->load->view('reports/production/mushak/mushak91');
		
	}





}