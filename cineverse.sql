-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 28, 2026 lúc 03:10 PM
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
-- Cơ sở dữ liệu: `cineverse`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `auth_attempts`
--

CREATE TABLE `auth_attempts` (
  `attempt_key` varchar(64) NOT NULL,
  `attempts` int(11) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `auth_attempts`
--

INSERT INTO `auth_attempts` (`attempt_key`, `attempts`, `expires_at`) VALUES
('5db948677b4d530270a789cea77103978c4a82c24cc0f1ba459d43e11f416d00', 1, '2026-11-28 19:53:25');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `booked_seats`
--

CREATE TABLE `booked_seats` (
  `slot_key` varchar(100) NOT NULL,
  `seat` varchar(3) NOT NULL,
  `booking_id` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `bookings`
--

CREATE TABLE `bookings` (
  `id` varchar(40) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `movie_id` bigint(20) NOT NULL,
  `slot_key` varchar(100) NOT NULL,
  `status` varchar(30) NOT NULL,
  `total` int(11) NOT NULL,
  `data` longtext NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `movie_id`, `slot_key`, `status`, `total`, `data`, `created_at`) VALUES
('CVA31FE26AA4C5F07E68C3', 2, 1, '1|0|2026-11-10|09:00', 'Đã hủy', 437000, '{\"id\":\"CVA31FE26AA4C5F07E68C3\",\"movieId\":1,\"movieTitle\":\"Hành tinh cát\",\"cinema\":0,\"date\":\"2026-11-10\",\"time\":\"09:00\",\"seats\":[\"E7\"],\"combos\":[1,1,1],\"code\":\"\",\"userId\":2,\"name\":\"Nguyễn Hoàng Vũ\",\"email\":\"khach@cineverse.vn\",\"phone\":\"0328851734\",\"payment\":\"Thanh toán mô phỏng\",\"status\":\"Đã hủy\",\"created\":\"2026-11-10T07:39:56+07:00\",\"tickets\":110000,\"food\":327000,\"discount\":0,\"total\":437000}', '2026-11-10 07:39:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cinemas`
--

CREATE TABLE `cinemas` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cinemas`
--

INSERT INTO `cinemas` (`id`, `name`) VALUES
(0, 'Cineverse Vincom Đồng Khởi'),
(1, 'Cineverse Landmark 81'),
(2, 'Cineverse Đà Nẵng');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `combos`
--

CREATE TABLE `combos` (
  `id` int(11) NOT NULL,
  `name` varchar(80) NOT NULL,
  `description` varchar(150) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `combos`
--

INSERT INTO `combos` (`id`, `name`, `description`, `price`) VALUES
(0, 'Solo Night', '1 bắp lớn + 1 nước ngọt', 69000),
(1, 'Sweet Together', '1 bắp lớn + 2 nước ngọt', 99000),
(2, 'Family Time', '2 bắp lớn + 3 nước ngọt', 159000);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `favorites`
--

CREATE TABLE `favorites` (
  `user_id` bigint(20) NOT NULL,
  `movie_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies`
--

CREATE TABLE `movies` (
  `id` bigint(20) NOT NULL,
  `title` varchar(100) NOT NULL,
  `data` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movies`
--

INSERT INTO `movies` (`id`, `title`, `data`) VALUES
(1, 'Hành tinh cát', '{\"id\": 1, \"title\": \"Hành tinh cát\", \"genre\": \"Khoa học viễn tưởng\", \"duration\": 166, \"age\": \"T13\", \"director\": \"Denis Aurora\", \"description\": \"Một thông điệp từ hành tinh xa xôi đưa nhà thám hiểm trẻ vào hành trình băng qua những sa mạc bất tận. Giữa quyền lực và định mệnh, cậu phải lựa chọn tương lai của chính mình.\", \"rating\": 8.8, \"poster\": 0, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20H%C3%A0nh%20tinh%20c%C3%A1t\"}'),
(2, 'Dưới đáy đại dương', '{\"id\": 2, \"title\": \"Dưới đáy đại dương\", \"genre\": \"Phiêu lưu\", \"duration\": 124, \"age\": \"P\", \"director\": \"Linh Ocean\", \"description\": \"Theo chân đoàn thám hiểm khám phá thành phố bị lãng quên dưới đại dương, nơi mỗi bí mật đều có một cái giá.\", \"rating\": 8.4, \"poster\": 1, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20D%C6%B0%E1%BB%9Bi%20%C4%91%C3%A1y%20%C4%91%E1%BA%A1i%20d%C6%B0%C6%A1ng\"}'),
(3, 'Chuyến tàu đêm', '{\"id\": 3, \"title\": \"Chuyến tàu đêm\", \"genre\": \"Giật gân\", \"duration\": 118, \"age\": \"T18\", \"director\": \"Trần Minh\", \"description\": \"Một hành khách biến mất trên chuyến tàu cuối cùng. Khi đêm buông xuống, không ai còn có thể tin tưởng người bên cạnh.\", \"rating\": 8.1, \"poster\": 2, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20Chuy%E1%BA%BFn%20t%C3%A0u%20%C4%91%C3%AAm\"}'),
(4, 'Mùa hè rực rỡ', '{\"id\": 4, \"title\": \"Mùa hè rực rỡ\", \"genre\": \"Tình cảm\", \"duration\": 112, \"age\": \"T13\", \"director\": \"An Nhiên\", \"description\": \"Những người bạn gặp lại nhau trong mùa hè cuối cùng trước khi trưởng thành. Một câu chuyện ấm áp về tình bạn, ước mơ và những điều chưa kịp nói.\", \"rating\": 8.6, \"poster\": 3, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20M%C3%B9a%20h%C3%A8%20r%E1%BB%B1c%20r%E1%BB%A1\"}'),
(5, 'Thành phố ánh sáng', '{\"id\": 5, \"title\": \"Thành phố ánh sáng\", \"genre\": \"Khoa học viễn tưởng\", \"duration\": 135, \"age\": \"T16\", \"director\": \"Alex Nova\", \"description\": \"Trong thành phố không bao giờ tắt đèn, một kỹ sư trẻ tìm thấy tín hiệu có thể thay đổi cuộc sống của hàng triệu người.\", \"rating\": 8.3, \"poster\": 4, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20Th%C3%A0nh%20ph%E1%BB%91%20%C3%A1nh%20s%C3%A1ng\"}'),
(6, 'Khu rừng bí ẩn', '{\"id\": 6, \"title\": \"Khu rừng bí ẩn\", \"genre\": \"Hoạt hình\", \"duration\": 98, \"age\": \"P\", \"director\": \"Mia Woods\", \"description\": \"Cô bé và người bạn nhỏ lên đường giải cứu khu rừng kỳ diệu. Chuyến phiêu lưu đầy sắc màu dành cho cả gia đình.\", \"rating\": 8.7, \"poster\": 5, \"status\": \"now\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20Khu%20r%E1%BB%ABng%20b%C3%AD%20%E1%BA%A9n\"}'),
(7, 'Vượt giới hạn', '{\"id\": 7, \"title\": \"Vượt giới hạn\", \"genre\": \"Hành động\", \"duration\": 130, \"age\": \"T16\", \"director\": \"David Lane\", \"description\": \"Một tay đua trở lại đường đua sau chấn thương, đối mặt thử thách lớn nhất trong sự nghiệp.\", \"rating\": 8, \"poster\": 6, \"status\": \"soon\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20V%C6%B0%E1%BB%A3t%20gi%E1%BB%9Bi%20h%E1%BA%A1n\"}'),
(8, 'Gửi thời thanh xuân', '{\"id\": 8, \"title\": \"Gửi thời thanh xuân\", \"genre\": \"Tình cảm\", \"duration\": 108, \"age\": \"T13\", \"director\": \"Nguyễn An\", \"description\": \"Một lá thư cũ nối lại những ký ức đã ngủ quên, mở ra cuộc gặp gỡ sau mười năm xa cách.\", \"rating\": 8.2, \"poster\": 7, \"status\": \"soon\", \"cinemas\": [0, 1, 2], \"trailer\": \"https://www.youtube.com/results?search_query=official%20movie%20trailer%20G%E1%BB%ADi%20th%E1%BB%9Di%20thanh%20xu%C3%A2n\"}');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reset_tokens`
--

CREATE TABLE `reset_tokens` (
  `id` bigint(20) NOT NULL,
  `user_id` bigint(20) NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `schedules`
--

CREATE TABLE `schedules` (
  `slot_key` varchar(80) NOT NULL,
  `movie_id` bigint(20) NOT NULL,
  `cinema_id` int(11) NOT NULL,
  `show_date` date NOT NULL,
  `times` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` bigint(20) NOT NULL,
  `name` varchar(70) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','customer') NOT NULL DEFAULT 'customer',
  `active` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `password`, `role`, `active`) VALUES
(1, 'Quản trị viên', 'admin@cineverse.vn', '0900000000', '$2y$12$H42xdfaRq3bgQg2NU3bRX.YqkwgQqyBAnM4ofvsRmHz9Qez7Y/npO', 'admin', 1),
(2, 'Nguyễn Hoàng Vũ', 'khach@cineverse.vn', '0328851734', '$2y$12$RE/u4OEMOjDLst924fLZB.78sDZFG.oEVJLYUpCf/WDZqIuXKfjIG', 'customer', 1);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `auth_attempts`
--
ALTER TABLE `auth_attempts`
  ADD PRIMARY KEY (`attempt_key`);

--
-- Chỉ mục cho bảng `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD PRIMARY KEY (`slot_key`,`seat`),
  ADD KEY `booking_id` (`booking_id`);

--
-- Chỉ mục cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Chỉ mục cho bảng `cinemas`
--
ALTER TABLE `cinemas`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `combos`
--
ALTER TABLE `combos`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`user_id`,`movie_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Chỉ mục cho bảng `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`slot_key`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `cinema_id` (`cinema_id`);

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
-- AUTO_INCREMENT cho bảng `reset_tokens`
--
ALTER TABLE `reset_tokens`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `booked_seats`
--
ALTER TABLE `booked_seats`
  ADD CONSTRAINT `booked_seats_ibfk_1` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`);

--
-- Các ràng buộc cho bảng `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `reset_tokens`
--
ALTER TABLE `reset_tokens`
  ADD CONSTRAINT `reset_tokens_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`),
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`cinema_id`) REFERENCES `cinemas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
