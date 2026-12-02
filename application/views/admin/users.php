<?php
$title = 'Users';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => 'Users',
	'subtitle' => 'People who can sign in to this CMS.',
	'crumbs' => array('Dashboard' => base_url('AdminMain'), 'Users' => NULL),
));
?>
<section class="card" aria-label="Users">
	<div class="toolbar">
		<div class="toolbar__search">
			<?php echo icon('search'); ?>
			<label class="sr-only" for="filter-users">Filter users</label>
			<input class="input" type="search" id="filter-users" data-filter="users-table" placeholder="Filter by name or username">
		</div>
	</div>
	<div class="table-wrap">
		<table class="table table--stack" id="users-table">
			<thead><tr>
				<th scope="col"><button type="button" class="sort-btn" data-sort>Full name <?php echo icon('sort'); ?></button></th>
				<th scope="col"><button type="button" class="sort-btn" data-sort>Username <?php echo icon('sort'); ?></button></th>
				<th scope="col"><button type="button" class="sort-btn" data-sort>Role <?php echo icon('sort'); ?></button></th>
			</tr></thead>
			<tbody>
			<?php foreach ($admins_data as $rows): ?>
			<tr>
				<td data-label="Full name" class="no-label"><div class="table__media"><span class="mini-list__avatar" aria-hidden="true"><?php echo html_escape(mb_substr($rows['name'], 0, 1)); ?></span><span class="table__primary"><?php echo html_escape($rows['name']); ?></span></div></td>
				<td data-label="Username"><code><?php echo html_escape($rows['username']); ?></code></td>
				<td data-label="Role"><span class="chip<?php echo $rows['role'] === 'admin' ? ' chip--dark' : ''; ?>"><?php echo html_escape(ucfirst($rows['role'])); ?></span></td>
			</tr>
			<?php endforeach; ?>
			<tr class="table__nomatch" hidden><td colspan="3">No users match your filter.</td></tr>
			</tbody>
		</table>
	</div>
</section>
<?php $this->load->view('admin/_bottom'); ?>
