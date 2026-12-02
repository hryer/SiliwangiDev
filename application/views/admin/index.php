<?php
$title = 'Dashboard';
$first = $current_user ? strtok($current_user->name, ' ') : '';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => 'Dashboard',
	'subtitle' => 'Welcome back'.($first !== '' ? ', '.$first : '').'. Here is what is happening on the site.',
	'actions' => '<a class="btn btn--primary" href="'.base_url('AdminProject/addProject').'">'.icon('plus').' New project</a>',
));
$kpis = array(
	array('AdminMain/message', 'Messages', 'inbox', $nav_counts['messages'], 'From the contact form', ' kpi--brand'),
	array('AdminProject', 'Projects', 'layers', $nav_counts['projects'], 'Shown in the portfolio', ''),
	array('AdminCategories', 'Categories', 'folder', $nav_counts['categories'], 'In use by projects', ''),
	array('AdminUsers', 'Users', 'users', $nav_counts['users'], 'CMS accounts', ''),
);
?>
<div class="cms-stack">
	<section class="kpis" aria-label="Summary">
		<?php foreach ($kpis as $k): ?>
		<a class="kpi<?php echo $k[5]; ?>" href="<?php echo base_url($k[0]); ?>">
			<span class="kpi__label"><?php echo icon($k[2]), $k[1]; ?></span>
			<span class="kpi__value"><?php echo (int) $k[3]; ?></span>
			<span class="kpi__hint"><?php echo $k[4]; ?></span>
		</a>
		<?php endforeach; ?>
	</section>

	<div class="dash-grid">
		<section class="card" aria-labelledby="latest-projects">
			<div class="card__header">
				<h2 class="card__title" id="latest-projects">Latest projects</h2>
				<a class="btn btn--sm" href="<?php echo base_url('AdminProject'); ?>">View all</a>
			</div>
			<?php if (empty($projects_data)): ?>
			<div class="empty"><span class="empty__icon"><?php echo icon('layers'); ?></span><h3>No projects yet</h3><p>Add your first project to fill the portfolio.</p></div>
			<?php else: ?>
			<div class="table-wrap">
				<table class="table table--stack">
					<thead><tr><th scope="col">Project</th><th scope="col">Category</th><th scope="col">Author</th></tr></thead>
					<tbody>
					<?php foreach ($projects_data as $rows): ?>
					<tr>
						<td data-label="Project" class="no-label"><a class="table__primary" href="<?php echo base_url('AdminProject/editProjectSingle/'.(int) $rows['id']); ?>"><?php echo html_escape($rows['title']); ?></a><span class="table__sub table__clamp"><?php echo html_escape($rows['description']); ?></span></td>
						<td data-label="Category"><span class="chip"><?php echo html_escape($rows['category']); ?></span></td>
						<td data-label="Author" class="nowrap"><?php echo html_escape($rows['author']); ?></td>
					</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<?php endif; ?>
		</section>

		<div class="cms-stack">
			<section class="card" aria-labelledby="latest-messages">
				<div class="card__header">
					<h2 class="card__title" id="latest-messages">Recent messages</h2>
					<a class="btn btn--sm" href="<?php echo base_url('AdminMain/message'); ?>">Inbox</a>
				</div>
				<?php if (empty($messages_data)): ?>
				<div class="empty"><span class="empty__icon"><?php echo icon('inbox'); ?></span><h3>Inbox zero</h3><p>New contact-form messages will show up here.</p></div>
				<?php else: ?>
				<ul class="mini-list">
					<?php foreach ($messages_data as $m): ?>
					<li><span class="mini-list__avatar" aria-hidden="true"><?php echo html_escape(mb_substr($m['name'], 0, 1)); ?></span>
						<div class="mini-list__body"><strong><?php echo html_escape($m['name']); ?></strong><span><?php echo html_escape(trim((string) $m['description'])); ?></span></div></li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</section>

			<section class="card" aria-labelledby="latest-users">
				<div class="card__header">
					<h2 class="card__title" id="latest-users">Latest users</h2>
					<a class="btn btn--sm" href="<?php echo base_url('AdminUsers'); ?>">View all</a>
				</div>
				<ul class="mini-list">
					<?php foreach ($admins_data as $u): ?>
					<li><span class="mini-list__avatar" aria-hidden="true"><?php echo html_escape(mb_substr($u['name'], 0, 1)); ?></span>
						<div class="mini-list__body"><strong><?php echo html_escape($u['name']); ?></strong><span>@<?php echo html_escape($u['username']); ?> · <?php echo html_escape($u['role']); ?></span></div></li>
					<?php endforeach; ?>
				</ul>
			</section>
		</div>
	</div>
</div>
<?php $this->load->view('admin/_bottom'); ?>
