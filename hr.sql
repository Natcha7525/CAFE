employee-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               11.4.2-MariaDB - mariadb.org binary distribution
-- Server OS:                    Win64
-- HeidiSQL Version:             12.6.0.6765
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for cafeeiei
CREATE DATABASE IF NOT EXISTS `cafeeiei` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `cafeeiei`;

-- Dumping structure for table cafeeiei.cart
CREATE TABLE IF NOT EXISTS `cart` (
  `cart_ID` int(11) NOT NULL AUTO_INCREMENT,
  `employee_ID` int(11) NOT NULL,
  `product_ID` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`cart_ID`),
  KEY `employee_ID` (`employee_ID`),
  KEY `product_ID` (`product_ID`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`employee_ID`) REFERENCES `employee` (`Employee_ID`),
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_ID`) REFERENCES `products` (`product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.cart: ~3 rows (approximately)
DELETE FROM `cart`;
INSERT INTO `cart` (`cart_ID`, `employee_ID`, `product_ID`, `quantity`) VALUES
	(15, 1, 13, 1),
	(16, 1, 17, 1),
	(17, 1, 18, 1);

-- Dumping structure for table cafeeiei.employee
CREATE TABLE IF NOT EXISTS `employee` (
  `Employee_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Employee_name` varchar(255) DEFAULT NULL,
  `Phonenumber` varchar(10) DEFAULT NULL,
  `Department_name` varchar(255) DEFAULT NULL,
  `Salary` decimal(15,2) DEFAULT NULL,
  `Username` varchar(40) NOT NULL,
  `Password` varchar(40) NOT NULL,
  `User_level` set('manager','employee') NOT NULL,
  PRIMARY KEY (`Employee_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.employee: ~5 rows (approximately)
DELETE FROM `employee`;
INSERT INTO `employee` (`Employee_ID`, `Employee_name`, `Phonenumber`, `Department_name`, `Salary`, `Username`, `Password`, `User_level`) VALUES
	(1, 'admin', '0123456789', 'admin', 1.00, 'admin', '0000', 'employee'),
	(7, 'Natcha11', '0658648471', 'mannager', 100000000000.00, 'test', '0000', 'manager'),
	(12, 'วันดี ทองสุระวิโรจน์', '0000000000', 'mannager', 9999999999.00, 'วันดี', '2222', 'manager'),
	(14, 'สมสัก', '0123456789', 'employee', -8.00, 'สมสัก', '4444', 'employee');

-- Dumping structure for table cafeeiei.orderdetails
CREATE TABLE IF NOT EXISTS `orderdetails` (
  `detail_ID` int(11) NOT NULL AUTO_INCREMENT,
  `order_ID` int(11) NOT NULL,
  `product_ID` int(11) NOT NULL,
  `Quantity` int(11) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `orderdate` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`detail_ID`),
  KEY `order_ID` (`order_ID`),
  KEY `product_ID` (`product_ID`),
  CONSTRAINT `orderdetails_ibfk_1` FOREIGN KEY (`order_ID`) REFERENCES `orders` (`order_ID`),
  CONSTRAINT `orderdetails_ibfk_2` FOREIGN KEY (`product_ID`) REFERENCES `products` (`product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.orderdetails: ~3 rows (approximately)
DELETE FROM `orderdetails`;
INSERT INTO `orderdetails` (`detail_ID`, `order_ID`, `product_ID`, `Quantity`, `Price`, `orderdate`) VALUES
	(26, 26, 13, 1, 5.00, '2024-10-07 09:43:51'),
	(27, 27, 17, 1, 50.00, '2024-10-07 09:44:23');

-- Dumping structure for table cafeeiei.orders
CREATE TABLE IF NOT EXISTS `orders` (
  `order_ID` int(11) NOT NULL AUTO_INCREMENT,
  `order_date` datetime DEFAULT current_timestamp(),
  `total_amount` decimal(10,2) NOT NULL,
  PRIMARY KEY (`order_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.orders: ~2 rows (approximately)
DELETE FROM `orders`;
INSERT INTO `orders` (`order_ID`, `order_date`, `total_amount`) VALUES
	(26, '2024-10-07 09:43:51', 5.00),
	(27, '2024-10-07 09:44:23', 50.00);

-- Dumping structure for table cafeeiei.products
CREATE TABLE IF NOT EXISTS `products` (
  `product_ID` int(11) NOT NULL AUTO_INCREMENT,
  `Productname` varchar(255) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `Price` int(11) NOT NULL,
  `Category` varchar(255) NOT NULL,
  `Product_type` set('coffee','cake','snak') NOT NULL DEFAULT '' COMMENT 'ประเภท',
  PRIMARY KEY (`product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.products: ~4 rows (approximately)
DELETE FROM `products`;
INSERT INTO `products` (`product_ID`, `Productname`, `description`, `Price`, `Category`, `Product_type`) VALUES
	(13, 'ชานมสด', NULL, 5, '1', 'coffee'),
	(16, 'โกโก้นม', NULL, 60, '20', 'coffee'),
	(17, 'ลาเต้', NULL, 50, '3', 'coffee'),
	(18, 'แขนซ้าย', NULL, 50, '2', 'snak'),
	(20, 'เค้กบ้านสวน', NULL, 69, '20', 'cake');

-- Dumping structure for table cafeeiei.suppliers
CREATE TABLE IF NOT EXISTS `suppliers` (
  `Supplier_ID` int(11) NOT NULL AUTO_INCREMENT,
  `SupName` varchar(255) NOT NULL,
  `Phone` varchar(50) NOT NULL DEFAULT '',
  `SupAddress` varchar(255) NOT NULL,
  `Product_ID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `UnitPrice` int(11) DEFAULT NULL,
  `Delivery_Date` date DEFAULT NULL,
  PRIMARY KEY (`Supplier_ID`),
  KEY `Product_ID` (`Product_ID`),
  CONSTRAINT `suppliers_ibfk_1` FOREIGN KEY (`Product_ID`) REFERENCES `products` (`product_ID`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table cafeeiei.suppliers: ~2 rows (approximately)
DELETE FROM `suppliers`;
INSERT INTO `suppliers` (`Supplier_ID`, `SupName`, `Phone`, `SupAddress`, `Product_ID`, `Quantity`, `UnitPrice`, `Delivery_Date`) VALUES
	(20, 'ต้อม', '87654', ';;;;;;;', 13, 1, 2, '2024-10-06');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
