<?php
$page_title = 'Message sent — SiliwangiDev';
$this->load->view('partials/head', compact('page_title'));
?>
<main id="main">
	<div class="container">
		<section class="result" aria-labelledby="thanks-title">
			<span class="result__icon"><?php echo icon('check'); ?></span>
			<h1 id="thanks-title">Thanks — your message is on its way.</h1>
			<p>We have received your message and will get back to you within 24 hours.</p>
			<ol class="steps">
				<li><span><strong>We read your brief.</strong> Someone from the team looks at what you need.</span></li>
				<li><span><strong>We get in touch.</strong> Expect an email or a call on the details you gave us.</span></li>
				<li><span><strong>Free consultation.</strong> We talk through scope, timing and price — no obligation.</span></li>
			</ol>
			<div class="result__actions">
				<a class="btn btn--primary" href="<?php echo base_url(); ?>">Back to home</a>
				<a class="btn" href="<?php echo base_url(); ?>#portfolio">See our work</a>
			</div>
		</section>
	</div>
</main>
<?php $this->load->view('partials/footer'); ?>
