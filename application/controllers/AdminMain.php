<?php 
 class AdminMain extends MY_Controller {

	 const PER_PAGE = 10;

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Admin_mod"); 
	 }
	 
	 public function index() {
		$this->load->model("Mess_mod");
		$data["projects_data"]=$this->Admin_mod->getProjects(5);
		$data["admins_data"]=$this->Admin_mod->getAdmin(5);
		$data["messages_data"]=$this->Mess_mod->getMessage(4);
		$this->render_admin("admin/index", $data, "dashboard");
	 }

	 public function message(){
	 	$this->load->model("Mess_mod");
	 	$total = $this->Mess_mod->countMessages();
	 	$data["pages"] = max(1, (int) ceil($total / self::PER_PAGE));
	 	$data["page"] = page_number($data["pages"]);
	 	$data["total"] = $total;
	 	$data["per_page"] = self::PER_PAGE;
	 	$data["messages_data"]=$this->Mess_mod->getMessage(self::PER_PAGE, ($data["page"] - 1) * self::PER_PAGE);
		$this->render_admin("admin/messages", $data, "messages");
	 }

	 public function delete_mul(){
	 	$this->load->model("Mess_mod");
	 	$chk = $this->input->post('chk');

	 	if(empty($chk) || !is_array($chk)){
	 		$this->session->set_flashdata('error', 'Select at least one message to delete.');
	 	}else{
	 		$deleted = $this->Mess_mod->deleteMessages($chk);
	 		$this->session->set_flashdata('notice', $deleted === 1 ? '1 message deleted.' : $deleted . ' messages deleted.');
	 	}
	 	redirect(base_url() . 'AdminMain/message');
	 }

 }
