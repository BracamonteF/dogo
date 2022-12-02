-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: dogo_2_0_2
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
-- Table structure for table `articulo`
--

DROP TABLE IF EXISTS `articulo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articulo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_nomenclador` int(11) NOT NULL,
  `codigo` int(10) unsigned DEFAULT NULL,
  `fk_unidad_medida` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `numerado` char(1) NOT NULL,
  `fecha_alta` int(11) NOT NULL,
  `resumen` char(1) NOT NULL,
  `ubicacion` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ARTICULO_UNIDAD_MEDIDA` (`fk_unidad_medida`),
  KEY `fk_NOMENCLADOR` (`fk_nomenclador`)
) ENGINE=InnoDB AUTO_INCREMENT=150 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articulo`
--

LOCK TABLES `articulo` WRITE;
/*!40000 ALTER TABLE `articulo` DISABLE KEYS */;
INSERT INTO `articulo` VALUES (1,256,1,161,'GASOIL','0',20221026,'0',''),(2,256,2,161,'ACEITE 927 DIESEL','0',20221101,'0',''),(3,275,1,173,'DISCO DE CORTE MEDIDAS VS AMOLADORA','0',20221101,'0',''),(4,256,3,161,'KIT DE FILTRO TOYOTA 2.8','0',20221101,'0',''),(5,292,1,173,'RESALTADOR','0',20221101,'0',''),(6,256,4,161,'ACEITE HIDROMOVIL 17 ATF','0',20221101,'0',''),(7,231,1,0,'RESMA DE PAPEL OFICIO','0',20221101,'0',''),(8,296,1,161,'ANTICONGELANTE PARA AGUA','0',20221102,'0',''),(9,234,1,173,'PAPEL HIGIENICO INDUSTRIAL','0',20221102,'0',''),(10,291,1,173,'BOLSAS DE RESIDUOS 95X 110-LIMPIEZA','0',20221102,'0',''),(11,296,2,173,'CINTA AISLADORA ','0',20221102,'0',''),(12,324,1,173,'ALQUILER EQ.FOTOCOPIADOR','0',20221102,'0',''),(13,252,1,161,'ALCOHOL EN GEL X 1 LITRO','0',20221102,'0',''),(14,296,3,173,'PINCELES MV','0',20221102,'0',''),(15,291,2,161,'LAVANDINA','0',20221102,'0',''),(16,231,2,0,'RESMA PAPEL A4','0',20221102,'0',''),(17,291,3,173,'TRAPO REJILLA','0',20221102,'0',''),(18,252,2,173,'ALCOHOL X 500CC','0',20221102,'0',''),(19,313,1,173,'GAS X 45 KILOS','0',20221102,'0',''),(20,291,4,173,'TRAPO DE PISO','0',20221102,'0',''),(21,291,5,173,'PAPEL EN ROLLO P/COCINA ','0',20221102,'0',''),(22,275,2,173,'RODILLO MV','0',20221102,'0',''),(23,291,6,173,'DETERGENTE','0',20221102,'0',''),(24,296,4,173,'GUANTES DE VAQUETA ','0',20221102,'0',''),(25,296,5,173,'TERMINAL P/CABLE OJAL VS','0',20221102,'0',''),(26,296,6,174,'TORNILLO PTA AGUJA M.VS','0',20221102,'0',''),(27,256,5,161,'LIQUIDO PARA FRENO','0',20221102,'0',''),(28,291,7,173,'LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF','0',20221102,'0',''),(29,296,7,173,'LIJA M.VS','0',20221102,'0',''),(30,291,8,173,'PINOLUX O SIMILAR X 900 ML','0',20221102,'0',''),(31,292,2,173,'BOLIGRAFOS','0',20221108,'0',''),(32,296,8,173,'FILTRO COMBUSTIBLE-MC28-MARENGO','0',20221108,'0',''),(33,296,9,173,'FUSIBLES VARIOS','0',20221108,'0',''),(34,255,1,161,'ESMALTE SINTETICO COLORES VS','0',20221108,'0',''),(35,433,1,173,'BARBIJOS','0',20221108,'0',''),(36,256,6,161,'ACEITE 4T/10W40 SEMISINT.M.HONDA','0',20221108,'0',''),(37,222,1,173,'CHALECO REFLECTIVO','0',20221108,'0',''),(38,296,10,173,'PRECINTOS PLASTICOS','0',20221108,'0',''),(39,296,11,173,'CANDADOS MEDIDAS VS','0',20221108,'0',''),(40,244,1,173,'CUBIERTAS 295/R22.5 S/T','0',20221108,'0',''),(41,292,3,173,'CINTA DE EMBALAR','0',20221108,'0',''),(42,296,12,173,'LAMPARA 12V H4','0',20221108,'0',''),(43,292,4,173,'FOLIOS PLASTICOS','0',20221108,'0',''),(44,296,13,174,'ALAMBRE DE ATAR VS','0',20221108,'0',''),(45,291,9,173,'DESODORANTE DE AMBIENTE','0',20221108,'0',''),(46,292,5,173,'CINTA ENMASCARAR','0',20221108,'0',''),(47,256,7,174,'GRASA DE LITIO 62 EP','0',20221108,'0',''),(48,222,2,173,'MAMELUCO DE TRABAJO M/VS','0',20221108,'0',''),(49,296,14,174,'ELECTRODO 6013 DE 2.5MM','0',20221108,'0',''),(50,296,15,174,'TORNILLO T1/T2-MECHA VS','0',20221108,'0',''),(51,255,2,161,'PINTURA BLANCA (LATEX)','0',20221108,'0',''),(52,296,16,173,'KIT DE FILTRO TOYOTA 3.0','0',20221108,'0',''),(53,296,17,173,'BULON COMPLETO','0',20221108,'0',''),(54,296,18,173,'PANEL LED ','0',20221109,'0',''),(55,291,10,173,'ESPONJA PLASTICA','0',20221109,'0',''),(56,251,1,161,'UREA','0',20221109,'0',''),(57,256,8,173,'AFLOJATODO AEROSOL','0',20221109,'0',''),(58,255,3,161,'THINNER ','0',20221109,'0',''),(59,296,19,173,'CUCHILLAS BLACK CAT BLADES ','0',20221109,'0',''),(60,291,11,173,'PAPEL HIGIENICO ','0',20221109,'0',''),(61,256,9,161,'ACEITE HIDROMOVIL 80W90 DIFERENCIAL','0',20221109,'0',''),(62,256,10,173,'ESPONJA DE ACERO','0',20221109,'0',''),(63,436,1,173,'PC-COMPLETA','0',20221109,'0',''),(64,296,20,173,'TARUGOS FICHER MED.VARIAS','0',20221109,'0',''),(65,291,12,173,'TRAPO FRANELA','0',20221109,'0',''),(66,296,21,173,'BATERIA 12 X 180','0',20221109,'0',''),(67,296,22,173,'LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL','0',20221109,'0',''),(68,296,23,173,'CRUCETA DE CARDAN','0',20221109,'0',''),(69,296,24,173,'ABRAZADERA MEDIDAS VS','0',20221109,'0',''),(70,222,3,173,'GUANTES DE ALGODON MOTEADO (HILO)','0',20221109,'0',''),(71,296,25,173,'INYECTOR TOYOTA 3.0','0',20221109,'0',''),(72,291,13,173,'BOLSAS DE RESIDUOS','0',20221109,'0',''),(73,291,14,174,'TRAPO USOS VARIOS','0',20221109,'0',''),(74,296,26,173,'ESCOBILLA LIMPIA PARABRISA','0',20221109,'0',''),(75,291,15,161,'LIMPIA VIDRIOS','0',20221109,'0',''),(76,296,27,161,'LIMPIA INYECTOR','0',20221109,'0',''),(77,296,28,173,'TORNILLO AUTOPERFORANTE','0',20221109,'0',''),(78,255,4,173,'AEROSOL COLORES VS','0',20221109,'0',''),(79,296,29,173,'CERRADURA P/PUERTA TRABEX','0',20221111,'0',''),(80,296,30,173,'TEFLON 1/2 -3/4','0',20221111,'0',''),(81,291,16,173,'JABON TOCADOR','0',20221111,'0',''),(82,222,4,173,'GUANTES PAMPERO','0',20221111,'0',''),(83,291,17,173,'JABON EN POLVO','0',20221111,'0',''),(84,291,18,173,'JABON DE PAN','0',20221111,'0',''),(85,291,19,173,'LUSTRAMUEBLE','0',20221111,'0',''),(86,291,20,173,'VIRULANA','0',20221111,'0',''),(87,244,2,173,'CUBIERTAS 265/65/17','0',20221111,'0',''),(88,265,1,173,'CEMENTO X 50 K','0',20221111,'0',''),(89,296,31,173,'BORNE POSITIVO P/BATERIA','0',20221111,'0',''),(90,296,32,173,'MECHA DE ACERO RAPIDO','0',20221111,'0',''),(91,291,21,173,'BOLSAS RESIDUO X TAMBOR','0',20221111,'0',''),(92,44,1,173,'ANTIPARRA TRANSPARENTE','0',20221111,'0',''),(93,292,6,173,'LAPIZ CORRECTOR','0',20221111,'0',''),(94,291,22,173,'LIMPIA HORNO','0',20221111,'0',''),(95,296,33,174,'ELECTRODO 7015 3MM CONARCO','0',20221111,'0',''),(96,292,7,173,'TACOS ADHESIVOS','0',20221111,'0',''),(97,296,34,173,'BATERIA 12 X 90 ','0',20221111,'0',''),(98,296,35,173,'BORNE NEGATIVO P/BATERIA','0',20221111,'0',''),(99,296,36,173,'JGO. PASTILLA FRENO TOYOTA','0',20221111,'0',''),(100,296,37,173,'FICHA HEMBRA/MACHO','0',20221111,'0',''),(101,296,38,173,'LAMPARA LED M/VS','0',20221111,'0',''),(102,256,11,161,'ACEITE 75W90-SINTETICO-','0',20221111,'0',''),(103,252,3,161,'ALCOHOL FINO (ETILICO) X 1LTS','0',20221111,'0',''),(104,293,1,173,'REFLECTORES VARIOS','0',20221111,'0',''),(105,292,8,173,'SELLO OFICINA','0',20221111,'0',''),(106,292,9,173,'MARCADORES (RESALTADORES)','0',20221111,'0',''),(107,258,1,173,'CONO PLASTICO DE SEÑALIZACION','0',20221111,'0',''),(108,256,12,161,'NAFTA SUPER','0',20221111,'0',''),(109,292,10,173,'CAJA DE ARCHIVO','0',20221111,'0',''),(110,275,3,173,'SUJETACARGA-ESLINGA','0',20221111,'0',''),(111,292,11,173,'CORRECTOR CINTA','0',20221111,'0',''),(112,291,23,173,'REPASADOR','0',20221111,'0',''),(113,44,2,173,'BORCEGUI TRABAJO VS','0',20221111,'0',''),(114,244,3,173,'CUBIERTA 295/80/R22.5 C/TACO','0',20221111,'0',''),(115,292,12,173,'SELLOS VS','0',20221111,'0',''),(116,222,5,173,'MAMELUCO TRABAJO GRAFA VS','0',20221111,'0',''),(117,296,39,173,'FASTIX TRANSPARENTE','0',20221111,'0',''),(118,258,2,173,'CAÑO DE P.V.C. MEDIDAS VARIAS','0',20221111,'0',''),(119,255,5,161,'ESMALTE SINT.BLANCO INT/EXT','0',20221111,'0',''),(120,296,40,173,'BUJES DE ARRANQUE','0',20221111,'0',''),(121,292,13,173,'GUANTES DE SOLDADOR','0',20221111,'0',''),(122,296,41,173,'TUERCA 1/4','0',20221111,'0',''),(123,293,2,162,'CABLE UNIPOLAR M.VS','0',20221111,'0',''),(124,291,24,173,'JABON LIQUIDO P/MANOS','0',20221111,'0',''),(125,292,14,173,'BROCHE P/ABROCHADORA','0',20221111,'0',''),(126,44,3,173,'BOTINES DE SEGURIDAD','0',20221111,'0',''),(127,293,3,162,'CABLE BAJO GOMA M.VS','0',20221111,'0',''),(128,293,4,173,'TUBO LED 220 M.VS','0',20221111,'0',''),(129,292,15,173,'CARPETA C/ ELASTICO','0',20221111,'0',''),(130,296,42,174,'TORNILLO DE MADERA','0',20221111,'0',''),(131,265,2,0,'CAL X 25 KG','0',20221111,'0',''),(132,292,16,173,'SOBRES BOLSAS M.VS','0',20221111,'0',''),(133,296,43,173,'BATERIA 12 X 70/75 AMPER','0',20221111,'0',''),(134,296,44,173,'DISCO SENSITIVA','0',20221111,'0',''),(135,275,4,173,'PALA','0',20221111,'0',''),(136,296,45,173,'FILTRO DE COMBUSTIBLE RANGER ','0',20221114,'0',''),(137,296,46,173,'FILTRO DE COMBUSTIBLE MERCEDEZ BENZ','0',20221114,'0',''),(138,296,47,173,'FILTRO DE ACEITE RANGER','0',20221114,'0',''),(139,296,48,173,'CENTRO DE CARDAN TOYOTA','0',20221114,'0',''),(140,296,49,173,'FILTRO DE AIRE RANGER','0',20221114,'0',''),(141,296,50,173,'FAROS TRASEROS TOYOTA','0',20221114,'0',''),(142,44,4,173,'ZAPATILLAS FUNCIONAL','0',20221114,'0',''),(143,296,51,173,'REMACHES POP','0',20221114,'0',''),(144,279,1,173,'CAÑO ESTRUCTURAL M.VS','0',20221114,'0',''),(145,44,5,173,'PROTECTOR AUDITIVO','0',20221114,'0',''),(146,296,52,174,'ELECTRODO 6013 DE 2 MM','0',20221114,'0',''),(147,292,17,173,'BROCHE CLIPS','0',20221114,'0',''),(148,291,25,173,'ESCOBILLONES BARRENDEROS','0',20221114,'0',''),(149,296,53,173,'LAMPARA 12 VOL P/CABINA SIN CULOTE','0',20221114,'0','');
/*!40000 ALTER TABLE `articulo` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `tg_articulo_codificador` BEFORE INSERT ON `articulo` FOR EACH ROW BEGIN
    DECLARE nuevo_id_nomenclador INT UNSIGNED;
    SELECT id_ultimo_articulo + 1 INTO nuevo_id_nomenclador FROM articulo_codificador WHERE id_nomenclador = New.fk_nomenclador;
    IF (nuevo_id_nomenclador IS NULL) THEN 
    BEGIN
	SET New.codigo = 1;
        INSERT INTO articulo_codificador VALUES (NEW.fk_nomenclador, 1);
    END;
    ELSE
    BEGIN
        SET New.codigo = nuevo_id_nomenclador;
        UPDATE articulo_codificador SET id_ultimo_articulo = nuevo_id_nomenclador WHERE id_nomenclador = NEW.fk_nomenclador;
    END;
    END IF;
END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `articulo_barras`
--

DROP TABLE IF EXISTS `articulo_barras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articulo_barras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_articulo` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_BARRAS_ARTICULO` (`fk_articulo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articulo_barras`
--

LOCK TABLES `articulo_barras` WRITE;
/*!40000 ALTER TABLE `articulo_barras` DISABLE KEYS */;
INSERT INTO `articulo_barras` VALUES (1,5,2147483647);
/*!40000 ALTER TABLE `articulo_barras` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articulo_codificador`
--

DROP TABLE IF EXISTS `articulo_codificador`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articulo_codificador` (
  `id_nomenclador` int(11) NOT NULL,
  `id_ultimo_articulo` int(11) NOT NULL COMMENT 'Almacena el último id de articulo cargado para el nomenclador concreto.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articulo_codificador`
--

LOCK TABLES `articulo_codificador` WRITE;
/*!40000 ALTER TABLE `articulo_codificador` DISABLE KEYS */;
INSERT INTO `articulo_codificador` VALUES (256,12),(275,4),(292,17),(231,2),(296,53),(234,1),(291,25),(324,1),(252,3),(313,1),(255,5),(433,1),(222,5),(244,3),(251,1),(436,1),(265,2),(44,5),(293,4),(258,2),(279,1);
/*!40000 ALTER TABLE `articulo_codificador` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `autorizacion_ingreso`
--

DROP TABLE IF EXISTS `autorizacion_ingreso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `autorizacion_ingreso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `anio` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_AUTORIZACION_INGRESO_PROVEEDOR` (`fk_proveedor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `autorizacion_ingreso`
--

LOCK TABLES `autorizacion_ingreso` WRITE;
/*!40000 ALTER TABLE `autorizacion_ingreso` DISABLE KEYS */;
/*!40000 ALTER TABLE `autorizacion_ingreso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino`
--

DROP TABLE IF EXISTS `destino`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino`
--

LOCK TABLES `destino` WRITE;
/*!40000 ALTER TABLE `destino` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino_agente`
--

DROP TABLE IF EXISTS `destino_agente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino_agente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `documento` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_AGENTE_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino_agente`
--

LOCK TABLES `destino_agente` WRITE;
/*!40000 ALTER TABLE `destino_agente` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino_agente` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino_area`
--

DROP TABLE IF EXISTS `destino_area`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino_area` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino_area`
--

LOCK TABLES `destino_area` WRITE;
/*!40000 ALTER TABLE `destino_area` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino_area` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino_distrito`
--

DROP TABLE IF EXISTS `destino_distrito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino_distrito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DISTRITO_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino_distrito`
--

LOCK TABLES `destino_distrito` WRITE;
/*!40000 ALTER TABLE `destino_distrito` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino_distrito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino_movil`
--

DROP TABLE IF EXISTS `destino_movil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino_movil` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  `dominio` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_MOVIL_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino_movil`
--

LOCK TABLES `destino_movil` WRITE;
/*!40000 ALTER TABLE `destino_movil` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino_movil` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `destino_obra`
--

DROP TABLE IF EXISTS `destino_obra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `destino_obra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_OBRA_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `destino_obra`
--

LOCK TABLES `destino_obra` WRITE;
/*!40000 ALTER TABLE `destino_obra` DISABLE KEYS */;
/*!40000 ALTER TABLE `destino_obra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distrito_articulo`
--

DROP TABLE IF EXISTS `distrito_articulo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distrito_articulo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_distrito` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `derivado_stock` int(11) NOT NULL,
  `derivado_precio` double(12,2) NOT NULL,
  `derivado_saldo` double(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DISTRITO_ARTICULO` (`fk_articulo`),
  KEY `fk_ARTICULO_DISTRITO` (`fk_distrito`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distrito_articulo`
--

LOCK TABLES `distrito_articulo` WRITE;
/*!40000 ALTER TABLE `distrito_articulo` DISABLE KEYS */;
INSERT INTO `distrito_articulo` VALUES (1,0,1,1,50.00,50.00),(2,0,4,2,100.00,200.00),(3,0,4,1,50.00,50.00),(4,0,1,1,350.00,350.00),(5,0,67,10,700.00,7000.00),(6,0,4,1,68000.00,68000.00),(7,0,2,1,50.00,50.00),(8,0,2,1,50.00,50.00),(9,0,4,5,45.00,225.00),(10,0,1,4,5.00,20.00),(11,0,2,1,45.00,45.00),(12,0,2,5,65.00,325.00),(13,0,4,8,9.00,72.00),(14,0,2,4,5.00,20.00),(15,0,1,5,6.00,30.00),(16,0,4,5,4.00,20.00),(17,0,3,1,1.00,1.00),(18,0,1,1,1.00,1.00),(19,0,4,1,2.00,2.00),(20,0,1,40,190.00,7600.00),(21,0,1,4,1.00,4.00),(22,0,1,1,1.00,1.00),(23,0,67,10,700.00,7000.00),(24,0,4,1,68000.00,68000.00),(25,0,1,30000,190.00,5700000.00),(26,0,87,30,120000.00,3600000.00);
/*!40000 ALTER TABLE `distrito_articulo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `distrito_proveedor`
--

DROP TABLE IF EXISTS `distrito_proveedor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `distrito_proveedor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_proveedor` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `domicilio` varchar(250) NOT NULL,
  `localidad` varchar(250) NOT NULL,
  `telefono` int(11) NOT NULL,
  `e-mail` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DISTRITO_PROVEEDOR` (`fk_proveedor`),
  KEY `fk_PROVEEDOR_DISTRITO` (`fk_distrito`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `distrito_proveedor`
--

LOCK TABLES `distrito_proveedor` WRITE;
/*!40000 ALTER TABLE `distrito_proveedor` DISABLE KEYS */;
/*!40000 ALTER TABLE `distrito_proveedor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento`
--

DROP TABLE IF EXISTS `movimiento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_comprobante` int(30) NOT NULL,
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_TIPO_COMPROBANTE` (`fk_tipo_comprobante`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento`
--

LOCK TABLES `movimiento` WRITE;
/*!40000 ALTER TABLE `movimiento` DISABLE KEYS */;
INSERT INTO `movimiento` VALUES (28,500003086,2,'2022-12-01 03:00:00','2022-12-01 03:00:00'),(29,400004589,2,'2022-09-01 03:00:00','2022-12-01 03:00:00'),(30,300008975,2,'2022-11-05 03:00:00','2022-12-01 03:00:00');
/*!40000 ALTER TABLE `movimiento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_articulo`
--

DROP TABLE IF EXISTS `movimiento_articulo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento_articulo` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_movimiento` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `estado` int(11) NOT NULL,
  `precio_unitario` double(12,2) NOT NULL,
  `observaciones` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_MOVIMIENTO_ARTICULO` (`fk_articulo`),
  KEY `fk_ARTICULO_MOVIMIENTO` (`fk_movimiento`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_articulo`
--

LOCK TABLES `movimiento_articulo` WRITE;
/*!40000 ALTER TABLE `movimiento_articulo` DISABLE KEYS */;
INSERT INTO `movimiento_articulo` VALUES (24,28,4,1,1,68000.00,''),(25,29,1,30000,1,190.00,''),(26,30,87,30,1,120000.00,'');
/*!40000 ALTER TABLE `movimiento_articulo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_entrada`
--

DROP TABLE IF EXISTS `movimiento_entrada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento_entrada` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_movimiento` int(11) NOT NULL,
  `fk_area_solicita` int(11) NOT NULL,
  `fk_distrito_recepcion` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `numero_orden_compra` int(11) NOT NULL,
  `anio_orden_compra` year(4) NOT NULL,
  `derivado_total_comprobante` double(12,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ENTRADA_MOVIMIENTO` (`fk_movimiento`),
  KEY `fk_AREA_SOLICITA` (`fk_area_solicita`),
  KEY `fk_DISTRITO_RECEPCION` (`fk_distrito_recepcion`),
  KEY `fk_PROVEEDOR` (`fk_proveedor`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_entrada`
--

LOCK TABLES `movimiento_entrada` WRITE;
/*!40000 ALTER TABLE `movimiento_entrada` DISABLE KEYS */;
INSERT INTO `movimiento_entrada` VALUES (1,1,0,0,1,123,2022,12.50),(2,7,0,0,1,0,0000,NULL),(3,8,0,0,1,0,0000,400.00),(4,9,0,0,1,0,0000,75000.00),(5,10,0,0,1,0,0000,50.00),(6,11,0,0,1,0,0000,50.00),(7,12,0,0,1,0,0000,225.00),(8,13,0,0,1,0,0000,20.00),(9,14,0,0,1,0,0000,45.00),(10,15,0,0,1,0,0000,325.00),(11,16,0,0,1,0,0000,72.00),(12,17,0,0,1,0,0000,20.00),(13,18,0,0,1,0,0000,30.00),(14,19,0,0,1,0,0000,20.00),(15,20,0,0,1,0,0000,1.00),(16,21,0,0,1,0,0000,1.00),(17,22,0,0,1,0,0000,2.00),(18,23,0,0,1,0,0000,7600.00),(19,24,0,0,1,0,0000,4.00),(20,27,0,0,1,0,0000,1.00),(21,28,0,0,1,0,0000,75000.00),(22,29,0,0,1,0,0000,5700000.00),(23,30,0,0,1,0,0000,3600000.00);
/*!40000 ALTER TABLE `movimiento_entrada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_salida`
--

DROP TABLE IF EXISTS `movimiento_salida`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento_salida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_movimiento` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_SALIDA_DESTINO` (`fk_destino`),
  KEY `fk_SALIDA_MOVIMIENTO` (`fk_movimiento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_salida`
--

LOCK TABLES `movimiento_salida` WRITE;
/*!40000 ALTER TABLE `movimiento_salida` DISABLE KEYS */;
/*!40000 ALTER TABLE `movimiento_salida` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permiso`
--

DROP TABLE IF EXISTS `permiso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `permiso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) COLLATE utf8_bin NOT NULL,
  `fk_sistema` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_PERMISO_SISTEMA1_idx` (`fk_sistema`),
  CONSTRAINT `fk_PERMISO_SISTEMA1` FOREIGN KEY (`fk_sistema`) REFERENCES `sistema` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permiso`
--

LOCK TABLES `permiso` WRITE;
/*!40000 ALTER TABLE `permiso` DISABLE KEYS */;
INSERT INTO `permiso` VALUES (1,'[Inactivo] Agregar Todo',3),(2,'Blanqueo Clave',3),(3,'[Inactivo] Editar Todo',3),(4,'Ver Usuarios',3),(5,'ABM General',3);
/*!40000 ALTER TABLE `permiso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proveedor`
--

DROP TABLE IF EXISTS `proveedor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `proveedor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cuit_cuil` int(11) NOT NULL,
  `razon_social` varchar(250) NOT NULL,
  `categoria` int(11) NOT NULL,
  `exento` int(11) NOT NULL,
  `convenio` int(11) NOT NULL,
  `iva` int(11) NOT NULL,
  `iibb` varchar(45) NOT NULL,
  `cbu` int(11) NOT NULL,
  `beneficiario` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proveedor`
--

LOCK TABLES `proveedor` WRITE;
/*!40000 ALTER TABLE `proveedor` DISABLE KEYS */;
INSERT INTO `proveedor` VALUES (1,2147483647,'BAHIA BLANCA S.A.',0,0,0,1,'01-26789',0,'Bahia Blanca');
/*!40000 ALTER TABLE `proveedor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) COLLATE utf8_bin NOT NULL,
  `fk_sistema` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ROL_SISTEMA1_idx` (`fk_sistema`),
  CONSTRAINT `fk_ROL_SISTEMA1` FOREIGN KEY (`fk_sistema`) REFERENCES `sistema` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (1,'Administrador del Sistema (Informatica)',3),(2,'Supervisor',3);
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_permiso`
--

DROP TABLE IF EXISTS `rol_permiso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol_permiso` (
  `fk_rol` int(11) NOT NULL,
  `fk_permiso` int(11) NOT NULL,
  PRIMARY KEY (`fk_rol`,`fk_permiso`),
  KEY `fk_ROL_has_PERMISO_PERMISO1_idx` (`fk_permiso`),
  KEY `fk_ROL_has_PERMISO_ROL_idx` (`fk_rol`),
  CONSTRAINT `fk_ROL_PERMISO_PERMISO1` FOREIGN KEY (`fk_permiso`) REFERENCES `permiso` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_ROL_PERMISO_ROL` FOREIGN KEY (`fk_rol`) REFERENCES `rol` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_permiso`
--

LOCK TABLES `rol_permiso` WRITE;
/*!40000 ALTER TABLE `rol_permiso` DISABLE KEYS */;
INSERT INTO `rol_permiso` VALUES (1,2),(1,4),(1,5),(2,4);
/*!40000 ALTER TABLE `rol_permiso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sistema`
--

DROP TABLE IF EXISTS `sistema`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sistema` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) COLLATE utf8_bin NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sistema`
--

LOCK TABLES `sistema` WRITE;
/*!40000 ALTER TABLE `sistema` DISABLE KEYS */;
INSERT INTO `sistema` VALUES (1,'D.O.G.O Depósitos -. Operativo y Gestión Online'),(2,'Nomenclador 1078/19'),(3,'CRUDA FLOW');
/*!40000 ALTER TABLE `sistema` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tipo_comprobante`
--

DROP TABLE IF EXISTS `tipo_comprobante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipo_comprobante` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) NOT NULL,
  `es_entrada` tinyint(4) NOT NULL,
  `es_salida` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tipo_comprobante`
--

LOCK TABLES `tipo_comprobante` WRITE;
/*!40000 ALTER TABLE `tipo_comprobante` DISABLE KEYS */;
INSERT INTO `tipo_comprobante` VALUES (2,'Remito',1,0);
/*!40000 ALTER TABLE `tipo_comprobante` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unidad_medida`
--

DROP TABLE IF EXISTS `unidad_medida`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `unidad_medida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unidad_medida`
--

LOCK TABLES `unidad_medida` WRITE;
/*!40000 ALTER TABLE `unidad_medida` DISABLE KEYS */;
INSERT INTO `unidad_medida` VALUES (137,'m3 - metros cúbicos'),(159,'m2 - metros cuadrados'),(160,'Km - kilometros'),(161,'L - litros'),(162,'m - metros'),(173,'U - Unidad'),(174,'kg - Kilogramos'),(175,'g - Gramos'),(176,'T/Tn - Toneladas');
/*!40000 ALTER TABLE `unidad_medida` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(250) COLLATE utf8_bin NOT NULL,
  `mail` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `whatsapp` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `password` varchar(1000) COLLATE utf8_bin NOT NULL,
  `nombre_completo` varchar(250) CHARACTER SET utf8 NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre_usuario` (`nombre_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (4,'victor_182','Valentinvictor@agvp.gob.ar','2966313352','$argon2i$v=19$m=65536,t=4,p=1$OU5JWDZvL3RwOHNob201VQ$DE5TFVbJxFom4ZfpFgoOqI8g0ZhCIsy79DWehUAAZVw','Victor Hugo Valentin'),(7,'esantos','eder@eder.com','2966','$argon2i$v=19$m=65536,t=4,p=1$Lk45eWR3VjhaTlQwZC5NYw$eIOXTu6Esfjgmj6aA9XE8HKtaXl6eYBzwqgGO0CnG68','Eder dos Santos'),(8,'fbraca','facundo@agvp','2966','$argon2i$v=19$m=65536,t=4,p=1$WEVrbHZEVjNWZEJteW9PQw$LLZeaxTZrRhunB3h/yNO4UyRiBH+dWKoVx/oyjgpfDM','Facundo Bracamonte');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario_rol`
--

DROP TABLE IF EXISTS `usuario_rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario_rol` (
  `fk_usuario` int(11) NOT NULL,
  `fk_rol` int(11) NOT NULL,
  `fecha_desde` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`fk_usuario`,`fk_rol`),
  KEY `fk_USUARIO_has_ROL_ROL1_idx` (`fk_rol`),
  KEY `fk_USUARIO_has_ROL_USUARIO1_idx` (`fk_usuario`),
  CONSTRAINT `fk_USUARIO_ROL_ROL1` FOREIGN KEY (`fk_rol`) REFERENCES `rol` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `fk_USUARIO_ROL_USUARIO1` FOREIGN KEY (`fk_usuario`) REFERENCES `usuario` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario_rol`
--

LOCK TABLES `usuario_rol` WRITE;
/*!40000 ALTER TABLE `usuario_rol` DISABLE KEYS */;
INSERT INTO `usuario_rol` VALUES (4,1,'2022-11-17 15:51:19');
/*!40000 ALTER TABLE `usuario_rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary table structure for view `vw_articulo_descripcion_completa`
--

DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`;
/*!50001 DROP VIEW IF EXISTS `vw_articulo_descripcion_completa`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE TABLE `vw_articulo_descripcion_completa` (
  `id` tinyint NOT NULL,
  `descripcioncompleta` tinyint NOT NULL
) ENGINE=MyISAM */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_movimiento_articulo`
--

DROP TABLE IF EXISTS `vw_movimiento_articulo`;
/*!50001 DROP VIEW IF EXISTS `vw_movimiento_articulo`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE TABLE `vw_movimiento_articulo` (
  `id` tinyint NOT NULL,
  `id_movimiento` tinyint NOT NULL,
  `fk_nomenclador` tinyint NOT NULL,
  `descripcion` tinyint NOT NULL,
  `fk_articulo` tinyint NOT NULL,
  `cantidad` tinyint NOT NULL,
  `precio_unitario` tinyint NOT NULL
) ENGINE=MyISAM */;
SET character_set_client = @saved_cs_client;

--
-- Temporary table structure for view `vw_movimiento_entrada`
--

DROP TABLE IF EXISTS `vw_movimiento_entrada`;
/*!50001 DROP VIEW IF EXISTS `vw_movimiento_entrada`*/;
SET @saved_cs_client     = @@character_set_client;
SET character_set_client = utf8;
/*!50001 CREATE TABLE `vw_movimiento_entrada` (
  `id` tinyint NOT NULL,
  `fecha_movimiento` tinyint NOT NULL,
  `numero_comprobante` tinyint NOT NULL,
  `derivado_total_comprobante` tinyint NOT NULL,
  `razon_social` tinyint NOT NULL,
  `cuit_cuil` tinyint NOT NULL,
  `tipo_comprobante` tinyint NOT NULL
) ENGINE=MyISAM */;
SET character_set_client = @saved_cs_client;

--
-- Final view structure for view `vw_articulo_descripcion_completa`
--

/*!50001 DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`*/;
/*!50001 DROP VIEW IF EXISTS `vw_articulo_descripcion_completa`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_articulo_descripcion_completa` AS select `articulo`.`id` AS `id`,concat(`articulo`.`fk_nomenclador`,'.',`articulo`.`codigo`,' - ',`articulo`.`descripcion`) AS `descripcioncompleta` from `articulo` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_movimiento_articulo`
--

/*!50001 DROP TABLE IF EXISTS `vw_movimiento_articulo`*/;
/*!50001 DROP VIEW IF EXISTS `vw_movimiento_articulo`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_movimiento_articulo` AS select `art`.`id` AS `id`,`mova`.`fk_movimiento` AS `id_movimiento`,`art`.`fk_nomenclador` AS `fk_nomenclador`,`art`.`descripcion` AS `descripcion`,`mova`.`fk_articulo` AS `fk_articulo`,`mova`.`cantidad` AS `cantidad`,`mova`.`precio_unitario` AS `precio_unitario` from (`movimiento_articulo` `mova` join `articulo` `art` on(`mova`.`fk_articulo` = `art`.`id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vw_movimiento_entrada`
--

/*!50001 DROP TABLE IF EXISTS `vw_movimiento_entrada`*/;
/*!50001 DROP VIEW IF EXISTS `vw_movimiento_entrada`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_movimiento_entrada` AS select `mov`.`id` AS `id`,`mov`.`fecha_movimiento` AS `fecha_movimiento`,`mov`.`numero_comprobante` AS `numero_comprobante`,`move`.`derivado_total_comprobante` AS `derivado_total_comprobante`,`prov`.`razon_social` AS `razon_social`,`prov`.`cuit_cuil` AS `cuit_cuil`,`comp`.`descripcion` AS `tipo_comprobante` from (((`movimiento` `mov` join `movimiento_entrada` `move` on(`mov`.`id` = `move`.`fk_movimiento`)) join `proveedor` `prov` on(`prov`.`id` = `move`.`fk_proveedor`)) join `tipo_comprobante` `comp` on(`mov`.`fk_tipo_comprobante` = `comp`.`id`)) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-12-02 10:08:15
