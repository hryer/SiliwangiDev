<?php 
 class AdminCategories extends MY_Controller {

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Admin_mod"); 
	 }

	 public function index() {
		$data["categories_data"]=$this->Admin_mod->getCategories();
		$this->render_admin("admin/catagories", $data, "categories");
	 }
 }
