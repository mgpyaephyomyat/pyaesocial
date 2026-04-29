-- MySQL dump 10.13  Distrib 8.0.32, for Win64 (x86_64)
--
-- Host: localhost    Database: pyae_social
-- ------------------------------------------------------
-- Server version	8.0.32

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `comment` text NOT NULL,
  `user_id` int NOT NULL,
  `post_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=53 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comments`
--

LOCK TABLES `comments` WRITE;
/*!40000 ALTER TABLE `comments` DISABLE KEYS */;
INSERT INTO `comments` VALUES (1,'rtgtyh',4,22),(2,'bbbb',4,22),(3,'gbyt',4,22),(4,'fdbvrgtbn',4,14),(5,'dfbgf',4,22),(6,'gbtry',4,22),(7,'rfregrth',4,22),(8,'hii',4,22),(9,'nnn',4,22),(10,'bty',4,22),(11,'nnn',4,22),(12,'mmm',4,22),(13,'///',4,22),(14,',,,',4,22),(15,'tgtrh',4,22),(16,'gfbg',4,22),(17,'rtgtr',4,22),(18,'btty',4,22),(19,'rgtg',4,22),(20,'rgtg',4,22),(21,'rgtg',4,22),(22,'rgtg',4,22),(23,'rgtg',4,22),(24,'rgtg',4,22),(25,'rgtg',4,22),(26,'ygjy',4,22),(27,'ygjy',4,22),(28,'ygjy',4,22),(29,'ygjy',4,22),(30,'ygjy',4,22),(31,'ygjy',4,22),(32,'yyhn',4,22),(33,'vvv',4,22),(34,'vtt',4,22),(35,'fvrthbyt',4,22),(36,'zzzz',4,22),(37,'zzzz',4,22),(38,'dv',4,22),(39,'11111',4,22),(40,'hyhy',4,22),(41,'mmm',4,22),(42,'efrf',4,22),(43,'efrf',4,22),(44,'thrtrh',4,22),(45,'vvvv',4,22),(46,'mmm',4,22),(47,'123',4,13),(48,'bnbbnnb',4,13),(49,'helllo',4,21),(50,'hello1',4,21),(51,'hiii',4,21),(52,'ok',7,23);
/*!40000 ALTER TABLE `comments` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-04-10 19:13:21
