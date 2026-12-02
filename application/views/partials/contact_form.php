<?php
/** Contact form panel (home page and the "message not sent" page). */
$err = function ($f) { return trim(strip_tags(form_error($f))); };
$has_errors = validation_errors() !== '';
?>
<div class="contact__panel">
	<h3>Tell us about your project</h3>
	<?php if ($has_errors): ?>
	<div class="alert alert--danger" role="alert" id="contact-errors">
		<?php echo icon('alert'); ?>
		<div><strong>Your message was not sent.</strong> Please fix the highlighted fields and try again.</div>
	</div>
	<?php endif; ?>
	<form id="ContactForm" method="post" action="<?php echo base_url('home/submitForm'); ?>#contact">
		<?php echo csrf_field(); ?>
		<div class="form-grid">
			<?php foreach (array(
				'fname'  => array('Full name', 'text', 'name', 100, 'e.g. Budi Santoso'),
				'femail' => array('Email', 'email', 'email', 100, 'you@company.com'),
				'fphone' => array('Phone', 'tel', 'tel', 20, '+62 812 0000 0000'),
			) as $name => $f): $e = $err($name); ?>
			<div class="field<?php echo $name === 'fphone' ? ' span-2' : ''; ?>">
				<label class="field__label" for="<?php echo $name; ?>"><?php echo $f[0]; ?><span class="req" aria-hidden="true">*</span></label>
				<input class="input" id="<?php echo $name; ?>" name="<?php echo $name; ?>" type="<?php echo $f[1]; ?>" autocomplete="<?php echo $f[2]; ?>" maxlength="<?php echo $f[3]; ?>" placeholder="<?php echo html_escape($f[4]); ?>" value="<?php echo html_escape(set_value($name)); ?>" required<?php echo $e !== '' ? ' aria-invalid="true" aria-describedby="'.$name.'-error"' : ''; ?>>
				<?php if ($e !== ''): ?><p class="field__error" id="<?php echo $name; ?>-error"><?php echo icon('alert'), html_escape($e); ?></p><?php endif; ?>
			</div>
			<?php endforeach; $e = $err('fmessage'); ?>
			<div class="field span-2">
				<label class="field__label" for="fmessage">Message<span class="req" aria-hidden="true">*</span></label>
				<textarea class="textarea" id="fmessage" name="fmessage" rows="5" maxlength="2000" placeholder="What do you want to build, and by when?" required<?php echo $e !== '' ? ' aria-invalid="true" aria-describedby="fmessage-error"' : ''; ?>><?php echo html_escape(set_value('fmessage')); ?></textarea>
				<?php if ($e !== ''): ?><p class="field__error" id="fmessage-error"><?php echo icon('alert'), html_escape($e); ?></p><?php endif; ?>
			</div>
		</div>
		<div class="contact__submit">
			<p>We only use your details to answer your enquiry. All fields are required.</p>
			<button type="submit" class="btn btn--primary btn--lg">Send message <?php echo icon('arrow-right'); ?></button>
		</div>
	</form>
</div>
