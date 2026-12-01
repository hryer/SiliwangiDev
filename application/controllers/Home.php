<?php 

class Home extends CI_Controller{

	public function __construct(){
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Mess_mod');
		$this->load->model('Project_mod');
	}
		
	public function index(){
		redirect(base_url());
	}

	public function submitForm(){
		$this->form_validation->set_rules('fname', 'Fullname', 'required|max_length[100]',array('required'=>'Please Fill Your name'));
	 	$this->form_validation->set_rules('femail', 'Email', 'required|valid_email|max_length[100]',array('required'=>'Please Fill Email'));
	 	$this->form_validation->set_rules('fphone', 'Phone', 'required|max_length[20]',array('required'=>'Please Fill Phone'));
	 	$this->form_validation->set_rules('fmessage', 'Message', 'trim|required|max_length[2000]',array('required'=>'Please Fill Message'));

	 	if($this->form_validation->run()==false){
	 		$this->load->view("fail");
	 	}else{

	 		$data = array(
	 			'name' => $this->input->post('fname'),
	 			'email' => $this->input->post('femail'),
	 			'phone' => $this->input->post('fphone'),
	 			'description' => $this->input->post('fmessage'),
	 		);

            $this->Mess_mod->insert_message($data,'message_tbl');

	 		$this->load->view("thanks");
	 	}

	}
	

}
