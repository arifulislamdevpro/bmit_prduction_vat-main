<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Settings_model extends CI_Model
{
		
  	public function __construct(){
        parent:: __construct();
    }



 public function getData()
  {
    return $this->db->get('company_settings')->result();
  }

  public function getCountry()
  {
      return $this->db->get('countries')->result();
  }
  
  public function getCurrency()
  {
    return $this->db->get('currency')->result();
  }

  public function add($data)
  {
        
    $updata = $this->db->get('company_settings')->result();
    // print_r($this->db->last_query());
    //           exit;
    if($updata != null)
    {
        return $this->db->update('company_settings',$data);
        
    }
    else
    {
        return $this->db->insert('company_settings',$data); 
        // print_r($this->db->last_query());
        //   exit;
    }
  }

  function getSymbol()
    { 
      $this->db->select('c.symbol');
      $this->db->from('company_settings cs');
      $this->db->join('currency c','c.id = cs.default_currency');
      $query = $this->db->get();
      return $query->row();
    } 



  }