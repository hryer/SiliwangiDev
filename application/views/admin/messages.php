<?php
$title = 'Messages';
$this->load->view('admin/_top', compact('title'));
$this->load->view('admin/_page_head', array(
	'title' => 'Messages',
	'subtitle' => 'Enquiries sent through the contact form on the website.',
	'crumbs' => array('Dashboard' => base_url('AdminMain'), 'Messages' => NULL),
));
$from = $total ? ($page - 1) * $per_page + 1 : 0;
$to = min($total, $page * $per_page);
?>
<section class="card" aria-label="Messages">
	<?php if (empty($messages_data)): ?>
	<div class="empty">
		<span class="empty__icon"><?php echo icon('inbox'); ?></span>
		<h2>No messages</h2>
		<p>When someone uses the contact form on the website, their message lands here.</p>
		<a class="btn" href="<?php echo base_url(); ?>#contact" target="_blank" rel="noopener">Open the contact form<span class="sr-only"> (opens in a new tab)</span></a>
	</div>
	<?php else: ?>
	<form method="post" name="frm" action="<?php echo base_url('AdminMain/delete_mul'); ?>" data-select-table>
		<?php echo csrf_field(); ?>
		<div class="toolbar">
			<div class="toolbar__search">
				<?php echo icon('search'); ?>
				<label class="sr-only" for="filter-messages">Filter messages on this page</label>
				<input class="input" type="search" id="filter-messages" data-filter="messages-table" placeholder="Filter by name, email or text">
			</div>
			<div class="toolbar__actions">
				<span class="toolbar__selected" data-selected-count aria-live="polite"></span>
				<button class="btn btn--danger" type="submit" formaction="<?php echo base_url('AdminMain/delete_mul'); ?>" data-confirm-delete data-noun="message" data-needs-selection><?php echo icon('trash'); ?> Delete</button>
			</div>
		</div>
		<div class="table-wrap">
			<table class="table table--stack" id="messages-table">
				<thead><tr>
					<th scope="col" class="col-check"><input class="checkbox" type="checkbox" data-select-all aria-label="Select all messages on this page"></th>
					<th scope="col"><button type="button" class="sort-btn" data-sort>Name <?php echo icon('sort'); ?></button></th>
					<th scope="col"><button type="button" class="sort-btn" data-sort>Contact <?php echo icon('sort'); ?></button></th>
					<th scope="col">Message</th>
				</tr></thead>
				<tbody>
				<?php foreach ($messages_data as $rows): $id = (int) $rows['id']; ?>
				<tr class="has-check">
					<td class="col-check"><input class="checkbox" type="checkbox" name="chk[]" value="<?php echo $id; ?>" aria-label="Select message from <?php echo html_escape($rows['name']); ?>"></td>
					<td data-label="Name" class="no-label"><span class="table__primary"><?php echo html_escape($rows['name']); ?></span></td>
					<td data-label="Contact"><a href="mailto:<?php echo html_escape($rows['email']); ?>"><?php echo html_escape($rows['email']); ?></a><span class="table__sub"><a href="tel:<?php echo html_escape(preg_replace('/[^0-9+]/', '', $rows['phone'])); ?>"><?php echo html_escape($rows['phone']); ?></a></span></td>
					<td data-label="Message"><?php echo nl2br(html_escape(trim((string) $rows['description']))); ?></td>
				</tr>
				<?php endforeach; ?>
				<tr class="table__nomatch" hidden><td colspan="4">No messages on this page match your filter.</td></tr>
				</tbody>
			</table>
		</div>
		<div class="list-meta">
			<span>Showing <?php echo $from; ?>–<?php echo $to; ?> of <?php echo (int) $total; ?></span>
			<?php echo pagination($page, $pages, base_url('AdminMain/message')); ?>
		</div>
	</form>
	<?php endif; ?>
</section>
<?php $this->load->view('admin/_bottom'); ?>
