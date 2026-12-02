<form action="<?php echo base_url('AdminProject/editProjectSubmit'); ?>" method="post" enctype="multipart/form-data">
	<?php echo csrf_field(); ?>
	<?php if (empty($data_project)): ?>
	<div class="card empty"><span class="empty__icon"><?php echo icon('layers'); ?></span><h2>Nothing to edit</h2><p>The selected projects no longer exist.</p><a class="btn" href="<?php echo base_url('AdminProject'); ?>">Back to projects</a></div>
	<?php else: ?>
	<p class="muted edit-intro">Editing <?php echo count($data_project); ?> projects. All of them are saved together.</p>
	<?php foreach ($data_project as $i => $rows): ?>
	<fieldset class="card form-card edit-item">
		<legend class="sr-only">Project <?php echo $i + 1; ?>: <?php echo html_escape($rows->title); ?></legend>
		<div class="card__header"><h2 class="card__title edit-item__title"><span class="chip"><?php echo sprintf('%02d', $i + 1); ?></span><?php echo html_escape($rows->title); ?></h2></div>
		<input type="hidden" name="id[]" value="<?php echo (int) $rows->id; ?>">
		<div class="card__body">
			<?php $this->load->view('admin/_project_fields', array('p' => (array) $rows, 'multi' => TRUE, 'key' => (int) $rows->id, 'image_required' => FALSE)); ?>
		</div>
	</fieldset>
	<?php endforeach; ?>
	<div class="card form-actions mt-6">
		<a class="btn btn--ghost" href="<?php echo base_url('AdminProject'); ?>">Cancel</a>
		<button type="submit" class="btn btn--primary"><?php echo icon('check'); ?> Save all</button>
	</div>
	<?php endif; ?>
</form>
