-- phpMyAdmin SQL Dump
-- version 5.0.4
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 16-12-2021 a las 17:27:49
-- Versión del servidor: 10.4.16-MariaDB
-- Versión de PHP: 7.4.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: ordenar
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla products
--

CREATE TABLE products (
  id int(11) NOT NULL,
  name varchar(50) NOT NULL,
  number int(11) NOT NULL,
  descripcion varchar(50) DEFAULT NULL,
  visible varchar(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla products
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla tacos
--

CREATE TABLE tacos (
  id int(11) NOT NULL,
  name varchar(50) NOT NULL,
  product varchar(50) NOT NULL,
  number int(11) NOT NULL,
  description varchar(50) NOT NULL,
  consome varchar(2) NOT NULL,
  paid_out varchar(2) NOT NULL,
  fecha_registro varchar(22) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla tacos
--
--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla products
--
ALTER TABLE products
  ADD PRIMARY KEY (id);

--
-- Indices de la tabla tacos
--
ALTER TABLE tacos
  ADD PRIMARY KEY (id);
ALTER TABLE tacos ADD FULLTEXT KEY paid_out (paid_out);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla products
--
ALTER TABLE products
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla tacos
--
ALTER TABLE tacos
  MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;


CREATE TABLE rol (
  id int(11) NOT NULL,
  name varchar(50) NOT NULL,
  fecha varchar(22) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


ALTER TABLE rol
  ADD PRIMARY KEY (id);

ALTER TABLE rol
MODIFY id int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;


