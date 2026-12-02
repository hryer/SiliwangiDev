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

		/** Numbers shown in the CMS sidebar and on the dashboard. */
		public function navCounts(){
			return array(
				'messages' => (int) $this->db->count_all('message_tbl'),
				'projects' => (int) $this->db->count_all('projects_tbl'),
				'categories' => (int) $this->db->query("SELECT COUNT(DISTINCT category) AS n FROM projects_tbl")->row()->n,
				'users' => (int) $this->db->count_all('admin_tbl'),
			);
		}

		public function getAdminByUsername($username){
			return $this->db->query("SELECT id, role, name, username FROM admin_tbl WHERE username = ?", array((string) $username))->row();
		}

	}
