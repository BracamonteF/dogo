DROP SCHEMA IF EXISTS `dogo_2_0_2`;

CREATE SCHEMA IF NOT EXISTS `dogo_2_0_2`;

USE `dogo_2_0_2`;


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

INSERT INTO articulo VALUES("1","256","1","161","GASOIL","0","20221026","0","");
INSERT INTO articulo VALUES("2","256","2","161","ACEITE 927 DIESEL","0","20221101","0","");
INSERT INTO articulo VALUES("3","275","1","173","DISCO DE CORTE MEDIDAS VS AMOLADORA","0","20221101","0","");
INSERT INTO articulo VALUES("4","256","3","161","KIT DE FILTRO TOYOTA 2.8","0","20221101","0","");
INSERT INTO articulo VALUES("5","292","1","173","RESALTADOR","0","20221101","0","");
INSERT INTO articulo VALUES("6","256","4","161","ACEITE HIDROMOVIL 17 ATF","0","20221101","0","");
INSERT INTO articulo VALUES("7","231","1","0","RESMA DE PAPEL OFICIO","0","20221101","0","");
INSERT INTO articulo VALUES("8","296","1","161","ANTICONGELANTE PARA AGUA","0","20221102","0","");
INSERT INTO articulo VALUES("9","234","1","173","PAPEL HIGIENICO INDUSTRIAL","0","20221102","0","");
INSERT INTO articulo VALUES("10","291","1","173","BOLSAS DE RESIDUOS 95X 110-LIMPIEZA","0","20221102","0","");
INSERT INTO articulo VALUES("11","296","2","173","CINTA AISLADORA ","0","20221102","0","");
INSERT INTO articulo VALUES("12","324","1","173","ALQUILER EQ.FOTOCOPIADOR","0","20221102","0","");
INSERT INTO articulo VALUES("13","252","1","161","ALCOHOL EN GEL X 1 LITRO","0","20221102","0","");
INSERT INTO articulo VALUES("14","296","3","173","PINCELES MV","0","20221102","0","");
INSERT INTO articulo VALUES("15","291","2","161","LAVANDINA","0","20221102","0","");
INSERT INTO articulo VALUES("16","231","2","0","RESMA PAPEL A4","0","20221102","0","");
INSERT INTO articulo VALUES("17","291","3","173","TRAPO REJILLA","0","20221102","0","");
INSERT INTO articulo VALUES("18","252","2","173","ALCOHOL X 500CC","0","20221102","0","");
INSERT INTO articulo VALUES("19","313","1","173","GAS X 45 KILOS","0","20221102","0","");
INSERT INTO articulo VALUES("20","291","4","173","TRAPO DE PISO","0","20221102","0","");
INSERT INTO articulo VALUES("21","291","5","173","PAPEL EN ROLLO P/COCINA ","0","20221102","0","");
INSERT INTO articulo VALUES("22","275","2","173","RODILLO MV","0","20221102","0","");
INSERT INTO articulo VALUES("23","291","6","173","DETERGENTE","0","20221102","0","");
INSERT INTO articulo VALUES("24","296","4","173","GUANTES DE VAQUETA ","0","20221102","0","");
INSERT INTO articulo VALUES("25","296","5","173","TERMINAL P/CABLE OJAL VS","0","20221102","0","");
INSERT INTO articulo VALUES("26","296","6","174","TORNILLO PTA AGUJA M.VS","0","20221102","0","");
INSERT INTO articulo VALUES("27","256","5","161","LIQUIDO PARA FRENO","0","20221102","0","");
INSERT INTO articulo VALUES("28","291","7","173","LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF","0","20221102","0","");
INSERT INTO articulo VALUES("29","296","7","173","LIJA M.VS","0","20221102","0","");
INSERT INTO articulo VALUES("30","291","8","173","PINOLUX O SIMILAR X 900 ML","0","20221102","0","");
INSERT INTO articulo VALUES("31","292","2","173","BOLIGRAFOS","0","20221108","0","");
INSERT INTO articulo VALUES("32","296","8","173","FILTRO COMBUSTIBLE-MC28-MARENGO","0","20221108","0","");
INSERT INTO articulo VALUES("33","296","9","173","FUSIBLES VARIOS","0","20221108","0","");
INSERT INTO articulo VALUES("34","255","1","161","ESMALTE SINTETICO COLORES VS","0","20221108","0","");
INSERT INTO articulo VALUES("35","433","1","173","BARBIJOS","0","20221108","0","");
INSERT INTO articulo VALUES("36","256","6","161","ACEITE 4T/10W40 SEMISINT.M.HONDA","0","20221108","0","");
INSERT INTO articulo VALUES("37","222","1","173","CHALECO REFLECTIVO","0","20221108","0","");
INSERT INTO articulo VALUES("38","296","10","173","PRECINTOS PLASTICOS","0","20221108","0","");
INSERT INTO articulo VALUES("39","296","11","173","CANDADOS MEDIDAS VS","0","20221108","0","");
INSERT INTO articulo VALUES("40","244","1","173","CUBIERTAS 295/R22.5 S/T","0","20221108","0","");
INSERT INTO articulo VALUES("41","292","3","173","CINTA DE EMBALAR","0","20221108","0","");
INSERT INTO articulo VALUES("42","296","12","173","LAMPARA 12V H4","0","20221108","0","");
INSERT INTO articulo VALUES("43","292","4","173","FOLIOS PLASTICOS","0","20221108","0","");
INSERT INTO articulo VALUES("44","296","13","174","ALAMBRE DE ATAR VS","0","20221108","0","");
INSERT INTO articulo VALUES("45","291","9","173","DESODORANTE DE AMBIENTE","0","20221108","0","");
INSERT INTO articulo VALUES("46","292","5","173","CINTA ENMASCARAR","0","20221108","0","");
INSERT INTO articulo VALUES("47","256","7","174","GRASA DE LITIO 62 EP","0","20221108","0","");
INSERT INTO articulo VALUES("48","222","2","173","MAMELUCO DE TRABAJO M/VS","0","20221108","0","");
INSERT INTO articulo VALUES("49","296","14","174","ELECTRODO 6013 DE 2.5MM","0","20221108","0","");
INSERT INTO articulo VALUES("50","296","15","174","TORNILLO T1/T2-MECHA VS","0","20221108","0","");
INSERT INTO articulo VALUES("51","255","2","161","PINTURA BLANCA (LATEX)","0","20221108","0","");
INSERT INTO articulo VALUES("52","296","16","173","KIT DE FILTRO TOYOTA 3.0","0","20221108","0","");
INSERT INTO articulo VALUES("53","296","17","173","BULON COMPLETO","0","20221108","0","");
INSERT INTO articulo VALUES("54","296","18","173","PANEL LED ","0","20221109","0","");
INSERT INTO articulo VALUES("55","291","10","173","ESPONJA PLASTICA","0","20221109","0","");
INSERT INTO articulo VALUES("56","251","1","161","UREA","0","20221109","0","");
INSERT INTO articulo VALUES("57","256","8","173","AFLOJATODO AEROSOL","0","20221109","0","");
INSERT INTO articulo VALUES("58","255","3","161","THINNER ","0","20221109","0","");
INSERT INTO articulo VALUES("59","296","19","173","CUCHILLAS BLACK CAT BLADES ","0","20221109","0","");
INSERT INTO articulo VALUES("60","291","11","173","PAPEL HIGIENICO ","0","20221109","0","");
INSERT INTO articulo VALUES("61","256","9","161","ACEITE HIDROMOVIL 80W90 DIFERENCIAL","0","20221109","0","");
INSERT INTO articulo VALUES("62","256","10","173","ESPONJA DE ACERO","0","20221109","0","");
INSERT INTO articulo VALUES("63","436","1","173","PC-COMPLETA","0","20221109","0","");
INSERT INTO articulo VALUES("64","296","20","173","TARUGOS FICHER MED.VARIAS","0","20221109","0","");
INSERT INTO articulo VALUES("65","291","12","173","TRAPO FRANELA","0","20221109","0","");
INSERT INTO articulo VALUES("66","296","21","173","BATERIA 12 X 180","0","20221109","0","");
INSERT INTO articulo VALUES("67","296","22","173","LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL","0","20221109","0","");
INSERT INTO articulo VALUES("68","296","23","173","CRUCETA DE CARDAN","0","20221109","0","");
INSERT INTO articulo VALUES("69","296","24","173","ABRAZADERA MEDIDAS VS","0","20221109","0","");
INSERT INTO articulo VALUES("70","222","3","173","GUANTES DE ALGODON MOTEADO (HILO)","0","20221109","0","");
INSERT INTO articulo VALUES("71","296","25","173","INYECTOR TOYOTA 3.0","0","20221109","0","");
INSERT INTO articulo VALUES("72","291","13","173","BOLSAS DE RESIDUOS","0","20221109","0","");
INSERT INTO articulo VALUES("73","291","14","174","TRAPO USOS VARIOS","0","20221109","0","");
INSERT INTO articulo VALUES("74","296","26","173","ESCOBILLA LIMPIA PARABRISA","0","20221109","0","");
INSERT INTO articulo VALUES("75","291","15","161","LIMPIA VIDRIOS","0","20221109","0","");
INSERT INTO articulo VALUES("76","296","27","161","LIMPIA INYECTOR","0","20221109","0","");
INSERT INTO articulo VALUES("77","296","28","173","TORNILLO AUTOPERFORANTE","0","20221109","0","");
INSERT INTO articulo VALUES("78","255","4","173","AEROSOL COLORES VS","0","20221109","0","");
INSERT INTO articulo VALUES("79","296","29","173","CERRADURA P/PUERTA TRABEX","0","20221111","0","");
INSERT INTO articulo VALUES("80","296","30","173","TEFLON 1/2 -3/4","0","20221111","0","");
INSERT INTO articulo VALUES("81","291","16","173","JABON TOCADOR","0","20221111","0","");
INSERT INTO articulo VALUES("82","222","4","173","GUANTES PAMPERO","0","20221111","0","");
INSERT INTO articulo VALUES("83","291","17","173","JABON EN POLVO","0","20221111","0","");
INSERT INTO articulo VALUES("84","291","18","173","JABON DE PAN","0","20221111","0","");
INSERT INTO articulo VALUES("85","291","19","173","LUSTRAMUEBLE","0","20221111","0","");
INSERT INTO articulo VALUES("86","291","20","173","VIRULANA","0","20221111","0","");
INSERT INTO articulo VALUES("87","244","2","173","CUBIERTAS 265/65/17","0","20221111","0","");
INSERT INTO articulo VALUES("88","265","1","173","CEMENTO X 50 K","0","20221111","0","");
INSERT INTO articulo VALUES("89","296","31","173","BORNE POSITIVO P/BATERIA","0","20221111","0","");
INSERT INTO articulo VALUES("90","296","32","173","MECHA DE ACERO RAPIDO","0","20221111","0","");
INSERT INTO articulo VALUES("91","291","21","173","BOLSAS RESIDUO X TAMBOR","0","20221111","0","");
INSERT INTO articulo VALUES("92","44","1","173","ANTIPARRA TRANSPARENTE","0","20221111","0","");
INSERT INTO articulo VALUES("93","292","6","173","LAPIZ CORRECTOR","0","20221111","0","");
INSERT INTO articulo VALUES("94","291","22","173","LIMPIA HORNO","0","20221111","0","");
INSERT INTO articulo VALUES("95","296","33","174","ELECTRODO 7015 3MM CONARCO","0","20221111","0","");
INSERT INTO articulo VALUES("96","292","7","173","TACOS ADHESIVOS","0","20221111","0","");
INSERT INTO articulo VALUES("97","296","34","173","BATERIA 12 X 90 ","0","20221111","0","");
INSERT INTO articulo VALUES("98","296","35","173","BORNE NEGATIVO P/BATERIA","0","20221111","0","");
INSERT INTO articulo VALUES("99","296","36","173","JGO. PASTILLA FRENO TOYOTA","0","20221111","0","");
INSERT INTO articulo VALUES("100","296","37","173","FICHA HEMBRA/MACHO","0","20221111","0","");
INSERT INTO articulo VALUES("101","296","38","173","LAMPARA LED M/VS","0","20221111","0","");
INSERT INTO articulo VALUES("102","256","11","161","ACEITE 75W90-SINTETICO-","0","20221111","0","");
INSERT INTO articulo VALUES("103","252","3","161","ALCOHOL FINO (ETILICO) X 1LTS","0","20221111","0","");
INSERT INTO articulo VALUES("104","293","1","173","REFLECTORES VARIOS","0","20221111","0","");
INSERT INTO articulo VALUES("105","292","8","173","SELLO OFICINA","0","20221111","0","");
INSERT INTO articulo VALUES("106","292","9","173","MARCADORES (RESALTADORES)","0","20221111","0","");
INSERT INTO articulo VALUES("107","258","1","173","CONO PLASTICO DE SEÑALIZACION","0","20221111","0","");
INSERT INTO articulo VALUES("108","256","12","161","NAFTA SUPER","0","20221111","0","");
INSERT INTO articulo VALUES("109","292","10","173","CAJA DE ARCHIVO","0","20221111","0","");
INSERT INTO articulo VALUES("110","275","3","173","SUJETACARGA-ESLINGA","0","20221111","0","");
INSERT INTO articulo VALUES("111","292","11","173","CORRECTOR CINTA","0","20221111","0","");
INSERT INTO articulo VALUES("112","291","23","173","REPASADOR","0","20221111","0","");
INSERT INTO articulo VALUES("113","44","2","173","BORCEGUI TRABAJO VS","0","20221111","0","");
INSERT INTO articulo VALUES("114","244","3","173","CUBIERTA 295/80/R22.5 C/TACO","0","20221111","0","");
INSERT INTO articulo VALUES("115","292","12","173","SELLOS VS","0","20221111","0","");
INSERT INTO articulo VALUES("116","222","5","173","MAMELUCO TRABAJO GRAFA VS","0","20221111","0","");
INSERT INTO articulo VALUES("117","296","39","173","FASTIX TRANSPARENTE","0","20221111","0","");
INSERT INTO articulo VALUES("118","258","2","173","CAÑO DE P.V.C. MEDIDAS VARIAS","0","20221111","0","");
INSERT INTO articulo VALUES("119","255","5","161","ESMALTE SINT.BLANCO INT/EXT","0","20221111","0","");
INSERT INTO articulo VALUES("120","296","40","173","BUJES DE ARRANQUE","0","20221111","0","");
INSERT INTO articulo VALUES("121","292","13","173","GUANTES DE SOLDADOR","0","20221111","0","");
INSERT INTO articulo VALUES("122","296","41","173","TUERCA 1/4","0","20221111","0","");
INSERT INTO articulo VALUES("123","293","2","162","CABLE UNIPOLAR M.VS","0","20221111","0","");
INSERT INTO articulo VALUES("124","291","24","173","JABON LIQUIDO P/MANOS","0","20221111","0","");
INSERT INTO articulo VALUES("125","292","14","173","BROCHE P/ABROCHADORA","0","20221111","0","");
INSERT INTO articulo VALUES("126","44","3","173","BOTINES DE SEGURIDAD","0","20221111","0","");
INSERT INTO articulo VALUES("127","293","3","162","CABLE BAJO GOMA M.VS","0","20221111","0","");
INSERT INTO articulo VALUES("128","293","4","173","TUBO LED 220 M.VS","0","20221111","0","");
INSERT INTO articulo VALUES("129","292","15","173","CARPETA C/ ELASTICO","0","20221111","0","");
INSERT INTO articulo VALUES("130","296","42","174","TORNILLO DE MADERA","0","20221111","0","");
INSERT INTO articulo VALUES("131","265","2","0","CAL X 25 KG","0","20221111","0","");
INSERT INTO articulo VALUES("132","292","16","173","SOBRES BOLSAS M.VS","0","20221111","0","");
INSERT INTO articulo VALUES("133","296","43","173","BATERIA 12 X 70/75 AMPER","0","20221111","0","");
INSERT INTO articulo VALUES("134","296","44","173","DISCO SENSITIVA","0","20221111","0","");
INSERT INTO articulo VALUES("135","275","4","173","PALA","0","20221111","0","");
INSERT INTO articulo VALUES("136","296","45","173","FILTRO DE COMBUSTIBLE RANGER ","0","20221114","0","");
INSERT INTO articulo VALUES("137","296","46","173","FILTRO DE COMBUSTIBLE MERCEDEZ BENZ","0","20221114","0","");
INSERT INTO articulo VALUES("138","296","47","173","FILTRO DE ACEITE RANGER","0","20221114","0","");
INSERT INTO articulo VALUES("139","296","48","173","CENTRO DE CARDAN TOYOTA","0","20221114","0","");
INSERT INTO articulo VALUES("140","296","49","173","FILTRO DE AIRE RANGER","0","20221114","0","");
INSERT INTO articulo VALUES("141","296","50","173","FAROS TRASEROS TOYOTA","0","20221114","0","");
INSERT INTO articulo VALUES("142","44","4","173","ZAPATILLAS FUNCIONAL","0","20221114","0","");
INSERT INTO articulo VALUES("143","296","51","173","REMACHES POP","0","20221114","0","");
INSERT INTO articulo VALUES("144","279","1","173","CAÑO ESTRUCTURAL M.VS","0","20221114","0","");
INSERT INTO articulo VALUES("145","44","5","173","PROTECTOR AUDITIVO","0","20221114","0","");
INSERT INTO articulo VALUES("146","296","52","174","ELECTRODO 6013 DE 2 MM","0","20221114","0","");
INSERT INTO articulo VALUES("147","292","17","173","BROCHE CLIPS","0","20221114","0","");
INSERT INTO articulo VALUES("148","291","25","173","ESCOBILLONES BARRENDEROS","0","20221114","0","");
INSERT INTO articulo VALUES("149","296","53","173","LAMPARA 12 VOL P/CABINA SIN CULOTE","0","20221114","0","");



