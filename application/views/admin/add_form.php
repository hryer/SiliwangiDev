<?php
$p = array_merge(array('title' => '', 'category' => 'Web Design', 'author' => '', 'description' => '', 'link' => ''), array_map('strval', (array) $old));
$p['image'] = '';
?>
<form class="card form-card" action="<?php echo base_url('AdminProject/addProjectSubmit'); ?>" method="post" enctype="multipart/form-data">
	<?php echo csrf_field(); ?>
	<div class="card__body">
		<?php $this->load->view('admin/_project_fields', array('p' => $p, 'multi' => FALSE, 'key' => 'new', 'image_required' => TRUE)); ?>
	</div>
	<div class="form-actions">
		<a class="btn btn--ghost" href="<?php echo base_url('AdminProject'); ?>">Cancel</a>
		<button type="submit" class="btn btn--primary"><?php echo icon('plus'); ?> Add project</button>
	</div>
</form>
