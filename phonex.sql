DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8_unicode_ci NOT NULL,
  `role` ENUM('admin', 'user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

LOCK TABLES `users` WRITE;

INSERT INTO `users` VALUES (6,'Student','student@cit.ctu.edu.vn','$2y$10$Use.MHRzGdW3IVu0dqVNT.Wnmibj0eNPr8q7RFlclQlbAWNUQtvPu','admin','2016-10-08 15:20:51','2016-10-08 15:20:51');

UNLOCK TABLES;

-- Tạo bảng brands
DROP TABLE IF EXISTS `brands`;
CREATE TABLE `brands` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `image` VARCHAR(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Đường dẫn hình ảnh thương hiệu',
  `name` VARCHAR(255) COLLATE utf8_unicode_ci NOT NULL UNIQUE COMMENT 'Tên thương hiệu',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

DROP TABLE IF EXISTS `phones`;
CREATE TABLE `phones` (
  `id` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Tên điện thoại',
  `brand_id` INT(10) UNSIGNED NOT NULL COMMENT 'Mã thương hiệu',
  `price` DECIMAL(10,2) NOT NULL COMMENT 'Giá điện thoại',
  `stock` INT(10) UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Số lượng tồn kho',
  `discount_percent` TINYINT(3) UNSIGNED DEFAULT 0 COMMENT 'Phần trăm giảm giá',
  `image` VARCHAR(255) COLLATE utf8_unicode_ci DEFAULT NULL COMMENT 'Đường dẫn hình ảnh',
  `origin` VARCHAR(100) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Xuất xứ',
  `release_date` DATE NOT NULL COMMENT 'Thời điểm ra mắt',
  `warranty` VARCHAR(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Thời gian bảo hành',
  `processor` VARCHAR(100) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Chip xử lý',
  `storage` VARCHAR(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Dung lượng bộ nhớ',
  `color` VARCHAR(100) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Màu sắc',
  `screen_size` FLOAT NOT NULL COMMENT 'Kích thước màn hình (inch)',
  `screen_technology` VARCHAR(100) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Công nghệ màn hình',
  `resolution` VARCHAR(50) COLLATE utf8_unicode_ci NOT NULL COMMENT 'Độ phân giải màn hình',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Ngày thêm vào hệ thống',
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Ngày cập nhật gần nhất',
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_phones_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;