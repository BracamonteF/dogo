-- MariaDB dump 10.19  Distrib 10.4.24-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: dogo_2_0_2
-- ------------------------------------------------------
-- Server version	10.4.24-MariaDB

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dogo_2_0_2`
--

DELIMITER $$
--
-- Procedimientos
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_articulo_codifica` ()   BEGIN
    DECLARE var_nuevo_id_nomenclador INT UNSIGNED;
    DECLARE var_fk_actual INT UNSIGNED;
    DECLARE var_id_articulo_actual INT UNSIGNED;
    DECLARE var_total_filas INT UNSIGNED;
    DECLARE var_fila_actual INT UNSIGNED;
    DECLARE var_busca_codigo INT UNSIGNED;

    SET var_fila_actual = 0;
    SELECT COUNT(*) INTO var_total_filas FROM articulo;


    WHILE var_fila_actual < var_total_filas DO

	SET var_fk_actual = 0;
	SET var_id_articulo_actual = 0;
		
    	  SELECT fk_nomenclador INTO var_fk_actual FROM articulo ORDER BY id LIMIT var_fila_actual, 1;
        SELECT id INTO var_id_articulo_actual FROM articulo ORDER BY id LIMIT var_fila_actual, 1;

        SELECT COUNT(id_nomenclador) INTO var_busca_codigo FROM articulo_codificador WHERE id_nomenclador = var_fk_actual;
    	IF (var_busca_codigo < 1) THEN 
        	BEGIN
				INSERT INTO articulo_codificador VALUES (var_fk_actual, 1);
                UPDATE articulo SET codigo = 1 WHERE id = var_id_articulo_actual;
    		END;
		ELSE
    		BEGIN
            	SELECT id_ultimo_articulo + 1 INTO var_nuevo_id_nomenclador FROM articulo_codificador WHERE id_nomenclador = var_fk_actual;
            	UPDATE articulo_codificador SET id_ultimo_articulo = var_nuevo_id_nomenclador WHERE id_nomenclador = var_fk_actual;
                UPDATE articulo SET codigo = var_nuevo_id_nomenclador WHERE id = var_id_articulo_actual;
            END;
        END IF;
	SET var_fila_actual = var_fila_actual + 1;

	END WHILE;
	

