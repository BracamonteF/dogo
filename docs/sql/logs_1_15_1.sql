-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-03-2023 a las 15:03:19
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
-- Base de datos: `logs_1_15_1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_alta_baja_rol`
--

CREATE TABLE `usuario_alta_baja_rol` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `fecha_desde` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `fecha_hasta` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_operador` varchar(250) COLLATE utf8_bin NOT NULL,
  `nombre_operador` varchar(250) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `usuario_alta_baja_rol`
--

INSERT INTO `usuario_alta_baja_rol` (`id`, `id_usuario`, `id_rol`, `fecha_desde`, `fecha_hasta`, `ip_operador`, `nombre_operador`) VALUES
(6, 4, 2, '2022-11-15 16:32:27', '2022-11-15 16:51:45', '127.0.0.1', NULL),
(7, 4, 3, '2022-11-15 16:51:45', '2022-11-17 12:34:02', '127.0.0.1', NULL),
(8, 4, 2, '2022-11-15 17:14:08', '2022-11-17 13:14:21', '127.0.0.1', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_blanqueo`
--

CREATE TABLE `usuario_blanqueo` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_operador` varchar(250) COLLATE utf8_bin NOT NULL,
  `nombre_operador` varchar(250) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `usuario_blanqueo`
--

INSERT INTO `usuario_blanqueo` (`id`, `id_usuario`, `fecha`, `ip_operador`, `nombre_operador`) VALUES
(6, 4, '2022-11-11 16:57:15', '127.0.0.1', NULL),
(7, 4, '2022-11-15 16:18:16', '127.0.0.1', NULL),
(8, 4, '2022-11-17 12:38:04', '127.0.0.1', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_login`
--

