-- phpMyAdmin SQL Dump
-- version 5.2.1-4.fc40
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 13-12-2024 a las 15:29:59
-- Versión del servidor: 8.0.39
-- Versión de PHP: 8.3.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `usuarios_1_15_1`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clave_edision`
--

CREATE TABLE `clave_edision` (
  `fk_sistema` int NOT NULL,
  `fk_usuario` int NOT NULL,
  `clave` varchar(500) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `clave_edision`
--

INSERT INTO `clave_edision` (`fk_sistema`, `fk_usuario`, `clave`) VALUES
(1, 4, '123456'),
(1, 8, '1234');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `id` int NOT NULL,
  `descripcion` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `fk_sistema` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`id`, `descripcion`, `fk_sistema`) VALUES
(1, '[Inactivo] Agregar Todo', 3),
(2, 'Blanqueo Clave', 3),
(3, '[Inactivo] Editar Todo', 3),
(4, 'Ver Usuarios', 3),
(5, 'ABM General', 3),
(6, 'ABM Nomenclador', 2),
(7, 'Acceso a sistema', 1),
(8, 'Acceso a sistema', 2),
(9, 'Acceso a sistema', 3),
(10, 'Cargar Entradas', 1),
(11, 'Editar Entradas', 1),
(12, 'Cargar Salidas', 1),
(13, 'Editar salidas', 1),
(14, 'Reporte mensual_Salidas por destino', 1),
(15, 'Cambio de Distrito RG_SC', 1),
(16, 'Ver reportes', 1),
(17, 'Ver entradas', 1),
(18, 'Ver salidas', 1),
(19, 'ABM nomenclador', 1),
(20, 'ABM proveedores', 1),
(21, 'ABM unidad de medida', 1),
(22, 'ABM tipos de comprobante', 1),
(23, 'ABM destinatarios', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol`
--

