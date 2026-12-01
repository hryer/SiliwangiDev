<?php 
 class AdminProject extends MY_Controller {

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Project_mod"); 
		$this->load_image_upload();
	 }
	 
	 public function index() {
		$data["projects_data"]=$this->Project_mod->getProjects(0);
		$this->load->view("admin/pages",$data); 
	 }
	 
	 public function addProject() {
		$data["content_page"]="add_form";
		$this->load->view("admin/page",$data); 
	 }

	 public function addProjectSubmit(){
	 	$title = (string) $this->input->post("title");
	 	$category = (string) $this->input->post("category");
	 	$author = (string) $this->input->post("author");
	 	$description = (string) $this->input->post("description");
	 	$link = (string) $this->input->post("link");

	 	if(!$this->upload->do_upload("gambar")){
	 		$this->session->set_flashdata('upload_error', strip_tags($this->upload->display_errors('', ' ')));
	 		redirect(base_url() . "AdminProject/addProject");
	 	}

	 	$gambar=$this->upload->data('file_name'); 
	 	$this->Project_mod->insert_project($title,$category,$author,$description,$gambar,$link);

	 	redirect(base_url() . "AdminProject");
	 }
	 
	 public function editProject() {
	 	$chk = $this->input->post('chk');
	 	if(empty($chk) || !is_array($chk)){
	 		redirect(base_url() . "AdminProject");
	 	}

	 	$data["content_page"]="edit_form";
	 	$data["data_project"]=array();
	 	foreach($chk as $id){
	 		$row=$this->Project_mod->getProjectDetail((int) $id);
	 		if($row){
	 			$data["data_project"][]=$row;
	 		}
	 	}
	 	$this->load->view("admin/page",$data); 
	 }

	 public function editProjectSingle($id=0){
	 	$row = ((int) $id > 0) ? $this->Project_mod->getProjectDetail((int) $id) : NULL;
	 	if($row){
	 		$data["content_page"]="edit_form_single";
	 		$data["data_project"]=$row;
	 		$this->load->view("admin/page",$data);
	 	}else{
	 		show_404();
	 	}
	 }

	 public function editProjectSingleSubmit(){
	 	$id = (int) $this->input->post('id');
	 	$row = $this->Project_mod->getProjectDetail($id);
	 	if(!$row){
	 		redirect(base_url() . "AdminProject");
	 	}

	 	$gambar = $row->image;
	 	if(!empty($_FILES['gambar']['name']) && $this->upload->do_upload("gambar")){
	 		$gambar=$this->upload->data('file_name');
	 		$this->delete_project_image($row->image);
	 	}

	 	$this->Project_mod->editProject(
	 		(string) $this->input->post("title"),
	 		(string) $this->input->post("category"),
	 		(string) $this->input->post("author"),
	 		trim((string) $this->input->post("description")),
	 		$gambar,
	 		trim((string) $this->input->post("link")),
	 		$id
	 	);

	 	redirect(base_url() . "AdminProject");
	 }

	 public function delete_mul(){
	 	$chk = $this->input->post('chk');
	 	$back = base_url() . 'AdminProject';

	 	if(empty($chk) || !is_array($chk)){
	 		$msg = 'At least one checkbox Must be Selected !!!';
	 	}else{
	 		$count = 0;
	 		foreach($chk as $id){
	 			$row = $this->Project_mod->getProjectDetail((int) $id);
	 			if($row){
	 				$this->delete_project_image($row->image);
	 				$this->Project_mod->deleteProject($row->id);
	 				$count++;
	 			}
	 		}
	 		$msg = $count . ' Records Was Deleted !!!';
	 	}
	 	?>
	 	<script>
	 		alert(<?php echo json_encode($msg); ?>);
	 		window.location.href = <?php echo json_encode($back); ?>;
	 	</script>
	 	<?php
	 }

	 public function editProjectSubmit(){
	 	$ids = (array) $this->input->post('id');
	 	$title = (array) $this->input->post("title");
	 	$category = (array) $this->input->post("category");
	 	$author = (array) $this->input->post("author");
	 	$description = (array) $this->input->post("description");
	 	$link = (array) $this->input->post("link");
	 	$files = isset($_FILES['gambar']['name']) && is_array($_FILES['gambar']['name']) ? $_FILES['gambar'] : NULL;

	 	foreach(array_values($ids) as $i => $id){
	 		$row = $this->Project_mod->getProjectDetail((int) $id);
	 		if(!$row){
	 			continue;
	 		}
	 		$gambar = $row->image;

	 		// CI's uploader handles one field at a time: expose file $i as its own field.
	 		if($files && !empty($files['name'][$i]) && $files['error'][$i] === UPLOAD_ERR_OK){
	 			$_FILES['gambar_' . $i] = array(
	 				'name' => $files['name'][$i],
	 				'type' => $files['type'][$i],
	 				'tmp_name' => $files['tmp_name'][$i],
	 				'error' => $files['error'][$i],
	 				'size' => $files['size'][$i],
	 			);
	 			if($this->upload->do_upload('gambar_' . $i)){
	 				$gambar = $this->upload->data('file_name');
	 				$this->delete_project_image($row->image);
	 			}
	 		}

	 		$this->Project_mod->editProject(
	 			isset($title[$i]) ? $title[$i] : $row->title,
	 			isset($category[$i]) ? $category[$i] : $row->category,
	 			isset($author[$i]) ? $author[$i] : $row->author,
	 			isset($description[$i]) ? trim($description[$i]) : $row->description,
	 			$gambar,
	 			isset($link[$i]) ? trim($link[$i]) : $row->link,
	 			$row->id
	 		);
	 	}

	 	redirect(base_url() . "AdminProject");
	 }

 }
