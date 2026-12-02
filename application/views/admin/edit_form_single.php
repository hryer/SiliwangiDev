<form class="card form-card" action="<?php echo base_url('AdminProject/editProjectSingleSubmit'); ?>" method="post" enctype="multipart/form-data">
	<?php echo csrf_field(); ?>
	<input type="hidden" name="id" value="<?php echo (int) $data_project->id; ?>">
	<div class="card__body">
		<?php $this->load->view('admin/_project_fields', array('p' => (array) $data_project, 'multi' => FALSE, 'key' => (int) $data_project->id, 'image_required' => FALSE)); ?>
	</div>
	<div class="form-actions">
		<a class="btn btn--ghost" href="<?php echo base_url('AdminProject'); ?>">Cancel</a>
		<button type="submit" class="btn btn--primary"><?php echo icon('check'); ?> Save changes</button>
	</div>
</form>
