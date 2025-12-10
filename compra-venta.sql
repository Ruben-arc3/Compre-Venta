-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 28-06-2023 a las 17:00:15
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `compra-venta`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `Id_Cliente` int(11) NOT NULL,
  `Id_moto` int(11) DEFAULT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Teléfono` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`Id_Cliente`, `Id_moto`, `Nombre`, `Teléfono`) VALUES
(1, 4, 'Cliente1', '111-111-1111'),
(2, 3, 'Cliente2', '222-222-2222'),
(3, 2, 'Cliente3', '333-333-3333'),
(4, 4, 'Juan', '3144856766'),
(5, 5, 'Juan', '3144856762');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra`
--

CREATE TABLE `compra` (
  `Id_venta` int(11) NOT NULL,
  `Id_cliente` int(11) DEFAULT NULL,
  `Id_moto` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `compra`
--

INSERT INTO `compra` (`Id_venta`, `Id_cliente`, `Id_moto`, `Fecha`) VALUES
(1, 1, 1, '2023-06-01'),
(2, 2, 2, '2023-06-05'),
(3, 3, 3, '2023-06-10'),
(4, 4, 4, '2022-09-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estan`
--

CREATE TABLE `estan` (
  `conectar2` int(11) NOT NULL,
  `Id_repuesto` int(11) DEFAULT NULL,
  `Id_Taller` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `estan`
--

INSERT INTO `estan` (`conectar2`, `Id_repuesto`, `Id_Taller`, `Fecha`) VALUES
(1, 1, 1, NULL),
(2, 2, 2, NULL),
(3, 3, 3, NULL),
(11, 3, 3, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `moto`
--

CREATE TABLE `moto` (
  `Id_moto` int(11) NOT NULL,
  `Id_proveedor` int(11) DEFAULT NULL,
  `Id_Taller` int(11) DEFAULT NULL,
  `Problemas_legales` varchar(3) DEFAULT NULL,
  `Modelo` varchar(100) DEFAULT NULL,
  `Precio_de_compra` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `moto`
--

INSERT INTO `moto` (`Id_moto`, `Id_proveedor`, `Id_Taller`, `Problemas_legales`, `Modelo`, `Precio_de_compra`) VALUES
(1, 2, 1, 'No', 'aa', 1000.00),
(2, 1, 1, 'No', 'aa', 1000.00),
(3, 1, 1, 'No', 'Moto3', 1200.00),
(4, 3, 3, 'No', 'Moto4', 1100.00),
(5, 4, 2, 'Sí', 'Moto5', 1300.00),
(6, 5, 1, 'No', 'Modelo89', 90000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `necesita`
--

CREATE TABLE `necesita` (
  `conectar1` int(11) NOT NULL,
  `Id_repuesto` int(11) DEFAULT NULL,
  `Id_moto` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `necesita`
--

INSERT INTO `necesita` (`conectar1`, `Id_repuesto`, `Id_moto`, `Fecha`) VALUES
(1, 1, 1, NULL),
(2, 2, 2, NULL),
(3, 3, 3, NULL),
(12, 1, 3, NULL),
(13, 1, 3, NULL),
(14, 3, 3, NULL),
(121, 1, 3, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `Id_proveedor` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Teléfono` varchar(15) DEFAULT NULL,
  `Dirección` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`Id_proveedor`, `Nombre`, `Teléfono`, `Dirección`) VALUES
(1, 'Proveedor1', '123-456-7890', 'Calle A, Ciudad X'),
(2, 'Proveedor2', '987-654-3210', 'Calle B, Ciudad Y'),
(3, 'Proveedor3', '555-123-4567', 'Calle C, Ciudad Z'),
(4, 'Proveedor4', '111-222-3333', 'Calle D, Ciudad W'),
(5, 'Proveedor5', '444-555-6666', 'Calle E, Ciudad V'),
(6, 'Proveedor6', '777-888-9999', 'Calle F, Ciudad U'),
(11, 'Carlos', '3144856766', 'cra 78');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `repuesto`
--

CREATE TABLE `repuesto` (
  `Id_repuesto` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Id_moto` int(11) DEFAULT NULL,
  `Id_Taller` int(11) DEFAULT NULL,
  `precio` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `repuesto`
--

INSERT INTO `repuesto` (`Id_repuesto`, `Nombre`, `Id_moto`, `Id_Taller`, `precio`) VALUES
(1, 'Repuesto1', 2, 3, 12),
(2, 'Repuesto2', 3, 1, 111),
(3, 'Repuesto3', 4, 3, 222),
(4, 'Repuesto4', 5, 3, 1111),
(5, 'Repuesto5', 6, 2, 23332),
(12, 'carburador', 3, 3, 222),
(122, 'carburador', 3, 1, 1111),
(1992, 'Farola', 2, 3, 12233);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `taller`
--

CREATE TABLE `taller` (
  `Id_Taller` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Teléfono` varchar(15) DEFAULT NULL,
  `Dirección` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `taller`
--

INSERT INTO `taller` (`Id_Taller`, `Nombre`, `Teléfono`, `Dirección`) VALUES
(1, 'Taller1', '48388', 'Calle X, Ciudad A'),
(2, 'Taller2', '2882282', 'Calle Y, Ciudad B'),
(3, 'Taller3', '2399399', 'Calle Z, Ciudad C'),
(4, 'Carlos', '282929299', 'cra 8 w');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vende`
--

CREATE TABLE `vende` (
  `Id_adquisicion` int(11) NOT NULL,
  `Id_proveedor` int(11) DEFAULT NULL,
  `Id_moto` int(11) DEFAULT NULL,
  `Fecha` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `vende`
--

INSERT INTO `vende` (`Id_adquisicion`, `Id_proveedor`, `Id_moto`, `Fecha`) VALUES
(2222, 2, 2, '2023-06-05'),
(3334, 3, 3, '2023-06-10'),
(8782, 1, 1, '2023-06-01');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`Id_Cliente`),
  ADD KEY `Id_moto` (`Id_moto`);

--
-- Indices de la tabla `compra`
--
ALTER TABLE `compra`
  ADD PRIMARY KEY (`Id_venta`),
  ADD KEY `Id_cliente` (`Id_cliente`),
  ADD KEY `Id_moto` (`Id_moto`);

--
-- Indices de la tabla `estan`
--
ALTER TABLE `estan`
  ADD PRIMARY KEY (`conectar2`),
  ADD KEY `Id_repuesto` (`Id_repuesto`),
  ADD KEY `Id_Taller` (`Id_Taller`);

--
-- Indices de la tabla `moto`
--
ALTER TABLE `moto`
  ADD PRIMARY KEY (`Id_moto`),
  ADD KEY `Id_proveedor` (`Id_proveedor`),
  ADD KEY `Id_Taller` (`Id_Taller`);

--
-- Indices de la tabla `necesita`
--
ALTER TABLE `necesita`
  ADD PRIMARY KEY (`conectar1`),
  ADD KEY `Id_repuesto` (`Id_repuesto`),
  ADD KEY `Id_moto` (`Id_moto`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`Id_proveedor`);

--
-- Indices de la tabla `repuesto`
--
ALTER TABLE `repuesto`
  ADD PRIMARY KEY (`Id_repuesto`),
  ADD KEY `Id_moto` (`Id_moto`),
  ADD KEY `Id_Taller` (`Id_Taller`);

--
-- Indices de la tabla `taller`
--
ALTER TABLE `taller`
  ADD PRIMARY KEY (`Id_Taller`);

--
-- Indices de la tabla `vende`
--
ALTER TABLE `vende`
  ADD PRIMARY KEY (`Id_adquisicion`),
  ADD KEY `Id_proveedor` (`Id_proveedor`),
  ADD KEY `Id_moto` (`Id_moto`);

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `cliente_ibfk_1` FOREIGN KEY (`Id_moto`) REFERENCES `moto` (`Id_moto`);

--
-- Filtros para la tabla `compra`
--
ALTER TABLE `compra`
  ADD CONSTRAINT `compra_ibfk_1` FOREIGN KEY (`Id_cliente`) REFERENCES `cliente` (`Id_Cliente`),
  ADD CONSTRAINT `compra_ibfk_2` FOREIGN KEY (`Id_moto`) REFERENCES `moto` (`Id_moto`);

--
-- Filtros para la tabla `estan`
--
ALTER TABLE `estan`
  ADD CONSTRAINT `estan_ibfk_1` FOREIGN KEY (`Id_repuesto`) REFERENCES `repuesto` (`Id_repuesto`),
  ADD CONSTRAINT `estan_ibfk_2` FOREIGN KEY (`Id_Taller`) REFERENCES `taller` (`Id_Taller`);

--
-- Filtros para la tabla `moto`
--
ALTER TABLE `moto`
  ADD CONSTRAINT `moto_ibfk_1` FOREIGN KEY (`Id_proveedor`) REFERENCES `proveedor` (`Id_proveedor`),
  ADD CONSTRAINT `moto_ibfk_2` FOREIGN KEY (`Id_Taller`) REFERENCES `taller` (`Id_Taller`);

--
-- Filtros para la tabla `necesita`
--
ALTER TABLE `necesita`
  ADD CONSTRAINT `necesita_ibfk_1` FOREIGN KEY (`Id_repuesto`) REFERENCES `repuesto` (`Id_repuesto`),
  ADD CONSTRAINT `necesita_ibfk_2` FOREIGN KEY (`Id_moto`) REFERENCES `moto` (`Id_moto`);

--
-- Filtros para la tabla `repuesto`
--
ALTER TABLE `repuesto`
  ADD CONSTRAINT `repuesto_ibfk_1` FOREIGN KEY (`Id_moto`) REFERENCES `moto` (`Id_moto`),
  ADD CONSTRAINT `repuesto_ibfk_2` FOREIGN KEY (`Id_Taller`) REFERENCES `taller` (`Id_Taller`);

--
-- Filtros para la tabla `vende`
--
ALTER TABLE `vende`
  ADD CONSTRAINT `vende_ibfk_1` FOREIGN KEY (`Id_proveedor`) REFERENCES `proveedor` (`Id_proveedor`),
  ADD CONSTRAINT `vende_ibfk_2` FOREIGN KEY (`Id_moto`) REFERENCES `moto` (`Id_moto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
