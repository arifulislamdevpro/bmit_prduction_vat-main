
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CompanySettings extends CI_Controller {
	public function __construct()
	{
        parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Settings_model');

    }

    public function index(){
        $data['title'] = 'Company Setting';
        $data['country']  = $this->Settings_model->getCountry();
		$data['currency'] = $this->Settings_model->getCurrency();
		$data['getdata']     = $this->Settings_model->getData();
        $this->load->view('comSetting/add',$data);
    }




 
	private function do_upload($image){
		if(!empty($image)){
			$type = explode('.',$_FILES["login_logo"]["name"]);
			$type = $type[count($type)-1];
			$name = uniqid(rand()).'.'.$type;
			$url = './assets/images/'.$name;//uniqid(rand()).'.'.$type;
			if(in_array($type,array("jpg","jpeg","gif","png"))){
				if(is_uploaded_file($_FILES["login_logo"]["tmp_name"])){
					if(move_uploaded_file($_FILES["login_logo"]["tmp_name"],$url)){
						return $name;
					}
				}	
			}
			return  "";		
		}
	}




	private function do_upload1($image){
		if(!empty($image)){
			$type = explode('.',$_FILES["invoice_logo"]["name"]);
			$type = $type[count($type)-1];
			$name = uniqid(rand()).'.'.$type;
			$url = './assets/images/'.$name;//uniqid(rand()).'.'.$type;
			if(in_array($type,array("jpg","jpeg","gif","png"))){
				if(is_uploaded_file($_FILES["invoice_logo"]["tmp_name"])){
					if(move_uploaded_file($_FILES["invoice_logo"]["tmp_name"],$url)){
						return $name;
					}
				}	
			}
			return  "";		
		}
	}




	/*
	/****Company settings*****/
	public function add_company()
	{
		// if (!$this->ion_auth->logged_in())
        // {
        //     //redirect them to the login page
        //     redirect('auth/login', 'refresh');
        // }
     	
		// echo "<pre>";
		// var_dump($_POST);
		// die();
     		/*--  Login page Logo --*/

             if(!empty($_FILES['login_logo']['name']))
             {
                 $image = $_FILES['login_logo']['name'];
                 $temp = $this->input->post('login_image');
                 if(!empty($temp)){
                     unlink('assets/images/'.$temp);
                 }
                 $path=$this->do_upload($image);
             }
             if(empty($_FILES['login_logo']['name'])){
                 $path=$this->input->post('login_image');
             }
     
             /*----  Invoice Logo----*/
     
             if(!empty($_FILES['invoice_logo']['name']))
             {
                 $inv_image = $_FILES['invoice_logo']['name'];
                 $inv_temp = $this->input->post('invoice_image');
                 if(!empty($inv_temp)){
                     unlink('assets/images/'.$inv_temp);
                 }
                 $invoice_img=$this->do_upload1($inv_image);
             }
             if(empty($_FILES['invoice_logo']['name'])){
                 $invoice_img=$this->input->post('invoice_image');
             }

		$data=array(
			'company_name'=>$this->input->post('company_name'),
			'site_short_name'=>$this->input->post('site_short_name'),	
			'email'=>$this->input->post('email'),
			'phone'=>$this->input->post('phone'),
			'country_id'=>$this->input->post('country_id'),
			'street'=>$this->input->post('street'),
			'business_nature'=>$this->input->post('business_nature'),
			'business_economics'=>$this->input->post('business_economics'),
			'user_id'=>$this->session->userdata("userId"),
			'submission_persion'=>$this->input->post('submission_persion'),
			'designation_persion'=>$this->input->post('designation_persion'),
			'designation_phone'=>$this->input->post('designation_phone'),
			'designation_email'=>$this->input->post('designation_email'),

			//'zip_code'=>$this->input->post('zipcode'),
			'tin'=>$this->input->post('tin'),
			'default_currency'=>$this->input->post('default_currency'),
			'loginpage_image'=>$path,
			'bank_name'=>$this->input->post('bank_name'),
			'ac_no'=>$this->input->post('ac_no'),
			'ifs_code'=>$this->input->post('ifs_code'),
			'company_vat_type'=>$this->input->post('company_vat_type'),
			'lawyer_nid'=>$this->input->post('lawyer_nid'),
			'bin'=>$this->input->post('bin'),
			'invoice_image'=>$invoice_img,
		);
		$logItem['log_date']=date("Y-m-d H:i:s"); 
		$logItem['user_id']=$this->session->userdata("userId");
		$logItem['msg']='Edit Settings';


		
		if($this->Settings_model->add($data))
		{
			$symboldata = $this->Settings_model->getSymbol();
	        if(isset($symboldata)){
	          $symbol = $symboldata->symbol;
	          $this->session->set_userdata("currencySymbol",$symbol); 
	        }

	        // $language = $this->ion_auth->getLanguage();
			// if(isset($language)){
			// 	$lan = $language->default_language;
			// 	$this->session->set_userdata("site_lang",$lan);	
			// }
			
			$this->session->set_flashdata('success','Comapany Setting Successfully Updated.');
			$this->Log_model->tableInsert('log',$logItem);
			redirect('CompanySettings','refresh');
			
		}
		else
		{
			$this->session->set_flashdata('fail','Error in Update Comapany Setting.');
			redirect('CompanySettings','refresh');
			
		}
			
	}

}