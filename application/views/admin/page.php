<?php
/** Wrapper for the project forms ($content_page = add_form | edit_form | edit_form_single). */
$titles = array('add_form' => 'New project', 'edit_form' => 'Edit projects', 'edit_form_single' => 'Edit project');
$title = isset($titles[$content_page]) ? $titles[$content_page] : 'Projects';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => $title,
	'crumbs' => array('Dashboard' => base_url('AdminMain'), 'Projects' => base_url('AdminProject'), $title => NULL),
));
if ($this->session->flashdata('upload_error')): ?>
<div class="alert alert--danger cms-flash" role="alert"><?php echo icon('alert'); ?><div><strong>The project was not saved.</strong><?php echo html_escape($this->session->flashdata('upload_error')); ?></div></div>
<?php endif;
$this->load->view('admin/'.$content_page);
$this->load->view('admin/_bottom');
