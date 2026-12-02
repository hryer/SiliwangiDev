<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Shared layout for HTML error pages. Runs before the url helper may be
 * loaded, so links come from config_item('base_url').
 * Expects $heading, $message, $code (string) and $hint (string).
 */
$base = rtrim((string) config_item('base_url'), '/').'/';
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title><?php echo htmlspecialchars(strip_tags($heading), ENT_QUOTES, 'UTF-8'); ?> — SiliwangiDev</title>
	<link rel="icon" href="<?php echo $base; ?>images/logo.svg" type="image/svg+xml">
	<link rel="stylesheet" href="<?php echo $base; ?>css/app.css">
</head>
<body>
	<header class="site-header site-header--solid">
		<div class="container site-header__bar">
			<a class="brand" href="<?php echo $base; ?>">
				<img src="<?php echo $base; ?>images/logo.svg" alt="" width="36" height="36">
				<span>SiliwangiDev<small>Web studio · Jakarta</small></span>
			</a>
		</div>
	</header>
	<main id="main" class="container">
		<section class="result">
			<p class="eyebrow"><?php echo htmlspecialchars($code, ENT_QUOTES, 'UTF-8'); ?></p>
			<h1><?php echo $heading; ?></h1>
			<div class="muted"><?php echo $message; ?></div>
			<p><?php echo htmlspecialchars($hint, ENT_QUOTES, 'UTF-8'); ?></p>
			<div class="result__actions">
				<a class="btn btn--primary" href="<?php echo $base; ?>">Go to the home page</a>
				<a class="btn" href="<?php echo $base; ?>blog">Read the journal</a>
			</div>
		</section>
	</main>
</body>
</html>
