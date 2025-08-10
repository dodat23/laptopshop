-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th8 10, 2025 lúc 09:27 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `laptopshop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Office Laptop'),
(2, 'Gaming Laptop'),
(3, 'Graphic Design Laptop'),
(4, 'Accessories');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `total_amount` int(11) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_amount`, `status`, `created_at`) VALUES
(3, 3, 5200000, 'completed', '2025-08-07 06:57:55'),
(4, 4, 226480000, 'completed', '2025-08-07 07:09:26'),
(5, 5, 8000000, 'completed', '2025-08-10 07:14:35');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`) VALUES
(1, 3, 33, 1, 600000),
(2, 3, 32, 1, 250000),
(3, 3, 31, 1, 850000),
(4, 3, 30, 1, 3500000),
(5, 4, 20, 1, 49990000),
(6, 4, 22, 1, 45000000),
(7, 4, 16, 3, 19500000),
(8, 4, 21, 1, 38000000),
(9, 4, 7, 1, 16000000),
(10, 4, 4, 1, 18990000),
(11, 5, 31, 1, 850000),
(12, 5, 32, 1, 250000),
(13, 5, 33, 1, 600000),
(14, 5, 30, 1, 3500000),
(15, 5, 29, 1, 2800000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `price` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `image`, `price`, `description`, `created_at`) VALUES
(4, 'Laptop HP Pavilion Aero 13', 1, 'uploads/689447018dad5_hp-pavilion-aero-13-be0229au-64u91pa-5.webp', 18990000, 'Laptop mỏng nhẹ, hiệu năng ổn định cho công việc văn phòng, pin lâu.', '2025-08-07 06:11:36'),
(5, 'Laptop Dell Inspiron 14', 1, 'uploads/6894471b51d88_48801_', 17500000, 'Thiết kế sang trọng, màn hình đẹp, phù hợp cho sinh viên và dân văn phòng.', '2025-08-07 06:11:36'),
(6, 'Laptop Asus Zenbook 14', 1, 'uploads/689447354497a_asus-zenbook-14-oled-ux3405-man-hinh-47f97a2b-c7ea-424e-a585-d065481b82cf.webp', 21500000, 'Hiệu năng mạnh mẽ, màn hình OLED sắc nét, vỏ kim loại cao cấp.', '2025-08-07 06:11:36'),
(7, 'Laptop Lenovo ThinkPad E14', 1, 'uploads/6894498864125_images (4).jfif', 16000000, 'Độ bền cao, bàn phím gõ êm, bảo mật tốt, lựa chọn hàng đầu cho doanh nghiệp.', '2025-08-07 06:11:36'),
(8, 'Laptop Acer Aspire 5', 1, 'uploads/689448fd64be6_text_ng_n_1__4_31.webp', 13000000, 'Cấu hình mạnh trong tầm giá, màn hình lớn, phù hợp cho nhiều nhu cầu.', '2025-08-07 06:11:36'),
(9, 'Laptop LG Gram 17', 1, 'uploads/689448e5c5873_images (3).jfif', 29990000, 'Mỏng nhẹ bất ngờ với màn hình 17 inch, thời lượng pin cực khủng.', '2025-08-07 06:11:36'),
(10, 'Laptop MSI Modern 14', 1, 'uploads/689448a92a9f0_msi_ee7b9d8953634e5eaa1d3b34b082db1d_1024x1024.png', 14500000, 'Thiết kế hiện đại, cấu hình mạnh mẽ, phù hợp cho cả học tập và làm việc.', '2025-08-07 06:11:36'),
(11, 'Laptop Microsoft Surface Pro 9', 1, 'uploads/68944879b443b_moi-100-microsoft-surface-pro-9-4252-5.jpg', 25000000, 'Thiết bị 2 trong 1 linh hoạt, hiệu năng mạnh mẽ.', '2025-08-07 06:11:36'),
(12, 'Laptop Asus ROG Strix G15', 2, 'uploads/689448413bb54_images (4).jfif', 28990000, 'Hiệu năng đỉnh cao với CPU AMD Ryzen và GPU NVIDIA RTX, màn hình 144Hz.', '2025-08-07 06:11:36'),
(13, 'Laptop Acer Nitro 5', 2, 'uploads/689448277b63b_vbpz7rhu-989-acer-nitro-5-an515-57-core-i5-11400h-8gb-512gb-rtx-1650-15-fhd-ips-144hz.jpg', 20500000, 'Cấu hình gaming mạnh mẽ, tản nhiệt hiệu quả, thiết kế hầm hố.', '2025-08-07 06:11:36'),
(14, 'Laptop Dell G15', 2, 'uploads/6894480dbef53_dell-gaming-g15-phong-cach-thiet-ke-_1920x1080-800-resize.jpg', 22000000, 'Thiết kế tối giản, hiệu năng ổn định, phù hợp với các game thủ.', '2025-08-07 06:11:36'),
(15, 'Laptop MSI Katana GF66', 2, 'uploads/689447f167c7d__0000_21405_laptop_msi_katana_gf66_11u_1__1_1_1.webp', 24000000, 'Thiết kế lấy cảm hứng từ thanh kiếm Katana, hiệu năng mạnh mẽ, màn hình 144Hz.', '2025-08-07 06:11:36'),
(16, 'Laptop HP Victus 16', 2, 'uploads/689447b93f1d0_hp-gaming-victus-16-e0175ax-r5-4r0u8pa-600x600.jpg', 19500000, 'Thiết kế đơn giản, hiệu năng tốt trong tầm giá, màn hình lớn 16 inch.', '2025-08-07 06:11:36'),
(17, 'Laptop Lenovo Legion 5', 2, 'uploads/6894479ceb039_laptop-gaming-lenovo-legion-5-r7000_c2302c0c6bc54127b106d604f3caaf1a.png', 27000000, 'Hiệu năng mạnh mẽ, tản nhiệt cực tốt, bàn phím chất lượng cao.', '2025-08-07 06:11:36'),
(18, 'Laptop Gigabyte G5', 2, 'uploads/6894476a1447a_621dad2de1cd3eeb14fa0827.jfif', 18000000, 'Cấu hình tốt, phù hợp cho các tựa game eSports và làm việc.', '2025-08-07 06:11:36'),
(19, 'Laptop Razer Blade 15', 2, 'uploads/689446e784653_images (3).jfif', 55000000, 'Laptop gaming cao cấp, thiết kế mỏng nhẹ, hiệu năng mạnh mẽ.', '2025-08-07 06:11:36'),
(20, 'Laptop MacBook Pro 14 M2 Pro', 3, 'uploads/689446d0690cf_ezgif-com-gif-maker-af0cbbbd-5b60-4b12-84be-d58584be752e.jpg', 49990000, 'Chip M2 Pro mạnh mẽ, màn hình Liquid Retina XDR, tối ưu cho công việc sáng tạo.', '2025-08-07 06:11:37'),
(21, 'Laptop Dell XPS 15', 3, 'uploads/689446a952c73_9530-1.jpg', 38000000, 'Thiết kế sang trọng, màn hình OLED tuyệt đẹp, hiệu năng xử lý đồ họa mạnh mẽ.', '2025-08-07 06:11:37'),
(22, 'Laptop HP ZBook Studio G9', 3, 'uploads/68944693b3086_hp-zbook-studio-16-g9-2022-2mobile.jpg', 45000000, 'Máy trạm di động, hiệu năng cực cao, chuyên dụng cho đồ họa và kiến trúc.', '2025-08-07 06:11:37'),
(23, 'Laptop Acer ConceptD 3 Ezel', 3, 'uploads/6894466919abd_56765_conceptd_3_ezel__15_.png', 32000000, 'Màn hình xoay gập linh hoạt, độ chính xác màu cao, tối ưu cho nghệ sĩ.', '2025-08-07 06:11:37'),
(24, 'Laptop MSI Creator Z16', 3, 'uploads/6894465040bad_msi-creator-z16-a12uet-i7-036vn-200322-110544-600x600.jpg', 41000000, 'Hiệu năng mạnh mẽ, màn hình cảm ứng, thiết kế chuyên nghiệp.', '2025-08-07 06:11:37'),
(25, 'Laptop Microsoft Surface Studio Laptop', 3, 'uploads/68944636d50b7_Surface-laptop-Studio-avt.png', 35000000, 'Thiết kế độc đáo với màn hình trượt, phù hợp cho họa sĩ, thiết kế.', '2025-08-07 06:11:37'),
(26, 'Laptop Asus ProArt Studiobook Pro', 3, 'uploads/6894460e4ac51_asus-proart-studiobook-pro-17-w700g1t-av046t_648f224983354512a8c30fc20156723a.png', 50000000, 'Màn hình OLED chuyên nghiệp, hiệu năng mạnh mẽ, tản nhiệt tốt.', '2025-08-07 06:11:37'),
(27, 'Chuột Gaming Logitech G502 HERO', 4, 'uploads/689445e985f9b_chuot-gaming-logitech-high-performance-hero-g502-2.webp', 1200000, 'Chuột gaming cao cấp, cảm biến HERO 25K, 11 nút lập trình.', '2025-08-07 06:11:37'),
(28, 'Bàn phím cơ Razer BlackWidow V3', 4, 'uploads/689445cf94d8a_Razer-BlackWidow-V3-Mini-HyperSpeed-Yellow-Switch-3.jpg', 2500000, 'Bàn phím cơ gaming với switch Razer Green, đèn RGB Chroma.', '2025-08-07 06:11:37'),
(29, 'Tai nghe HyperX Cloud Alpha S', 4, 'uploads/689445b7c0010_hyperx_cloud_alpha_s_blackblue_1_main.webp', 2800000, 'Tai nghe gaming với âm thanh vòm 7.1, đệm tai êm ái.', '2025-08-07 06:11:37'),
(30, 'SSD Samsung 970 EVO Plus 1TB', 4, 'uploads/689445a144a35_g-ssd-samsung-970-evo-plus-1tb-pcie-nvme-v-nand-m.2-2280-mz-v7s1t0bw-3_17e0b5c6943740af8c66899eaa656667_master.jpg', 3500000, 'Ổ cứng SSD M.2 NVMe, tốc độ đọc/ghi siêu nhanh, dung lượng 1TB.', '2025-08-07 06:11:37'),
(31, 'Ram Kingston Fury 8GB DDR4 3200MHz', 4, 'uploads/6894456b5fed0_fury-beast-ddr4-black-02-068f083e-092e-4837-8fcb-d1b68411d01f-26381616-c8af-4971-977d-6ed14887ce4a-jpg-v-1695052993167.webp', 850000, 'Thanh RAM 8GB tốc độ 3200MHz, tăng tốc hiệu suất máy tính.', '2025-08-07 06:11:37'),
(32, 'Tấm lót chuột Logitech G240', 4, 'uploads/689444ffc6205_LOGITECH_AURORA_HONG.jpg', 250000, 'Tấm lót chuột kích thước lớn, bề mặt tối ưu cho cảm biến.', '2025-08-07 06:11:37'),
(33, 'Đế tản nhiệt laptop Cooler Master', 4, 'uploads/689444a7e05b8_46202_de-lam-mat-laptop-cooler-master---x-slim-xslim-ii_1.jpg', 600000, 'Đế tản nhiệt với quạt lớn, giúp giảm nhiệt độ hiệu quả cho laptop.', '2025-08-07 06:11:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone_number`, `address`, `password`, `role`, `created_at`) VALUES
(2, 'Admin Cửa Hàng', 'admin@laptopshop.com', '0398438013', 'Hà Nội', '$2y$10$F3HKqd4eR9Wea6.QnrcE6OerEYxJIpSUSlmilAJMWXEqh7/lKDIey', 'admin', '2025-08-07 05:49:23'),
(3, 'Đạt', 'dat411@gmail.com', '0988888999', 'Hà Nội', '$2y$10$yrdVq.jmlLvfYjl6mi37N.mLHd3nnVd2niqY08L7oQO/RAC87C0pu', 'customer', '2025-08-07 06:55:19'),
(4, 'Hiền', 'dodat052303@gmail.com', '0988888777', 'Hà Nam', '$2y$10$3dmFsybVvR.uCTHh049zvOaR4S5.45Ccw5ujMd1jw2qNzvuhXOzt.', 'customer', '2025-08-07 07:08:45'),
(5, 'Thanh Hien', 'tranthanhhien@gmail.com', '0398438013', 'Van Tien Dung -  Ha NOi', '$2y$10$jki0.KBSnRXwgbT06xh6sO09s327ENX0ehGRM7EQa292YPwu0lD0W', 'customer', '2025-08-10 06:33:26');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_user` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_category` (`category_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_product_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
