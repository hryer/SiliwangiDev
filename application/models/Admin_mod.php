<?php 
	

	class Admin_mod extends CI_Model
	{
		
		function __construct()
		{
			parent::__construct();
			$this->load->database();
		}

		public function checkAdmin($username,$password){
			$row = $this->db->query("SELECT password FROM admin_tbl WHERE username = ?", array((string) $username))->row();
			if (!$row) {
				return 0;
			}
			return password_verify((string) $password, $row->password) ? 1 : 0;
		}

		public function getProjects($limit=0){
			$limit = (int) $limit;
			$sql = "SELECT * FROM projects_tbl ORDER BY id DESC";
			if($limit>0){
				$sql .= " LIMIT " . $limit;
			}
			return $this->db->query($sql)->result_array();
		}

		public function getAdmin($limit=0){
			$limit = (int) $limit;
			$sql = "SELECT id, role, name, username FROM admin_tbl ORDER BY id DESC";
			if($limit>0){
				$sql .= " LIMIT " . $limit;
			}
			return $this->db->query($sql)->result_array();
		}

		public function getCategories(){
			return $this->db->query("SELECT category, COUNT(*) AS total FROM projects_tbl GROUP BY category ORDER BY category")->result_array();
		}

		public function countMessages(){
			return (int) $this->db->count_all('message_tbl');
		}

	}
