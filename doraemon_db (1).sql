-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 02, 2026 at 05:40 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `doraemon_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` int(11) NOT NULL,
  `item_name` varchar(255) NOT NULL,
  `item_description` text NOT NULL,
  `item_image` varchar(255) NOT NULL,
  `type_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `item_name`, `item_description`, `item_image`, `type_id`) VALUES
(1, 'ประตูไปไหนก็ได้', 'ประตูสีชมพูที่เมื่อเปิดออกจะพาไปสถานที่ใดก็ได้ตามที่นึกคิด', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcReVWFvWR4Gyo5g9lTy86JyhURvVmJXnpPCsLNDb1be8Q&s=10', 1),
(2, 'ไฟฉายย่อส่วน', 'เมื่อฉายแสงใส่สิ่งใด สิ่งนั้นจะย่อขนาดเล็กลงทันที', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSLwj5KbaYvFKcISvRG2Rq2Qji3w9Eq4a3yQvHmsUjaLA&s=10', 2),
(3, 'คอปเตอร์ไม้ไผ่', 'อุปกรณ์ติดศีรษะที่ช่วยให้สามารถบินไปบนอากาศได้อย่างอิสระ', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRiJmyuvcSJryUh415MAdJSDPA_lenPnn_iQuelIe9FMA&s=10', 3),
(4, 'ขนมปังช่วยจำ', 'เพียงแปะขนมปังลงบนหนังสือแล้วกินเข้าไป จะจำเนื้อหานั้นได้แม่นยำ', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcR2QLF2dcw7W2-LLVbJP_dyhM_0JeCscm1j-Vjd2_mT3Q&s=10', 4),
(5, 'ผ้าคลุมล่องหน', 'ผ้าคลุมพิเศษที่เมื่อห่มแล้วจะกลมกลืนกับสภาพแวดล้อม', 'https://img.online-station.net/_content/2018/0423/gallery/1524490007.jpg', 5),
(6, 'วุ้นแปลภาษา', 'วุ้นสี่เหลี่ยมเมื่อรับประทานเข้าไปแล้ว จะทำให้ผู้ใช้สามารถพูด ฟัง อ่าน และเขียนได้ทุกภาษาในจักรวาล รวมถึงภาษาของมนุษย์ต่างดาว', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSSEWmg1zLqJqQrqg2Lfyl02j_JY2l5LMigDKw45tWPOsDCVeneHEW4_F8&s=10', 3);

-- --------------------------------------------------------

--
-- Table structure for table `type`
--

CREATE TABLE `type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `type`
--

INSERT INTO `type` (`type_id`, `type_name`) VALUES
(1, 'การเดินทางและกาลเวลา'),
(2, 'ปรับเปลี่ยนรูปร่างและขนาด'),
(3, 'ชีวิตประจำวันและความบันเทิง'),
(4, 'เสริมทักษะและการเรียน'),
(5, 'การต่อสู้และการป้องกันตัว');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`);

--
-- Indexes for table `type`
--
ALTER TABLE `type`
  ADD PRIMARY KEY (`type_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `type`
--
ALTER TABLE `type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
