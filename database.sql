-- =============================================
-- PAPWENS DATABASE SETUP
-- Import file ini di phpMyAdmin Rumahweb
-- =============================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- MENU ITEMS
CREATE TABLE IF NOT EXISTS `papwens_menu_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` varchar(255) NOT NULL,
  `numeric_price` int(11) NOT NULL,
  `category` varchar(255) NOT NULL,
  `image` text NOT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `papwens_menu_items` (`name`, `description`, `price`, `numeric_price`, `category`, `image`, `badge`, `stock`) VALUES
('Butter Croissant', 'Classic French pastry with flaky, buttery layers.', 'Rp 25.000', 25000, 'Pastry', 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?auto=format&fit=crop&q=80', 'Best Seller', 100),
('Almond Chocolate', 'Twice-baked croissant topped with toasted almonds.', 'Rp 32.000', 32000, 'Pastry', 'https://images.unsplash.com/photo-1549586118-a6b107e3a985?auto=format&fit=crop&q=80', NULL, 100),
('Signature Latte', 'Smooth espresso with velvety steamed milk.', 'Rp 28.000', 28000, 'Coffee', 'https://images.unsplash.com/photo-1511920170033-f8396924c648?auto=format&fit=crop&q=80', 'Must Try', 100),
('Matcha Espresso', 'Premium matcha with a shot of rich espresso.', 'Rp 35.000', 35000, 'Coffee', 'https://images.unsplash.com/photo-1536514498073-50e69d39c6cf?auto=format&fit=crop&q=80', NULL, 100),
('Strawberry Mojito', 'Refreshing sparkling water with fresh strawberries and mint.', 'Rp 30.000', 30000, 'Non-Coffee', 'https://images.unsplash.com/photo-1606922572166-4191632734a7?auto=format&fit=crop&q=80', NULL, 100),
('Artisan Sourdough', 'Handcrafted sourdough loaf, cold-fermented for 48 hours.', 'Rp 45.000', 45000, 'Bread', 'https://images.unsplash.com/photo-1585478259715-876a6a81fa08?auto=format&fit=crop&q=80', NULL, 100);

-- GALLERY
CREATE TABLE IF NOT EXISTS `papwens_gallery_images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL DEFAULT 'Untitled',
  `category` varchar(255) NOT NULL DEFAULT 'Other',
  `url` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `papwens_gallery_images` (`title`, `category`, `url`) VALUES
('Interior Vibe', 'Ambiance', 'https://images.unsplash.com/photo-1554118811-1e0d58224f24?auto=format&fit=crop&q=80'),
('Fresh Baked', 'Pastry', 'https://images.unsplash.com/photo-1608198093002-ad4e005484ec?auto=format&fit=crop&q=80'),
('Morning Coffee', 'Coffee', 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?auto=format&fit=crop&q=80'),
('Croissant Magic', 'Pastry', 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&q=80');

-- TESTIMONIALS
CREATE TABLE IF NOT EXISTS `papwens_testimonials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `text` text NOT NULL,
  `stars` int(11) NOT NULL DEFAULT 5,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `papwens_testimonials` (`name`, `text`, `stars`) VALUES
('Sarah M.', 'The best croissants I have ever had outside of Paris! The layers are perfectly flaky. Very recommended!', 5),
('Budi T.', 'Tempatnya cozy banget buat kerja atau nongkrong. Kopi signature-nya juara, pelayanannya juga ramah.', 5),
('Amanda P.', 'Always my go-to place for weekend brunch. Don\'t miss out on their almond chocolate croissants!', 5);

-- CONTACTS
CREATE TABLE IF NOT EXISTS `papwens_contacts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `address` text NOT NULL,
  `whatsapp` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `social_media` text DEFAULT NULL,
  `maps_embed` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `papwens_contacts` (`address`, `whatsapp`, `email`, `social_media`, `maps_embed`) VALUES
('Jl. Katamso No.31, Bandung, Jawa Barat 40132', '6281323331212', 'hello@papwens.com', '[{"id":"1","platform":"Instagram","url":"https://www.instagram.com/papwens/"},{"id":"2","platform":"Facebook","url":""}]', '');

-- SETTINGS
CREATE TABLE IF NOT EXISTS `papwens_settings` (
  `key` varchar(255) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT IGNORE INTO `papwens_settings` (`key`, `value`) VALUES
('web_settings', '{"siteName":"PAPWENS","contactTitle":"Craving Something Delicious?","contactSubtitle":"Pesan langsung via WhatsApp atau kunjungi kami di Jl. Katamso No.31. Kami siap menyajikan yang terbaik untuk Anda.","footerQuote":"Good food is the foundation of genuine happiness."}'),
('store_status', 'open');

-- ORDERS
CREATE TABLE IF NOT EXISTS `papwens_orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `service_type` varchar(50) NOT NULL,
  `birth_date` varchar(10) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `payment_method` varchar(50) NOT NULL DEFAULT 'QRIS',
  `payment_proof` text DEFAULT NULL,
  `items` text NOT NULL,
  `total_price` int(11) NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Pending',
  `created_at` text NOT NULL,
  `completed_at` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- NEWSLETTER
CREATE TABLE IF NOT EXISTS `papwens_newsletter` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `created_at` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS = 1;
