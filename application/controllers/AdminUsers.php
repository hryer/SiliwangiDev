<?php 
 class AdminUsers extends MY_Controller {

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Admin_mod"); 
	 }

	 public function index() {
		$data["admins_data"]=$this->Admin_mod->getAdmin(0);
		$this->render_admin("admin/users", $data, "users");
	 }
 }
