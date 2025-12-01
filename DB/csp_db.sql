-- MySQL dump 10.19  Distrib 10.3.39-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: csp_db
-- ------------------------------------------------------
-- Server version	10.3.39-MariaDB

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
-- Current Database: `csp_db`
--

/*!40000 DROP DATABASE IF EXISTS `csp_db`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `csp_db` /*!40100 DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci */;

USE `csp_db`;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `ID` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `customer_name` text NOT NULL,
  `phone` text NOT NULL,
  `adhar` text NOT NULL,
  `transaction_mode` set('AEPS','ATM','OTHERS','NEW A/C','APY','PMJJBY','PMSBY','PASSBOOK_UPDATE','AXIS A/C','AXIS CURRENT A/C') NOT NULL,
  `transaction_type` set('DEPOSIT','WITHDRAWAL','FUND TRANSFER','PAN','AADHAAR','OTHERS','ATM WITHDRAWAL') NOT NULL,
  `amount` float NOT NULL,
  `remarks` varchar(1000) NOT NULL,
  `userID` bigint(20) NOT NULL,
  `ac_no` bigint(20) NOT NULL,
  `ac_opening_id` bigint(20) NOT NULL,
  `status` set('Processing','A/C Generated','Delivered','Informed') NOT NULL DEFAULT 'Processing',
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=40277 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `ID` bigint(20) NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `name` text NOT NULL,
  `email` text NOT NULL,
  `phone` text NOT NULL,
  `shop_name` text NOT NULL,
  `password` varchar(1000) NOT NULL, /*md5 hash*/
  `address` varchar(1000) NOT NULL,
  `found_via` text NOT NULL,
  `status` set('0','1','2') NOT NULL DEFAULT '0',
  `valid_til` set('1','3','6','12') NOT NULL DEFAULT '12',
  `activation_date` text NOT NULL,
  `cash_amount` float NOT NULL,
  `enable_refer` set('0','1') NOT NULL DEFAULT '0',
  `refer_code` text NOT NULL,
  `upline` text NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
