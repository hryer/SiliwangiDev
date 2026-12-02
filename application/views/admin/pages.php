<?php
$title = 'Projects';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => 'Projects',
	'subtitle' => 'Portfolio entries shown in the "Recent work" section of the website.',
	'crumbs' => array('Dashboard' => base_url('AdminMain'), 'Projects' => NULL),
	'actions' => '<a class="btn btn--primary" href="'.base_url('AdminProject/addProject').'">'.icon('plus').' New project</a>',
));
$from = $total ? ($page - 1) * $per_page + 1 : 0;
$to = min($total, $page * $per_page);
?>
<section class="card" aria-label="Projects">
	<?php if (empty($projects_data)): ?>
	<div class="empty">
		<span class="empty__icon"><?php echo icon('layers'); ?></span>
		<h2>No projects yet</h2>
		<p>Projects you add here appear in the portfolio on the home page.</p>
		<a class="btn btn--primary" href="<?php echo base_url('AdminProject/addProject'); ?>"><?php echo icon('plus'); ?> Add the first project</a>
	</div>
	<?php else: ?>
	<form method="post" name="frm" action="<?php echo base_url('adminProject/editProject'); ?>" data-select-table>
		<?php echo csrf_field(); ?>
		<div class="toolbar">
			<div class="toolbar__search">
				<?php echo icon('search'); ?>
				<label class="sr-only" for="filter-projects">Filter projects on this page</label>
				<input class="input" type="search" id="filter-projects" data-filter="projects-table" placeholder="Filter by title, category or author">
			</div>
			<div class="toolbar__actions">
				<span class="toolbar__selected" data-selected-count aria-live="polite"></span>
				<button class="btn" type="submit" formaction="<?php echo base_url('adminProject/editProject'); ?>" data-needs-selection><?php echo icon('edit'); ?> Edit</button>
				<button class="btn btn--danger" type="submit" formaction="<?php echo base_url('adminProject/delete_mul'); ?>" data-confirm-delete data-noun="project" data-needs-selection><?php echo icon('trash'); ?> Delete</button>
			</div>
		</div>
		<div class="table-wrap">
			<table class="table table--stack" id="projects-table">
				<thead><tr>
					<th scope="col" class="col-check"><input class="checkbox" type="checkbox" data-select-all aria-label="Select all projects on this page"></th>
					<th scope="col"><button type="button" class="sort-btn" data-sort>Project <?php echo icon('sort'); ?></button></th>
					<th scope="col"><button type="button" class="sort-btn" data-sort>Category <?php echo icon('sort'); ?></button></th>
					<th scope="col"><button type="button" class="sort-btn" data-sort>Author <?php echo icon('sort'); ?></button></th>
					<th scope="col">Description</th>
				</tr></thead>
				<tbody>
				<?php foreach ($projects_data as $rows): $id = (int) $rows['id']; ?>
				<tr class="has-check">
					<td class="col-check"><input class="checkbox" type="checkbox" name="chk[]" value="<?php echo $id; ?>" aria-label="Select <?php echo html_escape($rows['title']); ?>"></td>
					<td data-label="Project" class="no-label" data-value="<?php echo html_escape($rows['title']); ?>">
						<div class="table__media">
							<img class="table__thumb" src="<?php echo base_url('images/projects/'.rawurlencode($rows['image'])); ?>" alt="" width="56" height="42" loading="lazy">
							<a class="table__primary" href="<?php echo base_url('AdminProject/editProjectSingle/'.$id); ?>"><?php echo html_escape($rows['title']); ?></a>
						</div>
					</td>
					<td data-label="Category"><span class="chip"><?php echo html_escape($rows['category']); ?></span></td>
					<td data-label="Author" class="nowrap"><?php echo html_escape($rows['author']); ?></td>
					<td data-label="Description"><span class="table__clamp"><?php echo html_escape($rows['description']); ?></span></td>
				</tr>
				<?php endforeach; ?>
				<tr class="table__nomatch" hidden><td colspan="5">No projects on this page match your filter.</td></tr>
				</tbody>
			</table>
		</div>
		<div class="list-meta">
			<span>Showing <?php echo $from; ?>–<?php echo $to; ?> of <?php echo (int) $total; ?></span>
			<?php echo pagination($page, $pages, base_url('AdminProject')); ?>
		</div>
	</form>
	<?php endif; ?>
</section>
<?php $this->load->view('admin/_bottom'); ?>
