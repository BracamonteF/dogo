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
  `id` int(11) NOT NULL,
  `fk_nomenclador` int(11) NOT NULL,
  `fk_unidad_medida` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `fecha_alta` date NOT NULL,
  `numerado` char(1) NOT NULL,
  `resumen` char(1) NOT NULL,
  `ubicacion` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ARTICULO_UNIDAD_MEDIDA` (`fk_unidad_medida`),
  KEY `fk_NOMENCLADOR` (`fk_nomenclador`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articulo`
--

LOCK TABLES `articulo` WRITE;
/*!40000 ALTER TABLE `articulo` DISABLE KEYS */;
INSERT INTO `articulo` VALUES (1,256,161,'GASOIL','2022-10-26','0','0',''),(2,256,161,'ACEITE 927 DIESEL','2022-11-01','0','0',''),(3,275,173,'DISCO DE CORTE MEDIDAS VS AMOLADORA','2022-11-01','0','0',''),(4,256,161,'KIT DE FILTRO TOYOTA 2.8','2022-11-01','0','0',''),(5,292,173,'RESALTADOR','2022-11-01','0','0',''),(6,256,161,'ACEITE HIDROMOVIL 17 ATF','2022-11-01','0','0',''),(7,231,0,'RESMA DE PAPEL OFICIO','2022-11-01','0','0',''),(8,296,161,'ANTICONGELANTE PARA AGUA','2022-11-02','0','0',''),(9,234,173,'PAPEL HIGIENICO INDUSTRIAL','2022-11-02','0','0',''),(10,291,173,'BOLSAS DE RESIDUOS 95X 110-LIMPIEZA','2022-11-02','0','0',''),(11,296,173,'CINTA AISLADORA ','2022-11-02','0','0',''),(12,324,173,'ALQUILER EQ.FOTOCOPIADOR','2022-11-02','0','0',''),(13,252,161,'ALCOHOL EN GEL X 1 LITRO','2022-11-02','0','0',''),(14,296,173,'PINCELES MV','2022-11-02','0','0',''),(15,291,161,'LAVANDINA','2022-11-02','0','0',''),(16,231,0,'RESMA PAPEL A4','2022-11-02','0','0',''),(17,291,173,'TRAPO REJILLA','2022-11-02','0','0',''),(18,252,173,'ALCOHOL X 500CC','2022-11-02','0','0',''),(19,313,173,'GAS X 45 KILOS','2022-11-02','0','0',''),(20,291,173,'TRAPO DE PISO','2022-11-02','0','0',''),(21,291,173,'PAPEL EN ROLLO P/COCINA ','2022-11-02','0','0',''),(22,275,173,'RODILLO MV','2022-11-02','0','0',''),(23,291,173,'DETERGENTE','2022-11-02','0','0',''),(24,296,173,'GUANTES DE VAQUETA ','2022-11-02','0','0',''),(25,296,173,'TERMINAL P/CABLE OJAL VS','2022-11-02','0','0',''),(26,296,174,'TORNILLO PTA AGUJA M.VS','2022-11-02','0','0',''),(27,256,161,'LIQUIDO PARA FRENO','2022-11-02','0','0',''),(28,291,173,'LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF','2022-11-02','0','0',''),(29,296,173,'LIJA M.VS','2022-11-02','0','0',''),(30,291,173,'PINOLUX O SIMILAR X 900 ML','2022-11-02','0','0',''),(31,292,173,'BOLIGRAFOS','2022-11-08','0','0',''),(32,296,173,'FILTRO COMBUSTIBLE-MC28-MARENGO','2022-11-08','0','0',''),(33,296,173,'FUSIBLES VARIOS','2022-11-08','0','0',''),(34,255,161,'ESMALTE SINTETICO COLORES VS','2022-11-08','0','0',''),(35,433,173,'BARBIJOS','2022-11-08','0','0',''),(36,256,161,'ACEITE 4T/10W40 SEMISINT.M.HONDA','2022-11-08','0','0',''),(37,222,173,'CHALECO REFLECTIVO','2022-11-08','0','0',''),(38,296,173,'PRECINTOS PLASTICOS','2022-11-08','0','0',''),(39,296,173,'CANDADOS MEDIDAS VS','2022-11-08','0','0',''),(40,244,173,'CUBIERTAS 295/R22.5 S/T','2022-11-08','0','0',''),(41,292,173,'CINTA DE EMBALAR','2022-11-08','0','0',''),(42,296,173,'LAMPARA 12V H4','2022-11-08','0','0',''),(43,292,173,'FOLIOS PLASTICOS','2022-11-08','0','0',''),(44,296,174,'ALAMBRE DE ATAR VS','2022-11-08','0','0',''),(45,291,173,'DESODORANTE DE AMBIENTE','2022-11-08','0','0',''),(46,292,173,'CINTA ENMASCARAR','2022-11-08','0','0',''),(47,256,174,'GRASA DE LITIO 62 EP','2022-11-08','0','0',''),(48,222,173,'MAMELUCO DE TRABAJO M/VS','2022-11-08','0','0',''),(49,296,174,'ELECTRODO 6013 DE 2.5MM','2022-11-08','0','0',''),(50,296,174,'TORNILLO T1/T2-MECHA VS','2022-11-08','0','0',''),(51,255,161,'PINTURA BLANCA (LATEX)','2022-11-08','0','0',''),(52,296,173,'KIT DE FILTRO TOYOTA 3.0','2022-11-08','0','0',''),(53,296,173,'BULON COMPLETO','2022-11-08','0','0',''),(54,296,173,'PANEL LED ','2022-11-09','0','0',''),(55,291,173,'ESPONJA PLASTICA','2022-11-09','0','0',''),(56,251,161,'UREA','2022-11-09','0','0',''),(57,256,173,'AFLOJATODO AEROSOL','2022-11-09','0','0',''),(58,255,161,'THINNER ','2022-11-09','0','0',''),(59,296,173,'CUCHILLAS BLACK CAT BLADES ','2022-11-09','0','0',''),(60,291,173,'PAPEL HIGIENICO ','2022-11-09','0','0',''),(61,256,161,'ACEITE HIDROMOVIL 80W90 DIFERENCIAL','2022-11-09','0','0',''),(62,256,173,'ESPONJA DE ACERO','2022-11-09','0','0',''),(63,436,173,'PC-COMPLETA','2022-11-09','0','0',''),(64,296,173,'TARUGOS FICHER MED.VARIAS','2022-11-09','0','0',''),(65,291,173,'TRAPO FRANELA','2022-11-09','0','0',''),(66,296,173,'BATERIA 12 X 180','2022-11-09','0','0',''),(67,296,173,'LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL','2022-11-09','0','0',''),(68,296,173,'CRUCETA DE CARDAN','2022-11-09','0','0',''),(69,296,173,'ABRAZADERA MEDIDAS VS','2022-11-09','0','0',''),(70,222,173,'GUANTES DE ALGODON MOTEADO (HILO)','2022-11-09','0','0',''),(71,296,173,'INYECTOR TOYOTA 3.0','2022-11-09','0','0',''),(72,291,173,'BOLSAS DE RESIDUOS','2022-11-09','0','0',''),(73,291,174,'TRAPO USOS VARIOS','2022-11-09','0','0',''),(74,296,173,'ESCOBILLA LIMPIA PARABRISA','2022-11-09','0','0',''),(75,291,161,'LIMPIA VIDRIOS','2022-11-09','0','0',''),(76,296,161,'LIMPIA INYECTOR','2022-11-09','0','0',''),(77,296,173,'TORNILLO AUTOPERFORANTE','2022-11-09','0','0',''),(78,255,173,'AEROSOL COLORES VS','2022-11-09','0','0',''),(79,296,173,'CERRADURA P/PUERTA TRABEX','2022-11-11','0','0',''),(80,296,173,'TEFLON 1/2 -3/4','2022-11-11','0','0',''),(81,291,173,'JABON TOCADOR','2022-11-11','0','0',''),(82,222,173,'GUANTES PAMPERO','2022-11-11','0','0',''),(83,291,173,'JABON EN POLVO','2022-11-11','0','0',''),(84,291,173,'JABON DE PAN','2022-11-11','0','0',''),(85,291,173,'LUSTRAMUEBLE','2022-11-11','0','0',''),(86,291,173,'VIRULANA','2022-11-11','0','0',''),(87,244,173,'CUBIERTAS 265/65/17','2022-11-11','0','0',''),(88,265,173,'CEMENTO X 50 K','2022-11-11','0','0',''),(89,296,173,'BORNE POSITIVO P/BATERIA','2022-11-11','0','0',''),(90,296,173,'MECHA DE ACERO RAPIDO','2022-11-11','0','0',''),(91,291,173,'BOLSAS RESIDUO X TAMBOR','2022-11-11','0','0',''),(92,44,173,'ANTIPARRA TRANSPARENTE','2022-11-11','0','0',''),(93,292,173,'LAPIZ CORRECTOR','2022-11-11','0','0',''),(94,291,173,'LIMPIA HORNO','2022-11-11','0','0',''),(95,296,174,'ELECTRODO 7015 3MM CONARCO','2022-11-11','0','0',''),(96,292,173,'TACOS ADHESIVOS','2022-11-11','0','0',''),(97,296,173,'BATERIA 12 X 90 ','2022-11-11','0','0',''),(98,296,173,'BORNE NEGATIVO P/BATERIA','2022-11-11','0','0',''),(99,296,173,'JGO. PASTILLA FRENO TOYOTA','2022-11-11','0','0',''),(100,296,173,'FICHA HEMBRA/MACHO','2022-11-11','0','0',''),(101,296,173,'LAMPARA LED M/VS','2022-11-11','0','0',''),(102,256,161,'ACEITE 75W90-SINTETICO-','2022-11-11','0','0',''),(103,252,161,'ALCOHOL FINO (ETILICO) X 1LTS','2022-11-11','0','0',''),(104,293,173,'REFLECTORES VARIOS','2022-11-11','0','0',''),(105,292,173,'SELLO OFICINA','2022-11-11','0','0',''),(106,292,173,'MARCADORES (RESALTADORES)','2022-11-11','0','0',''),(107,258,173,'CONO PLASTICO DE SEÑALIZACION','2022-11-11','0','0',''),(108,256,161,'NAFTA SUPER','2022-11-11','0','0',''),(109,292,173,'CAJA DE ARCHIVO','2022-11-11','0','0',''),(110,275,173,'SUJETACARGA-ESLINGA','2022-11-11','0','0',''),(111,292,173,'CORRECTOR CINTA','2022-11-11','0','0',''),(112,291,173,'REPASADOR','2022-11-11','0','0',''),(113,44,173,'BORCEGUI TRABAJO VS','2022-11-11','0','0',''),(114,244,173,'CUBIERTA 295/80/R22.5 C/TACO','2022-11-11','0','0',''),(115,292,173,'SELLOS VS','2022-11-11','0','0',''),(116,222,173,'MAMELUCO TRABAJO GRAFA VS','2022-11-11','0','0',''),(117,296,173,'FASTIX TRANSPARENTE','2022-11-11','0','0',''),(118,258,173,'CAÑO DE P.V.C. MEDIDAS VARIAS','2022-11-11','0','0',''),(119,255,161,'ESMALTE SINT.BLANCO INT/EXT','2022-11-11','0','0',''),(120,296,173,'BUJES DE ARRANQUE','2022-11-11','0','0',''),(121,292,173,'GUANTES DE SOLDADOR','2022-11-11','0','0',''),(122,296,173,'TUERCA 1/4','2022-11-11','0','0',''),(123,293,162,'CABLE UNIPOLAR M.VS','2022-11-11','0','0',''),(124,291,173,'JABON LIQUIDO P/MANOS','2022-11-11','0','0',''),(125,292,173,'BROCHE P/ABROCHADORA','2022-11-11','0','0',''),(126,44,173,'BOTINES DE SEGURIDAD','2022-11-11','0','0',''),(127,293,162,'CABLE BAJO GOMA M.VS','2022-11-11','0','0',''),(128,293,173,'TUBO LED 220 M.VS','2022-11-11','0','0',''),(129,292,173,'CARPETA C/ ELASTICO','2022-11-11','0','0',''),(130,296,174,'TORNILLO DE MADERA','2022-11-11','0','0',''),(131,265,0,'CAL X 25 KG','2022-11-11','0','0',''),(132,292,173,'SOBRES BOLSAS M.VS','2022-11-11','0','0',''),(133,296,173,'BATERIA 12 X 70/75 AMPER','2022-11-11','0','0',''),(134,296,173,'DISCO SENSITIVA','2022-11-11','0','0',''),(135,275,173,'PALA','2022-11-11','0','0',''),(136,296,173,'FILTRO DE COMBUSTIBLE RANGER ','2022-11-14','0','0',''),(137,296,173,'FILTRO DE COMBUSTIBLE MERCEDEZ BENZ','2022-11-14','0','0',''),(138,296,173,'FILTRO DE ACEITE RANGER','2022-11-14','0','0',''),(139,296,173,'CENTRO DE CARDAN TOYOTA','2022-11-14','0','0',''),(140,296,173,'FILTRO DE AIRE RANGER','2022-11-14','0','0',''),(141,296,173,'FAROS TRASEROS TOYOTA','2022-11-14','0','0',''),(142,44,173,'ZAPATILLAS FUNCIONAL','2022-11-14','0','0',''),(143,296,173,'REMACHES POP','2022-11-14','0','0',''),(144,279,173,'CAÑO ESTRUCTURAL M.VS','2022-11-14','0','0',''),(145,44,173,'PROTECTOR AUDITIVO','2022-11-14','0','0',''),(146,296,174,'ELECTRODO 6013 DE 2 MM','2022-11-14','0','0',''),(147,292,173,'BROCHE CLIPS','2022-11-14','0','0',''),(148,291,173,'ESCOBILLONES BARRENDEROS','2022-11-14','0','0',''),(149,296,173,'LAMPARA 12 VOL P/CABINA SIN CULOTE','2022-11-14','0','0','');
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
  `id` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_BARRAS_ARTICULO` (`fk_articulo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
  `id` int(11) NOT NULL,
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
  `id` int(11) NOT NULL,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL,
  `tipo` int(10) NOT NULL DEFAULT 1,
  `fk_distrito` int(10) NOT NULL DEFAULT 1,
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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `documento` int(11) NOT NULL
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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  `dominio` varchar(10) NOT NULL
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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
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
  `id` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `derivado_stock` int(11) NOT NULL,
  `derivado_precio` double(12,2) NOT NULL,
  `derivado_saldo` double(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
  `id` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `domicilio` varchar(250) NOT NULL,
  `localidad` varchar(250) NOT NULL,
  `telefono` int(11) NOT NULL,
  `e-mail` varchar(250) NOT NULL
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
  `id` int(11) NOT NULL,
  `numero_comprobante` int(30) NOT NULL,
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `estado` int(11) NOT NULL,
  `precio_unitario` double(12,2) NOT NULL,
  `observaciones` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_articulo`
--

LOCK TABLES `movimiento_articulo` WRITE;
/*!40000 ALTER TABLE `movimiento_articulo` DISABLE KEYS */;
INSERT INTO `movimiento_articulo` VALUES (24,28,4,1,1,68000.00,''),(25,29,1,30000,1,190.00,''),(26,30,87,30,1,120000.00,''),(27,28,1,35,1,200.00,'');
/*!40000 ALTER TABLE `movimiento_articulo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_entrada`
--

DROP TABLE IF EXISTS `movimiento_entrada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento_entrada` (
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_area_solicita` int(11) NOT NULL,
  `fk_distrito_recepcion` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `numero_orden_compra` int(11) NOT NULL,
  `anio_orden_compra` year(4) NOT NULL,
  `derivado_total_comprobante` double(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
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
-- Table structure for table `proveedor`
--

DROP TABLE IF EXISTS `proveedor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `proveedor` (
  `id` int(11) NOT NULL,
  `cuit_cuil` int(11) NOT NULL,
  `razon_social` varchar(250) NOT NULL,
  `categoria` int(11) NOT NULL,
  `exento` int(11) NOT NULL,
  `convenio` int(11) NOT NULL,
  `iva` int(11) NOT NULL,
  `iibb` varchar(45) NOT NULL,
  `cbu` int(11) NOT NULL,
  `beneficiario` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
-- Table structure for table `tipo_comprobante`
--

DROP TABLE IF EXISTS `tipo_comprobante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tipo_comprobante` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `es_entrada` tinyint(4) NOT NULL,
  `es_salida` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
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
-- Temporary table structure for view `vw_articulo_descripcion_completa`
--

DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`;
