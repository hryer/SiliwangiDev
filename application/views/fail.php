<?php
$page_title = 'Message not sent — SiliwangiDev';
$this->load->view('partials/head', compact('page_title'));
?>
<main id="main">
	<section class="section" id="contact" aria-labelledby="contact-title">
		<div class="container">
			<a class="back-link" href="<?php echo base_url(); ?>"><?php echo icon('arrow-left'); ?> Back to home</a>
			<div class="section-head mt-6">
				<p class="eyebrow">Contact</p>
				<h1 id="contact-title" class="h-display">Almost there — check your message.</h1>
				<p>Some details are missing or invalid. Your text is still here, so just fix the fields marked in red and send it again.</p>
			</div>
			<div class="contact">
				<?php $this->load->view('partials/contact_form'); ?>
				<?php $this->load->view('partials/contact_details'); ?>
			</div>
		</div>
	</section>
</main>
<?php $this->load->view('partials/footer'); ?>
