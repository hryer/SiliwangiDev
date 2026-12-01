<?php 
	
	class Project_mod extends CI_Model{
		
		public function __construct(){
			parent::__construct();
			$this->load->database();
		}

		public function insert_project($title,$category,$author,$description,$image,$link){
			$this->db->insert('projects_tbl', array(
				'title' => (string) $title,
				'category' => (string) $category,
				'author' => (string) $author,
				'description' => (string) $description,
				'image' => (string) $image,
				'link' => (string) $link,
			));
		}

		public function getProjects($limit=0){
			$limit = (int) $limit;
			$sql = "SELECT * FROM projects_tbl ORDER BY id DESC";
			if($limit>0){
				$sql .= " LIMIT " . $limit;
			}
			return $this->db->query($sql)->result_array();
		}

		public function getProjectDetail($id){
			return $this->db->query("SELECT * FROM projects_tbl WHERE id = ?", array((int) $id))->row();
		}

		public function getTotalProjects(){
			return (int) $this->db->count_all('projects_tbl');
		}

		public function getGambarProject($id=0){
			$row = $this->getProjectDetail($id);
			return $row ? $row->image : "";
		}

		public function deleteProject($id){
			$this->db->where('id', (int) $id)->delete('projects_tbl');
		}

		public function editProject($title,$category,$author,$description,$gambar,$link,$id){
			$this->db->where('id', (int) $id)->update('projects_tbl', array(
				'title' => (string) $title,
				'category' => (string) $category,
				'author' => (string) $author,
				'description' => (string) $description,
				'image' => (string) $gambar,
				'link' => (string) $link,
			));
		}
	}
