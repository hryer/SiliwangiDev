<?php
$title = 'Categories';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => 'Categories',
	'subtitle' => 'Project categories and how many portfolio entries use each one. Categories are picked when you add or edit a project.',
	'crumbs' => array('Dashboard' => base_url('AdminMain'), 'Categories' => NULL),
));
$max = 1;
foreach ($categories_data as $r) { $max = max($max, (int) $r['total']); }
?>
<section class="card" aria-label="Categories">
	<?php if (empty($categories_data)): ?>
	<div class="empty"><span class="empty__icon"><?php echo icon('folder'); ?></span><h2>No categories in use</h2><p>Categories appear here once a project uses them.</p></div>
	<?php else: ?>
	<div class="table-wrap">
		<table class="table table--stack" id="categories-table">
			<thead><tr>
				<th scope="col"><button type="button" class="sort-btn" data-sort>Category <?php echo icon('sort'); ?></button></th>
				<th scope="col" class="col-num"><button type="button" class="sort-btn" data-sort="number">Projects <?php echo icon('sort'); ?></button></th>
				<th scope="col">Share</th>
			</tr></thead>
			<tbody>
			<?php foreach ($categories_data as $rows): $n = (int) $rows['total']; ?>
			<tr>
				<td data-label="Category" class="no-label"><span class="table__primary"><?php echo html_escape($rows['category']); ?></span></td>
				<td data-label="Projects" class="col-num" data-value="<?php echo $n; ?>"><?php echo $n; ?></td>
				<td data-label="Share"><div class="bar" role="img" aria-label="<?php echo $n; ?> of <?php echo (int) $nav_counts['projects']; ?> projects"><span style="width:<?php echo round($n / $max * 100); ?>%"></span></div></td>
			</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php endif; ?>
</section>
<?php $this->load->view('admin/_bottom'); ?>
