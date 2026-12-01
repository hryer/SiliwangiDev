-- SiliwangiDev demo schema + seed data.
-- Schema reconstructed from main_db.sql (removed from the repo in 9b0034f),
-- converted to utf8mb4 and filled with demo content.
-- Demo admin: demo / demo1234 (bcrypt). The other users have random passwords.

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `admin_tbl`;
CREATE TABLE `admin_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `role` varchar(20) NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(18) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admin_tbl` (`id`, `role`, `name`, `username`, `password`) VALUES
(1, 'admin', 'Harry Ermawan', 'harry', '$2y$10$rikOtcAJXubou5QFmrj0pegGZWo6axWgku8VaXCEl.Ff086VVeIK6'),
(2, 'editor', 'Shim Ermawan', 'shim', '$2y$10$iWeU3.4zrFEP.m3ta1tp0.NNzgc6Gl/RnJ8elhuF4o4y9ITbYFwzG'),
(3, 'admin', 'Demo Admin', 'demo', '$2y$10$2DceJxDgLCTuXnlSsNELn.JnXSiI2.Mjt8JhmCJR5wg9ve4yphd7W');

DROP TABLE IF EXISTS `blog_tbl`;
CREATE TABLE `blog_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `desc` text NOT NULL,
  `img` varchar(100) NOT NULL DEFAULT '',
  `pubdate` date NOT NULL,
  `created` date NOT NULL,
  `modified` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_tbl` (`id`, `title`, `slug`, `desc`, `img`, `pubdate`, `created`, `modified`) VALUES
(1, 'Tutorial membuat website responsive', 'tutorial-membuat-website-responsive', 'A responsive website adapts its layout to every screen size. In this tutorial we build a simple landing page with Bootstrap 3: a fixed navbar, a full-screen slider, a portfolio carousel and a contact form.\n\nStart with the grid, then add media queries only where the grid is not enough.', '', '2017-10-02', '2017-10-01', '2017-10-02'),
(2, 'Membuat CMS sederhana dengan CodeIgniter', 'membuat-cms-sederhana-dengan-codeigniter', 'CodeIgniter keeps a small CMS easy to follow: one controller per admin section, one model per table and plain PHP views.\n\nThis post walks through the login, the project CRUD and the message inbox used on this site.', '', '2017-10-15', '2017-10-14', '2017-10-15'),
(3, 'Tips SEO untuk website bisnis', 'tips-seo-untuk-website-bisnis', 'Good titles, fast pages and real content still matter most. Describe each page honestly, compress your images and make the site work well on phones.', '', '2017-11-01', '2017-11-01', '2017-11-01');

DROP TABLE IF EXISTS `message_tbl`;
CREATE TABLE `message_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `message_tbl` (`id`, `name`, `email`, `phone`, `description`) VALUES
(1, 'Budi Santoso', 'budi@example.com', '081234567890', 'Halo, saya ingin membuat company profile untuk usaha katering saya. Berapa estimasi biayanya?'),
(2, 'Siti Rahma', 'siti.rahma@example.com', '082198765432', 'Apakah bisa sekalian dibuatkan toko online dengan pembayaran transfer bank?'),
(3, 'Andi Wijaya', 'andi.w@example.com', '085711223344', 'Website kami sudah ada, tapi tampilannya belum responsive di HP. Bisa dibantu redesign?'),
(4, 'Dewi Lestari', 'dewi@example.com', '087855512345', 'Mohon info paket SEO bulanan untuk website klinik kecantikan.'),
(5, 'Rizky Pratama', 'rizky@example.com', '081311119999', 'Saya tertarik dengan template admin responsive di portfolio. Apakah bisa dipakai untuk aplikasi internal?');

DROP TABLE IF EXISTS `projects_tbl`;
CREATE TABLE `projects_tbl` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(250) NOT NULL,
  `category` varchar(250) NOT NULL,
  `author` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(250) NOT NULL,
  `link` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `projects_tbl` (`id`, `title`, `category`, `author`, `description`, `image`, `link`) VALUES
(1, 'Business Company Profile', 'Fullstack', 'Harry Ermawan', 'Business Company Profile built using PHP Native and HTML5&CSS3', 'project-1.jpg', 'https://github.com/hryer'),
(2, 'Responsive Admin Template', 'Web Design', 'Harry Ermawan', 'Responsive Design for Admin built using Bootstrap, JQuery, JS, Html5, and css3', 'project-2.jpg', 'https://github.com/hryer'),
(3, 'Online Store Catalog', 'Web Programming', 'Harry Ermawan', 'Product catalog with cart and order management built with CodeIgniter and MySQL', 'project-3.jpg', 'https://github.com/hryer'),
(4, 'Clinic Landing Page', 'SEO', 'Shim Ermawan', 'Fast landing page with on-page SEO, structured data and Google Maps integration', 'project-4.jpg', 'https://github.com/hryer'),
(5, 'Creative Agency Showcase', 'Web Design', 'Shim Ermawan', 'One-page portfolio with parallax sections, carousel and lightbox gallery', 'project-5.jpg', 'https://github.com/hryer'),
(6, 'SiliwangiDev CMS', 'Fullstack', 'Harry Ermawan', 'This site: CodeIgniter CMS to manage projects and contact messages', 'project-6.jpg', 'https://github.com/hryer/SiliwangiDev');

SET FOREIGN_KEY_CHECKS = 1;
