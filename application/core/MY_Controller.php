<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

	/** Redirect to the admin login page unless an admin is logged in. */
	protected function require_admin()
	{
		if ( ! $this->session->has_userdata('username'))
		{
			redirect(base_url() . 'AdminLogin');
		}
	}

	/**
	 * Render a CMS page inside the admin layout.
	 * Adds the sidebar counts, the active nav item and the signed-in user.
	 */
	protected function render_admin($view, array $data, $active)
	{
		$this->load->model('Admin_mod');
		$data['active'] = $active;
		$data['nav_counts'] = $this->Admin_mod->navCounts();
		$data['current_user'] = $this->Admin_mod->getAdminByUsername((string) $this->session->userdata('username'));
		$this->load->view($view, $data);
	}

	/** Upload settings for project images: images only, random file names. */
	protected function load_image_upload()
	{
		$this->load->library('upload', array(
			'upload_path'      => './images/projects/',
			'allowed_types'    => 'gif|jpg|jpeg|png',
			'max_size'         => 3072,
			'encrypt_name'     => TRUE,
			'file_ext_tolower' => TRUE,
			'detect_mime'      => TRUE,
		));
	}

	/** Delete a project image by its stored file name (never leaves the folder). */
	protected function delete_project_image($name)
	{
		$name = basename((string) $name);
		if ($name === '' OR $name[0] === '.')
		{
			return;
		}
		$path = FCPATH.'images/projects/'.$name;
		if (is_file($path))
		{
			@unlink($path);
		}
	}
}