CREATE TABLE `usuario_login` (
  `id` int(11) NOT NULL,
  `nombre_usuario` varchar(250) COLLATE utf8_bin NOT NULL,
  `fecha_login` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `ip_usuario` varchar(250) COLLATE utf8_bin DEFAULT NULL,
  `login_status` varchar(250) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Volcado de datos para la tabla `usuario_login`
--

INSERT INTO `usuario_login` (`id`, `nombre_usuario`, `fecha_login`, `ip_usuario`, `login_status`) VALUES
(1, 'VICTOR_182', '2022-11-17 17:43:10', '127.0.0.1', '2'),
(2, 'VICTOR_182', '2022-11-18 14:38:39', '127.0.0.1', '1'),
(3, 'VICTOR_182', '2022-11-18 16:43:36', '127.0.0.1', '1'),
(4, 'VICTOR_182', '2022-11-18 16:44:23', '127.0.0.1', '1'),
(5, 'fbraca', '2022-11-18 16:48:01', '127.0.0.1', '1'),
(6, 'fbraca', '2022-11-18 16:48:24', '127.0.0.1', '1'),
(7, 'fbraca', '2022-11-18 16:48:38', '127.0.0.1', '1'),
(8, 'fbraca', '2022-11-18 16:49:41', '127.0.0.1', '1'),
(9, 'fbraca', '2022-11-18 16:50:58', '127.0.0.1', '1'),
(10, 'VICTOR_182', '2022-11-18 17:18:01', '127.0.0.1', '1'),
(11, 'fbraca', '2022-11-18 17:20:21', '127.0.0.1', '1'),
(12, 'VICTOR_182', '2022-11-18 17:25:48', '127.0.0.1', '1'),
(13, 'fbraca', '2022-11-18 17:27:23', '127.0.0.1', '1'),
(14, 'VICTOR_182', '2022-11-18 17:28:31', '127.0.0.1', '1'),
(15, 'fbraca', '2022-11-18 17:46:49', '127.0.0.1', '1'),
(16, 'fbraca', '2022-11-18 17:48:10', '127.0.0.1', '1'),
(17, 'VICTOR_182', '2022-11-22 12:42:25', '127.0.0.1', '1'),
(18, 'fbraca', '2022-11-22 13:19:34', '127.0.0.1', '1'),
(19, 'VICTOR_182', '2022-11-22 13:20:17', '127.0.0.1', '2'),
(20, 'VICTOR', '2022-11-22 13:20:28', '127.0.0.1', '1'),
(21, 'VICTOR', '2022-11-22 13:25:34', '127.0.0.1', '1'),
(22, 'fbraca', '2022-11-22 13:25:53', '127.0.0.1', '1'),
(23, 'VICTOR', '2022-11-22 14:08:06', '127.0.0.1', '1'),
(24, 'VICTOR', '2022-11-25 15:12:20', '127.0.0.1', '1'),
(25, 'VICTOR', '2022-11-28 11:24:59', '127.0.0.1', '1'),
(26, 'VICTOR', '2022-11-28 17:07:12', '127.0.0.1', '1'),
(27, 'VICTOR', '2022-11-29 12:58:29', '127.0.0.1', '1'),
(28, 'VICTOR', '2022-11-29 16:03:57', '127.0.0.1', '1'),
(29, 'VICTOR', '2022-11-30 11:13:02', '127.0.0.1', '1'),
(30, 'VICTOR', '2022-11-30 13:49:18', '127.0.0.1', '1'),
(31, 'VICTOR', '2022-12-01 11:19:48', '127.0.0.1', '1'),
(32, 'VICTOR', '2022-12-02 12:44:44', '127.0.0.1', '1'),
(33, 'VictorV', '2022-12-02 12:48:48', '::1', '2'),
(34, 'VictorV', '2022-12-02 12:48:53', '::1', '2'),
(35, 'victor', '2022-12-02 12:49:01', '::1', '1'),
(36, 'VICTOR', '2022-12-02 14:47:29', '127.0.0.1', '1'),
(37, 'VICTOR', '2022-12-02 16:05:32', '127.0.0.1', '1'),
(38, 'VICTOR', '2022-12-05 11:11:24', '127.0.0.1', '1'),
(39, 'VICTOR', '2022-12-05 14:05:13', '127.0.0.1', '1'),
(40, 'VICTOR', '2022-12-05 14:53:58', '127.0.0.1', '1'),
(41, 'VICTOR', '2022-12-05 14:55:49', '127.0.0.1', '1'),
(42, 'VICTOR', '2022-12-05 15:00:56', '127.0.0.1', '1'),
(43, 'VICTOR', '2022-12-05 15:26:16', '127.0.0.1', '1'),
(44, 'VICTOR', '2022-12-06 13:38:42', '127.0.0.1', '1'),
(45, 'VICTOR', '2022-12-06 16:11:44', '127.0.0.1', '1'),
(46, 'VICTOR', '2022-12-12 11:23:01', '127.0.0.1', '1'),
(47, 'VICTOR', '2022-12-12 11:50:34', '127.0.0.1', '1'),
(48, 'VICTOR', '2022-12-12 11:51:56', '127.0.0.1', '1'),
(49, 'VICTOR', '2022-12-13 11:10:24', '127.0.0.1', '1'),
(50, 'VICTOR', '2022-12-13 11:21:54', '127.0.0.1', '1'),
(51, 'VICTOR', '2022-12-14 11:52:11', '127.0.0.1', '1'),
(52, 'VICTOR', '2022-12-14 16:43:56', '127.0.0.1', '1'),
(53, 'VICTOR', '2022-12-16 12:00:05', '127.0.0.1', '1'),
(54, 'VICTOR', '2022-12-16 17:18:58', '127.0.0.1', '1'),
(55, 'VICTOR', '2022-12-21 11:32:38', '127.0.0.1', '1'),
(56, 'VICTOR', '2022-12-22 11:40:28', '127.0.0.1', '1'),
(57, 'VICTOR', '2022-12-29 11:06:34', '127.0.0.1', '1'),
(58, 'VICTOR', '2022-12-29 11:49:30', '127.0.0.1', '1'),
(59, 'VICTOR', '2022-12-29 11:50:56', '127.0.0.1', '1'),
(60, 'VICTOR', '2022-12-29 12:04:26', '127.0.0.1', '1'),
(61, 'VICTOR', '2022-12-29 12:06:00', '127.0.0.1', '1'),
(62, 'VICTOR', '2022-12-29 12:07:24', '127.0.0.1', '1'),
(63, 'VICTOR', '2022-12-29 12:10:53', '127.0.0.1', '1'),
(64, 'VICTOR', '2022-12-29 12:13:35', '127.0.0.1', '1'),
(65, 'VICTOR', '2022-12-29 12:15:36', '127.0.0.1', '1'),
(66, 'VICTOR', '2022-12-29 12:22:20', '127.0.0.1', '1'),
(67, 'VICTOR', '2022-12-29 12:26:43', '127.0.0.1', '1'),
(68, 'VICTOR', '2022-12-29 12:52:55', '127.0.0.1', '1'),
(69, 'VICTOR', '2022-12-29 13:21:47', '127.0.0.1', '1'),
(70, 'VICTOR', '2022-12-29 13:24:03', '127.0.0.1', '1'),
(71, 'victor', '2022-12-29 13:33:37', '::1', '1'),
(72, 'victor', '2022-12-29 14:29:20', '::1', '1'),
(73, 'victor', '2023-01-03 11:21:27', '::1', '1'),
(74, 'victor', '2023-01-04 11:18:24', '::1', '1'),
(75, 'victor', '2023-01-04 15:17:26', '::1', '1'),
(76, 'victor', '2023-01-04 15:18:16', '::1', '1'),
(77, 'victor', '2023-01-04 15:27:31', '::1', '1'),
(78, 'victor', '2023-01-04 15:28:10', '::1', '1'),
(79, 'victor', '2023-01-04 15:30:15', '::1', '1'),
(80, 'victor', '2023-01-05 11:25:03', '::1', '1'),
(81, 'victor', '2023-01-05 14:37:57', '::1', '1'),
(82, 'victor', '2023-01-06 11:08:43', '::1', '1'),
(83, 'victor', '2023-01-09 11:07:28', '::1', '1'),
(84, 'victor', '2023-01-10 12:04:04', '::1', '1'),
(85, 'victor', '2023-01-10 12:04:35', '::1', '1'),
(86, 'victor', '2023-01-11 13:13:43', '::1', '1'),
(87, 'victor', '2023-01-12 12:00:43', '::1', '1'),
(88, 'victor', '2023-01-13 11:12:06', '::1', '1'),
(89, 'victor', '2023-01-13 13:48:48', '::1', '1'),
(90, 'victor', '2023-02-22 11:29:15', '::1', '1'),
(91, 'victor', '2023-02-23 11:36:18', '::1', '1'),
(92, 'victor', '2023-02-23 16:05:04', '::1', '1'),
(93, 'victor', '2023-02-24 12:02:45', '::1', '1'),
(94, 'victor', '2023-02-24 13:06:05', '::1', '1'),
(95, 'victor', '2023-02-24 16:33:16', '::1', '1'),
(96, 'victor', '2023-02-28 17:27:48', '::1', '1'),
(97, 'victor', '2023-03-01 12:56:27', '::1', '1'),
(98, 'victor', '2023-03-02 12:27:49', '::1', '1'),
(99, 'victor', '2023-03-02 14:40:15', '::1', '1'),
(100, 'victor', '2023-03-02 16:12:08', '::1', '1'),
(101, 'victor', '2023-03-03 14:55:50', '::1', '1'),
(102, 'victor', '2023-03-06 13:18:55', '::1', '1'),
(103, 'victor', '2023-03-06 15:33:25', '::1', '1'),
(104, 'victor', '2023-03-06 15:48:39', '::1', '1'),
(105, 'victor', '2023-03-06 17:20:40', '::1', '1'),
(106, 'victor', '2023-03-07 11:00:59', '::1', '1'),
(107, 'victor', '2023-03-08 13:11:08', '::1', '1'),
(108, 'victor', '2023-03-09 13:32:08', '::1', '1'),
(109, 'victor', '2023-03-09 16:39:23', '::1', '1'),
(110, 'victor', '2023-03-13 12:12:16', '::1', '1'),
(111, 'victor', '2023-03-14 11:08:20', '::1', '1'),
(112, 'victor', '2023-03-14 15:44:34', '::1', '1'),
(113, 'victor', '2023-03-15 12:46:15', '::1', '1'),
(114, 'victor', '2023-03-15 15:54:25', '::1', '1'),
(115, 'victor', '2023-03-16 11:25:49', '::1', '1'),
(116, 'victor', '2023-03-16 17:42:53', '::1', '1'),
(117, 'victor', '2023-03-17 11:32:02', '::1', '1');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuario_alta_baja_rol`
--
ALTER TABLE `usuario_alta_baja_rol`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario_blanqueo`
--
ALTER TABLE `usuario_blanqueo`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario_login`
--
ALTER TABLE `usuario_login`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `usuario_alta_baja_rol`
--
ALTER TABLE `usuario_alta_baja_rol`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuario_blanqueo`
--
ALTER TABLE `usuario_blanqueo`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `usuario_login`
--
ALTER TABLE `usuario_login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
