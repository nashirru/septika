ALTER TABLE products
ADD COLUMN has_box TINYINT(1) DEFAULT 0,
ADD COLUMN box_price DECIMAL(10,2) DEFAULT 0,
ADD COLUMN box_image VARCHAR(255) NULL,
ADD COLUMN has_wood_packing TINYINT(1) DEFAULT 0,
ADD COLUMN wood_price DECIMAL(10,2) DEFAULT 0,
ADD COLUMN wood_capacity INT DEFAULT 10,
ADD COLUMN wood_image VARCHAR(255) NULL;


-- Menambahkan kolom is_featured untuk menandai produk pilihan
ALTER TABLE products ADD COLUMN is_featured TINYINT(1) DEFAULT 0;

-- (Opsional) Set beberapa produk lama menjadi featured agar home tidak kosong
UPDATE products SET is_featured = 1 ORDER BY id DESC LIMIT 4;


-- Ubah kolom user_id menjadi NULLABLE (boleh kosong)
ALTER TABLE `orders` MODIFY `user_id` int(11) NULL;

-- Tambahkan kolom email setelah shipping_address untuk menyimpan email tamu
ALTER TABLE `orders` ADD `guest_email` varchar(150) AFTER `shipping_address`;

-- Menambahkan kolom email ke tabel users
ALTER TABLE `users` ADD `email` varchar(150) NULL AFTER `username`;

-- (Opsional) Memastikan kolom guest_email juga ada di orders jika belum
ALTER TABLE `orders` ADD COLUMN IF NOT EXISTS `guest_email` varchar(150) AFTER `shipping_address`;


-- Tabel untuk Hero Banner
CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(255) NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Testimoni
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) DEFAULT 'Customer',
  `image` varchar(255) NOT NULL,
  `content` text,
  `created_at` timestamp DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk Custom Showcase (Souvenir Custom)
CREATE TABLE IF NOT EXISTS `custom_showcases` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `link` varchar(100) DEFAULT '#',
  `sort_order` int(11) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Menambahkan kolom minimal pembelian (default 1)
ALTER TABLE `products` ADD COLUMN `min_order` INT(11) DEFAULT 1 AFTER `price`;

-- Pastikan kolom wood_image sudah ada (berdasarkan skema lama sepertinya sudah, tapi ini untuk memastikan)
-- Jika error "Duplicate column name", abaikan saja.
ALTER TABLE `products` MODIFY COLUMN `wood_image` VARCHAR(255) DEFAULT NULL;

-- Memastikan kolom is_featured siap digunakan untuk toggle
ALTER TABLE `products` MODIFY COLUMN `is_featured` TINYINT(1) DEFAULT 0;


-- Masukkan key default untuk Footer & Settings jika belum ada
INSERT INTO settings (setting_key, setting_value) VALUES 
('site_tagline', 'Souvenir unik untuk momen tak terlupakan.'),
('admin_status', 'Online & Siap Packing'),
('admin_status_color', 'success'), -- success (hijau), warning (kuning), danger (merah)
('op_hours_weekdays', '09:00 - 17:00'),
('op_hours_weekend', 'Libur (Slow Respon)'),
('address_full', 'Jalan Kenangan No. 12, Kota Harapan, Jawa Timur'),
('social_shopee', 'https://shopee.co.id/septika'),
('social_instagram', 'https://instagram.com/septika'),
('social_tiktok', 'https://tiktok.com/@septika'),
('contact_phone', '6281234567890'),
('admin_1_name', 'Admin Sales'),
('admin_1_phone', '6281234567890'),
('admin_2_name', 'Admin Komplain'),
('admin_2_phone', '6289876543210')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- Tambahkan Key baru untuk pengaturan About Us
-- Jalankan perintah ini di PHPMyAdmin pada tab SQL

INSERT IGNORE INTO settings (setting_key, setting_value) VALUES 
('about_img_1', 'https://images.unsplash.com/photo-1596451190630-186aff535bf2?w=500&q=80'),
('about_img_2', 'https://images.unsplash.com/photo-1602143407151-11115cd4e69b?w=500&q=80'),
('about_gallery_1', 'https://images.unsplash.com/photo-1577937927133-66ef06acdf18?w=400&q=80'),
('about_gallery_2', 'https://images.unsplash.com/photo-1513201099705-a9746e1e201f?w=400&q=80'),
('about_founder_img', 'https://source.unsplash.com/random/100x100/?woman,portrait'),
('about_title', 'Lebih Dari Sekadar<br>Wadah Minum.'),
('about_desc', 'Di Septika, kami percaya bahwa setiap benda memiliki nyawa ketika disentuh dengan ketulusan.'),
('about_quote', 'Kami tidak mengirimkan paket, kami mengirimkan kebahagiaan.'),
('about_founder', 'Septika'),
('about_story', 'Pernahkah Anda menerima souvenir yang akhirnya hanya tersimpan di gudang? Kami pernah...');