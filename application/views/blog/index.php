<?php
$page_title = 'Journal — SiliwangiDev';
$page_description = 'Tutorials and tips from SiliwangiDev about responsive websites, CodeIgniter and SEO.';
$nav_current = 'blog';
$this->load->view('partials/head', compact('page_title', 'page_description', 'nav_current'));
?>
<main id="main">
	<header class="page-hero">
		<div class="container">
			<p class="eyebrow">Journal</p>
			<h1>Notes from the studio.</h1>
			<p>Tutorials and tips about building responsive websites, small CMSs and getting found on Google.</p>
		</div>
	</header>
	<section class="section" aria-label="Posts">
		<div class="container">
			<?php if (empty($posts)): ?>
			<div class="empty card">
				<span class="empty__icon"><?php echo icon('pen'); ?></span>
				<h2>No posts yet</h2>
				<p>We're writing our first article. Check back soon.</p>
			</div>
			<?php else: ?>
			<ul class="posts">
				<?php foreach ($posts as $post):
					$excerpt = trim(preg_split('/\R\R/', (string) $post->desc)[0]); ?>
				<li class="post-card">
					<time datetime="<?php echo html_escape($post->pubdate); ?>"><?php echo html_escape(date('j M Y', strtotime($post->pubdate))); ?></time>
					<div>
						<h2><a href="<?php echo base_url('blog/detail/'.rawurlencode($post->slug)); ?>"><?php echo html_escape($post->title); ?></a></h2>
						<p><?php echo html_escape($excerpt); ?></p>
					</div>
					<span class="post-card__go" aria-hidden="true"><?php echo icon('arrow-right'); ?></span>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php $this->load->view('partials/footer', compact('nav_current')); ?>
