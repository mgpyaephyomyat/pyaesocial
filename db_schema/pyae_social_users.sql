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
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(45) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `phone` varchar(45) NOT NULL,
  `dob` date NOT NULL,
  `gender` varchar(45) NOT NULL,
  `address` varchar(45) NOT NULL,
  `photo` varchar(45) NOT NULL DEFAULT 'empty1.png',
  `created_date` date NOT NULL,
  `modified_date` date NOT NULL,
  `role` varchar(10) NOT NULL DEFAULT 'user',
  `status` varchar(20) DEFAULT 'active',
  PRIMARY KEY (`id`),
  UNIQUE KEY `idid_UNIQUE` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'david','david@gmail.com','123','09575772','2025-09-06','male','Yangon','empty1.png','2025-09-06','2025-09-06','user','active'),(2,'Pyae Phyo Myat','pyaephyomyat28102004@gmail.com','123','09696501663','2025-05-08','male','Hlaing Township, Yangon','681ee5c386688_world-cup-messi.jpg','2025-05-10','2025-05-10','admin','active'),(3,'lemon tree','pyaephyomyat28102004@gmail.com','154318','09696501663','2025-05-08','female','Hlaing Township, Yangon','','2025-05-10','2025-05-10','user','active'),(4,'Pyae Phyoe Myat','pyaephyomyat28102004@gmail.com','2488','09696501663','2004-10-28','male','Hlaing Township, Yangon','681ed4f4a02ff_world-cup-messi.jpg','2025-05-10','2025-05-10','user','active'),(5,'Aung Aung','aung@gmail.com','222','09758245882','2025-05-07','male','','','2025-05-15','2025-05-15','user','active'),(6,'Kyaw','pyaephyomyat28102004@gmail.com','333','09696501663','2025-05-17','male','Hlaing Township, Yangon','','2025-05-15','2025-05-15','user','active'),(7,'Pyae Phyoe','pyaephyomyat28102004@gmail.com','1234','09262788693','2026-03-04','male','Hlaing Township, Yangon','69acf7cd98f00_69acf7b2e7103_bagan.jpg','2026-03-08','2026-03-08','user','active');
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

-- Dump completed on 2026-04-10 19:13:21
