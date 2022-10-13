-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-09-2022 a las 14:16:56
-- Versión del servidor: 10.4.24-MariaDB
-- Versión de PHP: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `dogo`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo`
--

CREATE TABLE `articulo` (
  `id` int(11) NOT NULL,
  `fk_nomenclador` int(11) NOT NULL,
  `fk_unidad_medida` int(11) NOT NULL,
  `descripcion` varchar(250) NOT NULL,
  `numerado` char(1) NOT NULL,
  `fecha_alta` int(11) NOT NULL,
  `resumen` char(1) NOT NULL,
  `ubicacion` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `articulo_barras`
--

CREATE TABLE `articulo_barras` (
  `id` int(11) NOT NULL,
  `fk_articulo` int(11) NOT NULL,
  `numero` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `destino`
--

CREATE TABLE `destino` (
  `id` int(11) NOT NULL,
  `legajo` varchar(45) DEFAULT NULL,
  `descripcion` varchar(250) DEFAULT NULL,
  `observaciones` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `id` int(11) NOT NULL,
  `fk_destino` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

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
  `derivado_saldo` double(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `fk_tipo_comprobante` int(11) NOT NULL,
  `fecha_movimiento` int(11) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `autorizacion_ingreso` varchar(10) NOT NULL,
  `numero_orden_compra` int(11) NOT NULL,
  `anio_orden_compra` year(4) NOT NULL,
  `derivado_total_comprobante` double(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
  `cbu` int(11) NOT NULL,
  `beneficiario` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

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
(162, 'm - metros');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `articulo_barras`
--
ALTER TABLE `articulo_barras`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `distrito_proveedor`
--
ALTER TABLE `distrito_proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento`
--
ALTER TABLE `movimiento`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento_articulo`
--
ALTER TABLE `movimiento_articulo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento_entrada`
--
ALTER TABLE `movimiento_entrada`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `movimiento_salida`
--
ALTER TABLE `movimiento_salida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_comprobante`
--
ALTER TABLE `tipo_comprobante`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `unidad_medida`
--
ALTER TABLE `unidad_medida`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=173;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
