-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 14-04-2023 a las 18:01:23
-- Versión del servidor: 10.4.25-MariaDB
-- Versión de PHP: 8.1.10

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

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo`
--

CREATE TABLE `articulo` (
  `id` int(11) NOT NULL,
  `fk_nomenclador` int(11) NOT NULL,
  `codigo` int(10) UNSIGNED DEFAULT NULL COMMENT 'Codigo del Nomenclador. Ejemplo: en 256.1 (GASOIL) es 1. Se genera por trigger.',
  `fk_unidad_medida` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `numerado` char(1) NOT NULL,
  `fecha_alta` date NOT NULL,
  `resumen` char(1) NOT NULL,
  `ubicacion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `articulo`
--

INSERT INTO `articulo` (`id`, `fk_nomenclador`, `codigo`, `fk_unidad_medida`, `descripcion`, `numerado`, `fecha_alta`, `resumen`, `ubicacion`) VALUES
(1, 256, 1, 161, 'GASOIL', '0', '2023-03-08', '0', ''),
(2, 256, 2, 161, 'ACEITE 927 DIESEL', '0', '2022-11-01', '0', ''),
(3, 275, 1, 173, 'DISCO DE CORTE MEDIDAS VS AMOLADORA', '0', '2022-11-01', '0', ''),
(4, 256, 3, 161, 'KIT DE FILTRO TOYOTA 2.8', '0', '2022-11-01', '0', ''),
(5, 292, 1, 173, 'RESALTADOR', '0', '2022-11-01', '0', ''),
(6, 256, 4, 161, 'ACEITE HIDROMOVIL 17 ATF', '0', '2022-11-01', '0', ''),
(7, 231, 1, 0, 'RESMA DE PAPEL OFICIO', '0', '2022-11-01', '0', ''),
(8, 296, 1, 161, 'ANTICONGELANTE PARA AGUA', '0', '2022-11-02', '0', ''),
(9, 234, 1, 173, 'PAPEL HIGIENICO INDUSTRIAL', '0', '2022-11-02', '0', ''),
(10, 291, 1, 173, 'BOLSAS DE RESIDUOS 95X 110-LIMPIEZA', '0', '2022-11-02', '0', ''),
(11, 296, 2, 173, 'CINTA AISLADORA ', '0', '2022-11-02', '0', ''),
(12, 324, 1, 173, 'ALQUILER EQ.FOTOCOPIADOR', '0', '2022-11-02', '0', ''),
(13, 252, 1, 161, 'ALCOHOL EN GEL X 1 LITRO', '0', '2022-11-02', '0', ''),
(14, 296, 3, 173, 'PINCELES MV', '0', '2022-11-02', '0', ''),
(15, 291, 2, 161, 'LAVANDINA', '0', '2022-11-02', '0', ''),
(16, 231, 2, 0, 'RESMA PAPEL A4', '0', '2022-11-02', '0', ''),
(17, 291, 3, 173, 'TRAPO REJILLA', '0', '2022-11-02', '0', ''),
(18, 252, 2, 173, 'ALCOHOL X 500CC', '0', '2022-11-02', '0', ''),
(19, 313, 1, 173, 'GAS X 45 KILOS', '0', '2022-11-02', '0', ''),
(20, 291, 4, 173, 'TRAPO DE PISO', '0', '2022-11-02', '0', ''),
(21, 291, 5, 173, 'PAPEL EN ROLLO P/COCINA ', '0', '2022-11-02', '0', ''),
(22, 275, 2, 173, 'RODILLO MV', '0', '2022-11-02', '0', ''),
(23, 291, 6, 173, 'DETERGENTE', '0', '2022-11-02', '0', ''),
(24, 296, 4, 173, 'GUANTES DE VAQUETA ', '0', '2022-11-02', '0', ''),
(25, 296, 5, 173, 'TERMINAL P/CABLE OJAL VS', '0', '2022-11-02', '0', ''),
(26, 296, 6, 174, 'TORNILLO PTA AGUJA M.VS', '0', '2022-11-02', '0', ''),
(27, 256, 5, 161, 'LIQUIDO PARA FRENO', '0', '2022-11-02', '0', ''),
(28, 291, 7, 173, 'LIQUIDO LIMPIADOR CREMOSO PROCENEX/CIF', '0', '2022-11-02', '0', ''),
(29, 296, 7, 173, 'LIJA M.VS', '0', '2022-11-02', '0', ''),
(30, 291, 8, 173, 'PINOLUX O SIMILAR X 900 ML', '0', '2022-11-02', '0', ''),
(31, 292, 2, 173, 'BOLIGRAFOS', '0', '2022-11-08', '0', ''),
(32, 296, 8, 173, 'FILTRO COMBUSTIBLE-MC28-MARENGO', '0', '2022-11-08', '0', ''),
(33, 296, 9, 173, 'FUSIBLES VARIOS', '0', '2022-11-08', '0', ''),
(34, 255, 1, 161, 'ESMALTE SINTETICO COLORES VS', '0', '2022-11-08', '0', ''),
(35, 433, 1, 173, 'BARBIJOS', '0', '2022-11-08', '0', ''),
(36, 256, 6, 161, 'ACEITE 4T/10W40 SEMISINT.M.HONDA', '0', '2022-11-08', '0', ''),
(37, 222, 1, 173, 'CHALECO REFLECTIVO', '0', '2022-11-08', '0', ''),
(38, 296, 10, 173, 'PRECINTOS PLASTICOS', '0', '2022-11-08', '0', ''),
(39, 296, 11, 173, 'CANDADOS MEDIDAS VS', '0', '2022-11-08', '0', ''),
(40, 244, 1, 173, 'CUBIERTAS 295/R22.5 S/T', '0', '2022-11-08', '0', ''),
(41, 292, 3, 173, 'CINTA DE EMBALAR', '0', '2022-11-08', '0', ''),
(42, 296, 12, 173, 'LAMPARA 12V H4', '0', '2022-11-08', '0', ''),
(43, 292, 4, 173, 'FOLIOS PLASTICOS', '0', '2022-11-08', '0', ''),
(44, 296, 13, 174, 'ALAMBRE DE ATAR VS', '0', '2022-11-08', '0', ''),
(45, 291, 9, 173, 'DESODORANTE DE AMBIENTE', '0', '2022-11-08', '0', ''),
(46, 292, 5, 173, 'CINTA ENMASCARAR', '0', '2022-11-08', '0', ''),
(47, 256, 7, 174, 'GRASA DE LITIO 62 EP', '0', '2022-11-08', '0', ''),
(48, 222, 2, 173, 'MAMELUCO DE TRABAJO M/VS', '0', '2022-11-08', '0', ''),
(49, 296, 14, 174, 'ELECTRODO 6013 DE 2.5MM', '0', '2022-11-08', '0', ''),
(50, 296, 15, 174, 'TORNILLO T1/T2-MECHA VS', '0', '2022-11-08', '0', ''),
(51, 255, 2, 161, 'PINTURA BLANCA (LATEX)', '0', '2022-11-08', '0', ''),
(52, 296, 16, 173, 'KIT DE FILTRO TOYOTA 3.0', '0', '2022-11-08', '0', ''),
(53, 296, 17, 173, 'BULON COMPLETO', '0', '2022-11-08', '0', ''),
(54, 296, 18, 173, 'PANEL LED ', '0', '2022-11-09', '0', ''),
(55, 291, 10, 173, 'ESPONJA PLASTICA', '0', '2022-11-09', '0', ''),
(56, 251, 1, 161, 'UREA', '0', '2022-11-09', '0', ''),
(57, 256, 8, 173, 'AFLOJATODO AEROSOL', '0', '2022-11-09', '0', ''),
(58, 255, 3, 161, 'THINNER ', '0', '2022-11-09', '0', ''),
(59, 296, 19, 173, 'CUCHILLAS BLACK CAT BLADES ', '0', '2022-11-09', '0', ''),
(60, 291, 11, 173, 'PAPEL HIGIENICO ', '0', '2022-11-09', '0', ''),
(61, 256, 9, 161, 'ACEITE HIDROMOVIL 80W90 DIFERENCIAL', '0', '2022-11-09', '0', ''),
(62, 256, 10, 173, 'ESPONJA DE ACERO', '0', '2022-11-09', '0', ''),
(63, 436, 1, 173, 'PC-COMPLETA', '0', '2022-11-09', '0', ''),
(64, 296, 20, 173, 'TARUGOS FICHER MED.VARIAS', '0', '2022-11-09', '0', ''),
(65, 291, 12, 173, 'TRAPO FRANELA', '0', '2022-11-09', '0', ''),
(66, 296, 21, 173, 'BATERIA 12 X 180', '0', '2022-11-09', '0', ''),
(67, 296, 22, 173, 'LAMPARA 12 Y 24 VOL H1/H3/H2/H7 AL', '0', '2022-11-09', '0', ''),
(68, 296, 23, 173, 'CRUCETA DE CARDAN', '0', '2022-11-09', '0', ''),
(69, 296, 24, 173, 'ABRAZADERA MEDIDAS VS', '0', '2022-11-09', '0', ''),
(70, 222, 3, 173, 'GUANTES DE ALGODON MOTEADO (HILO)', '0', '2022-11-09', '0', ''),
(71, 296, 25, 173, 'INYECTOR TOYOTA 3.0', '0', '2022-11-09', '0', ''),
(72, 291, 13, 173, 'BOLSAS DE RESIDUOS', '0', '2022-11-09', '0', ''),
(73, 291, 14, 174, 'TRAPO USOS VARIOS', '0', '2022-11-09', '0', ''),
(74, 296, 26, 173, 'ESCOBILLA LIMPIA PARABRISA', '0', '2022-11-09', '0', ''),
(75, 291, 15, 161, 'LIMPIA VIDRIOS', '0', '2022-11-09', '0', ''),
(76, 296, 27, 161, 'LIMPIA INYECTOR', '0', '2022-11-09', '0', ''),
(77, 296, 28, 173, 'TORNILLO AUTOPERFORANTE', '0', '2022-11-09', '0', ''),
(78, 255, 4, 173, 'AEROSOL COLORES VS', '0', '2022-11-09', '0', ''),
(79, 296, 29, 173, 'CERRADURA P/PUERTA TRABEX', '0', '2022-11-11', '0', ''),
(80, 296, 30, 173, 'TEFLON 1/2 -3/4', '0', '2022-11-11', '0', ''),
(81, 291, 16, 173, 'JABON TOCADOR', '0', '2022-11-11', '0', ''),
(82, 222, 4, 173, 'GUANTES PAMPERO', '0', '2022-11-11', '0', ''),
(83, 291, 17, 173, 'JABON EN POLVO', '0', '2022-11-11', '0', ''),
(84, 291, 18, 173, 'JABON DE PAN', '0', '2022-11-11', '0', ''),
(85, 291, 19, 173, 'LUSTRAMUEBLE', '0', '2022-11-11', '0', ''),
(86, 291, 20, 173, 'VIRULANA', '0', '2022-11-11', '0', ''),
(87, 244, 2, 173, 'CUBIERTAS 265/65/17', '0', '2022-11-11', '0', ''),
(88, 265, 1, 173, 'CEMENTO X 50 K', '0', '2022-11-11', '0', ''),
(89, 296, 31, 173, 'BORNE POSITIVO P/BATERIA', '0', '2022-11-11', '0', ''),
(90, 296, 32, 173, 'MECHA DE ACERO RAPIDO', '0', '2022-11-11', '0', ''),
(91, 291, 21, 173, 'BOLSAS RESIDUO X TAMBOR', '0', '2022-11-11', '0', ''),
(92, 44, 1, 173, 'ANTIPARRA TRANSPARENTE', '0', '2022-11-11', '0', ''),
(93, 292, 6, 173, 'LAPIZ CORRECTOR', '0', '2022-11-11', '0', ''),
(94, 291, 22, 173, 'LIMPIA HORNO', '0', '2022-11-11', '0', ''),
(95, 296, 33, 174, 'ELECTRODO 7015 3MM CONARCO', '0', '2022-11-11', '0', ''),
(96, 292, 7, 173, 'TACOS ADHESIVOS', '0', '2022-11-11', '0', ''),
(97, 296, 34, 173, 'BATERIA 12 X 90 ', '0', '2022-11-11', '0', ''),
(98, 296, 35, 173, 'BORNE NEGATIVO P/BATERIA', '0', '2022-11-11', '0', ''),
(99, 296, 36, 173, 'JGO. PASTILLA FRENO TOYOTA', '0', '2022-11-11', '0', ''),
(100, 296, 37, 173, 'FICHA HEMBRA/MACHO', '0', '2022-11-11', '0', ''),
(101, 296, 38, 173, 'LAMPARA LED M/VS', '0', '2022-11-11', '0', ''),
(102, 256, 11, 161, 'ACEITE 75W90-SINTETICO-', '0', '2022-11-11', '0', ''),
(103, 252, 3, 161, 'ALCOHOL FINO (ETILICO) X 1LTS', '0', '2022-11-11', '0', ''),
(104, 293, 1, 173, 'REFLECTORES VARIOS', '0', '2022-11-11', '0', ''),
(105, 292, 8, 173, 'SELLO OFICINA', '0', '2022-11-11', '0', ''),
(106, 292, 9, 173, 'MARCADORES (RESALTADORES)', '0', '2022-11-11', '0', ''),
(107, 258, 1, 173, 'CONO PLASTICO DE SEÑALIZACION', '0', '2022-11-11', '0', ''),
(108, 256, 12, 161, 'NAFTA SUPER', '0', '2022-11-11', '0', ''),
(109, 292, 10, 173, 'CAJA DE ARCHIVO', '0', '2022-11-11', '0', ''),
(110, 275, 3, 173, 'SUJETACARGA-ESLINGA', '0', '2022-11-11', '0', ''),
(111, 292, 11, 173, 'CORRECTOR CINTA', '0', '2022-11-11', '0', ''),
(112, 291, 23, 173, 'REPASADOR', '0', '2022-11-11', '0', ''),
(113, 44, 2, 173, 'BORCEGUI TRABAJO VS', '0', '2022-11-11', '0', ''),
(114, 244, 3, 173, 'CUBIERTA 295/80/R22.5 C/TACO', '0', '2022-11-11', '0', ''),
(115, 292, 12, 173, 'SELLOS VS', '0', '2022-11-11', '0', ''),
(116, 222, 5, 173, 'MAMELUCO TRABAJO GRAFA VS', '0', '2022-11-11', '0', ''),
(117, 296, 39, 173, 'FASTIX TRANSPARENTE', '0', '2022-11-11', '0', ''),
(118, 258, 2, 173, 'CAÑO DE P.V.C. MEDIDAS VARIAS', '0', '2022-11-11', '0', ''),
(119, 255, 5, 161, 'ESMALTE SINT.BLANCO INT/EXT', '0', '2022-11-11', '0', ''),
(120, 296, 40, 173, 'BUJES DE ARRANQUE', '0', '2022-11-11', '0', ''),
(121, 292, 13, 173, 'GUANTES DE SOLDADOR', '0', '2022-11-11', '0', ''),
(122, 296, 41, 173, 'TUERCA 1/4', '0', '2022-11-11', '0', ''),
(123, 293, 2, 162, 'CABLE UNIPOLAR M.VS', '0', '2022-11-11', '0', ''),
(124, 291, 24, 173, 'JABON LIQUIDO P/MANOS', '0', '2022-11-11', '0', ''),
(125, 292, 14, 173, 'BROCHE P/ABROCHADORA', '0', '2022-11-11', '0', ''),
(126, 44, 3, 173, 'BOTINES DE SEGURIDAD', '0', '2022-11-11', '0', ''),
(127, 293, 3, 162, 'CABLE BAJO GOMA M.VS', '0', '2022-11-11', '0', ''),
(128, 293, 4, 173, 'TUBO LED 220 M.VS', '0', '2022-11-11', '0', ''),
(129, 292, 15, 173, 'CARPETA C/ ELASTICO', '0', '2022-11-11', '0', ''),
(130, 296, 42, 174, 'TORNILLO DE MADERA', '0', '2022-11-11', '0', ''),
(131, 265, 2, 0, 'CAL X 25 KG', '0', '2022-11-11', '0', ''),
(132, 292, 16, 173, 'SOBRES BOLSAS M.VS', '0', '2022-11-11', '0', ''),
(133, 296, 43, 173, 'BATERIA 12 X 70/75 AMPER', '0', '2022-11-11', '0', ''),
(134, 296, 44, 173, 'DISCO SENSITIVA', '0', '2022-11-11', '0', ''),
(135, 275, 4, 173, 'PALA', '0', '2022-11-11', '0', ''),
(136, 296, 45, 173, 'FILTRO DE COMBUSTIBLE RANGER ', '0', '2022-11-14', '0', ''),
(137, 296, 46, 173, 'FILTRO DE COMBUSTIBLE MERCEDEZ BENZ', '0', '2022-11-14', '0', ''),
(138, 296, 47, 173, 'FILTRO DE ACEITE RANGER', '0', '2022-11-14', '0', ''),
(139, 296, 48, 173, 'CENTRO DE CARDAN TOYOTA', '0', '2022-11-14', '0', ''),
(140, 296, 49, 173, 'FILTRO DE AIRE RANGER', '0', '2022-11-14', '0', ''),
(141, 296, 50, 173, 'FAROS TRASEROS TOYOTA', '0', '2022-11-14', '0', ''),
(142, 44, 4, 173, 'ZAPATILLAS FUNCIONAL', '0', '2022-11-14', '0', ''),
(143, 296, 51, 173, 'REMACHES POP', '0', '2022-11-14', '0', ''),
(144, 279, 1, 173, 'CAÑO ESTRUCTURAL M.VS', '0', '2022-11-14', '0', ''),
(145, 44, 5, 173, 'PROTECTOR AUDITIVO', '0', '2022-11-14', '0', ''),
(146, 296, 52, 174, 'ELECTRODO 6013 DE 2 MM', '0', '2022-11-14', '0', ''),
(147, 292, 17, 173, 'BROCHE CLIPS', '0', '2022-11-14', '0', ''),
(148, 291, 25, 173, 'ESCOBILLONES BARRENDEROS', '0', '2022-11-14', '0', ''),
(149, 296, 53, 173, 'LAMPARA 12 VOL P/CABINA SIN CULOTE', '0', '2022-11-14', '0', '');

