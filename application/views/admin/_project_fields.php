<?php
/**
 * Fields of one project. Expects:
 *   $p      array with title/category/author/description/link/image ('' for a new project)
 *   $multi  TRUE for the multi-edit form (field names get [])
 *   $key    unique suffix for element ids
 *   $image_required TRUE on the add form
 */
$n = function ($name) use ($multi) { return $multi ? $name.'[]' : $name; };
$categories = array('Web Design', 'Web Programming', 'Fullstack', 'SEO');
if ($p['category'] !== '' && !in_array($p['category'], $categories, TRUE)) {
	$categories[] = $p['category']; // keep a legacy value selectable
}
$img_id = 'preview-'.$key;
?>
<div class="form-grid">
	<div class="field span-2">
		<label class="field__label" for="title-<?php echo $key; ?>">Project title<span class="req" aria-hidden="true">*</span></label>
		<input class="input" type="text" id="title-<?php echo $key; ?>" name="<?php echo $n('title'); ?>" value="<?php echo html_escape($p['title']); ?>" maxlength="250" placeholder="e.g. Clinic landing page" required>
	</div>
	<div class="field">
		<label class="field__label" for="category-<?php echo $key; ?>">Category</label>
		<select class="select" id="category-<?php echo $key; ?>" name="<?php echo $n('category'); ?>">
			<?php foreach ($categories as $c): ?>
			<option value="<?php echo html_escape($c); ?>"<?php echo $p['category'] === $c ? ' selected' : ''; ?>><?php echo html_escape($c); ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="field">
		<label class="field__label" for="author-<?php echo $key; ?>">Author</label>
		<input class="input" type="text" id="author-<?php echo $key; ?>" name="<?php echo $n('author'); ?>" value="<?php echo html_escape($p['author']); ?>" maxlength="100" placeholder="Who built it" autocomplete="name">
	</div>
	<div class="field span-2">
		<label class="field__label" for="description-<?php echo $key; ?>">Description</label>
		<textarea class="textarea" id="description-<?php echo $key; ?>" name="<?php echo $n('description'); ?>" rows="4" placeholder="What was built and with which tools"><?php echo html_escape($p['description']); ?></textarea>
	</div>
	<div class="field span-2">
		<label class="field__label" for="link-<?php echo $key; ?>">Link to project</label>
		<input class="input" type="text" id="link-<?php echo $key; ?>" name="<?php echo $n('link'); ?>" value="<?php echo html_escape($p['link']); ?>" maxlength="250" placeholder="https://example.com" inputmode="url">
		<p class="field__hint">Shown as a "Visit" button on the website. Only http(s) links are used.</p>
	</div>
	<div class="field span-2">
		<label class="field__label" for="image-<?php echo $key; ?>">Project image<?php echo $image_required ? '<span class="req" aria-hidden="true">*</span>' : ''; ?></label>
		<div class="file-drop">
			<?php if ($p['image'] !== ''): ?>
			<img class="file-drop__preview" id="<?php echo $img_id; ?>" src="<?php echo base_url('images/projects/'.rawurlencode($p['image'])); ?>" alt="Current image of <?php echo html_escape($p['title']); ?>" width="96" height="72">
			<?php else: ?>
			<span class="file-drop__preview file-drop__placeholder" id="<?php echo $img_id; ?>"><?php echo icon('image'); ?></span>
			<?php endif; ?>
			<div class="file-drop__body">
				<input type="file" id="image-<?php echo $key; ?>" name="<?php echo $n('gambar'); ?>" accept="image/png,image/jpeg,image/gif" data-preview="<?php echo $img_id; ?>" aria-describedby="image-hint-<?php echo $key; ?>"<?php echo $image_required ? ' required' : ''; ?>>
				<p class="field__hint" id="image-hint-<?php echo $key; ?>">JPG, PNG or GIF, up to 3&nbsp;MB.<?php echo $image_required ? '' : ' Leave empty to keep the current image.'; ?></p>
			</div>
		</div>
	</div>
</div>
