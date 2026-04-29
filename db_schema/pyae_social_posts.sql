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
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(45) NOT NULL,
  `description` text NOT NULL,
  `post_photo` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `created_date` date NOT NULL,
  `modified_date` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_UNIQUE` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (12,'Tvvv','The Tourer V variant is particularly well-known among car tuners. It features the 1JZ-GTE turbo engine, a legendary powerplant capable of handling high horsepower with proper upgrades. The Mark II shares its platform with the Toyota Chaser and Cresta, making it part of the famous JZX family.','681ef01c61fc9_toyota-mark-2.jpg',1,'2025-05-10','2025-05-10'),(13,'','Due to their popularity, the Minions got their own spin-off movie, Minions (2015), which explored their origins and how they met Gru. They also appear in the sequels Despicable Me 2 (2013), Despicable Me 3 (2017), and Minions: The Rise of Gru (2022).','681ef095c5632_minions-4k-wallpapers.jpg',1,'2025-05-10','2025-05-10'),(14,'','The Minions are small, yellow, pill-shaped creatures who first appeared in the animated movie Despicable Me (2010), produced by Illumination Entertainment. They are known for their playful, mischievous nature, slapstick humor, and unique language—a mix of gibberish and words from various languages, often called \"Minionese.\"','681ef0a728d57_minions-8k-wallpapers.webp',1,'2025-05-10','2025-05-10'),(15,'Crown','The 2002 Toyota Crown belongs to the S170 series, which was produced from 1999 to 2003. Known for its elegance, comfort, and smooth performance, the Crown is a full-size luxury sedan primarily sold in Japan and some Asian markets. It’s one of Toyota’s longest-running nameplates, often seen as a symbol of status and executive style in Japan.','68217a7a59962_toyota-crown-wallpapers.jpg',4,'2025-05-12','2025-05-12'),(16,'Toyota Mark II JZX110 (2000–2004)','The Toyota Mark II JZX110 is the final generation of the iconic Mark II series, produced between 2000 and 2004. It’s part of Toyota’s X110 platform, succeeding the X100 series (which included the beloved JZX100). The JZX110 maintained the Mark II\'s reputation as a balanced blend of luxury, practicality, and sporty performance—especially in the Tourer V variant.','68217dd351328_toyota-mark-2-wallpapers.jpg',4,'2025-05-12','2025-05-12'),(17,'Toyota Chaser','The Toyota Chaser was a mid-size, rear-wheel-drive sedan produced mainly for the Japanese domestic market (JDM) between 1977 and 2001. It\'s part of Toyota\'s \"X\" car family, closely related to the Mark II and Cresta. Among enthusiasts, the JZX90 and JZX100 generations of the Chaser are particularly iconic due to their performance, tuning potential, and drift culture relevance.','68217f077f052_toyota-chaser-wallpapers.jpg',4,'2025-05-12','2025-05-12'),(21,'Banana1','tgbrtbgtr1','6825f6887552b_toyota-mark-2.jpg',4,'2025-05-15','2025-05-15'),(22,'111','224','',4,'2025-05-15','2025-05-19'),(23,'?','Hi, im new here','69acfd6eb3adf_69acf7b2e7103_bagan.jpg',7,'2026-03-08','2026-03-08');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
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
