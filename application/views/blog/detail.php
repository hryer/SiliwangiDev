<!DOCTYPE html>
<html>
<head>
	<title>Blog</title>
</head>
<body>
<?php if($posts): ?>
		<h1><?php echo html_escape($posts->title); ?></h1>
		<p> <?php echo nl2br(html_escape($posts->desc)); ?> </p>
		<p><a href="<?php echo base_url('blog'); ?>">&laquo; Back</a></p>

<?php endif; ?>
</body>
</html>
