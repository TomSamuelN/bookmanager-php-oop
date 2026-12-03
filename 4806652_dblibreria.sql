-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: fdb1028.awardspace.net
-- Tiempo de generación: 03-12-2026 a las 22:27:11
-- Versión del servidor: 8.0.32
-- Versión de PHP: 8.1.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `4806652_dblibreria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicadores`
--

CREATE TABLE `publicadores` (
  `id_pub` varchar(10) NOT NULL,
  `nombre_pub` varchar(60) NOT NULL,
  `ciudad` varchar(40) DEFAULT NULL,
  `estado` varchar(20) DEFAULT NULL,
  `pais` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `publicadores`
--

INSERT INTO `publicadores` (`id_pub`, `nombre_pub`, `ciudad`, `estado`, `pais`) VALUES
('0736', 'New Moon Books', NULL, NULL, NULL),
('0877', 'Binnet & Hardley', NULL, NULL, NULL),
('1389', 'Algodata Infosystems', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tiendas`
--

CREATE TABLE `tiendas` (
  `id_tienda` varchar(10) NOT NULL,
  `nombre_tienda` varchar(80) NOT NULL,
  `dir_tienda` varchar(120) NOT NULL,
  `direcc_tienda` varchar(120) DEFAULT NULL,
  `ciudad` varchar(50) NOT NULL,
  `estado` varchar(30) DEFAULT NULL,
  `cod_postal` varchar(15) DEFAULT NULL,
  `pais` varchar(60) DEFAULT NULL,
  `terminos` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `tiendas`
--

INSERT INTO `tiendas` (`id_tienda`, `nombre_tienda`, `dir_tienda`, `direcc_tienda`, `ciudad`, `estado`, `cod_postal`, `pais`, `terminos`) VALUES
('001', 'Todo-Library', '', 'fdfkjhhfxdgsdg 123134', 'Santo Domingo', 'SE', '00153', 'RD', 'Net 30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `titulos`
--

CREATE TABLE `titulos` (
  `id_titulo` varchar(6) NOT NULL,
  `titulo` varchar(60) NOT NULL,
  `tipo` varchar(15) NOT NULL,
  `id_pub` varchar(10) NOT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `avance` decimal(10,2) DEFAULT NULL,
  `total_ventas` int DEFAULT NULL,
  `notas` varchar(255) DEFAULT NULL,
  `fecha_pub` datetime DEFAULT NULL,
  `contrato` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `titulos`
--

INSERT INTO `titulos` (`id_titulo`, `titulo`, `tipo`, `id_pub`, `precio`, `avance`, `total_ventas`, `notas`, `fecha_pub`, `contrato`) VALUES
('001', 'Prueba', 'business', '1389', 223.00, 34.00, 455, 'nada', '2026-12-03 22:20:00', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `publicadores`
--
ALTER TABLE `publicadores`
  ADD PRIMARY KEY (`id_pub`);

--
-- Indices de la tabla `tiendas`
--
ALTER TABLE `tiendas`
  ADD PRIMARY KEY (`id_tienda`);

--
-- Indices de la tabla `titulos`
--
ALTER TABLE `titulos`
  ADD PRIMARY KEY (`id_titulo`),
  ADD KEY `idx_titulos_pub` (`id_pub`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `titulos`
--
ALTER TABLE `titulos`
  ADD CONSTRAINT `fk_titulos_publicadores` FOREIGN KEY (`id_pub`) REFERENCES `publicadores` (`id_pub`) ON DELETE RESTRICT ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
