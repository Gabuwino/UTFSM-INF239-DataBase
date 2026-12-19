-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 17-10-2024 a las 23:13:19
-- Versión del servidor: 8.0.39
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `tarea2bd`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `consolas`
--

CREATE TABLE `consolas` (
  `id_consola` int NOT NULL,
  `nombre_consola` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `marca_consola` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `formato_consola` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `numero_controles_consola` int NOT NULL,
  `unidades_disponibles_consola` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `consolas`
--

INSERT INTO `consolas` (`id_consola`, `nombre_consola`, `marca_consola`, `formato_consola`, `numero_controles_consola`, `unidades_disponibles_consola`) VALUES
(1, 'Super Nintendo WII', 'Nintendo', 'Sobremesa', 2, 10),
(2, 'PlayStation 5', 'Sony', 'Sobremesa', 4, 15),
(3, 'Nintendo Switch', 'Nintendo', 'Portatil', 2, 20),
(4, 'PlayStation 3', 'Sony', 'Sobremesa', 2, 5),
(5, 'Xbox Series X', 'Microsoft', 'Sobremesa', 4, 8);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `videojuegos`
--

CREATE TABLE `videojuegos` (
  `id_videojuego` int NOT NULL,
  `nombre_videojuego` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `clasificacion_videojuego` varchar(5) COLLATE utf8mb4_general_ci NOT NULL,
  `calificacion_videojuego` int NOT NULL,
  `unidades_disponibles_videojuego` int NOT NULL,
  `descripcion_videojuego` varchar(150) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `videojuegos`
--

INSERT INTO `videojuegos` (`id_videojuego`, `nombre_videojuego`, `clasificacion_videojuego`, `calificacion_videojuego`, `unidades_disponibles_videojuego`, `descripcion_videojuego`) VALUES
(1, 'The Legend of Zelda: Breath of the Wild', 'E10+', 4, 12, 'Un juego de acción y aventura en un mundo abierto'),
(2, 'Hollow Knight', 'T', 5, 25, 'Juego de plataformas y acción en un reino subterráneo'),
(3, 'Red Dead Redemption 2', 'M', 3, 15, 'Un épico western en un mundo abierto con una historia envolvente'),
(4, 'League of legends', 'T', 1, 18, 'El peor juego del mundo mundial'),
(5, 'Battlefield 4', 'M', 5, 10, 'Un clásico juego de disparos con distintos modos de juegos divertidos');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