END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo`
--

CREATE TABLE `articulo` (
  `id` int(11) NOT NULL,
  `fk_nomenclador` int(11) NOT NULL,
  `codigo` int(10) UNSIGNED DEFAULT NULL,
  `fk_unidad_medida` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `numerado` char(1) NOT NULL,
  `fecha_alta` int(11) NOT NULL,
  `resumen` char(1) NOT NULL,
  `ubicacion` varchar(250) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ARTICULO_UNIDAD_MEDIDA` (`fk_unidad_medida`),
  KEY `fk_NOMENCLADOR` (`fk_nomenclador`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Volcado de datos para la tabla `articulo`
--

LOCK TABLES `articulo` WRITE;
/*!40000 ALTER TABLE `articulo` DISABLE KEYS */;
INSERT INTO `articulo` VALUES (1,256,1,161,'GASOIL','0',20221026,'0',''),(2,256,2,161,'ACEITE 927 DIESEL','0',20221101,'0',''),(3,275,1,173,'DISCO DE CORTE MEDIDAS VS AMOLADORA','0',20221101,'0',''),(4,256,3,161,'KIT DE FILTRO TOYOTA 2.8','0',20221101,'0',''),(5,292,1,173,'RESALTADOR','0',20221101,'0',''),(6,256,4,161,'ACEITE HIDROMOVIL 17 ATF','0',20221101,'0',''),(7,231,1,0,'RESMA DE PAPEL OFICIO','0',20221101,'0',''),(8,296,1,161,'ANTICONGELANTE PARA AGUA','0',20221102,'0',''),(9,234,1,173,'PAPEL HIGIENICO INDUSTRIAL','0',20221102,'0',''),(10,291,1,173,'BOLSAS DE RESIDUOS 95X 110-LIMPIEZA','0',20221102,'0',''),(11,296,2,173,'CINTA AISLADORA ','0',20221102,'0',''),(12,324,1,173,'ALQUILER EQ.FOTOCOPIADOR','0',20221102,'0',''),(13,252,1,161,'ALCOHOL EN GEL X 1 LITRO','0',20221102,'0',''),(14,296,3,173,'PINCELES MV','0',20221102,'0',''),(15,291,2,161,'LAVANDINA','0',20221102,'0',''),(16,231,2,0,'RESMA PAPEL A4','0',20221102,'0',''),(17,291,3,173,'TRAPO REJILLA','0',20221102,'0',''),(18,252,2,173,'ALCOHOL X 500CC','0',20221102,'0',''),(19,313,1,173,'GAS X 45 KILOS','0',20221102,'0',''),(20,291,4,173,'TRAPO DE PISO','0',20221102,'0',''),(21,291,5,173,'PAPEL EN ROLLO P/COCINA ','0',20221102,'0',''),(22,275,2,173,'RODILLO MV','0',20221102,'0',''),(23,291,6,173,'DETERGENTE','0',20221102,'0',''),(24,296,4,173,'GUANTES DE VAQUETA ','0',20221102,'0',''),(25,296,5,173,'TERMINAL P/CABLE OJAL VS','0',20221102,'0',''),(26,296,6,174,'TORNILLO PTA AGUJA M.VS','0',20221102,'0',''),(27,256,5,161,'LIQUIDO PARA FRENO','0',20221102,'0',''),(28,291,7,173,'LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF','0',20221102,'0',''),(29,296,7,173,'LIJA M.VS','0',20221102,'0',''),(30,291,8,173,'PINOLUX O SIMILAR X 900 ML','0',20221102,'0',''),(31,292,2,173,'BOLIGRAFOS','0',20221108,'0',''),(32,296,8,173,'FILTRO COMBUSTIBLE-MC28-MARENGO','0',20221108,'0',''),(33,296,9,173,'FUSIBLES VARIOS','0',20221108,'0',''),(34,255,1,161,'ESMALTE SINTETICO COLORES VS','0',20221108,'0',''),(35,433,1,173,'BARBIJOS','0',20221108,'0',''),(36,256,6,161,'ACEITE 4T/10W40 SEMISINT.M.HONDA','0',20221108,'0',''),(37,222,1,173,'CHALECO REFLECTIVO','0',20221108,'0',''),(38,296,10,173,'PRECINTOS PLASTICOS','0',20221108,'0',''),(39,296,11,173,'CANDADOS MEDIDAS VS','0',20221108,'0',''),(40,244,1,173,'CUBIERTAS 295/R22.5 S/T','0',20221108,'0',''),(41,292,3,173,'CINTA DE EMBALAR','0',20221108,'0',''),(42,296,12,173,'LAMPARA 12V H4','0',20221108,'0',''),(43,292,4,173,'FOLIOS PLASTICOS','0',20221108,'0',''),(44,296,13,174,'ALAMBRE DE ATAR VS','0',20221108,'0',''),(45,291,9,173,'DESODORANTE DE AMBIENTE','0',20221108,'0',''),(46,292,5,173,'CINTA ENMASCARAR','0',20221108,'0',''),(47,256,7,174,'GRASA DE LITIO 62 EP','0',20221108,'0',''),(48,222,2,173,'MAMELUCO DE TRABAJO M/VS','0',20221108,'0',''),(49,296,14,174,'ELECTRODO 6013 DE 2.5MM','0',20221108,'0',''),(50,296,15,174,'TORNILLO T1/T2-MECHA VS','0',20221108,'0',''),(51,255,2,161,'PINTURA BLANCA (LATEX)','0',20221108,'0',''),(52,296,16,173,'KIT DE FILTRO TOYOTA 3.0','0',20221108,'0',''),(53,296,17,173,'BULON COMPLETO','0',20221108,'0',''),(54,296,18,173,'PANEL LED ','0',20221109,'0',''),(55,291,10,173,'ESPONJA PLASTICA','0',20221109,'0',''),(56,251,1,161,'UREA','0',20221109,'0',''),(57,256,8,173,'AFLOJATODO AEROSOL','0',20221109,'0',''),(58,255,3,161,'THINNER ','0',20221109,'0',''),(59,296,19,173,'CUCHILLAS BLACK CAT BLADES ','0',20221109,'0',''),(60,291,11,173,'PAPEL HIGIENICO ','0',20221109,'0',''),(61,256,9,161,'ACEITE HIDROMOVIL 80W90 DIFERENCIAL','0',20221109,'0',''),(62,256,10,173,'ESPONJA DE ACERO','0',20221109,'0',''),(63,436,1,173,'PC-COMPLETA','0',20221109,'0',''),(64,296,20,173,'TARUGOS FICHER MED.VARIAS','0',20221109,'0',''),(65,291,12,173,'TRAPO FRANELA','0',20221109,'0',''),(66,296,21,173,'BATERIA 12 X 180','0',20221109,'0',''),(67,296,22,173,'LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL','0',20221109,'0',''),(68,296,23,173,'CRUCETA DE CARDAN','0',20221109,'0',''),(69,296,24,173,'ABRAZADERA MEDIDAS VS','0',20221109,'0',''),(70,222,3,173,'GUANTES DE ALGODON MOTEADO (HILO)','0',20221109,'0',''),(71,296,25,173,'INYECTOR TOYOTA 3.0','0',20221109,'0',''),(72,291,13,173,'BOLSAS DE RESIDUOS','0',20221109,'0',''),(73,291,14,174,'TRAPO USOS VARIOS','0',20221109,'0',''),(74,296,26,173,'ESCOBILLA LIMPIA PARABRISA','0',20221109,'0',''),(75,291,15,161,'LIMPIA VIDRIOS','0',20221109,'0',''),(76,296,27,161,'LIMPIA INYECTOR','0',20221109,'0',''),(77,296,28,173,'TORNILLO AUTOPERFORANTE','0',20221109,'0',''),(78,255,4,173,'AEROSOL COLORES VS','0',20221109,'0',''),(79,296,29,173,'CERRADURA P/PUERTA TRABEX','0',20221111,'0',''),(80,296,30,173,'TEFLON 1/2 -3/4','0',20221111,'0',''),(81,291,16,173,'JABON TOCADOR','0',20221111,'0',''),(82,222,4,173,'GUANTES PAMPERO','0',20221111,'0',''),(83,291,17,173,'JABON EN POLVO','0',20221111,'0',''),(84,291,18,173,'JABON DE PAN','0',20221111,'0',''),(85,291,19,173,'LUSTRAMUEBLE','0',20221111,'0',''),(86,291,20,173,'VIRULANA','0',20221111,'0',''),(87,244,2,173,'CUBIERTAS 265/65/17','0',20221111,'0',''),(88,265,1,173,'CEMENTO X 50 K','0',20221111,'0',''),(89,296,31,173,'BORNE POSITIVO P/BATERIA','0',20221111,'0',''),(90,296,32,173,'MECHA DE ACERO RAPIDO','0',20221111,'0',''),(91,291,21,173,'BOLSAS RESIDUO X TAMBOR','0',20221111,'0',''),(92,44,1,173,'ANTIPARRA TRANSPARENTE','0',20221111,'0',''),(93,292,6,173,'LAPIZ CORRECTOR','0',20221111,'0',''),(94,291,22,173,'LIMPIA HORNO','0',20221111,'0',''),(95,296,33,174,'ELECTRODO 7015 3MM CONARCO','0',20221111,'0',''),(96,292,7,173,'TACOS ADHESIVOS','0',20221111,'0',''),(97,296,34,173,'BATERIA 12 X 90 ','0',20221111,'0',''),(98,296,35,173,'BORNE NEGATIVO P/BATERIA','0',20221111,'0',''),(99,296,36,173,'JGO. PASTILLA FRENO TOYOTA','0',20221111,'0',''),(100,296,37,173,'FICHA HEMBRA/MACHO','0',20221111,'0',''),(101,296,38,173,'LAMPARA LED M/VS','0',20221111,'0',''),(102,256,11,161,'ACEITE 75W90-SINTETICO-','0',20221111,'0',''),(103,252,3,161,'ALCOHOL FINO (ETILICO) X 1LTS','0',20221111,'0',''),(104,293,1,173,'REFLECTORES VARIOS','0',20221111,'0',''),(105,292,8,173,'SELLO OFICINA','0',20221111,'0',''),(106,292,9,173,'MARCADORES (RESALTADORES)','0',20221111,'0',''),(107,258,1,173,'CONO PLASTICO DE SEÑALIZACION','0',20221111,'0',''),(108,256,12,161,'NAFTA SUPER','0',20221111,'0',''),(109,292,10,173,'CAJA DE ARCHIVO','0',20221111,'0',''),(110,275,3,173,'SUJETACARGA-ESLINGA','0',20221111,'0',''),(111,292,11,173,'CORRECTOR CINTA','0',20221111,'0',''),(112,291,23,173,'REPASADOR','0',20221111,'0',''),(113,44,2,173,'BORCEGUI TRABAJO VS','0',20221111,'0',''),(114,244,3,173,'CUBIERTA 295/80/R22.5 C/TACO','0',20221111,'0',''),(115,292,12,173,'SELLOS VS','0',20221111,'0',''),(116,222,5,173,'MAMELUCO TRABAJO GRAFA VS','0',20221111,'0',''),(117,296,39,173,'FASTIX TRANSPARENTE','0',20221111,'0',''),(118,258,2,173,'CAÑO DE P.V.C. MEDIDAS VARIAS','0',20221111,'0',''),(119,255,5,161,'ESMALTE SINT.BLANCO INT/EXT','0',20221111,'0',''),(120,296,40,173,'BUJES DE ARRANQUE','0',20221111,'0',''),(121,292,13,173,'GUANTES DE SOLDADOR','0',20221111,'0',''),(122,296,41,173,'TUERCA 1/4','0',20221111,'0',''),(123,293,2,162,'CABLE UNIPOLAR M.VS','0',20221111,'0',''),(124,291,24,173,'JABON LIQUIDO P/MANOS','0',20221111,'0',''),(125,292,14,173,'BROCHE P/ABROCHADORA','0',20221111,'0',''),(126,44,3,173,'BOTINES DE SEGURIDAD','0',20221111,'0',''),(127,293,3,162,'CABLE BAJO GOMA M.VS','0',20221111,'0',''),(128,293,4,173,'TUBO LED 220 M.VS','0',20221111,'0',''),(129,292,15,173,'CARPETA C/ ELASTICO','0',20221111,'0',''),(130,296,42,174,'TORNILLO DE MADERA','0',20221111,'0',''),(131,265,2,0,'CAL X 25 KG','0',20221111,'0',''),(132,292,16,173,'SOBRES BOLSAS M.VS','0',20221111,'0',''),(133,296,43,173,'BATERIA 12 X 70/75 AMPER','0',20221111,'0',''),(134,296,44,173,'DISCO SENSITIVA','0',20221111,'0',''),(135,275,4,173,'PALA','0',20221111,'0',''),(136,296,45,173,'FILTRO DE COMBUSTIBLE RANGER ','0',20221114,'0',''),(137,296,46,173,'FILTRO DE COMBUSTIBLE MERCEDEZ BENZ','0',20221114,'0',''),(138,296,47,173,'FILTRO DE ACEITE RANGER','0',20221114,'0',''),(139,296,48,173,'CENTRO DE CARDAN TOYOTA','0',20221114,'0',''),(140,296,49,173,'FILTRO DE AIRE RANGER','0',20221114,'0',''),(141,296,50,173,'FAROS TRASEROS TOYOTA','0',20221114,'0',''),(142,44,4,173,'ZAPATILLAS FUNCIONAL','0',20221114,'0',''),(143,296,51,173,'REMACHES POP','0',20221114,'0',''),(144,279,1,173,'CAÑO ESTRUCTURAL M.VS','0',20221114,'0',''),(145,44,5,173,'PROTECTOR AUDITIVO','0',20221114,'0',''),(146,296,52,174,'ELECTRODO 6013 DE 2 MM','0',20221114,'0',''),(147,292,17,173,'BROCHE CLIPS','0',20221114,'0',''),(148,291,25,173,'ESCOBILLONES BARRENDEROS','0',20221114,'0',''),(149,296,53,173,'LAMPARA 12 VOL P/CABINA SIN CULOTE','0',20221114,'0',''),(150,292,18,173,'LAPICERA','0',20221128,'0',''),(151,437,1,173,'SILLA CON RUEDAS PARA ESCRITORIO','0',20221128,'0',''),(152,296,54,173,'KIT DE EMBRAGUE TOYOTA','0',20221129,'0','');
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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo_barras`
--

CREATE TABLE `articulo_barras` (
  `id` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `numero` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `articulo_barras`
--

INSERT INTO `articulo_barras` (`id`, `fk_articulo`, `numero`) VALUES
(1, 5, 2147483647);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo_codificador`
--

CREATE TABLE `articulo_codificador` (
  `id_nomenclador` int(11) NOT NULL,
  `id_ultimo_articulo` int(11) NOT NULL COMMENT 'Almacena el último id de articulo cargado para el nomenclador concreto.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `articulo_codificador`
--

LOCK TABLES `articulo_codificador` WRITE;
/*!40000 ALTER TABLE `articulo_codificador` DISABLE KEYS */;
INSERT INTO `articulo_codificador` VALUES (256,12),(275,4),(292,18),(231,2),(296,54),(234,1),(291,25),(324,1),(252,3),(313,1),(255,5),(433,1),(222,5),(244,3),(251,1),(436,1),(265,2),(44,5),(293,4),(258,2),(279,1),(437,1);
/*!40000 ALTER TABLE `articulo_codificador` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autorizacion_ingreso`
--

CREATE TABLE `autorizacion_ingreso` (
  `id` int(11) NOT NULL,
  `anio` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino`
--

CREATE TABLE `destino` (
  `id` int(11) NOT NULL,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino_agente`
--

CREATE TABLE `destino_agente` (
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `documento` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino_area`
--

CREATE TABLE `destino_area` (
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino_distrito`
--

CREATE TABLE `destino_distrito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DISTRITO_DESTINO` (`fk_destino`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

-- --------------------------------------------------------

LOCK TABLES `destino_distrito` WRITE;
/*!40000 ALTER TABLE `destino_distrito` DISABLE KEYS */;
INSERT INTO `destino_distrito` VALUES (1,1);
/*!40000 ALTER TABLE `destino_distrito` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Estructura de tabla para la tabla `destino_movil`
--

CREATE TABLE `destino_movil` (
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  `dominio` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino_obra`
--

CREATE TABLE `destino_obra` (
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `distrito_articulo`
--

CREATE TABLE `distrito_articulo` (
  `id` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `derivado_stock` int(11) NOT NULL,
  `derivado_precio` double(12,2) NOT NULL,
  `derivado_saldo` double(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `UN_articulo_distrito` (`fk_distrito`,`fk_articulo`),
  KEY `fk_DISTRITO_ARTICULO` (`fk_articulo`),
  KEY `fk_ARTICULO_DISTRITO` (`fk_distrito`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Volcado de datos para la tabla `distrito_articulo`
--

LOCK TABLES `distrito_articulo` WRITE;
/*!40000 ALTER TABLE `distrito_articulo` DISABLE KEYS */;
INSERT INTO `distrito_articulo` VALUES (4,1,1,201,100.00,20100.00);
/*!40000 ALTER TABLE `distrito_articulo` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `distrito_proveedor`
--

CREATE TABLE `distrito_proveedor` (
  `id` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `domicilio` varchar(250) NOT NULL,
  `localidad` varchar(250) NOT NULL,
  `telefono` int(11) NOT NULL,
  `e-mail` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento`
--

CREATE TABLE `movimiento` (
  `id` int(11) NOT NULL,
  `numero_comprobante` int(30) NOT NULL,
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `movimiento`
--

INSERT INTO `movimiento` (`id`, `numero_comprobante`, `fk_tipo_comprobante`, `fecha_movimiento`, `fecha_registro`) VALUES
(28, 500003086, 2, '2022-12-01 03:00:00', '2022-12-01 03:00:00'),
(29, 400004589, 2, '2022-09-01 03:00:00', '2022-12-01 03:00:00'),
(30, 300008975, 2, '2022-11-05 03:00:00', '2022-12-01 03:00:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_articulo`
--

CREATE TABLE `movimiento_articulo` (
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `estado` int(11) NOT NULL,
  `precio_unitario` double(12,2) NOT NULL,
  `observaciones` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `movimiento_articulo`
--

INSERT INTO `movimiento_articulo` (`id`, `fk_movimiento`, `fk_articulo`, `cantidad`, `estado`, `precio_unitario`, `observaciones`) VALUES
(24, 28, 4, 1, 1, 68000.00, ''),
(25, 29, 1, 30000, 1, 190.00, ''),
(26, 30, 87, 30, 1, 120000.00, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_entrada`
--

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

--
-- Volcado de datos para la tabla `movimiento_entrada`
--

INSERT INTO `movimiento_entrada` (`id`, `fk_movimiento`, `fk_area_solicita`, `fk_distrito_recepcion`, `fk_proveedor`, `numero_orden_compra`, `anio_orden_compra`, `derivado_total_comprobante`) VALUES
(1, 1, 0, 0, 1, 123, 2022, 12.50),
(2, 7, 0, 0, 1, 0, 0000, NULL),
(3, 8, 0, 0, 1, 0, 0000, 400.00),
(4, 9, 0, 0, 1, 0, 0000, 75000.00),
(5, 10, 0, 0, 1, 0, 0000, 50.00),
(6, 11, 0, 0, 1, 0, 0000, 50.00),
(7, 12, 0, 0, 1, 0, 0000, 225.00),
(8, 13, 0, 0, 1, 0, 0000, 20.00),
(9, 14, 0, 0, 1, 0, 0000, 45.00),
(10, 15, 0, 0, 1, 0, 0000, 325.00),
(11, 16, 0, 0, 1, 0, 0000, 72.00),
(12, 17, 0, 0, 1, 0, 0000, 20.00),
(13, 18, 0, 0, 1, 0, 0000, 30.00),
(14, 19, 0, 0, 1, 0, 0000, 20.00),
(15, 20, 0, 0, 1, 0, 0000, 1.00),
(16, 21, 0, 0, 1, 0, 0000, 1.00),
(17, 22, 0, 0, 1, 0, 0000, 2.00),
(18, 23, 0, 0, 1, 0, 0000, 7600.00),
(19, 24, 0, 0, 1, 0, 0000, 4.00),
(20, 27, 0, 0, 1, 0, 0000, 1.00),
(21, 28, 0, 0, 1, 0, 0000, 75000.00),
(22, 29, 0, 0, 1, 0, 0000, 5700000.00),
(23, 30, 0, 0, 1, 0, 0000, 3600000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_salida`
--

CREATE TABLE `movimiento_salida` (
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `proveedor`
--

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

--
-- Volcado de datos para la tabla `proveedor`
--

LOCK TABLES `proveedor` WRITE;
/*!40000 ALTER TABLE `proveedor` DISABLE KEYS */;
INSERT INTO `proveedor` VALUES (1,2147483647,'DISTRIBUIDORA BAHIA BLANCA S.A.',0,0,0,1,'01-26789',0,'Bahia Blanca');
/*!40000 ALTER TABLE `proveedor` ENABLE KEYS */;
UNLOCK TABLES;

-- --------------------------------------------------------

--
-- Table structure for table `tipo_comprobante`
--

CREATE TABLE `tipo_comprobante` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `es_entrada` tinyint(4) NOT NULL,
  `es_salida` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `tipo_comprobante`
--

INSERT INTO `tipo_comprobante` (`id`, `descripcion`, `es_entrada`, `es_salida`) VALUES
(2, 'Remito', 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `unidad_medida`
--

CREATE TABLE `unidad_medida` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `unidad_medida`
--

INSERT INTO `unidad_medida` (`id`, `descripcion`) VALUES
(137, 'm3 - metros cúbicos'),
(159, 'm2 - metros cuadrados'),
(160, 'Km - kilometros'),
(161, 'L - litros'),
(162, 'm - metros'),
(173, 'U - Unidad'),
(174, 'kg - Kilogramos'),
(175, 'g - Gramos'),
(176, 'T/Tn - Toneladas');

-- --------------------------------------------------------

--
-- Temporary table structure for view `vw_articulo_descripcion_completa`
--
CREATE TABLE `vw_articulo_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(275)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_movimiento_articulo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_movimiento_articulo` (
`id` int(11)
,`id_movimiento` int(11)
,`fk_nomenclador` int(11)
,`descripcion` varchar(250)
,`fk_articulo` int(11)
,`cantidad` int(11)
,`precio_unitario` double(12,2)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_movimiento_entrada`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_movimiento_entrada` (
`id` int(11)
,`fecha_movimiento` timestamp
,`numero_comprobante` int(30)
,`derivado_total_comprobante` double(12,2)
,`razon_social` varchar(250)
,`cuit_cuil` int(11)
,`tipo_comprobante` varchar(250)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_articulo_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_articulo_descripcion_completa`  AS SELECT `articulo`.`id` AS `id`, concat(`articulo`.`fk_nomenclador`,'.',`articulo`.`codigo`,' - ',`articulo`.`descripcion`) AS `descripcioncompleta` FROM `articulo``articulo`  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movimiento_articulo`
--
DROP TABLE IF EXISTS `vw_movimiento_articulo`;

/*!50001 DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`*/;
/*!50001 DROP VIEW IF EXISTS `vw_articulo_descripcion_completa`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_unicode_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vw_articulo_descripcion_completa` AS select `articulo`.`id` AS `id`,concat(`articulo`.`fk_nomenclador`,'.',`articulo`.`codigo`,' - ',`articulo`.`descripcion`) AS `descripcioncompleta` from `articulo` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movimiento_entrada`
--
DROP TABLE IF EXISTS `vw_movimiento_entrada`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_movimiento_entrada`  AS SELECT `mov`.`id` AS `id`, `mov`.`fecha_movimiento` AS `fecha_movimiento`, `mov`.`numero_comprobante` AS `numero_comprobante`, `move`.`derivado_total_comprobante` AS `derivado_total_comprobante`, `prov`.`razon_social` AS `razon_social`, `prov`.`cuit_cuil` AS `cuit_cuil`, `comp`.`descripcion` AS `tipo_comprobante` FROM (((`movimiento` `mov` join `movimiento_entrada` `move` on(`mov`.`id` = `move`.`fk_movimiento`)) join `proveedor` `prov` on(`prov`.`id` = `move`.`fk_proveedor`)) join `tipo_comprobante` `comp` on(`mov`.`fk_tipo_comprobante` = `comp`.`id`))  ;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `articulo`
--
ALTER TABLE `articulo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ARTICULO_UNIDAD_MEDIDA` (`fk_unidad_medida`),
  ADD KEY `fk_NOMENCLADOR` (`fk_nomenclador`);

--
-- Indices de la tabla `articulo_barras`
--
ALTER TABLE `articulo_barras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_BARRAS_ARTICULO` (`fk_articulo`);

--
-- Indices de la tabla `autorizacion_ingreso`
--
ALTER TABLE `autorizacion_ingreso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_AUTORIZACION_INGRESO_PROVEEDOR` (`fk_proveedor`);

--
-- Indices de la tabla `destino`
--
ALTER TABLE `destino`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `destino_agente`
--
ALTER TABLE `destino_agente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_AGENTE_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `destino_area`
--
ALTER TABLE `destino_area`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `destino_distrito`
--
ALTER TABLE `destino_distrito`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_DISTRITO_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `destino_movil`
--
ALTER TABLE `destino_movil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_MOVIL_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `destino_obra`
--
ALTER TABLE `destino_obra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_OBRA_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `distrito_articulo`
--
ALTER TABLE `distrito_articulo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_DISTRITO_ARTICULO` (`fk_articulo`),
  ADD KEY `fk_ARTICULO_DISTRITO` (`fk_distrito`);

--
-- Indices de la tabla `distrito_proveedor`
--
ALTER TABLE `distrito_proveedor`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_DISTRITO_PROVEEDOR` (`fk_proveedor`),
  ADD KEY `fk_PROVEEDOR_DISTRITO` (`fk_distrito`);

--
-- Indices de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_TIPO_COMPROBANTE` (`fk_tipo_comprobante`);

--
-- Indices de la tabla `movimiento_articulo`
--
ALTER TABLE `movimiento_articulo`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_MOVIMIENTO_ARTICULO` (`fk_articulo`),
  ADD KEY `fk_ARTICULO_MOVIMIENTO` (`fk_movimiento`);

--
-- Indices de la tabla `movimiento_entrada`
--
ALTER TABLE `movimiento_entrada`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ENTRADA_MOVIMIENTO` (`fk_movimiento`),
  ADD KEY `fk_AREA_SOLICITA` (`fk_area_solicita`),
  ADD KEY `fk_DISTRITO_RECEPCION` (`fk_distrito_recepcion`),
  ADD KEY `fk_PROVEEDOR` (`fk_proveedor`);

--
-- Indices de la tabla `movimiento_salida`
--
ALTER TABLE `movimiento_salida`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_SALIDA_DESTINO` (`fk_destino`),
  ADD KEY `fk_SALIDA_MOVIMIENTO` (`fk_movimiento`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `tipo_comprobante`
--
ALTER TABLE `tipo_comprobante`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `articulo`
--
ALTER TABLE `articulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=150;

--
-- AUTO_INCREMENT de la tabla `articulo_barras`
--
ALTER TABLE `articulo_barras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `autorizacion_ingreso`
--
ALTER TABLE `autorizacion_ingreso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino`
--
ALTER TABLE `destino`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino_agente`
--
ALTER TABLE `destino_agente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino_area`
--
ALTER TABLE `destino_area`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino_distrito`
--
ALTER TABLE `destino_distrito`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino_movil`
--
ALTER TABLE `destino_movil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `destino_obra`
--
ALTER TABLE `destino_obra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `distrito_articulo`
--
ALTER TABLE `distrito_articulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `distrito_proveedor`
--
ALTER TABLE `distrito_proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT de la tabla `movimiento_articulo`
--
ALTER TABLE `movimiento_articulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `movimiento_entrada`
--
ALTER TABLE `movimiento_entrada`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `movimiento_salida`
--
ALTER TABLE `movimiento_salida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `tipo_comprobante`
--
ALTER TABLE `tipo_comprobante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- Dump completed on 2022-12-01 10:22:11
