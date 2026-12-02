<?php
 class AdminProject extends MY_Controller {

	 const PER_PAGE = 10;

	 public function __construct() {
		parent::__construct();
		$this->require_admin();
		$this->load->model("Project_mod");
		$this->load_image_upload();
	 }

	 public function index() {
		$total = $this->Project_mod->getTotalProjects();
		$data["pages"] = max(1, (int) ceil($total / self::PER_PAGE));
		$data["page"] = page_number($data["pages"]);
		$data["total"] = $total;
		$data["per_page"] = self::PER_PAGE;
		$data["projects_data"]=$this->Project_mod->getProjects(self::PER_PAGE, ($data["page"] - 1) * self::PER_PAGE);
		$this->render_admin("admin/pages", $data, "projects");
	 }

	 public function addProject() {
		$data["content_page"]="add_form";
		$data["old"] = (array) $this->session->flashdata('old');
		$this->render_admin("admin/page", $data, "projects");
	 }

	 public function addProjectSubmit(){
	 	$old = array(
	 		'title' => (string) $this->input->post("title"),
	 		'category' => (string) $this->input->post("category"),
	 		'author' => (string) $this->input->post("author"),
	 		'description' => (string) $this->input->post("description"),
	 		'link' => (string) $this->input->post("link"),
	 	);

	 	$error = '';
	 	if(trim($old['title']) === ''){
	 		$error = 'Please enter a project title.';
	 	}elseif(!$this->upload->do_upload("gambar")){
	 		$error = trim(strip_tags($this->upload->display_errors('', ' ')));
	 	}
	 	if($error !== ''){
	 		$this->session->set_flashdata('upload_error', $error);
	 		$this->session->set_flashdata('old', $old);
	 		redirect(base_url() . "AdminProject/addProject");
	 	}

	 	$gambar=$this->upload->data('file_name');
	 	$this->Project_mod->insert_project(trim($old['title']),$old['category'],$old['author'],trim($old['description']),$gambar,trim($old['link']));

	 	$this->session->set_flashdata('notice', 'Project "' . trim($old['title']) . '" added.');
	 	redirect(base_url() . "AdminProject");
	 }

	 public function editProject() {
	 	$chk = $this->input->post('chk');
	 	if(empty($chk) || !is_array($chk)){
	 		$this->session->set_flashdata('error', 'Select at least one project to edit.');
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
	 	$this->render_admin("admin/page", $data, "projects");
	 }

	 public function editProjectSingle($id=0){
	 	$row = ((int) $id > 0) ? $this->Project_mod->getProjectDetail((int) $id) : NULL;
	 	if($row){
	 		$data["content_page"]="edit_form_single";
	 		$data["data_project"]=$row;
	 		$this->render_admin("admin/page", $data, "projects");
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
	 	if(!empty($_FILES['gambar']['name'])){
	 		if($this->upload->do_upload("gambar")){
	 			$gambar=$this->upload->data('file_name');
	 			$this->delete_project_image($row->image);
	 		}else{
	 			// Previously a rejected file was silently ignored; tell the editor instead.
	 			$this->session->set_flashdata('upload_error', trim(strip_tags($this->upload->display_errors('', ' '))) . ' Nothing was saved.');
	 			redirect(base_url() . "AdminProject/editProjectSingle/" . $id);
	 		}
	 	}

	 	$title = trim((string) $this->input->post("title"));
	 	$this->Project_mod->editProject(
	 		$title !== '' ? $title : $row->title,
	 		(string) $this->input->post("category"),
	 		(string) $this->input->post("author"),
	 		trim((string) $this->input->post("description")),
	 		$gambar,
	 		trim((string) $this->input->post("link")),
	 		$id
	 	);

	 	$this->session->set_flashdata('notice', 'Project "' . ($title !== '' ? $title : $row->title) . '" saved.');
	 	redirect(base_url() . "AdminProject");
	 }

	 public function delete_mul(){
	 	$chk = $this->input->post('chk');

	 	if(empty($chk) || !is_array($chk)){
	 		$this->session->set_flashdata('error', 'Select at least one project to delete.');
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
	 		$this->session->set_flashdata('notice', $count === 1 ? '1 project deleted.' : $count . ' projects deleted.');
	 	}
	 	redirect(base_url() . 'AdminProject');
	 }

	 public function editProjectSubmit(){
	 	$ids = (array) $this->input->post('id');
	 	$title = (array) $this->input->post("title");
	 	$category = (array) $this->input->post("category");
	 	$author = (array) $this->input->post("author");
	 	$description = (array) $this->input->post("description");
	 	$link = (array) $this->input->post("link");
	 	$files = isset($_FILES['gambar']['name']) && is_array($_FILES['gambar']['name']) ? $_FILES['gambar'] : NULL;
	 	$saved = 0;
	 	$errors = array();

	 	foreach(array_values($ids) as $i => $id){
	 		$row = $this->Project_mod->getProjectDetail((int) $id);
	 		if(!$row){
	 			continue;
	 		}
	 		$gambar = $row->image;

	 		// CI's uploader handles one field at a time: expose file $i as its own field.
	 		if($files && !empty($files['name'][$i])){
	 			$_FILES['gambar_' . $i] = array(
	 				'name' => $files['name'][$i],
	 				'type' => $files['type'][$i],
	 				'tmp_name' => $files['tmp_name'][$i],
	 				'error' => $files['error'][$i],
	 				'size' => $files['size'][$i],
	 			);
	 			$this->upload->error_msg = array();
	 			if($this->upload->do_upload('gambar_' . $i)){
	 				$gambar = $this->upload->data('file_name');
	 				$this->delete_project_image($row->image);
	 			}else{
	 				$errors[] = '"' . $row->title . '": ' . trim(strip_tags($this->upload->display_errors('', ' '))) . ' The old image was kept.';
	 			}
	 		}

	 		$t = isset($title[$i]) ? trim($title[$i]) : '';
	 		$this->Project_mod->editProject(
	 			$t !== '' ? $t : $row->title,
	 			isset($category[$i]) ? $category[$i] : $row->category,
	 			isset($author[$i]) ? $author[$i] : $row->author,
	 			isset($description[$i]) ? trim($description[$i]) : $row->description,
	 			$gambar,
	 			isset($link[$i]) ? trim($link[$i]) : $row->link,
	 			$row->id
	 		);
	 		$saved++;
	 	}

	 	$this->session->set_flashdata('notice', $saved === 1 ? '1 project saved.' : $saved . ' projects saved.');
	 	if($errors){
	 		$this->session->set_flashdata('error', implode(' ', $errors));
	 	}
	 	redirect(base_url() . "AdminProject");
	 }

 }
