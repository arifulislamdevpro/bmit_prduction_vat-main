<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Log_model extends CI_Model {

    public function tableInsert($tbl_name, $logItem){
            $this->db->insert($tbl_name, $logItem);
            return TRUE;
        }
        var $table ='users AS u, log AS l';
        var $select = array(null,'u.user_name','l.msg','l.log_date'); //specify the columns you want to fetch from table
        var $column_order = array('l.id','u.user_name','l.msg','l.log_date'); //set column field database for datatable orderable
        var $column_search = array('u.id','u.user_name','l.msg','l.log_date'); //set column field database for datatable searchable
        var $zoin = array('l.user_id=u.id');
        var $order = array('log_date' => 'desc'); // default order
    
        public function get_datatables($date1,$date2,$user_id)
        {
            $this->_get_datatables_query($date1,$date2,$user_id);
        
            if($_POST['length'] != -1)
                $this->db->limit($_POST['length'], $_POST['start']);
            
            $query = $this->db->get();
            
            return $query->result();
        }

        public function count_filtered($date1,$date2,$user_id)
        {
            $this->_get_datatables_query($date1,$date2,$user_id);
        
            $query = $this->db->get();
        
            return $query->num_rows();
        }

        public function count_all()
        {
            $this->db->from($this->table);            
            return $this->db->count_all_results();
        }

    private function _get_datatables_query($date1,$date2,$user_id) 
    {
        
        if($date1!='' && $date2!='' && $user_id != 'all_s') // To process our custom input parameter || $usr!= NULL
        {
            $this->db        
            ->select($this->select)
            ->from($this->table)            
            ->where( 'l.user_id=u.id')
            ->where( 'u.id', $user_id)             
            ->where("log_date BETWEEN " . "'" .$date1. "'" . " AND " . "'" . $date2 . "'");
        }
        else
        {
            $this->db        
            ->select($this->select)
            ->from($this->table)            
            ->where( 'l.user_id=u.id')           
            ->where("log_date BETWEEN " . "'" .$date1. "'" . " AND " . "'" . $date2 . "'");
        }

        $i = 0;
        foreach ($this->column_search as $item) // loop column
        {
            if($_POST['search']['value']) // if datatable send POST for search
            {
                if($i===0) // first loop
                {
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                }
                else
                {
                    $this->db->or_like($item, $_POST['search']['value']);
                }

                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }

        if(isset($_POST['order'])) // here order processing
        {
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        }
        elseif (isset($this->order)) // default order processing
        {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_list_users()
    {
        $sql="SELECT u.id,u.user_name FROM users as u";
        $query = $this->db->query($sql);
        return $query->result();
 
        // $users = array();
        // foreach ($result as $row) 
        // {
        //     $users[] = $row->user_name;
        //     $users[] = $row->id;            
            
        // }
        // return $users;
    }
    
    

    
}
    