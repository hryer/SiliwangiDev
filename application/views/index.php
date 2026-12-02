<?php
$page_title = 'SiliwangiDev — Web studio in West Jakarta';
$nav_current = 'home';
$this->load->view('partials/head', compact('page_title', 'nav_current'));

$services = array(
	array('code', 'Web development', 'Responsive websites and web apps that load fast and work on every phone, tablet and desktop.'),
	array('pen', 'Article writing', 'Search-optimised articles that explain what you do in words your customers actually search for.'),
	array('palette', 'Graphic design', 'Logos, banners and social posts from our in-house team of graphic designers.'),
	array('trending', 'SEO', 'On-page SEO, structured data and speed fixes that help you climb Google\'s first page.'),
	array('brush', 'Illustration', 'Custom illustrations that turn your idea into a picture people remember.'),
	array('camera', 'Photo editing', 'Fast, high-resolution retouching for product shots, portraits and campaigns.'),
);
$offers = array(
	array('offer-1.jpg', 'Web development', 'Build ten sites and the eleventh is on us.'),
	array('offer-2.jpg', 'Article writing', 'One free article after every ten you order.'),
	array('offer-3.jpg', 'Photo editing', 'High-resolution, creative edits of your own photos.'),
	array('offer-4.jpg', 'Graphic illustration', 'Bring your idea and we will illustrate it with you.'),
	array('offer-5.jpg', 'Graphic design', 'Need a logo for your company? This is the deal for you.'),
	array('offer-6.jpg', 'SEO article', 'Get your website onto page one of Google with us.'),
);
$team = array(
	array('team1.jpg', 'Harry Ermawan', 'Founder · Front-end developer', 'Informatics Engineering at Bina Nusantara, West Jakarta. Focused on front-end and back-end web development and always curious about new technology.'),
	array('team2.jpg', 'Faishal Rachman', 'Back-end & Android developer', 'Informatics Engineering at Telkom University, Bandung. Focused on back-end and Android development; laboratory assistant at Telkom University.'),
	array('team3.jpg', 'Shem Lim', 'Back-end & data scientist', 'Informatics Engineering with a database minor at Bina Nusantara. Data scientist at Samsung R&D Indonesia and a Microsoft Student Partner.'),
);
?>
<main id="main">
	<!-- Hero -->
	<section class="hero" aria-labelledby="hero-title">
		<div class="container">
			<div class="hero__grid">
				<div>
					<p class="hero__badge"><span class="chip">Promo</span> Special pricing for our first 10 clients</p>
					<h1 id="hero-title">Websites that work as hard as <mark>your business.</mark></h1>
					<p class="hero__lead">SiliwangiDev is a small web studio in West Jakarta. We design, build and grow responsive websites for businesses — on deadline, at a fair price. Your first consultation is free.</p>
					<div class="hero__actions">
						<a class="btn btn--primary btn--lg" href="#contact">Get a free consultation <?php echo icon('arrow-right'); ?></a>
						<a class="btn btn--lg" href="#portfolio">See our work</a>
					</div>
				</div>
				<div class="hero__media">
					<img class="hero__photo" src="<?php echo asset_url('images/hero.jpg'); ?>" alt="A laptop and camera on a wooden studio desk" width="1600" height="1000" fetchpriority="high">
					<p class="hero__sticker"><strong>Easy. Affordable. Fast.</strong><span>Deadline coming up? We can help.</span></p>
				</div>
			</div>
			<dl class="stats">
				<div class="stat"><dt class="sr-only">Creative designs</dt><dd><strong>32</strong><span>Creative designs</span></dd></div>
				<div class="stat"><dt class="sr-only">Projects</dt><dd><strong>50</strong><span>Projects delivered</span></dd></div>
				<div class="stat"><dt class="sr-only">Clients</dt><dd><strong>18</strong><span>Clients who trust us</span></dd></div>
				<div class="stat"><dt class="sr-only">Photo edits</dt><dd><strong>100</strong><span>Photos edited</span></dd></div>
			</dl>
		</div>
	</section>

	<!-- Services -->
	<section class="section section--paper2" id="services" aria-labelledby="services-title">
		<div class="container">
			<div class="section-head section-head--split">
				<div>
					<p class="eyebrow">What we do</p>
					<h2 id="services-title" class="mt-2">Everything your business needs online.</h2>
				</div>
				<p>One small team for the whole job — from the first sketch to the article that brings in your next customer.</p>
			</div>
			<ul class="services">
				<?php foreach ($services as $i => $s): ?>
				<li class="service<?php echo $i === 0 ? ' service--feature' : ''; ?>">
					<div class="service__top">
						<span class="service__icon"><?php echo icon($s[0]); ?></span>
						<span class="service__num"><?php echo sprintf('%02d', $i + 1); ?></span>
					</div>
					<h3><?php echo $s[1]; ?></h3>
					<p><?php echo html_escape($s[2]); ?></p>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- Why -->
	<section class="section" aria-labelledby="why-title">
		<div class="container why">
			<div>
				<p class="eyebrow">Why SiliwangiDev</p>
				<h2 id="why-title" class="h-display mt-2">Built to scale, built for every screen, built to be yours.</h2>
				<ul class="why__list">
					<li><span class="why__check"><?php echo icon('check'); ?></span><div><h3>Scalable</h3><p>Clean code and a simple CMS, so your site grows with your business instead of being rebuilt.</p></div></li>
					<li><span class="why__check"><?php echo icon('check'); ?></span><div><h3>Responsive</h3><p>Tested across browsers and devices: phones, tablets, laptops and big screens.</p></div></li>
					<li><span class="why__check"><?php echo icon('check'); ?></span><div><h3>Unique</h3><p>No cookie-cutter templates. Every design starts from your brand and your customers.</p></div></li>
				</ul>
			</div>
			<img class="why__img" src="<?php echo asset_url('images/design.jpg'); ?>" alt="The same website shown on a desktop, laptop, tablet and phone" width="672" height="380" loading="lazy">
		</div>
	</section>

	<!-- Work -->
	<section class="section section--ink" id="portfolio" aria-labelledby="work-title">
		<div class="container">
			<div class="section-head section-head--split">
				<div>
					<p class="eyebrow">Recent work</p>
					<h2 id="work-title" class="mt-2">Clients who put their trust in our work.</h2>
				</div>
				<p>A few of the projects we shipped recently. Open one to see what we built.</p>
			</div>
			<?php if (empty($project_data)): ?>
			<div class="empty">
				<span class="empty__icon"><?php echo icon('layers'); ?></span>
				<h3>New projects are on the way</h3>
				<p>Our portfolio is being updated. Check back soon.</p>
			</div>
			<?php else: ?>
			<ul class="work-grid">
				<?php foreach ($project_data as $p):
					$img = base_url('images/projects/'.rawurlencode($p['image']));
					$link = safe_link($p['link'], ''); ?>
				<li class="work">
					<div class="work__media"><img src="<?php echo $img; ?>" alt="<?php echo html_escape($p['title']); ?>" loading="lazy" width="900" height="675"></div>
					<div class="work__body">
						<p class="work__cat"><?php echo html_escape($p['category']); ?></p>
						<h3><?php echo html_escape($p['title']); ?></h3>
						<p><?php echo html_escape($p['description']); ?></p>
						<div class="work__actions">
							<button type="button" class="btn btn--sm btn--primary" data-project-open
								data-image="<?php echo $img; ?>"
								data-title="<?php echo html_escape($p['title']); ?>"
								data-category="<?php echo html_escape($p['category']); ?>"
								data-description="<?php echo html_escape($p['description']); ?>"
								data-link="<?php echo html_escape($link); ?>">View project <span class="sr-only"><?php echo html_escape($p['title']); ?></span></button>
							<?php if ($link !== ''): ?>
							<a class="btn btn--sm" href="<?php echo html_escape($link); ?>" target="_blank" rel="noopener">Visit <?php echo icon('external'); ?><span class="sr-only">(<?php echo html_escape($p['title']); ?>, opens in a new tab)</span></a>
							<?php endif; ?>
						</div>
					</div>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php endif; ?>
		</div>
	</section>

	<!-- Offers -->
	<section class="section" id="offers" aria-labelledby="offers-title">
		<div class="container">
			<div class="section-head">
				<p class="eyebrow">Special offers</p>
				<h2 id="offers-title">Deals for growing businesses.</h2>
			</div>
			<ul class="offers">
				<?php foreach ($offers as $o): ?>
				<li class="offer">
					<img src="<?php echo asset_url('images/offers/'.$o[0]); ?>" alt="" width="350" height="263" loading="lazy">
					<div><h3><?php echo $o[1]; ?></h3><p><?php echo html_escape($o[2]); ?></p></div>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- About -->
	<section class="section section--paper2" id="about" aria-labelledby="about-title">
		<div class="container about">
			<div class="about__copy">
				<p class="eyebrow">Who we are</p>
				<h2 id="about-title" class="h-display mt-2">We're SiliwangiDev.</h2>
				<p>We are geeks: nimble, open to a challenge, focused on the product, a little bit naive — and we love our clients.</p>
				<p>We have a solid technology platform and a ton of ideas to bring your business to market, whether you need a first website, a redesign or a project finished before the deadline.</p>
			</div>
			<figure class="quote">
				<?php echo icon('quote'); ?>
				<blockquote><p>Move fast and break things. Unless you are breaking stuff, you are not moving fast enough.</p></blockquote>
				<figcaption>
					<footer>— Mark Zuckerberg</footer>
					<a href="https://www.youtube.com/watch?v=JGwWNGJdvx8" target="_blank" rel="noopener"><?php echo icon('play'); ?> Watch our intro video<span class="sr-only"> (YouTube, opens in a new tab)</span></a>
				</figcaption>
			</figure>
		</div>
	</section>

	<!-- Team -->
	<section class="section" id="team" aria-labelledby="team-title">
		<div class="container">
			<div class="section-head">
				<p class="eyebrow">Our team</p>
				<h2 id="team-title">The people who do the work.</h2>
			</div>
			<ul class="team">
				<?php foreach ($team as $m): ?>
				<li class="member">
					<img src="<?php echo asset_url('images/Team/'.$m[0]); ?>" alt="Portrait of <?php echo $m[1]; ?>" width="540" height="540" loading="lazy">
					<h3><?php echo $m[1]; ?></h3>
					<p class="member__role"><?php echo $m[2]; ?></p>
					<p><?php echo html_escape($m[3]); ?></p>
				</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<!-- Clients -->
	<section class="section section--paper2 section--tight" aria-labelledby="clients-title">
		<div class="container clients">
			<h2 id="clients-title" class="eyebrow">Brands we've worked with</h2>
			<ul>
				<li><img src="<?php echo asset_url('images/clients/nokia-logo.png'); ?>" alt="Nokia" width="170" height="100" loading="lazy"></li>
				<li><img src="<?php echo asset_url('images/clients/lumia-logo.png'); ?>" alt="Lumia" width="170" height="100" loading="lazy"></li>
				<li><img src="<?php echo asset_url('images/clients/samsung-logo.png'); ?>" alt="Samsung" width="170" height="100" loading="lazy"></li>
				<li><img src="<?php echo asset_url('images/clients/ms.png'); ?>" alt="Microsoft" width="170" height="100" loading="lazy"></li>
			</ul>
		</div>
	</section>

	<!-- Contact -->
	<section class="section" id="contact" aria-labelledby="contact-title">
		<div class="container">
			<div class="cta-band cta-band--spaced">
				<div><h2>Have an idea?</h2><p>We are here to help you build it — tell us what you need.</p></div>
				<a class="btn btn--dark btn--lg" href="#fname">Get in touch <?php echo icon('arrow-right'); ?></a>
			</div>
			<div class="section-head section-head--split">
				<div>
					<p class="eyebrow">Contact</p>
					<h2 id="contact-title" class="mt-2">Say hello.</h2>
				</div>
				<p>A question, a website problem or a whole new project — drop us a message and we'll reply within 24 hours.</p>
			</div>
			<div class="contact">
				<?php $this->load->view('partials/contact_form'); ?>
				<?php $this->load->view('partials/contact_details'); ?>
			</div>
		</div>
	</section>
</main>

<dialog class="dialog project-dialog" id="project-dialog" aria-labelledby="project-dialog-title">
	<div class="dialog__inner">
		<div class="dialog__head">
			<div>
				<p class="eyebrow" data-project-cat></p>
				<h2 class="dialog__title mt-2" id="project-dialog-title" data-project-title></h2>
			</div>
			<button type="button" class="dialog__close" data-dialog-close aria-label="Close"><?php echo icon('close'); ?></button>
		</div>
		<img data-project-img alt="">
		<p class="muted" data-project-desc></p>
		<div class="dialog__actions">
			<a class="btn btn--primary" data-project-link href="#" target="_blank" rel="noopener">Visit project <?php echo icon('external'); ?></a>
			<button type="button" class="btn" data-dialog-close>Close</button>
		</div>
	</div>
</dialog>
<?php $this->load->view('partials/footer', compact('nav_current')); ?>
