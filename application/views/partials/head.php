<?php
/**
 * Public <head> + header. Expects:
 *   $page_title (string), optional $page_description, $nav_current ('home'|'blog'|'')
 */
$page_title = isset($page_title) ? $page_title : 'SiliwangiDev';
$page_description = isset($page_description) ? $page_description
	: 'SiliwangiDev is a small web studio in West Jakarta: responsive websites, SEO articles, graphic design and photo editing. Free first consultation.';
$nav_current = isset($nav_current) ? $nav_current : '';
$home = base_url();
// On the home page section links stay in-page; elsewhere they point back home.
$anchor = $nav_current === 'home' ? '' : $home;
?><!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo html_escape($page_title); ?></title>
	<meta name="description" content="<?php echo html_escape($page_description); ?>">
	<meta name="theme-color" content="#faf7f0">
	<link rel="icon" href="<?php echo asset_url('images/logo.svg'); ?>" type="image/svg+xml">
	<link rel="preload" href="<?php echo base_url('fonts/plus-jakarta-sans-latin-wght-normal.woff2'); ?>" as="font" type="font/woff2" crossorigin>
	<link rel="stylesheet" href="<?php echo asset_url('css/app.css'); ?>">
</head>
<body>
	<a class="skip-link" href="#main">Skip to content</a>
	<header class="site-header<?php echo $nav_current === 'home' ? '' : ' site-header--solid'; ?>">
		<div class="container site-header__bar">
			<a class="brand" href="<?php echo $home; ?>">
				<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="36" height="36">
				<span>SiliwangiDev<small>Web studio · Jakarta</small></span>
			</a>
			<button class="nav-toggle" type="button" data-nav-toggle aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
				<?php echo icon('menu', 'icon-open'), icon('close', 'icon-close'); ?>
			</button>
			<nav class="site-nav" id="site-nav" aria-label="Main">
				<ul>
					<li><a href="<?php echo $anchor; ?>#services">Services</a></li>
					<li><a href="<?php echo $anchor; ?>#portfolio">Work</a></li>
					<li><a href="<?php echo $anchor; ?>#about">About</a></li>
					<li><a href="<?php echo $anchor; ?>#team">Team</a></li>
					<li><a href="<?php echo base_url('blog'); ?>"<?php echo $nav_current === 'blog' ? ' aria-current="page"' : ''; ?>>Journal</a></li>
					<li><a class="btn btn--dark" href="<?php echo $anchor; ?>#contact">Start a project <?php echo icon('arrow-right'); ?></a></li>
				</ul>
			</nav>
		</div>
	</header>
