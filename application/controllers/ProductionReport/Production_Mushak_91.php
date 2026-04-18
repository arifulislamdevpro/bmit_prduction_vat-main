
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Production_Mushak_91 extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$logged_in = $this->session->userdata('logged_in');
        if(!$logged_in){
          redirect('Auth');
        }
		$this->load->model('Production_Mushak91_model');
	}

	public function index(){

		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		$valuevat1  		 				=$newdate;

		$data['opening_balance_91_vat'] 	= $this->Production_Mushak91_model->get_opening_balance_91_vat($valuevat1);
		$data['opening_balance_91_sd'] 		= $this->Production_Mushak91_model->get_opening_balance_91_sd($valuevat1);
		$data['company'] 					= $this->Production_Mushak91_model->getCompanyDetails();

 		////////////////////////////////////////part 3 start/////////////////////////////////
			//part3//1
			$data['salesZeroVatDerectall']		=$this->Production_Mushak91_model->salesZeroVatDerectall($value);				
			//part3//2
			$data['salesZeroVatDerectallF']		=$this->Production_Mushak91_model->salesZeroVatDerectallF($value);
			//part3//3
			$data['get_detactAll']				=$this->Production_Mushak91_model->get_detactAll($value);
			//part3//4
			$data['get_detactAll15']			=$this->Production_Mushak91_model->get_detactAll15($value);
			//part3//5
			$data['get_detactAllmrp1']			=$this->Production_Mushak91_model->get_detactAllmrp1($value);
			//part3//6
			$data['get_detactAllFixed']			=$this->Production_Mushak91_model->get_detactAllFixed($value);
			//part3//7
			$data['get_detactAllWithoutFixed']	=$this->Production_Mushak91_model->get_detactAllWithoutFixed($value);
			//part3//8
			$data['retail_wholesale_trade']		=$this->Production_Mushak91_model->retail_wholesale_trade($value);
			
		 ////////////////////////////////////////part 4 start/////////////////////////////////

		//part 4//10 
		$data['purchaseZeroVatDerectallF']    =$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		//part 4//11
		$data['purchaseZeroVatDerectall']	  =$this->Production_Mushak91_model->purchaseZeroVatDerectall($value);
		//part 4//12
		$data['purchaseZeroVatDerectallDed']  =$this->Production_Mushak91_model->purchaseZeroVatDerectallDed($value);
		//part 4//13
		$data['purchaseZeroVatDerectallDedF'] =$this->Production_Mushak91_model->purchaseZeroVatDerectallDedF($value);
		//part 4//14
		$data['purchaseRularL']				  =$this->Production_Mushak91_model->purchaseRularL($value);
		//part 4//15
		$data['purchaseRularF']				  =$this->Production_Mushak91_model->purchaseRularF($value);
		//part 4//16
		$data['purchaseRularExIdalL']		  =$this->Production_Mushak91_model->purchaseRularExIdalL($value);
		//part 4//17
		$data['purchaseRularExIdalF']		  =$this->Production_Mushak91_model->purchaseRularExIdalF($value);
		//part 4 //18
		$data['purchaseRularfiexed']		  =$this->Production_Mushak91_model->purchaseRularfiexed($value);
		//part 4//19
		$data['trunoverAll']				  =$this->Production_Mushak91_model->trunoverAll($value);
		//part 4//20
		$data['unigisterAll']				  =$this->Production_Mushak91_model->unigisterAll($value);
		//part 4//21
		$data['nonrebatableL']				  =$this->Production_Mushak91_model->nonrebatableL($value);
		//part 4//22
		$data['nonrebatableF']				  =$this->Production_Mushak91_model->nonrebatableF($value);
		
		 ////////////////////////////////////////part 5 start/////////////////////////////////
		//part 5//note 24
		$data['totalDeductedVatSupplyAll']			=$this->Production_Mushak91_model->totalDeductedVatSupplyAll($value);
		//part 5// Note 25
		$data['notpaybank']						    =$this->Production_Mushak91_model->notpaybank($value);
		//part 5// Note 26
		$data['totalDebitVat']						=$this->Production_Mushak91_model->totalDebitVat($value);
		//part 5// Note 27
		$data['total27note']						=$this->Production_Mushak91_model->totalVatSalsenot15Table($value);

	 ////////////////////////////////////////part 6 start/////////////////////////////////
		//part 6// Note 29
		$data['totalDeductedVatReceiveAll']		=$this->Production_Mushak91_model->totalDeductedVatReceiveAll($value);
		//part 6//30
		$data['totalAtPurchase']					=$this->Production_Mushak91_model->totalAtPurchase($value);
		//part 6//31
		$data['totalCreditVat']					=$this->Production_Mushak91_model->totalCreditVat($value);
		//part 6//32
		$data['total32note']						=$this->Production_Mushak91_model->totalVatNonRebatePurchase($value);
		//NOT Recognize
		$data['totalVatNonRebateTable']			    = $this->Production_Mushak91_model->totalVatNonRebateTable($value);
		//part 6//40
		$data['totalPurchaseSalesSd']				=$this->Production_Mushak91_model->totalPurchaseSalesSd($value);
		


	 ////////////////////////////////////////part 7 start/////////////////////////////////
		//part 7 // Note 38
		$data['totalDebitSd']						=$this->Production_Mushak91_model->totalDebitSd($value);
		//part 7 // Note 39
		$data['totalCreditSd']						=$this->Production_Mushak91_model->totalCreditSd($value);
		//part 7 // Note 41
		$data['vatinterest']						=$this->Production_Mushak91_model->vatinterest($value);
		//part 7 // Note 42
		$data['sdinterest']						=$this->Production_Mushak91_model->sdinterest($value);
		//part 7 // Note 43
		$data['nonsubmissionPenalty']				=$this->Production_Mushak91_model->nonsubmissionPenalty($value);
		//part 7 // Note 44
		$data['otherPenalty']						=$this->Production_Mushak91_model->otherPenalty($value);
		//part 7 // Note 45
		$data['paybleExise']						=$this->Production_Mushak91_model->paybleExise($value);
		//part 7 // Note 46
		$data['paybleDevelopment']					=$this->Production_Mushak91_model->paybleDevelopment($value);
		//part 7 // Note 47
		$data['paybleIct']							=$this->Production_Mushak91_model->paybleIct($value);
		//part 7 // Note 48
		$data['paybleHealth']						=$this->Production_Mushak91_model->paybleHealth($value);
		//part 7 // Note 49
		$data['paybleEnvironment']					=$this->Production_Mushak91_model->paybleEnvironment($value);




       //////////////////////////////////////Not Recognize////////////////////////////////
       $data['Lclosingvat']						   =$this->Production_Mushak91_model->Lclosingvat($value);
	   $data['Lclosingsd']						=$this->Production_Mushak91_model->Lclosingsd($value);



	 ////////////////////////////////////////part 8 start/////////////////////////////////
		//part 8 //Note 54
	    $data['remainingVat']						=$this->Production_Mushak91_model->remainingVat($value);
		//part 8 //Note 55
		$data['remainingSd']						=$this->Production_Mushak91_model->remainingSd($value);





	 	 ////////////////////////////////////////part 9 start/////////////////////////////////

		//part 9 // Note 58
		$data['vatdeposite']						=$this->Production_Mushak91_model->vatdeposite($value);
		//part 9 // Note 59
		$data['sddeposite']						    =$this->Production_Mushak91_model->sddeposite($value);
		//part 9 // Note 60
		$data['exisedeposite']						=$this->Production_Mushak91_model->exisedeposite($value);
		//part 9 // Note 61
		$data['developmentdeposite']				=$this->Production_Mushak91_model->developmentdeposite($value);
		//part 9 // Note 62
		$data['ictdeposite']						=$this->Production_Mushak91_model->ictdeposite($value);
		//Part 9 //Note-63
		$data['healthdeposite']					=$this->Production_Mushak91_model->healthdeposite($value);
		//Part 9 //Note-64
		$data['environmentaldeposite']				=$this->Production_Mushak91_model->environmentaldeposite($value);




	 ////////////////////////////////////////part 11 start/////////////////////////////////
		//Part 11 //Note-67
		$data['requestrefundVat']					=$this->Production_Mushak91_model->requestrefundVat($value);
		//Part 11 //Note-68
		$data['requestrefundSd']					=$this->Production_Mushak91_model->requestrefundSd($value);
		

		$data['lastYearValue']='Yes';
		$data['title'] = 'Mushak 9.1';

		// echo "<pre>";
		// print_r($data);
		// die;

		$this->load->view('reports/production/mushak/mushak91',$data);
		}













		public function note1(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));  
			$date_array = explode("-", $date); 
			$data['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                      = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                     = date('Y-m-t', strtotime($value['start_date']));
		    $data['salesZeroVatDerectall']         =$this->Production_Mushak91_model->salesZeroVatDerectall($value); 
			$this->load->view('reports/production/notes/note1',$data);
		}
		
		public function note2(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));
			   
			$date_array = explode("-", $date); 
			$data['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                     = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                    = date('Y-m-t', strtotime($value['start_date']));
		    $data['salesZeroVatDerectallF']       =$this->Production_Mushak91_model->salesZeroVatDerectallF($value);
			$this->load->view('reports/production/notes/note2',$data);
		}
		public function note3(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));
			   
			$date_array = explode("-", $date); 
			$data['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                     = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                    = date('Y-m-t', strtotime($value['start_date']));
		    $data['get_detactAll']                =$this->Production_Mushak91_model->get_detactAll($value); 
			$this->load->view('reports/production/notes/note3',$data);
		}
		public function note4(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate)); 
			$date_array                           = explode("-", $date); 
			$data['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                     = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                    = date('Y-m-t', strtotime($value['start_date']));
		    $data['get_detactAll15']              =$this->Production_Mushak91_model->get_detactAll15($value);
			$this->load->view('reports/production/notes/note4',$data);
		}
		public function note5(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));  
			$date_array = explode("-", $date); 
			$data['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
		    $data['get_detactAllmrp1']           =$this->Production_Mushak91_model->get_detactAllmrp1($value);
			$this->load->view('reports/production/notes/note5',$data);
		}
		public function note6(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));   
			$date_array                          = explode("-", $date); 
			$data['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
		$data['get_detactAllFixed']              =$this->Production_Mushak91_model->get_detactAllFixed($value); 
			$this->load->view('reports/production/notes/note6',$data);
		}
		public function note7(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate)); 
			$date_array                           = explode("-", $date); 
			$data['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                     = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                    = date('Y-m-t', strtotime($value['start_date']));
		    $data['get_detactAllWithoutFixed']    =$this->Production_Mushak91_model->get_detactAllWithoutFixed($value);
			$this->load->view('reports/production/notes/note7',$data);
		}
		public function note8(){

			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));
			$date_array                            = explode("-", $date); 
			$data['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']                      = date('Y-m-t', strtotime($data['start_date']));
			$value['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']                     = date('Y-m-t', strtotime($value['start_date']));
			$data['retail_wholesale_trade']        =$this->Production_Mushak91_model->retail_wholesale_trade($value); 
			$this->load->view('reports/production/notes/note8',$data);
		}




	public function note10(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 
		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));
		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));
		$data['purchaseZeroVatDerectallF']	=$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		$data['title'] 						= 'Note-10';
		$this->load->view('reports/production/notes/note10',$data);
    }

	public function note11(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 
		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));
		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));
		$data['purchaseZeroVatDerectall']   =$this->Production_Mushak91_model->purchaseZeroVatDerectall($value);
		$data['title']                      = 'Note-11';
		$this->load->view('reports/production/notes/note11',$data);
    }

	public function note12(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseZeroVatDerectallDed']=$this->Production_Mushak91_model->purchaseZeroVatDerectallDed($value);
		$data['title'] 						= 'Note-12';
		$this->load->view('reports/production/notes/note12',$data);
    }

	public function note13(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseZeroVatDerectallDedF']=$this->Production_Mushak91_model->purchaseZeroVatDerectallDedF($value);
		$data['title'] 						 = 'Note-13';
		$this->load->view('reports/production/notes/note13',$data);
    }

	public function note14(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseRularL']				=$this->Production_Mushak91_model->purchaseRularL($value);
		$data['title'] 						= 'Note-14';
		$this->load->view('reports/production/notes/note14',$data);
    }
	public function note15(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				= date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseRularF']				=$this->Production_Mushak91_model->purchaseRularF($value);
		$data['title'] 						= 'Note-15';
		$this->load->view('reports/production/notes/note15',$data);
    }
	public function note16(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				= date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseRularExIdalL']=$this->Production_Mushak91_model->purchaseRularExIdalL($value);
		$data['title'] = 'Note-16';
		$this->load->view('reports/production/notes/note16',$data);
    }
	public function note17(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				= date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseRularExIdalF']=$this->Production_Mushak91_model->purchaseRularExIdalF($value);
		$data['title'] = 'Note-17';
		$this->load->view('reports/production/notes/note17',$data);
    }
	public function note18(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				= date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['purchaseRularfiexed']=$this->Production_Mushak91_model->purchaseRularfiexed($value);
		$data['title'] = 'Note-18';
		$this->load->view('reports/production/notes/note18',$data);
    }
	public function note19(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				= date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['trunoverAll']                =$this->Production_Mushak91_model->trunoverAll($value);
		$data['title'] = 'Note-19';
		$this->load->view('reports/production/notes/note19',$data);
    }
	public function note20(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		
		$data['unigisterAll']=$this->Production_Mushak91_model->unigisterAll($value);
		$data['title'] = 'Note-20';
		$this->load->view('reports/production/notes/note20',$data);
    }
	public function note21(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		//$data['purchaseZeroVatDerectallF']=$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		$data['purchaseRularExIdalL']=$this->Production_Mushak91_model->purchaseRularExIdalL($value);
        $data['nonrebatableL']=$this->Production_Mushak91_model->nonrebatableL($value);
		$data['title'] = 'Note-21';
		$this->load->view('reports/production/notes/note21',$data);
    }
	public function note22(){
		
		$data['date']				 		= $this->input->get('month');
		$date 				 				= $this->input->get('month');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));

		//$data['purchaseZeroVatDerectallF']=$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		$data['nonrebatableF']=$this->Production_Mushak91_model->nonrebatableF($value);
		$data['title'] = 'Note-22';
		$this->load->view('reports/production/notes/note22',$data);
    }

	
    public function note24(){

        $newdate                            =trim($this->input->get('month'));
        $date                               = date("m-Y", strtotime($newdate));
        $date_array                         = explode("-", $date); 
        $data['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                   = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                  = date('Y-m-t', strtotime($value['start_date']));
        $data['totalDeductedVatSupply']     =$this->Production_Mushak91_model->totalDeductedVatSupply($value);
       $this->load->view('reports/production/notes/note24',$data);
        
    }
	
    public function note26(){    
        $newdate                             =trim($this->input->get('month'));
        $date                                = date("m-Y", strtotime($newdate));
        $date_array                          = explode("-", $date); 
        $data['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
        $data['totalDebitVat']               =$this->Production_Mushak91_model->totalDebitVat($value);
       $this->load->view('reports/production/notes/note26',$data);
    }

	public function note27(){
        $newdate                             =trim($this->input->get('month'));
        $date                                = date("m-Y", strtotime($newdate));
        $date_array                          = explode("-", $date);       
        $data['start_date']                  = $date_array['0']."-".$date_array['1']."-01";
        $data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
        $data['date']                        = $value;
        $data['total27note']                 =$this->Production_Mushak91_model->totalVatSalsenot15Table($value);
        $this->load->view('reports/production/notes/note27',$data);
    }

    public function note29(){

        $newdate                             =trim($this->input->get('month'));
        $date                                = date("m-Y", strtotime($newdate));
        $date_array                          = explode("-", $date); 
        $data['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
        $data['totalDeductedVatReceive']     =$this->Production_Mushak91_model->totalDeductedVatReceiveAll($value);
        $this->load->view('reports/production/notes/note29',$data);
        
    }




    public function note30(){
 
        $newdate                             =trim($this->input->get('month'));
        $date                                = date("m-Y", strtotime($newdate));
        $date_array                          = explode("-", $date); 
        $data['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                    = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                 = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                   = date('Y-m-t', strtotime($value['start_date']));
        $data['totalAtPurchaseNote']         =$this->Production_Mushak91_model->totalAtPurchaseNote($value);
        $this->load->view('reports/production/notes/note30',$data);
    }

	public function note31(){

        $newdate                              =trim($this->input->get('month'));
        $date                                 = date("m-Y", strtotime($newdate));
        $date_array                           = explode("-", $date); 
        $data['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                     = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                  = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                    = date('Y-m-t', strtotime($value['start_date']));
        $data['totalCreditVat']               =$this->Production_Mushak91_model->totalCreditVat($value);
        $this->load->view('reports/production/notes/note31',$data);
        
    }
   
    public function note32(){
        $newdate                               =trim($this->input->get('month'));
        $date                                  = date("m-Y", strtotime($newdate));
        $date_array                            = explode("-", $date); 
        $data['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                      = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                     = date('Y-m-t', strtotime($value['start_date']));
        $data['date']                          = $value;
        $data['total32note']                   =$this->Production_Mushak91_model->totalVatNonRebatePurchase($value);
        $this->load->view('reports/production/notes/note32',$data);
    }


	public function note38(){
        $newdate                                =trim($this->input->get('month'));
        $date                                   = date("m-Y", strtotime($newdate));
        $date_array                             = explode("-", $date); 
        $data['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                       = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                      = date('Y-m-t', strtotime($value['start_date']));
        $data['totalDebitSd']                   =$this->Production_Mushak91_model->totalDebitSd($value);
        $this->load->view('reports/production/notes/note38',$data);
        
    }
    public function note39(){

        $newdate                                 =trim($this->input->get('month'));
        $date                                    = date("m-Y", strtotime($newdate));
        $date_array                              = explode("-", $date); 
        $data['start_date']                      = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                        = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                       = date('Y-m-t', strtotime($value['start_date']));
        $data['totalCreditSd']                   =$this->Production_Mushak91_model->totalCreditSd($value);
       $this->load->view('reports/production/notes/note39',$data);
        
    }

	public function note40(){
        $newdate                                 =trim($this->input->get('month'));
        $date                                    = date("m-Y", strtotime($newdate));
        $date_array                              = explode("-", $date); 
        $data['start_date']                      = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                        = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                       = date('Y-m-t', strtotime($value['start_date']));
        $data['date']                            = $value;
        $this->load->view('reports/production/notes/note40',$data);
    }


    public function note58(){

        $newdate                                =trim($this->input->get('month'));
        $date                                   = date("m-Y", strtotime($newdate));
        $date_array                             = explode("-", $date); 
        $data['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                       = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                      = date('Y-m-t', strtotime($value['start_date']));
        $data['vatdeposite']                    =$this->Production_Mushak91_model->vatdeposite($value);
        $this->load->view('reports/production/notes/note58',$data);
        
    }
    public function note59(){

        $newdate                                =trim($this->input->get('month'));
        $date                                   = date("m-Y", strtotime($newdate));
        $date_array                             = explode("-", $date);       
        $data['start_date']                     = $date_array['0']."-".$date_array['1']."-01";
        $data['end_date']                       = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                    = $date_array['0']."-".$date_array['1']."-01";
        $value['end_date']                      = date('Y-m-t', strtotime($value['start_date']));
        $data['sddeposite']                     =$this->Production_Mushak91_model->sddeposite($value);
        $this->load->view('reports/production/notes/note59',$data);
        
    }
    public function note60(){
        $newdate                                =trim($this->input->get('month'));
        $date                                   = date("m-Y", strtotime($newdate));
        $date_array                             = explode("-", $date); 
        $data['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                       = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                      = date('Y-m-t', strtotime($value['start_date']));
        $data['exisedeposite']                  =$this->Production_Mushak91_model->exisedeposite($value);
        $this->load->view('reports/production/notes/note60',$data);
        
    }
    public function note61(){

        $newdate                               =trim($this->input->get('month'));
        $date                                  = date("m-Y", strtotime($newdate));
        $date_array                            = explode("-", $date); 
        $data['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                      = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                   = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                     = date('Y-m-t', strtotime($value['start_date']));
        $data['developmentdeposite']           =$this->Production_Mushak91_model->developmentdeposite($value);
        $this->load->view('reports/production/notes/note61',$data);
        
    }
    public function note62(){

        $newdate                                =trim($this->input->get('month'));
        $date                                   = date("m-Y", strtotime($newdate));
        $date_array                             = explode("-", $date); 
        $data['start_date']                     = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                       = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                    = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                      = date('Y-m-t', strtotime($value['start_date']));
        $data['ictdeposite']                    =$this->Production_Mushak91_model->ictdeposite($value); 
        $this->load->view('reports/production/notes/note62',$data);
        
    }
    public function note63(){

        $newdate                                   =trim($this->input->get('month'));
        $date                                      = date("m-Y", strtotime($newdate));
        $date_array                                = explode("-", $date); 
        $data['start_date']                        = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                          = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                       = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                         = date('Y-m-t', strtotime($value['start_date']));
        $data['healthdeposite']                    =$this->Production_Mushak91_model->healthdeposite($value);
        $this->load->view('reports/production/notes/note63',$data);
        
    }
    public function note64(){

        $newdate                                  =trim($this->input->get('month'));
        $date                                     = date("m-Y", strtotime($newdate));
        $date_array                               = explode("-", $date); 
        $data['start_date']                       = $date_array['1']."-".$date_array['0']."-01";
        $data['end_date']                         = date('Y-m-t', strtotime($data['start_date']));
        $value['start_date']                      = $date_array['1']."-".$date_array['0']."-01";
        $value['end_date']                        = date('Y-m-t', strtotime($value['start_date']));
        $data['environmentaldeposite']            =$this->Production_Mushak91_model->environmentaldeposite($value);
        $this->load->view('reports/production/notes/note64',$data);
        
    }







	public function musok91save(){

		$data['date']				 		= $this->input->post('date');
		$date 				 				= $this->input->post('date');
		$newdate			 				=date("m-Y",strtotime($date));
		$date_array 		 				= explode("-", $newdate); 

		$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
		$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));

		$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
		$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));
		$report_date                        = $date_array['1']."-".$date_array['0']."-01";


		//cloasing 91 save
		$final=date("m-Y",strtotime("+1 month".$date));
	
		$data1=array(
			'opening_vat'   =>$this->input->post('closingvat'),
			'opening_sd'	=>$this->input->post('closingsd'),
			'closing_date'  =>$final
		);
		// var_dump($data1);
		// exit;
		$this->Production_Mushak91_model->closingsave($data1);





		$company = $this->Production_Mushak91_model->getCompanyDetails();

		///// PART 1//////
		$company_arr = array(
			'tin' => $company->tin,
			'company_name' => $company->company_name,
			'street' => $company->street,
			'business_nature' => $company->business_nature,
			'business_economics' => $company->business_economics
		);
		$company_data = json_encode($company_arr);
	
		$part_1_data = array(
			'part_no' => 1,
			'report_date' =>  $report_date,
			'data' => $company_data
		);
	   
		$this->Production_Mushak91_model->savePart($part_1_data);
	
	
	
		///// PART 2//////
		//  $company_arr = array(
		//     'gstin' => $company->gstin,
		//     'name' => $company->item_name,
		//     'address' => $company->street,
		//     'business_nature' => $company->business_nature,
		//     'business_economics' => $company->business_economics
		// );
		// $company_data = json_encode($company_arr);
		// $part_1_data = array(
		//     'part_no' => 1,
		//     'report_date' =>  $report_date,
		//     'data' => $company_data
		// );
		// $this->Production_Mushak91_model->savePart($part_1_data);
	
	
	
	
	
	
		///////// PART 3  note-1///////
	   // $part_3_array = array();
	
		$salesZeroVatDerectall=$this->Production_Mushak91_model->salesZeroVatDerectall($value);
		$salesZeroVatDerectAmount = 0;
		$salesZeroVatDerectSd = 0;
		$salesZeroVatDerectVat = 0;
		$note1_array = array();
	
		foreach($salesZeroVatDerectall as $row){
			$salesZeroVatDerectAmount += $row->vatable_value;
			$salesZeroVatDerectSd += $row->sd_amount;
			$salesZeroVatDerectVat += $row->vat_amount;
			$note1_row = array(
				
				'description'   => $row->description,
				'hs_code'       => $row->hs_code,
				'sales_date'    => $row->sales_date,
				'name'          => $row->item_name,
				'vatable_value' => $row->vatable_value,
				'sd_amount'     => $row->sd_amount,
				'vat_amount'    => $row->vat_amount
			);
			array_push($note1_array, $note1_row);
		}
	
		$note1_total = array(
			 'total'=> array(
				'total_value' => $salesZeroVatDerectAmount,
				'total_sd_amount' => $salesZeroVatDerectSd,
				'total_vat_amount' => $salesZeroVatDerectVat
		));
		array_push($note1_array, $note1_total);
	
		$note_1_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note1_array),
			'note_no' => 1
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_1_final);   
	
		/// insert note 1
		$part_3_array_1 = array(
				'note1' => array(
					'value' => $salesZeroVatDerectAmount,
					'sd' => $salesZeroVatDerectSd,
					'vat' => $salesZeroVatDerectVat
				)
		);
		//     $part_3_array_1 = array(
					
		//         'value' => $salesZeroVatDerectAmount,
		//         'sd' => $salesZeroVatDerectSd,
		//         'vat' => $salesZeroVatDerectVat,
		//         'note' => 1,
		//         'title' => ''
		// );
	
	
	
		///////////note-2///////
		$salesZeroVatDerectallF= $this->Production_Mushak91_model->salesZeroVatDerectallF($value);
		$salesZeroVatInderectAmount = 0;
		$salesZeroVatInderectSd = 0;
		$salesZeroVatInderectVat = 0;
		$note2_array = array();
		foreach($salesZeroVatDerectallF as $row2){
			$salesZeroVatInderectAmount += $row2->vatable_value;
			$salesZeroVatInderectSd += $row2->sd_amount;
			$salesZeroVatInderectVat += $row2->vat_amount;
	
			$note2_row = array(
				'description' => $row2->description,
				'hs_code' => $row2->hs_code,
				'sales_date' => $row2->sales_date,
				'name' => $row2->item_name,
				'vatable_value' => $row2->vatable_value,
				'sd_amount' => $row2->sd_amount,
				'vat_amount' => $row2->vat_amount
			);
			array_push($note2_array, $note2_row);
			$note2_total = array( 'total'=> array(
				'total_value' => $salesZeroVatInderectAmount,
				'total_sd_amount' => $salesZeroVatInderectSd,
				'total_vat_amount' => $salesZeroVatInderectVat
			));
			array_push($note2_array, $note2_total);
		
			$note_2_final = array(
				'report_date' =>  $report_date,
				'data' => json_encode($note1_array),
				'note_no' => 2
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_2_final);  
		}
		$part_3_array_2 = array(
			'note2' => array(
				'value' => $salesZeroVatInderectAmount,
				'sd'    => $salesZeroVatInderectSd,
				'vat'   => $salesZeroVatInderectVat
			)
		);
	
	
	
		///////////note-3//////////
		
		$get_detactAll=$this->Production_Mushak91_model->get_detactAll($value);
		$get_detactAllAmount=0;
		$get_detactAllSd=0;
		$get_detactAllVat=0;
		$note3_array = array();
		foreach($get_detactAll as $row3){
		$get_detactAllAmount += ($row3->vatable_value+$row3->sd_amount);
		$get_detactAllSd += $row3->sd_amount;
		$get_detactAllVat += $row3->vat_amount;
		$note3_row = array(
			'description' => $row3->description,
			'hs_code' => $row3->hs_code,
			'sales_date' => $row3->sales_date,
			'name' => $row3->item_name,
			'vatable_value' => $row3->vatable_value,
			'sd_amount' => $row3->sd_amount,
			'vat_amount' => $row3->vat_amount
		);
		array_push($note3_array, $note3_row);
		}
	
		$note3_total = array( 'total'=> array(
			'total_value' => $get_detactAllAmount,
			'total_sd_amount' => $get_detactAllSd,
			'total_vat_amount' => $get_detactAllVat
		));
		array_push($note3_array, $note3_total);
	
		$note_3_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note3_array),
			'note_no' => 3
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_3_final); 
			$part_3_array_3 = array(
				'note3'  => array(
					'value' => $get_detactAllAmount,
					'sd'    => $get_detactAllSd,
					'vat'   => $get_detactAllVat
				)
			);
	
	
	
	
	
		///////////////note-4///////////////////
			$get_detactAll15=$this->Production_Mushak91_model->get_detactAll15($value);
			$sales15VatAmount=0;
			$sales15VatSd=0;
			$sales15VatVat=0;
			$note4_array = array();
			foreach($get_detactAll15 as $row4){
			$sales15VatAmount += ($row4->vatable_value+$row4->sd_amount);
			$sales15VatSd += $row4->sd_amount;
			$sales15VatVat += $row4->vat_amount;
			$note4_row = array(
				'description' => $row4->description,
				'hs_code' => $row4->hs_code,
				'sales_date' => $row4->sales_date,
				'name' => $row4->item_name,
				'vatable_value' => $row4->vatable_value,
				'sd_amount' => $row4->sd_amount,
				'vat_amount' => $row4->vat_amount
			);
			array_push($note4_array, $note4_row);
		}
	
		$note4_total = array( 'total'=> array(
			'total_value' => $sales15VatAmount,
			'total_sd_amount' => $sales15VatSd,
			'total_vat_amount' => $sales15VatVat
		));
		array_push($note4_array, $note4_total);
	
		$note_4_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note4_array),
			'note_no' => 4
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_4_final);
			$part_3_array_4 = array(
				'note4'  => array(
					'value' => $sales15VatAmount,
					'sd'    => $sales15VatSd,
					'vat'   => $sales15VatVat
				)
			);
	
	
	
		//////////////////note-5//////////////////////
		$get_detactAllmrp1=$this->Production_Mushak91_model->get_detactAllmrp1($value);
		$maxRetailsPriceAmount=0;
		$maxRetailsPriceSd=0;
		$maxRetailsPriceVat=0;
		$note5_array = array();
		foreach($get_detactAllmrp1 as $row5){
		$maxRetailsPriceAmount += ($row5->vatable_value+$row5->sd_amount);
		$maxRetailsPriceSd += $row5->sd_amount;
		$maxRetailsPriceVat += $row5->vat_amount;
		$note5_row = array(
			'description' => $row5->description,
			'hs_code' => $row5->hs_code,
			'sales_date' => $row5->sales_date,
			'name' => $row5->item_name,
			'vatable_value' => $row5->vatable_value,
			'sd_amount' => $row5->sd_amount,
			'vat_amount' => $row5->vat_amount
		);
		array_push($note5_array, $note5_row);
		}
	
		$note5_total = array( 'total'=> array(
		'total_value' => $maxRetailsPriceAmount,
		'total_sd_amount' => $maxRetailsPriceSd,
		'total_vat_amount' => $maxRetailsPriceVat
		));
		array_push($note5_array, $note5_total);
	
		$note_5_final = array(
		'report_date' =>  $report_date,
		'data' => json_encode($note5_array),
		'note_no' => 5
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_5_final);
		$part_3_array_5 = array(
			'note5'  => array(
				'value' => $maxRetailsPriceAmount,
				'sd'    => $maxRetailsPriceSd,
				'vat'   => $maxRetailsPriceVat
			)
			); 
			
			
	
	
	
	
	
	
		//////////note6/////////////
			$get_detactAllFixed=$this->Production_Mushak91_model->get_detactAllFixed($value);
			$speFixVaAmount=0;
			$speFixVatSd=0;
			$speFixVat=0;
			$note6_array = array();
			foreach($get_detactAllFixed as $row6){
			$speFixVaAmount += ($row6->vatable_value+$row6->sd_amount);
			$speFixVatSd += $row6->sd_amount;
			$speFixVat += $row6->vat_amount;
			$note6_row = array(
				'description' => $row6->description,
				'hs_code' => $row6->hs_code,
				'sales_date' => $row6->sales_date,
				'name' => $row6->item_name,
				'vatable_value' => $row6->vatable_value,
				'sd_amount' => $row6->sd_amount,
				'vat_amount' => $row6->vat_amount
			);
			array_push($note6_array, $note6_row);
		}
	
		$note6_total = array( 'total'=> array(
			'total_value' => $speFixVaAmount,
			'total_sd_amount' => $speFixVatSd,
			'total_vat_amount' => $speFixVat
		));
		array_push($note6_array, $note6_total);
	
		$note_6_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note6_array),
			'note_no' => 6
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_6_final);
			$part_3_array_6 = array(
				'note6'  => array(
					'value' => $speFixVaAmount,
					'sd'    => $speFixVatSd,
					'vat'   => $speFixVat
				)
				);  
	
	
	
	
	
	
	
	
		//////////////note7///////////////////
			$get_detactAllWithoutFixed=$this->Production_Mushak91_model->get_detactAllWithoutFixed($value);
			$salesVatOtherAmount=0;
			$salesVatOtherSd=0;
			$salesVatOtherVat=0;
			$note7_array = array();
			foreach($get_detactAllWithoutFixed as $row7){
			$salesVatOtherAmount += ($row7->vatable_value+$row7->sd_amount);
			$salesVatOtherSd += $row7->sd_amount;
			$salesVatOtherVat += $row7->vat_amount;
			$note7_row = array(
				'description' => $row7->description,
				'hs_code' => $row7->hs_code,
				'sales_date' => $row7->sales_date,
				'name' => $row7->item_name,
				'vatable_value' => $row7->vatable_value,
				'sd_amount' => $row7->sd_amount,
				'vat_amount' => $row7->vat_amount
			);
			array_push($note7_array, $note7_row);
		}
	
		$note7_total = array( 'total'=> array(
			'total_value' => $salesVatOtherAmount,
			'total_sd_amount' => $salesVatOtherSd,
			'total_vat_amount' => $salesVatOtherVat
		));
		array_push($note7_array, $note7_total);
	
		$note_7_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note7_array),
			'note_no' =>7
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_7_final);
			$part_3_array_7 = array(
				'note7'  => array(
					'value' => $salesVatOtherAmount,
					'sd'    => $salesVatOtherSd,
					'vat'   => $salesVatOtherVat
				)
				);  
	
	
	
	
	
	
	
		///////////////////note9/////////////////
		$a_9 =(($salesZeroVatDerectAmount + $salesZeroVatDerectSd)+
		($salesZeroVatInderectAmount + $salesZeroVatInderectSd)
		+($get_detactAllAmount+$get_detactAllSd)
		+($sales15VatAmount+$sales15VatSd)
		+($maxRetailsPriceAmount+$maxRetailsPriceSd)
		+($speFixVaAmount+$speFixVatSd)
		+($salesVatOtherAmount+$salesVatOtherSd));
	
			$b_9 =$salesZeroVatDerectSd + $salesZeroVatInderectSd + $get_detactAllSd + $sales15VatSd+$speFixVatSd+$salesVatOtherSd+$maxRetailsPriceSd; 
			$c_9 =$salesZeroVatDerectVat + $salesZeroVatInderectVat + $get_detactAllVat + $sales15VatVat+$speFixVat+$salesVatOtherVat+$maxRetailsPriceVat;;
		
			$part_3_array_9 = array(
				'totalsales'  => array(
					'value' => $a_9,
					'sd'    => $b_9,
					'vat'   => $c_9
				)
				);  
			
	
	
	
			$part_3_array = array_merge($part_3_array_1, $part_3_array_2,$part_3_array_3,$part_3_array_4,$part_3_array_5,$part_3_array_6,$part_3_array_7,$part_3_array_9);
			//var_dump($part_3_array);
			$sales_data = json_encode($part_3_array);
			$part_3_data = array(
				'part_no' => 3,
				'report_date' =>  $report_date,
				'data' => $sales_data
			);
			$this->Production_Mushak91_model->savePart($part_3_data);
				
			
	
	
	
		////////////part 4///////////
		////////////note-10///////////
		$purchaseZeroVatDerectallF=$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		$purVatZeroLAmount=0;
		$purVatZeroLSd=0;
		$purVatZeroLVat =0;
		$note10_array = array();
		foreach($purchaseZeroVatDerectallF as $row8){
			//$purVatZeroLAmount += $row8->vatable_value;
			$purVatZeroLAmount += $row8->vatable_value + ($row8->sd_amount + $row8->cd_amount + $row8->rd_amount);
			
			$purVatZeroLSd += $row8->sd_amount;
			$purVatZeroLVat += $row8->tax_amount;
			$note10_row = array(
				'description' => $row8->description,
				'hs_code' => $row8->hs_code,
				'purchase_date' => $row8->purchase_date,
				'name' => $row8->item_name,
				'vatable_value' => ($row8->vatable_value) + ($row8->cd_amount + $row8->rd_amount),
				'sd_amount' => $row8->sd_amount,
				'vat_amount' => $row8->tax_amount
			);
			array_push($note10_array, $note10_row);
		}
		$note10_total = array( 'total'=> array(
			'total_value' => $purVatZeroLAmount,
			'total_sd_amount' => $purVatZeroLSd,
			'total_vat_amount' => $purVatZeroLVat
		));
		array_push($note10_array, $note10_total);
		$note_10_final = array(
			'report_date' =>  $report_date,
			'data' => json_encode($note10_array),
			'note_no' => 10
		);
		// save into db 
		$this->Production_Mushak91_model->saveNote($note_10_final);   
	
		/// insert note 10
		$part_4_array_10 = array(
				'note10' => array(
					'value' => $purVatZeroLAmount,
					'sd' => $purVatZeroLSd,
					'vat' => $purVatZeroLVat
				)
		);
	
	
	
	
	
		////////////note-11///////////
	
		$purchaseZeroVatDerectall=$this->Production_Mushak91_model->purchaseZeroVatDerectall($value);
			$purVatZeroFAmount=0;
			$purVatZeroFSd=0;
			$purVatZeroFVat =0;
			$note11_array = array();
			foreach($purchaseZeroVatDerectall as $row9){
				$purVatZeroFAmount += $row9->vatable_value + $row9->sd_amount + $row9->cd_amount + $row9->rd_amount;
				$purVatZeroFSd     += $row9->sd_amount;
				$purVatZeroFVat    += $row9->tax_amount;
				$note11_row = array(
					'description'   => $row9->description,
					'hs_code'       => $row9->hs_code,
					'purchase_date' => $row9->purchase_date,
					'name'          => $row9->item_name,
					'vatable_value' => $row9->vatable_value + $row9->cd_amount + $row9->rd_amount,
					'sd_amount'     => $row9->sd_amount,
					'vat_amount'    => $row9->tax_amount
				);
				array_push($note11_array, $note11_row);
			}
			$note11_total = array( 'total'=> array(
				'total_value'       => $purVatZeroFAmount,
				'total_sd_amount'   => $purVatZeroFSd,
				'total_vat_amount'  => $purVatZeroFVat
			));
			array_push($note11_array, $note11_total);
			$note_11_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note11_array),
				'note_no'     => 11
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_11_final);   
	
			/// insert note 11
			$part_4_array_11 = array(
					'note11' => array(
						'value' => $purVatZeroFAmount,
						'sd'    => $purVatZeroFSd,
						'vat'   => $purVatZeroFVat
					)
			);
	
	
	
	
	
	
		////////////note-12///////////
		$purchaseZeroVatDerectallDed=$this->Production_Mushak91_model->purchaseZeroVatDerectallDed($value);
		$purVatZeroDedFAmount=0;
		$purVatDedZeroSd=0;
		$purVatDedZeroFVat=0;
			$note12_array = array();
			foreach($purchaseZeroVatDerectallDed as $row10){
				$purVatZeroDedFAmount += $row10->vatable_Value;
				$purVatDedZeroSd     += $row10->sd_amount;
				$purVatDedZeroFVat    += $row10->tax_amount;
				$note12_row = array(
					'description'   => $row10->description,
					'hs_code'       => $row10->hs_code,
					'purchase_date' => $row10->purchase_date,
					'name'          => $row10->item_name,
					'vatable_Value' => $row10->vatable_value,
					'sd_amount'     => $row10->sd_amount,
					'vat_amount'    => $row10->tax_amount
				);
				array_push($note12_array, $note12_row);
			}
			$note12_total = array( 'total'=> array(
				'total_value'       => $purVatZeroDedFAmount,
				'total_sd_amount'   => $purVatDedZeroSd,
				'total_vat_amount'  => $purVatDedZeroFVat
			));
			array_push($note12_array, $note12_total);
			$note_12_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note12_array),
				'note_no'     => 12
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_12_final);   
	
			/// insert note 12
			$part_4_array_12 = array(
					'note12' => array(
						'value' => $purVatZeroDedFAmount,
						'sd'    => $purVatDedZeroSd,
						'vat'   => $purVatDedZeroFVat
					)
			);
	
	
	
	
	
	
	
		////////////note-13///////////
		$purchaseZeroVatDerectallDedF=$this->Production_Mushak91_model->purchaseZeroVatDerectallDedF($value);
		$purchaseZeroVatDerectallDedFAmount=0;
		$purchaseZeroVatDerectallDedFSd=0;
		$purchaseZeroVatDerectallDedFVat=0;
			$note13_array = array();
			foreach($purchaseZeroVatDerectallDedF as $row10){
				$purchaseZeroVatDerectallDedFAmount += $row10->vatable_Value;
				$purchaseZeroVatDerectallDedFSd     += $row10->sd_amount;
				$purchaseZeroVatDerectallDedFVat    += $row10->tax_amount;
				$note13_row = array(
					'description'   => $row10->description,
					'hs_code'       => $row10->hs_code,
					'purchase_date'    => $row10->purchase_date,
					'name'          => $row10->item_name,
					'vatable_value' => $row10->vatable_value,
					'sd_amount'     => $row10->sd_amount,
					'vat_amount'    => $row10->tax_amount
				);
				array_push($note13_array, $note13_row);
			}
			$note13_total = array( 'total'=> array(
				'total_value'       => $purchaseZeroVatDerectallDedFAmount,
				'total_sd_amount'   => $purchaseZeroVatDerectallDedFSd,
				'total_vat_amount'  => $purchaseZeroVatDerectallDedFVat
			));
			array_push($note13_array, $note13_total);
			$note_13_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note13_array),
				'note_no'     => 13
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_13_final);   
	
			/// insert note 13
			$part_4_array_13 = array(
					'note13' => array(
						'value' => $purchaseZeroVatDerectallDedFAmount,
						'sd'    => $purchaseZeroVatDerectallDedFSd,
						'vat'   => $purchaseZeroVatDerectallDedFVat
					)
			);
	
	
	
	
	
	
	
		////////////note-14///////////
		$purchaseRularL=$this->Production_Mushak91_model->purchaseRularL($value);
		// echo '<pre>';
		// var_dump($purchaseRularL);
		// die();
		$data_purchaseRularLAmount=0;
		$data_purchaseRularLSd=0;
		$data_purchaseRularLVat=0;
		// var_dump($purchaseRularL);
		// die();
			$note14_array = array();
			foreach($purchaseRularL as $row11){
				//$access_amount += $row11->vatable_value;
				$data_purchaseRularLAmount += $row11->vatable_Value;
				$data_purchaseRularLSd     += $row11->sd_amount;
				$data_purchaseRularLVat    += $row11->tax_amount;
				$note14_row = array(
					'description'   => $row11->description,
					'hs_code'       => $row11->hs_code,
					'purchase_date' => $row11->purchase_date,
					//'vatable_value'  => $row11->vatable_value,
					'name'          => $row11->item_name,
					'vatable_Value' => $row11->accessAmount,
					'sd_amount'     => $row11->sd_amount,
					'vat_amount'    => $row11->tax_amount
				);
				array_push($note14_array, $note14_row);
			}
			$note14_total = array( 'total'=> array(
				'total_value'       => $data_purchaseRularLAmount,
				'total_sd_amount'   => $data_purchaseRularLSd,
				'total_vat_amount'  => $data_purchaseRularLVat
			));
			array_push($note14_array, $note14_total);
			$note_14_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note14_array),
				'note_no'     => 14
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_14_final);   
	
			/// insert note 14
			$part_4_array_14 = array(
					'note14' => array(
						'value' => $data_purchaseRularLAmount,
						'sd'    => $data_purchaseRularLSd,
						'vat'   => $data_purchaseRularLVat
					)
			);
	
	
	
	
	
	
	
		////////////note-15///////////
		$purchaseRularF=$this->Production_Mushak91_model->purchaseRularF($value);
		$purchaseRularFAmount=0;
		$purchaseRularFSd=0;
		$purchaseRularFVat=0;
	   
			$note15_array = array();
			foreach($purchaseRularF as $row12){
				$purchaseRularFAmount += $row12->vatable_Value;
				$purchaseRularFSd     += $row12->sd_amount;
				$purchaseRularFVat    += $row12->tax_amount;
				$note15_row = array(
					'description'   => $row12->description,
					'hs_code'       => $row12->hs_code,
					'purchase_date' => $row12->purchase_date,
					'name'          => $row12->item_name,
					'vatable_Value' => $row12->vatable_value,
					'accces_amount' => $row12->vatable_value,
					'sd_amount'     => $row12->sd_amount,
					'vat_amount'    => $row12->tax_amount
				);
				array_push($note15_array, $note15_row);
			}
			$note15_total = array( 'total'=> array(
				'total_value'       => $purchaseRularFAmount,
				'total_sd_amount'   => $purchaseRularFSd,
				'total_vat_amount'  => $purchaseRularFVat
			));
			array_push($note15_array, $note15_total);
			$note_15_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note15_array),
				'note_no'     => 15
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_15_final);   
	
			/// insert note 15
			$part_4_array_15 = array(
					'note15' => array(
						'value' => $purchaseRularFAmount,
						'sd'    => $purchaseRularFSd,
						'vat'   => $purchaseRularFVat
					)
			);
	
	
	
	
	
	
	
		////////////note-16///////////
		$purchaseRularExIdalL=$this->Production_Mushak91_model->purchaseRularExIdalL($value);
		//$fvalue21 = 0;
		$purchaseRularExIdalLAmount=0;
		$purchaseRularExIdalLSd=0;
		$purchaseRularExIdalLVat=0;
			$note16_array = array();
			foreach($purchaseRularExIdalL as $row13){
	
				// $fvalue = $value->vatable_value + $value->sd_amount + $value->cd_amount + $value->rd_amount;
				// $vatamount_16 = $value->tax_amount;
	
				$purchaseRularExIdalLAmount += $row13->vatable_Value;
				$purchaseRularExIdalLSd     += $row13->sd_amount;
				$purchaseRularExIdalLVat    += $row13->tax_amount;
	
				// if($row13->hs_code == 'S04800'){
				//     $fvalue_temp = $fvalue;
				
				//     $fvalue = (($fvalue*80)/100);
				//     $fvalue21 = (($fvalue_temp*20)/100);
				//     $vatamount_16 =  (($vatamount_16*80)/100);
				// }
	
	
	
				$note16_row = array(
					'description'   => $row13->description,
					'hs_code'       => $row13->hs_code,
					'purchase_date' => $row13->purchase_date,
					'name'          => $row13->item_name,
					'vatable_Value' => $row13->accessAmount,
					'sd_amount'     => $row13->sd_amount,
					'vat_amount'    => $row13->tax_amount
				);
				array_push($note16_array, $note16_row);
			}
			$note16_total = array( 'total'=> array(
				'total_value'       => $purchaseRularExIdalLAmount,
				'total_sd_amount'   => $purchaseRularExIdalLSd,
				'total_vat_amount'  => $purchaseRularExIdalLVat
			));
			array_push($note16_array, $note16_total);
			$note_16_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note16_array),
				'note_no'     => 16
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_16_final);   
	
			/// insert note 16
			$part_4_array_16 = array(
					'note16' => array(
						'value' => $purchaseRularExIdalLAmount,
						'sd'    => $purchaseRularExIdalLSd,
						'vat'   => $purchaseRularExIdalLVat
					)
			);
	
	
	
	
	
	
	
		////////////note-17///////////
		$purchaseRularExIdalF=$this->Production_Mushak91_model->purchaseRularExIdalF($value);
		$purchaseRularExIdalFAmount=0;
		$purchaseRularExIdalFSd=0;
		$purchaseRularExIdalFVat=0;
			$note17_array = array();
			foreach($purchaseRularExIdalF as $row14){
				$purchaseRularExIdalFAmount += $row14->vatable_Value;
				$purchaseRularExIdalFSd     += $row14->sd_amount;
				$purchaseRularExIdalLVat    += $row14->tax_amount;
				$note17_row = array(
					'description'   => $row14->description,
					'hs_code'       => $row14->hs_code,
					'purchase_date'    => $row14->purchase_date,
					'name'          => $row14->item_name,
					'vatable_Value' => $row14->accessAmount,
					'sd_amount'     => $row14->sd_amount,
					'vat_amount'    => $row14->tax_amount
				);
				array_push($note17_array, $note17_row);
			}
			$note17_total = array( 'total'=> array(
				'total_value'       => $purchaseRularExIdalFAmount,
				'total_sd_amount'   => $purchaseRularExIdalFSd,
				'total_vat_amount'  => $purchaseRularExIdalFVat
			));
			array_push($note17_array, $note17_total);
			$note_17_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note17_array),
				'note_no'     => 17
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_17_final);   
	
			/// insert note 16
			$part_4_array_17 = array(
					'note17' => array(
						'value' => $purchaseRularExIdalFAmount,
						'sd'    => $purchaseRularExIdalFSd,
						'vat'   => $purchaseRularExIdalFVat
					)
			);
	
	
	
	
	
	
	
		////////////note-18///////////
		$purchaseRularfiexed=$this->Production_Mushak91_model->purchaseRularfiexed($value);
		$purchaseRularfiexedAmount=0;
		$purchaseRularfiexedSd=0;
		$purchaseRularfiexedVat=0;
			$note18_array = array();
			foreach($purchaseRularfiexed as $row15){
				$purchaseRularfiexedAmount += $row15->vatable_Value;
				$purchaseRularfiexedSd     += $row15->sd_amount;
				$purchaseRularfiexedVat    += $row15->tax_amount;
				$note18_row = array(
					'description'   => $row15->description,
					'hs_code'       => $row15->hs_code,
					'purchase_date'    => $row15->purchase_date,
					'name'          => $row15->item_name,
					'vatable_Value' => $row15->vatable_value,
					'sd_amount'     => $row15->sd_amount,
					'vat_amount'    => $row15->tax_amount
				);
				array_push($note18_array, $note18_row);
			}
			$note18_total = array( 'total'=> array(
				'total_value'       => $purchaseRularfiexedAmount,
				'total_sd_amount'   => $purchaseRularfiexedSd,
				'total_vat_amount'  => $purchaseRularfiexedVat
			));
			array_push($note18_array, $note18_total);
			$note_18_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note18_array),
				'note_no'     => 18
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_18_final);   
	
			/// insert note 16
			$part_4_array_18 = array(
					'note18' => array(
						'value' => $purchaseRularfiexedAmount,
						'sd'    => $purchaseRularfiexedSd,
						'vat'   => $purchaseRularfiexedVat
					)
			);
	
	
	
	
	
	
	
		////////////note-19///////////
		$trunoverAll=$this->Production_Mushak91_model->trunoverAll($value);
		$trunoverAllAmount=0;
		$trunoverAllSd=0;
		$trunoverAllVat=0;
			$note19_array = array();
			foreach($trunoverAll as $row16){
				$trunoverAllAmount += $row16->vatable_Value;
				$trunoverAllSd     += $row16->sd_amount;
				$trunoverAllVat    += $row16->tax_amount;
				$note19_row = array(
					'description'   => $row16->description,
					'hs_code'       => $row16->hs_code,
					'purchase_date'    => $row16->purchase_date,
					'name'          => $row16->item_name,
					'vatable_Value' => $row16->vatable_value,
					'sd_amount'     => $row16->sd_amount,
					'vat_amount'    => $row16->tax_amount
				);
				array_push($note19_array, $note19_row);
			}
			$note19_total = array( 'total'=> array(
				'total_value'       => $trunoverAllAmount,
				'total_sd_amount'   => $trunoverAllSd,
				'total_vat_amount'  => $trunoverAllVat
			));
			array_push($note19_array, $note19_total);
			$note_19_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note19_array),
				'note_no'     => 19
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_19_final);   
	
			/// insert note 19
			$part_4_array_19 = array(
					'note19' => array(
						'value' => $trunoverAllAmount,
						'sd'    => $trunoverAllSd,
						'vat'   => $trunoverAllVat
					)
			);
	
	
	
	
	
	
	
		////////////note-20///////////
		$unigisterAll=$this->Production_Mushak91_model->unigisterAll($value);
		$unigisterAllAmount=0;
		$unigisterAllSd=0;
		$unigisterAllVat =0;
			$note20_array = array();
			foreach($unigisterAll as $row17){
				$unigisterAllAmount += $row17->vatable_Value;
				$unigisterAllSd     += $row17->sd_amount;
				$unigisterAllVat    += $row17->tax_amount;
				$note20_row = array(
					'description'   => $row17->description,
					'hs_code'       => $row17->hs_code,
					'purchase_date'    => $row17->purchase_date,
					'name'          => $row17->item_name,
					'vatable_Value' => $row17->vatable_value,
					'sd_amount'     => $row17->sd_amount,
					'vat_amount'    => $row17->tax_amount
				);
				array_push($note20_array, $note20_row);
			}
			$note20_total = array( 'total'=> array(
				'total_value'       => $unigisterAllAmount,
				'total_sd_amount'   => $unigisterAllSd,
				'total_vat_amount'  => $unigisterAllVat
			));
			array_push($note20_array, $note20_total);
			$note_20_final = array(
				'report_date' => $report_date,
				'data'        => json_encode($note20_array),
				'note_no'     => 20
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_20_final);   
	
			/// insert note 20
			$part_4_array_20 = array(
					'note20' => array(
						'value' => $unigisterAllAmount,
						'sd'    => $unigisterAllSd,
						'vat'   => $unigisterAllVat
					)
			);
	
	
	
	
	
	
	
	
		////////////note-21///////////
		$nonrebatableL=$this->Production_Mushak91_model->nonrebatableL($value);
		$nonrebatableLAllAmount=0;
		$nonrebatableLrAllSd=0;
		$nonrebatableLAllVat =0;
			$note21_array = array();
			foreach($nonrebatableL as $row18){
				$nonrebatableLAllAmount += $row18->vatable_Value;
				$nonrebatableLrAllSd    += $row18->sd_amount;
				$nonrebatableLAllVat    += $row18->tax_amount;
				$note21_row = array(
					'description'   => $row18->description,
					'hs_code'       => $row18->hs_code,
					'purchase_date'    => $row18->purchase_date,
					'name'          => $row18->item_name,
					'vatable_Value' => $row18->vatable_value,
					'sd_amount'     => $row18->sd_amount,
					'vat_amount'    => $row18->tax_amount
				);
				array_push($note21_array, $note21_row);
			}
			$note21_total = array( 'total'=> array(
				'total_value'       => $nonrebatableLAllAmount,
				'total_sd_amount'   => $nonrebatableLrAllSd,
				'total_vat_amount'  => $nonrebatableLAllVat
			));
			array_push($note21_array, $note21_total);
			$note_21_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note21_array),
				'note_no'     => 21
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_21_final);   
	
			/// insert note 21
			$part_4_array_21 = array(
					'note21' => array(
						'value' => $nonrebatableLAllAmount,
						'sd'    => $nonrebatableLrAllSd,
						'vat'   => $nonrebatableLAllVat
					)
			);
	
	
	
	
	
	
	
	
	
	
		////////////note-22///////////
		$nonrebatableF=$this->Production_Mushak91_model->nonrebatableF($value);
		$nonrebatableFAllAmount=0;
		$nonrebatableFAllSd=0;
		$nonrebatableFAllVat =0;
			$note22_array = array();
			foreach($nonrebatableF as $row19){
	
				$nonrebatableFAllAmount += $row19->vatable_Value;
				$nonrebatableFAllSd     += $row19->sd_amount;
				$nonrebatableFAllVat    += $row19->tax_amount;
				$note22_row = array(
					'description'   => $row19->description,
					'hs_code'       => $row19->hs_code,
					'purchase_date'    => $row19->purchase_date,
					'name'          => $row19->item_name,
					'vatable_Value' => $row19->vatable_value,
					'sd_amount'     => $row19->sd_amount,
					'vat_amount'    => $row19->tax_amount
				);
				array_push($note22_array, $note22_row);
			}
			$note22_total = array( 'total'=> array(
				'total_value'       => $nonrebatableFAllAmount,
				'total_sd_amount'   => $nonrebatableFAllSd,
				'total_vat_amount'  => $nonrebatableFAllVat
			));
			array_push($note22_array, $note22_total);
			$note_22_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note22_array),
				'note_no'     => 22
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_22_final);   
	
			/// insert note 22
			$part_4_array_22 = array(
					'note22' => array(
						'value' => $nonrebatableFAllAmount,
						'sd'    => $nonrebatableFAllSd,
						'vat'   => $nonrebatableFAllVat
					)
			);
	
	
	
	
	
	
	
	
		////////////note-23///////////
		$a_23=$purVatZeroLAmount+ $purVatZeroFAmount + $purVatZeroDedFAmount + $purchaseZeroVatDerectallDedFAmount +$data_purchaseRularLAmount + $purchaseRularFAmount + $purchaseRularExIdalLAmount + $purchaseRularExIdalFAmount + $purchaseRularfiexedAmount + $trunoverAllAmount + $unigisterAllAmount+ $nonrebatableLAllAmount+ $nonrebatableFAllAmount ;
		$b_23=$purVatZeroLVat+ $purVatZeroFVat+ $purVatDedZeroFVat+$purchaseZeroVatDerectallDedFVat+ $data_purchaseRularLVat + $purchaseRularFVat + $purchaseRularExIdalLVat + $purchaseRularExIdalFVat+ $purchaseRularfiexedVat  + $unigisterAllVat;
		$note23_array = array();
		$part_4_array_23 = array(
			'totalpurchase'  => array(
			'value'          => $a_23,
			'vat'            => $b_23
			)
			);  
	
	
		$part_4_array = array_merge($part_4_array_10, $part_4_array_11,$part_4_array_12,$part_4_array_13,$part_4_array_14,$part_4_array_15,$part_4_array_16,$part_4_array_17,$part_4_array_18,$part_4_array_19,$part_4_array_20,$part_4_array_21,$part_4_array_22,$part_4_array_23);
		//$part_4_array = $part_4_array_14;
			// var_dump($part_4_array);
			// die();
			$purchase_data = json_encode($part_4_array);
			$part_4_data = array(
				'part_no' => 4,
				'report_date' =>  $report_date,
				'data' => $purchase_data
			);
			$this->Production_Mushak91_model->savePart($part_4_data);
	
	
	
	
	
	
	
		/////////////////////part 5///////////////////
		/////////////////////note 24///////////////////
			$totalDeductedVatSupplyAll=$this->Production_Mushak91_model->totalDeductedVatSupplyAll($value);
			$note24=0;
				$note24_array = array();
				foreach($totalDeductedVatSupplyAll as $row20){
					$note24 += $row20->payment_amount;
					
					$note24_row = array(
						'nid'               => $row20->s_bin_nid,
						'supplier'          => $row20->supplier_name,
						'address'           => $row20->s_address,
						'inv_amount'        => $row20->inv_amount,
						'vat_amount'        => $row20->vat_amount,
						'invoice_no'        => $row20->invoice_no,
						'inv_date'          => $row20->inv_date,
						'vds_no'            => $row20->vds_no,
						'vds_issue_date'    => $row20->entry_date,
						'account_code'      => $row20->account_code,
						'deposit_serial'   => $row20->deposit_serial,
						'deposit_date'     => $row20->diposit_date
						
					);
					array_push($note24_array, $note24_row);
				}
				$note24_total = array( 'total'=> array(
					'total_vat_amount'  => $note24,
					
				));
				array_push($note24_array, $note24_total);
				$note_24_final = array(
					'report_date' =>  $report_date,
					'data'        => json_encode($note24_array),
					'note_no'     => 24
				);
				// save into db 
				$this->Production_Mushak91_model->saveNote($note_24_final);   
			
				/// insert note 24
				$part_5_array_24 = array(
						'note24' => array(
							'vat'   => $note24
						)
				);
	
	
	
	
	
	
	
	
	
		//////////////////note25/////////////////////////////
		$notpaybank=$this->Production_Mushak91_model->notpaybank($value);
		$note25=0;
			foreach($notpaybank as $row21){
				$note25 += $row21->pay_amount;     
			}
			/// insert note 225
			$part_5_array_25 = array(
					'note25' => array(
						'vat'   => $note25
					)
			);
	
	
	
	
	
	
	
	
	
	
		//////////////////note26/////////////////////////////
		$totalDebitVat=$this->Production_Mushak91_model->totalDebitVat($value);
		$note26=0;
			$note26_array = array();
			foreach($totalDebitVat as $row22){
				$note26 += $row22->total_d_vat;
				
				$note26_row = array(
					'item_name'          => $row22->item_name,
					'purchase_qty'       => $row22->qty,
					'rate'               => $row22->rate,
					'purchase_amount'    => $row22->p_amount,
					'vat_rate'           => $row22->p_vat_rate,
					'vat_amount'         => $row22->p_vat,
					'sd_amount'          => $row22->p_sd,
					'return_qty'         => $row22->return_qty,
					'return_amount'      => $row22->return_amount,
					'return_vat'         => $row22->return_vat,
					'return_sd'          => $row22->return_sd   
				);
				array_push($note26_array, $note26_row);
			}
			$note26_total = array( 'total'=> array(
				'total_vat_amount'  => $note26,
				
			));
			array_push($note26_array, $note26_total);
			$note_26_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note26_array),
				'note_no'     => 26
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_26_final);   
	
			/// insert note 26
			$part_5_array_26 = array(
					'note26' => array(
						'vat'   => $note26
					)
			);
	
	
	
	
	
	
	
	
	
		//////////////////note27/////////////////////////////
		$totalVatSalsenot15Table=$this->Production_Mushak91_model->totalVatSalsenot15Table($value);
		$note27=0;
		$vatable =0;
		$total_vat = 0;
		$total_sd = 0;
			$note27_array = array();
			foreach($totalVatSalsenot15Table as $row23){
				if($row23->s_qty*($row23->wastage_qty+$row23->material_qty) < $row23->p_qty){
					$vatable=($row23->s_qty*($row23->wastage_qty+$row23->material_qty))*($row23->material_rate);
				}
				else{
						$vatable=$row23->p_qty*$row23->material_rate;
					}
					if($row23->s_qty*($row23->wastage_qty+$row23->material_qty) < $row23->p_qty){
							$sd=(($row23->sd_amount/$row23->p_qty)*(($row23->s_qty)*($row23->wastage_qty+$row23->material_qty)));
						}
							else{
								$sd=$row23->p_qty*($row23->sd_amount/$row23->p_qty);
					}
	
				$note27 +=$vatable*$row23->item_tax/100;
				
				$note27_row = array(
					'material_name'   => $row23->item_name,
					'sales_qty'       => $row23->s_qty,
					'material_qty'    => $row23->p_qty,
					'total_qty'       => $row23->wastage_qty+$row23->material_qty,
					'non_rebate_qty'  => $row23->s_qty*($row23->wastage_qty+$row23->material_qty),
					'material_rate'   => $row23->p_qty,
					'amount'          => $row23->s_qty*($row23->wastage_qty+$row23->material_qty),
					'vat_rate'        => $row23->item_tax,
					'vat_amount'      =>$vatable*($row23->item_tax/100),
					
					'sd_rate'         => $row23->item_sd,
					'non_rebate_sd'   => $row23->sd_amount,   
					'sd_amount'       => $total_sd +=$sd   
				);
				array_push($note27_array, $note27_row);
			}
			$note27_total = array( 'total'=> array(
				'total_vat_amount'  => $note27,
				
			));
			array_push($note26_array, $note26_total);
			$note_27_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note24_array),
				'note_no'     => 27
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_27_final);   
	
			/// insert note 27
			$part_5_array_27 = array(
					'note27' => array(
						'vat'   => $note27
					)
			);
	
	
	
	
	
	
	
	
		//////////////////note28/////////////////////////////
	
		$note28=($note24+$note25+$note26+$note27);
		$part_5_array_28 = array(
			'note28'  => array(
						'vat'=> $note28
					)
			);  
		$part_5_array = array_merge($part_5_array_24, $part_5_array_25,$part_5_array_26,$part_5_array_27,$part_5_array_28);
		//$part_5_array = $part_5_array_24;
			// var_dump($part_5_array);
			// die();
			$increasing_data = json_encode($part_5_array);
			$part_5_data = array(
				'part_no' => 5,
				'report_date' =>  $report_date,
				'data' => $increasing_data
			);
			$this->Production_Mushak91_model->savePart($part_5_data);
	
	
	
	
	
	
	
	
		/////////////////////part 6///////////////////
		/////////////////////note 29///////////////////
		$totalDeductedVatReceiveAll=$this->Production_Mushak91_model->totalDeductedVatReceiveAll($value);
			$note29=0;
				$note29_array = array();
				foreach($totalDeductedVatReceiveAll  as $row24){
											
						$note29 += $row24->receive_amount;
					
					$note29_row = array(
						'nid'               => $row24->bin_nid,
						'supplier'          => $row24->item_name,
						'address'           => $row24->c_address,
						'inv_amount'        => $row24->inv_amount,
						'vat_amount'        => $row24->vds_amount,
						'invoice_no'        => $row24->invoice_no,
						'inv_date'          => $row24->inv_date,
						'vds_no'            => $row24->vds_no,
						'vds_issue_date'    => $row24->entry_date,
						'account_code'      => $row24->account_code,
						'deposit_serial'    => $row24->deposit_serial,
						'deposit_date'      => $row24->diposit_date
						
					);
					array_push($note29_array, $note29_row);
				}
				$note29_total = array( 'total'=> array(
					'total_vat_amount'  => $note29,
					
				));
				array_push($note29_array, $note29_total);
				$note_29_final = array(
					'report_date' =>  $report_date,
					'data'        => json_encode($note29_array),
					'note_no'     => 29
				);
				// save into db 
				$this->Production_Mushak91_model->saveNote($note_29_final);   
			
				/// insert note 29
				$part_6_array_29 = array(
						'note29' => array(
							'vat'   => $note29
						)
				);
	
	
	
	
	
	
	
	
		//////////////////note30/////////////////////////////
		$totalAtPurchaseNote=$this->Production_Mushak91_model->totalAtPurchaseNote($value);
			$note30=0;
				$note30_array = array();
				foreach($totalAtPurchaseNote  as $row25){
											
						$note30 += $row25->at_amount;
					
					$note30_row = array(
						'bill_of_entry'  => $row25->vendor_invoice,
						'date'           => $row25->chalan_date,
						'custom_house'   => $row25->house_name,
						'at_amount'      => $row25->at_amount,
					
						
					);
					array_push($note30_array, $note30_row);
				}
				$note30_total = array( 'total'=> array(
					'total_vat_amount'  => $note30,
					
				));
				array_push($note30_array, $note29_total);
				$note_30_final = array(
					'report_date' =>  $report_date,
					'data'        => json_encode($note30_array),
					'note_no'     => 30
				);
				// save into db 
				$this->Production_Mushak91_model->saveNote($note_30_final);   
			
				/// insert note 30
				$part_6_array_30 = array(
						'note30' => array(
							'vat'   => $note30
						)
				);
	
	
	
	
	
	
	
	
	
		//////////////////note31/////////////////////////////
		$totalCreditVat=$this->Production_Mushak91_model->totalCreditVat($value);
		$note31=0;
			$note31_array = array();
			foreach($totalCreditVat as $row26){
				$note31 += $row26->total_c_vat;
				
				$note31_row = array(
					'item_name'          => $row26->item_name,
					'sales_qty'       => $row26->qty,
					'rate'               => $row26->rate,
					'sales_amount'    => $row26->s_amount,
					'vat_rate'           => $row26->s_vat_rate,
					'vat_amount'         => $row26->s_vat,
					'sd_amount'          => $row26->s_sd,
					'return_qty'         => $row26->return_qty,
					'return_amount'      => $row26->return_amount,
					'return_vat'         => $row26->return_vat,
					'return_sd'          => $row26->return_sd   
				);
				array_push($note31_array, $note31_row);
			}
			$note31_total = array( 'total'=> array(
				'total_vat_amount'  => $note31,
				
			));
			array_push($note31_array, $note31_total);
			$note_31_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note31_array),
				'note_no'     => 31
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_31_final);   
	
			/// insert note 31
			$part_6_array_31 = array(
					'note31' => array(
						'vat'   => $note31
					)
			);
	
	
	
	
	
	
	
	
		//////////////////note32/////////////////////////////
		$totalVatNonRebateTable=$this->Production_Mushak91_model->totalVatNonRebateTable($value);
		$total_vat = 0;
		$total_sd = 0;
		$note32=0;
		$vatrate =0;
			$note32_array = array();
			foreach($totalVatNonRebateTable as $row27){
				if($row27->s_qty*($row27->wastage_qty+$row27->material_qty) < $row27->p_qty){
						$vatable=($row27->s_qty*($row27->wastage_qty+$row27->material_qty))*($row27->material_rate);
					}
				else{
					$vatable=$row27->p_qty*$row27->material_rate;
					}
				if($row27->s_qty*($row27->wastage_qty+$row27->material_qty) < $row27->p_qty){
					$sd=(($row27->sd_amount/$row27->p_qty)*(($row27->s_qty)*($row27->wastage_qty+$row27->material_qty)));
					}
				else{
						$sd=$row27->p_qty*($row27->sd_amount/$row27->p_qty);
					}
					$note32 +=$vatable*$row27->item_tax/100;
					$total_vat +=$vatable*$row27->item_tax/100;
				$vatrate =
				$note32_row = array(
					'material_name'   => $row27->item_name,
					'sales_qty'       => $row27->s_qty,
					'material_qty'    => $row27->wastage_qty+$row27->material_qty,
					'total_qty'       =>$row27->s_qty*($row27->wastage_qty+$row27->material_qty),
					'non_rebate_qty'  => $row27->p_qty,
					'material_rate'   => $row27->material_rate,
					'amount'          => $row27->item_tax,
				
					'vat_rate'        =>($vatable*$row27->item_tax)/100,
					'vat_amount'      => $row27->item_sd,
					'sd_rate'         => $row27->sd_amount,
					'non_rebate_sd'   => $row27->item_sd,   
					'sd_amount'       => $total_sd +=$sd   
				);
				array_push($note32_array, $note32_row);
			}
			$note32_total = array( 'total'=> array(
				'total_vat_amount'  => $note32,
				
			));
			array_push($note32_array, $note32_total);
			$note_32_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note32_array),
				'note_no'     => 32
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_32_final);   
	
			/// insert note 32
			$part_6_array_32 = array(
					'note32' => array(
						'vat'   => $note32
					)
			);
	
	
	
	
	
	
		//////////////////note33/////////////////////////////
	
		$note33=($note29+$note30+$note31+$note32);
		$part_6_array_33 = array(
			'note33'  => array(
						'vat'=> $note33
					)
			);  
		$part_6_array = array_merge($part_6_array_29, $part_6_array_30,$part_6_array_31,$part_6_array_32,$part_6_array_33);
		
			// var_dump($part_6_array);
			// die();
			$decreasing_data = json_encode($part_6_array);
			$part_6_data = array(
				'part_no' => 6,
				'report_date' =>  $report_date,
				'data' => $decreasing_data
			);
			$this->Production_Mushak91_model->savePart($part_6_data);
	
	
	
	
	
	
		//////////////////Part 7/////////////////////////////
		//////////////////note34/////////////////////////////
		$note34=($c_9 - $b_23) + ($note28 - $note33);
			$part_7_array_34 = array(
			'note34'  => array(
						'amount'=> $note34
					)
			);
			//////////////////note52/////////////////////////////
		$Lclosingvat=$this->Production_Mushak91_model->Lclosingvat($value);
		$note52=0;
			foreach($Lclosingvat as $row28){
				$note52 += $row27->pay_amount;     
			}
			/// insert note 225
			$part_7_array_52 = array(
					'note52' => array(
						'amount'   => $note52
					)
			);
	
	
	
	
	
		//////////////////note53/////////////////////////////
		$Lclosingsd=$this->Production_Mushak91_model->Lclosingsd($value);
		$note53=0;
			foreach($Lclosingsd as $row29){
				$note53 += $row27->pay_amount;     
			}
			/// insert note 53
			$part_7_array_53 = array(
					'note53' => array(
						'amount'   => $note53
					)
			);
	
	
	
	
	
	
		//////////////////note56/////////////////////////////
		$note56=($note34/100)*10;
		$part_8_array_56 = array(
			'note56'  => array(
						'amount'=> $note56
					)
			);
	
	
	
	
	
	
		//////////////////note35/////////////////////////////
		$note35= ($note34)-($note52 + $note56);
			$part_7_array_35 = array(
			'note35'  => array(
						'amount'=> $note35
					)
			);
	
	
	
	
	
	
	
				//////////////////note38/////////////////////////////
		$totalDebitSd=$this->Production_Mushak91_model->totalDebitSd($value);
		$total_d_sd=0;
		$note38=0;
			$note38_array = array();
			foreach($totalDebitSd as $row30){
				$note38 += $row30->total_d_sd;
				
				$note38_row = array(
					'item_name'          => $row30->item_name,
					'purchase_qty'       => $row30->qty,
					'rate'               => $row30->rate,
					'purchase_amount'    => $row30->p_amount,
					'vat_rate'           => $row30->p_vat_rate,
					'vat_amount'         => $row30->p_vat,
					'sd_amount'          => $row30->p_sd,
					'return_qty'         => $row30->return_qty,
					'return_amount'      => $row30->return_amount,
					'return_vat'         => $row30->return_vat,
					'return_sd'          => $row30->return_sd   
				);
				array_push($note38_array, $note38_row);
			}
			$note38_total = array( 'total'=> array(
				'total_sd_amount'  => $note38,
				
			));
			array_push($note38_array, $note38_total);
			$note_38_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note38_array),
				'note_no'     => 38
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_38_final);   
	
			/// insert note 31
			$part_7_array_38 = array(
					'note38' => array(
						'amount'   => $note38
					)
			);
	
	
	
	
	
	
	
			//////////////////note39/////////////////////////////
		$totalCreditSd=$this->Production_Mushak91_model->totalCreditSd($value);
		$total_c_sd=0;
		$note39=0;
			$note39_array = array();
			foreach($totalCreditSd as $row31){
				$note39 += $row31->total_c_sd;
				
				$note39_row = array(
					'item_name'          => $row31->item_name,
					'sales_qty'          => $row31->qty,
					'rate'               => $row31->rate,
					'sales_amount'       => $row31->s_amount,
					'vat_rate'           => $row31->s_vat_rate,
					'vat_amount'         => $row31->s_vat,
					'sd_amount'          => $row31->s_sd,
					'return_qty'         => $row31->return_qty,
					'return_amount'      => $row31->return_amount,
					'return_vat'         => $row31->return_vat,
					'return_sd'          => $row31->return_sd   
				);
				array_push($note39_array, $note39_row);
			}
			$note39_total = array( 'total'=> array(
				'total_sd_amount'  => $note39,
				
			));
			array_push($note39_array, $note39_total);
			$note_39_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note39_array),
				'note_no'     => 39
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_39_final);   
	
			/// insert note 39
			$part_7_array_39 = array(
					'note39' => array(
						'amount'   => $note39
					)
			);
	
	
	
	
	
	
	
	
		//////////////////note40/////////////////////////////
		$totalVatNonRebateTable=$this->Production_Mushak91_model->totalVatNonRebateTable($value);
		$total_vat = 0;
		$total_sd = 0;
		$note40=0;
		$vatrate =0;
			$note40_array = array();
			foreach($totalVatNonRebateTable as $row32){
				if($row32->s_qty*($row32->wastage_qty+$row32->material_qty) < $row32->p_qty){
						$vatable=($row32->s_qty*($row32->wastage_qty+$row32->material_qty))*($row32->material_rate);
					}
				else{
					$vatable=$row32->p_qty*$row32->material_rate;
					}
				if($row32->s_qty*($row32->wastage_qty+$row32->material_qty) < $row32->p_qty){
					$sd=(($row32->sd_amount/$row32->p_qty)*(($row32->s_qty)*($row32->wastage_qty+$row32->material_qty)));
					}
				else{
						$sd=$row32->p_qty*($row32->sd_amount/$row32->p_qty);
					}
					$note40 +=$vatable*$row32->item_tax/100;
					$total_vat +=$vatable*$row32->item_tax/100;
				$vatrate =
				$note40_row = array(
					'material_name'   => $row32->item_name,
					'sales_qty'       => $row32->s_qty,
					'material_qty'    => $row32->wastage_qty+$row32->material_qty,
					'total_qty'       =>$row32->s_qty*($row32->wastage_qty+$row32->material_qty),
					'non_rebate_qty'  => $row32->p_qty,
					'material_rate'   => $row32->material_rate,
					'amount'          => $row32->item_tax,
				
					'vat_rate'        =>($vatable*$row32->item_tax)/100,
					'vat_amount'      => $row32->item_sd,
					'sd_rate'         => $row32->sd_amount,
					'non_rebate_sd'   => $row32->item_sd,   
					'sd_amount'       => $total_sd +=$sd   
				);
				array_push($note40_array, $note40_row);
			}
			$note40_total = array( 'total'=> array(
				'total_sd_amount'  => $note40,
				
			));
			array_push($note40_array, $note40_total);
			$note_40_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note40_array),
				'note_no'     => 40
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_40_final);   
	
			/// insert note 40
			$part_7_array_40 = array(
					'note40' => array(
						'amount'   => $note40
					)
			);
	
	
	
	
	
	
	
			//////////////////note36/////////////////////////////
		$note36= ( $b_9 + $note38) -( $note39 + $note40);
		$part_7_array_36 = array(
			'note36'  => array(
						'amount'=> $note36
					)
			);  
	
	
	
	
	
	
	
		//////////////////note37/////////////////////////////
			$note37= ($note36) - ( $note53 +  $note56);
			$part_7_array_37 = array(
			'note37'  => array(
						'amount'=> $note37
					)
			);
	
	
	
	
	
	
	
	
		//////////////////////note41//////////////
		$vatinterest=$this->Production_Mushak91_model->vatinterest($value);
		$note41=0;
			foreach($vatinterest as $row33){
				$note41 += $row32->pay_amount;     
			}
			/// insert note 41
			$part_7_array_41 = array(
					'note41' => array(
						'amount'   => $note41
					)
			);
	
	
	
	
	
	
	
	
			//////////////////////note42//////////////
		$sdinterest=$this->Production_Mushak91_model->sdinterest($value);
		$note42=0;
			foreach($sdinterest as $row34){
				$note42 += $row34->pay_amount;     
			}
			/// insert note 42
			$part_7_array_42 = array(
					'note42' => array(
						'amount'   => $note42
					)
			);
	
	
	
	
	
	
	
			//////////////////////note43//////////////
		$nonsubmissionPenalty=$this->Production_Mushak91_model->nonsubmissionPenalty($value);
		$note43=0;
			foreach($nonsubmissionPenalty as $row35){
				$note43 += $row35->pay_amount;     
			}
			/// insert note 43
			$part_7_array_43 = array(
					'note43' => array(
						'amount'   => $note43
					)
			);
	
	
	
			//////////////////////note44//////////////
			$otherPenalty=$this->Production_Mushak91_model->otherPenalty($value);
		$note44=0;
			foreach($otherPenalty as $row36){
				$note44 += $row36->pay_amount;     
			}
			/// insert note 44
			$part_7_array_44 = array(
					'note44' => array(
						'amount'   => $note44
					)
			);  
			
			
	
	
	
	
			//////////////////////note45//////////////
			$paybleExise=$this->Production_Mushak91_model->paybleExise($value);
		$note45=0;
			foreach($paybleExise as $row37){
				$note45 += $row37->pay_amount;     
			}
			/// insert note 45
			$part_7_array_45 = array(
					'note45' => array(
						'amount'   => $note45
					)
			); 
	
	
	
	
	
			//////////////////////note46//////////////
			$paybleDevelopment=$this->Production_Mushak91_model->paybleDevelopment($value);
		$note46=0;
			foreach($paybleDevelopment as $row38){
				$note46 += $row38->pay_amount;     
			}
			/// insert note 46
			$part_7_array_46 = array(
					'note46' => array(
						'amount'   => $note46
					)
			);
	
	
	
	
	
	
	
			//////////////////////note47//////////////
			$paybleHealth=$this->Production_Mushak91_model->paybleHealth($value);
		$note47=0;
			foreach($paybleHealth as $row39){
				$note47 += $row39->pay_amount;     
			}
			/// insert note 47
			$part_7_array_47 = array(
					'note47' => array(
						'amount'   => $note47
					)
			);
			
			
	
	
	
	
	
	
			//////////////////////note48//////////////
			$paybleIct=$this->Production_Mushak91_model->paybleIct($value);
			$note48=0;
			foreach($paybleIct as $row40){
				$note48 += $row40->pay_amount;     
			}
			/// insert note 48
			$part_7_array_48 = array(
					'note48' => array(
						'amount'   => $note48
					)
			);     
	
	
	
	
	
	
			//////////////////////note49//////////////
			$paybleEnvironment=$this->Production_Mushak91_model->paybleEnvironment($value);
		$note49=0;
			foreach($paybleEnvironment as $row41){
				$note49 += $row41->pay_amount;     
			}
			/// insert note 49
			$part_7_array_49 = array(
					'note49' => array(
						'amount'   => $note49
					)
			); 
	
	
	
	
	
	
			//////////////////////note50//////////////
			$note50=$note35+$note41+$note43+$note44;
			$part_7_array_50 = array(
			'note50'  => array(
						'amount'=> $note50
					)
			);
	
	
	
	
	
	
	
			//////////////////////note51//////////////
			
			$note51 = $note37+$note42;
			$part_7_array_51 = array(
			'note51'  => array(
						'amount'=> $note51
					)
			);
		$part_7_array = array_merge($part_7_array_34,$part_7_array_35,$part_7_array_36,$part_7_array_37,$part_7_array_38,$part_7_array_39,$part_7_array_40,$part_7_array_41,$part_7_array_42,$part_7_array_43,$part_7_array_44,$part_7_array_45,$part_7_array_46,$part_7_array_47,$part_7_array_48,$part_7_array_49,$part_7_array_50,$part_7_array_51,$part_7_array_52,$part_7_array_53);
		
			// var_dump($part_7_array);
			// die();
			$net_tax_calculatin = json_encode($part_7_array);
			$part_7_data = array(
				'part_no' => 7,
				'report_date' =>  $report_date,
				'data' => $net_tax_calculatin
			);
	
			$this->Production_Mushak91_model->savePart($part_7_data);
	
	
	
	
	
	
	
		//////////////////////part 8//////////////
		//////////////////////note54//////////////
		$remainingVat=$this->Production_Mushak91_model->remainingVat($value);
			$note54=0;
			foreach($remainingVat as $row42){
				$note54 += $row42->pay_amount;     
			}
			/// insert note 48
			$part_8_array_54 = array(
					'note54' => array(
						'amount'   => $note54
					)
			); 
	
	
	
	
	
	
			//////////////////////note55//////////////
			$remainingSd=$this->Production_Mushak91_model->remainingSd($value); 
			$note55=0;
			foreach($remainingSd as $row43){
				$note55 += $row43->pay_amount;     
			}
			/// insert note 55
			$part_8_array_55 = array(
					'note55' => array(
						'amount'   => $note55
					)
			); 
	
	
	
	
	
	
			//////////////////////note57//////////////
			$note57=($note36/100)*10;
			$part_8_array_57 = array(
			'note57'  => array(
						'amount'=> $note57
					)
			);
	
		$part_8_array = array_merge($part_8_array_54,$part_8_array_55,$part_8_array_56,$part_8_array_57);
		
			// var_dump($part_8_array);
			// die();
			$adjustment_old_acount = json_encode($part_8_array);
			$part_8_data = array(
				'part_no' => 8,
				'report_date' =>  $report_date,
				'data' => $adjustment_old_acount
			);
			$this->Production_Mushak91_model->savePart($part_8_data);
	
	
	
	
	
	
	
		///////////////////////part 9/////////////////////////////////
		///////////////////////note 58/////////////////////////////////
		$vatdeposite=$this->Production_Mushak91_model->vatdeposite($value);
		$note58=0;
			$note58_array = array();
			foreach($vatdeposite as $row44){
				$note58 += $row44->t_amount;
				
				$note58_row = array(
					'treasury_chalan_no' => $row44->t_challan_no,
					'bank'               => $row44->t_bank,
					'branch'             => $row44->t_branch,
					'date'               => $row44->t_date,
					'account_code'       => $row44->t_account_code,
					'amount'             => $row44->t_amount,
					
				);
				array_push($note58_array, $note58_row);
			}
			$note58_total = array( 'total'=> array(
				'total_vat_amount'  => $note58,
				
			));
			array_push($note58_array, $note58_total);
			$note_58_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note58_array),
				'note_no'     => 58
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_58_final);   
	
			/// insert note 58
			$part_9_array_58 = array(
					'note58' => array(
						'amount'   => $note58
					)
			);
	
	
	
	
	
	
	
		///////////////////////note 59/////////////////////////////////
		$sddeposite=$this->Production_Mushak91_model->sddeposite($value);
		$note59=0;
			$note59_array = array();
			foreach($sddeposite as $row45){
				$note59 += $row45->t_amount;
				
				$note59_row = array(
					'treasury_chalan_no' => $row45->t_challan_no,
					'bank'               => $row45->t_bank,
					'branch'             => $row45->t_branch,
					'date'               => $row45->t_date,
					'account_code'       => $row45->t_account_code,
					'amount'             => $row45->t_amount,
					
				);
				array_push($note59_array, $note59_row);
			}
			$note59_total = array( 'total'=> array(
				'total_vat_amount'  => $note59,
				
			));
			array_push($note59_array, $note59_total);
			$note_59_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note59_array),
				'note_no'     => 59
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_59_final);   
	
			/// insert note 59
			$part_9_array_59 = array(
					'note59' => array(
						'amount'   => $note59
					)
			);
	
	
	
	
	
	
	
		///////////////////////note 60/////////////////////////////////
		$exisedeposite=$this->Production_Mushak91_model->exisedeposite($value);
		$note60=0;
			$note60_array = array();
			foreach($exisedeposite as $row46){
				$note60 += $row46->t_amount;
				
				$note60_row = array(
					'treasury_chalan_no' => $row46->t_challan_no,
					'bank'               => $row46->t_bank,
					'branch'             => $row46->t_branch,
					'date'               => $row46->t_date,
					'account_code'       => $row46->t_account_code,
					'amount'             => $row46->t_amount,
					
				);
				array_push($note60_array, $note60_row);
			}
			$note60_total = array( 'total'=> array(
				'total_vat_amount'  => $note60,
				
			));
			array_push($note60_array, $note60_total);
			$note_60_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note60_array),
				'note_no'     => 60
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_60_final);   
	
			/// insert note 60
			$part_9_array_60 = array(
					'note60' => array(
						'amount'   => $note60
					)
			);
	
	
	
	
			
		///////////////////////note 61/////////////////////////////////
		$developmentdeposite=$this->Production_Mushak91_model->developmentdeposite($value);
		$note61=0;
			$note61_array = array();
			foreach($developmentdeposite as $row47){
				$note61 += $row47->t_amount;
				
				$note61_row = array(
					'treasury_chalan_no' => $row47->t_challan_no,
					'bank'               => $row47->t_bank,
					'branch'             => $row47->t_branch,
					'date'               => $row47->t_date,
					'account_code'       => $row47->t_account_code,
					'amount'             => $row47->t_amount,
					
				);
				array_push($note61_array, $note61_row);
			}
			$note61_total = array( 'total'=> array(
				'total_vat_amount'  => $note61,
				
			));
			array_push($note61_array, $note61_total);
			$note_61_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note61_array),
				'note_no'     => 61
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_61_final);   
	
			/// insert note 61
			$part_9_array_61 = array(
					'note61' => array(
						'amount'   => $note61
					)
			);
	
	
	
	
	
	
		///////////////////////note 62/////////////////////////////////
		$ictdeposite=$this->Production_Mushak91_model->ictdeposite($value);
		$note62=0;
			$note62_array = array();
			foreach($ictdeposite as $row48){
				$note62 += $row48->t_amount;
				
				$note62_row = array(
					'treasury_chalan_no' => $row48->t_challan_no,
					'bank'               => $row48->t_bank,
					'branch'             => $row48->t_branch,
					'date'               => $row48->t_date,
					'account_code'       => $row48->t_account_code,
					'amount'             => $row48->t_amount,
					
				);
				array_push($note62_array, $note62_row);
			}
			$note62_total = array( 'total'=> array(
				'total_vat_amount'  => $note62,
				
			));
			array_push($note62_array, $note62_total);
			$note_62_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note62_array),
				'note_no'     => 62
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_62_final);   
	
			/// insert note 62
			$part_9_array_62 = array(
					'note62' => array(
						'amount'   => $note62 
					)
			);
	
	
	
	
	
	
	
		///////////////////////note 63/////////////////////////////////
		$healthdeposite=$this->Production_Mushak91_model->healthdeposite($value);
		$note63=0;
			$note63_array = array();
			foreach($healthdeposite as $row49){
				$note63 += $row49->t_amount;
				
				$note63_row = array(
					'treasury_chalan_no' => $row49->t_challan_no,
					'bank'               => $row49->t_bank,
					'branch'             => $row49->t_branch,
					'date'               => $row49->t_date,
					'account_code'       => $row49->t_account_code,
					'amount'             => $row49->t_amount,
					
				);
				array_push($note63_array, $note63_row);
			}
			$note63_total = array( 'total'=> array(
				'total_vat_amount'  => $note63,
				
			));
			array_push($note63_array, $note63_total);
			$note_63_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note63_array),
				'note_no'     => 63
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_63_final);   
	
			/// insert note 63
			$part_9_array_63 = array(
					'note63' => array(
						'amount'   => $note63  
					)
			);
	
	
	
	
	
	
		///////////////////////note 64/////////////////////////////////
		$environmentaldeposite=$this->Production_Mushak91_model->environmentaldeposite($value);
		$note64=0;
			$note64_array = array();
			foreach($environmentaldeposite as $row50){
				$note64 += $row50->t_amount;
				
				$note64_row = array(
					'treasury_chalan_no' => $row50->t_challan_no,
					'bank'               => $row50->t_bank,
					'branch'             => $row50->t_branch,
					'date'               => $row50->t_date,
					'account_code'       => $row50->t_account_code,
					'amount'             => $row50->t_amount,
					
				);
				array_push($note64_array, $note64_row);
			}
			$note64_total = array( 'total'=> array(
				'total_vat_amount'  => $note64,
				
			));
			array_push($note64_array, $note64_total);
			$note_64_final = array(
				'report_date' =>  $report_date,
				'data'        => json_encode($note64_array),
				'note_no'     => 64
			);
			// save into db 
			$this->Production_Mushak91_model->saveNote($note_64_final);   
	
			/// insert note 64
			$part_9_array_64 = array(
					'note64' => array(
						'amount'   => $note64 
					)
			);
	
	
			$part_9_array = array_merge($part_9_array_58,$part_9_array_59,$part_9_array_60,$part_9_array_61,$part_9_array_62,$part_9_array_63,$part_9_array_64);
		
			// var_dump($part_9_array);
			// die();
			$account_code_payment = json_encode($part_9_array);
			$part_9_data = array(
				'part_no' => 9,
				'report_date' =>  $report_date,
				'data' => $account_code_payment
			);
			$this->Production_Mushak91_model->savePart($part_9_data);
	
	
	
	
	
	
	
	
		///////////////////////////part 10//////////////////////////////////
		///////////////////////////note 65//////////////////////////////////
		$note65=$note58-$note50;
		$part_10_array_65 = array(
			'note65'  => array(
						'amount'=> $note65
					)
			);
	
	
	
	
	
	
		///////////////////////////note 66//////////////////////////////////
		$note66=$note59-$note51;
		$part_10_array_66 = array(
			'note66'  => array(
						'amount'=> $note66
					)
			);
	
			$part_10_array = array_merge($part_10_array_65,$part_10_array_66);
		
			// var_dump($part_10_array);
			// die();
			$closing_balance = json_encode($part_10_array);
			$part_10_data = array(
				'part_no' => 10,
				'report_date' =>  $report_date,
				'data' => $closing_balance
			);
			$this->Production_Mushak91_model->savePart($part_10_data);
	
	
	
	
	
	
		///////////////////////////part 11//////////////////////////////////
		///////////////////////////note 67//////////////////////////////////
			$requestrefundVat=$this->Production_Mushak91_model->requestrefundVat($value);
			$note67=0;
			foreach($requestrefundVat as $row42){
				$note67 += $row42->pay_amount;     
			}
			/// insert note 67
			$part_11_array_67 = array(
					'note67' => array(
						'amount'   => $note67
					)
			); 
	
	
	
	
	
	
		///////////////////////////note 68//////////////////////////////////
	
			$requestrefundSd=$this->Production_Mushak91_model->requestrefundSd($value);
			$note68=0;
			foreach($requestrefundSd as $row42){
				$note68 += $row42->pay_amount;     
			}
			/// insert note 68
			$part_11_array_68 = array(
					'note68' => array(
						'amount'   => $note68
					)
			); 
	
	
	
		$part_11_array = array_merge($part_11_array_67,$part_11_array_68);
		
		// var_dump($part_11_array);
		// die();
		$remaining_balance = json_encode($part_11_array);
		$part_11_data = array(
			'part_no' => 11,
			'report_date' => $report_date,
			'data' => $remaining_balance
		);
		$this->Production_Mushak91_model->savePart($part_11_data);
	
		///// PART 12//////
		$company_arr2 = array(
			'name' => $company->submission_persion,
			'designation' => $company->designation_persion,
			'mobile' => $company->designation_phone,
			'national_id' => $company->lawyer_nid,
			'email' => $company->designation_email
		);
		$company_declaration_person = json_encode($company_arr2);
		$part_12_data = array(
			'part_no' => 12,
			'report_date' =>  $report_date,
			'data' => $company_declaration_person
		);
		//     var_dump($part_12_data);
		//  die();
		$this->Production_Mushak91_model->savePart($part_12_data);
	
			//redirect('report/musok91view?date='.$data['date']);
			redirect('ProductionReport/GenerateMushak/musok91');
			
	}

	
	
		public function musok91view(){
	
			$data['date']=trim($this->input->get('date'));
			$date = trim($this->input->get('date'));
			$date_array = explode("-", $date);
			$final_date = $date_array['1']."-".$date_array['0'];

			$data['company_json'] = $this->Production_Mushak91_model->getPart($final_date,1);
			$data['sales_json'] = $this->Production_Mushak91_model->getPart($final_date,3);
			$data['purchase_json'] = $this->Production_Mushak91_model->getPart($final_date,4);
			$data['increase_json'] = $this->Production_Mushak91_model->getPart($final_date,5);
			$data['decrease_json'] = $this->Production_Mushak91_model->getPart($final_date,6);
			$data['nettax_json'] = $this->Production_Mushak91_model->getPart($final_date,7);
			$data['adjustmentold_json'] = $this->Production_Mushak91_model->getPart($final_date,8);
			$data['accountpay_json'] = $this->Production_Mushak91_model->getPart($final_date,9);
			$data['closing_json'] = $this->Production_Mushak91_model->getPart($final_date,10);
			$data['refund_json'] = $this->Production_Mushak91_model->getPart($final_date,11);
			$data['declaration_json'] = $this->Production_Mushak91_model->getPart($final_date,12);
	
			$this->load->view('reports/production/mushak/save91view', $data);
		}
	

		public function viewnote(){
	
			$newdate=trim($this->input->get('month'));
			$date = date("m-Y", strtotime($newdate));
	
			$date_array = explode("-", $date);       
			$final_date = $date_array['1']."-".$date_array['0'];
			$note_no = trim($this->input->get('note'));
	
			$rows = $this->Production_Mushak91_model->getNote($final_date, $note_no);
			// var_dump($note_no);
			// die;
			$data['row'] = json_decode($rows->data);
			
			$this->load->view('reports/production/notes/note'.$note_no, $data);
	
		}


		
		public function allNotes(){

			$data['date']				 		= $this->input->get('month');
			$date 				 				= $this->input->get('month');
			$newdate			 				=date("m-Y",strtotime($date));
			$date_array 		 				= explode("-", $newdate); 
			$data['title']                      = 'All Notes';
	
			$data['start_date']  				= $date_array['1']."-".$date_array['0']."-01";
			$data['end_date']    				= date('Y-m-t', strtotime($data['start_date']));
	
			$value['start_date'] 				= $date_array['1']."-".$date_array['0']."-01";
			$value['end_date']   				= date('Y-m-t', strtotime($value['start_date']));
	
	
			
			//part3//1
			$data['salesZeroVatDerectall']		=$this->Production_Mushak91_model->salesZeroVatDerectall($value);				
			//part3//2
			$data['salesZeroVatDerectallF']		=$this->Production_Mushak91_model->salesZeroVatDerectallF($value);
			//part3//3
			$data['get_detactAll']				=$this->Production_Mushak91_model->get_detactAll($value);
			//part3//4
			$data['get_detactAll15']			=$this->Production_Mushak91_model->get_detactAll15($value);
			//part3//5
			$data['get_detactAllmrp1']			=$this->Production_Mushak91_model->get_detactAllmrp1($value);
			//part3//6
			$data['get_detactAllFixed']			=$this->Production_Mushak91_model->get_detactAllFixed($value);
			//part3//7
			$data['get_detactAllWithoutFixed']	=$this->Production_Mushak91_model->get_detactAllWithoutFixed($value);
			//part3//8
			$data['retail_wholesale_trade']		=$this->Production_Mushak91_model->retail_wholesale_trade($value);
			
		 ////////////////////////////////////////part 4 start/////////////////////////////////
	
		//part 4//10 
		$data['purchaseZeroVatDerectallF']    =$this->Production_Mushak91_model->purchaseZeroVatDerectallF($value);
		//part 4//11
		$data['purchaseZeroVatDerectall']	  =$this->Production_Mushak91_model->purchaseZeroVatDerectall($value);
		//part 4//12
		$data['purchaseZeroVatDerectallDed']  =$this->Production_Mushak91_model->purchaseZeroVatDerectallDed($value);
		//part 4//13
		$data['purchaseZeroVatDerectallDedF'] =$this->Production_Mushak91_model->purchaseZeroVatDerectallDedF($value);
		//part 4//14
		$data['purchaseRularL']				  =$this->Production_Mushak91_model->purchaseRularL($value);
		//part 4//15
		$data['purchaseRularF']				  =$this->Production_Mushak91_model->purchaseRularF($value);
		//part 4//16
		$data['purchaseRularExIdalL']		  =$this->Production_Mushak91_model->purchaseRularExIdalL($value);
		//part 4//17
		$data['purchaseRularExIdalF']		  =$this->Production_Mushak91_model->purchaseRularExIdalF($value);
		//part 4 //18
		$data['purchaseRularfiexed']		  =$this->Production_Mushak91_model->purchaseRularfiexed($value);
		//part 4//19
		$data['trunoverAll']				  =$this->Production_Mushak91_model->trunoverAll($value);
		//part 4//20
		$data['unigisterAll']				  =$this->Production_Mushak91_model->unigisterAll($value);
		//part 4//21
		$data['nonrebatableL']				  =$this->Production_Mushak91_model->nonrebatableL($value);
		//part 4//22
		$data['nonrebatableF']				  =$this->Production_Mushak91_model->nonrebatableF($value);
		
		 ////////////////////////////////////////part 5 start/////////////////////////////////
		//part 5//note 24
		$data['totalDeductedVatSupplyAll']			=$this->Production_Mushak91_model->totalDeductedVatSupplyAll($value);
		//part 5// Note 25
		$data['notpaybank']						    =$this->Production_Mushak91_model->notpaybank($value);
		//part 5// Note 26
		$data['totalDebitVat']						=$this->Production_Mushak91_model->totalDebitVat($value);
		//part 5// Note 27
		$data['total27note']						=$this->Production_Mushak91_model->totalVatSalsenot15Table($value);
	
	 ////////////////////////////////////////part 6 start/////////////////////////////////
		//part 6// Note 29
		$data['totalDeductedVatReceiveAll']		=$this->Production_Mushak91_model->totalDeductedVatReceiveAll($value);
		//part 6//30
		$data['totalAtPurchase']					=$this->Production_Mushak91_model->totalAtPurchaseNote($value);
		//part 6//31
		$data['totalCreditVat']					=$this->Production_Mushak91_model->totalCreditVat($value);
		//part 6//32
		$data['total32note']						=$this->Production_Mushak91_model->totalVatNonRebatePurchase($value);
		//NOT Recognize
		$data['totalVatNonRebateTable']			    = $this->Production_Mushak91_model->totalVatNonRebateTable($value);
		//part 6//40
		$data['totalPurchaseSalesSd']				=$this->Production_Mushak91_model->totalPurchaseSalesSd($value);
		
	
	
	 ////////////////////////////////////////part 7 start/////////////////////////////////
		//part 7 // Note 38
		$data['totalDebitSd']						=$this->Production_Mushak91_model->totalDebitSd($value);
		//part 7 // Note 39
		$data['totalCreditSd']						=$this->Production_Mushak91_model->totalCreditSd($value);
		//part 7 // Note 40
		$data['note_32_sales_item']                 = $this->Production_Mushak91_model->getNote32Sales($value);
		//part 7 // Note 41
		$data['vatinterest']						=$this->Production_Mushak91_model->vatinterest($value);
		//part 7 // Note 42
		$data['sdinterest']						    =$this->Production_Mushak91_model->sdinterest($value);
		//part 7 // Note 43
		$data['nonsubmissionPenalty']				=$this->Production_Mushak91_model->nonsubmissionPenalty($value);
		//part 7 // Note 44
		$data['otherPenalty']						=$this->Production_Mushak91_model->otherPenalty($value);
		//part 7 // Note 45
		$data['paybleExise']						=$this->Production_Mushak91_model->paybleExise($value);
		//part 7 // Note 46
		$data['paybleDevelopment']					=$this->Production_Mushak91_model->paybleDevelopment($value);
		//part 7 // Note 47
		$data['paybleIct']							=$this->Production_Mushak91_model->paybleIct($value);
		//part 7 // Note 48
		$data['paybleHealth']						=$this->Production_Mushak91_model->paybleHealth($value);
		//part 7 // Note 49
		$data['paybleEnvironment']					=$this->Production_Mushak91_model->paybleEnvironment($value);
	
	
	
	
	   //////////////////////////////////////Not Recognize////////////////////////////////
	   $data['Lclosingvat']						   =$this->Production_Mushak91_model->Lclosingvat($value);
	   $data['Lclosingsd']						=$this->Production_Mushak91_model->Lclosingsd($value);
	
	
	
	 ////////////////////////////////////////part 8 start/////////////////////////////////
		//part 8 //Note 54
		$data['remainingVat']						=$this->Production_Mushak91_model->remainingVat($value);
		//part 8 //Note 55
		$data['remainingSd']						=$this->Production_Mushak91_model->remainingSd($value);
	
	
	
		  ////////////////////////////////////////part 9 start/////////////////////////////////
	
		//part 9 // Note 58
		$data['vatdeposite']						=$this->Production_Mushak91_model->vatdeposite($value);
		//part 9 // Note 59
		$data['sddeposite']						    =$this->Production_Mushak91_model->sddeposite($value);
		//part 9 // Note 60
		$data['exisedeposite']						=$this->Production_Mushak91_model->exisedeposite($value);
		//part 9 // Note 61
		$data['developmentdeposite']				=$this->Production_Mushak91_model->developmentdeposite($value);
		//part 9 // Note 62
		$data['ictdeposite']						=$this->Production_Mushak91_model->ictdeposite($value);
		//Part 9 //Note-63
		$data['healthdeposite']					    =$this->Production_Mushak91_model->healthdeposite($value);
		//Part 9 //Note-64
		$data['environmentaldeposite']				=$this->Production_Mushak91_model->environmentaldeposite($value);
	
	
	
	
			$defaultConfig = (new Mpdf\Config\ConfigVariables())->getDefaults();
			$fontDirs = $defaultConfig['fontDir'];
			$defaultFontConfig = (new Mpdf\Config\FontVariables())->getDefaults();
			$fontData = $defaultFontConfig['fontdata'];
			// $mpdf->use_kwt = true;
			$mpdf->shrink_tables_to_fit = 2;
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
			$html =$this->load->view('reports/production/notes/allnotes',$data, TRUE);
			$mpdf->WriteHTML($html);
			$mpdf->Output(); 
	
		}
	






		public function pdfdetails(){

			$data['date']=trim($this->input->get('month'));
			$date = trim($this->input->get('month'));
			$date_array = explode("-", $date);
			$final_date = $date_array['1']."-".$date_array['0'];

			$company = $this->Production_Mushak91_model->getPart($final_date,1);
			$data['company_json'] = $company->data;

			$company = $this->Production_Mushak91_model->getPart($final_date,3);
			$data['sales_json'] = $company->data;

			$purchase = $this->Production_Mushak91_model->getPart($final_date,4);
			$data['purchase_json'] = $purchase->data;

			$increase = $this->Production_Mushak91_model->getPart($final_date,5);
			$data['increase_json'] = $increase->data;

			$decrease = $this->Production_Mushak91_model->getPart($final_date,6);
			$data['decrease_json'] = $decrease->data;

			$nettax = $this->Production_Mushak91_model->getPart($final_date,7);
			$data['nettax_json'] = $nettax->data;

			$adjustmentold = $this->Production_Mushak91_model->getPart($final_date,8);
			$data['adjustmentold_json'] = $adjustmentold->data;

			$accountpay = $this->Production_Mushak91_model->getPart($final_date,9);
			$data['accountpay_json'] = $accountpay->data;

			$closing = $this->Production_Mushak91_model->getPart($final_date,10);
			$data['closing_json'] = $closing->data;

			$refund = $this->Production_Mushak91_model->getPart($final_date,11);
			$data['refund_json'] = $refund->data;

			$declaration = $this->Production_Mushak91_model->getPart($final_date,12);
			$data['declaration_json'] = $declaration->data;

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
			$html =$this->load->view('reports/production/mushak/pdf91',$data, TRUE);
			$mpdf->WriteHTML($html);
			$mpdf->Output(); // opens in browser
		}







}