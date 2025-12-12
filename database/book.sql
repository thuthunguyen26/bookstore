-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th12 12, 2025 lúc 02:23 PM
-- Phiên bản máy phục vụ: 8.3.0
-- Phiên bản PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `book`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) DEFAULT NULL,
  `category_id` int DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `category_id`, `price`, `description`, `image`) VALUES
(3, 'Đắc Nhân Tâm', 'Dale Carnegie', 2, 80000.00, NULL, 'dn.jpg'),
(4, 'Tư duy nhanh và chậm', 'Daniel Kahneman', 3, 100000.00, NULL, 'td.jpg'),
(11, 'Nhà giả kim', 'Paulo Coelho', 2, 79000.00, 'Hành trình khám phá bản thân đầy ý nghĩa.', 'nhagiakim.jpg'),
(12, 'Tôi thấy hoa vàng trên cỏ xanh', 'Nguyễn Nhật Ánh', 5, 65000.00, 'Câu chuyện tuổi thơ trong trẻo.', 'hoavang.jpg'),
(6, 'Lão Hạc', 'Nam Cao', 2, 55000.00, 'Tác phẩm nổi tiếng của Nam Cao về thân phận người nông dân.', 'laohat.jpg'),
(7, 'Dạy con làm giàu - Tập 1', 'Robert Kiyosaki', 3, 120000.00, 'Hướng dẫn tư duy tài chính khác biệt.', 'daycon.jpg\r\n'),
(8, 'Lập trình PHP cơ bản', 'Nguyễn Văn A', 4, 95000.00, 'Hướng dẫn học PHP cho người mới bắt đầu.', 'laptrinh.jpg'),
(16, 'Harry Potter và Hòn đá Phù thủy', 'J.K. Rowling', 2, 120000.00, 'Phần 1 của loạt truyện Harry Potter.', 'hp1.jpg'),
(10, 'Truyện cổ tích Việt Nam', 'Nhiều tác giả', 6, 45000.00, 'Tuyển tập truyện cổ tích hay cho thiếu nhi.', 'truyenco.jpg'),
(13, 'Clean Code', 'Robert C. Martin', 6, 150000.00, 'Hướng dẫn viết mã sạch cho lập trình viên.', 'cleancode.jpg'),
(14, '7 Thói quen của người thành đạt', 'Stephen R. Covey', 7, 110000.00, 'Phát triển bản thân và kỹ năng sống.', '7habits.jpg'),
(15, 'Dune - Xứ cát', 'Frank Herbert', 2, 180000.00, 'Tiểu thuyết khoa học viễn tưởng kinh điển.', 'dune.jpg'),
(17, 'Bố già', 'Mario Puzo', 2, 135000.00, 'Tiểu thuyết kinh điển về mafia Ý.', 'bogia.jpg'),
(18, 'Cha giàu Cha nghèo', 'Robert Kiyosaki', 3, 98000.00, 'Bài học tài chính cá nhân nổi tiếng.', 'chagia.jpg'),
(19, 'Nghệ thuật đầu tư Dando', 'William J. O\'Neil', 3, 165000.00, 'Chiến lược đầu tư chứng khoán hiệu quả.', 'dando.jpg'),
(20, 'Vũ trụ trong vỏ hạt dẻ', 'Stephen Hawking', 4, 150000.00, 'Khám phá các bí ẩn của vũ trụ.', 'vutru.jpg'),
(21, 'Lược sử thời gian', 'Stephen Hawking', 4, 145000.00, 'Giải thích khoa học về thời gian và không gian.', 'thoigian.jpg'),
(22, 'Truyện Kiều', 'Nguyễn Du', 5, 70000.00, 'Tác phẩm thơ Nôm kinh điển của Việt Nam.', 'truyenkieu.jpg'),
(23, 'Chí Phèo', 'Nam Cao', 5, 55000.00, 'Tác phẩm phản ánh xã hội sâu sắc.', 'chipheo.jpg'),
(24, 'Học lập trình Java cơ bản', 'Nguyễn Văn B', 6, 90000.00, 'Tài liệu nhập môn lập trình Java.', 'java.jpg'),
(25, 'Python cho người mới bắt đầu', 'Lê Văn C', 6, 105000.00, 'Hướng dẫn học Python dễ hiểu.', 'python.jpg'),
(26, 'Thao túng tâm lý', 'Robert Greene', 7, 125000.00, 'Phân tích hành vi và tâm lý con người.', 'tamly.jpg'),
(27, 'EQ - Trí tuệ cảm xúc', 'Daniel Goleman', 7, 99000.00, 'Phát triển trí tuệ cảm xúc.', 'eq.jpg'),
(28, 'Doraemon tập 1', 'Fujiko F. Fujio', 8, 30000.00, 'Truyện tranh thiếu nhi nổi tiếng.', 'doraemon1.jpg'),
(29, 'Thỏ bảy màu', 'Huỳnh Thái Ngọc', 8, 40000.00, 'Truyện tranh vui nhộn cho thiếu nhi.', 'thobaymau.jpg'),
(30, 'Số Đỏ', 'Vũ Trọng Phụng', 5, 48000.00, 'Tác phẩm phản ánh xã hội Việt Nam thời Pháp thuộc.', '69384fd96010e.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(2, 'Tiểu thuyết'),
(3, 'Kinh tế'),
(4, 'Khoa học'),
(5, 'Văn học'),
(6, 'Công nghệ thông tin'),
(7, 'Tâm lý học'),
(8, 'Thiếu nhi');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `news`
--

DROP TABLE IF EXISTS `news`;
CREATE TABLE IF NOT EXISTS `news` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `news`
--

INSERT INTO `news` (`id`, `title`, `content`, `created_at`) VALUES
(1, 'Khuyến mãi sách mùa hè', 'Hàng ngàn đầu sách giảm giá lên tới 50% trong mùa hè này!', '2025-12-02 08:41:19'),
(2, 'Ra mắt sách mới \"Hành trình trí tuệ\"', 'Cuốn sách khám phá những bí ẩn của trí tuệ nhân loại vừa được phát hành.', '2025-12-02 08:41:19'),
(3, 'Sự kiện giao lưu tác giả', 'Mời bạn tham gia buổi giao lưu trực tuyến với các tác giả nổi tiếng.', '2025-12-02 08:41:19'),
(4, 'Top 10 sách bán chạy tháng 12', 'Danh sách 10 cuốn sách bán chạy nhất trong tháng 12 đã được cập nhật.', '2025-12-02 08:41:19'),
(5, 'Mẹo chọn sách học tập hiệu quả', 'Hướng dẫn chọn sách học tập giúp nâng cao hiệu quả và tiết kiệm thời gian.', '2025-12-02 08:41:19'),
(6, 'Khuyến mãi sách mùa hè', 'Hàng ngàn đầu sách giảm giá lên tới 50% trong mùa hè này!', '2025-12-02 08:41:19'),
(7, 'Ra mắt sách mới \"Hành trình trí tuệ\"', 'Cuốn sách khám phá những bí ẩn của trí tuệ nhân loại vừa được phát hành.', '2025-12-02 08:41:19'),
(8, 'Sự kiện giao lưu tác giả', 'Mời bạn tham gia buổi giao lưu trực tuyến với các tác giả nổi tiếng.', '2025-12-02 08:41:19'),
(9, 'Top 10 sách bán chạy tháng 12', 'Danh sách 10 cuốn sách bán chạy nhất trong tháng 12 đã được cập nhật.', '2025-12-02 08:41:19'),
(10, 'Mẹo chọn sách học tập hiệu quả', 'Hướng dẫn chọn sách học tập giúp nâng cao hiệu quả và tiết kiệm thời gian.', '2025-12-02 08:41:19'),
(11, 'Sách mới ra mắt: Bí quyết khởi nghiệp thành công', 'Cuốn sách “Bí quyết khởi nghiệp thành công” mang đến những bài học thực tế từ các doanh nhân nổi tiếng trên thế giới. Nội dung bao gồm các chiến lược xây dựng doanh nghiệp từ con số 0, kỹ năng quản lý tài chính, cách tìm nhà đầu tư và phát triển thương hiệu cá nhân. Đây là cuốn sách không thể bỏ lỡ dành cho những ai đang có ý định khởi nghiệp hoặc muốn mở rộng mô hình kinh doanh. Sách hiện đang được bày bán tại tất cả các chi nhánh của Book Store.', '2025-12-03 18:44:54'),
(12, 'Giảm giá lớn cuối năm tại nhà sách', 'Chương trình ưu đãi giảm giá tới 60% cho hàng ngàn đầu sách thuộc nhiều thể loại khác nhau: Văn học, Kinh tế, Kỹ năng sống, Công nghệ và Thiếu nhi. Bên cạnh đó, khách hàng còn có cơ hội nhận thêm nhiều phần quà hấp dẫn và voucher cho đơn hàng tiếp theo. Chương trình bắt đầu từ ngày 15/12 và kết thúc ngày 31/12. Nhanh tay đến Book Store để lựa chọn những cuốn sách yêu thích với mức giá siêu tiết kiệm!', '2025-12-03 18:44:54'),
(13, 'Workshop chia sẻ kỹ năng đọc sách hiệu quả', 'Buổi workshop sẽ diễn ra tại cơ sở Book Store Center vào ngày 10/12 tới đây. Diễn giả là những người có nhiều năm kinh nghiệm trong việc nghiên cứu phương pháp đọc nhanh và ghi nhớ hiệu quả. Nội dung chương trình bao gồm: cách ghi chú khoa học, phương pháp đọc nhanh mà vẫn hiểu sâu nội dung và chia nhóm thực hành ngay tại chỗ. Người tham gia sẽ nhận được tài liệu độc quyền và giấy chứng nhận sau buổi học.', '2025-12-03 18:44:54'),
(14, 'Ra mắt sách thiếu nhi mùa Giáng Sinh', 'Nhằm chào đón mùa Giáng Sinh, Book Store giới thiệu bộ truyện thiếu nhi “Kỳ nghỉ diệu kỳ của chú Thỏ Trắng”. Bộ truyện được minh họa sinh động với màu sắc tươi sáng, phù hợp với các em nhỏ từ 4–10 tuổi. Ngoài ra, cửa hàng còn tổ chức góc kể chuyện và hoạt động tô màu miễn phí dành cho trẻ em vào mỗi cuối tuần trong tháng 12.', '2025-12-03 18:44:54'),
(15, 'Cập nhật danh sách sách bán chạy nhất tuần', 'Sách bán chạy nhất tuần này tiếp tục chứng kiến sự trở lại mạnh mẽ của các tác phẩm về kỹ năng sống và tâm lý học. Nổi bật trong đó là cuốn “Đắc Nhân Tâm” và “Nhà Giả Kim” vẫn giữ vững vị trí trong top đầu. Bên cạnh đó, một số tác giả trẻ Việt Nam cũng đang góp mặt trong danh sách với nhiều tác phẩm mới mẻ, đầy sáng tạo. Nếu bạn đang tìm kiếm nguồn cảm hứng mới, đây chắc chắn sẽ là gợi ý tuyệt vời dành cho bạn.', '2025-12-03 18:47:45'),
(16, 'Hướng dẫn chọn sách phù hợp theo từng độ tuổi', 'Việc lựa chọn sách phù hợp cho trẻ theo từng giai đoạn phát triển đóng vai trò rất quan trọng trong việc hình thành kỹ năng và tư duy. Trẻ nhỏ từ 3–5 tuổi nên ưu tiên truyện tranh minh họa nhiều hình ảnh. Từ 6–10 tuổi có thể làm quen với sách giáo dục tư duy và truyện chữ đơn giản. Book Store luôn sẵn sàng tư vấn dựa trên nhu cầu và sở thích của trẻ.', '2025-12-03 18:47:45'),
(17, 'Sự kiện giao lưu cùng tác giả nổi tiếng', 'Vào ngày 20/12 tới đây, Book Store sẽ tổ chức một buổi giao lưu và ký tặng cùng tác giả nổi tiếng trong lĩnh vực văn học trẻ. Đây là cơ hội đặc biệt để độc giả gặp gỡ trực tiếp, nghe chia sẻ quá trình sáng tác và nhận chữ ký trên cuốn sách mình yêu thích. Số lượng vé tham dự có hạn, độc giả vui lòng đăng ký trước tại quầy thông tin hoặc qua website chính thức.', '2025-12-03 18:47:45'),
(18, '10 tựa sách công nghệ không thể bỏ qua năm nay', 'Cuộc cách mạng công nghệ 4.0 đã làm thay đổi mạnh mẽ thế giới và kéo theo nhu cầu học hỏi về công nghệ ngày càng tăng cao. Trong bài viết này, Book Store sẽ giới thiệu 10 đầu sách hay nhất giúp bạn cập nhật từ kiến thức cơ bản đến nâng cao về công nghệ hiện đại như trí tuệ nhân tạo, blockchain, bảo mật dữ liệu và phát triển phần mềm.', '2025-12-03 18:47:45'),
(19, 'Khai trương chi nhánh Book Store mới tại Hà Nội', 'Book Store chính thức khai trương chi nhánh mới tại Trung tâm thương mại Royal City với diện tích lên đến 1000m². Không gian hiện đại, khu đọc sách miễn phí và hàng nghìn đầu sách phong phú thuộc nhiều thể loại. Khách hàng đến tham quan trong tuần khai trương sẽ nhận được quà tặng hấp dẫn.', '2025-12-03 18:47:45'),
(20, 'Gợi ý quà tặng sách dịp cuối năm', 'Sách luôn là lựa chọn quà tặng ý nghĩa dành cho người thân và bạn bè. Tùy theo đối tượng, bạn có thể chọn sách kỹ năng sống, sách nghệ thuật, truyện tranh hoặc sách học tập. Book Store hiện có dịch vụ gói quà miễn phí và thiệp tặng kèm theo yêu cầu. Đừng quên ghé cửa hàng để chọn món quà tri ân cuối năm nhé!', '2025-12-03 18:47:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `total_price` decimal(10,2) DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total_price`, `status`, `created_at`) VALUES
(7, 5, 60000.00, 'pending', '2025-12-09 15:53:22'),
(3, 2, 120000.00, 'completed', '2025-11-21 15:54:05'),
(4, 5, 140000.00, 'pending', '2025-11-21 17:14:48'),
(9, 5, 389000.00, 'pending', '2025-12-09 17:59:09'),
(8, 6, 351000.00, 'pending', '2025-12-09 17:56:19');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int DEFAULT NULL,
  `book_id` int DEFAULT NULL,
  `quantity` int DEFAULT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `book_id` (`book_id`)
) ENGINE=MyISAM AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`, `price`) VALUES
(8, 7, 28, 2, 30000.00),
(3, 3, 7, 1, 120000.00),
(4, 4, 10, 1, 45000.00),
(5, 4, 8, 1, 95000.00),
(6, 5, 10, 1, 45000.00),
(7, 6, 7, 2, 120000.00),
(9, 8, 30, 2, 48000.00),
(10, 8, 24, 1, 90000.00),
(11, 8, 29, 1, 40000.00),
(12, 8, 26, 1, 125000.00),
(13, 9, 28, 1, 30000.00),
(14, 9, 11, 1, 79000.00),
(15, 9, 12, 1, 65000.00),
(16, 9, 8, 1, 95000.00),
(17, 9, 7, 1, 120000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_shipping`
--

DROP TABLE IF EXISTS `order_shipping`;
CREATE TABLE IF NOT EXISTS `order_shipping` (
  `id` int NOT NULL AUTO_INCREMENT,
  `order_id` int NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `note` text,
  `payment_method` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `order_shipping`
--

INSERT INTO `order_shipping` (`id`, `order_id`, `fullname`, `phone`, `address`, `note`, `payment_method`, `created_at`) VALUES
(1, 3, 'minh thu', '09090909', 'cao lô', '', 'bank', '2025-11-21 15:54:05'),
(2, 4, 'minh thu', '09090909', 'cao lô', '', 'cod', '2025-11-21 17:14:48'),
(3, 5, 'thư', '09090909', 'cao lô', '', 'cod', '2025-12-01 15:12:58'),
(4, 6, 'thư', '09090909', 'cao lô', '', 'cod', '2025-12-01 15:14:07'),
(5, 7, 'van a', '09090909', 'cao lô', '', 'bank', '2025-12-09 15:53:22'),
(6, 8, 'tấn tài', '0101010101', 'Quận 8', '', 'cod', '2025-12-09 17:56:19'),
(7, 9, 'Yến trinh', '035035035', 'Phú Tân Trung Nghĩa', '', 'bank', '2025-12-09 17:59:09');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`) VALUES
(1, 'minh thu', 'minhthu@gmail.com', '$2y$10$GBlT6I.VsQqkAPMcgLzbP.JQlUAPTGVoRYEezi1uSrBhY6Bux5ztS', 'user'),
(2, 'thu thu', 'thuthu@gmail.com', '$2y$10$GckLt/CTTD6HDknXm/ZUq.YGcIeqejHfqFbp7ZavlL14fDXdXw9S2', 'user'),
(6, 'Tan tai', 'tantai@gmail.com', '$2y$10$vtcUYoSL7EBU7byTsCljc.k1LMUwHft22.n.RgBPRLnZgLdudskOe', 'user'),
(5, '', 'admin@bookstore.com', '$2y$10$sb7GMJhKg0f0Eo1w.tuPuu/cbsOgIbvHvRozkd7gVIevml6UgPi0y', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
