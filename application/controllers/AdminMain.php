<?php 
 class AdminMain extends MY_Controller {

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Admin_mod"); 
	 }
	 
	 public function index() {
		$data["projects_data"]=$this->Admin_mod->getProjects(5);
		$data["admins_data"]=$this->Admin_mod->getAdmin(5);
		$this->load->view("admin/index",$data); 
	 }

	 public function message(){
	 	$this->load->model("Mess_mod");
	 	$data["messages_data"]=$this->Mess_mod->getMessage(10);
		$this->load->view("admin/messages",$data); 
	 }

	 public function delete_mul(){
	 	$this->load->model("Mess_mod");
	 	$chk = $this->input->post('chk');
	 	$back = base_url() . 'AdminMain/message';

	 	if(empty($chk) || !is_array($chk)){
	 		$msg = 'At least one checkbox Must be Selected !!!';
	 	}else{
	 		$deleted = $this->Mess_mod->deleteMessages($chk);
	 		$msg = $deleted . ' Records Was Deleted !!!';
	 	}
	 	?>
	 	<script>
	 		alert(<?php echo json_encode($msg); ?>);
	 		window.location.href = <?php echo json_encode($back); ?>;
	 	</script>
	 	<?php
	 }

 }
