CREATE DATABASE IF NOT EXISTS `tgdd_demo` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tgdd_demo`;

CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `price` bigint(20) NOT NULL,
  `old_price` bigint(20) DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `description` text,
  `image_url` varchar(255) DEFAULT NULL,
  `badge` varchar(50) DEFAULT NULL,
  `rating` int(1) DEFAULT 5,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender` varchar(100) NOT NULL,
  `receiver` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `products` (`id`, `name`, `price`, `old_price`, `category`, `description`, `image_url`, `badge`, `rating`) VALUES
(1, 'Điện thoại iPhone 15 Pro Max 256GB', 34990000, 38990000, 'phone', 'iPhone 15 Pro Max. Thiết kế titan tuyệt đẹp, nay bền bỉ hơn và nhẹ hơn bao giờ hết.', 'https://cdn.tgdd.vn/Products/Images/42/299033/iphone-15-pro-max-blue-thumbnew-600x600.jpg', 'Giảm sốc', 5),
(2, 'Samsung Galaxy S24 Ultra 5G 256GB', 33990000, 37990000, 'phone', 'Galaxy AI is here. Trải nghiệm quyền năng công nghệ hoàn toàn mới.', 'https://cdn.tgdd.vn/Products/Images/42/307174/samsung-galaxy-s24-ultra-thumb-den-600x600.jpg', 'Mới', 4),
(3, 'Laptop Apple MacBook Air 13 inch M1 2020', 18490000, 22990000, 'laptop', 'MacBook Air M1 mỏng nhẹ, pin trâu, đáp ứng hoàn hảo nhu cầu làm việc.', 'https://cdn.tgdd.vn/Products/Images/44/231244/macbook-air-m1-2020-gray-600x600.jpg', 'Bán chạy', 5),
(4, 'Tai nghe Bluetooth AirPods Pro (2nd Gen) MagSafe', 5990000, 6990000, 'accessory', 'Chống ồn chủ động xuất sắc, âm thanh không gian cá nhân hóa.', 'https://cdn.tgdd.vn/Products/Images/54/236016/airpods-pro-2nd-gen-thumb-600x600.jpg', '', 4),
(5, 'Đồng hồ thông minh Apple Watch SE 2022 40mm', 5990000, 7490000, 'watch', 'Đồng hồ thông minh theo dõi sức khỏe và kết nối mọi lúc mọi nơi.', 'https://cdn.tgdd.vn/Products/Images/7077/289621/apple-watch-se-2022-40mm-thumb-600x600.jpg', 'Giảm 20%', 5),
(6, 'Tablet iPad 10 WiFi 64GB', 10490000, 12990000, 'tablet', 'iPad 10 với màu sắc rực rỡ, màn hình Liquid Retina sắc nét.', 'https://cdn.tgdd.vn/Products/Images/522/248096/ipad-10-wifi-64gb-thumb-600x600.jpg', 'Sinh viên giảm thêm', 4),
(7, 'Laptop Dell Inspiron 15 3520 i5', 15990000, 18990000, 'laptop', 'Laptop Dell Inspiron 15 3520 với cấu hình mạnh mẽ, phù hợp cho công việc và học tập.', 'https://cdn.tgdd.vn/Products/Images/44/302104/dell-inspiron-15-3520-i5-1335u4u120w-thumb-600x600.jpg', 'Giảm giá', 4),
(8, 'Điện thoại Xiaomi Redmi Note 13 Pro 5G', 8990000, 10990000, 'phone', 'Xiaomi Redmi Note 13 Pro 5G với camera 200MP, pin 5000mAh.', 'https://cdn.tgdd.vn/Products/Images/42/309816/xiaomi-redmi-note-13-pro-5g-thumb-600x600.jpg', 'Hot', 4),
(9, 'Tai nghe Sony WH-1000XM5', 8990000, 10990000, 'accessory', 'Tai nghe chống ồn Sony WH-1000XM5 với chất lượng âm thanh tuyệt vời.', 'https://cdn.tgdd.vn/Products/Images/54/294105/sony-wh-1000xm5-thumb-600x600.jpg', '', 5),
(10, 'Đồng hồ Samsung Galaxy Watch 6', 4990000, 5990000, 'watch', 'Đồng hồ thông minh Samsung Galaxy Watch 6 với nhiều tính năng sức khỏe.', 'https://cdn.tgdd.vn/Products/Images/7077/309729/samsung-galaxy-watch-6-40mm-thumb-600x600.jpg', 'Mới ra mắt', 4);
