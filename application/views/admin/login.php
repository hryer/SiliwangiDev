<?php
$errors = trim(validation_errors('<li>', '</li>'));
$login_error = isset($loginerror) ? $loginerror : '';
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title>Sign in — SiliwangiDev CMS</title>
	<link rel="icon" href="<?php echo asset_url('images/logo.svg'); ?>" type="image/svg+xml">
	<link rel="preload" href="<?php echo base_url('fonts/plus-jakarta-sans-latin-wght-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="stylesheet" href="<?php echo asset_url('css/app.css'); ?>">
</head>
<body>
	<div class="auth">
		<main class="auth__form" id="main">
			<div class="auth__inner">
				<a class="brand auth__mobile-brand" href="<?php echo base_url(); ?>">
					<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="36" height="36">
					<span>SiliwangiDev<small>CMS</small></span>
				</a>
				<h1>Sign in to the CMS</h1>
				<p>Manage portfolio projects and read contact messages.</p>

				<?php if ($errors !== '' || $login_error !== ''): ?>
				<div class="alert alert--danger" role="alert" id="login-error">
					<?php echo icon('alert'); ?>
					<div>
						<?php if ($login_error !== ''): ?><strong>That username and password don't match.</strong><p>Check them and try again.</p><?php endif; ?>
						<?php if ($errors !== ''): ?><ul><?php echo $errors; ?></ul><?php endif; ?>
					</div>
				</div>
				<?php endif; ?>

				<form class="form-signin" action="<?php echo base_url('adminLogin/loginSubmit'); ?>" method="post">
					<?php echo csrf_field(); ?>
					<div class="field">
						<label class="field__label" for="username">Username</label>
						<input class="input" type="text" id="username" name="username" value="<?php echo html_escape(set_value('username')); ?>" autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus<?php echo ($errors !== '' || $login_error !== '') ? ' aria-describedby="login-error"' : ''; ?>>
					</div>
					<div class="field">
						<label class="field__label" for="password">Password</label>
						<input class="input" type="password" id="password" name="pass" autocomplete="current-password" required>
					</div>
					<button class="btn btn--dark btn--lg btn--block mt-6" type="submit"><?php echo icon('lock'); ?> Sign in</button>
				</form>

				<section class="demo-box" aria-labelledby="demo-title">
					<p class="demo-box__head" id="demo-title"><?php echo icon('info'); ?> Demo — try the CMS with the demo account</p>
					<dl>
						<dt>Username</dt><dd><code>demo</code></dd>
						<dt>Password</dt><dd><code>demo1234</code></dd>
					</dl>
					<button type="button" class="btn btn--sm" id="demo-fill">Fill demo login</button>
				</section>

				<a class="back-link" href="<?php echo base_url(); ?>"><?php echo icon('arrow-left'); ?> Back to the website</a>
			</div>
		</main>
		<aside class="auth__aside" aria-hidden="true">
			<span class="brand">
				<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="36" height="36">
				<span>SiliwangiDev<small>Web studio · Jakarta</small></span>
			</span>
			<div>
				<h2>Keep your portfolio fresh.</h2>
				<p>Add new work, update project details and answer every enquiry from one simple dashboard.</p>
			</div>
		</aside>
	</div>
	<script src="<?php echo asset_url('js/admin.js'); ?>" defer></script>
</body>
</html>
