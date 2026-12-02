<?php
/**
 * CMS layout, top half. Expects $active, $nav_counts, $current_user,
 * $title (page <title> and heading) and optional $crumbs = [label => url|null].
 */
$title = isset($title) ? $title : 'Dashboard';
$links = array(
	'dashboard'  => array('AdminMain', 'Dashboard', 'dashboard', NULL),
	'messages'   => array('AdminMain/message', 'Messages', 'inbox', 'messages'),
	'projects'   => array('AdminProject', 'Projects', 'layers', 'projects'),
	'categories' => array('AdminCategories', 'Categories', 'folder', 'categories'),
	'users'      => array('AdminUsers', 'Users', 'users', 'users'),
);
$user_name = $current_user ? $current_user->name : (string) $this->session->userdata('username');
$user_role = $current_user ? $current_user->role : '';
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex">
	<title><?php echo html_escape($title); ?> — SiliwangiDev CMS</title>
	<link rel="icon" href="<?php echo asset_url('images/logo.svg'); ?>" type="image/svg+xml">
	<link rel="preload" href="<?php echo base_url('fonts/plus-jakarta-sans-latin-wght-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="stylesheet" href="<?php echo asset_url('css/app.css'); ?>">
</head>
<body class="cms">
	<a class="skip-link" href="#main">Skip to content</a>
	<div class="cms-shell">
		<header class="cms-topbar">
			<a class="brand" href="<?php echo base_url('AdminMain'); ?>">
				<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="32" height="32">
				<span>SiliwangiDev<small>CMS</small></span>
			</a>
			<button class="nav-toggle" type="button" data-nav-toggle aria-controls="cms-side" aria-expanded="false" aria-label="Open menu">
				<?php echo icon('menu', 'icon-open'), icon('close', 'icon-close'); ?>
			</button>
		</header>
		<aside class="cms-side" id="cms-side">
			<a class="brand" href="<?php echo base_url('AdminMain'); ?>">
				<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="36" height="36">
				<span>SiliwangiDev<small>CMS</small></span>
			</a>
			<nav class="cms-nav" aria-label="CMS">
				<p class="cms-nav__label">Manage</p>
				<ul>
					<?php foreach ($links as $key => $l): ?>
					<li><a href="<?php echo base_url($l[0]); ?>"<?php echo $active === $key ? ' aria-current="page"' : ''; ?>>
						<?php echo icon($l[2]), $l[1]; ?>
						<?php if ($l[3] !== NULL): ?><span class="cms-nav__count"><span class="sr-only">(</span><?php echo (int) $nav_counts[$l[3]]; ?><span class="sr-only">)</span></span><?php endif; ?>
					</a></li>
					<?php endforeach; ?>
				</ul>
			</nav>
			<nav class="cms-nav" aria-label="Site">
				<p class="cms-nav__label">Site</p>
				<ul>
					<li><a href="<?php echo base_url(); ?>" target="_blank" rel="noopener"><?php echo icon('external'); ?>View website<span class="sr-only"> (opens in a new tab)</span></a></li>
				</ul>
			</nav>
			<div class="cms-side__foot">
				<div class="cms-user">
					<span class="cms-user__avatar" aria-hidden="true"><?php echo html_escape(mb_substr($user_name, 0, 1)); ?></span>
					<div><div class="cms-user__name"><?php echo html_escape($user_name); ?></div><div class="cms-user__role"><?php echo html_escape(ucfirst($user_role)); ?></div></div>
				</div>
				<nav class="cms-nav" aria-label="Account"><ul><li><a href="<?php echo base_url('AdminLogin/logOut'); ?>"><?php echo icon('logout'); ?>Log out</a></li></ul></nav>
			</div>
		</aside>
		<main class="cms-main" id="main">
			<?php if ($this->session->flashdata('notice')): ?>
			<div class="alert alert--success cms-flash" role="status"><?php echo icon('check-circle'); ?><div><?php echo html_escape($this->session->flashdata('notice')); ?></div></div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('error')): ?>
			<div class="alert alert--danger cms-flash" role="alert"><?php echo icon('alert'); ?><div><?php echo html_escape($this->session->flashdata('error')); ?></div></div>
			<?php endif; ?>
