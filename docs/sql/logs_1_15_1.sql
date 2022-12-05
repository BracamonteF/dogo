-- MariaDB dump 10.19  Distrib 10.4.25-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: logs_1_15_1
-- ------------------------------------------------------
-- Server version	10.4.25-MariaDB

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
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_login`
--

LOCK TABLES `usuario_login` WRITE;
/*!40000 ALTER TABLE `usuario_login` DISABLE KEYS */;
INSERT INTO `usuario_login` VALUES (1,'Victro_182','2022-11-17 15:56:43','::1','0'),(2,'VICTOR_182','2022-11-17 15:56:57','::1','2'),(3,'fbracamonte','2022-11-17 16:08:27','::1','0'),(4,'fbraca','2022-11-17 16:08:40','::1','2'),(5,'VICTOR_182','2022-11-17 16:09:18','::1','2'),(6,'fbraca','2022-11-17 16:10:46','::1','2'),(7,'asdsadsa','2022-11-17 16:11:43','::1','0'),(8,'fbraca','2022-11-17 16:15:18','::1','2'),(9,'esantos','2022-11-17 16:15:44','::1','2'),(10,'esantos','2022-11-17 16:18:56','::1','2'),(11,'esantos','2022-11-17 16:20:29','::1','2'),(12,'esantos','2022-11-17 16:21:04','::1','2'),(13,'fbraca','2022-11-17 16:23:32','::1','2'),(14,'VICTOR_182','2022-11-17 16:23:50','::1','1'),(15,'VICTOR_182','2022-11-17 16:24:26','::1','2'),(16,'fbracamonte','2022-11-18 11:16:43','::1','0'),(17,'VICTOR_182','2022-11-18 11:17:10','::1','2'),(18,'fbraca','2022-11-18 13:02:25','::1','2'),(19,'esantos','2022-11-18 15:53:34','::1','1'),(20,'esantos','2022-11-18 17:30:18','::1','1'),(21,'esantos','2022-11-18 17:47:30','::1','1'),(22,'esantos','2022-11-18 17:50:30','::1','1'),(23,'fbraca','2022-11-22 13:29:32','::1','1'),(24,'esantos','2022-11-22 13:29:44','::1','1'),(25,'victor_32','2022-11-22 13:29:56','::1','2'),(26,'VICTOR_182','2022-11-22 13:30:19','::1','1'),(27,'','2022-11-24 13:46:03','::1','2'),(28,'victor','2022-11-24 13:49:34','::1','2'),(29,'esantos','2022-11-24 13:49:41','::1','1'),(30,'VICTOR_182','2022-11-24 13:49:51','::1','1'),(31,'fbraca','2022-11-28 11:32:37','::1','1'),(32,'fbracamonte','2022-11-28 12:07:17','::1','2'),(33,'fbraca','2022-11-28 12:07:24','::1','1'),(34,'fbraca','2022-11-28 12:08:33','::1','1'),(35,'fbraca','2022-11-28 12:13:18','127.0.0.1','1'),(36,'fbraca','2022-11-28 12:22:25','::1','1'),(37,'fbraca','2022-11-28 12:26:41','127.0.0.1','1'),(38,'fbraca','2022-11-28 14:25:23','::1','1'),(39,'fbraca','2022-11-29 12:40:40','::1','1'),(40,'victor','2022-11-29 13:23:32','::1','2'),(41,'VICTOR_182','2022-11-29 13:23:38','::1','1'),(42,'fbraca','2022-11-30 15:10:40','::1','1'),(43,'fbraca','2022-12-01 12:04:09','::1','1'),(44,'fbraca','2022-12-02 13:42:23','::1','2'),(45,'fbraca','2022-12-02 13:42:30','::1','2'),(46,'fbraca','2022-12-02 13:47:29','::1','1'),(47,'VICTOR_182','2022-12-02 15:36:20','::1','1'),(48,'fbraca','2022-12-02 16:09:21','::1','1');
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

-- Dump completed on 2022-12-02 13:09:38
