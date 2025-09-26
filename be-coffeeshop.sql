-- Membuat database jika belum ada
CREATE DATABASE IF NOT EXISTS be-coffeeshop;

-- Menggunakan database
USE be-coffeeshop;

-- Hapus tabel 'products' jika sudah ada (untuk menghindari error saat impor ulang)
DROP TABLE IF EXISTS `products`;

-- Membuat tabel 'products'
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(255) NOT NULL,
  `category` enum('Coffee','Non-Coffee','Snack') NOT NULL,
  `availability` varchar(100) NOT NULL COMMENT 'Contoh: Dine-in,Takeaway',
  `size` enum('Small','Medium','Large') NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
