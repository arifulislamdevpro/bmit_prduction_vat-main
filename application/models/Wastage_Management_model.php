<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Wastage_Management_model extends CI_Model {
  public function __construct()
	{
		parent::__construct();
		
	}
	

    public function getStockLastRow($item_id){
        $sql = "SELECT * FROM wastage_management WHERE item_id = '$item_id' ORDER BY id DESC LIMIT 1";
        $query = $this->db->query($sql);
        return $query->row();
    }

	public function getAllItemWhichHaveWst(){
		// do something
		$sql ="SELECT i.id ,i.item_name FROM items AS i, wastage_management AS wm 
        WHERE i.id = wm.item_id
        GROUP BY i.id";
		$query = $this->db->query($sql);
        return $query->result();
	}

		var $table ='items AS i, wastage_management AS w';
        var $select = array(null,'i.item_name','w.wst_qty','w.total_wst_qty','w.total_wst_amt','w.current_wastage_stock','w.prev_wastage_stock','w.production_date','w.created_at'); 
        var $column_order = array('w.id','i.item_name','w.wst_qty','w.total_wst_qty','w.total_wst_amt','w.production_date','w.created_at'); 
        var $column_search = array('i.id','i.item_name','w.production_date','w.created_at'); 
        var $zoin = array('w.item_id=i.id');
        var $order = array('production_date' => 'desc'); // default order

	
		public function get_datatables($date1,$date2,$item_id){
			$this->_get_datatables_query($date1,$date2,$item_id);        
            if($_POST['length'] != -1)
                $this->db->limit($_POST['length'], $_POST['start']);            
            	$query = $this->db->get();            
            	return $query->result();
        }

        public function count_filtered($date1,$date2,$item_id){
			$this->_get_datatables_query($date1,$date2,$item_id);        
            $query = $this->db->get();        
            return $query->num_rows();
        }

        public function count_all(){
            $this->db->from($this->table);            
            return $this->db->count_all_results();
        }

    private function _get_datatables_query($date1,$date2,$item_id){ 
		// To process our custom input parameter || $usr!= NULL       
        if($date1!='' && $date2!='' && $item_id != 'all_i'){
            $this->db        
            ->select($this->select)
            ->from($this->table)            
            ->where( 'w.item_id=i.id')
            ->where( 'i.id', $item_id)             
            ->where("production_date BETWEEN " . "'" .$date1. "'" . " AND " . "'" . $date2 . "'");
        }
        else{
            $this->db        
            ->select($this->select)
            ->from($this->table)            
            ->where( 'w.item_id=i.id')           
            ->where("production_date BETWEEN " . "'" .$date1. "'" . " AND " . "'" . $date2 . "'");
        }
        $i = 0;
        foreach ($this->column_search as $item){
			// loop column
            if($_POST['search']['value']){
				// if datatable send POST for search
                if($i===0){
					// first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else{
                    $this->db->or_like($item, $_POST['search']['value']);
                }
				//last loop
            	if(count($this->column_search) - 1 == $i)
					//close bracket
                    $this->db->group_end(); 
            }
            $i++;
        }
        if(isset($_POST['order'])){
			// here order processing 
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }
        elseif (isset($this->order)){
			// default order processing  
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_list_users(){
        $sql="SELECT i.id,i.item_id FROM users as u";
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function addStockItem($data){

        //   $info=$this->db->insert_batch('inventory_stock',$data);
        //   print_r($this->db->last_query());
        //   exit;

       $insert=$this->db->insert_batch('wastage_management', $data);
        return $insert; 
    }
}