-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: webdogiadung_new
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `webdogiadung_new`
--

/*!40000 DROP DATABASE IF EXISTS `webdogiadung_new`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `webdogiadung_new` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `webdogiadung_new`;

--
-- Table structure for table `admin_users`
--

DROP TABLE IF EXISTS `admin_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_users`
--

LOCK TABLES `admin_users` WRITE;
/*!40000 ALTER TABLE `admin_users` DISABLE KEYS */;
INSERT INTO `admin_users` VALUES (1,'admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','2025-12-03 09:46:44');
/*!40000 ALTER TABLE `admin_users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `summary` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` date DEFAULT curdate(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'10 Ý Tưởng Trang Trí Phòng Khách Hiện Đại Đẹp Mê Ly','y-tuong-trang-tri-phong-khach-hien-dai','Biến phòng khách của bạn thành không gian sang trọng và ấm cúng với 10 ý tưởng trang trí hiện đại, dễ áp dụng và đầy tinh tế.','\r\n            <p>Phòng khách không chỉ là nơi tiếp đón khách khứa mà còn là không gian sinh hoạt chung của cả gia đình. Một phòng khách đẹp sẽ mang lại cảm hứng và sự thư giãn tuyệt vời.</p>\r\n            \r\n            <h2>1. Sử dụng tông màu trung tính chủ đạo</h2>\r\n            <p>Màu trắng, be, xám nhạt là những gam màu không bao giờ lỗi mốt. Chúng tạo cảm giác không gian rộng mở, thoáng đãng và dễ dàng kết hợp với các món đồ nội thất khác.</p>\r\n            <img src=\"https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=1000&q=80\" alt=\"Phòng khách tông màu trung tính\">\r\n\r\n            <h2>2. Điểm nhấn với ghế Sofa màu nổi</h2>\r\n            <p>Nếu nền tường màu sáng, hãy thử một chiếc sofa màu xanh navy, vàng mù tạt hoặc cam đất. Đây sẽ là điểm nhấn thu hút mọi ánh nhìn ngay khi bước vào phòng.</p>\r\n\r\n            <h2>3. Tận dụng ánh sáng tự nhiên</h2>\r\n            <p>Đừng lạm dụng đèn điện vào ban ngày. Hãy thiết kế cửa sổ lớn với rèm cửa 2 lớp (một lớp voan mỏng và một lớp vải dày) để linh hoạt điều chỉnh ánh sáng.</p>\r\n\r\n            <blockquote>\r\n                \"Ánh sáng là lớp trang điểm của kiến trúc. Không có ánh sáng, không gian sẽ trở nên vô hồn.\"\r\n            </blockquote>\r\n\r\n            <h2>4. Mang thiên nhiên vào nhà</h2>\r\n            <p>Một chậu cây bàng Singapore ở góc phòng hay những lọ hoa tươi trên bàn trà sẽ mang lại sức sống tươi mới cho không gian bê tông cốt thép.</p>\r\n            <img src=\"https://images.unsplash.com/photo-1585412727339-54e4bae3bbf9?w=1000&q=80\" alt=\"Cây xanh trong phòng khách\">\r\n\r\n            <h2>5. Sử dụng thảm trải sàn</h2>\r\n            <p>Thảm không chỉ giữ ấm đôi chân mà còn giúp phân chia không gian một cách tinh tế, đặc biệt là trong các căn hộ chung cư có phòng khách liền bếp.</p>\r\n        ','https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=1200&q=80','2025-12-01'),(2,'Bí Quyết Chọn Nội Thất Thông Minh Cho Căn Hộ Nhỏ','bi-quyet-chon-noi-that-cho-can-ho-nho','Diện tích nhỏ không phải là vấn đề nếu bạn biết cách lựa chọn nội thất. Khám phá ngay các mẹo \"hack\" không gian cực đỉnh.','\r\n            <p>Sống trong một căn hộ nhỏ đòi hỏi sự sáng tạo và tính toán kỹ lưỡng. Mục tiêu là tối đa hóa công năng mà vẫn đảm bảo tính thẩm mỹ.</p>\r\n\r\n            <h2>1. Nội thất đa năng (Multi-functional Furniture)</h2>\r\n            <p>Đây là chìa khóa vàng cho nhà nhỏ. Hãy cân nhắc:</p>\r\n            <ul>\r\n                <li><strong>Sofa giường:</strong> Ban ngày là ghế tiếp khách, ban đêm biến thành giường ngủ êm ái.</li>\r\n                <li><strong>Bàn trà có ngăn kéo:</strong> Tăng không gian lưu trữ remote, sách báo.</li>\r\n                <li><strong>Bàn ăn gấp gọn:</strong> Mở rộng khi có khách và xếp gọn khi không dùng đến.</li>\r\n            </ul>\r\n\r\n            <img src=\"https://images.unsplash.com/photo-1505693416388-b0346efee535?w=1000&q=80\" alt=\"Nội thất thông minh\">\r\n\r\n            <h2>2. Sử dụng gương lớn</h2>\r\n            <p>Gương phản chiếu ánh sáng và hình ảnh, tạo ảo giác không gian rộng gấp đôi thực tế. Đặt gương đối diện cửa sổ là vị trí đắc địa nhất.</p>\r\n\r\n            <h2>3. Tận dụng chiều cao trần nhà</h2>\r\n            <p>Đừng bỏ phí khoảng không gian phía trên. Hệ tủ kịch trần hoặc các kệ treo tường sẽ giúp bạn cất giữ đồ đạc ít dùng mà không chiếm diện tích sàn.</p>\r\n\r\n            <blockquote>\r\n                \"Trong không gian nhỏ, mỗi centimet đều quý giá. Hãy để mọi món đồ đều có mục đích sử dụng riêng.\"\r\n            </blockquote>\r\n        ','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=1200&q=80','2025-11-28'),(3,'Dự Đoán Xu Hướng Màu Sắc Nội Thất Năm 2026','xu-huong-mau-sac-noi-that-nam-2026','Đón đầu xu hướng với bảng màu nội thất dự kiến sẽ làm mưa làm gió trong năm 2026. Từ tông đất ấm áp đến sắc xanh chữa lành.','\r\n            <p>Màu sắc không chỉ trang trí mà còn ảnh hưởng trực tiếp đến cảm xúc của gia chủ. Năm 2026 hứa hẹn sự lên ngôi của những gam màu mang lại sự bình yên và kết nối.</p>\r\n\r\n            <h2>1. Terracotta (Màu đất nung)</h2>\r\n            <p>Sắc đỏ cam trầm ấm của đất nung mang lại cảm giác mộc mạc, gần gũi và đầy năng lượng. Nó cực kỳ phù hợp với phong cách Bohemian hoặc Rustic.</p>\r\n            <img src=\"https://images.unsplash.com/photo-1507089947368-19c1da9775ae?w=1000&q=80\" alt=\"Màu Terracotta trong nội thất\">\r\n\r\n            <h2>2. Sage Green (Xanh lá xám)</h2>\r\n            <p>Màu xanh của lá xô thơm nhẹ nhàng, dịu mắt, mang lại cảm giác thư thái như đang ở giữa thiên nhiên. Đây là gam màu lý tưởng cho phòng ngủ và phòng tắm.</p>\r\n\r\n            <h2>3. Warm Beige (Màu be ấm)</h2>\r\n            <p>Thay thế cho màu trắng lạnh lẽo, màu be ấm tạo nên phông nền hoàn hảo, tôn lên vẻ đẹp của các món đồ nội thất gỗ và vải.</p>\r\n\r\n            <h2>4. Digital Lavender (Tím oải hương kỹ thuật số)</h2>\r\n            <p>Một chút phá cách với sắc tím nhẹ nhàng, biểu tượng của sự cân bằng và sức khỏe tinh thần trong kỷ nguyên số.</p>\r\n        ','https://images.unsplash.com/photo-1556228453-efd6c1ff04f6?w=1200&q=80','2025-11-20'),(4,'Phong Cách Minimalist: Vẻ Đẹp Của Sự Tinh Tế','phong-cach-noi-that-toi-gian-minimalist','Less is More. Tìm hiểu về phong cách tối giản và cách áp dụng nó để có một không gian sống thanh lịch, gọn gàng và thư thái.','\r\n            <p>Minimalism (Tối giản) không có nghĩa là sơ sài. Đó là sự chắt lọc những gì tinh túy nhất, loại bỏ những thứ rườm rà để tập trung vào công năng và vẻ đẹp của đường nét.</p>\r\n\r\n            <h2>Nguyên tắc \"Less is More\"</h2>\r\n            <p>Hãy tự hỏi: \"Món đồ này có thực sự cần thiết không?\". Nếu câu trả lời là không, hãy mạnh dạn loại bỏ nó. Một không gian thoáng đãng sẽ giúp tâm trí bạn nhẹ nhàng hơn.</p>\r\n\r\n            <img src=\"https://images.unsplash.com/photo-1554995207-c18c203602cb?w=1000&q=80\" alt=\"Phòng khách tối giản\">\r\n\r\n            <h2>Đặc điểm chính</h2>\r\n            <ul>\r\n                <li><strong>Đường nét:</strong> Thẳng, phẳng, gãy gọn.</li>\r\n                <li><strong>Màu sắc:</strong> Đơn sắc (Monochrome). Thường dùng trắng, đen, xám.</li>\r\n                <li><strong>Ánh sáng:</strong> Được coi là một thành phần trang trí quan trọng để tạo hiệu ứng bóng đổ và chiều sâu.</li>\r\n            </ul>\r\n\r\n            <h2>Lợi ích của lối sống tối giản</h2>\r\n            <p>Sống tối giản giúp bạn tiết kiệm thời gian dọn dẹp, tiết kiệm tiền bạc mua sắm những thứ không cần thiết và quan trọng nhất là có thêm không gian cho những trải nghiệm tinh thần.</p>\r\n        ','https://images.unsplash.com/photo-1494438639946-1ebd1d20bf85?w=1200&q=80','2025-11-15'),(5,'Khám Phá Xu Hướng Nội Thất Japandi: Sự Kết Hợp Hoàn Hảo Giữa Nhật Bản ','kh-m-ph-xu-h-ng-n-i-th-t-japandi-s-k-t-h-p-ho-n-h-o-gi-a-nh-t-b-n-','Phong cách Japandi đang làm mưa làm gió trong giới thiết kế nội thất. Hãy cùng tìm hiểu tại sao sự kết hợp giữa Wabi-Sabi và Hygge lại tạo nên sức hút khó cưỡng đến vậy.','<p>Trong những năm gần đ&acirc;y, <strong>Japandi</strong> đ&atilde; trở th&agrave;nh một từ kh&oacute;a &quot;hot&quot; trong cộng đồng y&ecirc;u nội thất. Kh&ocirc;ng chỉ l&agrave; một phong c&aacute;ch thiết kế, Japandi c&ograve;n l&agrave; một triết l&yacute; sống hướng tới sự c&acirc;n bằng, b&igrave;nh y&ecirc;n v&agrave; giản đơn.</p>\r\n\r\n<h2>Japandi l&agrave; g&igrave;?</h2>\r\n\r\n<p>Japandi l&agrave; sự kết hợp tinh tế giữa hai phong c&aacute;ch: <strong>Japanese</strong> (Nhật Bản) v&agrave; <strong>Scandinavian</strong> (Bắc &Acirc;u). Nếu như phong c&aacute;ch Nhật Bản nổi tiếng với triết l&yacute; <em>Wabi-Sabi</em> (vẻ đẹp của sự kh&ocirc;ng ho&agrave;n hảo) th&igrave; phong c&aacute;ch Bắc &Acirc;u lại đề cao <em>Hygge</em> (cảm gi&aacute;c ấm c&uacute;ng, hạnh ph&uacute;c).</p>\r\n\r\n<p>Sự giao thoa n&agrave;y tạo n&ecirc;n một kh&ocirc;ng gian sống vừa hiện đại, tiện nghi, lại vừa thanh lịch v&agrave; gần gũi với thi&ecirc;n nhi&ecirc;n.</p>\r\n\r\n<p><img alt=\"Phòng khách phong cách Japandi\" src=\"https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=1000&amp;q=80\" /></p>\r\n\r\n<h2>Đặc điểm nổi bật của phong c&aacute;ch Japandi</h2>\r\n\r\n<ul>\r\n	<li><strong>Sự tối giản (Minimalism):</strong> Cả hai phong c&aacute;ch đều hướng tới sự gọn g&agrave;ng. Nội thất Japandi thường c&oacute; đường n&eacute;t sạch sẽ, kh&ocirc;ng chi tiết thừa.</li>\r\n	<li><strong>M&agrave;u sắc trung t&iacute;nh:</strong> Bảng m&agrave;u chủ đạo thường l&agrave; trắng, be, x&aacute;m, n&acirc;u đất, kết hợp với c&aacute;c t&ocirc;ng m&agrave;u gỗ tự nhi&ecirc;n. Đ&ocirc;i khi c&oacute; thể điểm xuyết một ch&uacute;t m&agrave;u đen hoặc xanh r&ecirc;u để tạo chiều s&acirc;u.</li>\r\n	<li><strong>Vật liệu tự nhi&ecirc;n:</strong> Gỗ, m&acirc;y, tre, đ&aacute;, gốm sứ v&agrave; vải linen l&agrave; những vật liệu kh&ocirc;ng thể thiếu. Ch&uacute;ng mang lại cảm gi&aacute;c mộc mạc v&agrave; ấm &aacute;p.</li>\r\n	<li><strong>&Aacute;nh s&aacute;ng:</strong> Tận dụng tối đa &aacute;nh s&aacute;ng tự nhi&ecirc;n để kh&ocirc;ng gian lu&ocirc;n tho&aacute;ng đ&atilde;ng v&agrave; tr&agrave;n đầy năng lượng.</li>\r\n</ul>\r\n\r\n<blockquote>&quot;Japandi kh&ocirc;ng chỉ l&agrave; c&aacute;ch b&agrave;i tr&iacute; nội thất, đ&oacute; l&agrave; nghệ thuật t&igrave;m kiếm sự b&igrave;nh y&ecirc;n trong t&acirc;m hồn th&ocirc;ng qua kh&ocirc;ng gian sống.&quot;</blockquote>\r\n\r\n<h2>C&aacute;ch mang hơi thở Japandi v&agrave;o ng&ocirc;i nh&agrave; của bạn</h2>\r\n\r\n<h3>1. Chọn nội thất thấp s&agrave;n</h3>\r\n\r\n<p>Người Nhật thường c&oacute; th&oacute;i quen ngồi bệt hoặc sử dụng nội thất thấp. Bạn c&oacute; thể chọn sofa ch&acirc;n thấp, b&agrave;n tr&agrave; bệt hoặc giường ngủ kiểu platform để tạo cảm gi&aacute;c trần nh&agrave; cao hơn v&agrave; kh&ocirc;ng gian rộng r&atilde;i hơn.</p>\r\n\r\n<h3>2. Th&ecirc;m mảng xanh</h3>\r\n\r\n<p>C&acirc;y xanh l&agrave; yếu tố quan trọng gi&uacute;p c&acirc;n bằng kh&ocirc;ng gian. H&atilde;y chọn những loại c&acirc;y c&oacute; d&aacute;ng mảnh mai, l&aacute; thưa như c&acirc;y b&agrave;ng Singapore, c&acirc;y oliu hoặc cắm một b&igrave;nh c&agrave;nh kh&ocirc; đơn giản.</p>\r\n\r\n<p><img alt=\"Trang trí cây xanh trong nhà\" src=\"https://images.unsplash.com/photo-1513694203232-719a280e022f?w=1000&amp;q=80\" /></p>\r\n\r\n<h3>3. Ưu ti&ecirc;n đồ thủ c&ocirc;ng</h3>\r\n\r\n<p>Những m&oacute;n đồ gốm sứ m&eacute;o m&oacute; c&oacute; chủ đ&iacute;ch, b&aacute;t đĩa men rạn hay giỏ m&acirc;y đan tay ch&iacute;nh l&agrave; điểm nhấn Wabi-Sabi ho&agrave;n hảo cho ng&ocirc;i nh&agrave; Japandi của bạn.</p>\r\n\r\n<h2>Kết luận</h2>\r\n\r\n<p>Phong c&aacute;ch Japandi l&agrave; lựa chọn ho&agrave;n hảo cho những ai y&ecirc;u th&iacute;ch sự đơn giản nhưng kh&ocirc;ng đơn điệu, hiện đại nhưng vẫn ấm c&uacute;ng. Hy vọng b&agrave;i viết n&agrave;y đ&atilde; mang lại cho bạn những &yacute; tưởng tuyệt vời để F5 lại kh&ocirc;ng gian sống của m&igrave;nh!</p>\r\n','https://images.unsplash.com/photo-1598928506311-c55ded91a20c?w=1200&q=80','2025-12-04');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `cart_id` (`cart_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_items_ibfk_1` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `carts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `session_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `carts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Phòng Khách','phong-khach','2025-12-03 09:46:43','phongkhach/bo_trang_tri_phong_khach.webp'),(2,'Phòng Ngủ','phong-ngu','2025-12-03 09:46:43','https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?w=600&h=400&fit=crop'),(3,'Phòng Bếp','phong-bep','2025-12-03 09:46:43','phong_bep/tubep_amber.webp'),(4,'Phòng Ăn','-h-ng-n','2025-12-03 09:46:43','phong_an/bo_bang_an_scala_4ghe.jpg'),(5,'Phòng Làm Việc','phong-lam-viec','2025-12-03 09:46:43','https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600&h=400&fit=crop');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('new','read','replied') DEFAULT 'new',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (2,'NGUYEN DUC','nduc48328@gmail.com','0919144706','tủ','2025-12-10 12:41:26','new');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,1,39900000.00),(2,2,5,1,7225000.00),(3,3,5,1,7225000.00),(4,4,41,1,79000000.00),(5,5,1,1,38250000.00),(6,6,89,1,1190000.00),(7,7,1,1,38250000.00),(8,8,5,1,7225000.00),(9,8,89,1,1190000.00),(10,9,8,1,1290000.00),(11,10,2,1,10200000.00),(12,11,8,1,1290000.00),(13,12,2,1,10200000.00),(14,13,2,1,10200000.00),(15,14,62,1,27200000.00),(16,15,3,1,16000000.00),(17,16,2,1,10200000.00),(18,17,2,1,10200000.00);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_history`
--

DROP TABLE IF EXISTS `order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_history` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `old_status` varchar(50) DEFAULT NULL,
  `new_status` varchar(50) DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_status_history_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_history`
--

LOCK TABLES `order_status_history` WRITE;
/*!40000 ALTER TABLE `order_status_history` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_status_history` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,NULL,'Nguyen Van A','0901234567','a@example.com','123 Le Loi, HCMC',39900000.00,'completed','2025-12-03 09:46:44'),(2,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',7225000.00,'completed','2025-12-03 14:25:00'),(3,4,'NGUYEN DUC','0919144706','bicu@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',7225000.00,'','2025-12-03 15:00:19'),(4,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',79000000.00,'','2025-12-04 13:50:31'),(5,4,'NGUYEN DUC','0919144706','bicu@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',38250000.00,'completed','2025-12-11 06:39:34'),(6,5,'NGUYEN DUC','0919144706','nduc@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',1190000.00,'completed','2025-12-17 07:07:54'),(7,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',38250000.00,'','2025-12-17 13:21:26'),(8,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',8415000.00,'pending','2025-12-17 13:27:03'),(9,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',1290000.00,'pending','2025-12-17 13:31:04'),(10,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',10200000.00,'pending','2025-12-17 13:37:58'),(11,NULL,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',1290000.00,'pending','2025-12-17 14:10:26'),(12,NULL,'NGUYEN DUC','0919144706','huy11252004@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',10200000.00,'pending','2025-12-17 14:12:16'),(13,NULL,'NGUYEN DUC','0919144706','huy11252004@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',10200000.00,'pending','2025-12-17 14:15:42'),(14,NULL,'NGUYEN DUC','0919144706','huy11252004@gmail.com','thôn 1, quân 1, CƯ KUIN',27200000.00,'pending','2025-12-17 14:21:19'),(15,5,'NGUYEN DUC','0919144706','taitran302006@gmail.con','thôn 1, xã eahu, quân 1, CƯ KUIN',16000000.00,'pending','2025-12-17 14:25:08'),(16,5,'NGUYEN DUC','0919144706','taitran302006@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',10200000.00,'pending','2025-12-17 14:26:12'),(17,5,'NGUYEN DUC','0919144706','nduc48328@gmail.com','thôn 1, xã eahu, quân 1, CƯ KUIN',10200000.00,'pending','2025-12-17 14:28:59');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_email` (`email`),
  KEY `idx_token` (`token`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `sale_price` decimal(10,2) DEFAULT NULL,
  `category_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `gallery` text DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `featured` tinyint(1) DEFAULT 0,
  `approved` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `gallery1` varchar(255) DEFAULT NULL,
  `gallery2` varchar(255) DEFAULT NULL,
  `gallery3` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Sofa Da Milanos','-ofa-a-ilanos',45000000.00,38250000.00,1,'','product_6930455e1fbd3.jpg','[\"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_3_57acfab5f9e14e16af5d749ee01a0046_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_ddf2d2233101431ba50e2ce895bbb423_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_1_e88bd3a8cb194d6385647272c531b1d5_master.jpg\"]',4,1,0,'2025-12-03 09:46:44','https://product.hstatic.net/200000065946/product/pro_mau_nau_xam_noi_that_moho_sofa_goc_phai___3__f54bc175ab754f899aa1ec04b3573589_master.jpg','https://product.hstatic.net/200000065946/product/pro_mau_nau_xam_noi_that_moho_sofa_goc_phai___4__78a4a47d9b204462b369bec337b12ff4_master.jpg',NULL),(2,'Sofa Vải Luna','-ofa-i-una',12000000.00,10200000.00,1,'Sofa vải phong cách Bắc Âu, chân gỗ.','https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_6_9536e54d617047f294d531be8ad3e698_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_5_817e0b06ec6a44b0aad431223d348d46_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_7_12a24c9d0d2f4120a6de19632ac14a34_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_2_ecc5455e1984473d89d9ce712fcebdae_master.jpg\"]',12,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(3,'Sofa Góc Orion','-ofa-c-rion',18000000.00,16000000.00,1,'Sofa góc tiện nghi cho phòng khách lớn.','https://product.hstatic.net/200000065946/product/pro_mau_nau_xam_noi_that_moho_sofa_goc_phai___1__796a299067414ef3acdb39aaa859118e_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___2__6588ca790ffe457a901cac81e9bce1e4_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___3__089951c7775042d4b861d3d895fb554d_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___4__34a45dc38a844b60bf6fb747cc4df00f_master.jpg\"]',8,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(4,'Sofa Đơn Cozy','-ofa-n-ozy',3200000.00,2890000.00,1,'Sofa đơn nhỏ gọn, góc đọc sách.','https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-3-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-4-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-5.jpg\"]',40,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(5,'Bàn Trà Gỗ Óc Chó','ban-tra-go-oc-cho',8500000.00,7225000.00,1,'Bàn trà gỗ óc chó tự nhiên.','https://product.hstatic.net/200000065946/product/pro_mau_tu_nhien_ban_sofa_vline_601_01_ef3e51bcd70b4879bcbbca2928a5a906_master.png','[\"https://product.hstatic.net/200000065946/product/pro_mau_tu_nhien_ban_sofa_vline_601_01_ef3e51bcd70b4879bcbbca2928a5a906_master.png\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_3_57acfab5f9e14e16af5d749ee01a0046_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_ddf2d2233101431ba50e2ce895bbb423_master.jpg\"]',15,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(6,'Bàn Trà Mặt Kính Halo','-n-r-t-nh-alo',3200000.00,2900000.00,1,'Bàn trà chân kim loại, mặt kính cường lực.','product_69318852cb253.webp','[\"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_5_817e0b06ec6a44b0aad431223d348d46_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_7_12a24c9d0d2f4120a6de19632ac14a34_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_2_ecc5455e1984473d89d9ce712fcebdae_master.jpg\"]',18,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(8,'Đèn Cây Nordic','den-cay-nordic',1500000.00,1290000.00,1,'Đèn cây phong cách Nordic.','https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___2__6588ca790ffe457a901cac81e9bce1e4_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___3__089951c7775042d4b861d3d895fb554d_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___4__34a45dc38a844b60bf6fb747cc4df00f_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_mau_nau_xam_noi_that_moho_sofa_goc_phai___1__796a299067414ef3acdb39aaa859118e_master.jpg\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(9,'Gối Sofa Họa Tiết','goi-sofa-hoa-tiet',220000.00,199000.00,1,'Gối sofa họa tiết, tạo điểm nhấn.','https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-1-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Sofa-3-cho-Elegance-mau-nau-da-Cognac-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Elegance-768x495.jpg\"]',200,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(10,'Kệ Trang Trí Da Vinci','ke-trang-tri-da-vinci',1250000.00,1190000.00,1,'Kệ trang trí đa tầng hiện đại.','https://noithatduyphat.vn/wp-content/uploads/2022/09/k8.jpg','[\"https://noithatduyphat.vn/wp-content/uploads/2022/09/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k8.jpg\"]',25,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(11,'Bàn Console Trang Trí','ban-console-trang-tri',2700000.00,NULL,1,'Bàn console trang trí hành lang.','https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_1_bf876328513b43fe845face3dac6259a_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_79d67b97b6dd4ff1bb281084b0653ec8_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_2_0d777c2d91794f86bdbfd808ee9807fd_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_3_78d15ffbebf4431d90179ac663f529a0_master.jpg\"]',12,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(12,'Thảm Trải Sàn Orb','tham-trai-san-orb',2200000.00,1890000.00,1,'Thảm trang trí - mềm mại và ấm.','https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg','[\"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\"]',40,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(13,'Đèn Treo Trang Trí Luna','den-treo-luna',1200000.00,1090000.00,1,'Đèn thả trang trí hiện đại.','https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-1-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Sofa-3-cho-Elegance-mau-nau-da-Cognac-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Elegance-768x495.jpg\"]',20,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(14,'Kệ Trang Trí Tường','ke-trang-tri-tuong',900000.00,NULL,1,'Kệ sách treo tường đa năng.','https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mddxi34byxssc3.webp','[\"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk5mwaoy59.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk6qrvks85.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk84pu0277.webp\"]',35,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(15,'Bàn Viết Nhỏ Gọn','ban-viet-nho-gon',980000.00,NULL,1,'Bàn viết cho góc làm việc nhỏ.','https://noithatduyphat.vn/wp-content/uploads/2022/09/k8.jpg','[\"https://noithatduyphat.vn/wp-content/uploads/2022/09/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k8.jpg\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(16,'Ghế Bành Thư Giãn','ghe-banh-thu-gian',5200000.00,4890000.00,1,'Ghế thư giãn cho phòng khách.','https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Eden-10T559-SL714834-STONE-768x511.webp','[\"https://nhaxinh.com/wp-content/uploads/2024/10/ghe-thu-gian-Lazboy-Pinnacle-10T512-Da-EL-Olive-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2024/10/Ghe-thu-gian-Lazboy-Enzo-Da-Aqua-Chinh-Co-10T-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Wayland-Da-Madras-Chinh-Co-10T-768x511.jpg\"]',14,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(17,'Đèn Trang Trí Corner','den-trang-tri-corner',850000.00,790000.00,1,'Đèn góc phòng tiện dụng.','https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Eden-10T559-SL714834-STONE-768x511.webp','[\"https://nhaxinh.com/wp-content/uploads/2024/10/ghe-thu-gian-Lazboy-Pinnacle-10T512-Da-EL-Olive-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2024/10/Ghe-thu-gian-Lazboy-Enzo-Da-Aqua-Chinh-Co-10T-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Wayland-Da-Madras-Chinh-Co-10T-768x511.jpg\"]',50,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(18,'Bàn Đa Năng Modul','ban-da-nang-modul',2200000.00,1990000.00,1,'Bàn modul đa năng cho phòng khách.','https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg','[\"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\"]',22,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(19,'Tủ Rượu Mini','tu-ruou-mini',5200000.00,NULL,1,'Tủ rượu mini cho phòng khách.','https://nhaxinh.com/wp-content/uploads/2021/10/Tu-ruou-maxine-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2021/10/1000-tu-ruou-maxine-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-2-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-5-768x511.jpg\"]',8,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(20,'Bộ Trang Trí Phòng Khách','bo-trang-tri-phong-khach',6800000.00,6300000.00,1,'Bộ sản phẩm trang trí phòng khách.','https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mddxi34byxssc3.webp','[\"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk5mwaoy59.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk6qrvks85.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk84pu0277.webp\"]',11,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(21,'Giường Gỗ Sồi Milano','giuong-go-soi-milano',25000000.00,21250000.00,2,'Giường ngủ gỗ sồi, thiết kế hiện đại.','https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-3-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-4-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-5.jpg\"]',8,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(22,'Giường Vega','giuong-vega',16000000.00,14500000.00,2,'Giường gỗ với đầu giường bọc vải.','https://nhaxinh.com/wp-content/uploads/2021/10/Tu-ruou-maxine-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2021/10/1000-tu-ruou-maxine-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-2-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-5-768x511.jpg\"]',10,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(23,'Giường Trẻ Em Mini','giuong-tre-em-mini',7800000.00,7200000.00,2,'Giường an toàn cho trẻ em.','https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-1-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Sofa-3-cho-Elegance-mau-nau-da-Cognac-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Elegance-768x495.jpg\"]',6,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(24,'Tủ Quần Áo 4 Cánh','tu-quan-ao-4-canh',18000000.00,NULL,2,'Tủ quần áo MDF phủ Melamine.','https://noithatduyphat.vn/wp-content/uploads/2022/09/k8.jpg','[\"https://noithatduyphat.vn/wp-content/uploads/2022/09/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k8.jpg\"]',12,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(25,'Tủ Đầu Giường Siena','tu-dau-giuong-siena',2200000.00,NULL,2,'Tủ đầu giường ngăn kéo êm.','https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Eden-10T559-SL714834-STONE-768x511.webp','[\"https://nhaxinh.com/wp-content/uploads/2024/10/ghe-thu-gian-Lazboy-Pinnacle-10T512-Da-EL-Olive-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2024/10/Ghe-thu-gian-Lazboy-Enzo-Da-Aqua-Chinh-Co-10T-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Wayland-Da-Madras-Chinh-Co-10T-768x511.jpg\"]',25,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(26,'Bộ Chăn Ga Cao Cấp','bo-chan-ga-cao-cap',1200000.00,990000.00,2,'Chăn ga cotton cao cấp.','https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg','[\"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\"]',50,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(27,'Gối Memory','goi-memory',450000.00,NULL,2,'Gối memory êm ái.','https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mddxi34byxssc3.webp','[\"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk5mwaoy59.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk6qrvks85.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk84pu0277.webp\"]',100,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(28,'Tủ Đựng Đa Năng','tu-dung-da-nang',3400000.00,NULL,2,'Tủ nhỏ đa năng cho phòng ngủ.','https://product.hstatic.net/200000065946/product/pro_mau_tu_nhien_ban_sofa_vline_601_01_ef3e51bcd70b4879bcbbca2928a5a906_master.png','[\"https://product.hstatic.net/200000065946/product/pro_mau_tu_nhien_ban_sofa_vline_601_01_ef3e51bcd70b4879cbbbca2928a5a906_master.png\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_3_57acfab5f9e14e16af5d749ee01a0046_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_camel_sofa_riga_ddf2d2233101431ba50e2ce895bbb423_master.jpg\"]',20,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(29,'Thảm Phòng Ngủ Soft','tham-phong-ngu-soft',1800000.00,1590000.00,2,'Thảm êm cho phòng ngủ.','https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg','[\"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(30,'Bàn Trang Điểm Aurora','ban-trang-diem-aurora',4200000.00,3890000.00,2,'Bàn trang điểm tiện nghi.','https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-3-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-4-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/08/ARMCHAIRDON-CABO-PMA42005-KD1092-6-5.jpg\"]',7,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(31,'Kệ Giày Đa Năng','ke-giay-da-nang',900000.00,NULL,2,'Kệ giày nhỏ gọn.','https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mddxi34byxssc3.webp','[\"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk5mwaoy59.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk6qrvks85.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk84pu0277.webp\"]',40,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(32,'Đèn Đọc Sách','den-doc-sach',350000.00,299000.00,2,'Đèn đọc sách chống mỏi mắt.','https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_6_9536e54d617047f294d531be8ad3e698_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_5_817e0b06ec6a44b0aad431223d348d46_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_7_12a24c9d0d2f4120a6de19632ac14a34_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_xanh_duong_noi_that_moho_ghe_sofa_go_leeds_2_ecc5455e1984473d89d9ce712fcebdae_master.jpg\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(33,'Bộ Nệm Cao Cấp','bo-nem-cao-cap',5600000.00,4760000.00,2,'Nệm êm, hỗ trợ cột sống.','https://nhaxinh.com/wp-content/uploads/2021/10/Tu-ruou-maxine-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2021/10/1000-tu-ruou-maxine-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-2-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2021/10/1000-san-pham-nha-xinh_13-5-768x511.jpg\"]',15,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(34,'Gương Toàn Thân','guong-toan-than',1200000.00,NULL,2,'Gương trang trí lớn.','https://noithatduyphat.vn/wp-content/uploads/2022/09/k8.jpg','[\"https://noithatduyphat.vn/wp-content/uploads/2022/09/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k7.jpg\", \"https://noithatduyphat.vn/wp-content/uploads/2020/08/k8.jpg\"]',20,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(35,'Bộ Đệm Gối Deluxe','bo-dem-goi-deluxe',2200000.00,1990000.00,2,'Bộ đệm gối thoải mái.','https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Eden-10T559-SL714834-STONE-768x511.webp','[\"https://nhaxinh.com/wp-content/uploads/2024/10/ghe-thu-gian-Lazboy-Pinnacle-10T512-Da-EL-Olive-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2024/10/Ghe-thu-gian-Lazboy-Enzo-Da-Aqua-Chinh-Co-10T-768x511.jpg\", \"https://nhaxinh.com/wp-content/uploads/2025/07/Ghe-thu-gian-Lazboy-Wayland-Da-Madras-Chinh-Co-10T-768x511.jpg\"]',50,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(36,'Tủ Lưu Trữ Nhiều Ngăn','tu-luu-tru-nhieu-ngan',4200000.00,3890000.00,2,'Tủ lưu trữ nhỏ gọn.','https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg','[\"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/11.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\", \"https://thamtraisanlacviet.com/wp-content/uploads/2020/11/Tham-nhap-khau-cao-cap-lalee-fee-502-silver.jpg\"]',18,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(37,'Bộ Đệm Giường Trẻ Em','bo-dem-giuong-tre-em',1800000.00,NULL,2,'Đệm cho giường trẻ em.','https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___2__6588ca790ffe457a901cac81e9bce1e4_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___3__089951c7775042d4b861d3d895fb554d_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_noi_that_moho_ghe_sofa_goc_hobro___4__34a45dc38a844b60bf6fb747cc4df00f_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_mau_nau_xam_noi_that_moho_sofa_goc_phai___1__796a299067414ef3acdb39aaa859118e_master.jpg\"]',26,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(38,'Bộ Ga Gối Thoáng Mát','bo-ga-goi-thoang-mat',980000.00,850000.00,2,'Chăn ga thoáng mát.','https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-768x511.jpg','[\"https://nhaxinh.com/wp-content/uploads/2022/07/Goi-Stowe-vai-S6S-1-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Sofa-3-cho-Elegance-mau-nau-da-Cognac-768x495.jpg\", \"https://nhaxinh.com/wp-content/uploads/2022/12/Elegance-768x495.jpg\"]',80,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(39,'Tủ Đầu Giường Kepler','tu-dau-giuong-kepler',1500000.00,NULL,2,'Tủ đầu giường kiểu đơn giản.','https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_1_bf876328513b43fe845face3dac6259a_master.jpg','[\"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_79d67b97b6dd4ff1bb281084b0653ec8_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_2_0d777c2d91794f86bdbfd808ee9807fd_master.jpg\", \"https://product.hstatic.net/200000065946/product/pro_nau_phoi_trang_tu_ke_tv_1m6_oslo_noi_that_moho_3_78d15ffbebf4431d90179ac663f529a0_master.jpg\"]',22,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(40,'Bộ Trang Trí Phòng Ngủ','bo-trang-tri-phong-ngu',780000.00,699000.00,2,'Trang trí phòng ngủ nhỏ gọn.','https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mddxi34byxssc3.webp','[\"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk5mwaoy59.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk6qrvks85.webp\", \"https://down-vn.img.susercontent.com/file/vn-11134207-7ras8-mckbvk84pu0277.webp\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(41,'Tủ Bếp Acrylic','tu-bep-acrylic',85000000.00,79000000.00,3,'Tủ bếp bóng gương, phụ kiện cao cấp.','https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800','[\"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',5,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(42,'Tủ Bếp Amber','tu-bep-amber',42000000.00,35700000.00,3,'Tủ bếp modular tiện nghi.','https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800','[\"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',6,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(43,'Bàn Bếp Di Động','ban-bep-di-dong',3800000.00,3490000.00,3,'Bàn bếp có bánh xe tiết kiệm không gian.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',14,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(44,'Bộ Đồ Ăn Sứ Marina','bo-do-an-marina',1800000.00,NULL,3,'Bộ đồ ăn sứ 12 món.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(45,'Giá Treo Chén Inox','gia-treo-chen-inox',450000.00,NULL,3,'Giá treo chén inox tiện lợi.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800','[\"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',80,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(46,'Máy Hút Mùi SlimPro','may-hut-mui-slimpro',7200000.00,6800000.00,3,'Máy hút mùi công suất cao.','https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800','[\"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\"]',5,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(47,'Máy Rửa Chén Mini','may-rua-chen-mini',8200000.00,7990000.00,3,'Máy rửa chén cho gia đình nhỏ.','https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800','[\"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\"]',4,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(48,'Bồn Rửa Chén Inox','bon-rua-chen-inox',4200000.00,3890000.00,3,'Bồn rửa chén chất liệu inox 304.','https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800','[\"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\"]',10,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(49,'Bộ Dao Thớt Cao Cấp','bo-dao-thot-cao-cap',650000.00,590000.00,3,'Bộ dao thớt nhà bếp chất lượng.','https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800','[\"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',45,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(50,'Tủ Bếp Nhỏ Gọn','tu-bep-nho-gon',22000000.00,19900000.00,3,'Tủ bếp cho không gian nhỏ.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800','[\"https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',9,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(51,'Bàn Ăn Di Động','ban-an-di-dong',3200000.00,2890000.00,3,'Bàn ăn nhỏ linh hoạt.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',20,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(52,'Kệ Gia Vị Treo Tường','ke-gia-vi-treo-tuong',450000.00,NULL,3,'Kệ gia vị tiện dụng.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(53,'Bộ Đồ Nấu Ăn Smart','bo-do-nau-an-smart',2200000.00,1990000.00,3,'Bộ nồi chảo thông dụng.','https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800','[\"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\"]',50,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(54,'Máy Xay Sinh Tố Mini','may-xay-mini',850000.00,749000.00,3,'Máy xay nhỏ gọn.','https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=800','[\"https://images.unsplash.com/photo-1570222094114-d054a817e56b?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(55,'Đèn Bếp LED','den-bep-led',350000.00,299000.00,3,'Đèn bếp chống mỏi mắt.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(56,'Bàn Bar Cao','ban-bar-cao',5200000.00,NULL,3,'Bàn bar cho khu bếp mở.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',8,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(57,'Tủ Đồ Nhà Bếp Multi','tu-do-nha-bep-multi',7800000.00,6990000.00,3,'Tủ lưu trữ đa năng cho bếp.','https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800','[\"https://images.unsplash.com/photo-1556912173-46c336c7fd55?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',11,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(58,'Phụ Kiện Nhà Bếp Set','phu-kien-nha-bep-set',450000.00,NULL,3,'Phụ kiện tiện ích nhỏ gọn.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',100,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(59,'Thớt Gỗ Chopping','thot-go-chopping',220000.00,199000.00,3,'Thớt gỗ chất lượng cao.','https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800','[\"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',200,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(60,'Bàn Soạn Inox','ban-soan-inox',4200000.00,3890000.00,3,'Bàn soạn inox bền bỉ.','https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800','[\"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\"]',12,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(61,'Bộ Bàn Ăn Scala 4 Ghế','bo-ban-an-scala-4',16000000.00,14900000.00,4,'Bộ bàn ăn 4 ghế, mặt gỗ công nghiệp.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',10,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(62,'Bộ Bàn Ăn 6 Ghế','bo-ban-an-6',32000000.00,27200000.00,4,'Bộ bàn ăn gỗ sồi cao cấp.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',6,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(63,'Ghế Ăn Bọc Nệm','ghe-an-boc-nem',1800000.00,1590000.00,4,'Ghế ăn bọc nệm dễ lau chùi.','https://images.unsplash.com/photo-1503602642458-232111445657?w=800','[\"https://images.unsplash.com/photo-1503602642458-232111445657?w=800\", \"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(64,'Đèn Thả Bàn Ăn','den-tha-ban-an',1200000.00,1090000.00,4,'Đèn thả trang trí cho bàn ăn.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',20,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(65,'Tủ Rượu Mini','tu-ruou-mini-2',5200000.00,NULL,4,'Tủ rượu cho không gian ăn uống.','https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800','[\"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',8,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(66,'Bộ Phụ Kiện Bàn Ăn','bo-phu-kien-ban-an',450000.00,NULL,4,'Phụ kiện cho bàn ăn.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',100,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(67,'Khăn Trải Bàn Linen','khan-trai-ban-linen',350000.00,299000.00,4,'Khăn trải bàn chất liệu linen.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800','[\"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',80,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(68,'Bộ Ly Thủy Tinh','bo-ly-thuy-tinh',250000.00,NULL,4,'Bộ ly thủy tinh tinh tế.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',120,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(69,'Bộ Đĩa Sứ Decor','bo-dia-su-decor',450000.00,NULL,4,'Đĩa sứ họa tiết trang nhã.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',90,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(70,'Bộ Bàn Ăn Màu Tối','bo-ban-an-mau-toi',14000000.00,12900000.00,4,'Bộ bàn ăn phong cách cổ điển.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',6,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(71,'Bàn Gấp Di Động','ban-gap-di-dong',2900000.00,2590000.00,4,'Bàn gấp cho không gian nhỏ.','https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800','[\"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\", \"https://images.unsplash.com/photo-1617098900774-8e3c2b8b4b8f?w=800\"]',22,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(72,'Ghế Ăn MDF','ghe-an-mdf',950000.00,850000.00,4,'Ghế ăn giá rẻ chất lượng ổn.','https://images.unsplash.com/photo-1503602642458-232111445657?w=800','[\"https://images.unsplash.com/photo-1503602642458-232111445657?w=800\", \"https://images.unsplash.com/photo-1617098900591-3f90928e8c54?w=800\", \"https://images.unsplash.com/photo-1617098900671-8b287f2e4d67?w=800\"]',70,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(73,'Tấm Lót Chống Trượt','tam-lot-chong-truot',150000.00,NULL,4,'Tấm lót bàn chống trượt.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',200,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(74,'Thảm Dưới Bàn Ăn','tham-duoi-ban-an',1200000.00,1090000.00,4,'Thảm trang trí dưới bàn ăn.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800','[\"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(75,'Đèn Trang Trí Phòng Ăn','den-trang-tri-phong-an',220000.00,199000.00,4,'Đèn trang trí nhỏ gọn.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(76,'Kệ Gia Vị Bếp','ke-gia-vi-bep',450000.00,NULL,4,'Kệ gia vị tiện lợi.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800','[\"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',45,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(77,'Bộ Dao Nhà Bếp','bo-dao-nha-bep',650000.00,590000.00,4,'Bộ dao chất lượng.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',55,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(78,'Tủ Đồ Phòng Ăn','tu-do-phong-an',4200000.00,3890000.00,4,'Tủ nhỏ lưu trữ cho phòng ăn.','https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800','[\"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',18,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(79,'Bộ Nến Trang Trí','bo-nen-trang-tri',250000.00,NULL,4,'Bộ nến cho bữa tối ấm cúng.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',150,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(80,'Bộ Dụng Cụ Tiệc','bo-dung-cu-tiec',980000.00,850000.00,4,'Dụng cụ tiệc tiện lợi.','https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800','[\"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',30,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(81,'Bàn Làm Việc Nova','ban-lam-viec-nova',2900000.00,2465000.00,5,'Bàn xếp gọn phù hợp không gian nhỏ.','https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800','[\"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',22,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(82,'Ghế Ergonomic Apollo','ghe-ergonomic-apollo',7200000.00,6120000.00,5,'Ghế công thái học chống mỏi.','https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800','[\"https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800\", \"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',18,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(83,'Kệ Sách Treo Tường','ke-sach-treo-tuong-2',900000.00,NULL,5,'Kệ sách treo tường đa năng.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',35,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(84,'Đèn Bàn LED Pro','den-ban-led-pro',350000.00,299000.00,5,'Đèn bàn chống mỏi mắt.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(85,'Bảng Ghim Văn Phòng','bang-ghim-van-phong',250000.00,NULL,5,'Bảng ghim cho văn phòng tại nhà.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',80,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(86,'Tủ Lưu Trữ Office','tu-luu-tru-office',4200000.00,3890000.00,5,'Tủ lưu trữ hồ sơ nhỏ gọn.','https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800','[\"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',12,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(87,'Bàn Viết Nhỏ Gọn 2','ban-viet-nho-gon-2',980000.00,NULL,5,'Bàn viết tiện dụng.','https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800','[\"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(88,'Bộ Phụ Kiện Office','bo-phu-kien-office',450000.00,NULL,5,'Phụ kiện văn phòng tiện lợi.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',100,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(89,'Kệ Tài Liệu','ke-tai-lieu',1250000.00,1190000.00,5,'Kệ tài liệu nhiều ngăn.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',25,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(90,'Bàn Làm Việc Gỗ','ban-lam-viec-go',5500000.00,4675000.00,5,'Bàn làm việc gỗ công nghiệp.','https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800','[\"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',20,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(91,'Ghế Văn Phòng Basic','ghe-van-phong-basic',2200000.00,1990000.00,5,'Ghế văn phòng cơ bản.','https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800','[\"https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800\", \"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',70,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(92,'Đèn Downlight Office','den-downlight-office',450000.00,NULL,5,'Đèn downlight cho bàn làm việc.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',80,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(93,'Kệ Tài Liệu Di Động','ke-tai-lieu-di-dong',2900000.00,2590000.00,5,'Kệ di động tiết kiệm không gian.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',15,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(94,'Ghế Xoay Công Thái','ghe-xoay-cong-thai',6500000.00,5900000.00,5,'Ghế xoay thoải mái cho công việc.','https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800','[\"https://images.unsplash.com/photo-1580480055273-228ff5388ef8?w=800\", \"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',25,1,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(95,'Bàn Công Thái Học','ban-cong-thai-hoc',4200000.00,3890000.00,5,'Bàn điều chỉnh chiều cao.','https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800','[\"https://images.unsplash.com/photo-1518455027359-f3f8164ba6bd?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\", \"https://images.unsplash.com/photo-1585659722983-3a675dabf23d?w=800\"]',10,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(96,'Giá Treo Dụng Cụ','gia-treo-dung-cu',450000.00,NULL,5,'Giá treo tiện lợi cho văn phòng.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',60,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(97,'Thảm Chân Bàn','tham-chan-ban',250000.00,NULL,5,'Thảm lót chân bàn chống mòn.','https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800','[\"https://images.unsplash.com/photo-1610701596007-11502861dcfa?w=800\", \"https://images.unsplash.com/photo-1578500494198-246f612d3b3d?w=800\", \"https://images.unsplash.com/photo-1584990347449-39b4aa8c6f69?w=800\"]',100,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(98,'Bộ Đèn LED Điều Chỉnh','bo-den-led-dieu-chinh',980000.00,850000.00,5,'Bộ đèn LED điều chỉnh ánh sáng.','https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800','[\"https://images.unsplash.com/photo-1524484485831-a92ffc0de03f?w=800\", \"https://images.unsplash.com/photo-1556911220-e15b29be8c8f?w=800\", \"https://images.unsplash.com/photo-1595428774223-ef52624120d2?w=800\"]',40,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(99,'Hộc Tủ Di Động','hoc-tu-di-dong',650000.00,NULL,5,'Hộc tủ di động nhỏ.','https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800','[\"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\"]',55,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(100,'Bộ Thiết Bị Họp Trực Tuyến','bo-thiet-bi-hop-truc-tuyen',3200000.00,2890000.00,5,'Bộ webcam + microphone cho họp online.','https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800','[\"https://images.unsplash.com/photo-1565538810643-b5bdb714032a?w=800\", \"https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800\", \"https://images.unsplash.com/photo-1556911220-bff31c812dba?w=800\"]',18,0,1,'2025-12-03 09:46:44',NULL,NULL,NULL),(101,'Tủ Tivi Dalumd (Màu Nâu Hạnh Nhân, 180)','-ivi-alumd-u-u-nh-h-n-180-',6900000.00,3900000.00,1,'Kích thước: Dài 160cm x Rộng 40cm x Cao 50cm\r\n\r\nChất liệu:\r\n\r\nChân tủ: Gỗ cao su tự nhiên\r\nThân tủ: Gỗ công nghiệp MFC/ MDF phủ Melamine chuẩn CARB P2 (*)\r\n(*) Tiêu chuẩn California Air Resources Board xuất khẩu Mỹ, đảm bảo gỗ không độc hại, an toàn sức khỏe.','product_693047d4849f3.jpg',NULL,20,0,1,'2025-12-03 14:20:46',NULL,NULL,NULL);
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) DEFAULT NULL,
  `last_name` varchar(191) DEFAULT NULL,
  `email` varchar(191) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `email_verified` tinyint(1) DEFAULT 0,
  `email_verification_token` varchar(64) DEFAULT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `provider` varchar(50) DEFAULT NULL,
  `provider_id` varchar(191) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `users_provider_unique` (`provider`,`provider_id`),
  KEY `idx_email` (`email`),
  KEY `idx_verification_token` (`email_verification_token`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Google','User','google.user+2004@example.com','','',NULL,NULL,0,NULL,NULL,'google','sim-google-69304cb0d5314','2025-12-03 21:44:00'),(2,'Google','User','google.user+1139@example.com','','',NULL,NULL,0,NULL,NULL,'google','sim-google-69304ea6b4658','2025-12-03 21:52:22'),(3,NULL,NULL,'nduc48328@gmail.com','$2y$10$/FgdvOr8nR2JV7UTEb00weRiXnTUSwbAI9DjQ/IPcYC3qD5d9MoGe','NGUYEN DUC','0919144706','THÔN 1',0,'2db699249fed353f1bb606591810f1778610b4debbd4c79023f13091c67c12c1',NULL,NULL,NULL,'2025-12-03 21:57:29'),(4,NULL,NULL,'bicu@gmail.com','$2y$10$ymbjbboAfVfgMz2m7akB6.Qgw9X./2wmpFnb1xfIkCacw6Lfhpuzq','NGUYEN DUC','0919144706','THÔN 1',1,NULL,NULL,NULL,NULL,'2025-12-03 21:59:17'),(5,NULL,NULL,'nduc@gmail.com','$2y$10$trv5ym0.jvg1fh1xeGBwpOU3TfY9SclokuUkeVP1wVqtQkIoCZ2vC','NGUYEN DUC','0919144706','THÔN 1',1,NULL,NULL,NULL,NULL,'2025-12-17 14:05:11'),(6,NULL,NULL,'huy11252004@gmail.com','$2y$10$Lr4KwA33N0DZa24U94aVxObbqeX9O7jSeAVD3VvLwAp3v/6BmCIoO','xuanduc','0919144706','THÔN 1',1,NULL,NULL,NULL,NULL,'2025-12-17 21:34:09');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-17 21:59:31
