-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: logs_1_15_1
-- ------------------------------------------------------
-- Server version	10.4.24-MariaDB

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
-- Table structure for table `usuario_alta_baja_rol`
--

DROP TABLE IF EXISTS `usuario_alta_baja_rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario_alta_baja_rol` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_desde` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fecha_hasta` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_operador` varchar(250) COLLATE utf8_bin NOT NULL,
  `nombre_operador` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_alta_baja_rol`
--

LOCK TABLES `usuario_alta_baja_rol` WRITE;
/*!40000 ALTER TABLE `usuario_alta_baja_rol` DISABLE KEYS */;
INSERT INTO `usuario_alta_baja_rol` VALUES (6,4,2,'2022-11-15 16:32:27','2022-11-15 16:51:45','127.0.0.1',NULL),(7,4,3,'2022-11-15 16:51:45','2022-11-17 12:34:02','127.0.0.1',NULL),(8,4,2,'2022-11-15 17:14:08','2022-11-17 13:14:21','127.0.0.1',NULL);
/*!40000 ALTER TABLE `usuario_alta_baja_rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_blanqueo`
--

DROP TABLE IF EXISTS `usuario_blanqueo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario_blanqueo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_operador` varchar(250) COLLATE utf8_bin NOT NULL,
  `nombre_operador` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_blanqueo`
--

LOCK TABLES `usuario_blanqueo` WRITE;
/*!40000 ALTER TABLE `usuario_blanqueo` DISABLE KEYS */;
INSERT INTO `usuario_blanqueo` VALUES (6,4,'2022-11-11 16:57:15','127.0.0.1',NULL),(7,4,'2022-11-15 16:18:16','127.0.0.1',NULL),(8,4,'2022-11-17 12:38:04','127.0.0.1',NULL);
/*!40000 ALTER TABLE `usuario_blanqueo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_login`
--

DROP TABLE IF EXISTS `usuario_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(250) COLLATE utf8_bin NOT NULL,
  `fecha_login` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_usuario` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `login_status` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_login`
--

LOCK TABLES `usuario_login` WRITE;
/*!40000 ALTER TABLE `usuario_login` DISABLE KEYS */;
INSERT INTO `usuario_login` VALUES (1,'esantos','2022-11-18 14:16:34','127.0.0.1','1'),(2,'esantos','2022-11-18 15:22:39','127.0.0.1','1'),(3,'esantos','2022-11-22 13:22:44','::1','1'),(4,'victor_182','2022-11-22 13:23:31','::1','1'),(5,'esantos','2022-11-22 13:23:59','::1','1'),(6,'esantos','2022-11-22 13:27:43','127.0.0.1','1'),(7,'','2022-11-22 13:44:17','127.0.0.1','2'),(8,'esantos','2022-11-22 14:48:51','::1','1'),(9,'esantos','2022-11-22 14:52:46','127.0.0.1','1'),(10,'esantos','2022-11-22 14:54:37','127.0.0.1','1'),(11,'esantos','2022-11-23 11:52:44','127.0.0.1','1'),(12,'victor','2022-11-23 11:54:29','127.0.0.1','1'),(13,'esantos','2022-11-23 11:58:32','127.0.0.1','1'),(14,'victor','2022-11-23 11:58:48','127.0.0.1','1'),(15,'esantos','2022-11-25 11:54:56','127.0.0.1','1'),(16,'esantos','2022-11-25 14:33:57','127.0.0.1','1'),(17,'esantos','2022-11-28 11:51:58','::1','1'),(18,'esantos','2022-11-28 11:53:27','::1','1'),(19,'esantos','2022-11-28 11:54:04','::1','1'),(20,'esantos','2022-11-28 11:54:55','::1','1'),(21,'esantos','2022-11-28 11:56:51','::1','1'),(22,'esantos','2022-11-28 11:58:21','::1','1'),(23,'esantos','2022-11-28 12:02:31','127.0.0.1','1'),(24,'esantos','2022-11-28 12:22:08','127.0.0.1','1'),(25,'esantos','2022-11-28 12:22:18','127.0.0.1','1'),(26,'esantos','2022-11-28 12:22:43','127.0.0.1','1'),(27,'esantos','2022-11-28 12:25:21','127.0.0.1','1'),(28,'esantos','2022-11-28 13:19:36','127.0.0.1','1'),(29,'esantos','2022-11-28 14:17:50','127.0.0.1','1'),(30,'esantos','2022-11-28 16:24:09','127.0.0.1','1'),(31,'esantos','2022-11-28 16:37:40','127.0.0.1','1'),(32,'esantos','2022-11-29 12:11:45','127.0.0.1','1'),(33,'esantos','2022-11-29 12:59:07','127.0.0.1','1');
/*!40000 ALTER TABLE `usuario_login` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-12-01 10:22:11