CREATE TABLE `rol` (
  `id` int NOT NULL,
  `descripcion` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `fk_sistema` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `rol`
--

INSERT INTO `rol` (`id`, `descripcion`, `fk_sistema`) VALUES
(1, 'Administrador del Sistema (Informatica)', 3),
(2, 'Supervisor', 3),
(5, 'Administrador', 2),
(6, 'Usuario Multidistrito', 1),
(7, 'Tecnica Conservación', 1),
(8, 'Gerencia', 1),
(9, 'Administrador del Nomenclador', 1),
(10, 'Administrador de Parametros', 1),
(11, 'Operador de Entradas', 1),
(12, 'Administrador de destinos', 1),
(13, 'Operador de Salidas', 1),
(14, 'Admin DOGO', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rol_permiso`
--

CREATE TABLE `rol_permiso` (
  `fk_rol` int NOT NULL,
  `fk_permiso` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `rol_permiso`
--

INSERT INTO `rol_permiso` (`fk_rol`, `fk_permiso`) VALUES
(1, 2),
(1, 4),
(2, 4),
(1, 5),
(5, 6),
(14, 7),
(5, 8),
(1, 9),
(2, 9),
(11, 10),
(14, 10),
(11, 11),
(14, 11),
(13, 12),
(14, 12),
(13, 13),
(14, 13),
(7, 14),
(14, 14),
(6, 15),
(14, 15),
(8, 16),
(14, 16),
(8, 17),
(14, 17),
(8, 18),
(13, 18),
(14, 18),
(9, 19),
(10, 20),
(10, 21),
(10, 22),
(12, 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sistema`
--

CREATE TABLE `sistema` (
  `id` int NOT NULL,
  `descripcion` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `sistema`
--

INSERT INTO `sistema` (`id`, `descripcion`) VALUES
(1, 'D.O.G.O Depósitos -. Operativo y Gestión Online'),
(2, 'Nomenclador 1078/19'),
(3, 'CRUDA FLOW');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id` int NOT NULL,
  `nombre_usuario` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `mail` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `whatsapp` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin DEFAULT NULL,
  `password` varchar(1000) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin NOT NULL,
  `nombre_completo` varchar(250) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `distrito` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id`, `nombre_usuario`, `mail`, `whatsapp`, `password`, `nombre_completo`, `distrito`) VALUES
(1, 'victor', 'Valentinvictor@agvp.gob.ar', '2966313352', '$argon2i$v=19$m=65536,t=4,p=1$OU5JWDZvL3RwOHNob201VQ$DE5TFVbJxFom4ZfpFgoOqI8g0ZhCIsy79DWehUAAZVw', 'Victor Hugo Valentin', 1),
(2, 'fbraca', 'facundo@agvp', '2966', '$argon2i$v=19$m=65536,t=4,p=1$WEVrbHZEVjNWZEJteW9PQw$LLZeaxTZrRhunB3h/yNO4UyRiBH+dWKoVx/oyjgpfDM', 'Facundo Bracamonte', 8),
(3, 'valeria', 'asd@asd.com', '-', '$argon2i$v=19$m=65536,t=4,p=1$NmRBUDdrQ1ZhSkJtNzhxMA$AOqxYp0yu0G45vLbWeuZAYSdPlfKNSeBiW4MWXvId7E', 'Valeria', 1),
(9, 'test', 'asd@gmail.com', '2966545634', '$argon2i$v=19$m=65536,t=4,p=1$WT8wWF61YTVK2Zxk87GD1g$XHmJCEA/4nQfo1OOVm7PfeW1RGvIzVeVslMALbzvSHw', 'Test', 1),
(10, 'rodolfo', 'asd@gmail.com', '2966545634', '$argon2i$v=19$m=65536,t=4,p=1$lcjPaukikiZWGf49H714bg$ewfx5466bBSLb/6tVdez9F+WgM2zIwelzHAJa2qZWwQ', 'Rodolfo Justiniano', 2),
(11, 'presidencia', 'afasd@gmail.com', '2966545333', '$argon2i$v=19$m=65536,t=4,p=1$e2qgnxUIZfrVMRp6bJjMBw$TNDIapcckwSqy7OpAMQhASb5e9rLCaNzKwcVPYnGXWw', 'Julio Bujer', 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario_rol`
--

CREATE TABLE `usuario_rol` (
  `fk_usuario` int NOT NULL,
  `fk_rol` int NOT NULL,
  `fecha_desde` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Volcado de datos para la tabla `usuario_rol`
--

INSERT INTO `usuario_rol` (`fk_usuario`, `fk_rol`, `fecha_desde`) VALUES
(1, 6, '2023-05-31 17:52:56'),
(1, 7, '2023-05-31 17:52:56'),
(1, 8, '2023-05-31 17:52:56'),
(1, 9, '2023-05-31 17:52:56'),
(1, 10, '2023-05-31 17:52:56'),
(1, 11, '2023-06-02 16:04:50'),
(1, 12, '2023-05-31 17:52:56'),
(1, 13, '2023-05-31 17:52:56'),
(2, 1, '2023-06-01 14:08:10'),
(2, 5, '2023-06-01 14:08:10'),
(2, 9, '2023-06-01 14:11:33'),
(2, 10, '2023-06-01 14:11:33'),
(2, 12, '2023-06-01 14:11:33'),
(2, 14, '2023-06-01 14:11:33'),
(9, 6, '2024-12-13 12:28:32'),
(10, 7, '2024-12-13 12:40:31'),
(10, 8, '2024-12-13 12:40:31'),
(10, 9, '2024-12-13 12:40:31'),
(10, 10, '2024-12-13 12:40:31'),
(10, 11, '2024-12-13 12:40:31'),
(10, 12, '2024-12-13 12:40:31'),
(10, 13, '2024-12-13 12:40:31'),
(11, 8, '2024-12-13 13:08:33');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `clave_edision`
--
ALTER TABLE `clave_edision`
  ADD PRIMARY KEY (`fk_sistema`,`fk_usuario`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_PERMISO_SISTEMA1_idx` (`fk_sistema`);

--
-- Indices de la tabla `rol`
--
ALTER TABLE `rol`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_ROL_SISTEMA1_idx` (`fk_sistema`);

--
-- Indices de la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD PRIMARY KEY (`fk_rol`,`fk_permiso`),
  ADD KEY `fk_ROL_has_PERMISO_PERMISO1_idx` (`fk_permiso`),
  ADD KEY `fk_ROL_has_PERMISO_ROL_idx` (`fk_rol`);

--
-- Indices de la tabla `sistema`
--
ALTER TABLE `sistema`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nombre_usuario` (`nombre_usuario`);

--
-- Indices de la tabla `usuario_rol`
--
ALTER TABLE `usuario_rol`
  ADD PRIMARY KEY (`fk_usuario`,`fk_rol`),
  ADD KEY `fk_USUARIO_has_ROL_ROL1_idx` (`fk_rol`),
  ADD KEY `fk_USUARIO_has_ROL_USUARIO1_idx` (`fk_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `rol`
--
ALTER TABLE `rol`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `sistema`
--
ALTER TABLE `sistema`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD CONSTRAINT `fk_PERMISO_SISTEMA1` FOREIGN KEY (`fk_sistema`) REFERENCES `sistema` (`id`);

--
-- Filtros para la tabla `rol`
--
ALTER TABLE `rol`
  ADD CONSTRAINT `fk_ROL_SISTEMA1` FOREIGN KEY (`fk_sistema`) REFERENCES `sistema` (`id`);

--
-- Filtros para la tabla `rol_permiso`
--
ALTER TABLE `rol_permiso`
  ADD CONSTRAINT `fk_ROL_PERMISO_PERMISO1` FOREIGN KEY (`fk_permiso`) REFERENCES `permiso` (`id`),
  ADD CONSTRAINT `fk_ROL_PERMISO_ROL` FOREIGN KEY (`fk_rol`) REFERENCES `rol` (`id`);

--
-- Filtros para la tabla `usuario_rol`
--
ALTER TABLE `usuario_rol`
  ADD CONSTRAINT `fk_USUARIO_ROL_ROL1` FOREIGN KEY (`fk_rol`) REFERENCES `rol` (`id`),
  ADD CONSTRAINT `fk_USUARIO_ROL_USUARIO1` FOREIGN KEY (`fk_usuario`) REFERENCES `usuario` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