--
-- Disparadores `articulo`
--
DELIMITER $$
CREATE TRIGGER `tg_articulo_codificador` BEFORE INSERT ON `articulo` FOR EACH ROW BEGIN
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
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `marca`
--

CREATE TABLE `marca` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `marca`
--

INSERT INTO `marca` (`id`, `descripcion`) VALUES
(1, 'Sin Marca');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo_articulo`
--

CREATE TABLE `modelo_articulo` (
  `fk_modelo` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `modelo_articulo`
--

INSERT INTO `modelo_articulo` (`fk_modelo`, `fk_articulo`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(1, 18),
(1, 19),
(1, 20),
(1, 21),
(1, 22),
(1, 23),
(1, 24),
(1, 25),
(1, 26),
(1, 27),
(1, 28),
(1, 29),
(1, 30),
(1, 31),
(1, 32),
(1, 33),
(1, 34),
(1, 35),
(1, 36),
(1, 37),
(1, 38),
(1, 39),
(1, 40),
(1, 41),
(1, 42),
(1, 43),
(1, 44),
(1, 45),
(1, 46),
(1, 47),
(1, 48),
(1, 49),
(1, 50),
(1, 51),
(1, 52),
(1, 53),
(1, 54),
(1, 55),
(1, 56),
(1, 57),
(1, 58),
(1, 59),
(1, 60),
(1, 61),
(1, 62),
(1, 63),
(1, 64),
(1, 65),
(1, 66),
(1, 67),
(1, 68),
(1, 69),
(1, 70),
(1, 71),
(1, 72),
(1, 73),
(1, 74),
(1, 75),
(1, 76),
(1, 77),
(1, 78),
(1, 79),
(1, 80),
(1, 81),
(1, 82),
(1, 83),
(1, 84),
(1, 85),
(1, 86),
(1, 87),
(1, 88),
(1, 89),
(1, 90),
(1, 91),
(1, 92),
(1, 93),
(1, 94),
(1, 95),
(1, 96),
(1, 97),
(1, 98),
(1, 99),
(1, 100),
(1, 101),
(1, 102),
(1, 103),
(1, 104),
(1, 105),
(1, 106),
(1, 107),
(1, 108),
(1, 109),
(1, 110),
(1, 111),
(1, 112),
(1, 113),
(1, 114),
(1, 115),
(1, 116),
(1, 117),
(1, 118),
(1, 119),
(1, 120),
(1, 121),
(1, 122),
(1, 123),
(1, 124),
(1, 125),
(1, 126),
(1, 127),
(1, 128),
(1, 129),
(1, 130),
(1, 131),
(1, 132),
(1, 133),
(1, 134),
(1, 135),
(1, 136),
(1, 137),
(1, 138),
(1, 139),
(1, 140),
(1, 141),
(1, 142),
(1, 143),
(1, 144),
(1, 145),
(1, 146),
(1, 147),
(1, 148),
(1, 149);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo`
--

