<?php
/** Page heading with breadcrumbs. Expects $title, optional $crumbs, $subtitle, $actions (HTML). */
?>
<div class="cms-page-head">
	<div>
		<?php if (!empty($crumbs)): ?>
		<nav class="breadcrumbs" aria-label="Breadcrumb"><ol>
			<?php foreach ($crumbs as $label => $url): ?>
			<li><?php echo $url ? '<a href="'.html_escape($url).'">'.html_escape($label).'</a>' : '<span aria-current="page">'.html_escape($label).'</span>'; ?></li>
			<?php endforeach; ?>
		</ol></nav>
		<?php endif; ?>
		<h1><?php echo html_escape($title); ?></h1>
		<?php if (!empty($subtitle)): ?><p><?php echo html_escape($subtitle); ?></p><?php endif; ?>
	</div>
	<?php if (!empty($actions)): ?><div class="cms-page-head__actions"><?php echo $actions; ?></div><?php endif; ?>
</div>
