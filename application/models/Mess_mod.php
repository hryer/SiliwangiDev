<?php 
	
	class Mess_mod extends CI_Model{

		public function __construct(){
			parent::__construct();
			$this->load->database();
		}

		public function getMessage($limit=0){
			$limit = (int) $limit;
			$sql = "SELECT * FROM message_tbl ORDER BY id DESC";
			if($limit>0){
				$sql .= " LIMIT " . $limit;
			}
			return $this->db->query($sql)->result_array();
		}

		function insert_message($data,$table){
        	$this->db->insert($table,$data);
    	}

		public function deleteMessages(array $ids){
			$ids = array_values(array_filter(array_map('intval', $ids)));
			if (empty($ids)) {
				return 0;
			}
			$this->db->where_in('id', $ids)->delete('message_tbl');
			return $this->db->affected_rows();
		}

	}
