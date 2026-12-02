<?php
$page_title = $posts->title.' — SiliwangiDev Journal';
$nav_current = 'blog';
$this->load->view('partials/head', compact('page_title', 'nav_current'));
$minutes = max(1, (int) ceil(str_word_count((string) $posts->desc) / 200));
?>
<main id="main">
	<article>
		<header class="page-hero">
			<div class="container article">
				<a class="back-link" href="<?php echo base_url('blog'); ?>"><?php echo icon('arrow-left'); ?> All posts</a>
				<h1><?php echo html_escape($posts->title); ?></h1>
				<div class="article__meta">
					<span><?php echo icon('calendar'); ?><time datetime="<?php echo html_escape($posts->pubdate); ?>"><?php echo html_escape(date('j F Y', strtotime($posts->pubdate))); ?></time></span>
					<span><?php echo icon('eye'); ?><?php echo $minutes; ?> min read</span>
				</div>
			</div>
		</header>
		<div class="section">
			<div class="container article article__body">
				<?php foreach (preg_split('/\R\R+/', trim((string) $posts->desc)) as $para): ?>
				<p><?php echo nl2br(html_escape($para)); ?></p>
				<?php endforeach; ?>
				<div class="cta-band mt-8">
					<div><h2>Need a website like this?</h2><p>Tell us about your project — the first consultation is free.</p></div>
					<a class="btn btn--dark" href="<?php echo base_url(); ?>#contact">Get in touch <?php echo icon('arrow-right'); ?></a>
				</div>
			</div>
		</div>
	</article>
</main>
<?php $this->load->view('partials/footer', compact('nav_current')); ?>