CREATE TABLE `modelo` (
  `id` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `modelo`
--

INSERT INTO `modelo` (`id`, `descripcion`) VALUES
(1, 'Sin Modelo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modelo_marca`
--

CREATE TABLE `modelo_marca` (
  `fk_modelo` int(11) NOT NULL,
  `fk_marca` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `modelo_marca`
--

INSERT INTO `modelo_marca` (`fk_modelo`, `fk_marca`) VALUES
(1, 1);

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

INSERT INTO `articulo_codificador` (`id_nomenclador`, `id_ultimo_articulo`) VALUES
(256, 12),
(275, 4),
(292, 17),
(231, 2),
(296, 53),
(234, 1),
(291, 25),
(324, 1),
(252, 3),
(313, 1),
(255, 5),
(433, 1),
(222, 5),
(244, 3),
(251, 1),
(436, 1),
(265, 2),
(44, 6),
(293, 4),
(258, 2),
(279, 1),
(45, 1),
(211, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autorizacion_ingreso`
--

CREATE TABLE `autorizacion_ingreso` (
  `anio` year(4) NOT NULL,
  `numero` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `autorizacion_ingreso`
--

INSERT INTO `autorizacion_ingreso` (`anio`, `numero`) VALUES
(2022, 9),
(2023, 27);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino`
--

CREATE TABLE `destino` (
  `id` int(11) NOT NULL,
  `tipo` enum('AGENTE','AREA','DISTRITO','MOVIL','OBRA') NOT NULL,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL,
  `fk_distrito` int(10) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `destino`
--

INSERT INTO `destino` (`id`, `tipo`, `legajo`, `descripcion`, `observaciones`, `fk_distrito`) VALUES
(1, 'AGENTE', '123456', NULL, '', 1),
(2, 'AGENTE', '654321', NULL, '', 1),
(3, 'AGENTE', '456789', NULL, '', 1),
(4, 'AGENTE', '987654', NULL, '', 2),
(5, 'DISTRITO', NULL, 'Río Gallegos', '', 1),
(6, 'DISTRITO', NULL, 'El Calafate', '', 2),
(7, 'AREA', NULL, 'Dirección Informática', '', 1),
(8, 'AREA', NULL, 'Dirección Relaciones Laborales', '', 1),
(9, 'AREA', NULL, 'Dirección Relaciones Laborales', '', 2),
(10, 'OBRA', NULL, 'Enripiado RPNº9 - Tramo Emp RNNº3/Emp RNNº40', '', 1),
(11, 'OBRA', NULL, 'Limpieza de alcantarillas RPNº5', '', 1),
(12, 'OBRA', NULL, 'Pintura Horizontal RPNº41', '', 2),
(13, 'MOVIL', 'VP-PT437', NULL, '', 1),
(14, 'MOVIL', 'VP-PR500', NULL, '', 1);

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

--
-- Volcado de datos para la tabla `destino_agente`
--

INSERT INTO `destino_agente` (`id`, `fk_destino`, `nombre`, `documento`) VALUES
(1, 1, 'Valentin Victor', 33023485),
(2, 2, 'Bracamonte Facundo', 45000000),
(3, 3, 'Perez Victor', 48000000),
(4, 4, 'Segovia Ruperta', 1000000);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino_movil`
--

CREATE TABLE `destino_movil` (
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL,
  `dominio` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `destino_movil`
--

INSERT INTO `destino_movil` (`id`, `fk_destino`, `dominio`) VALUES
(1, 13, 'HGO548'),
(2, 14, 'XFR862');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `distrito_articulo`
--

CREATE TABLE `distrito_articulo` (
  `fk_distrito` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `derivado_stock` int(11) NOT NULL,
  `derivado_precio` double(12,2) NOT NULL,
  `derivado_saldo` double(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `distrito_articulo`
--

INSERT INTO `distrito_articulo` (`fk_distrito`, `fk_articulo`, `derivado_stock`, `derivado_precio`, `derivado_saldo`) VALUES
(0, 1, 4, 100.00, 3000600.00),
(0, 2, 15, 100.00, 1500.00),
(0, 3, 1, 1.00, 1.00),
(0, 4, 10, 56.00, 560.00),
(0, 9, 15, 2560.00, 38400.00),
(0, 11, 50, 350.00, 17500.00),
(0, 15, 125, 521.00, 65125.00),
(0, 16, 50, 3500.00, 175000.00),
(0, 27, 54, 456.00, 24624.00),
(0, 32, 5, 7850.00, 39250.00),
(0, 37, 125, 7550.00, 943750.00),
(0, 47, 52, 985.00, 51220.00),
(0, 56, 50, 1235.00, 61750.00),
(0, 62, 56, 125.00, 7000.00),
(0, 67, 10, 700.00, 7000.00),
(0, 74, 24, 2006.00, 48144.00),
(0, 76, 5, 895.00, 4475.00),
(1, 1, 9000, 100.00, 900000.00),
(1, 2, 0, 0.00, 1.00),
(1, 4, 2, 100.00, 200.00),
(1, 6, 0, 456.00, 456.00),
(1, 25, 41, 5000.00, 205000.00),
(1, 47, 5, 456.00, 2280.00),
(1, 77, 0, 350.00, 350000.00),
(1, 87, 30, 120000.00, 3600000.00),
(1, 108, 9000, 100.00, 900000.00),
(1, 112, 45, 128.00, 5760.00);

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
  `email` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `distrito_proveedor`
--

INSERT INTO `distrito_proveedor` (`id`, `fk_proveedor`, `fk_distrito`, `domicilio`, `localidad`, `telefono`, `email`) VALUES
(1, 1, 1, 'dasdasd', 'dsadasd', 3343434, 'dasdsa'),
(5, 7, 1, 'R 4242', 'vacio', 2364978, 'asd@gmail.com'),
(6, 8, 1, 'sdfsdf', 'fsdfsdf', 34343, 'fdsfdsf');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento`
--

CREATE TABLE `movimiento` (
  `id` int(11) NOT NULL,
  `fk_distrito` int(11) NOT NULL,
  `numero_comprobante` int(30) NOT NULL,
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `movimiento`
--

INSERT INTO `movimiento` (`id`, `fk_distrito`, `numero_comprobante`, `fk_tipo_comprobante`, `fecha_movimiento`, `fecha_registro`) VALUES
(28, 1, 500003086, 2, '2022-12-01 03:00:00', '2022-12-01 03:00:00'),
(29, 1, 400004589, 2, '2022-09-01 03:00:00', '2022-12-01 03:00:00'),
(30, 1, 300008975, 2, '2022-11-05 03:00:00', '2022-12-01 03:00:00'),
(31, 1, 1, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(32, 1, 2, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(33, 1, 3, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(34, 1, 4, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(35, 1, 5, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(36, 1, 6, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(37, 2, 7, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(38, 2, 8, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(39, 2, 9, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(40, 2, 10, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(41, 2, 11, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(42, 2, 12, 2, '2023-01-03 03:00:00', '2023-01-03 03:00:00'),
(53, 2, 65, 2, '2023-03-14 03:00:00', '2023-03-14 03:00:00'),
(54, 1, 1234, 2, '2023-03-31 13:29:38', '2023-03-31 13:29:38'),
(55, 2, 564, 2, '2023-03-31 13:30:07', '2023-03-31 13:30:07'),
(56, 1, 69, 2, '2023-03-31 13:30:24', '2023-03-31 13:30:24'),
(63, 1, 1212, 2, '2023-04-01 16:58:01', '2023-04-10 16:58:49'),
(64, 1, 1515, 2, '2023-04-01 16:58:01', '2023-04-10 16:58:49'),
(74, 1, 100, 2, '2023-04-03 03:00:00', '2023-04-03 03:00:00'),
(75, 1, 101, 2, '2023-04-03 03:00:00', '2023-04-03 03:00:00'),
(76, 1, 150, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(77, 1, 155, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(78, 1, 160, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(79, 1, 170, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(80, 1, 175, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(81, 1, 185, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(82, 1, 191, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(83, 1, 195, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(84, 1, 197, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(85, 1, 198, 2, '2023-04-04 03:00:00', '2023-04-04 03:00:00'),
(86, 1, 120, 2, '2023-04-10 03:00:00', '2023-04-10 03:00:00'),
(87, 1, 1233, 105, '2023-04-14 03:00:00', '2023-04-14 03:00:00'),
(89, 1, 1, 1313, '2023-04-14 03:00:00', '2023-04-14 03:00:00'),
(90, 1, 1, 1312, '2023-04-14 03:00:00', '2023-04-14 03:00:00'),
(91, 1, 1, 1313, '2023-04-14 03:00:00', '2023-04-14 03:00:00'),
(92, 1, 1, 105, '2023-04-14 03:00:00', '2023-04-14 03:00:00'),
(93, 1, 558, 2, '2023-04-14 03:00:00', '2023-04-14 03:00:00');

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
(26, 30, 87, 30, 1, 120000.00, ''),
(27, 28, 1, 35, 1, 200.00, ''),
(28, 31, 2, 50, 1, 850.00, ''),
(29, 31, 37, 125, 1, 7550.00, ''),
(30, 31, 15, 125, 1, 521.00, ''),
(31, 32, 62, 56, 1, 125.00, ''),
(32, 32, 25, 125, 1, 126.00, ''),
(33, 33, 4, 5, 1, 78500.00, ''),
(34, 33, 9, 15, 1, 2560.00, ''),
(35, 33, 47, 52, 1, 985.00, ''),
(36, 33, 76, 5, 1, 895.00, ''),
(38, 35, 32, 5, 1, 7850.00, ''),
(40, 37, 11, 50, 1, 350.00, ''),
(41, 38, 74, 24, 1, 2006.00, ''),
(42, 39, 56, 50, 1, 1235.00, ''),
(43, 40, 16, 50, 1, 3500.00, ''),
(44, 41, 27, 54, 1, 456.00, ''),
(45, 41, 47, 4, 1, 752.00, ''),
(46, 41, 112, 45, 1, 128.00, ''),
(47, 42, 27, 5, 1, 5.00, ''),
(48, 42, 4, 8, 1, 4156.00, ''),
(57, 53, 2, 1, 1, 150.00, ''),
(58, 54, 1, 1, 1, 24.00, ''),
(59, 55, 25, 30, 1, 150.00, ''),
(60, 56, 25, 10, 1, 300.00, ''),
(61, 57, 25, 1, 1, 4000.00, ''),
(62, 58, 25, 1, 1, 4000.00, ''),
(63, 59, 25, 1, 1, 5000.00, ''),
(64, 61, 25, 1, 1, 4000.00, ''),
(65, 62, 25, 1, 1, 5000.00, ''),
(66, 63, 25, 1, 1, 5000.00, ''),
(67, 64, 25, 1, 1, 5000.00, ''),
(68, 54, 2, 200, 1, 10.00, ''),
(78, 84, 1, 15, 1, 50.00, ''),
(80, 79, 2, 4, 1, 100.00, ''),
(82, 79, 1, 4, 1, 56.00, ''),
(83, 86, 47, 5, 1, 456.00, ''),
(84, 56, 1, 30, 1, 50.50, ''),
(85, 56, 11, 5, 1, 1005.56, ''),
(86, 87, 25, 23, 1, 5000.00, ''),
(87, 89, 25, 12, 1, 5000.00, ''),
(88, 90, 1, 1, 1, 112.00, ''),
(89, 91, 25, 2, 1, 5000.00, ''),
(90, 92, 1, 1, 1, 112.00, ''),
(91, 93, 1, 9000, 1, 100.00, ''),
(92, 93, 108, 9000, 1, 100.00, '');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_entrada`
--

CREATE TABLE `movimiento_entrada` (
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_area_solicita` int(11) NOT NULL,
  `fk_proveedor` int(11) NOT NULL,
  `autorizacion_ingreso` int(11) NOT NULL,
  `numero_orden_compra` int(11) NOT NULL,
  `anio_orden_compra` year(4) NOT NULL,
  `derivado_total_comprobante` double(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `movimiento_entrada`
--

INSERT INTO `movimiento_entrada` (`id`, `fk_movimiento`, `fk_area_solicita`, `fk_proveedor`, `autorizacion_ingreso`, `numero_orden_compra`, `anio_orden_compra`, `derivado_total_comprobante`) VALUES
(1, 31, 0, 1, 1, 0, 0000, 1051375.00),
(2, 32, 0, 1, 2, 0, 0000, 22750.00),
(3, 33, 0, 1, 3, 0, 0000, 486595.00),
(4, 34, 0, 1, 4, 0, 0000, 0.00),
(5, 35, 0, 1, 5, 0, 0000, 39250.00),
(6, 36, 0, 1, 6, 0, 0000, 0.00),
(7, 37, 0, 1, 7, 0, 0000, 17500.00),
(8, 38, 0, 1, 8, 0, 0000, 48144.00),
(9, 39, 0, 1, 9, 0, 0000, 61750.00),
(10, 40, 0, 1, 10, 0, 0000, 175000.00),
(11, 41, 0, 1, 11, 0, 0000, 33392.00),
(12, 42, 0, 1, 12, 0, 0000, 33273.00),
(22, 53, 0, 1, 13, 0, 0000, 150.00),
(24, 74, 0, 1, 14, 0, 0000, 0.00),
(25, 75, 0, 1, 15, 0, 0000, 0.00),
(26, 76, 0, 1, 16, 0, 0000, 5000.00),
(27, 77, 0, 1, 17, 0, 0000, 54000.00),
(28, 78, 0, 1, 18, 0, 0000, 500.00),
(29, 79, 0, 1, 19, 0, 0000, 624.00),
(30, 80, 0, 1, 20, 0, 0000, 0.00),
(31, 81, 0, 1, 21, 0, 0000, 2250.00),
(32, 82, 0, 1, 22, 0, 0000, 0.00),
(33, 83, 0, 1, 23, 0, 0000, 9880.00),
(34, 84, 0, 1, 24, 0, 0000, 750.00),
(35, 85, 0, 1, 25, 0, 0000, 50000.00),
(36, 86, 0, 1, 26, 0, 0000, 2280.00),
(37, 93, 0, 1, 27, 0, 0000, 1800000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `movimiento_salida`
--

CREATE TABLE `movimiento_salida` (
  `id` int(11) NOT NULL,
  `fk_movimiento` int(11) NOT NULL,
  `fk_solicitante` int(10) NOT NULL DEFAULT 0,
  `fk_destino` int(11) NOT NULL,
  `Tipo_comprobante_asociado` varchar(250),
  `Numero_comprobante_asociado` int(11),
  `Fecha_comprobante_asociado` timestamp,
  `derivado_total_comprobante` double(12,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `movimiento_salida`
--

INSERT INTO `movimiento_salida` (`id`, `fk_movimiento`, `fk_solicitante`, `fk_destino`, `Tipo_comprobante_asociado`, `Numero_comprobante_asociado`, `Fecha_comprobante_asociado`, `derivado_total_comprobante`) VALUES
(1, 54, 0, 3, null, null, null, 24.00),
(2, 55, 0, 4, null, null, null, 4500.00),
(3, 56, 0, 1, null, null, null, 3000.00),
(4, 57, 0, 0, null, null, null, 4000.00),
(5, 58, 3, 0, null, null, null, 4000.00),
(6, 59, 1, 6, null, null, null, 5000.00),
(8, 61, 1, 5, null, null, null, 4000.00),
(9, 62, 1, 5, null, null, null, 5000.00),
(10, 63, 2, 7, null, null, null, 5000.00),
(11, 64, 1, 5, null, null, null, 5000.00),
(12, 87, 2, 13, null, null, null, 115000.00),
(14, 89, 5, 5, null, null, null, 60000.00),
(15, 90, 5, 13, null, null, null, 112.00),
(16, 91, 5, 5, null, null, null, 10000.00),
(17, 92, 5, 13, null, null, null, 112.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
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
  `cbu` varchar(50) NOT NULL,
  `beneficiario` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id`, `cuit_cuil`, `razon_social`, `categoria`, `exento`, `convenio`, `iva`, `iibb`, `cbu`, `beneficiario`) VALUES
(1, 2147483647, 'BAHIA BLANCA S.A.', 0, 0, 0, 1, '01-26789', '0', 'Bahia Blanca'),
(7, 434343, 'GG. INC.a', 1, 0, 1, 1, '1', 'F.GG.A', 'Yo'),
(8, 343443, 'fdsfdsf', 0, 0, 0, 1, 'sfsdf', 'dsfdsf', 'dsfdsfsd');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_comprobante`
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
(1, 'Remito', 1, 0),
(2, 'Factura', 1, 0),
(3, 'Acta', 1, 0),
(4, 'Pedido de Elementos', 1, 0),
(5, 'Movimiento de Bienes', 1, 1),
(6, 'Orden de Trabajo', 0, 1),
(7, 'Vale de Combustible', 0, 1),
(8, 'Vale de GasOil', 0, 1),
(9, 'Vale de Nafta', 0, 1);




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
-- Estructura Stand-in para la vista `vw_agente_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_agente_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(278)
,`distrito` int(10)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_area_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_area_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(257)
,`distrito` int(10)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_articulo_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_articulo_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(275)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_distrito_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_distrito_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(261)
,`distrito` int(10)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_movil_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_movil_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(85)
,`distrito` int(10)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_movimiento_articulo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_movimiento_articulo` (
`id` int(11)
,`fk_movimiento` int(11)
,`descripcion` varchar(275)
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
,`autorizacion_ingreso` int(11)
,`distrito` int(11)
,`razon_social` varchar(250)
,`cuit_cuil` int(11)
,`tipo_comprobante` varchar(250)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_movimiento_salida`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_movimiento_salida` (
`id` int(11)
,`fecha_movimiento` timestamp
,`numero_comprobante` int(30)
,`tipo_comprobante` varchar(250)
,`distrito` int(11)
,`derivado_total_comprobante` double(12,2)
,`destino` int(11)
,`nombre_destino` varchar(250)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_obra_descripcion_completa`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_obra_descripcion_completa` (
`id` int(11)
,`descripcioncompleta` varchar(257)
,`distrito` int(10)
);

-- --------------------------------------------------------

--
-- Estructura Stand-in para la vista `vw_marca_modelo`
-- (Véase abajo para la vista actual)
--
CREATE TABLE `vw_marca_modelo` (
`id_marca` int(11)
,`id_modelo` int(11)
,`descripcion_modelo` varchar(257)
);

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_agente_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_agente_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_agente_descripcion_completa`  AS SELECT `destino_agente`.`fk_destino` AS `id`, concat('AGENTE - ',`destino_agente`.`nombre`,' [DNI: ',`destino_agente`.`documento`,']') AS `descripcioncompleta`, `destino`.`fk_distrito` AS `distrito` FROM (`destino_agente` join `destino` on(`destino_agente`.`fk_destino` = `destino`.`id`)) WHERE `destino`.`tipo` = 'agente'  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_area_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_area_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_area_descripcion_completa`  AS SELECT `destino`.`id` AS `id`, concat('AREA - ',`destino`.`descripcion`) AS `descripcioncompleta`, `destino`.`fk_distrito` AS `distrito` FROM `destino` WHERE `destino`.`tipo` = 'area'  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_articulo_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_articulo_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_articulo_descripcion_completa`  AS SELECT `art`.`id` AS `id`, concat(`art`.`fk_nomenclador`,'.',`art`.`codigo`,' - ',`art`.`descripcion`,' - ',`mar`.`descripcion`,' - ',`mod`.`descripcion`) AS `descripcioncompleta` FROM ((((`articulo` `art` join `modelo_articulo` `mod_art` on(`art`.`id` = `mod_art`.`fk_articulo`))join `modelo` `mod` on(`mod_art`.`fk_modelo` = `mod`.`id`)) join `modelo_marca` `mod_mar` on(`mod`.`id` = `mod_mar`.`fk_marca`)) join `marca` `mar` on(`mar`.`id` = `mod_mar`.`fk_marca`)) ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_distrito_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_distrito_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_distrito_descripcion_completa`  AS SELECT `destino`.`id` AS `id`, concat('DISTRITO - ',`destino`.`descripcion`) AS `descripcioncompleta`, `destino`.`fk_distrito` AS `distrito` FROM `destino` WHERE `destino`.`tipo` = 'distrito'  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movil_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_movil_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_movil_descripcion_completa`  AS SELECT `destino_movil`.`fk_destino` AS `id`, concat('MOVIL - ','[Legajo: ',`destino`.`legajo`,' - Dominio: ',`destino_movil`.`dominio`,']') AS `descripcioncompleta`, `destino`.`fk_distrito` AS `distrito` FROM (`destino_movil` join `destino` on(`destino_movil`.`fk_destino` = `destino`.`id`)) WHERE `destino`.`tipo` = 'movil'  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movimiento_articulo`
--
DROP TABLE IF EXISTS `vw_movimiento_articulo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_movimiento_articulo`  AS SELECT `art`.`id` AS `id`, `mova`.`fk_movimiento` AS `fk_movimiento`, concat(`art`.`fk_nomenclador`,'.',`art`.`codigo`,' - ',`art`.`descripcion`) AS `descripcion`, `mova`.`fk_articulo` AS `fk_articulo`, `mova`.`cantidad` AS `cantidad`, `mova`.`precio_unitario` AS `precio_unitario` FROM (`movimiento_articulo` `mova` join `articulo` `art` on(`mova`.`fk_articulo` = `art`.`id`))  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movimiento_entrada`
--
DROP TABLE IF EXISTS `vw_movimiento_entrada`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_movimiento_entrada`  AS SELECT `mov`.`id` AS `id`, `mov`.`fecha_movimiento` AS `fecha_movimiento`, `mov`.`numero_comprobante` AS `numero_comprobante`, `move`.`derivado_total_comprobante` AS `derivado_total_comprobante`, `move`.`autorizacion_ingreso` AS `autorizacion_ingreso`, `mov`.`fk_distrito` AS `distrito`, `prov`.`razon_social` AS `razon_social`, `prov`.`cuit_cuil` AS `cuit_cuil`, `comp`.`descripcion` AS `tipo_comprobante` FROM (((`movimiento` `mov` join `movimiento_entrada` `move` on(`mov`.`id` = `move`.`fk_movimiento`)) join `proveedor` `prov` on(`prov`.`id` = `move`.`fk_proveedor`)) join `tipo_comprobante` `comp` on(`mov`.`fk_tipo_comprobante` = `comp`.`id`))  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_movimiento_salida`
--
DROP TABLE IF EXISTS `vw_movimiento_salida`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_movimiento_salida`  AS SELECT `mov`.`id` AS `id`, `mov`.`fecha_movimiento` AS `fecha_movimiento`, `mov`.`numero_comprobante` AS `numero_comprobante`, `comp`.`descripcion` AS `tipo_comprobante`, `mov`.`fk_distrito` AS `distrito`, `movs`.`derivado_total_comprobante` AS `derivado_total_comprobante`, `des`.`id` AS `destino`, `des_aux`.`nombre_destino` AS `nombre_destino`FROM ((((`movimiento` `mov` join `movimiento_salida` `movs` on(`mov`.`id` = `movs`.`fk_movimiento`)) join `tipo_comprobante` `comp` on(`mov`.`fk_tipo_comprobante` = `comp`.`id`)) join `destino` `des` on(`movs`.`fk_destino` = `des`.`id`)) join (SELECT `id`, `descripcion` AS `nombre_destino`  FROM `destino` WHERE `descripcion` IS NOT NULL
UNION
SELECT `fk_destino` AS `id`, `nombre` AS `nombre_destino` FROM `destino_agente`
UNION
SELECT `fk_destino` AS `id`, CONCAT(`destino`.`legajo`, ' - ', `destino_movil`.`dominio`) AS `nombre_destino` FROM `destino_movil` JOIN `destino` ON `destino`.`id` = `destino_movil`.`fk_destino`) AS `des_aux`
 on(`des_aux`.`id` = `des`.`id`));

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_obra_descripcion_completa`
--
DROP TABLE IF EXISTS `vw_obra_descripcion_completa`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_obra_descripcion_completa`  AS SELECT `destino`.`id` AS `id`, concat('OBRA - ',`destino`.`descripcion`) AS `descripcioncompleta`, `destino`.`fk_distrito` AS `distrito` FROM `destino` WHERE `destino`.`tipo` = 'obra'  ;

-- --------------------------------------------------------

--
-- Estructura para la vista `vw_marca_modelo`
--
DROP TABLE IF EXISTS `vw_marca_modelo`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_marca_modelo`  AS SELECT `marca`.`id` AS `fk_marca`, `marca`.`descripcion` AS `marca_descripcion`, `modelo`.`id` AS `id`, `modelo`.`descripcion` AS `descripcion` FROM ((`marca` join `modelo_marca` on(`marca`.`id` = `modelo_marca`.`fk_marca`))join `modelo` on(`modelo`.`id` = `modelo_marca`.`fk_modelo`));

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
-- Indices de la tabla `marca`
--
ALTER TABLE `marca`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `modelo_articulo`
--
ALTER TABLE `modelo_articulo`
  ADD PRIMARY KEY (`fk_modelo`,`fk_articulo`),
  ADD KEY `fk_MODELO_ARTICULO` (`fk_articulo`),
  ADD KEY `fk_ARTICULO_MODELO` (`fk_modelo`);

--
-- Indices de la tabla `modelo_marca`
--
ALTER TABLE `modelo_marca`
  ADD PRIMARY KEY (`fk_modelo`,`fk_marca`),
  ADD KEY `fk_MODELO_MARCA` (`fk_modelo`),
  ADD KEY `fk_MARCA_MODELO` (`fk_marca`);

--
-- Indices de la tabla `modelo`
--
ALTER TABLE `modelo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `autorizacion_ingreso`
--
ALTER TABLE `autorizacion_ingreso`
  ADD PRIMARY KEY (`anio`);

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
-- Indices de la tabla `destino_movil`
--
ALTER TABLE `destino_movil`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_MOVIL_DESTINO` (`fk_destino`);

--
-- Indices de la tabla `distrito_articulo`
--
ALTER TABLE `distrito_articulo`
  ADD PRIMARY KEY (`fk_distrito`,`fk_articulo`),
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT de la tabla `destino`
--
ALTER TABLE `destino`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `destino_agente`
--
ALTER TABLE `destino_agente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `destino_movil`
--
ALTER TABLE `destino_movil`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `distrito_proveedor`
--
ALTER TABLE `distrito_proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT de la tabla `movimiento_articulo`
--
ALTER TABLE `movimiento_articulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=93;

--
-- AUTO_INCREMENT de la tabla `movimiento_entrada`
--
ALTER TABLE `movimiento_entrada`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT de la tabla `movimiento_salida`
--
ALTER TABLE `movimiento_salida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `tipo_comprobante`
--
ALTER TABLE `tipo_comprobante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1314;

--
-- AUTO_INCREMENT de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