CREATE TABLE `articulo_barras` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_articulo` int(11) NOT NULL,
  `numero` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_BARRAS_ARTICULO` (`fk_articulo`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8;

INSERT INTO articulo_barras VALUES("1","5","2147483647");



CREATE TABLE `articulo_codificador` (
  `id_nomenclador` int(11) NOT NULL,
  `id_ultimo_articulo` int(11) NOT NULL COMMENT 'Almacena el último id de articulo cargado para el nomenclador concreto.'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

INSERT INTO articulo_codificador VALUES("256","12");
INSERT INTO articulo_codificador VALUES("275","4");
INSERT INTO articulo_codificador VALUES("292","17");
INSERT INTO articulo_codificador VALUES("231","2");
INSERT INTO articulo_codificador VALUES("296","53");
INSERT INTO articulo_codificador VALUES("234","1");
INSERT INTO articulo_codificador VALUES("291","25");
INSERT INTO articulo_codificador VALUES("324","1");
INSERT INTO articulo_codificador VALUES("252","3");
INSERT INTO articulo_codificador VALUES("313","1");
INSERT INTO articulo_codificador VALUES("255","5");
INSERT INTO articulo_codificador VALUES("433","1");
INSERT INTO articulo_codificador VALUES("222","5");
INSERT INTO articulo_codificador VALUES("244","3");
INSERT INTO articulo_codificador VALUES("251","1");
INSERT INTO articulo_codificador VALUES("436","1");
INSERT INTO articulo_codificador VALUES("265","2");
INSERT INTO articulo_codificador VALUES("44","5");
INSERT INTO articulo_codificador VALUES("293","4");
INSERT INTO articulo_codificador VALUES("258","2");
INSERT INTO articulo_codificador VALUES("279","1");



CREATE TABLE `autorizacion_ingreso` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `anio` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_AUTORIZACION_INGRESO_PROVEEDOR` (`fk_proveedor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `destino` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL,
  `tipo` int(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8;




CREATE TABLE `destino_agente` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  `nombre` varchar(250) NOT NULL,
  `documento` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_AGENTE_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `destino_area` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `destino_distrito` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_DISTRITO_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `destino_movil` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  `dominio` varchar(10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_MOVIL_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `destino_obra` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_OBRA_DESTINO` (`fk_destino`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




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




CREATE TABLE `movimiento` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_comprobante` int(30) NOT NULL,
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_TIPO_COMPROBANTE` (`fk_tipo_comprobante`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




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
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `movimiento_entrada` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_movimiento` int(11) NOT NULL,
  `fk_area_solicita` int(11) NOT NULL,
  `fk_distrito_recepcion` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `numero_orden_compra` int(11) NOT NULL,
  `anio_orden_compra` year(4) NOT NULL,
  `derivado_total_comprobante` double(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_ENTRADA_MOVIMIENTO` (`fk_movimiento`),
  KEY `fk_AREA_SOLICITA` (`fk_area_solicita`),
  KEY `fk_DISTRITO_RECEPCION` (`fk_distrito_recepcion`),
  KEY `fk_PROVEEDOR` (`fk_proveedor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




CREATE TABLE `movimiento_salida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fk_movimiento` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_SALIDA_DESTINO` (`fk_destino`),
  KEY `fk_SALIDA_MOVIMIENTO` (`fk_movimiento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;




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

INSERT INTO proveedor VALUES("1","2147483647","BAHIA BLANCA S.A.","0","0","0","1","01-26789","0","Bahia Blanca");



CREATE TABLE `tipo_comprobante` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) NOT NULL,
  `es_entrada` tinyint(4) NOT NULL,
  `es_salida` tinyint(4) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8;

INSERT INTO tipo_comprobante VALUES("2","Remito","1","0");



CREATE TABLE `unidad_medida` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `descripcion` varchar(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=177 DEFAULT CHARSET=utf8;

INSERT INTO unidad_medida VALUES("137","m3 - metros cúbicos");
INSERT INTO unidad_medida VALUES("159","m2 - metros cuadrados");
INSERT INTO unidad_medida VALUES("160","Km - kilometros");
INSERT INTO unidad_medida VALUES("161","L - litros");
INSERT INTO unidad_medida VALUES("162","m - metros");
INSERT INTO unidad_medida VALUES("173","U - Unidad");
INSERT INTO unidad_medida VALUES("174","kg - Kilogramos");
INSERT INTO unidad_medida VALUES("175","g - Gramos");
INSERT INTO unidad_medida VALUES("176","T/Tn - Toneladas");



CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_articulo_descripcion_completa` AS select `articulo`.`id` AS `id`,concat(`articulo`.`fk_nomenclador`,'.',`articulo`.`codigo`,' - ',`articulo`.`descripcion`) AS `descripcioncompleta` from `articulo`;

INSERT INTO vw_articulo_descripcion_completa VALUES("1","256.1 - GASOIL");
INSERT INTO vw_articulo_descripcion_completa VALUES("2","256.2 - ACEITE 927 DIESEL");
INSERT INTO vw_articulo_descripcion_completa VALUES("3","275.1 - DISCO DE CORTE MEDIDAS VS AMOLADORA");
INSERT INTO vw_articulo_descripcion_completa VALUES("4","256.3 - KIT DE FILTRO TOYOTA 2.8");
INSERT INTO vw_articulo_descripcion_completa VALUES("5","292.1 - RESALTADOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("6","256.4 - ACEITE HIDROMOVIL 17 ATF");
INSERT INTO vw_articulo_descripcion_completa VALUES("7","231.1 - RESMA DE PAPEL OFICIO");
INSERT INTO vw_articulo_descripcion_completa VALUES("8","296.1 - ANTICONGELANTE PARA AGUA");
INSERT INTO vw_articulo_descripcion_completa VALUES("9","234.1 - PAPEL HIGIENICO INDUSTRIAL");
INSERT INTO vw_articulo_descripcion_completa VALUES("10","291.1 - BOLSAS DE RESIDUOS 95X 110-LIMPIEZA");
INSERT INTO vw_articulo_descripcion_completa VALUES("11","296.2 - CINTA AISLADORA ");
INSERT INTO vw_articulo_descripcion_completa VALUES("12","324.1 - ALQUILER EQ.FOTOCOPIADOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("13","252.1 - ALCOHOL EN GEL X 1 LITRO");
INSERT INTO vw_articulo_descripcion_completa VALUES("14","296.3 - PINCELES MV");
INSERT INTO vw_articulo_descripcion_completa VALUES("15","291.2 - LAVANDINA");
INSERT INTO vw_articulo_descripcion_completa VALUES("16","231.2 - RESMA PAPEL A4");
INSERT INTO vw_articulo_descripcion_completa VALUES("17","291.3 - TRAPO REJILLA");
INSERT INTO vw_articulo_descripcion_completa VALUES("18","252.2 - ALCOHOL X 500CC");
INSERT INTO vw_articulo_descripcion_completa VALUES("19","313.1 - GAS X 45 KILOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("20","291.4 - TRAPO DE PISO");
INSERT INTO vw_articulo_descripcion_completa VALUES("21","291.5 - PAPEL EN ROLLO P/COCINA ");
INSERT INTO vw_articulo_descripcion_completa VALUES("22","275.2 - RODILLO MV");
INSERT INTO vw_articulo_descripcion_completa VALUES("23","291.6 - DETERGENTE");
INSERT INTO vw_articulo_descripcion_completa VALUES("24","296.4 - GUANTES DE VAQUETA ");
INSERT INTO vw_articulo_descripcion_completa VALUES("25","296.5 - TERMINAL P/CABLE OJAL VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("26","296.6 - TORNILLO PTA AGUJA M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("27","256.5 - LIQUIDO PARA FRENO");
INSERT INTO vw_articulo_descripcion_completa VALUES("28","291.7 - LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF");
INSERT INTO vw_articulo_descripcion_completa VALUES("29","296.7 - LIJA M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("30","291.8 - PINOLUX O SIMILAR X 900 ML");
INSERT INTO vw_articulo_descripcion_completa VALUES("31","292.2 - BOLIGRAFOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("32","296.8 - FILTRO COMBUSTIBLE-MC28-MARENGO");
INSERT INTO vw_articulo_descripcion_completa VALUES("33","296.9 - FUSIBLES VARIOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("34","255.1 - ESMALTE SINTETICO COLORES VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("35","433.1 - BARBIJOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("36","256.6 - ACEITE 4T/10W40 SEMISINT.M.HONDA");
INSERT INTO vw_articulo_descripcion_completa VALUES("37","222.1 - CHALECO REFLECTIVO");
INSERT INTO vw_articulo_descripcion_completa VALUES("38","296.10 - PRECINTOS PLASTICOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("39","296.11 - CANDADOS MEDIDAS VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("40","244.1 - CUBIERTAS 295/R22.5 S/T");
INSERT INTO vw_articulo_descripcion_completa VALUES("41","292.3 - CINTA DE EMBALAR");
INSERT INTO vw_articulo_descripcion_completa VALUES("42","296.12 - LAMPARA 12V H4");
INSERT INTO vw_articulo_descripcion_completa VALUES("43","292.4 - FOLIOS PLASTICOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("44","296.13 - ALAMBRE DE ATAR VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("45","291.9 - DESODORANTE DE AMBIENTE");
INSERT INTO vw_articulo_descripcion_completa VALUES("46","292.5 - CINTA ENMASCARAR");
INSERT INTO vw_articulo_descripcion_completa VALUES("47","256.7 - GRASA DE LITIO 62 EP");
INSERT INTO vw_articulo_descripcion_completa VALUES("48","222.2 - MAMELUCO DE TRABAJO M/VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("49","296.14 - ELECTRODO 6013 DE 2.5MM");
INSERT INTO vw_articulo_descripcion_completa VALUES("50","296.15 - TORNILLO T1/T2-MECHA VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("51","255.2 - PINTURA BLANCA (LATEX)");
INSERT INTO vw_articulo_descripcion_completa VALUES("52","296.16 - KIT DE FILTRO TOYOTA 3.0");
INSERT INTO vw_articulo_descripcion_completa VALUES("53","296.17 - BULON COMPLETO");
INSERT INTO vw_articulo_descripcion_completa VALUES("54","296.18 - PANEL LED ");
INSERT INTO vw_articulo_descripcion_completa VALUES("55","291.10 - ESPONJA PLASTICA");
INSERT INTO vw_articulo_descripcion_completa VALUES("56","251.1 - UREA");
INSERT INTO vw_articulo_descripcion_completa VALUES("57","256.8 - AFLOJATODO AEROSOL");
INSERT INTO vw_articulo_descripcion_completa VALUES("58","255.3 - THINNER ");
INSERT INTO vw_articulo_descripcion_completa VALUES("59","296.19 - CUCHILLAS BLACK CAT BLADES ");
INSERT INTO vw_articulo_descripcion_completa VALUES("60","291.11 - PAPEL HIGIENICO ");
INSERT INTO vw_articulo_descripcion_completa VALUES("61","256.9 - ACEITE HIDROMOVIL 80W90 DIFERENCIAL");
INSERT INTO vw_articulo_descripcion_completa VALUES("62","256.10 - ESPONJA DE ACERO");
INSERT INTO vw_articulo_descripcion_completa VALUES("63","436.1 - PC-COMPLETA");
INSERT INTO vw_articulo_descripcion_completa VALUES("64","296.20 - TARUGOS FICHER MED.VARIAS");
INSERT INTO vw_articulo_descripcion_completa VALUES("65","291.12 - TRAPO FRANELA");
INSERT INTO vw_articulo_descripcion_completa VALUES("66","296.21 - BATERIA 12 X 180");
INSERT INTO vw_articulo_descripcion_completa VALUES("67","296.22 - LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL");
INSERT INTO vw_articulo_descripcion_completa VALUES("68","296.23 - CRUCETA DE CARDAN");
INSERT INTO vw_articulo_descripcion_completa VALUES("69","296.24 - ABRAZADERA MEDIDAS VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("70","222.3 - GUANTES DE ALGODON MOTEADO (HILO)");
INSERT INTO vw_articulo_descripcion_completa VALUES("71","296.25 - INYECTOR TOYOTA 3.0");
INSERT INTO vw_articulo_descripcion_completa VALUES("72","291.13 - BOLSAS DE RESIDUOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("73","291.14 - TRAPO USOS VARIOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("74","296.26 - ESCOBILLA LIMPIA PARABRISA");
INSERT INTO vw_articulo_descripcion_completa VALUES("75","291.15 - LIMPIA VIDRIOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("76","296.27 - LIMPIA INYECTOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("77","296.28 - TORNILLO AUTOPERFORANTE");
INSERT INTO vw_articulo_descripcion_completa VALUES("78","255.4 - AEROSOL COLORES VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("79","296.29 - CERRADURA P/PUERTA TRABEX");
INSERT INTO vw_articulo_descripcion_completa VALUES("80","296.30 - TEFLON 1/2 -3/4");
INSERT INTO vw_articulo_descripcion_completa VALUES("81","291.16 - JABON TOCADOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("82","222.4 - GUANTES PAMPERO");
INSERT INTO vw_articulo_descripcion_completa VALUES("83","291.17 - JABON EN POLVO");
INSERT INTO vw_articulo_descripcion_completa VALUES("84","291.18 - JABON DE PAN");
INSERT INTO vw_articulo_descripcion_completa VALUES("85","291.19 - LUSTRAMUEBLE");
INSERT INTO vw_articulo_descripcion_completa VALUES("86","291.20 - VIRULANA");
INSERT INTO vw_articulo_descripcion_completa VALUES("87","244.2 - CUBIERTAS 265/65/17");
INSERT INTO vw_articulo_descripcion_completa VALUES("88","265.1 - CEMENTO X 50 K");
INSERT INTO vw_articulo_descripcion_completa VALUES("89","296.31 - BORNE POSITIVO P/BATERIA");
INSERT INTO vw_articulo_descripcion_completa VALUES("90","296.32 - MECHA DE ACERO RAPIDO");
INSERT INTO vw_articulo_descripcion_completa VALUES("91","291.21 - BOLSAS RESIDUO X TAMBOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("92","44.1 - ANTIPARRA TRANSPARENTE");
INSERT INTO vw_articulo_descripcion_completa VALUES("93","292.6 - LAPIZ CORRECTOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("94","291.22 - LIMPIA HORNO");
INSERT INTO vw_articulo_descripcion_completa VALUES("95","296.33 - ELECTRODO 7015 3MM CONARCO");
INSERT INTO vw_articulo_descripcion_completa VALUES("96","292.7 - TACOS ADHESIVOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("97","296.34 - BATERIA 12 X 90 ");
INSERT INTO vw_articulo_descripcion_completa VALUES("98","296.35 - BORNE NEGATIVO P/BATERIA");
INSERT INTO vw_articulo_descripcion_completa VALUES("99","296.36 - JGO. PASTILLA FRENO TOYOTA");
INSERT INTO vw_articulo_descripcion_completa VALUES("100","296.37 - FICHA HEMBRA/MACHO");
INSERT INTO vw_articulo_descripcion_completa VALUES("101","296.38 - LAMPARA LED M/VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("102","256.11 - ACEITE 75W90-SINTETICO-");
INSERT INTO vw_articulo_descripcion_completa VALUES("103","252.3 - ALCOHOL FINO (ETILICO) X 1LTS");
INSERT INTO vw_articulo_descripcion_completa VALUES("104","293.1 - REFLECTORES VARIOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("105","292.8 - SELLO OFICINA");
INSERT INTO vw_articulo_descripcion_completa VALUES("106","292.9 - MARCADORES (RESALTADORES)");
INSERT INTO vw_articulo_descripcion_completa VALUES("107","258.1 - CONO PLASTICO DE SEÑALIZACION");
INSERT INTO vw_articulo_descripcion_completa VALUES("108","256.12 - NAFTA SUPER");
INSERT INTO vw_articulo_descripcion_completa VALUES("109","292.10 - CAJA DE ARCHIVO");
INSERT INTO vw_articulo_descripcion_completa VALUES("110","275.3 - SUJETACARGA-ESLINGA");
INSERT INTO vw_articulo_descripcion_completa VALUES("111","292.11 - CORRECTOR CINTA");
INSERT INTO vw_articulo_descripcion_completa VALUES("112","291.23 - REPASADOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("113","44.2 - BORCEGUI TRABAJO VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("114","244.3 - CUBIERTA 295/80/R22.5 C/TACO");
INSERT INTO vw_articulo_descripcion_completa VALUES("115","292.12 - SELLOS VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("116","222.5 - MAMELUCO TRABAJO GRAFA VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("117","296.39 - FASTIX TRANSPARENTE");
INSERT INTO vw_articulo_descripcion_completa VALUES("118","258.2 - CAÑO DE P.V.C. MEDIDAS VARIAS");
INSERT INTO vw_articulo_descripcion_completa VALUES("119","255.5 - ESMALTE SINT.BLANCO INT/EXT");
INSERT INTO vw_articulo_descripcion_completa VALUES("120","296.40 - BUJES DE ARRANQUE");
INSERT INTO vw_articulo_descripcion_completa VALUES("121","292.13 - GUANTES DE SOLDADOR");
INSERT INTO vw_articulo_descripcion_completa VALUES("122","296.41 - TUERCA 1/4");
INSERT INTO vw_articulo_descripcion_completa VALUES("123","293.2 - CABLE UNIPOLAR M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("124","291.24 - JABON LIQUIDO P/MANOS");
INSERT INTO vw_articulo_descripcion_completa VALUES("125","292.14 - BROCHE P/ABROCHADORA");
INSERT INTO vw_articulo_descripcion_completa VALUES("126","44.3 - BOTINES DE SEGURIDAD");
INSERT INTO vw_articulo_descripcion_completa VALUES("127","293.3 - CABLE BAJO GOMA M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("128","293.4 - TUBO LED 220 M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("129","292.15 - CARPETA C/ ELASTICO");
INSERT INTO vw_articulo_descripcion_completa VALUES("130","296.42 - TORNILLO DE MADERA");
INSERT INTO vw_articulo_descripcion_completa VALUES("131","265.2 - CAL X 25 KG");
INSERT INTO vw_articulo_descripcion_completa VALUES("132","292.16 - SOBRES BOLSAS M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("133","296.43 - BATERIA 12 X 70/75 AMPER");
INSERT INTO vw_articulo_descripcion_completa VALUES("134","296.44 - DISCO SENSITIVA");
INSERT INTO vw_articulo_descripcion_completa VALUES("135","275.4 - PALA");
INSERT INTO vw_articulo_descripcion_completa VALUES("136","296.45 - FILTRO DE COMBUSTIBLE RANGER ");
INSERT INTO vw_articulo_descripcion_completa VALUES("137","296.46 - FILTRO DE COMBUSTIBLE MERCEDEZ BENZ");
INSERT INTO vw_articulo_descripcion_completa VALUES("138","296.47 - FILTRO DE ACEITE RANGER");
INSERT INTO vw_articulo_descripcion_completa VALUES("139","296.48 - CENTRO DE CARDAN TOYOTA");
INSERT INTO vw_articulo_descripcion_completa VALUES("140","296.49 - FILTRO DE AIRE RANGER");
INSERT INTO vw_articulo_descripcion_completa VALUES("141","296.50 - FAROS TRASEROS TOYOTA");
INSERT INTO vw_articulo_descripcion_completa VALUES("142","44.4 - ZAPATILLAS FUNCIONAL");
INSERT INTO vw_articulo_descripcion_completa VALUES("143","296.51 - REMACHES POP");
INSERT INTO vw_articulo_descripcion_completa VALUES("144","279.1 - CAÑO ESTRUCTURAL M.VS");
INSERT INTO vw_articulo_descripcion_completa VALUES("145","44.5 - PROTECTOR AUDITIVO");
INSERT INTO vw_articulo_descripcion_completa VALUES("146","296.52 - ELECTRODO 6013 DE 2 MM");
INSERT INTO vw_articulo_descripcion_completa VALUES("147","292.17 - BROCHE CLIPS");
INSERT INTO vw_articulo_descripcion_completa VALUES("148","291.25 - ESCOBILLONES BARRENDEROS");
INSERT INTO vw_articulo_descripcion_completa VALUES("149","296.53 - LAMPARA 12 VOL P/CABINA SIN CULOTE");

