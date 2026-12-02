<?php $anchor = (isset($nav_current) && $nav_current === 'home') ? '' : base_url(); ?>
	<footer class="site-footer">
		<div class="container">
			<div class="footer-grid">
				<div>
					<a class="brand" href="<?php echo base_url(); ?>">
						<img src="<?php echo asset_url('images/logo.svg'); ?>" alt="" width="36" height="36">
						<span>SiliwangiDev<small>Web studio · Jakarta</small></span>
					</a>
					<p>We believe in fast, flexible and creative design for businesses of every size.</p>
				</div>
				<nav aria-label="Footer">
					<h2>Explore</h2>
					<ul>
						<li><a href="<?php echo $anchor; ?>#services">Services</a></li>
						<li><a href="<?php echo $anchor; ?>#portfolio">Work</a></li>
						<li><a href="<?php echo $anchor; ?>#team">Team</a></li>
						<li><a href="<?php echo base_url('blog'); ?>">Journal</a></li>
						<li><a href="<?php echo base_url('AdminLogin'); ?>">CMS login</a></li>
					</ul>
				</nav>
				<div>
					<h2>Studio</h2>
					<ul>
						<li>Jln Mandala no 3, Room 329</li>
						<li>West Jakarta, Indonesia</li>
						<li><a href="mailto:harryermawan@siliwangidev.com">harryermawan@siliwangidev.com</a></li>
						<li><a href="tel:+6283820202307">+62 838 2020 2307</a></li>
					</ul>
				</div>
			</div>
			<div class="footer-bottom">
				<span>&copy; 2017&ndash;<?php echo date('Y'); ?> SiliwangiDev. All rights reserved.</span>
				<a href="#main">Back to top</a>
			</div>
		</div>
	</footer>
	<script src="<?php echo asset_url('js/site.js'); ?>" defer></script>
</body>
</html>
